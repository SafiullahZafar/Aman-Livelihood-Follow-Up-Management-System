<?php

namespace App\Http\Middleware;

use App\Models\FollowUpVisit;
use App\Models\SupportRequest;
use App\Services\BrandingService;
use App\Services\DemoWorkspaceService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class EnsureDemoWorkspace
{
    public function __construct(
        private readonly DemoWorkspaceService $workspaceService,
        private readonly BrandingService $brandingService,
    ) {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->isActive() && ! $request->session()->get('demo_identity', false)) {
            \Illuminate\Support\Facades\Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Your account has been deactivated by the Programme Manager.',
            ]);
        }

        $workspace = $this->workspaceService->currentWorkspace($request);
        $request->attributes->set('demoWorkspace', $workspace);

        $demoDate = DemoWorkspaceService::demoNow();

        // Generate real notifications from actual records scoped to user role & permissions
        $notifications = collect();

        if (! $user || $user->canAccessModule('support_requests')) {
            $openSupportQuery = $workspace->supportRequests()
                ->with(['business', 'beneficiary'])
                ->whereIn('status', [SupportRequest::STATUS_PENDING, SupportRequest::STATUS_IN_PROGRESS])
                ->orderByDesc('request_date');

            if ($user && $user->isFieldOfficer()) {
                $openSupportQuery->whereHas('business', fn ($q) => $q->where('assigned_officer_id', $user->id));
            }

            foreach ($openSupportQuery->get() as $req) {
                $notifications->push([
                    'type' => 'support',
                    'title' => "{$req->request_code}: {$req->request_type} ({$req->priority})",
                    'subtitle' => "{$req->business->name} • {$req->status}",
                    'date' => $req->request_date->format('d M Y'),
                    'url' => route('support-requests.index', ['highlight' => $req->id]),
                    'badge_color' => $req->priority === 'High' ? 'danger' : 'warning',
                ]);
            }
        }

        if (! $user || $user->canAccessModule('follow_ups') || $user->canAccessModule('visit_schedule')) {
            $upcomingVisitsQuery = $workspace->followUpVisits()
                ->with(['business', 'beneficiary'])
                ->notCancelled()
                ->whereIn('visit_status', [FollowUpVisit::STATUS_SCHEDULED, FollowUpVisit::STATUS_OVERDUE])
                ->orderBy('scheduled_date');

            if ($user && $user->isFieldOfficer()) {
                $upcomingVisitsQuery->where('assigned_officer_id', $user->id);
            }

            foreach ($upcomingVisitsQuery->get() as $visit) {
                $isOverdue = $visit->visit_status === FollowUpVisit::STATUS_OVERDUE
                    || $visit->scheduled_date->lt($demoDate);

                $notifications->push([
                    'type' => 'visit',
                    'title' => "{$visit->visit_code}: Month {$visit->follow_up_number} Visit",
                    'subtitle' => "{$visit->beneficiary->name} • " . ($isOverdue ? 'Overdue' : 'Scheduled'),
                    'date' => $visit->scheduled_date->format('d M Y'),
                    'url' => route('follow-ups.show', $visit),
                    'badge_color' => $isOverdue ? 'danger' : 'info',
                ]);
            }
        }

        View::share('demoWorkspace', $workspace);
        View::share('demoDate', $demoDate);
        View::share('demoNotifications', $notifications);
        View::share('branding', $this->brandingService);
        View::share('isGenericDemo', $this->brandingService->isGenericDemo($request));
        View::share('organizationName', $this->brandingService->organizationName($request));
        View::share('shortOrganizationName', $this->brandingService->shortOrganizationName($request));
        View::share('currentUserName', $this->brandingService->userName($user, $request));
        View::share('currentUserInitials', $this->brandingService->userInitials($user, $request));
        View::share('currentUserEmail', $this->brandingService->userEmail($user, $request));

        return $next($request);
    }
}
