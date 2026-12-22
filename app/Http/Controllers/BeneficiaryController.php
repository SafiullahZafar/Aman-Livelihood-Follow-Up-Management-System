<?php

namespace App\Http\Controllers;

use App\Models\Beneficiary;
use App\Models\DemoWorkspace;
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
        }

        $beneficiaries = $query->orderBy('beneficiary_code')->get();
        $programmes = $workspace->programmes()->orderBy('name')->get();
        $cities = $workspace->beneficiaries()->distinct()->pluck('city');
        $categories = $workspace->businesses()->distinct()->pluck('category');

        return view('pages.beneficiaries.index', [
            'beneficiaries' => $beneficiaries,
            'programmes' => $programmes,
            'cities' => $cities,
            'categories' => $categories,
            'filters' => $request->only(['search', 'city', 'programme_id', 'category', 'status']),
        ]);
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
            'business.assistanceRecords',
            'business.followUpVisits' => fn ($q) => $q->orderBy('follow_up_number'),
            'business.supportRequests' => fn ($q) => $q->orderBy('request_date'),
        ]);

        return view('pages.beneficiaries.show', [
            'beneficiary' => $beneficiary,
            'business' => $beneficiary->business,
        ]);
    }
}

