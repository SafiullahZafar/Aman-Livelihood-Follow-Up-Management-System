<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAssistanceRequest;
use App\Models\ActivityLog;
use App\Models\AssistanceRecord;
use App\Models\Beneficiary;
use App\Models\Business;
use App\Models\DemoWorkspace;
use App\Services\DemoWorkspaceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AssistanceRecordController extends Controller
{
    public function __construct(private readonly DemoWorkspaceService $workspaceService)
    {
    }

    public function store(StoreAssistanceRequest $request): RedirectResponse
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        $validated = $request->validated();
        if ($request->user()->isFieldOfficer()) {
            $beneficiary = Beneficiary::where('demo_workspace_id', $workspace->id)
                ->whereKey($validated['beneficiary_id'])
                ->where('assigned_officer_id', $request->user()->id)
                ->firstOrFail();
            if (! empty($validated['business_id'])) {
                abort_unless(
                    Business::where('demo_workspace_id', $workspace->id)
                        ->whereKey($validated['business_id'])
                        ->where('assigned_officer_id', $request->user()->id)
                        ->where('beneficiary_id', $beneficiary->id)
                        ->exists(),
                    403
                );
            }
            $validated['programme_id'] = $beneficiary->programme_id;
        }

        $isUnknown = (bool) ($validated['is_value_unknown'] ?? false) || ! isset($validated['unit_value']);
        $quantity = (int) $validated['quantity'];
        $unitValue = $isUnknown ? null : (int) $validated['unit_value'];
        $totalValue = $isUnknown ? null : ($quantity * $unitValue);

        $nextNumber = $workspace->assistanceRecords()->count() + 1;
        $code = 'AST-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);

        $record = AssistanceRecord::create([
            'demo_workspace_id' => $workspace->id,
            'beneficiary_id' => $validated['beneficiary_id'],
            'programme_id' => $validated['programme_id'],
            'business_id' => $validated['business_id'] ?? null,
            'assistance_code' => $code,
            'assistance_type' => $validated['assistance_type'],
            'description' => $validated['description'],
            'quantity' => $quantity,
            'unit_value' => $unitValue,
            'financial_value' => $totalValue,
            'assistance_date' => $validated['assistance_date'],
            'assistance_stage' => $validated['assistance_stage'],
            'provided_by' => $validated['provided_by'],
            'recorded_by_id' => $request->user()->id,
            'equipment_provided' => $validated['assistance_type'] === 'Equipment' ? $validated['description'] : null,
            'training_provided' => $validated['assistance_type'] === 'Training' ? $validated['description'] : null,
            'purpose' => $validated['description'],
            'remarks' => $validated['remarks'] ?? null,
            'is_value_unknown' => $isUnknown,
        ]);

        if ($record->business_id) {
            $business = Business::find($record->business_id);
            if ($business) {
                $this->workspaceService->recalculateBusinessFromVisits($business);
            }
        }

        $beneficiary = Beneficiary::find($record->beneficiary_id);

        ActivityLog::create([
            'demo_workspace_id' => $workspace->id,
            'business_id' => $record->business_id,
            'beneficiary_id' => $record->beneficiary_id,
            'actor_id' => $request->user()->id,
            'event_type' => 'assistance_provided',
            'title' => "{$record->assistance_stage} recorded ({$record->assistance_code})",
            'description' => "{$record->description} for {$beneficiary?->name} ({$record->formatted_value}).",
            'occurred_at' => DemoWorkspaceService::demoNow()->setTime(12, 0),
        ]);

        return back()->with('success', "Assistance record {$record->assistance_code} added successfully.");
    }

    public function update(StoreAssistanceRequest $request, AssistanceRecord $assistanceRecord): RedirectResponse
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        abort_unless($assistanceRecord->demo_workspace_id === $workspace->id, 404);
        abort_if(
            $request->user()->isFieldOfficer()
                && (
                    $assistanceRecord->beneficiary?->assigned_officer_id !== $request->user()->id
                    || ($assistanceRecord->business_id !== null
                        && $assistanceRecord->business?->assigned_officer_id !== $request->user()->id)
                ),
            403
        );

        $validated = $request->validated();
        if ($request->user()->isFieldOfficer()) {
            $beneficiary = $workspace->beneficiaries()
                ->whereKey($validated['beneficiary_id'])
                ->where('assigned_officer_id', $request->user()->id)
                ->firstOrFail();
            if (! empty($validated['business_id'])) {
                abort_unless(
                    $workspace->businesses()
                        ->whereKey($validated['business_id'])
                        ->where('assigned_officer_id', $request->user()->id)
                        ->where('beneficiary_id', $beneficiary->id)
                        ->exists(),
                    403
                );
            }
            $validated['programme_id'] = $beneficiary->programme_id;
        }
        $isUnknown = (bool) ($validated['is_value_unknown'] ?? false) || ! isset($validated['unit_value']);
        $quantity = (int) $validated['quantity'];
        $unitValue = $isUnknown ? null : (int) $validated['unit_value'];
        $totalValue = $isUnknown ? null : ($quantity * $unitValue);

        $assistanceRecord->update([
            'beneficiary_id' => $validated['beneficiary_id'],
            'programme_id' => $validated['programme_id'],
            'business_id' => $validated['business_id'] ?? null,
            'assistance_type' => $validated['assistance_type'],
            'description' => $validated['description'],
            'quantity' => $quantity,
            'unit_value' => $unitValue,
            'financial_value' => $totalValue,
            'assistance_date' => $validated['assistance_date'],
            'assistance_stage' => $validated['assistance_stage'],
            'provided_by' => $validated['provided_by'],
            'remarks' => $validated['remarks'] ?? null,
            'is_value_unknown' => $isUnknown,
        ]);

        if ($assistanceRecord->business) {
            $this->workspaceService->recalculateBusinessFromVisits($assistanceRecord->business);
        }

        return back()->with('success', "Assistance record {$assistanceRecord->assistance_code} updated.");
    }

    public function archive(Request $request, AssistanceRecord $assistanceRecord): RedirectResponse
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        abort_unless($assistanceRecord->demo_workspace_id === $workspace->id, 404);
        abort_if(
            $request->user()->isFieldOfficer()
                && (
                    $assistanceRecord->beneficiary?->assigned_officer_id !== $request->user()->id
                    || ($assistanceRecord->business_id !== null
                        && $assistanceRecord->business?->assigned_officer_id !== $request->user()->id)
                ),
            403
        );

        $assistanceRecord->update(['archived_at' => now()]);

        if ($assistanceRecord->business) {
            $this->workspaceService->recalculateBusinessFromVisits($assistanceRecord->business);
        }

        return back()->with('success', "Assistance record {$assistanceRecord->assistance_code} archived.");
    }
}

