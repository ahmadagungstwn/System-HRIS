<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\PresencesController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TaskController;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('role:Manager,Developer,Sales');
    Route::get('/dashboard/presence', [DashboardController::class, 'presence']);

    // handle leave requests
    Route::resource('/leave-requests', LeaveRequestController::class)->middleware('role:Manager,Developer,Sales');
    Route::get('/leave-requests/confirm/{id}', [LeaveRequestController::class, 'confirm'])->name('leave-requests.confirm')->middleware('role:Manager');
    Route::get('/leave-requests/reject/{id}', [LeaveRequestController::class, 'reject'])->name('leave-requests.reject')->middleware('role:Manager');

    // handle payroll routes
    Route::resource('/payrolls', PayrollController::class)->middleware('role:Manager,Developer,Sales');
    Route::get('/payrolls/{payroll}/print', [PayrollController::class, 'print'])->name('payrolls.print')->middleware('role:Manager,Developer,Sales');

    // handle presences routes
    Route::resource('/presences', PresencesController::class)->middleware('role:Manager,Developer,Sales');

    // handle role routes
    Route::resource('/roles', RoleController::class)->middleware('role:Manager');

    // handle department routes
    Route::resource('/departments', DepartmentController::class)->middleware('role:Manager');

    // handle employee routes
    Route::resource('/employees', EmployeeController::class)->middleware('role:Manager');

    // handle task routes
    Route::resource('/tasks', TaskController::class)->middleware('role:Manager,Developer,Sales');
    Route::get('/tasks/done/{id}', [TaskController::class, 'done'])->name('tasks.done')->middleware('role:Manager,Developer,Sales');
    Route::get('/tasks/pending/{id}', [TaskController::class, 'pending'])->name('tasks.pending')->middleware('role:Manager,Developer,Sales');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
