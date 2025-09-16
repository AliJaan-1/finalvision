<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Fabric;
use Illuminate\Support\Facades\DB;

class FabricController extends Controller
{

        public function index()
    {
       
        $fabrics = Fabric::orderBy('id', 'desc')->get();
        return view('admin.fabric.index', compact('fabrics'));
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

        // Debug logging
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
    // Overall totals (main statement)
    $totalAmount   = Fabric::sum('total_amount_unit5');
    $lastStatement = DB::table('monthly_statements')->latest('id')->first();

    $expenses = [
        'rent'          => $lastStatement->rent ?? 0,
        'miscellaneous' => $lastStatement->miscellaneous ?? 0,
        'salaries'      => $lastStatement->salaries ?? 0,
        'thread'        => $lastStatement->thread ?? 0,
        'electricity'   => $lastStatement->electricity ?? 0,
        'calendar'      => $lastStatement->calendar ?? 0,
    ];
    $totalExpense = array_sum($expenses);
    $netProfit    = $totalAmount - $totalExpense;

    // --- Calendar block (matches your Blade variable names) ---
    $calendarTotal = Fabric::whereRaw("REPLACE(LOWER(category),' ','') = 'calendar'")
        ->sum('total_amount_unit5');
    $calendarExpenses = [
        'rent'          => $lastStatement->calendar_rent ?? 0,
        'miscellaneous' => $lastStatement->calendar_miscellaneous ?? 0,
        'salaries'      => $lastStatement->calendar_salaries ?? 0,
        'thread'        => $lastStatement->calendar_thread ?? 0,
        'electricity'   => $lastStatement->calendar_electricity ?? 0,
        'calendar'      => $lastStatement->calendar_calendar ?? 0,
    ];
    $calendarExpense = array_sum($calendarExpenses);
    $calendarProfit  = $calendarTotal - $calendarExpense;
    $calendarPct     = $totalAmount > 0 ? ($calendarTotal / $totalAmount) * 100 : 0;

    // --- FN Pret block (case/space-insensitive match) ---
    $fnTotal = Fabric::whereRaw("REPLACE(LOWER(category),' ','') = 'fnpret'")
        ->sum('total_amount_unit5');
    $fnExpenses = [
        'rent'          => $lastStatement->fn_rent ?? 0,
        'miscellaneous' => $lastStatement->fn_miscellaneous ?? 0,
        'salaries'      => $lastStatement->fn_salaries ?? 0,
        'thread'        => $lastStatement->fn_thread ?? 0,
        'electricity'   => $lastStatement->fn_electricity ?? 0,
        'calendar'      => $lastStatement->fn_calendar ?? 0,
    ];
    $fnExpense = array_sum($fnExpenses);
    $fnProfit  = $fnTotal - $fnExpense;
    $fnPct     = $totalAmount > 0 ? ($fnTotal / $totalAmount) * 100 : 0;

    // (Optional: keep your previous name for compatibility)
    $totalFnAmount = $fnTotal;

    // --- HN Pret block ---
    $hnTotal = Fabric::whereRaw("REPLACE(LOWER(category),' ','') = 'hnpret'")
        ->sum('total_amount_unit5');
    $hnExpenses = [
        'rent'          => $lastStatement->hn_rent ?? 0,
        'miscellaneous' => $lastStatement->hn_miscellaneous ?? 0,
        'salaries'      => $lastStatement->hn_salaries ?? 0,
        'thread'        => $lastStatement->hn_thread ?? 0,
        'electricity'   => $lastStatement->hn_electricity ?? 0,
        'calendar'      => $lastStatement->hn_calendar ?? 0,
    ];
    $hnExpense = array_sum($hnExpenses);
    $hnProfit  = $hnTotal - $hnExpense;
    $hnPct     = $totalAmount > 0 ? ($hnTotal / $totalAmount) * 100 : 0;

    return view('admin.fabric.monthly.form', compact(
        // main statement
        'totalAmount','expenses','totalExpense','netProfit',
        // calendar (RIGHT column 1)
        'calendarTotal','calendarExpenses','calendarExpense','calendarProfit','calendarPct',
        // FN Pret (RIGHT column 2)
        'fnTotal','fnExpenses','fnExpense','fnProfit','fnPct','totalFnAmount',
        // HN Pret (RIGHT column 3)
        'hnTotal','hnExpenses','hnExpense','hnProfit','hnPct'
    ));
}



public function storeMonthlyStatement(Request $request)
{
    $data = $request->validate([
        'rent'          => 'required|numeric',
        'miscellaneous' => 'required|numeric',
        'salaries'      => 'required|numeric',
        'thread'        => 'required|numeric',
        'electricity'   => 'required|numeric',
        'calendar'      => 'required|numeric',
    ]);

    $data['final_total'] = $data['rent']
        + $data['miscellaneous']
        + $data['salaries']
        + $data['thread']
        + $data['electricity']
        + $data['calendar'];

    \DB::table('monthly_statements')->insert($data);

    return back()->with('success', 'Monthly statement saved successfully! Net Profit: ' . $data['final_total']);
}


public function incomeDashboard()
{
    $grandTotal = Fabric::sum('total_amount_unit5');
    $last = DB::table('monthly_statements')->latest('id')->first();

    // ---------- Calendar ----------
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

    // ---------- FN Pret ----------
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

    // ---------- HN Pret ----------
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
    DB::table('monthly_statements')->insert($request->all());
    return back()->with('success', 'Expenses updated!');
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
