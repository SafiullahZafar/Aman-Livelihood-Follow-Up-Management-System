<?php

namespace App\Http\Controllers;

use App\Http\Requests\ResolveSupportRequest;
use App\Models\ActivityLog;
use App\Models\DemoWorkspace;
use App\Models\SupportRequest;
use App\Services\DemoWorkspaceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupportRequestController extends Controller
{
    public function index(Request $request): View
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        $user = $request->user();

        $baseQuery = $workspace->supportRequests()
            ->with(['beneficiary', 'business', 'followUpVisit', 'requestedBy', 'resolvedBy']);

        if ($user->isFieldOfficer()) {
            $baseQuery->where('requested_by_id', $user->id);
        }

        $allRequests = (clone $baseQuery)->get();

        $query = clone $baseQuery;

        if ($search = trim((string) $request->get('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('request_code', 'like', "%{$search}%")
                    ->orWhere('request_type', 'like', "%{$search}%")
                    ->orWhere('requested_assistance', 'like', "%{$search}%")
                    ->orWhereHas('beneficiary', fn ($bq) => $bq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($type = $request->get('request_type')) {
            $query->where('request_type', $type);
        }

        if ($priority = $request->get('priority')) {
            $query->where('priority', $priority);
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($dateFrom = $request->get('date_from')) {
            $query->whereDate('request_date', '>=', $dateFrom);
        }

        if ($dateTo = $request->get('date_to')) {
            $query->whereDate('request_date', '<=', $dateTo);
        }

        $requests = $query->orderByDesc('request_date')->orderByDesc('id')->get();

        return view('pages.support-requests.index', [
            'requests' => $requests,
            'summary' => [
                'total' => $allRequests->count(),
                'pending' => $allRequests->where('status', SupportRequest::STATUS_PENDING)->count(),
                'in_progress' => $allRequests->where('status', SupportRequest::STATUS_IN_PROGRESS)->count(),
                'resolved' => $allRequests->where('status', SupportRequest::STATUS_RESOLVED)->count(),
            ],
            'requestTypes' => $workspace->supportRequests()->distinct()->pluck('request_type'),
            'filters' => $request->only(['search', 'request_type', 'priority', 'status', 'date_from', 'date_to']),
            'highlightId' => $request->get('highlight'),
        ]);
    }

    public function updateStatus(ResolveSupportRequest $request, SupportRequest $supportRequest): RedirectResponse
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        abort_unless($supportRequest->demo_workspace_id === $workspace->id, 404);

        $validated = $request->validated();
        $demoDate = DemoWorkspaceService::demoNow();

        $isResolved = $validated['status'] === SupportRequest::STATUS_RESOLVED;

        $supportRequest->update([
            'status' => $validated['status'],
            'management_remarks' => $validated['management_remarks'] ?? $supportRequest->management_remarks,
            'resolution_notes' => $isResolved ? $validated['resolution_notes'] : $supportRequest->resolution_notes,
            'resolution_date' => $isResolved ? $demoDate->toDateString() : null,
            'resolved_by_id' => $isResolved ? $request->user()->id : null,
        ]);

        ActivityLog::create([
            'demo_workspace_id' => $workspace->id,
            'business_id' => $supportRequest->business_id,
            'beneficiary_id' => $supportRequest->beneficiary_id,
            'follow_up_visit_id' => $supportRequest->follow_up_visit_id,
            'support_request_id' => $supportRequest->id,
            'actor_id' => $request->user()->id,
            'event_type' => $isResolved ? 'support_resolved' : 'support_updated',
            'title' => $isResolved ? 'Support request resolved' : "Support request marked {$validated['status']}",
            'description' => $isResolved ? $validated['resolution_notes'] : ($validated['management_remarks'] ?? "Status changed to {$validated['status']}."),
            'occurred_at' => $demoDate->copy()->setTime(14, 0),
        ]);

        return back()->with('success', "Support request {$supportRequest->request_code} updated to {$validated['status']}.");
    }
}

