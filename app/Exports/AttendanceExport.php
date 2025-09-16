<?php

namespace App\Exports;

use App\Models\Attendance;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Http\Request;

class AttendanceExport implements FromCollection, WithHeadings
{
    protected $request;

    public function __construct(Request $request = null)
    {
        $this->request = $request;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $query = Attendance::query();

        // Apply filters if request is provided
        if ($this->request) {
            if ($this->request->filled('staff_id')) {
                $query->where('staff_id', $this->request->staff_id);
            }
            if ($this->request->filled('from_date') && $this->request->filled('to_date')) {
                $query->whereBetween('date', [$this->request->from_date, $this->request->to_date]);
            } elseif ($this->request->filled('from_date')) {
                $query->where('date', '>=', $this->request->from_date);
            } elseif ($this->request->filled('to_date')) {
                $query->where('date', '<=', $this->request->to_date);
            }
        }

        return $query->orderBy('date', 'desc')
                    ->orderBy('staff_id', 'asc')
                    ->get()
                    ->map(function ($attendance) {
                        return [
                            'Staff ID' => $attendance->staff_id,
                            'Full Name' => $attendance->full_name,
                            'Date' => $attendance->date,
                            'Time In' => $attendance->time_in,
                            'Time Out' => $attendance->time_out,
                            'Working Hours' => $attendance->working_hours,
                            'Status' => $attendance->status,
                            'Is Late' => $attendance->is_late ? 'Yes' : 'No',
                            'Is Overtime' => $attendance->is_overtime ? 'Yes' : 'No',
                            'Salary Deduct' => $attendance->salary_deduct ? 'Yes' : 'No',
                            'Deduction Amount' => $attendance->deduction ?? 0,
                        ];
                    });
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'Staff ID',
            'Full Name',
            'Date',
            'Time In',
            'Time Out',
            'Working Hours',
            'Status',
            'Is Late',
            'Is Overtime',
            'Salary Deduct',
            'Deduction Amount',
        ];
    }
}
