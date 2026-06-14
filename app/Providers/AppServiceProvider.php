<?php

namespace App\Providers;

use App\Models\JobApplication;
use App\Models\PlacementDrive;
use App\Policies\JobApplicationPolicy;
use App\Policies\PlacementDrivePolicy;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register policies
        Gate::policy(JobApplication::class, JobApplicationPolicy::class);
        Gate::policy(PlacementDrive::class, PlacementDrivePolicy::class);
    }
}
