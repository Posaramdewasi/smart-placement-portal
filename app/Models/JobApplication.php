<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'student_id',
    'placement_drive_id',
    'status',
    'rejection_reason',
    'applied_at',
    'interview_at',
    'interview_round',
    'interview_feedback',
    'interview_result',
    'offered_salary',
    'offer_acceptance_deadline',
    'offer_status',
    'offer_accepted_at',
    'is_eligible',
    'eligibility_check_details',
    'interview_order',
])]
class JobApplication extends Model
{
    use SoftDeletes;

    protected function casts(): array
    {
        return [
            'applied_at' => 'datetime',
            'interview_at' => 'datetime',
            'offer_acceptance_deadline' => 'datetime',
            'offer_accepted_at' => 'datetime',
            'is_eligible' => 'boolean',
            'offered_salary' => 'decimal:2',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function placementDrive(): BelongsTo
    {
        return $this->belongsTo(PlacementDrive::class);
    }

    public function checkEligibility(): bool
    {
        $student = $this->student;
        $drive = $this->placementDrive;

        // CGPA check
        if ($student->cgpa < $drive->min_cgpa) {
            $this->is_eligible = false;
            $this->eligibility_check_details = "CGPA {$student->cgpa} is below minimum {$drive->min_cgpa}";
            return false;
        }

        // Backlog check
        $backlogCount = $student->backlog_count ?? 0;
        if ($backlogCount > $drive->max_backlog) {
            $this->is_eligible = false;
            $this->eligibility_check_details = "Backlogs {$backlogCount} exceed maximum {$drive->max_backlog}";
            return false;
        }

        // Branch check
        if (!empty($drive->branch)) {
            $eligibleBranches = json_decode($drive->branch, true) ?? explode(',', $drive->branch);
            if (!in_array($student->department, $eligibleBranches)) {
                $this->is_eligible = false;
                $this->eligibility_check_details = "Branch {$student->department} not eligible";
                return false;
            }
        }

        $this->is_eligible = true;
        $this->eligibility_check_details = 'Eligible';
        return true;
    }

    public function isStatusTransitionAllowed(string $newStatus): bool
    {
        $allowed = [
            'applied' => ['eligible', 'rejected', 'withdrawn'],
            'eligible' => ['interview_scheduled', 'rejected', 'withdrawn'],
            'interview_scheduled' => ['rejected', 'offered', 'withdrawn'],
            'rejected' => ['withdrawn'],
            'offered' => ['accepted', 'rejected', 'withdrawn'],
            'accepted' => ['withdrawn'],
            'withdrawn' => [],
        ];

        return in_array($newStatus, $allowed[$this->status] ?? []);
    }
}
