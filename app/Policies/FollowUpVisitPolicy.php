<?php

namespace App\Policies;

use App\Models\FollowUpVisit;
use App\Models\User;

class FollowUpVisitPolicy
{
    public function view(User $user, FollowUpVisit $visit): bool
    {
        if (! $user->canAccessModule('follow_ups', 'view')) {
            return false;
        }

        if ($user->isProgrammeManager()) {
            return true;
        }

        return $visit->assigned_officer_id === $user->id;
    }

    public function conduct(User $user, FollowUpVisit $visit): bool
    {
        if (! $user->canAccessModule('follow_ups', 'create') || ! $visit->isEligibleToConduct()) {
            return false;
        }

        if ($user->isFieldOfficer()) {
            return $visit->assigned_officer_id === $user->id;
        }

        return false;
    }

    public function reschedule(User $user, FollowUpVisit $visit): bool
    {
        if (! $user->canAccessModule('visit_schedule', 'edit') || ! $visit->isEligibleToConduct()) {
            return false;
        }

        return $user->isProgrammeManager() || $visit->assigned_officer_id === $user->id;
    }

    public function cancel(User $user, FollowUpVisit $visit): bool
    {
        return $user->canAccessModule('visit_schedule', 'delete')
            && $visit->isEligibleToConduct()
            && ($user->isProgrammeManager() || $visit->assigned_officer_id === $user->id);
    }

    public function saveDraft(User $user, FollowUpVisit $visit): bool
    {
        return $user->canAccessModule('follow_ups', 'edit')
            && ! $visit->isCompleted()
            && $this->isAssignedFieldVisit($user, $visit);
    }

    private function isAssignedFieldVisit(User $user, FollowUpVisit $visit): bool
    {
        return $user->isFieldOfficer() && $visit->assigned_officer_id === $user->id;
    }
}

