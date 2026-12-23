<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\Request;

class BrandingService
{
    public function isGenericDemo(?Request $request = null): bool
    {
        $session = $request ? $request->session() : session();

        return (bool) $session->get('demo_identity', false);
    }

    public function organizationName(?Request $request = null): string
    {
        return $this->isGenericDemo($request)
            ? (string) config('demo.demo_organization_name', 'Demo Welfare')
            : (string) config('demo.organization_name', 'Aman Welfare Organization');
    }

    public function shortOrganizationName(?Request $request = null): string
    {
        return $this->isGenericDemo($request) ? 'Demo Welfare' : 'Aman Welfare';
    }

    public function applicationName(): string
    {
        return 'Livelihood Follow-Up Management System';
    }

    public function shortApplicationName(): string
    {
        return 'Livelihood Management';
    }

    public function userName(?User $user, ?Request $request = null): string
    {
        if (! $user) {
            return 'Guest';
        }

        return $this->isGenericDemo($request) ? 'Demo' : $user->name;
    }

    public function userInitials(?User $user, ?Request $request = null): string
    {
        if (! $user) {
            return 'GU';
        }

        return $this->isGenericDemo($request) ? 'DM' : ($user->avatar_initials ?: 'US');
    }

    public function userEmail(?User $user, ?Request $request = null): string
    {
        if (! $user) {
            return '';
        }

        if ($this->isGenericDemo($request)) {
            return $user->isProgrammeManager()
                ? 'manager@demowelfare.example'
                : 'officer@demowelfare.example';
        }

        return $user->email;
    }

    public function displayCode(?string $code, ?Request $request = null): string
    {
        if (! $code) {
            return '';
        }

        if ($this->isGenericDemo($request) && str_starts_with($code, 'AWO-')) {
            return substr($code, 4);
        }

        return $code;
    }

    public function footerBranding(): string
    {
        return 'Developed by Pixora Softtech';
    }
}

