<?php
namespace App\Http\Controllers;

use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        $query = Staff::query();

        // Search filter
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

        $staff = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.staff.index', compact('staff'));
    }

    public function dashboard(Request $request)
{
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

    $staffList = $query->orderBy('created_at', 'desc')->get();

    $totalStaff   = Staff::count();
    $activeStaff  = Staff::whereNull('end_date')->count();
    $morningStaff = Staff::whereIn('shift', ['day_08_20', 'day_09_18'])->count();
    $eveningStaff = Staff::where('shift', 'day_10_19')->count();
    $nightStaff   = Staff::where('shift', 'night_20_08')->count();

    if (\Schema::hasColumn('staff', 'status')) {
        $pendingCount  = Staff::where('status', 'pending')->count();
        $approvedCount = Staff::where('status', 'approved')->count();
    } else {
        $pendingCount  = null;
        $approvedCount = null;
    }

    return view('admin.dashboard', compact(
        'staffList',
        'totalStaff',
        'activeStaff',
        'morningStaff',
        'eveningStaff',
        'nightStaff',
        'pendingCount',
        'approvedCount'
    ));
}


    public function create()
    {
        return view('admin.staff.create');
    }

public function store(Request $request)
{
    $request->validate([
        'staff_id'   => 'required|unique:staff,staff_id',
        'full_name'  => 'required|string|unique:staff,full_name',
        'cnic'       => 'required|unique:staff,cnic',
        'phone'      => 'required',
        'designation'=> 'required',
        'salary'     => 'required|numeric',
        'image'      => 'nullable|image|max:2048',
    ], [
        'staff_id.unique'  => 'This Staff ID is already registered.',
        'full_name.unique' => 'This Name is already registered.',
        'cnic.unique'      => 'This CNIC is already registered.',
    ]);

    $staff = new Staff();
    $staff->staff_id = $request->staff_id;
    $staff->full_name = $request->full_name;
    $staff->phone = $request->phone;
    $staff->cnic = $request->cnic;
    $staff->gender = $request->gender;
    $staff->shift = $request->shift;
    $staff->designation = $request->designation;
    $staff->salary = $request->salary;
    $staff->joining_date = $request->joining_date;
    $staff->end_date = $request->end_date;

    if ($request->hasFile('image')) {
        $staff->image = $request->file('image')->store('staff_images', 'public');
    }

    $staff->save();

    return redirect()->route('admin.dashboard', ['active_section' => 'staff-register'])
                     ->with('success', 'Staff added successfully!');
}




    public function edit($id)
    {
        $staff = Staff::findOrFail($id);
        return view('admin.staff.edit', compact('staff'));
    }

    public function update(Request $request, $id)
    {
        $staff = Staff::findOrFail($id);

        $request->validate([
            'full_name' => 'required',
            'phone' => 'required',
            'cnic' => 'required|unique:staff,cnic,' . $staff->staff_id . ',staff_id',
            'gender' => 'required',
            'joining_date' => 'required|date',
            'shift' => 'required',
            'salary' => 'required|numeric',
            'designation' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->all();
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('staff_images', 'public');
        }

        $staff->update($data);

        return redirect()->route('admin.dashboard', ['active_section' => 'staff-register'])
                         ->with('success', 'Staff updated successfully!');
    }

public function destroy($id)
{
    $staff = Staff::findOrFail($id);

    if ($staff->image && file_exists(storage_path('app/public/'.$staff->image))) {
        unlink(storage_path('app/public/'.$staff->image));
    }

    $staff->delete();

    return redirect()->route('admin.dashboard', ['active_section' => 'staff-details'])
                     ->with('success', 'Staff deleted successfully!');
}

    public function show($id)
    {
        $staff = Staff::findOrFail($id);

        $fromDate = request('from_date');
        $toDate = request('to_date');

        if ($fromDate && $toDate) {
            $attendances = \App\Models\Attendance::where('staff_id', $staff->staff_id)
                ->whereBetween('date', [$fromDate, $toDate])
                ->orderBy('date', 'asc')
                ->paginate(31);

            $selectedDate = \Carbon\Carbon::parse($fromDate);
            $daysInPeriod = \Carbon\Carbon::parse($fromDate)->diffInDays(\Carbon\Carbon::parse($toDate)) + 1;
        } else {
            $attendances = \App\Models\Attendance::where('staff_id', $staff->staff_id)
                ->orderBy('date', 'asc')
                ->paginate(31);

            if ($attendances->isNotEmpty()) {
                $firstDate = $attendances->first()->date;
                $lastDate = $attendances->last()->date;
                $selectedDate = \Carbon\Carbon::parse($firstDate);

                $month = \Carbon\Carbon::parse($firstDate)->month;
                $year = \Carbon\Carbon::parse($firstDate)->year;

                $daysInPeriod = \Carbon\Carbon::create($year, $month)->daysInMonth;
            } else {
                $selectedDate = now();
                $daysInPeriod = $selectedDate->daysInMonth;
            }
        }

        $totalDays = $attendances->count();
        $presentDays = $attendances->where('status', 'Present')->count();
        $absentDays = $attendances->where('status', 'Absent')->count();
        $offDays = $attendances->whereIn('status', ['Off', 'Off Day'])->count();
        $leaveDays = $attendances->where('status', 'Leave')->count() +
                     $attendances->where('status', 'leave')->count();



        $totalWorkingHours = $attendances->sum('working_hours');
        $totalOvertime = $attendances->where('is_overtime', true)->count();
        $totalLate = $attendances->where('is_late', true)->count();

        $dailySalary = $staff->salary / $daysInPeriod;
        $salaryDeductions = $attendances->where('salary_deduct', true)->count() * $dailySalary;
        $netSalary = $staff->salary - $salaryDeductions;

        return view('admin.staff.show', compact(
            'staff',
            'attendances',
            'totalDays',
            'presentDays',
            'absentDays',
            'offDays',
            'leaveDays',
            'totalWorkingHours',
            'totalOvertime',
            'totalLate',
            'dailySalary',
            'salaryDeductions',
            'netSalary',
            'selectedDate',
            'fromDate',
            'toDate',
            'daysInPeriod'
        ));
    }

}
