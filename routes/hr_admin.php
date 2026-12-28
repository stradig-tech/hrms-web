<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\HrAdmin\HrAdminController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\LeaveController;
use App\Http\Controllers\ProfileController;

Route::get('/dashboard', [HrAdminController::class, 'dashboard'])->name('hr_admin.dashboard');
Route::get('/profile', [ProfileController::class, 'profile'])->name('hr_admin.profile');
Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('hr_profile.edit');
Route::put('/profile', [ProfileController::class, 'update'])->name('hr_profile.update');
Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('hr_profile.photo.update');
Route::delete('/profile/photo', [ProfileController::class, 'removePhoto'])->name('hr_profile.photo.remove');
Route::post('/logout', [AdminAuthController::class, 'logout'])->name('hr_admin.logout');

// Employee Management Routes for HR Admin (static routes before {employee})
Route::get('/employee-directory', [HrAdminController::class, 'employeeDirectory'])->name('hr_admin.employee_directory');
Route::get('/employee/export-csv', [EmployeeController::class, 'exportCsv'])->name('hr_admin.employee.export-csv');
Route::get('/employee/create', [EmployeeController::class, 'create'])->name('hr_admin.employee.create');
Route::get('/employee', [EmployeeController::class, 'index'])->name('hr_admin.employee.index');
Route::post('/employee', [EmployeeController::class, 'store'])->name('hr_admin.employee.store');
Route::get('/employee/{employee}', [EmployeeController::class, 'show'])->name('hr_admin.employee.show');
Route::get('/employee/{employee}/export-csv', [EmployeeController::class, 'empexportCsv'])->name('hr_admin.employee.export.csv');
Route::get('/employee/{employee}/edit', [EmployeeController::class, 'edit'])->name('hr_admin.employee.edit');
Route::put('/employee/{employee}', [EmployeeController::class, 'update'])->name('hr_admin.employee.update');
Route::delete('/employee/{employee}', [EmployeeController::class, 'destroy'])->name('hr_admin.employee.destroy');

// HR Leave & Review Routes (static routes before {leave})
Route::get('/leave', [LeaveController::class, 'create'])->name('hr_admin.leave.create');
Route::post('/leave', [LeaveController::class, 'store'])->name('leave.store');
Route::get('/leave/history', [HrAdminController::class, 'leaveHistory'])->name('hr_admin.leave.history');
Route::get('/leave/history/export-csv', [HrAdminController::class, 'leaveHistoryExportCsv'])->name('hr_admin.leave.history.export.csv');
Route::get('/leave/export-csv', [HrAdminController::class, 'exportLeaveCsv'])->name('hr_admin.leave.export-csv');
Route::get('/leave/tl-review', [HrAdminController::class, 'tl_review'])->name('hrm.leave.tl_review');
Route::patch('/leave/{leave}/tl-recommend', [HrAdminController::class, 'tl_recommend'])->name('hrm.leave.tl_recommend');
Route::patch('/leave/{leave}/tl-not-recommend', [HrAdminController::class, 'tl_not_recommend'])->name('hrm.leave.tl_not_recommend');

Route::get('/employee-leave', [HrAdminController::class, 'employee_leave'])->name('hr_admin.employee_leave.index');
Route::get('/leave/{leave}', [HrAdminController::class, 'show_leave'])->name('hr.leave.show');
Route::delete('/leave/{leave}', [HrAdminController::class, 'destroy_leave'])->name('hr.leave.destroy');
Route::patch('/leave/{leave}/recommend', [HrAdminController::class, 'recommendToAdmin'])->name('hr.leave.recommend');
Route::patch('/leave/{leave}/approve', [HrAdminController::class, 'approve'])->name('hr.leave.approve');
Route::patch('/leave/{leave}/reject', [HrAdminController::class, 'reject'])->name('hr.leave.reject');

// Department Management Routes for HR Admin
Route::get('/department', [DepartmentController::class, 'index'])->name('hr_admin.department.index');
Route::get('/department/create', [DepartmentController::class, 'create'])->name('hr_admin.department.create');
Route::post('/department/quick-store', [DepartmentController::class, 'quickStore'])->name('hr_admin.department.quick-store');
Route::post('/department', [DepartmentController::class, 'store'])->name('hr_admin.department.store');
Route::get('/department/{id}/edit', [DepartmentController::class, 'edit'])->name('hr_admin.department.edit');
Route::put('/department/{id}', [DepartmentController::class, 'update'])->name('hr_admin.department.update');
Route::delete('/department/{id}', [DepartmentController::class, 'destroy'])->name('hr_admin.department.destroy');

// Team Lead Assignment Routes for HR Admin
Route::get('/teamlead-assignment', [HrAdminController::class, 'teamLeadAssignment'])->name('hr_admin.teamlead_assignment');
Route::post('/tl-assignment/{employee}/toggle', [EmployeeController::class, 'toggleTeamLead'])->name('hr_admin.teamlead_assignment.assign');
Route::delete('/tl-request/{id}/cancel', [EmployeeController::class, 'cancelTlRequest'])->name('hr_admin.tl-request.cancel');

// HR Notifications & Activity
Route::patch('/notifications/mark-all-read', [HrAdminController::class, 'markAllNotificationsRead'])->name('hr_admin.notifications.mark-all-read');
Route::patch('/notifications/{id}/read', [HrAdminController::class, 'markNotificationRead'])->name('hr_admin.notifications.read');
Route::get('/notifications', [HrAdminController::class, 'notificationsIndex'])->name('hr_admin.notifications.index');
Route::get('/employee-activity', [HrAdminController::class, 'employee_activity'])->name('hr_admin.employee_activity.index');
