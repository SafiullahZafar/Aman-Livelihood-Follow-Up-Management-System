<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBeneficiaryRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $action = $this->isMethod('post') ? 'create' : 'edit';

        return $user?->canAccessModule('beneficiaries', $action) ?? false;
    }

    public function rules(): array
    {
        $workspaceId = $this->attributes->get('demoWorkspace')?->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'in:Female,Male,Other'],
            'age_group' => ['required', 'string', 'max:50'],
            'province' => ['required', 'string', 'max:100'],
            'district' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'registration_date' => ['required', 'date'],
            'existing_skills' => ['required', 'string', 'max:255'],
            'employment_status' => ['required', 'string', 'max:120'],
            'previous_occupation' => ['nullable', 'string', 'max:255'],
            'previous_monthly_income' => ['nullable', 'integer', 'min:0', 'max:10000000'],
            'assistance_required' => ['required', 'string', 'max:2000'],
            'livelihood_objectives' => ['required', 'string', 'max:2000'],
            'programme_id' => [
                'required',
                Rule::exists('programmes', 'id')->where('demo_workspace_id', $workspaceId),
            ],
            'assigned_officer_id' => ['required', 'exists:users,id'],
            'enrollment_date' => ['required', 'date'],
            'status' => ['required', 'in:Active,Under Assessment,Receiving Assistance,Completed,Inactive,Archived'],
            'general_remarks' => ['nullable', 'string', 'max:2000'],
            'relevant_support_needs' => ['nullable', 'string', 'max:2000'],
        ];
    }
}

