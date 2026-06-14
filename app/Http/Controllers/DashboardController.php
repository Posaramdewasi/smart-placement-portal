<?php

namespace App\Http\Controllers;

use App\Enums\RoleType;
use App\Models\Company;
use App\Models\JobApplication;
use App\Models\Notification;
use App\Models\PlacementDrive;
use App\Models\Role;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $roleSlug = $user->role?->slug;

        $stats = $this->buildStats($user);
        $notifications = Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', [
            'user' => $user,
            'roleSlug' => $roleSlug,
            'stats' => $stats,
            'notifications' => $notifications,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function buildStats(User $user): array
    {
        $roleCounts = Role::query()
            ->withCount('users')
            ->get()
            ->mapWithKeys(fn (Role $role) => [$role->slug => $role->users_count])
            ->all();

        $baseStats = [
            'total_users' => User::query()->count(),
            'total_students' => Student::query()->count(),
            'total_companies' => Company::query()->count(),
            'placement_drives' => PlacementDrive::where('status', 'active')->count(),
            'placed_students' => Student::where('placement_status', 'placed')->count(),
            'role_counts' => $roleCounts,
        ];

        return match (true) {
            $user->isSuperAdmin() => array_merge($baseStats, [
                'title' => 'System Overview',
                'subtitle' => 'Monitor all portal activity and placement statistics.',
                'cards' => [
                    ['label' => 'Total Students', 'value' => $baseStats['total_students'], 'icon' => 'mortarboard', 'color' => 'success'],
                    ['label' => 'Partner Companies', 'value' => $baseStats['total_companies'], 'icon' => 'building', 'color' => 'warning'],
                    ['label' => 'Placement Drives', 'value' => $baseStats['placement_drives'], 'icon' => 'briefcase', 'color' => 'info'],
                    ['label' => 'Placed Students', 'value' => $baseStats['placed_students'], 'icon' => 'check-circle', 'color' => 'primary'],
                ],
                'showChart' => true,
            ]),
            $user->isPlacementOfficer() => array_merge($baseStats, [
                'title' => 'Placement Dashboard',
                'subtitle' => 'Track placement drives, applications, and student outcomes.',
                'cards' => [
                    ['label' => 'Active Drives', 'value' => $baseStats['placement_drives'], 'icon' => 'briefcase', 'color' => 'info'],
                    ['label' => 'Placed Students', 'value' => $baseStats['placed_students'], 'icon' => 'check-circle', 'color' => 'success'],
                    ['label' => 'Total Applicants', 'value' => JobApplication::count(), 'icon' => 'file-earmark-text', 'color' => 'warning'],
                    ['label' => 'Partner Companies', 'value' => $baseStats['total_companies'], 'icon' => 'building', 'color' => 'primary'],
                ],
                'showChart' => true,
                'activeDrives' => PlacementDrive::where('status', 'active')->with('company')->latest()->take(5)->get(),
            ]),
            $user->isFaculty() => array_merge($baseStats, [
                'title' => 'Faculty Dashboard',
                'subtitle' => 'Review student readiness and academic placement status.',
                'cards' => [
                    ['label' => 'Students', 'value' => $baseStats['total_students'], 'icon' => 'mortarboard', 'color' => 'success'],
                    ['label' => 'Placed', 'value' => $baseStats['placed_students'], 'icon' => 'check-circle', 'color' => 'info'],
                    ['label' => 'Active Drives', 'value' => $baseStats['placement_drives'], 'icon' => 'briefcase', 'color' => 'warning'],
                    ['label' => 'Companies', 'value' => $baseStats['total_companies'], 'icon' => 'building', 'color' => 'primary'],
                ],
            ]),
            $user->isStudent() => array_merge($baseStats, [
                'title' => 'Student Dashboard',
                'subtitle' => 'Manage your profile and track placement opportunities.',
                'cards' => [
                    ['label' => 'Active Drives', 'value' => $baseStats['placement_drives'], 'icon' => 'briefcase', 'color' => 'info'],
                    ['label' => 'My Applications', 'value' => $user->student?->jobApplications()->count() ?? 0, 'icon' => 'file-earmark-text', 'color' => 'warning'],
                    ['label' => 'Interview Calls', 'value' => $user->student?->jobApplications()->where('status', 'interview_scheduled')->count() ?? 0, 'icon' => 'calendar-event', 'color' => 'primary'],
                    ['label' => 'Offers Received', 'value' => $user->student?->jobApplications()->where('status', 'offered')->count() ?? 0, 'icon' => 'award', 'color' => 'success'],
                ],
                'studentApplications' => $user->student?->jobApplications()->with('placementDrive.company')->latest()->take(5)->get(),
            ]),
            $user->isCompanyHr() => array_merge($baseStats, [
                'title' => 'Company HR Dashboard',
                'subtitle' => 'Connect with talent and manage recruitment pipelines.',
                'cards' => [
                    ['label' => 'Available Students', 'value' => $baseStats['total_students'], 'icon' => 'mortarboard', 'color' => 'success'],
                    ['label' => 'Placement Officers', 'value' => $roleCounts[RoleType::PlacementOfficer->value] ?? 0, 'icon' => 'briefcase', 'color' => 'primary'],
                    ['label' => 'Faculty Contacts', 'value' => $roleCounts[RoleType::Faculty->value] ?? 0, 'icon' => 'book', 'color' => 'info'],
                    ['label' => 'Posted Drives', 'value' => PlacementDrive::where('company_id', $user->company_id ?? 0)->count(), 'icon' => 'building', 'color' => 'warning'],
                ],
            ]),
            default => array_merge($baseStats, [
                'title' => 'Dashboard',
                'subtitle' => 'Welcome to the Smart Placement Portal.',
                'cards' => [
                    ['label' => 'Portal Users', 'value' => $baseStats['total_users'], 'icon' => 'people', 'color' => 'primary'],
                ],
            ]),
        };
    }
}
