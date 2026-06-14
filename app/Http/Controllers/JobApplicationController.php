<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\JobApplication;
use App\Models\Notification;
use App\Models\PlacementDrive;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JobApplicationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = auth()->user();
        $applications = JobApplication::query();

        if ($user->hasRole('student')) {
            $student = $user->student;
            $applications = $applications->where('student_id', $student->id);
        } else {
            $applications = $applications->with(['student', 'placementDrive.company']);
        }

        $applications = $applications->latest()->paginate(15);

        return view('applications.index', compact('applications'));
    }

    public function show(JobApplication $application)
    {
        $this->authorize('view', $application);

        $application->load('student.user', 'placementDrive.company');

        return view('applications.show', compact('application'));
    }

    public function create(Request $request)
    {
        $user = auth()->user();

        if (!$user->hasRole('student')) {
            return redirect()->back()->with('error', 'Only students can apply for drives.');
        }

        $driveId = $request->input('drive');
        $drive = PlacementDrive::findOrFail($driveId);

        $student = $user->student;

        return view('applications.create', compact('drive'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        if (!$user->hasRole('student')) {
            return redirect()->back()->with('error', 'Only students can apply for drives.');
        }

        $validated = $request->validate([
            'placement_drive_id' => ['required', 'exists:placement_drives,id'],
            'resume_link' => ['nullable', 'url'],
            'cover_letter' => ['nullable', 'string'],
        ]);

        $student = $user->student;
        $drive = PlacementDrive::findOrFail($validated['placement_drive_id']);

        // Check if student already applied
        if (JobApplication::where('student_id', $student->id)
            ->where('placement_drive_id', $drive->id)
            ->exists()) {
            return redirect()->back()->with('error', 'You have already applied for this drive.');
        }

        // Check if student is eligible
        if (!$drive->canStudentApply($student)) {
            return redirect()->back()->with('error', $drive->getEligibilityMessage($student));
        }

        // Create job application
        $application = JobApplication::create([
            'student_id' => $student->id,
            'placement_drive_id' => $drive->id,
            'status' => 'applied',
            'resume_link' => $validated['resume_link'],
            'cover_letter' => $validated['cover_letter'],
            'applied_at' => now(),
        ]);

        // Perform eligibility check
        $application->checkEligibility();
        $application->save();

        ActivityLog::logActivity('applied', 'JobApplication', $application->id, null, $application->toArray());

        // Notify placement officer
        $placementOfficers = \App\Models\User::whereHas('role', fn ($q) => $q->where('slug', 'placement_officer'))->get();
        foreach ($placementOfficers as $officer) {
            Notification::notify(
                $officer->id,
                'application_received',
                'New Job Application',
                "{$student->full_name} applied for {$drive->position} at {$drive->company->name}",
                'JobApplication',
                $application->id
            );
        }

        return redirect()->route('job-applications.show', $application)->with('success', 'Application submitted successfully!');
    }

    public function updateStatus(Request $request, JobApplication $jobApplication)
    {
        $this->authorize('update', $jobApplication);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['eligible', 'rejected', 'interview_scheduled', 'offered', 'accepted', 'withdrawn'])],
            'rejection_reason' => ['nullable', 'required_if:status,rejected', 'string'],
            'interview_at' => ['nullable', 'required_if:status,interview_scheduled', 'date'],
            'interview_round' => ['nullable', 'required_if:status,interview_scheduled', 'string'],
            'interview_feedback' => ['nullable', 'string'],
            'interview_result' => ['nullable', Rule::in(['pass', 'fail', 'pending'])],
            'offered_salary' => ['nullable', 'required_if:status,offered', 'numeric'],
        ]);

        $newStatus = $validated['status'];

        if (!$jobApplication->isStatusTransitionAllowed($newStatus)) {
            return redirect()->back()->with('error', "Cannot transition from {$jobApplication->status} to {$newStatus}.");
        }

        $oldValues = $jobApplication->toArray();

        // Update application
        $jobApplication->update([
            'status' => $newStatus,
            'rejection_reason' => $validated['rejection_reason'] ?? null,
            'interview_at' => $validated['interview_at'] ?? null,
            'interview_round' => $validated['interview_round'] ?? null,
            'interview_feedback' => $validated['interview_feedback'] ?? null,
            'interview_result' => $validated['interview_result'] ?? null,
            'offered_salary' => $validated['offered_salary'] ?? null,
        ]);

        ActivityLog::logActivity('status_updated', 'JobApplication', $jobApplication->id, $oldValues, $jobApplication->toArray());

        // Notify student
        $message = match ($newStatus) {
            'eligible' => 'Congratulations! You are eligible for the interview.',
            'rejected' => 'Unfortunately, you were not selected for this drive.',
            'interview_scheduled' => 'Your interview has been scheduled. Check the details for more information.',
            'offered' => 'Great! You have received an offer. Please accept or reject it.',
            'accepted' => 'Your offer has been accepted.',
            'withdrawn' => 'Your application has been withdrawn.',
            default => 'Your application status has been updated.'
        };

        Notification::notify(
            $jobApplication->student->user_id,
            'application_status_updated',
            'Application Status Updated',
            $message,
            'JobApplication',
            $jobApplication->id
        );

        return redirect()->back()->with('success', "Status updated to {$newStatus}.");
    }

    public function acceptOffer(JobApplication $jobApplication)
    {
        $this->authorize('acceptOffer', $jobApplication);

        if ($jobApplication->status !== 'offered' || $jobApplication->offer_status !== 'pending') {
            return redirect()->back()->with('error', 'This offer cannot be accepted.');
        }

        $jobApplication->update([
            'offer_status' => 'accepted',
            'offer_accepted_at' => now(),
        ]);

        // Update student placement status
        $student = $jobApplication->student;
        $student->update(['placement_status' => 'placed']);

        ActivityLog::logActivity('accepted_offer', 'JobApplication', $jobApplication->id);

        Notification::notify(
            $student->user_id,
            'offer_accepted',
            'Offer Accepted',
            'Congratulations! Your offer has been confirmed.',
            'JobApplication',
            $jobApplication->id
        );

        return redirect()->back()->with('success', 'Offer accepted successfully!');
    }

    public function rejectOffer(JobApplication $jobApplication)
    {
        $this->authorize('rejectOffer', $jobApplication);

        if ($jobApplication->status !== 'offered' || $jobApplication->offer_status !== 'pending') {
            return redirect()->back()->with('error', 'This offer cannot be rejected.');
        }

        $jobApplication->update([
            'offer_status' => 'rejected',
        ]);

        ActivityLog::logActivity('rejected_offer', 'JobApplication', $jobApplication->id);

        Notification::notify(
            $jobApplication->student->user_id,
            'offer_rejected',
            'Offer Rejected',
            'You have rejected the offer.',
            'JobApplication',
            $jobApplication->id
        );

        return redirect()->back()->with('success', 'Offer rejected.');
    }

    public function withdrawApplication(JobApplication $jobApplication)
    {
        $this->authorize('withdraw', $jobApplication);

        if (in_array($jobApplication->status, ['rejected', 'accepted'])) {
            return redirect()->back()->with('error', 'This application cannot be withdrawn.');
        }

        $jobApplication->update(['status' => 'withdrawn']);

        ActivityLog::logActivity('withdrawn', 'JobApplication', $jobApplication->id);

        Notification::notify(
            $jobApplication->student->user_id,
            'application_withdrawn',
            'Application Withdrawn',
            'Your application has been withdrawn.',
            'JobApplication',
            $jobApplication->id
        );

        return redirect()->back()->with('success', 'Application withdrawn successfully.');
    }
}
