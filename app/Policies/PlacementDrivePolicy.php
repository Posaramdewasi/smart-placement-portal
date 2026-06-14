<?php

namespace App\Policies;

use App\Models\PlacementDrive;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PlacementDrivePolicy
{
    public function viewAny(User $user): bool
    {
        return true; // All authenticated users can list drives
    }

    public function view(User $user, PlacementDrive $placementDrive): bool
    {
        return true; // All authenticated users can view a drive
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['placement_officer', 'super_admin']);
    }

    public function update(User $user, PlacementDrive $placementDrive): bool
    {
        return $user->hasAnyRole(['placement_officer', 'super_admin']);
    }

    public function delete(User $user, PlacementDrive $placementDrive): bool
    {
        return $user->hasAnyRole(['placement_officer', 'super_admin']);
    }

    public function restore(User $user, PlacementDrive $placementDrive): bool
    {
        return $user->hasAnyRole(['placement_officer', 'super_admin']);
    }

    public function forceDelete(User $user, PlacementDrive $placementDrive): bool
    {
        return $user->hasRole('super_admin');
    }

    public function publish(User $user, PlacementDrive $placementDrive): bool
    {
        return $user->hasAnyRole(['placement_officer', 'super_admin']);
    }

    public function complete(User $user, PlacementDrive $placementDrive): bool
    {
        return $user->hasAnyRole(['placement_officer', 'super_admin']);
    }
}


    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, PlacementDrive $placementDrive): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, PlacementDrive $placementDrive): bool
    {
        return false;
    }
}
