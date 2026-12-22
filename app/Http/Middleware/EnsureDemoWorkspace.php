<?php

namespace App\Http\Middleware;

use App\Models\FollowUpVisit;
use App\Models\SupportRequest;
use App\Services\DemoWorkspaceService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class EnsureDemoWorkspace
{
    public function __construct(private readonly DemoWorkspaceService $workspaceService)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $workspace = $this->workspaceService->currentWorkspace($request);
        $request->attributes->set('demoWorkspace', $workspace);

        $demoDate = DemoWorkspaceService::demoNow();

        // Generate real notifications from actual demonstration records
        $notifications = collect();

        $openSupport = $workspace->supportRequests()
            ->with(['business', 'beneficiary'])
            ->whereIn('status', [SupportRequest::STATUS_PENDING, SupportRequest::STATUS_IN_PROGRESS])
            ->orderByDesc('request_date')
            ->get();

        foreach ($openSupport as $req) {
            $notifications->push([
                'type' => 'support',
                'title' => "{$req->request_code}: {$req->request_type} ({$req->priority})",
                'subtitle' => "{$req->business->name} • {$req->status}",
                'date' => $req->request_date->format('d M Y'),
                'url' => route('support-requests.index', ['highlight' => $req->id]),
                'badge_color' => $req->priority === 'High' ? 'danger' : 'warning',
            ]);
        }

        $upcomingVisits = $workspace->followUpVisits()
            ->with(['business', 'beneficiary'])
            ->whereIn('visit_status', [FollowUpVisit::STATUS_SCHEDULED, FollowUpVisit::STATUS_OVERDUE])
            ->orderBy('scheduled_date')
            ->get();

        foreach ($upcomingVisits as $visit) {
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

        View::share('demoWorkspace', $workspace);
        View::share('demoDate', $demoDate);
        View::share('demoNotifications', $notifications);
        $isDemoIdentity = $request->session()->get('demo_identity', false);
        View::share(
            'organizationName',
            $isDemoIdentity ? config('demo.demo_organization_name') : config('demo.organization_name')
        );
        View::share('currentUserName', $isDemoIdentity ? 'Demo' : $request->user()->name);
        View::share('currentUserInitials', $isDemoIdentity ? 'DM' : $request->user()->avatar_initials);

        return $next($request);
    }
}

