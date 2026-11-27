<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Volunteer\DashboardController as VolunteerDashboardController;
use App\Http\Controllers\Organization\DashboardController as OrganizationDashboardController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Volunteer\ProfileController as VolunteerProfileController;
use App\Http\Controllers\Volunteer\ActivityApplicationController;
use App\Http\Controllers\Organization\ActivityController as OrganizationActivityController;
use App\Http\Controllers\Organization\ApplicationController as OrganizationApplicationController;
use App\Http\Controllers\Organization\VolunteerProfileController as OrganizationVolunteerProfileController;
use App\Http\Controllers\Volunteer\OrganizationReviewController;
use App\Http\Controllers\Volunteer\OrganizationReportController;
use App\Http\Controllers\Organization\ActivityReportController as OrganizationActivityReportController;
use App\Http\Controllers\Admin\OrganizationVerificationController;
use App\Http\Controllers\Admin\OrganizationReportController as AdminOrganizationReportController;
use App\Http\Controllers\Organization\ProfileController as OrganizationProfileController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;


Route::post('/language', function (\Illuminate\Http\Request $request) {
    $validated = $request->validate([
        'locale' => ['required', 'in:id,en'],
    ]);

    $request->session()->put('locale', $validated['locale']);

    return redirect()->back();
})->name('language.switch');

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/activities', [ActivityController::class, 'index'])->name('activities.index');

Route::get('/activities/{activity}', [ActivityController::class, 'show'])->name('activities.show');

Route::get('/organizations', [OrganizationController::class, 'index'])->name('organizations.index');

Route::get('/organizations/{organization}', [OrganizationController::class, 'show'])->name('organizations.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::post('/register', [AuthController::class, 'register'])->name('register');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:volunteer'])
    ->prefix('volunteer')
    ->name('volunteer.')
    ->group(function () {
        Route::get('/dashboard', [
            VolunteerDashboardController::class,
            'index'
        ])->name('dashboard');

        Route::put('/profile', [
            VolunteerProfileController::class,
            'update'
        ])->name('profile.update');

        Route::post('/activities/{activity}/apply', [
            ActivityApplicationController::class,
            'store'
        ])->name('activities.apply');

        Route::post('/applications/{application}/review', [
            OrganizationReviewController::class,
            'store'
        ])->name('reviews.store');

        Route::post('/organizations/{organization}/report', [
            OrganizationReportController::class,
            'store'
        ])->name('organizations.report');
    });

Route::middleware(['auth', 'role:organization'])
    ->prefix('organization')
    ->name('organization.')
    ->group(function () {
        Route::get('/dashboard', [
            OrganizationDashboardController::class,
            'index'
        ])->name('dashboard');

        Route::get('/activities/create', [
            OrganizationActivityController::class,
            'create'
        ])->name('activities.create');

        Route::post('/activities', [
            OrganizationActivityController::class,
            'store'
        ])->name('activities.store');

        Route::get('/activities/{activity}/edit', [
            OrganizationActivityController::class,
            'edit'
        ])->name('activities.edit');

        Route::put('/activities/{activity}', [
            OrganizationActivityController::class,
            'update'
        ])->name('activities.update');

        Route::delete('/activities/{activity}', [
            OrganizationActivityController::class,
            'destroy'
        ])->name('activities.destroy');

        Route::patch('/activities/{activity}/publish', [
            OrganizationActivityController::class,
            'publish'
        ])->name('activities.publish');

        Route::patch('/activities/{activity}/complete', [
            OrganizationActivityController::class,
            'complete'
        ])->name('activities.complete');

        Route::get('/activities/{activity}/applications', [
            OrganizationApplicationController::class,
            'index'
        ])->name('applications.index');

        Route::patch('/applications/{application}/approve', [
            OrganizationApplicationController::class,
            'approve'
        ])->name('applications.approve');

        Route::patch('/applications/{application}/reject', [
            OrganizationApplicationController::class,
            'reject'
        ])->name('applications.reject');

        Route::patch('/applications/{application}/task', [
            OrganizationApplicationController::class,
            'assignTask'
        ])->name('applications.task');

        Route::patch('/applications/{application}/attendance', [
            OrganizationApplicationController::class,
            'attendance'
        ])->name('applications.attendance');

        Route::get('/volunteers/{volunteerProfile}', [
            OrganizationVolunteerProfileController::class,
            'show'
        ])->name('volunteers.show');

        Route::get('/activities/{activity}/reports/create', [
            OrganizationActivityReportController::class,
            'create'
        ])->name('reports.create');

        Route::post('/activities/{activity}/reports', [
            OrganizationActivityReportController::class,
            'store'
        ])->name('reports.store');

        Route::get('/reports/{report}/edit', [
            OrganizationActivityReportController::class,
            'edit'
        ])->name('reports.edit');

        Route::put('/reports/{report}', [
            OrganizationActivityReportController::class,
            'update'
        ])->name('reports.update');

        Route::delete('/reports/{report}', [
            OrganizationActivityReportController::class,
            'destroy'
        ])->name('reports.destroy');

        Route::patch('/reports/{report}/publish', [
            OrganizationActivityReportController::class,
            'publish'
        ])->name('reports.publish');

        Route::put('/profile', [
            OrganizationProfileController::class,
            'update'
        ])->name('profile.update');
    });

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [
            AdminDashboardController::class,
            'index'
        ])->name('dashboard');

        Route::get('/organizations', [
            OrganizationVerificationController::class,
            'index'
        ])->name('organizations.index');

        Route::get('/organizations/{organization}', [
            OrganizationVerificationController::class,
            'show'
        ])->name('organizations.show');

        Route::get('/organizations/{organization}/document', [
            OrganizationVerificationController::class,
            'document'
        ])->name('organizations.document');

        Route::patch('/organizations/{organization}/approve', [
            OrganizationVerificationController::class,
            'approve'
        ])->name('organizations.approve');

        Route::patch('/organizations/{organization}/reject', [
            OrganizationVerificationController::class,
            'reject'
        ])->name('organizations.reject');

        Route::patch('/organizations/{organization}/suspend', [
            OrganizationVerificationController::class,
            'suspend'
        ])->name('organizations.suspend');

        Route::patch('/organizations/{organization}/unsuspend', [
            OrganizationVerificationController::class,
            'unsuspend'
        ])->name('organizations.unsuspend');

        Route::get('/reports', [
            AdminOrganizationReportController::class,
            'index'
        ])->name('reports.index');

        Route::get('/reports/{report}', [
            AdminOrganizationReportController::class,
            'show'
        ])->name('reports.show');

        Route::patch('/reports/{report}/status', [
            AdminOrganizationReportController::class,
            'updateStatus'
        ])->name('reports.update-status');

        Route::get('/reports/{report}/evidence', [
            AdminOrganizationReportController::class,
            'evidence'
        ])->name('reports.evidence');

        Route::put('/profile', [
            AdminProfileController::class,
            'update'
        ])->name('profile.update');

        Route::delete('/organizations/{organization}', [
            OrganizationVerificationController::class,
            'destroy'
        ])->name('organizations.destroy');
    });


Route::get(
    '/organizations/{organization}/reviews',
    [\App\Http\Controllers\OrganizationController::class, 'reviews']
)->name('organizations.reviews');