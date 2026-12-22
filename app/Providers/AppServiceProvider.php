<?php

namespace App\Providers;

use App\Models\FollowUpVisit;
use App\Models\SupportRequest;
use App\Policies\FollowUpVisitPolicy;
use App\Policies\SupportRequestPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(FollowUpVisit::class, FollowUpVisitPolicy::class);
        Gate::policy(SupportRequest::class, SupportRequestPolicy::class);
    }
}
