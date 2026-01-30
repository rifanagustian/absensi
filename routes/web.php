<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/features', function () {
    return view('features');
})->name('features');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        $role = auth()->user()->role;
        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($role === 'coordinator') {
            return redirect()->route('coordinator.dashboard');
        }
        return redirect()->route('user.dashboard');
    })->name('dashboard');

    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', [App\Http\Controllers\AdminController::class, 'index'])->name('admin.dashboard');
        Route::resource('admin/users', App\Http\Controllers\AdminUserManagementController::class)->names('admin.users');
        Route::patch('admin/divisions/{division}/toggle-manual', [App\Http\Controllers\DivisionController::class, 'toggleManual'])->name('admin.divisions.toggle-manual');
        Route::resource('admin/divisions', App\Http\Controllers\DivisionController::class)->names('admin.divisions');
        Route::get('admin/manual-attendance', [App\Http\Controllers\AdminController::class, 'manualIndex'])->name('admin.manual.index');
        Route::patch('admin/manual-attendance/{attendance}', [App\Http\Controllers\AdminController::class, 'manualUpdate'])->name('admin.manual.update');
        Route::resource('admin/announcements', App\Http\Controllers\AdminAnnouncementController::class)->names('admin.announcements');
        Route::post('admin/maintenance/toggle', [App\Http\Controllers\AdminController::class, 'toggleMaintenance'])->name('admin.maintenance.toggle');
    });
    Route::middleware('role:user')->group(function () {
        Route::get('/user/dashboard', [App\Http\Controllers\UserDashboardController::class, 'index'])->name('user.dashboard');
        Route::get('/user/manual-attendance', [App\Http\Controllers\UserManualAttendanceController::class, 'index'])->name('user.manual.index');
        Route::post('/user/manual-attendance/sign', [App\Http\Controllers\UserManualAttendanceController::class, 'storeSignature'])->name('user.manual.sign');
    });
    
    Route::middleware(['auth', 'verified'])->group(function () {
        Route::get('/coordinator/dashboard', [App\Http\Controllers\CoordinatorController::class, 'index'])->name('coordinator.dashboard');
        Route::get('/coordinator/attendance', [App\Http\Controllers\CoordinatorController::class, 'attendance'])->name('coordinator.attendance');
        Route::get('/coordinator/attendance/export', [App\Http\Controllers\CoordinatorController::class, 'export'])->name('coordinator.attendance.export');
        Route::get('/coordinator/attendance/print', [App\Http\Controllers\CoordinatorController::class, 'exportPdf'])->name('coordinator.attendance.print');
        Route::get('/coordinator/permissions', [App\Http\Controllers\CoordinatorController::class, 'permissions'])->name('coordinator.permissions');
        Route::patch('/coordinator/permissions/{attendance}', [App\Http\Controllers\CoordinatorController::class, 'updatePermission'])->name('coordinator.permissions.update');
        Route::get('/coordinator/manual-attendance', [App\Http\Controllers\CoordinatorController::class, 'manualCreate'])->name('coordinator.manual.create');
        Route::post('/coordinator/manual-attendance', [App\Http\Controllers\CoordinatorController::class, 'manualStore'])->name('coordinator.manual.store');
    });

    Route::get('/attendance', [App\Http\Controllers\AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/attendance', [App\Http\Controllers\AttendanceController::class, 'store'])->name('attendance.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
