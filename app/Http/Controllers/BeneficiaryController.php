<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBeneficiaryRequest;
use App\Models\ActivityLog;
use App\Models\AssistanceRecord;
use App\Models\Beneficiary;
use App\Models\DemoWorkspace;
use App\Models\Programme;
use App\Models\User;
use App\Services\DemoWorkspaceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BeneficiaryController extends Controller
{
    public function index(Request $request): View
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        $user = $request->user();

        $query = $workspace->beneficiaries()
            ->with(['programme', 'business', 'assignedOfficer']);

        if ($user->isFieldOfficer()) {
            $query->where('assigned_officer_id', $user->id);
        }

        if ($search = trim((string) $request->get('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('beneficiary_code', 'like', "%{$search}%");
            });
        }

        if ($city = $request->get('city')) {
            $query->where('city', $city);
        }

        if ($programmeId = $request->get('programme_id')) {
            $query->where('programme_id', $programmeId);
        }

        if ($category = $request->get('category')) {
            $query->whereHas('business', fn ($q) => $q->where('category', $category));
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        } else {
            $query->notArchived();
        }

        $totalBeneficiaries = (clone $query)->count();
        $beneficiaries = $query->orderBy('beneficiary_code')->paginate(10)->withQueryString();
        $programmes = $workspace->programmes()->notArchived()->orderBy('name')->get();
        $cities = $workspace->beneficiaries()->distinct()->pluck('city');
        $categories = $workspace->businesses()->distinct()->pluck('category');

        $assistanceTotalsByBeneficiary = $workspace->assistanceRecords()
            ->notArchived()
            ->where('is_value_unknown', false)
            ->selectRaw('beneficiary_id, COALESCE(SUM(financial_value), 0) as total_value')
            ->groupBy('beneficiary_id')
            ->pluck('total_value', 'beneficiary_id');

        return view('pages.beneficiaries.index', [
            'beneficiaries' => $beneficiaries,
            'totalBeneficiaries' => $totalBeneficiaries,
            'assistanceTotalsByBeneficiary' => $assistanceTotalsByBeneficiary,
            'programmes' => $programmes,
            'cities' => $cities,
            'categories' => $categories,
            'filters' => $request->only(['search', 'city', 'programme_id', 'category', 'status']),
        ]);
    }

    public function create(Request $request): View
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        $nextNumber = $workspace->beneficiaries()->count() + 1;
        $nextCode = 'AWO-BEN-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);

        return view('pages.beneficiaries.form', [
            'beneficiary' => null,
            'nextCode' => $nextCode,
            'programmes' => $workspace->programmes()->notArchived()->orderBy('name')->get(),
            'officers' => $request->user()->isProgrammeManager()
                ? User::where('role', User::ROLE_FIELD_OFFICER)->orderBy('name')->get()
                : collect([$request->user()]),
        ]);
    }

    public function store(StoreBeneficiaryRequest $request): RedirectResponse
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        $validated = $request->validated();
        $user = $request->user();
        if ($user->isFieldOfficer()) {
            $assignedProgramme = $workspace->programmes()
                ->whereKey($validated['programme_id'])
                ->whereHas('beneficiaries', fn ($query) => $query->where('assigned_officer_id', $user->id))
                ->exists();
            abort_unless($assignedProgramme, 403);
            $validated['assigned_officer_id'] = $user->id;
        }

        $nextNumber = $workspace->beneficiaries()->count() + 1;
        $code = 'AWO-BEN-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);

        $beneficiary = Beneficiary::create([
            ...$validated,
            'demo_workspace_id' => $workspace->id,
            'beneficiary_code' => $code,
            'archived_at' => $validated['status'] === Beneficiary::STATUS_ARCHIVED ? now() : null,
        ]);

        ActivityLog::create([
            'demo_workspace_id' => $workspace->id,
            'beneficiary_id' => $beneficiary->id,
            'actor_id' => $request->user()->id,
            'event_type' => 'beneficiary_created',
            'title' => "Beneficiary enrolled: {$beneficiary->name}",
            'description' => "Beneficiary {$beneficiary->beneficiary_code} enrolled in {$beneficiary->city}, {$beneficiary->province}.",
            'occurred_at' => DemoWorkspaceService::demoNow()->setTime(10, 0),
        ]);

        return redirect()->route('beneficiaries.show', $beneficiary)
            ->with('success', "Beneficiary {$beneficiary->name} enrolled successfully.");
    }

    public function show(Request $request, Beneficiary $beneficiary): View
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        abort_unless($beneficiary->demo_workspace_id === $workspace->id, 404);

        if ($request->user()->isFieldOfficer() && $beneficiary->assigned_officer_id !== $request->user()->id) {
            abort(403);
        }

        $beneficiary->load([
            'programme',
            'assignedOfficer',
            'business.assistanceRecords' => fn ($q) => $q->notArchived()->with('recordedBy')->orderBy('assistance_date'),
            'business.followUpVisits' => fn ($q) => $q->notCancelled()->orderBy('follow_up_number'),
            'business.supportRequests' => fn ($q) => $q->orderBy('request_date'),
            'assistanceRecords' => fn ($q) => $q->notArchived()->with(['recordedBy', 'business'])->orderBy('assistance_date'),
        ]);

        $assistanceRecords = $beneficiary->assistanceRecords;
        if ($assistanceRecords->isEmpty() && $beneficiary->business) {
            $assistanceRecords = $beneficiary->business->assistanceRecords;
        }

        $totalInitialAssistance = (int) $assistanceRecords
            ->where('assistance_stage', AssistanceRecord::STAGE_INITIAL)
            ->where('is_value_unknown', false)
            ->sum('financial_value');

        $totalAdditionalAssistance = (int) $assistanceRecords
            ->where('assistance_stage', AssistanceRecord::STAGE_ADDITIONAL)
            ->where('is_value_unknown', false)
            ->sum('financial_value');

        return view('pages.beneficiaries.show', [
            'beneficiary' => $beneficiary,
            'business' => $beneficiary->business,
            'assistanceRecords' => $assistanceRecords,
            'totalInitialAssistance' => $totalInitialAssistance,
            'totalAdditionalAssistance' => $totalAdditionalAssistance,
            'overallAssistance' => $totalInitialAssistance + $totalAdditionalAssistance,
            'programmes' => $workspace->programmes()->notArchived()->orderBy('name')->get(),
        ]);
    }

    public function edit(Request $request, Beneficiary $beneficiary): View
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        abort_unless($beneficiary->demo_workspace_id === $workspace->id, 404);
        abort_if(
            $request->user()->isFieldOfficer() && $beneficiary->assigned_officer_id !== $request->user()->id,
            403
        );

        return view('pages.beneficiaries.form', [
            'beneficiary' => $beneficiary,
            'nextCode' => $beneficiary->beneficiary_code,
            'programmes' => $workspace->programmes()->notArchived()->orderBy('name')->get(),
            'officers' => $request->user()->isProgrammeManager()
                ? User::where('role', User::ROLE_FIELD_OFFICER)->orderBy('name')->get()
                : collect([$request->user()]),
        ]);
    }

    public function update(StoreBeneficiaryRequest $request, Beneficiary $beneficiary): RedirectResponse
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        abort_unless($beneficiary->demo_workspace_id === $workspace->id, 404);

        $validated = $request->validated();
        abort_if(
            $request->user()->isFieldOfficer() && $beneficiary->assigned_officer_id !== $request->user()->id,
            403
        );
        if ($request->user()->isFieldOfficer()) {
            $validated['assigned_officer_id'] = $request->user()->id;
        }
        $beneficiary->update([
            ...$validated,
            'archived_at' => $validated['status'] === Beneficiary::STATUS_ARCHIVED ? ($beneficiary->archived_at ?? now()) : null,
        ]);

        return redirect()->route('beneficiaries.show', $beneficiary)
            ->with('success', "Beneficiary {$beneficiary->name} updated successfully.");
    }

    public function archive(Request $request, Beneficiary $beneficiary): RedirectResponse
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        abort_unless($beneficiary->demo_workspace_id === $workspace->id, 404);
        abort_if(
            $request->user()->isFieldOfficer() && $beneficiary->assigned_officer_id !== $request->user()->id,
            403
        );

        $beneficiary->update([
            'status' => Beneficiary::STATUS_ARCHIVED,
            'archived_at' => now(),
        ]);

        return redirect()->route('beneficiaries.index')
            ->with('success', "Beneficiary {$beneficiary->name} has been archived.");
    }
}
