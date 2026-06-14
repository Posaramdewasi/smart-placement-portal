<?php

namespace App\Http\Controllers\Admin;

use App\Models\JobApplication;
use App\Models\PlacementDrive;
use App\Models\Student;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Response;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:super_admin,placement_officer');
    }

    public function index()
    {
        return view('admin.reports.index');
    }

    public function studentReport(Request $request)
    {
        $query = Student::query();

        // Filters
        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }

        if ($request->filled('placement_status')) {
            $query->where('placement_status', $request->placement_status);
        }

        if ($request->filled('min_cgpa')) {
            $query->where('cgpa', '>=', $request->min_cgpa);
        }

        $students = $query->with('acceptedOffers')->get();

        if ($request->format === 'pdf') {
            return $this->generateStudentPDF($students);
        } elseif ($request->format === 'excel') {
            return $this->generateStudentExcel($students);
        }

        return view('admin.reports.student', compact('students'));
    }

    public function companyReport(Request $request)
    {
        $query = PlacementDrive::with('company', 'jobApplications');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $drives = $query->get();

        if ($request->format === 'pdf') {
            return $this->generateCompanyPDF($drives);
        } elseif ($request->format === 'excel') {
            return $this->generateCompanyExcel($drives);
        }

        return view('admin.reports.company', compact('drives'));
    }

    public function placementReport(Request $request)
    {
        $students = Student::all();
        $placedCount = Student::where('placement_status', 'placed')->count();
        $notPlacedCount = $students->count() - $placedCount;

        $applicationStats = JobApplication::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get();

        $packageStats = [
            'highest' => PlacementDrive::max('package') ?? 0,
            'average' => JobApplication::where('offer_status', 'accepted')->avg('offered_salary') ?? 0,
            'lowest' => JobApplication::where('offer_status', 'accepted')->min('offered_salary') ?? 0,
        ];

        if ($request->format === 'pdf') {
            return $this->generatePlacementPDF($placedCount, $notPlacedCount, $applicationStats, $packageStats);
        } elseif ($request->format === 'excel') {
            return $this->generatePlacementExcel($placedCount, $notPlacedCount, $applicationStats, $packageStats);
        }

        return view('admin.reports.placement', compact(
            'placedCount',
            'notPlacedCount',
            'applicationStats',
            'packageStats'
        ));
    }

    private function generateStudentPDF($students)
    {
        // Using barryvdh/laravel-dompdf for PDF generation
        $html = view('admin.reports.student-pdf', compact('students'))->render();

        // Simple CSV approach as fallback (ensure Excel or PDF library is installed)
        return Response::streamDownload(function () use ($students) {
            $handle = fopen('php://output', 'w');

            // Header
            fputcsv($handle, ['Enrollment', 'Name', 'Email', 'Department', 'CGPA', 'Placement Status', 'Package']);

            foreach ($students as $student) {
                $package = $student->acceptedOffers->first()?->offered_salary ?? 'N/A';
                fputcsv($handle, [
                    $student->enrollment_number,
                    $student->full_name,
                    $student->email,
                    $student->department,
                    $student->cgpa,
                    $student->placement_status,
                    $package,
                ]);
            }

            fclose($handle);
        }, 'students-report.csv');
    }

    private function generateStudentExcel($students)
    {
        return Response::streamDownload(function () use ($students) {
            $handle = fopen('php://output', 'w');

            // Header
            fputcsv($handle, ['Enrollment', 'Name', 'Email', 'Department', 'CGPA', 'Placement Status', 'Package']);

            foreach ($students as $student) {
                $package = $student->acceptedOffers->first()?->offered_salary ?? 'N/A';
                fputcsv($handle, [
                    $student->enrollment_number,
                    $student->full_name,
                    $student->email,
                    $student->department,
                    $student->cgpa,
                    $student->placement_status,
                    $package,
                ]);
            }

            fclose($handle);
        }, 'students-report.csv', ['Content-Type' => 'text/csv']);
    }

    private function generateCompanyPDF($drives)
    {
        return Response::streamDownload(function () use ($drives) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, ['Company', 'Position', 'Package', 'Applications', 'Offers Made', 'Status']);

            foreach ($drives as $drive) {
                fputcsv($handle, [
                    $drive->company->name,
                    $drive->position,
                    $drive->package,
                    $drive->jobApplications->count(),
                    $drive->jobApplications->where('offer_status', 'accepted')->count(),
                    $drive->status,
                ]);
            }

            fclose($handle);
        }, 'company-report.csv');
    }

    private function generateCompanyExcel($drives)
    {
        return Response::streamDownload(function () use ($drives) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, ['Company', 'Position', 'Package', 'Applications', 'Offers Made', 'Status']);

            foreach ($drives as $drive) {
                fputcsv($handle, [
                    $drive->company->name,
                    $drive->position,
                    $drive->package,
                    $drive->jobApplications->count(),
                    $drive->jobApplications->where('offer_status', 'accepted')->count(),
                    $drive->status,
                ]);
            }

            fclose($handle);
        }, 'company-report.csv', ['Content-Type' => 'text/csv']);
    }

    private function generatePlacementPDF($placedCount, $notPlacedCount, $applicationStats, $packageStats)
    {
        return Response::streamDownload(function () use ($placedCount, $notPlacedCount, $applicationStats, $packageStats) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, ['Metric', 'Value']);
            fputcsv($handle, ['Placed Students', $placedCount]);
            fputcsv($handle, ['Not Placed', $notPlacedCount]);
            fputcsv($handle, ['']);
            fputcsv($handle, ['Application Stats']);

            foreach ($applicationStats as $stat) {
                fputcsv($handle, [ucfirst($stat->status), $stat->count]);
            }

            fputcsv($handle, ['']);
            fputcsv($handle, ['Package Statistics']);
            fputcsv($handle, ['Highest Package', $packageStats['highest']]);
            fputcsv($handle, ['Average Package', $packageStats['average']]);
            fputcsv($handle, ['Lowest Package', $packageStats['lowest']]);

            fclose($handle);
        }, 'placement-report.csv');
    }

    private function generatePlacementExcel($placedCount, $notPlacedCount, $applicationStats, $packageStats)
    {
        return Response::streamDownload(function () use ($placedCount, $notPlacedCount, $applicationStats, $packageStats) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, ['Metric', 'Value']);
            fputcsv($handle, ['Placed Students', $placedCount]);
            fputcsv($handle, ['Not Placed', $notPlacedCount]);
            fputcsv($handle, ['']);
            fputcsv($handle, ['Application Stats']);

            foreach ($applicationStats as $stat) {
                fputcsv($handle, [ucfirst($stat->status), $stat->count]);
            }

            fputcsv($handle, ['']);
            fputcsv($handle, ['Package Statistics']);
            fputcsv($handle, ['Highest Package', $packageStats['highest']]);
            fputcsv($handle, ['Average Package', $packageStats['average']]);
            fputcsv($handle, ['Lowest Package', $packageStats['lowest']]);

            fclose($handle);
        }, 'placement-report.csv', ['Content-Type' => 'text/csv']);
    }
}
