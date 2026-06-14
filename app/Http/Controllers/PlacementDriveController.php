<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Company;
use App\Models\PlacementDrive;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PlacementDriveController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:super_admin,placement_officer');
    }

    public function index()
    {
        $drives = PlacementDrive::with('company')
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('drives.index', compact('drives'));
    }

    public function create()
    {
        $companies = Company::where('is_active', true)->get();

        return view('drives.form', compact('companies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_id' => ['required', 'exists:companies,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'position' => ['required', 'string', 'max:255'],
            'package' => ['required', 'numeric', 'min:0'],
            'base_salary' => ['nullable', 'numeric', 'min:0'],
            'variable_pay' => ['nullable', 'numeric', 'min:0'],
            'bonus' => ['nullable', 'numeric', 'min:0'],
            'no_of_positions' => ['required', 'integer', 'min:1'],
            'branch' => ['nullable', 'string'],
            'min_cgpa' => ['required', 'numeric', 'min:0', 'max:10'],
            'max_backlog' => ['required', 'integer', 'min:0'],
            'registration_deadline' => ['required', 'date', 'after:now'],
            'interview_date' => ['required', 'date', 'after:registration_deadline'],
            'interview_location' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['draft', 'published', 'active', 'completed', 'cancelled'])],
            'eligibility_criteria' => ['nullable', 'string'],
            'job_type' => ['nullable', 'string'],
        ]);

        $placementDrive = PlacementDrive::create($validated);

        ActivityLog::logActivity('created', 'PlacementDrive', $placementDrive->id, null, $placementDrive->toArray());

        return redirect()->route('placement-drives.show', $placementDrive)->with('success', 'Placement drive created successfully.');
    }

    public function show(PlacementDrive $drive)
    {
        $drive->load('company', 'jobApplications.student.user');

        $canApply = false;
        $eligibilityMessage = null;
        $studentHasApplied = false;

        if (auth()->check() && auth()->user()->student) {
            $student = auth()->user()->student;
            $canApply = $drive->canStudentApply($student->id);
            $eligibilityMessage = $drive->getEligibilityMessage($student);
            $studentHasApplied = $drive->jobApplications->where('student_id', $student->id)->exists();
        }

        return view('drives.show', compact('drive', 'canApply', 'eligibilityMessage', 'studentHasApplied'));
    }

    public function edit(PlacementDrive $drive)
    {
        $this->authorize('update', $drive);

        $companies = Company::where('is_active', true)->get();

        return view('drives.form', compact('drive', 'companies'));
    }

    public function update(Request $request, PlacementDrive $placementDrive)
    {
        $validated = $request->validate([
            'company_id' => ['required', 'exists:companies,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'position' => ['required', 'string', 'max:255'],
            'package' => ['required', 'numeric', 'min:0'],
            'base_salary' => ['nullable', 'numeric', 'min:0'],
            'variable_pay' => ['nullable', 'numeric', 'min:0'],
            'bonus' => ['nullable', 'numeric', 'min:0'],
            'no_of_positions' => ['required', 'integer', 'min:1'],
            'branch' => ['nullable', 'string'],
            'min_cgpa' => ['required', 'numeric', 'min:0', 'max:10'],
            'max_backlog' => ['required', 'integer', 'min:0'],
            'registration_deadline' => ['required', 'date'],
            'interview_date' => ['required', 'date'],
            'interview_location' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['draft', 'published', 'active', 'completed', 'cancelled'])],
            'eligibility_criteria' => ['nullable', 'string'],
            'job_type' => ['nullable', 'string'],
        ]);

        $oldValues = $placementDrive->toArray();
        $placementDrive->update($validated);

        ActivityLog::logActivity('updated', 'PlacementDrive', $placementDrive->id, $oldValues, $validated);

        return redirect()->route('placement-drives.show', $placementDrive)->with('success', 'Placement drive updated successfully.');
    }

    public function destroy(PlacementDrive $placementDrive)
    {
        ActivityLog::logActivity('deleted', 'PlacementDrive', $placementDrive->id);
        $placementDrive->delete();

        return redirect()->route('placement-drives.index')->with('success', 'Placement drive deleted successfully.');
    }

    public function restore($id)
    {
        $placementDrive = PlacementDrive::withTrashed()->findOrFail($id);
        $placementDrive->restore();

        ActivityLog::logActivity('restored', 'PlacementDrive', $placementDrive->id);

        return redirect()->route('placement-drives.index')->with('success', 'Placement drive restored successfully.');
    }

    public function forceDestroy($id)
    {
        $placementDrive = PlacementDrive::withTrashed()->findOrFail($id);
        ActivityLog::logActivity('force_deleted', 'PlacementDrive', $placementDrive->id);
        $placementDrive->forceDelete();

        return redirect()->route('placement-drives.index')->with('success', 'Placement drive permanently deleted.');
    }

    public function publishDrive(PlacementDrive $placementDrive)
    {
        if ($placementDrive->status !== 'draft') {
            return redirect()->back()->with('error', 'Only draft drives can be published.');
        }

        $placementDrive->update(['status' => 'active']);

        ActivityLog::logActivity('published', 'PlacementDrive', $placementDrive->id);

        return redirect()->back()->with('success', 'Drive published successfully!');
    }

    public function completeDrive(PlacementDrive $placementDrive)
    {
        $placementDrive->update(['status' => 'completed']);

        ActivityLog::logActivity('completed', 'PlacementDrive', $placementDrive->id);

        return redirect()->back()->with('success', 'Drive marked as completed!');
    }
}
