<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Attendance;
use App\Models\Staff;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $selectedStaffId = $request->string('staff_id')->toString();
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');
        $month = (int) $request->get('month', now()->month);
        $year = (int) $request->get('year', now()->year);

        $staffRecord = null;
        $attendances = collect();
        $baseSalary = 0;

        if ($selectedStaffId) {
            $staffRecord = Staff::find($selectedStaffId);

            if ($staffRecord) {
                if ($fromDate && $toDate) {
                    $start = Carbon::parse($fromDate)->startOfDay();
                    $end = Carbon::parse($toDate)->endOfDay();
                } else {
                    $start = Carbon::create($year, $month, 1)->startOfDay();
                    $end = Carbon::create($year, $month, 1)->endOfMonth()->endOfDay();
                }

                $attendances = Attendance::where('staff_id', $staffRecord->staff_id)
                    ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
                    ->orderBy('date', 'asc')
                    ->get();

                $baseSalary = (float) $staffRecord->salary;

                $attendances->transform(function ($a) use ($staffRecord) {
                    $mins = (int) round(abs((float) ($a->working_hours ?? 0)) * 60);
                    $h = intdiv($mins, 60);
                    $m = $mins % 60;
                    $a->formatted_working_hours = sprintf('%dh %02dm', $h, $m);

                    $daysInMonth = Carbon::parse($a->date)->daysInMonth;
                    $dailySalary = $daysInMonth > 0 ? ((float) $staffRecord->salary) / $daysInMonth : 0;
                    $status = strtolower((string) $a->status);
                    $shouldDeduct = (bool) ($a->salary_deduct ?? false);

                    $computed = 0.0;
                    if ($status === 'absent' && $shouldDeduct) {
                        $computed = $dailySalary;
                    } elseif ($status === 'late' && $shouldDeduct) {
                        $computed = $dailySalary * 0.5;
                    } else {
                        $computed = 0.0;
                    }

                    if (!isset($a->deduction) || (float) $a->deduction !== (float) $computed) {
                        $a->deduction = $computed;
                        try { $a->save(); } catch (\Throwable $e) { }
                    }

                    $a->final_deduction = (float) $a->deduction;
                    return $a;
                });
            }
        }

        $totalDeduction = $attendances->sum('final_deduction');
        $finalSalary = $baseSalary - $totalDeduction;

        $years = range(now()->year, now()->year - 5);

        return view('admin.staff.dashboard', [
            'staff' => $staffRecord,
            'attendances' => $attendances,
            'month' => $month,
            'year' => $year,
            'years' => $years,
            'baseSalary' => $baseSalary,
            'totalDeduction' => $totalDeduction,
            'finalSalary' => $finalSalary,
            'selectedStaffId' => $selectedStaffId,
            'fromDate' => $fromDate,
            'toDate' => $toDate,
        ]);
    }
}
