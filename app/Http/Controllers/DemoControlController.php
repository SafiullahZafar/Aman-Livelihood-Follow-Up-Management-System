<?php

namespace App\Http\Controllers;

use App\Models\DemoWorkspace;
use App\Models\FollowUpVisit;
use App\Services\DemoWorkspaceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DemoControlController extends Controller
{
    public function __construct(private readonly DemoWorkspaceService $workspaceService)
    {
    }

    public function reset(Request $request): RedirectResponse
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        $this->workspaceService->resetWorkspace($workspace);

        return redirect()->route('dashboard')
            ->with('success', 'Demonstration workspace has been restored to the original 3-month baseline.');
    }

    public function reopenMonthThree(Request $request): RedirectResponse
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        $business = $workspace->businesses()->orderBy('id')->firstOrFail();
        abort_unless(
            $request->user()->isProgrammeManager()
                || $business->assigned_officer_id === $request->user()->id,
            403
        );

        $this->workspaceService->reopenMonthThree($workspace, $request->user());

        $monthThree = $workspace->followUpVisits()
            ->where('follow_up_number', 3)
            ->first();

        if ($request->user()->isFieldOfficer() && $monthThree) {
            return redirect()->route('follow-ups.conduct', $monthThree)
                ->with('success', 'Month 3 Follow-Up (VIS-003) has been reopened. You can now complete the checklist.');
        }

        return redirect()->route('dashboard')
            ->with('success', 'Month 3 Follow-Up (VIS-003) has been reopened. Switch to Field Officer or open Follow-Up Visits to conduct it.');
    }
}

