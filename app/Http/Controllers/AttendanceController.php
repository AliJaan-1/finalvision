<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Imports\AttendanceImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Attendance;
use App\Models\Staff;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:2048',
        ]);

        try {
            \Log::info('Starting attendance import');
            Excel::import(new AttendanceImport, $request->file('file'));
            \Log::info('Attendance import completed successfully');

            $staffs = Staff::all();
            $today = Carbon::today();

            foreach ($staffs as $staff) {
                $attendance = Attendance::where('staff_id', $staff->staff_id)
                    ->whereDate('date', $today)
                    ->first();

                if (!$attendance) {
                    Attendance::create([
                        'staff_id' => $staff->staff_id,
                        'full_name' => $staff->full_name,
                        'date' => $today->toDateString(),
                        'status' => 'Absent',
                        'working_hours' => 0,
                        'time_in' => null,
                        'time_out' => null,
                        'salary_deduct' => true,
                    ]);
                }
            }

            $attendances = Attendance::whereDate('date', $today)->get();
            foreach ($attendances as $attendance) {
                $this->processAttendanceLogic($attendance);
            }

            return redirect()->route('admin.dashboard', ['active_section' => 'attendance'])->with('success', 'Attendance imported and processed successfully!');
        } catch (\Exception $e) {
            \Log::error('Attendance import failed: ' . $e->getMessage());
            return redirect()->route('admin.dashboard', ['active_section' => 'attendance'])
                ->with('error', 'Failed to import attendance: ' . $e->getMessage());
        }
    }

    public function index(Request $request)
    {
        $attendancesQuery = Attendance::orderBy('staff_id', 'asc')
            ->orderBy('date', 'asc');

        if ($request->filled('staff_id')) {
            $attendancesQuery->where('staff_id', $request->staff_id);
        }
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $attendancesQuery->whereBetween('date', [$request->from_date, $request->to_date]);
        } elseif ($request->filled('from_date')) {
            $attendancesQuery->where('date', '>=', $request->from_date);
        } elseif ($request->filled('to_date')) {
            $attendancesQuery->where('date', '<=', $request->to_date);
        }

        $attendances = $attendancesQuery->paginate(30)->appends($request->query());

        $activeSection = $request->input('active_section', 'attendance');

        return view('admin.dashboard', compact('attendances'))->with('active_section', $activeSection);
    }

    public function edit($id)
    {
        $attendance = Attendance::findOrFail($id);

        if ($attendance->working_hours < 0) {
            $attendance->working_hours = abs($attendance->working_hours);
        }

        return view('admin.attendance_edit', compact('attendance'));
    }
public function update(Request $request, $id)
{
    $attendance = Attendance::findOrFail($id);

    $request->validate([
        'status' => 'required|in:Present,Absent,Leave,Off Day,Half Day',
        'time_in' => 'nullable|date_format:H:i',
        'time_out' => 'nullable|date_format:H:i',
        'working_hours' => 'nullable|numeric',
        'date' => 'nullable|date',
    ]);

    $workingHours = $request->working_hours;
    if ($workingHours < 0) {
        $workingHours = abs($workingHours);
    }

    $attendance->status = $request->status;
    $attendance->time_in = $request->time_in;
    $attendance->time_out = $request->time_out;
    $attendance->working_hours = $workingHours;

    if ($request->filled('date')) {
        $attendance->date = $request->date;
    }

    if (in_array(strtolower($request->status), ['leave', 'off day', 'half day'])) {
        $attendance->salary_deduct = false;
    } elseif (strtolower($request->status) == 'absent') {
        $attendance->salary_deduct = true;
    } elseif (strtolower($request->status) == 'present') {
        $attendance->salary_deduct = false;
    }

    $attendance->save();

    return redirect()->route('admin.dashboard', ['active_section' => 'attendance'])
        ->with('success', 'Attendance updated successfully.');
}

    public function calculateSalary($month)
    {
        $staffs = Staff::all();
        $salaries = [];

        foreach ($staffs as $staff) {
            $totalDays = Carbon::parse($month)->daysInMonth;

            $attendances = Attendance::where('staff_id', $staff->staff_id)
                ->whereMonth('date', Carbon::parse($month)->month)
                ->whereYear('date', Carbon::parse($month)->year)
                ->get();

            $absents = $attendances->where('status', 'Absent')->where('salary_deduct', true)->count();
            $dailySalary = $staff->salary / $totalDays;
            $deduction = $absents * $dailySalary;
            $netSalary = $staff->salary - $deduction;

            $salaries[] = [
                'staff' => $staff->full_name,
                'total_salary' => $staff->salary,
                'absents' => $absents,
                'deduction' => round($deduction, 2),
                'net_salary' => round($netSalary, 2),
            ];
        }

        return view('admin.dashboard', compact('salaries', 'month'));
    }

    public function destroy($staff_id)
    {
        Attendance::where('staff_id', $staff_id)->delete();
        return redirect()->route('admin.dashboard', ['active_section' => 'attendance'])->with('success', 'All attendance records for this staff deleted successfully.');
    }

    public function clear()
    {
        Attendance::truncate();
        return redirect()->route('admin.dashboard', ['active_section' => 'attendance'])->with('success', 'All attendance records cleared successfully.');
    }

    public function export(Request $request)
    {
        $filename = 'attendance_' . now()->format('Y-m-d_H-i-s') . '.xlsx';

        return Excel::download(new \App\Exports\AttendanceExport($request), $filename);
    }

    private function processAttendanceLogic(Attendance $attendance)
    {
        $staff = Staff::find($attendance->staff_id);
        
        if (!$staff) return;

        $timeIn = $attendance->time_in ? Carbon::parse($attendance->date . ' ' . $attendance->time_in) : null;
        $timeOut = $attendance->time_out ? Carbon::parse($attendance->date . ' ' . $attendance->time_out) : null;

        if ($timeIn && $timeIn->hour < 5) $timeIn->subDay();
        if ($timeOut && $timeOut->hour < 5) $timeOut->subDay();

        switch ($staff->shift) {
            case '08:00-20:00':
                $shiftStart = Carbon::parse($attendance->date . ' 08:00:00');
                $shiftEnd   = Carbon::parse($attendance->date . ' 20:00:00');
                break;
            case '20:00-08:00':
                $shiftStart = Carbon::parse($attendance->date . ' 20:00:00');
                $shiftEnd   = Carbon::parse($attendance->date . ' 08:00:00')->addDay();
                break;
            case '09:00-18:00':
                $shiftStart = Carbon::parse($attendance->date . ' 09:00:00');
                $shiftEnd   = Carbon::parse($attendance->date . ' 18:00:00');
                break;
            case '10:00-19:00':
                $shiftStart = Carbon::parse($attendance->date . ' 10:00:00');
                $shiftEnd   = Carbon::parse($attendance->date . ' 19:00:00');
                break;
            default:
                $shiftStart = Carbon::parse($attendance->date . ' 08:00:00');
                $shiftEnd   = Carbon::parse($attendance->date . ' 20:00:00');
        }

        // Case 1: No IN/OUT
        if (!$timeIn && !$timeOut) {
            $isSunday = Carbon::parse($attendance->date)->dayOfWeek === 0;

            if (in_array($staff->shift, ['09:00-18:00','10:00-19:00']) && $isSunday) {
                $attendance->status = 'Off Day';
                $attendance->salary_deduct = false;
            } 

            else {
                $attendance->status = 'Absent';
                $attendance->salary_deduct = true;
            }

            $attendance->time_in = null;
            $attendance->time_out = null;
            $attendance->working_hours = 0;
            $attendance->is_late = false;
            $attendance->is_overtime = false;
        }
        // Case 2: Only IN (no OUT)
        elseif ($timeIn && !$timeOut) {
            $attendance->time_in = $timeIn->format('H:i:s');
            $attendance->time_out = null;
            $attendance->working_hours = 0;
            $attendance->status = 'Present';
            $attendance->is_late = $timeIn->gt($shiftStart);
            $attendance->is_overtime = false;
            $attendance->salary_deduct = false;
        }
        // Case 3: Only OUT (no IN)
        elseif (!$timeIn && $timeOut) {
            $attendance->time_in = null;
            $attendance->time_out = $timeOut->format('H:i:s');
            $attendance->working_hours = 0;
            $attendance->status = 'Present';
            $attendance->is_late = false;
            $attendance->is_overtime = false;
            $attendance->salary_deduct = false;
        }
        // Case 4: Both IN and OUT
        else {
            if ($timeOut->lt($timeIn)) $timeOut->addDay();
            $minutes = $timeOut->diffInMinutes($timeIn);
            $hours = round($minutes / 60, 2);

            $hours = abs($hours);

            $attendance->time_in = $timeIn->format('H:i:s');
            $attendance->time_out = $timeOut->format('H:i:s');
            $attendance->working_hours = $hours;
            $attendance->status = 'Present';
            $attendance->is_late = $timeIn->gt($shiftStart);
            $attendance->is_overtime = $hours > 8;
            $attendance->salary_deduct = false;
        }
        
    $attendance->deduction = 0;
    $daysInMonth = Carbon::parse($attendance->date)->daysInMonth;
    $dailySalary = $staff->salary / $daysInMonth;

    if ($attendance->status === 'Absent' && $attendance->salary_deduct) {
        $attendance->deduction = $dailySalary;
    } elseif ($attendance->status === 'Late' && $attendance->salary_deduct) {
        $attendance->deduction = $dailySalary * 0.5;
    } elseif (in_array(strtolower($attendance->status), ['leave', 'off day', 'half day'])) {
        $attendance->deduction = 0;
    } else {
        $attendance->deduction = 0;
    }

    
        $attendance->save();
    }
    
}
