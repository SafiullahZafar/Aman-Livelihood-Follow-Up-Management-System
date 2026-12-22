<?php

namespace App\Policies;

use App\Models\FollowUpVisit;
use App\Models\User;

class FollowUpVisitPolicy
{
    public function view(User $user, FollowUpVisit $visit): bool
    {
        if ($user->isProgrammeManager()) {
            return true;
        }

        return $visit->assigned_officer_id === $user->id;
    }

    public function conduct(User $user, FollowUpVisit $visit): bool
    {
        if (! $visit->isEligibleToConduct()) {
            return false;
        }

        if ($user->isFieldOfficer()) {
            return $visit->assigned_officer_id === $user->id;
        }

        return false;
    }

    public function reschedule(User $user, FollowUpVisit $visit): bool
    {
        if (! $visit->isEligibleToConduct()) {
            return false;
        }

        return $user->isProgrammeManager() || $visit->assigned_officer_id === $user->id;
    }
}

