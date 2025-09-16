<?php

namespace App\Imports;

use App\Models\Attendance;
use App\Models\Staff;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Collection;

class AttendanceImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        \Log::info('AttendanceImport: Starting import with ' . count($rows) . ' rows');

        $staffAttendances = [];
        $allDates = [];
        $uploadedStaffIds = [];

        foreach ($rows as $index => $row) {
            if ($index == 0) continue;
            $name = $row[2] ?? null;
            $time = $row[3] ?? null;

            if (!$name || !$time) continue;

            $staff = Staff::where('full_name', $name)->first();
            if (!$staff) continue;

            $uploadedStaffIds[] = $staff->staff_id;

            try {
                $dateTime = Carbon::parse($time);
            } catch (\Exception $e) {
                \Log::error("Invalid time format: " . $time);
                continue;
            }

            if ($dateTime->hour < 5) {
                $dateTime->subDay();
            }

            $date = $dateTime->toDateString();
            $timeOnly = $dateTime->format("H:i:s");
            $allDates[] = $date;

            if (!isset($staffAttendances[$staff->staff_id][$date])) {
                $staffAttendances[$staff->staff_id][$date] = [
                    'staff' => $staff,
                    'date' => $date,
                    'entries' => [],
                    'shift' => $staff->shift,
                    'status' => 'Absent',
                ];
            }

            $staffAttendances[$staff->staff_id][$date]['entries'][] = $timeOnly;
        }

        foreach ($staffAttendances as $staffId => $dates) {
            foreach ($dates as $date => $data) {
                $staff = $data['staff'];
                $entries = array_unique($data['entries']);
                sort($entries);

                [$shiftStart, $shiftEnd] = $this->getShiftTimes($date, $staff->shift);

                $timeIn = null;
                $timeOut = null;

                if (count($entries) === 1) {
                    $entryTime = $entries[0];
                    $hour = (int)explode(':', $entryTime)[0];

                    if ($hour < 12) {
                        $timeIn = $entryTime;
                    } else {
                        $timeOut = $entryTime;
                    }
                    $data['status'] = 'Present';
                } elseif (count($entries) > 1) {
                    $timeIn = $entries[0];
                    $timeOut = end($entries);
                    $data['status'] = 'Present';
                } else {
                    $data['status'] = 'Absent';
                }

                // Working hours
                $workingHours = 0;
                $isLate = false;
                $isOvertime = false;

                if ($timeIn && $timeOut) {
                    $start = Carbon::parse("{$date} {$timeIn}");
                    $end = Carbon::parse("{$date} {$timeOut}");
                    if ($end->lt($start)) $end->addDay();

                    $workingHours = round($end->diffInMinutes($start) / 60, 2);
                    $isLate = $start->gt($shiftStart);
                    $isOvertime = $workingHours > 8;
                }

                $attendance = Attendance::firstOrNew([
                    'staff_id' => $staffId,
                    'date' => $date,
                ]);

                $attendance->staff_id = $staffId;
                $attendance->full_name = $staff->full_name;
                $attendance->date = $date;
                $attendance->time_in = $timeIn;
                $attendance->time_out = $timeOut;
                $attendance->working_hours = $workingHours;
                $attendance->is_late = $isLate;
                $attendance->is_overtime = $isOvertime;
                $attendance->status = $data['status'];
                $attendance->salary_deduct = ($data['status'] === 'Absent');

                $attendance->save();
            }
        }

        $this->markAbsentAndWeekend($allDates, array_unique($uploadedStaffIds));

        \Log::info('AttendanceImport: Import process completed');
    }

    private function getShiftTimes($date, $shift)
    {
        switch ($shift) {
            case 'day_08_20':
                return [Carbon::parse("{$date} 08:00:00"), Carbon::parse("{$date} 20:00:00")];
            case 'night_20_08':
                return [Carbon::parse("{$date} 20:00:00"), Carbon::parse("{$date} 08:00:00")->addDay()];
            case 'day_09_18':
                return [Carbon::parse("{$date} 09:00:00"), Carbon::parse("{$date} 18:00:00")];
            case 'day_10_19':
                return [Carbon::parse("{$date} 10:00:00"), Carbon::parse("{$date} 19:00:00")];
            default:
                return [Carbon::parse("{$date} 08:00:00"), Carbon::parse("{$date} 20:00:00")];
        }
    }

    private function markAbsentAndWeekend($allDates, $uploadedStaffIds = [])
    {
        if (empty($allDates)) return;

        $startDate = min($allDates);
        $endDate = max($allDates);

        $period = new \DatePeriod(
            new \DateTime($startDate),
            new \DateInterval('P1D'),
            (new \DateTime($endDate))->modify('+1 day')
        );

        $staffs = empty($uploadedStaffIds) ? Staff::all() : Staff::whereIn('staff_id', $uploadedStaffIds)->get();

        foreach ($period as $date) {
            $dateStr = $date->format('Y-m-d');
            $carbonDate = Carbon::parse($dateStr);

            foreach ($staffs as $staff) {
                $exists = Attendance::where('staff_id', $staff->staff_id)
                    ->where('date', $dateStr)
                    ->exists();

                if ($exists) continue;

                $attendance = new Attendance();
                $attendance->staff_id = $staff->staff_id;
                $attendance->full_name = $staff->full_name;
                $attendance->date = $dateStr;
                $attendance->time_in = null;
                $attendance->time_out = null;
                $attendance->working_hours = 0;
                $attendance->is_late = false;
                $attendance->is_overtime = false;

                if ($carbonDate->isSunday() && in_array($staff->shift, ['day_09_18', 'day_10_19'])) {
                    $attendance->status = 'Off Day';
                    $attendance->salary_deduct = false;
                } else {
                    $attendance->status = 'Absent';
                    $attendance->salary_deduct = true;
                }

                $attendance->save();
            }
        }
    }
}
