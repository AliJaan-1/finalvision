<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonthlyStatement extends Model
{
    use HasFactory;

    protected $fillable = [
        'total_profit',
        'rent',
        'miscellaneous',
        'salaries',
        'thread',
        'electricity',
        'calendar',
        'final_total',
    ];
}
