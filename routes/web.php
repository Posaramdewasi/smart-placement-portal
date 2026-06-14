<?php

use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PlacementDriveController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return view('welcome');
})->name('home');

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::patch('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::get('/notifications/unread', [NotificationController::class, 'getUnread'])->name('notifications.unread');
    Route::delete('/notifications/{notification}', [NotificationController::class, 'delete'])->name('notifications.delete');
});

// Placement Drives (Accessible to all authenticated users for viewing, but only POs can create)
Route::middleware('auth')->group(function () {
    Route::get('/drives', [PlacementDriveController::class, 'index'])->name('placement-drives.index');
    Route::get('/drives/{placementDrive}', [PlacementDriveController::class, 'show'])->name('placement-drives.show');

    // Job Applications
    Route::get('/apply', [JobApplicationController::class, 'create'])->middleware('role:student')->name('job-applications.create');
    Route::post('/apply', [JobApplicationController::class, 'store'])->middleware('role:student')->name('job-applications.store');
    Route::get('/applications', [JobApplicationController::class, 'index'])->name('job-applications.index');
    Route::get('/applications/{jobApplication}', [JobApplicationController::class, 'show'])->name('job-applications.show');
    Route::post('/applications/{jobApplication}/accept-offer', [JobApplicationController::class, 'acceptOffer'])->middleware('role:student')->name('job-applications.accept-offer');
    Route::post('/applications/{jobApplication}/reject-offer', [JobApplicationController::class, 'rejectOffer'])->middleware('role:student')->name('job-applications.reject-offer');
    Route::post('/applications/{jobApplication}/withdraw', [JobApplicationController::class, 'withdrawApplication'])->middleware('role:student')->name('job-applications.withdraw');
});

Route::middleware(['auth', 'role:super_admin,placement_officer'])->group(function () {
    // Placement Drives Management
    Route::prefix('drives')->name('placement-drives.')->group(function () {
        Route::get('/create', [PlacementDriveController::class, 'create'])->name('create');
        Route::post('/', [PlacementDriveController::class, 'store'])->name('store');
        Route::get('/{placementDrive}/edit', [PlacementDriveController::class, 'edit'])->name('edit');
        Route::patch('/{placementDrive}', [PlacementDriveController::class, 'update'])->name('update');
        Route::delete('/{placementDrive}', [PlacementDriveController::class, 'destroy'])->name('destroy');
        Route::patch('/{placementDrive}/restore', [PlacementDriveController::class, 'restore'])->name('restore');
        Route::delete('/{placementDrive}/force-delete', [PlacementDriveController::class, 'forceDestroy'])->name('force-destroy');
        Route::patch('/{placementDrive}/publish', [PlacementDriveController::class, 'publishDrive'])->name('publish');
        Route::patch('/{placementDrive}/complete', [PlacementDriveController::class, 'completeDrive'])->name('complete');
    });

    // Job Applications Management
    Route::prefix('applications')->name('job-applications.')->group(function () {
        Route::patch('/{jobApplication}/status', [JobApplicationController::class, 'updateStatus'])->name('update-status');
    });
});

Route::middleware(['auth', 'role:super_admin,placement_officer'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/overview', function () {
        return redirect()->route('dashboard');
    })->name('overview');

    Route::resource('students', StudentController::class);
    Route::patch('students/{id}/restore', [StudentController::class, 'restore'])->name('students.restore');
    Route::delete('students/{id}/force-delete', [StudentController::class, 'forceDestroy'])->name('students.force-destroy');

    Route::resource('companies', CompanyController::class);
    Route::patch('companies/{id}/restore', [CompanyController::class, 'restore'])->name('companies.restore');
    Route::delete('companies/{id}/force-delete', [CompanyController::class, 'forceDestroy'])->name('companies.force-destroy');

    // Analytics
    Route::get('/analytics', [AnalyticsController::class, 'dashboard'])->name('analytics.dashboard');

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/students', [ReportController::class, 'studentReport'])->name('reports.student');
    Route::get('/reports/companies', [ReportController::class, 'companyReport'])->name('reports.company');
    Route::get('/reports/placement', [ReportController::class, 'placementReport'])->name('reports.placement');
});

Route::middleware(['auth', 'role:placement_officer,super_admin'])->prefix('placement')->name('placement.')->group(function () {
    Route::get('/overview', function () {
        return redirect()->route('dashboard');
    })->name('overview');
});

require __DIR__.'/auth.php';
