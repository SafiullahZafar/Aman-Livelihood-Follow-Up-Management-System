<?php

namespace App\Policies;

use App\Models\SupportRequest;
use App\Models\User;

class SupportRequestPolicy
{
    public function view(User $user, SupportRequest $supportRequest): bool
    {
        if (! $user->canAccessModule('support_requests', 'view')) {
            return false;
        }

        if ($user->isProgrammeManager()) {
            return true;
        }

        return $supportRequest->requested_by_id === $user->id
            || $supportRequest->business?->assigned_officer_id === $user->id;
    }

    public function resolve(User $user, SupportRequest $supportRequest): bool
    {
        return $user->canAccessModule('support_requests', 'edit')
            && ($user->isProgrammeManager()
                || $supportRequest->business?->assigned_officer_id === $user->id);
    }
}

