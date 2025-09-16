<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Attendance extends Model
{
    use HasFactory;

  protected $fillable = [
    'staff_id', 'full_name', 'date', 'time_in', 'time_out',
    'working_hours', 'is_late', 'is_overtime', 'status', 'salary_deduct',
    'missing_in', 'missing_out'
];

      public function staff() {
        return $this->belongsTo(Staff::class, 'staff_id', 'staff_id');
    }

    public function getFormattedWorkingHoursAttribute()
    {
        $hours = $this->working_hours;

        if ($hours == 0 || $hours == null) {
            return '0 hours 0 minutes';
        }

        $hours = abs($hours);

        $hoursInt = floor($hours);
        $minutes = round(($hours - $hoursInt) * 60);

        return $hoursInt . ' hours ' . $minutes . ' minutes';
    }
}
