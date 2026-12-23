<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAssistanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $action = $this->isMethod('post') ? 'create' : 'edit';

        return $user?->canAccessModule('assistance', $action) ?? false;
    }

    public function rules(): array
    {
        $workspaceId = $this->attributes->get('demoWorkspace')?->id;

        return [
            'beneficiary_id' => [
                'required',
                Rule::exists('beneficiaries', 'id')->where('demo_workspace_id', $workspaceId),
            ],
            'programme_id' => [
                'required',
                Rule::exists('programmes', 'id')->where('demo_workspace_id', $workspaceId),
            ],
            'business_id' => [
                'nullable',
                Rule::exists('businesses', 'id')->where('demo_workspace_id', $workspaceId),
            ],
            'assistance_type' => [
                'required',
                'in:Financial Assistance,Equipment,Raw Materials,Training,Business Supplies,Technical Support,Other',
            ],
            'description' => ['required', 'string', 'max:2000'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100000'],
            'unit_value' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'is_value_unknown' => ['nullable', 'boolean'],
            'assistance_date' => ['required', 'date'],
            'assistance_stage' => ['required', 'in:Initial Assistance,Additional Assistance'],
            'provided_by' => ['required', 'string', 'max:255'],
            'remarks' => ['nullable', 'string', 'max:2000'],
        ];
    }
}

