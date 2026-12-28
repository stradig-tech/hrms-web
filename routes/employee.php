<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Employee\EmployeeController;
use App\Http\Controllers\Employee\LeaveController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\ProfileController;

Route::get('/dashboard', [EmployeeController::class, 'dashboard'])->name('employee.dashboard');

// Profile
Route::get('/profile', [ProfileController::class, 'profile'])->name('employee.profile');
Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('employee.edit');
Route::put('/profile', [ProfileController::class, 'update'])->name('employee.update');
Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('employee.profile.photo.update');
Route::delete('/profile/photo', [ProfileController::class, 'removePhoto'])->name('employee.profile.photo.remove');
Route::post('/logout', [AdminAuthController::class, 'logout'])->name('employee.logout');

// Leave (static routes before {leave})
Route::get('/leave', [LeaveController::class, 'create'])->name('employee.leave.create');
Route::post('/leave_request', [LeaveController::class, 'store'])->name('employee.leave_request.store');
Route::get('/leave/history', [EmployeeController::class, 'leave_history'])->name('employee.leave.history');
Route::get('/leave/{leave}/edit', [LeaveController::class, 'edit'])->name('employee.leave.edit');
Route::put('/leave/{leave}', [LeaveController::class, 'update'])->name('employee.leave.update');

// Notifications
Route::patch('/notifications/mark-all-read', [EmployeeController::class, 'markAllNotificationsRead'])->name('employee.notifications.mark-all-read');
Route::patch('/notifications/{id}/read', [EmployeeController::class, 'markNotificationRead'])->name('employee.notifications.read');
Route::get('/notifications', [EmployeeController::class, 'notificationsIndex'])->name('employee.notifications.index');
