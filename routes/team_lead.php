<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TeamLead\TeamLeadController;
use App\Http\Controllers\TeamLead\LeaveController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\ProfileController;

Route::get('/dashboard', [TeamLeadController::class, 'dashboard'])->name('team_lead.dashboard');
Route::get('/members', [TeamLeadController::class, 'memberIndex'])->name('team_lead.memberIndex');
Route::post('/logout', [AdminAuthController::class, 'logout'])->name('team_lead.logout');
Route::get('/profile', [ProfileController::class, 'profile'])->name('team_lead.profile');
Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('team_lead.profile.edit');
Route::put('/profile', [ProfileController::class, 'update'])->name('team_lead.profile.update');
Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('team_lead.profile.photo.update');
Route::delete('/profile/photo', [ProfileController::class, 'removePhoto'])->name('team_lead.profile.photo.remove');

Route::get('/leave', [LeaveController::class, 'create'])->name('team_lead.leave.create');
Route::post('/leave', [LeaveController::class, 'store'])->name('team_lead.leave.store');

Route::get('/recommend', [TeamLeadController::class, 'recommend_index'])->name('team_lead.index');
Route::patch('/leave/{leave}/recommend', [TeamLeadController::class, 'recommend'])->name('tl.leave.recommend');
Route::patch('/leave/{leave}/not-recommend', [TeamLeadController::class, 'notRecommend'])->name('tl.leave.not-recommend');
Route::get('/leave/{leave}', [TeamLeadController::class, 'show'])->name('tl.leave.show');

Route::patch('/notifications/mark-all-read', [TeamLeadController::class, 'markAllNotificationsRead'])->name('team_lead.notifications.mark-all-read');
Route::patch('/notifications/{id}/read', [TeamLeadController::class, 'markNotificationRead'])->name('team_lead.notifications.read');
Route::get('/notifications', [TeamLeadController::class, 'notificationsIndex'])->name('team_lead.notifications.index');
