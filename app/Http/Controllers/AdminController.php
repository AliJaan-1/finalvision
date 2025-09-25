<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Staff;
use App\Models\Attendance;
use App\Models\Fabric;
use Illuminate\Support\Facades\DB;
use App\Services\HolidayService;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;


class AdminController extends Controller
{
    public function index(Request $request)
    {
        $staffList = User::where('role', 'staff')->get();
        $pendingCount = User::where('role', 'staff')->where('status', 'pending')->count();
        $approvedCount = User::where('role', 'staff')->where('status', 'approved')->count();
        $totalUsers = User::count();

        $query = Staff::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('full_name', 'like', "%{$request->search}%")
                    ->orWhere('phone', 'like', "%{$request->search}%")
                    ->orWhere('cnic', 'like', "%{$request->search}%");
            });
        }

        if ($request->filled('shift')) {
            $query->where('shift', $request->shift);
        }

        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('joining_date', [$request->from_date, $request->to_date]);
        }

        $staffDetails = $query->orderBy('created_at', 'desc')->paginate(10);

        $totalStaff = Staff::count();
        $morningStaff = Staff::where('shift', 'Morning')->count();
        $eveningStaff = Staff::where('shift', 'Evening')->count();
        $nightStaff = Staff::where('shift', 'Night')->count();
        $activeStaff = Staff::whereNull('end_date')->count();
        $latestStaff = Staff::latest()->take(5)->get();

        $shiftMorning = Staff::where('shift', 'day_08_20')->count();
        $shiftNight = Staff::where('shift', 'night_20_08')->count();
        $shiftOffice1 = Staff::where('shift', 'day_09_18')->count();
        $shiftOffice2 = Staff::where('shift', 'day_10_19')->count();

        $attendanceQuery = Attendance::with('staff');

        if ($request->filled('staff_id')) {
            $attendanceQuery->where('staff_id', $request->staff_id);
        }

        if ($request->filled('from_date') && $request->filled('to_date')) {
            $attendanceQuery->whereBetween('date', [$request->from_date, $request->to_date]);
        } elseif ($request->filled('from_date')) {
            $attendanceQuery->where('date', '>=', $request->from_date);
        } elseif ($request->filled('to_date')) {
            $attendanceQuery->where('date', '<=', $request->to_date);
        }

        $attendances = $request->filled('staff_id')
            ? $attendanceQuery->latest()->get()
            : $attendanceQuery->latest()->paginate(10);

        $filteredAttendances = $attendanceQuery->get();

        $activeSection = request('active_section', session('active_section', 'staff-login'));

        $editStaff = null;
        if ($request->filled('edit_staff')) {
            $editStaff = Staff::where('id', $request->edit_staff)
                ->orWhere('staff_id', $request->edit_staff)
                ->first();
            $activeSection = 'staff-register';
        }

        $month = $request->input('month', now()->format('Y-m'));
        $startDate = Carbon::parse($month . '-01');
        $endDate = $startDate->copy()->endOfMonth();

        $staff = Staff::all();
        $report = [];
        $monthlyTotalSalary = 0;
        $monthlyTotalDeduction = 0;
        $monthlyTotalNetSalary = 0;

        foreach ($staff as $s) {
            $attendanceBase = Attendance::where('staff_id', $s->staff_id)
                ->whereBetween('date', [$startDate, $endDate]);

            $present = (clone $attendanceBase)->whereRaw("LOWER(status) = 'present'")->count();
            $absent = (clone $attendanceBase)->whereRaw("LOWER(status) = 'absent'")->count();
            $leave = (clone $attendanceBase)->whereRaw("LOWER(status) = 'leave'")->count();
            $halfDay = (clone $attendanceBase)->whereRaw("LOWER(status) = 'half day'")->count();
            $offDays = (clone $attendanceBase)->whereRaw("LOWER(status) = 'off day'")->count();

            $totalDays = $startDate->daysInMonth;
            $perDaySalary = $totalDays > 0 ? $s->salary / $totalDays : 0;

            $deduction = $absent * $perDaySalary;
            $staffNetSalary = $s->salary - $deduction;

            $monthlyTotalSalary += $s->salary;
            $monthlyTotalDeduction += $deduction;
            $monthlyTotalNetSalary += $staffNetSalary;

            $report[] = [
                'staff_id' => $s->staff_id,
                'name' => $s->full_name,
                'designation' => $s->designation,
                'present' => $present,
                'absent' => $absent,
                'leave' => $leave,
                'half_day' => $halfDay,
                'off_days' => $offDays,
                'salary' => round($s->salary, 2),
                'deduction' => round($deduction, 2),
                'net_salary' => round($staffNetSalary, 2),
            ];
        }

        $totalSalary = $monthlyTotalSalary;
        $salaryDeduction = $monthlyTotalDeduction;
        $netSalary = $monthlyTotalNetSalary;

        $fabrics = Fabric::whereBetween('delivery_date', [$startDate, $endDate])
            ->orderBy('id', 'desc')->get();

        // Also check for fabrics without delivery_date or with different date formats
        $fabricsWithoutDate = Fabric::where(function ($query) use ($startDate, $endDate) {
            $query->whereNull('delivery_date')
                ->orWhere('delivery_date', '');
        })->orderBy('id', 'desc')->get();

        // Check fabrics from all time periods to see if there are any fabrics at all
        $allFabrics = Fabric::orderBy('id', 'desc')->take(10)->get();

        \Log::info('Fabric Debug', [
            'month' => $month,
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
            'total_fabrics_in_month' => $fabrics->count(),
            'total_fabrics_without_date' => $fabricsWithoutDate->count(),
            'sample_all_fabrics' => $allFabrics->toArray(),
            'fabric_ids_in_month' => $fabrics->pluck('id')->toArray(),
            'fabric_categories_in_month' => $fabrics->pluck('category')->toArray(),
            'fabric_amounts_in_month' => $fabrics->pluck('total_amount_unit5')->toArray(),
            'fabric_delivery_dates' => $fabrics->pluck('delivery_date')->toArray()
        ]);

        // If no fabrics found for the selected month with delivery dates, try to get fabrics created in that month
        if ($fabrics->count() == 0) {
            $fabrics = Fabric::whereBetween('created_at', [$startDate, $endDate])->get();
            \Log::info('No fabrics found with delivery dates, using fabrics created in month', [
                'month' => $month,
                'fabrics_created_in_month' => $fabrics->count()
            ]);
        }

        $totalFabricRevenue = $fabrics->sum('total_amount_unit5');

        $fnBridalMonthTotal = $fabrics->where(function ($fabric) {
            $category = str_replace(' ', '', strtolower($fabric->category));
            return $category === 'fnbridal';
        })->sum('total_amount_unit5');

        $fnPretMonthTotal = $fabrics->where(function ($fabric) {
            $category = str_replace(' ', '', strtolower($fabric->category));
            return $category === 'fnpret';
        })->sum('total_amount_unit5');

        $hnPretMonthTotal = $fabrics->where(function ($fabric) {
            $category = str_replace(' ', '', strtolower($fabric->category));
            return $category === 'hnpret';
        })->sum('total_amount_unit5');

        $overallMonthTotal = $fnBridalMonthTotal + $fnPretMonthTotal + $hnPretMonthTotal;

        \Log::info('Fabric Revenue Debug', [
            'total_fabric_revenue' => $totalFabricRevenue,
            'fn_bridal_total' => $fnBridalMonthTotal,
            'fn_pret_total' => $fnPretMonthTotal,
            'hn_pret_total' => $hnPretMonthTotal,
            'overall_month_total' => $overallMonthTotal
        ]);


        $operationalExpenses = DB::table('monthly_statements')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('total_expenses');

        $monthlyStatements = DB::table('monthly_statements')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();

        \Log::info('Monthly Statements Debug', [
            'month' => $month,
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
            'total_statements' => $monthlyStatements->count(),
            'statements_data' => $monthlyStatements->toArray()
        ]);

        $totalFabricCosts = (float) $operationalExpenses;
        $totalSalaryCosts = (float) $monthlyTotalSalary;
        $totalDeductions = (float) $salaryDeduction;
        $totalExpenses = $totalFabricCosts + $totalSalaryCosts;

        $netProfitLoss = $totalFabricRevenue - $totalExpenses;

        $profitLossTrend = [];
        $reportsMonthlyTrend = [];

        for ($i = 5; $i >= 0; $i--) {
            $monthStart = Carbon::now()->subMonths($i)->startOfMonth();
            $monthEnd = Carbon::now()->subMonths($i)->endOfMonth();

            $monthFabrics = Fabric::whereBetween('delivery_date', [$monthStart, $monthEnd])->get();

            // If no fabrics found with delivery dates, try fabrics created in that month
            if ($monthFabrics->count() == 0) {
                $monthFabrics = Fabric::whereBetween('created_at', [$monthStart, $monthEnd])->get();
                \Log::info('No fabrics found with delivery dates for chart month, using fabrics created in month', [
                    'month' => $monthStart->format('Y-m'),
                    'fabrics_created_in_month' => $monthFabrics->count()
                ]);
            }

            $monthlyRevenue = $monthFabrics->sum('total_amount_unit5');

            \Log::info('Chart month data', [
                'month' => $monthStart->format('Y-m'),
                'fabrics_in_month' => $monthFabrics->count(),
                'monthly_revenue' => $monthlyRevenue,
                'fabric_ids' => $monthFabrics->pluck('id')->toArray()
            ]);

            $operationalExpensesMonth = DB::table('monthly_statements')
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->sum('total_expenses');

            $monthlySalaryCosts = (float) $totalSalary;
            $hasAnyDetails = ($monthlyRevenue > 0) || ($operationalExpensesMonth > 0);
            $monthlyExpenses = $hasAnyDetails ? ($operationalExpensesMonth + $monthlySalaryCosts) : 0.0;

            $monthlyProfit = $monthlyRevenue - $monthlyExpenses;

            $profitLossTrend[] = [
                'month' => $monthStart->format('M Y'),
                'revenue' => (float) $monthlyRevenue,
                'expenses' => (float) $monthlyExpenses,
                'salary' => round($monthlySalaryCosts, 2),
                'profit' => (float) $monthlyProfit,
            ];

            $presentCount = Attendance::whereBetween('date', [$monthStart, $monthEnd])
                ->whereRaw("LOWER(status) = 'present'")->count();
            $absentCount = Attendance::whereBetween('date', [$monthStart, $monthEnd])
                ->whereRaw("LOWER(status) = 'absent'")->count();
            $leaveCount = Attendance::whereBetween('date', [$monthStart, $monthEnd])
                ->whereRaw("LOWER(status) = 'leave'")->count();
            $halfDayCount = Attendance::whereBetween('date', [$monthStart, $monthEnd])
                ->whereRaw("LOWER(status) = 'half day'")->count();
            $offDayCount = Attendance::whereBetween('date', [$monthStart, $monthEnd])
                ->whereRaw("LOWER(status) = 'off day'")->count();

            $daysInMonthX = $monthStart->daysInMonth;
            $monthDeduction = 0.0;
            foreach ($staff as $s) {
                $staffAbsent = Attendance::where('staff_id', $s->staff_id)
                    ->whereBetween('date', [$monthStart, $monthEnd])
                    ->whereRaw("LOWER(status) = 'absent'")->count();
                $perDay = $daysInMonthX > 0 ? ((float) $s->salary) / $daysInMonthX : 0;
                $monthDeduction += $staffAbsent * $perDay;
            }

            $reportsMonthlyTrend[] = [
                'month' => $monthStart->format('M Y'),
                'present' => $presentCount,
                'absent' => $absentCount,
                'leave' => $leaveCount,
                'half_day' => $halfDayCount,
                'off_days' => $offDayCount,
                'salary' => round($totalSalary, 2),
                'deduction' => round($monthDeduction, 2),
                'net_salary' => round($totalSalary - $monthDeduction, 2),
            ];
        }

        return view('admin.dashboard', compact(
            'staffList',
            'staffDetails',
            'pendingCount',
            'approvedCount',
            'totalStaff',
            'totalUsers',
            'morningStaff',
            'eveningStaff',
            'nightStaff',
            'activeStaff',
            'latestStaff',
            'attendances',
            'filteredAttendances',
            'shiftMorning',
            'shiftNight',
            'shiftOffice1',
            'shiftOffice2',
            'totalSalary',
            'salaryDeduction',
            'netSalary',
            'month',
            'report',
            'fabrics',
            'totalFabricRevenue',
            'totalFabricCosts',
            'totalSalaryCosts',
            'totalDeductions',
            'totalExpenses',
            'netProfitLoss',
            'profitLossTrend',
            'reportsMonthlyTrend',
            'overallMonthTotal',
            'fnBridalMonthTotal',
            'fnPretMonthTotal',
            'hnPretMonthTotal',
            'editStaff'
        ))->with('active_section', $activeSection);
    }


    public function approve($id)
    {
        $staff = User::findOrFail($id);
        $staff->status = 'approved';
        $staff->save();

        return redirect()->route('admin.dashboard', ['active_section' => 'staff-login'])->with('success', 'Staff approved successfully.');
    }

    public function reject($id)
    {
        $staff = User::findOrFail($id);
        $staff->delete();

        return redirect()->route('admin.dashboard', ['active_section' => 'staff-login'])->with('success', 'Staff rejected successfully.');
    }

    public function dashboard()
    {
        $staff = Staff::all();
        $attendances = Attendance::with('staff')->latest()->paginate(10);

        return view('admin.dashboard', compact('staff', 'attendances'));
    }
    public function staffReport()
    {
        $staff = Staff::all();

        $html = '
        <h2 style="text-align:center;">Staff Report</h2>
        <table width="100%" border="1" cellspacing="0" cellpadding="6" style="border-collapse: collapse; font-family: sans-serif; font-size: 12px;">
            <thead>
                <tr style="background:#f2f2f2;">
                    <th>ID</th>
                    <th>Staff ID</th>
                    <th>Full Name</th>
                    <th>Phone</th>
                    <th>CNIC</th>
                    <th>Gender</th>
                    <th>Joining Date</th>
                    <th>End Date</th>
                    <th>Shift</th>
                    <th>Designation</th>
                    <th>Salary</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($staff as $s) {
            $html .= '
                <tr>
                    <td>' . $s->id . '</td>
                    <td>' . $s->staff_id . '</td>
                    <td>' . $s->full_name . '</td>
                    <td>' . $s->phone . '</td>
                    <td>' . $s->cnic . '</td>
                    <td>' . ucfirst($s->gender) . '</td>
                    <td>' . $s->joining_date . '</td>
                    <td>' . ($s->end_date ?? '-') . '</td>
                    <td>' . $s->shift . '</td>
                    <td>' . $s->designation . '</td>
                    <td>' . number_format($s->salary) . ' PKR</td>
                </tr>';
        }

        $html .= '</tbody></table>';

        $pdf = PDF::loadHTML($html);
        return $pdf->download('staff_report.pdf');
    }


    public function attendanceReport()
    {
        $attendance = Attendance::with('staff')->get();

        $html = '
    <h2 style="text-align:center;">Attendance Report</h2>
    <table width="100%" border="1" cellspacing="0" cellpadding="6" style="border-collapse: collapse; font-family: sans-serif; font-size: 12px;">
        <thead>
            <tr style="background:#f2f2f2;">
                <th>ID</th>
                <th>Staff ID</th>
                <th>Full Name</th>
                <th>Date</th>
                <th>Status</th>
                <th>Time In</th>
                <th>Time Out</th>
                <th>Working Hours</th>
                <th>Salary Deduct</th>
            </tr>
        </thead>
        <tbody>';

        foreach ($attendance as $a) {
            $html .= '
            <tr>
                <td>' . $a->id . '</td>
                <td>' . ($a->staff->staff_id ?? '-') . '</td>
                <td>' . ($a->staff->full_name ?? '-') . '</td>
                <td>' . $a->date . '</td>
                <td>' . ucfirst($a->status) . '</td>
                <td>' . ($a->time_in ?? '-') . '</td>
                <td>' . ($a->time_out ?? '-') . '</td>
                <td>' . ($a->formatted_working_hours ?? '-') . '</td>
                <td>' . ($a->salary_deduct ? "Yes" : "No") . '</td>
            </tr>';
        }

        $html .= '</tbody></table>';

        $pdf = Pdf::loadHTML($html);
        return $pdf->download('attendance_report.pdf');
    }


    public function salaryReport(Request $request)
    {
        $month = $request->get('month', now()->format('Y-m'));
        $startDate = Carbon::parse($month . '-01')->startOfMonth();
        $endDate = Carbon::parse($month . '-01')->endOfMonth();

        $staffList = Staff::all();
        $report = [];

        foreach ($staffList as $staff) {
            $attendances = Attendance::where('staff_id', $staff->staff_id)
                ->whereBetween('date', [$startDate, $endDate])
                ->get();

            $present = $attendances->where('status', 'Present')->count();
            $absent = $attendances->where('status', 'Absent')->count();
            $leave = $attendances->where('status', 'Leave')->count();
            $offDays = $attendances->whereIn('status', ['Off', 'Off Day'])->count();

            $salary = $staff->salary ?? 0;
            $deductionPerDay = ($salary / 30);
            $deduction = $absent * $deductionPerDay;
            $netSalary = $salary - $deduction;

            $report[] = [
                'staff_id' => $staff->staff_id,
                'name' => $staff->full_name,
                'designation' => $staff->designation,
                'present' => $present,
                'absent' => $absent,
                'leave' => $leave,
                'off_days' => $offDays,
                'salary' => $salary,
                'net_salary' => $netSalary,
            ];
        }

        $html = '
    <h2 style="text-align:center;">Salary Report (' . Carbon::parse($month)->format('F Y') . ')</h2>
    <table width="100%" border="1" cellspacing="0" cellpadding="6"
        style="border-collapse: collapse; font-family: sans-serif; font-size: 12px;">
        <thead>
            <tr style="background:#f2f2f2;">
                <th>Staff ID</th>
                <th>Name</th>
                <th>Designation</th>
                <th>Present</th>
                <th>Absent</th>
                <th>Leave</th>
                <th>Off Days</th>
                <th>Salary</th>
                <th>Net Salary</th>
            </tr>
        </thead>
        <tbody>';

        foreach ($report as $r) {
            $html .= '
            <tr>
                <td>' . $r['staff_id'] . '</td>
                <td>' . $r['name'] . '</td>
                <td>' . $r['designation'] . '</td>
                <td>' . $r['present'] . '</td>
                <td>' . $r['absent'] . '</td>
                <td>' . $r['leave'] . '</td>
                <td>' . $r['off_days'] . '</td>
                <td>Rs ' . number_format($r['salary']) . '</td>
                <td>Rs ' . number_format($r['net_salary']) . '</td>
            </tr>';
        }

        $html .= '</tbody></table>';

        $pdf = PDF::loadHTML($html);
        return $pdf->download('salary_report_' . $month . '.pdf');
    }

}

