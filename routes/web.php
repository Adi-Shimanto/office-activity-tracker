<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\MeetingController;
use App\Http\Controllers\DashboardController; // Add this line
use Illuminate\Support\Facades\Route;

// Landing page (confirmed as /) with named route 'home'
Route::get('/', function () {
    return view('landing');
})->name('home');

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard'); // Updated line

// Public route for employee profile
Route::get('/employee-profile/{id}', [ProfileController::class, 'showEmployeeProfile'])->name('employee.profile');

// Authenticated routes
Route::middleware(['auth'])->group(function () {
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Attendance routes
    Route::post('/attendance/mark', [AttendanceController::class, 'markAttendance'])->name('attendance.mark');
    Route::get('/attendance/report', [AttendanceController::class, 'viewReport'])->name('attendance.report');

    // Task routes
    Route::prefix('tasks')->group(function () {
        Route::get('/', [TaskController::class, 'index'])->name('tasks.index');
        Route::get('/create', [TaskController::class, 'create'])->name('tasks.create');         
        Route::post('/', [TaskController::class, 'store'])->name('tasks.store');
        Route::get('/{id}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
        Route::put('/{id}', [TaskController::class, 'update'])->name('tasks.update');
        Route::delete('/{id}', [TaskController::class, 'destroy'])->name('tasks.destroy');
        Route::get('/my-tasks', [TaskController::class, 'myTasks'])->name('tasks.my-tasks');
        Route::post('/{id}/mark-completed', [TaskController::class, 'markCompleted'])->name('tasks.mark-completed');
    });

    // Meeting routes for all authenticated users
    Route::get('/my-meetings', [MeetingController::class, 'myMeetings'])->name('meetings.my');

    // Admin-specific routes
    Route::middleware(['role:admin'])->group(function () {
        // Admin employee profiles routes
        Route::get('/admin/employees', [ProfileController::class, 'adminViewEmployees'])->name('admin.employees');
        Route::get('/admin/employees/{id}/edit', [ProfileController::class, 'editEmployee'])->name('admin.employees.edit');
        Route::put('/admin/employees/{id}', [ProfileController::class, 'updateEmployee'])->name('admin.employees.update');
        Route::delete('/admin/employees/{id}', [ProfileController::class, 'destroyEmployee'])->name('admin.employees.destroy');

        // Admin meetings routes
        Route::get('/meetings', [MeetingController::class, 'index'])->name('meetings.index');
        Route::get('/meetings/create', [MeetingController::class, 'create'])->name('meetings.create');
        Route::post('/meetings', [MeetingController::class, 'store'])->name('meetings.store');
        Route::get('/meetings/{meeting}/edit', [MeetingController::class, 'edit'])->name('meetings.edit');
        Route::put('/meetings/{meeting}', [MeetingController::class, 'update'])->name('meetings.update');
        Route::delete('/meetings/{meeting}', [MeetingController::class, 'destroy'])->name('meetings.destroy');
    });
});

// Add these routes for the search feature
Route::get('/search-employee-suggestions', [ProfileController::class, 'searchEmployeeSuggestions'])->name('search.employee.suggestions');
Route::get('/search-employee', [ProfileController::class, 'searchEmployee'])->name('search.employee');

require __DIR__ . '/auth.php';