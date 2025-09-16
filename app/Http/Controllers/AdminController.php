<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Staff;
use App\Models\Attendance;
use App\Models\Fabric;
use App\Services\HolidayService;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        // Staff from User table (registered via staff login)
        $staffList = User::where('role', 'staff')->get();
        $pendingCount = User::where('role', 'staff')->where('status', 'pending')->count();
        $approvedCount = User::where('role', 'staff')->where('status', 'approved')->count();
        $totalUsers = User::count();

        $query = Staff::query();

        // Search filter
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('full_name', 'like', "%{$request->search}%")
                  ->orWhere('phone', 'like', "%{$request->search}%")
                  ->orWhere('cnic', 'like', "%{$request->search}%");
            });
        }

        // Shift filter
        if ($request->filled('shift')) {
            $query->where('shift', $request->shift);
        }

        // Date range filter
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('joining_date', [$request->from_date, $request->to_date]);
        }

        


        $staffDetails = $query->orderBy('created_at', 'desc')->paginate(10);

        // Staff statistics
        $totalStaff = Staff::count();
        $morningStaff = Staff::where('shift', 'Morning')->count();
        $eveningStaff = Staff::where('shift', 'Evening')->count();
        $nightStaff = Staff::where('shift', 'Night')->count();
        $activeStaff = Staff::whereNull('end_date')->count();
        $latestStaff = Staff::latest()->take(5)->get();

        // Custom time shift counts
        $shiftMorning = Staff::where('shift', 'day_08_20')->count();
        $shiftNight = Staff::where('shift', 'night_20_08')->count();
        $shiftOffice1 = Staff::where('shift', 'day_09_18')->count();
        $shiftOffice2 = Staff::where('shift', 'day_10_19')->count();

        // Salary details
        $totalSalary = Staff::sum('salary');
        $currentMonth = Carbon::now()->month;
        $salaryDeduction = Attendance::whereMonth('date', $currentMonth)->sum('deduction');
        $netSalary = $totalSalary - $salaryDeduction;

        // Attendance filtering
        $attendanceQuery = Attendance::with('staff');

        // Staff filter
        if ($request->filled('staff_id')) {
            $attendanceQuery->where('staff_id', $request->staff_id);
        }

        // Date range filter
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $attendanceQuery->whereBetween('date', [$request->from_date, $request->to_date]);
        } elseif ($request->filled('from_date')) {
            $attendanceQuery->where('date', '>=', $request->from_date);
        } elseif ($request->filled('to_date')) {
            $attendanceQuery->where('date', '<=', $request->to_date);
        }

        if ($request->filled('staff_id')) {
            $attendances = $attendanceQuery->latest()->get();
        } else {
            $attendances = $attendanceQuery->latest()->paginate(10);
        }

        $filteredAttendances = $attendanceQuery->get();

        $activeSection = request('active_section', session('active_section', 'staff-login'));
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
            $perDaySalary = $s->salary / $totalDays;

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

        $salaryDeduction = $monthlyTotalDeduction;
        $netSalary = $monthlyTotalNetSalary;

        $fabrics = Fabric::orderBy('id', 'desc')->get();

        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        $totalFabricRevenue = $fabrics->where('delivery_date', '>=', Carbon::now()->startOfMonth())
                                    ->where('delivery_date', '<=', Carbon::now()->endOfMonth())
                                    ->sum('total_amount_unit5');

        $totalFabricCosts = $fabrics->where('delivery_date', '>=', Carbon::now()->startOfMonth())
                                  ->where('delivery_date', '<=', Carbon::now()->endOfMonth())
                                  ->sum('total_amount_unit5');

        $totalSalaryCosts = $totalSalary;
        $totalDeductions = $salaryDeduction;
        $totalExpenses = $totalFabricCosts + $totalSalaryCosts;

        $netProfitLoss = $totalFabricRevenue - $totalExpenses;

        $profitLossTrend = [];
        for ($i = 5; $i >= 0; $i--) {
            $monthStart = Carbon::now()->subMonths($i)->startOfMonth();
            $monthEnd = Carbon::now()->subMonths($i)->endOfMonth();

            $monthlyRevenue = $fabrics->where('delivery_date', '>=', $monthStart)
                                    ->where('delivery_date', '<=', $monthEnd)
                                    ->sum('total_amount_unit5');

            $monthlyFabricCosts = $fabrics->where('delivery_date', '>=', $monthStart)
                                        ->where('delivery_date', '<=', $monthEnd)
                                        ->sum('total_amount_unit5');

            $monthlySalaryCosts = $totalSalary;
            $monthlyExpenses = $monthlyFabricCosts + $monthlySalaryCosts;
            $monthlyProfit = $monthlyRevenue - $monthlyExpenses;

            $profitLossTrend[] = [
                'month' => $monthStart->format('M Y'),
                'revenue' => $monthlyRevenue,
                'expenses' => $monthlyExpenses,
                'profit' => $monthlyProfit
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
            'profitLossTrend'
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

        return view('admin.dashboard', compact('staff', 'attendances'   ));
    }
    
}
