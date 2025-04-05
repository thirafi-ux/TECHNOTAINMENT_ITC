<?php

use App\Http\Controllers\Admin\AdminAchievementController;
use App\Http\Controllers\Admin\AdminCompetitionController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminMemberTeamController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\AdminEventController;
use App\Http\Controllers\Admin\AdminMediaPartnerController;
use App\Http\Controllers\Admin\AdminSponsorController;
use App\Http\Controllers\Admin\AdminTeamController;
use App\Http\Controllers\Admin\AdminTimelineController;
use App\Models\Competition;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $markdown = Competition::find(26);

    return view('welcome', $markdown !== null ? [
        'markdown' => $markdown->competition_description
    ] : [
        'markdown' => 'not found'
    ]);
});

Route::middleware('guest')->group(function () {
    Route::get('/auth/login', [AuthController::class, 'create']);
    Route::post('/auth/login', [AuthController::class, 'store'])->name('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('events', AdminEventController::class);
    Route::resource('competitions', AdminCompetitionController::class);
    Route::resource('timelines', AdminTimelineController::class);
    Route::resource('achievements', AdminAchievementController::class);
    Route::resource('sponsors', AdminSponsorController::class);
    Route::resource('media-partners', AdminMediaPartnerController::class);
    Route::resource('teams', AdminTeamController::class);
    Route::resource('members', AdminMemberTeamController::class);
    Route::delete('/logout', [AuthController::class, 'destroy'])->name('logout');
});
