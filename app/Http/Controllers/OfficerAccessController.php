<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OfficerAccessController extends Controller
{
    public function index(Request $request): View
    {
        $workspace = $request->attributes->get('demoWorkspace');
        $officers = User::where('role', User::ROLE_FIELD_OFFICER)
            ->withCount([
                'assignedBeneficiaries' => fn ($query) => $query->where('demo_workspace_id', $workspace->id),
                'assignedBusinesses' => fn ($query) => $query->where('demo_workspace_id', $workspace->id),
            ])
            ->orderBy('name')
            ->get();

        return view('pages.officer-access.index', [
            'officers' => $officers,
            'modules' => User::moduleDefinitions(),
        ]);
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
