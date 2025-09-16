<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\FabricController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

// Default Laravel Dashboard (for normal users, if needed)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Register
Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store']);

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin Routes (Only Admin Access)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'isAdmin'])->group(function () {

    // ✅ Main Admin Dashboard
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

    Route::get('/admin/fabric/index', [FabricController::class, 'index'])->name('admin.fabric.index');
    Route::post('/admin/fabric/store', [FabricController::class, 'store'])->name('admin.fabric.store');
Route::get('/admin/fabric/monthly', [FabricController::class, 'monthlyForm'])
    ->name('admin.fabric.monthly.form');
    Route::post('/admin/expenses/save', [FabricController::class, 'saveExpenses'])->name('admin.expenses.save');

Route::post('/admin/statement/store', [FabricController::class, 'storeMonthlyStatement'])
    ->name('admin.statement.store');
    Route::resource('staff', StaffController::class);
    

    // ✅ Approve / Reject Staff
    Route::post('/admin/approve/{id}', [AdminController::class, 'approve'])->name('admin.approve');
    Route::delete('/admin/reject/{id}', [AdminController::class, 'reject'])->name('admin.reject');

    // ✅ Attendance Management
    Route::prefix('attendance')->group(function () {
        Route::get('/', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::get('/edit/{id}', [AttendanceController::class, 'edit'])->name('attendance.edit');
        Route::put('/update/{id}', [AttendanceController::class, 'update'])->name('attendance.update');

        // Punch (Check-In / Check-Out)
        Route::get('/punch/{staffId}/{type}', [AttendanceController::class, 'punch'])->name('attendance.punch');

        // Import / Export Excel
        Route::post('/import', [AttendanceController::class, 'import'])->name('attendance.import');
        Route::get('/export', [AttendanceController::class, 'export'])->name('attendance.export');
        Route::delete('/clear', [AttendanceController::class, 'clear'])->name('attendance.clear');
        Route::delete('/attendance/{staff_id}', [AttendanceController::class, 'destroy'])->name('attendance.destroy');
        Route::post('/create-sunday', [AttendanceController::class, 'createSundayRecords'])->name('attendance.createSunday');

    });

    // ✅ Reports Management
    Route::prefix('reports')->group(function () {
        Route::get('/staff', [AdminController::class, 'staffReport'])->name('reports.staff');
        Route::get('/attendance', [AdminController::class, 'attendanceReport'])->name('reports.attendance');
        Route::get('/salary', [AdminController::class, 'salaryReport'])->name('reports.salary');
        Route::get('/fabric', [AdminController::class, 'fabricReport'])->name('reports.fabric');
    });
});


require __DIR__ . '/auth.php';
