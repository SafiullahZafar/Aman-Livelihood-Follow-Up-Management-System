<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOfficerRequest;
use App\Models\ActivityLog;
use App\Models\Beneficiary;
use App\Models\CaseAssignment;
use App\Models\DemoWorkspace;
use App\Models\FollowUpVisit;
use App\Models\User;
use App\Services\DemoWorkspaceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OfficerAccessController extends Controller
{
    public function index(Request $request): View
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');

        $query = User::where('role', User::ROLE_FIELD_OFFICER)
            ->with('assignedProgramme');

        if ($search = trim((string) $request->get('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('officer_code', 'like', "%{$search}%");
            });
        }

        if ($programmeId = $request->get('programme_id')) {
            $query->where('assigned_programme_id', $programmeId);
        }

        $status = $request->get('status');
        if ($status === 'Active') {
            $query->where('is_active', true);
        } elseif ($status === 'Inactive') {
            $query->where('is_active', false);
        }

        $officers = $query
            ->withCount([
                'assignedBeneficiaries' => fn ($q) => $q->where('demo_workspace_id', $workspace->id)->notArchived(),
                'assignedBusinesses' => fn ($q) => $q->where('demo_workspace_id', $workspace->id)->notArchived(),
                'assignedVisits as completed_visits_count' => fn ($q) => $q->where('demo_workspace_id', $workspace->id)->where('visit_status', FollowUpVisit::STATUS_COMPLETED),
                'assignedVisits as pending_visits_count' => fn ($q) => $q->where('demo_workspace_id', $workspace->id)->whereIn('visit_status', [FollowUpVisit::STATUS_SCHEDULED, FollowUpVisit::STATUS_OVERDUE])->whereNull('cancelled_at'),
            ])
            ->orderBy('officer_code')
            ->orderBy('name')
            ->get();

        $allOfficersCount = User::where('role', User::ROLE_FIELD_OFFICER)->count();
        $activeOfficersCount = User::where('role', User::ROLE_FIELD_OFFICER)->where('is_active', true)->count();
        $assignedBeneficiariesCount = $workspace->beneficiaries()->notArchived()->whereNotNull('assigned_officer_id')->count();
        $unassignedBeneficiariesCount = $workspace->beneficiaries()->notArchived()->whereNull('assigned_officer_id')->count();

        $programmes = $workspace->programmes()->notArchived()->orderBy('name')->get();
        $beneficiaries = $workspace->beneficiaries()->notArchived()->with('assignedOfficer')->orderBy('name')->get();

        return view('pages.officer-access.index', [
            'officers' => $officers,
            'modules' => User::moduleDefinitions(),
            'programmes' => $programmes,
            'beneficiaries' => $beneficiaries,
            'filters' => $request->only(['search', 'programme_id', 'status']),
            'summary' => [
                'total_officers' => $allOfficersCount,
                'active_officers' => $activeOfficersCount,
                'assigned_beneficiaries' => $assignedBeneficiariesCount,
                'unassigned_beneficiaries' => $unassignedBeneficiariesCount,
            ],
        ]);
    }

    public function create(Request $request): View
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        $nextNumber = User::where('role', User::ROLE_FIELD_OFFICER)->count() + 1;
        $nextCode = 'AWO-OFF-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);

        return view('pages.officer-access.form', [
            'officer' => null,
            'nextCode' => $nextCode,
            'programmes' => $workspace->programmes()->notArchived()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreOfficerRequest $request): RedirectResponse
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        $validated = $request->validated();

        $nextNumber = User::where('role', User::ROLE_FIELD_OFFICER)->count() + 1;
        $code = 'AWO-OFF-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
        $parts = preg_split('/\s+/', trim($validated['name'])) ?: [];
        $initials = collect($parts)->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('') ?: 'FO';

        $officer = User::create([
            'officer_code' => $code,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => User::ROLE_FIELD_OFFICER,
            'designation' => 'Field Officer',
            'avatar_initials' => $initials,
            'assigned_programme_id' => $validated['assigned_programme_id'] ?? null,
            'province' => $validated['province'],
            'district' => $validated['district'],
            'city' => $validated['city'],
            'joining_date' => $validated['joining_date'],
            'is_active' => (bool) $validated['is_active'],
            'module_permissions' => User::defaultModulePermissions(),
        ]);

        ActivityLog::create([
            'demo_workspace_id' => $workspace->id,
            'actor_id' => $request->user()->id,
            'event_type' => 'officer_created',
            'title' => "Field Officer added: {$officer->name}",
            'description' => "Officer {$officer->officer_code} added for {$officer->city}, {$officer->province}.",
            'occurred_at' => DemoWorkspaceService::demoNow()->setTime(10, 0),
        ]);

        return redirect()->route('officer-access.show', $officer)
            ->with('success', "Field Officer {$officer->name} created successfully.");
    }

    public function show(Request $request, User $user): View
    {
        abort_unless($user->isFieldOfficer(), 404);

        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        $user->load('assignedProgramme');

        $beneficiaries = $workspace->beneficiaries()
            ->notArchived()
            ->where('assigned_officer_id', $user->id)
            ->with(['programme', 'business'])
            ->orderBy('beneficiary_code')
            ->get();

        $businesses = $workspace->businesses()
            ->notArchived()
            ->where('assigned_officer_id', $user->id)
            ->with('beneficiary')
            ->orderBy('business_code')
            ->get();

        $visits = $workspace->followUpVisits()
            ->notCancelled()
            ->where('assigned_officer_id', $user->id)
            ->with(['beneficiary', 'business'])
            ->orderByDesc('scheduled_date')
            ->get();

        $requests = $workspace->supportRequests()
            ->where('requested_by_id', $user->id)
            ->with(['beneficiary', 'business', 'followUpVisit'])
            ->orderByDesc('request_date')
            ->get();

        return view('pages.officer-access.show', [
            'officer' => $user,
            'beneficiaries' => $beneficiaries,
            'businesses' => $businesses,
            'visits' => $visits,
            'requests' => $requests,
            'modules' => User::moduleDefinitions(),
            'permissions' => $user->resolvedModulePermissions(),
            'summary' => [
                'assigned_beneficiaries' => $beneficiaries->count(),
                'assigned_businesses' => $businesses->count(),
                'total_scheduled_visits' => $visits->count(),
                'completed_visits' => $visits->where('visit_status', FollowUpVisit::STATUS_COMPLETED)->count(),
                'pending_visits' => $visits->where('visit_status', FollowUpVisit::STATUS_SCHEDULED)->count(),
                'overdue_visits' => $visits->where('visit_status', FollowUpVisit::STATUS_OVERDUE)->count(),
                'requests_submitted' => $requests->count(),
            ],
        ]);
    }

    public function edit(Request $request, User $user): View
    {
        abort_unless($user->isFieldOfficer(), 404);

        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');

        return view('pages.officer-access.form', [
            'officer' => $user,
            'nextCode' => $user->officer_code ?? ('AWO-OFF-' . str_pad((string) $user->id, 3, '0', STR_PAD_LEFT)),
            'programmes' => $workspace->programmes()->notArchived()->orderBy('name')->get(),
        ]);
    }

    public function updateProfile(StoreOfficerRequest $request, User $user): RedirectResponse
    {
        abort_unless($user->isFieldOfficer(), 404);
        $validated = $request->validated();

        $parts = preg_split('/\s+/', trim($validated['name'])) ?: [];
        $initials = collect($parts)->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('') ?: $user->avatar_initials;

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'avatar_initials' => $initials,
            'assigned_programme_id' => $validated['assigned_programme_id'] ?? null,
            'province' => $validated['province'],
            'district' => $validated['district'],
            'city' => $validated['city'],
            'joining_date' => $validated['joining_date'],
            'is_active' => (bool) $validated['is_active'],
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()->route('officer-access.show', $user)
            ->with('success', "Field Officer {$user->name} updated successfully.");
    }

    public function toggleStatus(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->isFieldOfficer(), 404);

        $newStatus = ! $user->isActive();
        $user->update(['is_active' => $newStatus]);

        // Invalidate existing database sessions if deactivated
        if (! $newStatus) {
            DB::table('sessions')->where('user_id', $user->id)->delete();
        }

        $label = $newStatus ? 'activated' : 'deactivated';

        return back()->with('success', "Field Officer {$user->name} has been {$label}.");
    }

    public function assignBeneficiary(Request $request): RedirectResponse
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');

        $validated = $request->validate([
            'programme_id' => ['required', Rule::exists('programmes', 'id')->where('demo_workspace_id', $workspace->id)],
            'beneficiary_id' => ['required', Rule::exists('beneficiaries', 'id')->where('demo_workspace_id', $workspace->id)],
            'to_officer_id' => ['required', Rule::exists('users', 'id')->where('role', User::ROLE_FIELD_OFFICER)->where('is_active', 1)],
            'effective_date' => ['required', 'date'],
            'reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $beneficiary = Beneficiary::where('demo_workspace_id', $workspace->id)->findOrFail($validated['beneficiary_id']);
        $newOfficer = User::where('role', User::ROLE_FIELD_OFFICER)->findOrFail($validated['to_officer_id']);

        if ((int) $beneficiary->assigned_officer_id === (int) $newOfficer->id) {
            return back()->withErrors(['to_officer_id' => "{$beneficiary->name} is already assigned to {$newOfficer->name}."]);
        }

        DB::transaction(function () use ($workspace, $beneficiary, $newOfficer, $validated, $request) {
            $previousOfficerId = $beneficiary->assigned_officer_id;

            $beneficiary->update([
                'programme_id' => $validated['programme_id'],
                'assigned_officer_id' => $newOfficer->id,
            ]);

            $workspace->businesses()
                ->where('beneficiary_id', $beneficiary->id)
                ->notArchived()
                ->update(['assigned_officer_id' => $newOfficer->id]);

            // Transfer eligible upcoming/overdue visits only; preserve completed visits and their original officer
            $workspace->followUpVisits()
                ->where('beneficiary_id', $beneficiary->id)
                ->notCancelled()
                ->whereIn('visit_status', [FollowUpVisit::STATUS_SCHEDULED, FollowUpVisit::STATUS_OVERDUE])
                ->update(['assigned_officer_id' => $newOfficer->id]);

            CaseAssignment::create([
                'demo_workspace_id' => $workspace->id,
                'beneficiary_id' => $beneficiary->id,
                'programme_id' => $validated['programme_id'],
                'from_officer_id' => $previousOfficerId,
                'to_officer_id' => $newOfficer->id,
                'assigned_by_id' => $request->user()->id,
                'action_type' => $previousOfficerId ? 'transferred' : 'assigned',
                'effective_date' => $validated['effective_date'],
                'reason' => $validated['reason'] ?? null,
            ]);

            ActivityLog::create([
                'demo_workspace_id' => $workspace->id,
                'beneficiary_id' => $beneficiary->id,
                'actor_id' => $request->user()->id,
                'event_type' => 'case_assigned',
                'title' => $previousOfficerId ? "Case transferred: {$beneficiary->name}" : "Case assigned: {$beneficiary->name}",
                'description' => "Assigned to {$newOfficer->name}" . (! empty($validated['reason']) ? " — {$validated['reason']}" : '.'),
                'occurred_at' => DemoWorkspaceService::demoNow()->setTime(10, 30),
            ]);
        });

        return back()->with('success', "{$beneficiary->name} has been assigned to {$newOfficer->name}.");
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->isFieldOfficer(), 404);

        $moduleDefinitions = User::moduleDefinitions();
        $rules = ['permissions' => ['required', 'array']];

        foreach ($moduleDefinitions as $module => $definition) {
            $actions = array_keys($definition['actions']);
            $rules["permissions.{$module}"] = ['required', 'array:' . implode(',', $actions)];

            foreach ($actions as $action) {
                $rules["permissions.{$module}.{$action}"] = ['sometimes', 'boolean'];
            }
        }

        $validated = $request->validate($rules);
        $permissions = [];

        foreach ($moduleDefinitions as $module => $definition) {
            foreach ($definition['actions'] as $action => $label) {
                $permissions[$module][$action] = (bool) ($validated['permissions'][$module][$action] ?? false);
            }
        }

        $user->update(['module_permissions' => $permissions]);

        return back()->with('success', "Module access updated for {$user->name}.");
    }
}
