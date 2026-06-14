<?php

namespace App\Http\Controllers\Admin;

use App\Models\JobApplication;
use App\Models\PlacementDrive;
use App\Models\Student;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AnalyticsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:super_admin,placement_officer');
    }

    public function dashboard()
    {
        $totalStudents = Student::count();
        $placedStudents = Student::where('placement_status', 'placed')->count();
        $notPlacedStudents = $totalStudents - $placedStudents;
        $activeDrives = PlacementDrive::where('status', 'active')->count();
        $totalApplications = JobApplication::count();

        // Get highest package
        $highestPackage = PlacementDrive::max('package') ?? 0;

        // Calculate average package
        $acceptedOffers = JobApplication::where('offer_status', 'accepted')->avg('offered_salary') ?? 0;

        // Get data for charts
        $placementsByBranch = Student::selectRaw('department, COUNT(*) as count')
            ->where('placement_status', 'placed')
            ->groupBy('department')
            ->get();

        $applicationsByStatus = JobApplication::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get();

        $driveApplicationsData = PlacementDrive::with('jobApplications')
            ->where('status', 'completed')
            ->get()
            ->map(fn($drive) => [
                'name' => $drive->company->name . ' - ' . $drive->position,
                'applied' => $drive->jobApplications()->count(),
                'offered' => $drive->jobApplications()->where('offer_status', 'accepted')->count(),
            ]);

        $monthlyTrend = JobApplication::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as count')
            ->groupByRaw('DATE_FORMAT(created_at, "%Y-%m")')
            ->orderBy('month')
            ->get();

        return view('admin.analytics.dashboard', compact(
            'totalStudents',
            'placedStudents',
            'notPlacedStudents',
            'activeDrives',
            'totalApplications',
            'highestPackage',
            'acceptedOffers',
            'placementsByBranch',
            'applicationsByStatus',
            'driveApplicationsData',
            'monthlyTrend'
        ));
    }
}
