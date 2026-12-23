<?php

namespace App\Http\Controllers;

use App\Http\Requests\ResolveSupportRequest;
use App\Models\ActivityLog;
use App\Models\AssistanceRecord;
use App\Models\DemoWorkspace;
use App\Models\SupportRequest;
use App\Services\DemoWorkspaceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SupportRequestController extends Controller
{
    public function index(Request $request): View
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        $user = $request->user();

        $baseQuery = $workspace->supportRequests()
            ->with(['beneficiary', 'business', 'followUpVisit', 'requestedBy', 'resolvedBy', 'assistanceRecord']);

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

        $requests = $query->orderByDesc('request_date')->orderByDesc('id')->paginate(12)->withQueryString();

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

        DB::transaction(function () use ($workspace, $supportRequest, $validated, $demoDate, $isResolved, $request) {
            $locked = SupportRequest::where('id', $supportRequest->id)->lockForUpdate()->firstOrFail();

            $assistanceRecordId = $locked->assistance_record_id;

            // Record assistance delivery only when resolved, requested, and NOT already recorded
            if ($isResolved && ($validated['record_delivery'] ?? false) && ! $assistanceRecordId) {
                $isUnknown = (bool) ($validated['delivery_value_unknown'] ?? false) || ! isset($validated['delivery_unit_value']);
                $qty = (int) ($validated['delivery_quantity'] ?? 1);
                $unitVal = $isUnknown ? null : (int) $validated['delivery_unit_value'];
                $totalVal = $isUnknown ? null : ($qty * $unitVal);

                $nextNum = $workspace->assistanceRecords()->count() + 1;
                $astCode = 'AST-' . str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT);

                $category = match ($locked->request_type) {
                    'Business Training', 'Technical Training', 'Marketing Guidance' => 'Training',
                    'Additional Supplies' => 'Business Supplies',
                    'Raw Materials' => 'Raw Materials',
                    'Equipment Repair' => 'Equipment',
                    default => 'Technical Support',
                };

                $record = AssistanceRecord::create([
                    'demo_workspace_id' => $workspace->id,
                    'beneficiary_id' => $locked->beneficiary_id,
                    'business_id' => $locked->business_id,
                    'programme_id' => $locked->beneficiary->programme_id,
                    'assistance_code' => $astCode,
                    'assistance_type' => $category,
                    'description' => $locked->requested_assistance,
                    'quantity' => $qty,
                    'unit_value' => $unitVal,
                    'financial_value' => $totalVal,
                    'assistance_date' => $demoDate->toDateString(),
                    'assistance_stage' => AssistanceRecord::STAGE_ADDITIONAL,
                    'provided_by' => 'Programme Support Team',
                    'recorded_by_id' => $request->user()->id,
                    'purpose' => $locked->resolution_notes ?? $locked->requested_assistance,
                    'remarks' => "Delivered via assistance request {$locked->request_code}.",
                    'is_value_unknown' => $isUnknown,
                ]);

                $assistanceRecordId = $record->id;
            }

            $locked->update([
                'status' => $validated['status'],
                'management_remarks' => $validated['management_remarks'] ?? $locked->management_remarks,
                'resolution_notes' => $isResolved ? $validated['resolution_notes'] : $locked->resolution_notes,
                'resolution_date' => $isResolved ? $demoDate->toDateString() : null,
                'resolved_by_id' => $isResolved ? $request->user()->id : null,
                'assistance_record_id' => $assistanceRecordId,
            ]);

            ActivityLog::create([
                'demo_workspace_id' => $workspace->id,
                'business_id' => $locked->business_id,
                'beneficiary_id' => $locked->beneficiary_id,
                'follow_up_visit_id' => $locked->follow_up_visit_id,
                'support_request_id' => $locked->id,
                'actor_id' => $request->user()->id,
                'event_type' => $isResolved ? 'support_resolved' : 'support_updated',
                'title' => $isResolved ? 'Assistance request resolved' : "Assistance request marked {$validated['status']}",
                'description' => $isResolved ? $validated['resolution_notes'] : ($validated['management_remarks'] ?? "Status changed to {$validated['status']}."),
                'occurred_at' => $demoDate->copy()->setTime(14, 0),
            ]);
        });

        return back()->with('success', "Assistance request {$supportRequest->request_code} updated to {$validated['status']}.");
    }
}
