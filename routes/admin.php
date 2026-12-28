<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\SidebarController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\LeaveTypeController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\ProfileController;

Route::get('/dashboard', [SidebarController::class, 'dashbooard'])->name('admin.dashboard');
Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
Route::get('/profile', [ProfileController::class, 'profile'])->name('admin.profile');
Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('admin.profile.photo.update');
Route::delete('/profile/photo', [ProfileController::class, 'removePhoto'])->name('admin.profile.photo.remove');

// Branding & Logo Settings
Route::get('/settings/branding', [SettingController::class, 'editBranding'])->name('admin.settings.branding');
Route::post('/settings/branding/logo', [SettingController::class, 'updateLogo'])->name('admin.settings.logo.update');
Route::delete('/settings/branding/logo', [SettingController::class, 'resetLogo'])->name('admin.settings.logo.reset');

// Department Routes
Route::get('/department', [DepartmentController::class, 'index'])->name('admin.department.index');
Route::get('/department/create', [DepartmentController::class, 'create'])->name('admin.department.create');
Route::post('/department/quick-store', [DepartmentController::class, 'quickStore'])->name('admin.department.quick-store');
Route::post('/department', [DepartmentController::class, 'store'])->name('admin.department.store');
Route::get('/department/{id}/edit', [DepartmentController::class, 'edit'])->name('admin.department.edit');
Route::put('/department/{id}', [DepartmentController::class, 'update'])->name('admin.department.update');
Route::delete('/department/{id}', [DepartmentController::class, 'destroy'])->name('admin.department.destroy');

// Employee & Activity Routes
Route::get('/employee', [SidebarController::class, 'Employee'])->name('admin.employee.index');
Route::get('/employee/export-csv', [EmployeeController::class, 'exportCsv'])->name('admin.employee.export-csv');
Route::get('/employee/create', [EmployeeController::class, 'create'])->name('admin.employee.create');
Route::post('/employee', [EmployeeController::class, 'store'])->name('admin.employee.store');
Route::get('/employee/{employee}', [EmployeeController::class, 'show'])->name('admin.employee.show');
Route::get('/employee/{employee}/export-csv', [EmployeeController::class, 'empexportCsv'])->name('admin.employee.export.csv');
Route::get('/employee/{employee}/edit', [EmployeeController::class, 'edit'])->name('admin.employee.edit');
Route::put('/employee/{employee}', [EmployeeController::class, 'update'])->name('admin.employee.update');
Route::delete('/employee/{employee}', [EmployeeController::class, 'destroy'])->name('admin.employee.destroy');
Route::put('/employee/{employee}/approve', [EmployeeController::class, 'approve'])->name('admin.employee.approve');
Route::put('/employee/{employee}/reject', [EmployeeController::class, 'reject'])->name('admin.employee.reject');
Route::get('/employee/{employee}/creation', [EmployeeController::class, 'EmployeeCreationIndex'])->name('admin.employee.creation_index');
Route::get('/employee/{employee}/request-view', [EmployeeController::class, 'EmployeeCreationView'])->name('admin.employee.creation_view');

Route::get('/teamlead', [SidebarController::class, 'TeamLead'])->name('admin.teamlead.index');
Route::get('/employee-activity', [SidebarController::class, 'employee_activity'])->name('admin.employee_activity.index');
Route::get('/employee-leave', [SidebarController::class, 'employee_leave'])->name('admin.employee_leave.index');

// Team Lead Assignment Routes
Route::post('/tl-assignment/{employee}/toggle', [EmployeeController::class, 'toggleTeamLead'])->name('admin.tl-assignment.toggle');
Route::put('/tl-assignment/{id}/approve', [EmployeeController::class, 'approveTlRequest'])->name('admin.tl-assignment.approve');
Route::put('/tl-assignment/{id}/reject', [EmployeeController::class, 'rejectTlRequest'])->name('admin.tl-assignment.reject');

// Notification Routes
Route::get('/notifications', [NotificationController::class, 'index'])->name('admin.notifications.index');
Route::put('/notifications/{id}/mark-as-read', [NotificationController::class, 'markAsRead'])->name('admin.notifications.markAsRead');

// Leave Types
Route::get('/leave_index', [LeaveTypeController::class, 'index'])->name('admin.leave.index');
Route::get('/leave_create', [LeaveTypeController::class, 'create'])->name('admin.leave.create');
Route::get('/leave-types/{leaveType}/edit', [LeaveTypeController::class, 'edit'])->name('admin.leave.edit');
Route::post('/leave_store', [LeaveTypeController::class, 'store'])->name('admin.leave.store');
Route::put('/leave_update/{leaveType}', [LeaveTypeController::class, 'update'])->name('admin.leave.update');
Route::delete('/leave-types/{leaveType}', [LeaveTypeController::class, 'destroy'])->name('admin.leave.destroy');

// Leave Requests, History & CSV Export (static routes before wildcard {leave})
Route::get('/leave/export-csv', [SidebarController::class, 'exportLeaveCsv'])->name('admin.leave.export-csv');
Route::get('/leave/history', [SidebarController::class, 'leaveHistory'])->name('admin.leave.history');
Route::get('/leave/history/export-csv', [SidebarController::class, 'leaveHistoryExportCsv'])->name('admin.leave.history.export.csv');
Route::get('/leave/{leave}', [SidebarController::class, 'show_leave'])->name('admin.leave.show');
Route::patch('/leave/{leave}/approve', [SidebarController::class, 'approveLeave'])->name('admin.leave.approve');
Route::patch('/leave/{leave}/reject', [SidebarController::class, 'rejectLeave'])->name('admin.leave.reject');
