<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CandidateApplicationController;
use App\Http\Controllers\CandidateDashboardController;
use App\Http\Controllers\CandidateProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\JobPostingController;
use App\Http\Controllers\RecruiterDashboardController;
use App\Http\Controllers\FunnelController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('home');
    }

    return redirect()->route('login');
});

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:candidate'])->group(function () {
    Route::get('/candidate/dashboard', [CandidateDashboardController::class, 'index'])->name('candidate.dashboard');
    Route::get('/candidate/profile', [CandidateProfileController::class, 'edit'])->name('candidate.profile.edit');
    Route::post('/candidate/profile', [CandidateProfileController::class, 'update'])->name('candidate.profile.update');
    Route::post('/candidate/profile/refresh-skills', [CandidateProfileController::class, 'refreshSkills'])->name('candidate.profile.refresh_skills');
    Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
    Route::post('/jobs/{jobPosting}/apply', [JobController::class, 'apply'])->name('jobs.apply');
    Route::get('/candidate/applications', [CandidateApplicationController::class, 'index'])->name('candidate.applications.index');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.mark_read');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.mark_all_read');
});

Route::get('/leaderboard', [LeaderboardController::class, 'index'])->name('leaderboard.index');

Route::middleware(['auth', 'role:recruiter'])->group(function () {
    Route::get('/recruiter/dashboard', [RecruiterDashboardController::class, 'index'])->name('recruiter.dashboard');

    Route::get('/recruiter/jobs', [JobPostingController::class, 'index'])->name('recruiter.jobs.index');
    Route::get('/recruiter/jobs/create', [JobPostingController::class, 'create'])->name('recruiter.jobs.create');
    Route::post('/recruiter/jobs', [JobPostingController::class, 'store'])->name('recruiter.jobs.store');
    Route::get('/recruiter/jobs/{jobPosting}/applicants', [JobPostingController::class, 'applicants'])->name('recruiter.jobs.applicants');

    Route::get('/recruiter/funnel', [FunnelController::class, 'index'])->name('recruiter.funnel.index');
    Route::post('/recruiter/funnel/{application}/stage', [FunnelController::class, 'updateStage'])->name('recruiter.funnel.update_stage');

    Route::get('/recruiter/applications/{application}/reviews', [ReviewController::class, 'index'])->name('recruiter.reviews.index');
    Route::get('/recruiter/applications/{application}/reviews/create', [ReviewController::class, 'create'])->name('recruiter.reviews.create');
    Route::post('/recruiter/applications/{application}/reviews', [ReviewController::class, 'store'])->name('recruiter.reviews.store');
});
