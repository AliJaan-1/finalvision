<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\FabricController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Staff\DashboardController;
use App\Http\Controllers\HomeController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [HomeController::class, 'dashboard'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store']);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'isAdmin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

    Route::get('/admin/fabric/index', [FabricController::class, 'index'])->name('admin.fabric.index');
    Route::post('/admin/fabric/store', [FabricController::class, 'store'])->name('admin.fabric.store');
    Route::delete('/admin/fabric/destroy/{id}', [FabricController::class, 'destroy'])->name('admin.fabric.destroy');
    Route::get('/admin/fabric/monthly', [FabricController::class, 'monthlyForm'])->name('admin.fabric.monthly.form');
    Route::post('/admin/expenses/save', [FabricController::class, 'saveExpenses'])->name('admin.expenses.save');
    Route::get('/reports/staff', [AdminController::class, 'staffReport'])->name('reports.staff');
    Route::get('/reports/attendance', [AdminController::class, 'attendanceReport'])->name('reports.attendance');
    Route::get('/reports/salary', [AdminController::class, 'salaryReport'])->name('reports.salary');


    Route::prefix('admin')->group(function () {
        Route::resource('staff', StaffController::class);
    });
    Route::post('/admin/approve/{id}', [AdminController::class, 'approve'])->name('admin.approve');
    Route::delete('/admin/reject/{id}', [AdminController::class, 'reject'])->name('admin.reject');

    Route::prefix('attendance')->group(function () {
        Route::get('/', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::get('/edit/{id}', [AttendanceController::class, 'edit'])->name('attendance.edit');
        Route::put('/update/{id}', [AttendanceController::class, 'update'])->name('attendance.update');
        Route::get('/punch/{staffId}/{type}', [AttendanceController::class, 'punch'])->name('attendance.punch');
        Route::post('/import', [AttendanceController::class, 'import'])->name('attendance.import');
        Route::get('/export', [AttendanceController::class, 'export'])->name('attendance.export');
        Route::delete('/clear', [AttendanceController::class, 'clear'])->name('attendance.clear');
        Route::delete('/attendance/{staff_id}', [AttendanceController::class, 'destroy'])->name('attendance.destroy');
        Route::post('/create-sunday', [AttendanceController::class, 'createSundayRecords'])->name('attendance.createSunday');
    });

    Route::prefix('reports')->group(function () {
        Route::get('/staff', [AdminController::class, 'staffReport'])->name('reports.staff');
        Route::get('/attendance', [AdminController::class, 'attendanceReport'])->name('reports.attendance');
        Route::get('/salary', [AdminController::class, 'salaryReport'])->name('reports.salary');
        Route::get('/fabric', [AdminController::class, 'fabricReport'])->name('reports.fabric');
    });
});

Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');

Route::middleware(['auth', 'role:staff'])->group(function () {
    Route::get('/staff/dashboard', [DashboardController::class, 'index'])->name('staff.dashboard');
});

require __DIR__ . '/auth.php';
