<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonthlyStatement extends Model
{
    use HasFactory;

    protected $fillable = [
        'rent_expense',
        'miscellaneous_expense',
        'salaries_expense',
        'thread_expense',
        'electricity_expense',
        'calendar_expense',
        'total_expenses',
        'category',
    ];
}
