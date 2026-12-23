<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBusinessRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $action = $this->isMethod('post') ? 'create' : 'edit';

        return $user?->canAccessModule('businesses', $action) ?? false;
    }

    public function rules(): array
    {
        $workspaceId = $this->attributes->get('demoWorkspace')?->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'beneficiary_id' => [
                'required',
                Rule::exists('beneficiaries', 'id')->where('demo_workspace_id', $workspaceId),
            ],
            'programme_id' => [
                'required',
                Rule::exists('programmes', 'id')->where('demo_workspace_id', $workspaceId),
            ],
            'category' => [
                'required',
                'in:Home-Based Tailoring,Food Preparation,Retail Shop,Beauty Services,Barber Shop,Mechanical Workshop,Handicrafts,Agriculture,Digital Services,Freelancing,Other',
            ],
            'description' => ['required', 'string', 'max:2000'],
            'province' => ['required', 'string', 'max:100'],
            'district' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'starting_date' => ['required', 'date'],
            'assigned_officer_id' => ['required', 'exists:users,id'],
            'operational_status' => ['required', 'in:Operational,Temporarily Closed,Permanently Closed,Not Started'],
            'progress_status' => ['required', 'in:Under Assessment,Needs Support,Improving,Stable'],
            'initial_assistance_summary' => ['nullable', 'string', 'max:2000'],
            'remarks' => ['nullable', 'string', 'max:2000'],
        ];
    }
}

