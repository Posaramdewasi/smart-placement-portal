<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\AsCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'company_id',
    'title',
    'description',
    'position',
    'position_title',
    'package',
    'base_salary',
    'variable_pay',
    'bonus',
    'no_of_positions',
    'branch',
    'eligible_branches',
    'min_cgpa',
    'max_backlog',
    'registration_deadline',
    'interview_date',
    'interview_location',
    'status',
    'eligibility_criteria',
    'job_type',
])]
class PlacementDrive extends Model
{
    use SoftDeletes;

    protected function casts(): array
    {
        return [
            'registration_deadline' => 'datetime',
            'interview_date' => 'datetime',
            'package' => 'decimal:2',
            'base_salary' => 'decimal:2',
            'variable_pay' => 'decimal:2',
            'bonus' => 'decimal:2',
            'min_cgpa' => 'decimal:2',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function jobApplications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }

    public function students(): \Illuminate\Database\Eloquent\Relations\HasManyThrough
    {
        return $this->hasManyThrough(Student::class, JobApplication::class, 'placement_drive_id', 'id', 'id', 'student_id');
    }

    public function isRegistrationOpen(): bool
    {
        return now() <= $this->registration_deadline && $this->status === 'active';
    }

    public function isInterviewScheduled(): bool
    {
        return now() <= $this->interview_date && $this->status !== 'cancelled';
    }

    public function getApplicantsCount(): int
    {
        return $this->jobApplications()->count();
    }

    public function getEligibleApplicantsCount(): int
    {
        return $this->jobApplications()->where('is_eligible', true)->count();
    }

    public function getOfferedCount(): int
    {
        return $this->jobApplications()->where('offer_status', 'accepted')->count();
    }

    public function canStudentApply(Student $student): bool
    {
        // Check if registration is open
        if (!$this->isRegistrationOpen()) {
            return false;
        }

        // Check if student already applied
        if ($this->jobApplications()->where('student_id', $student->id)->exists()) {
            return false;
        }

        // Check CGPA eligibility
        if ($student->cgpa < $this->min_cgpa) {
            return false;
        }

        // Check backlog eligibility
        $backlogCount = $student->backlog_count ?? 0;
        if ($backlogCount > $this->max_backlog) {
            return false;
        }

        // Check branch eligibility
        if (!empty($this->branch)) {
            $eligibleBranches = json_decode($this->branch, true) ?? explode(',', $this->branch);
            if (!in_array($student->department, $eligibleBranches)) {
                return false;
            }
        }

        return true;
    }

    public function getEligibilityMessage(Student $student): string
    {
        if ($this->jobApplications()->where('student_id', $student->id)->exists()) {
            return 'You have already applied for this drive.';
        }

        if ($student->cgpa < $this->min_cgpa) {
            return "Your CGPA ({$student->cgpa}) is below the minimum requirement ({$this->min_cgpa}).";
        }

        $backlogCount = $student->backlog_count ?? 0;
        if ($backlogCount > $this->max_backlog) {
            return "You have {$backlogCount} backlogs, but only {$this->max_backlog} are allowed.";
        }

        if (!empty($this->branch)) {
            $eligibleBranches = json_decode($this->branch, true) ?? explode(',', $this->branch);
            if (!in_array($student->department, $eligibleBranches)) {
                return "Your branch ({$student->department}) is not eligible for this drive.";
            }
        }

        return '';
    }
}
