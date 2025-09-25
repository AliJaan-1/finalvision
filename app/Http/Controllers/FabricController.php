<?php

    namespace App\Http\Controllers;

    use Illuminate\Http\Request;
    use App\Models\Fabric;
    use Illuminate\Support\Facades\DB;

    class FabricController extends Controller
    {

        public function index(Request $request)
    {
        $query = Fabric::query();

    $wo = trim((string) $request->get('search', ''));
    $filterType = trim((string) $request->get('filter_type', ''));
    $month = trim((string) $request->get('month', ''));

    if ($wo !== '') {
        $query->where('wo_number', 'like', "%{$wo}%");
    }

    if ($filterType !== '') {
        $norm = str_replace([' ', '_'], '', strtolower($filterType));
        $query->whereRaw("REPLACE(REPLACE(LOWER(type),' ',''),'_','') = ?", [$norm]);
    }

    if ($month !== '') {
        $query->whereMonth('delivery_date', $month);
    }

    $fabrics = $query->orderBy('id', 'desc')->get();

    $totalRows = $fabrics->count();
    $sumQty = $fabrics->sum('qty');
    $sumPanels = $fabrics->sum('total_panel');
    $sumAmount = $fabrics->sum('total_amount_unit5');

    $amountByCategory = $fabrics->groupBy('category')->map(function($items) {
        return $items->sum('total_amount_unit5');
    })->filter(function($value) {
        return $value !== null && $value != 0;
    })->sortDesc()->toArray();

    $categoryLabels = array_keys($amountByCategory);
    $categoryAmounts = array_values($amountByCategory);
    $categoryAmounts = array_map(fn($value) => round((float) $value, 2), $categoryAmounts);

    $filterInfo = '';
    if($wo) {
        $filterInfo .= 'Search: ' . $wo;
    }
    if($month) {
        $months = [
            '01' => 'January', '02' => 'February', '03' => 'March', '04' => 'April',
            '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August',
            '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December'
        ];
        $monthName = $months[$month] ?? '';
        $filterInfo .= ($filterInfo ? ' | ' : '') . 'Month: ' . $monthName;
    }

    return view('admin.fabric.index', [
        'fabrics' => $fabrics,
        'filter_wo' => $wo,
        'filter_type' => $filterType,
        'totalRows' => $totalRows,
        'sumQty' => $sumQty,
        'sumPanels' => $sumPanels,
        'sumAmount' => $sumAmount,
        'amountByCategory' => $amountByCategory,
        'categoryLabels' => $categoryLabels,
        'categoryAmounts' => $categoryAmounts,
        'filterInfo' => $filterInfo,
        'monthName' => $monthName ?? '',
    ]);
        }
        public function store(Request $request)
        {
            $data = $request->validate([
                'wo_number'      => 'required',
                'description'    => 'nullable|string',
                'type'           => 'nullable|string',
                'design_stitch'  => 'nullable|numeric',
                'rate'           => 'nullable|numeric',
                'total_panel'    => 'nullable|numeric',
                'qty'            => 'nullable|numeric',
                'category'       => 'nullable|string',
                'fabric_desc'    => 'nullable|string',
                'color'          => 'nullable|string',
                'delivery_date'  => 'nullable|date',
                'gate_pass'      => 'nullable|string',
            ]);

            $description = strtolower(trim($data['description'] ?? ''));
            $type        = strtolower(trim($data['type'] ?? ''));
            $design      = (float) ($data['design_stitch'] ?? 0);
            $rate        = (float) ($data['rate'] ?? 0);

            \Log::info('Fabric Calculation Debug:', [
                'description' => $description,
                'type' => $type,
                'design_stitch' => $design,
                'rate' => $rate,
                'qty' => $data['qty'] ?? 'not set',
                'category' => $data['category'] ?? 'not set',
                'raw_description' => $data['description'] ?? '',
                'raw_type' => $data['type'] ?? '',
                'type_length' => strlen($type),
                'type_chars' => str_split($type),
                'all_data' => $data
            ]);

            $perYdPanel = $this->calculatePerYdPanel($description, $type, $design, $rate);

            $data['per_yd_panel'] = $perYdPanel;
            $qty = (float) ($data['qty'] ?? 1);

            $normalizedType = str_replace([' ', '_'], '', strtolower(trim($type)));
            $totalPanel = (float) ($data['total_panel'] ?? 1);

            \Log::info('Total Amount Calculation Debug:', [
                'original_type' => $type,
                'normalized_type' => $normalizedType,
                'per_yd_panel' => $perYdPanel,
                'qty' => $qty,
                'total_panel' => $totalPanel
            ]);

            if ($normalizedType === 'sheetwork') {
                $totalAmount = $perYdPanel * $qty;
                \Log::info('Sheet work calculation: Total Amount = Per Yd/Panel × Qty', [
                    'total_amount' => $totalAmount,
                    'calculation' => "{$perYdPanel} × {$qty} = {$totalAmount}"
                ]);
            } elseif ($normalizedType === 'alternate') {
                $totalAmount = $totalPanel * $perYdPanel;
                \Log::info('Alternate calculation: Total Amount = Total Panel × Per Yd/Panel', [
                    'total_amount' => $totalAmount,
                    'calculation' => "{$totalPanel} × {$perYdPanel} = {$totalAmount}"
                ]);
            } elseif ($normalizedType === 'panelwork') {
                $totalAmount = $totalPanel * $perYdPanel;
                \Log::info('Panel work calculation: Total Amount = Total Panel × Per Yd/Panel', [
                    'total_amount' => $totalAmount,
                    'calculation' => "{$totalPanel} × {$perYdPanel} = {$totalAmount}"
                ]);
            } else {
                $totalAmount = $perYdPanel * $qty;
                \Log::info('Default calculation: Total Amount = Per Yd/Panel × Qty', [
                    'total_amount' => $totalAmount,
                    'calculation' => "{$perYdPanel} × {$qty} = {$totalAmount}"
                ]);
            }
            $data['total_amount_unit5'] = round($totalAmount, 2);
            Fabric::create($data);

            return redirect()->route('admin.fabric.index', ['active_section' => 'profit-loss'])
                ->with('success', "Saved! Description: {$description}, Type: {$type}, Design: {$design}, Rate: {$rate}, Total Amount = {$perYdPanel}");
        }
        
        
    public function monthlyForm()
    {
        $grandTotal = Fabric::sum('total_amount_unit5');

        $calendarTotal = Fabric::whereRaw("REPLACE(LOWER(category),' ','') = 'calendar'")
            ->sum('total_amount_unit5');
        $fnBridalTotal = Fabric::whereRaw("REPLACE(LOWER(category),' ','') = 'fnbridal'")
            ->sum('total_amount_unit5');
        $fnTotal = Fabric::whereRaw("REPLACE(LOWER(category),' ','') = 'fnpret'")
            ->sum('total_amount_unit5');
        $hnTotal = Fabric::whereRaw("REPLACE(LOWER(category),' ','') = 'hnpret'")
            ->sum('total_amount_unit5');

        $fetch = function ($category) {
            return DB::table('monthly_statements')
                ->where('category', $category)
                ->latest('id')
                ->first() ?? (object)[
                    'rent_expense' => 0,
                    'miscellaneous_expense' => 0,
                    'salaries_expense' => 0,
                    'thread_expense' => 0,
                    'electricity_expense' => 0,
                    'calendar_expense' => 0,
                    'total_expenses' => 0,
                ];
        };

        $overall  = $fetch('overall');
        $fnBridal = $fetch('fnbridal');
        $fnPret   = $fetch('fnpret');
        $hnPret   = $fetch('hnpret');

        $overallProfit  = $grandTotal   - $overall->total_expenses;
        $fnBridalProfit = $fnBridalTotal - $fnBridal->total_expenses;
        $fnProfit       = $fnTotal      - $fnPret->total_expenses;
        $hnProfit       = $hnTotal      - $hnPret->total_expenses;

        $fnBridalPct = $grandTotal > 0 ? ($fnBridalTotal / $grandTotal) * 100 : 0;
        $fnPct       = $grandTotal > 0 ? ($fnTotal / $grandTotal) * 100 : 0;
        $hnPct       = $grandTotal > 0 ? ($hnTotal / $grandTotal) * 100 : 0;

        return view('admin.fabric.monthly.form', compact(
            'grandTotal','calendarTotal',
            'overall','overallProfit',
            'fnBridalTotal','fnBridal','fnBridalProfit','fnBridalPct',
            'fnTotal','fnPret','fnProfit','fnPct',
            'hnTotal','hnPret','hnProfit','hnPct'
        ));
    }





    public function incomeDashboard()
    {
        $grandTotal = Fabric::sum('total_amount_unit5');
        $last = DB::table('monthly_statements')->latest('id')->first();

        $calendarTotal = Fabric::whereRaw("LOWER(category) = 'calendar'")->sum('total_amount_unit5');
        $calendarExpenses = [
            'rent' => $last->calendar_rent ?? 0,
            'miscellaneous' => $last->calendar_miscellaneous ?? 0,
            'salaries' => $last->calendar_salaries ?? 0,
            'thread' => $last->calendar_thread ?? 0,
            'electricity' => $last->calendar_electricity ?? 0,
            'calendar' => $last->calendar_calendar ?? 0,
        ];
        $calendarExpense = array_sum($calendarExpenses);
        $calendarProfit = $calendarTotal - $calendarExpense;
        $calendarPct = $grandTotal > 0 ? ($calendarTotal / $grandTotal) * 100 : 0;

        $fnTotal = Fabric::whereRaw("LOWER(category) = 'fn pret'")->sum('total_amount_unit5');
        $fnExpenses = [
            'rent' => $last->fn_rent ?? 0,
            'miscellaneous' => $last->fn_miscellaneous ?? 0,
            'salaries' => $last->fn_salaries ?? 0,
            'thread' => $last->fn_thread ?? 0,
            'electricity' => $last->fn_electricity ?? 0,
            'calendar' => $last->fn_calendar ?? 0,
        ];
        $fnExpense = array_sum($fnExpenses);
        $fnProfit = $fnTotal - $fnExpense;
        $fnPct = $grandTotal > 0 ? ($fnTotal / $grandTotal) * 100 : 0;

        $hnTotal = Fabric::whereRaw("LOWER(category) = 'hn pret'")->sum('total_amount_unit5');
        $hnExpenses = [
            'rent' => $last->hn_rent ?? 0,
            'miscellaneous' => $last->hn_miscellaneous ?? 0,
            'salaries' => $last->hn_salaries ?? 0,
            'thread' => $last->hn_thread ?? 0,
            'electricity' => $last->hn_electricity ?? 0,
            'calendar' => $last->hn_calendar ?? 0,
        ];
        $hnExpense = array_sum($hnExpenses);
        $hnProfit = $hnTotal - $hnExpense;
        $hnPct = $grandTotal > 0 ? ($hnTotal / $grandTotal) * 100 : 0;
        $calendarTotal = Fabric::whereRaw("LOWER(category) = 'calendar'")->sum('total_amount_unit5');


        return view('admin.fabric.income_statement', compact(
            'grandTotal',
            'calendarTotal','calendarExpenses','calendarExpense','calendarProfit','calendarPct',
            'fnTotal','fnExpenses','fnExpense','fnProfit','fnPct',
            'hnTotal','hnExpenses','hnExpense','hnProfit','hnPct'
        ));
    }

    public function saveExpenses(Request $request)
    {
        $data = $request->except('_token', 'category');

        $data['total_expenses'] =
            ($data['rent_expense'] ?? 0) +
            ($data['miscellaneous_expense'] ?? 0) +
            ($data['salaries_expense'] ?? 0) +
            ($data['thread_expense'] ?? 0) +
            ($data['electricity_expense'] ?? 0) +
            ($data['calendar_expense'] ?? 0);

        $data['category'] = $request->input('category', 'overall');

        DB::table('monthly_statements')->insert($data);

        return back()->with('success', "Statement saved for {$data['category']} successfully!");
    }

    public function destroy($id)
    {
        $fabric = Fabric::findOrFail($id);
        $fabric->delete();

        return back()->with('success', 'Fabric record deleted successfully!');
    }


        private function calculatePerYdPanel($description, $type, $design, $rate)
        {
            $perYdPanel = 0;

            \Log::info('Calculation Debug:', [
                'description' => $description,
                'type' => $type,
                'design' => $design,
                'rate' => $rate
            ]);

            if ($design <= 0 || $rate <= 0) {
                \Log::info('Invalid design or rate values');
                return 0;
            }

            $normalizedType = str_replace([' ', '_'], '', strtolower(trim($type)));

            if ($normalizedType === 'alternate') {
                \Log::info('Processing alternate type', ['description' => $description]);
                $descNormalized = strtolower(trim($description));
                if (in_array($descNormalized, ['front','back'])) {
                    $perYdPanel = ($design / 1000) * 1.8 * $rate;
                    \Log::info('Calculated for front/back:', ['result' => $perYdPanel]);
                } elseif (in_array($descNormalized, ['12 heads','sleeve','left panel','right panel'])) {
                    $perYdPanel = ($design / 1000) * 1.5 * $rate;
                    \Log::info('Calculated for other parts:', ['result' => $perYdPanel]);
                } else {
                    \Log::info('Description not found in alternate rules - using default 1.5 multiplier', ['description' => $description]);
                    $perYdPanel = ($design / 1000) * 1.5 * $rate;
                }
            }

            elseif ($normalizedType === 'panelwork') {
                \Log::info('Processing panel work type');
                if (in_array(strtolower(trim($description)), ['front','back','sleeve','left panel','right panel','trouser'])) {
                    $perYdPanel = ($design / 1000) * 2.5 * $rate;
                    \Log::info('Calculated for panel work:', ['result' => $perYdPanel]);
                } else {
                    \Log::info('Description not found in panel work rules:', ['description' => $description]);
                }
            }

            elseif ($normalizedType === 'sheetwork') {
                \Log::info('Processing sheet work type');
                $perYdPanel = ($design / 1000) * 2.77 * $rate;
                \Log::info('Calculated for sheet work:', ['result' => $perYdPanel]);
            } else {
                \Log::info('Type not recognized:', ['type' => $type, 'normalized' => $normalizedType]);
            }

            \Log::info('Final calculation result:', ['perYdPanel' => $perYdPanel]);
            return round($perYdPanel, 2);
        }

        private function getMultiplier($description, $type)
        {
            $normalizedType = str_replace([' ', '_'], '', strtolower(trim($type)));

            if ($normalizedType === 'alternate') {
                $descNormalized = strtolower(trim($description));
                if (in_array($descNormalized, ['front','back'])) {
                    return 1.8;
                } elseif (in_array($descNormalized, ['12 heads','sleeve','left panel','right panel'])) {
                    return 1.5;
                } else {
                    return 1.5;
                }
            } elseif ($normalizedType === 'panelwork') {
                if (in_array(strtolower(trim($description)), ['front','back','sleeve','left panel','right panel','trouser'])) {
                    return 2.5;
                }
            } elseif ($normalizedType === 'sheetwork') {
                return 2.77;
            }

            return 0;
        }
    }
