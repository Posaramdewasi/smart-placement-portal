<?php

namespace App\Policies;

use App\Models\JobApplication;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class JobApplicationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['student', 'placement_officer', 'super_admin']);
    }

    public function view(User $user, JobApplication $jobApplication): bool
    {
        // Student can view their own application
        if ($user->hasRole('student') && $user->student?->id === $jobApplication->student_id) {
            return true;
        }

        // Placement officers and admin can view any application
        return $user->hasAnyRole(['placement_officer', 'super_admin']);
    }

    public function create(User $user): bool
    {
        return $user->hasRole('student');
    }

    public function update(User $user, JobApplication $jobApplication): bool
    {
        return $user->hasAnyRole(['placement_officer', 'super_admin']);
    }

    public function acceptOffer(User $user, JobApplication $jobApplication): bool
    {
        // Only the student who applied can accept the offer
        return $user->hasRole('student') && $user->student?->id === $jobApplication->student_id;
    }

    public function rejectOffer(User $user, JobApplication $jobApplication): bool
    {
        // Only the student who applied can reject the offer
        return $user->hasRole('student') && $user->student?->id === $jobApplication->student_id;
    }

    public function withdraw(User $user, JobApplication $jobApplication): bool
    {
        // Only the student who applied can withdraw
        return $user->hasRole('student') && $user->student?->id === $jobApplication->student_id;
    }

    public function delete(User $user, JobApplication $jobApplication): bool
    {
        return $user->hasAnyRole(['placement_officer', 'super_admin']);
    }
}

    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, JobApplication $jobApplication): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, JobApplication $jobApplication): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, JobApplication $jobApplication): bool
    {
        return false;
    }
}
