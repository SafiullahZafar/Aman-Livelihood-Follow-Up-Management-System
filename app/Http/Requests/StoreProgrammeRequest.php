<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProgrammeRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $action = $this->isMethod('post') ? 'create' : 'edit';

        return $user?->canAccessModule('programmes', $action) ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:3000'],
            'objectives' => ['required', 'string', 'max:3000'],
            'target_beneficiaries' => ['required', 'string', 'max:1000'],
            'province' => ['required', 'string', 'max:100'],
            'district' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'starting_date' => ['required', 'date'],
            'expected_ending_date' => ['nullable', 'date', 'after_or_equal:starting_date'],
            'assigned_manager_id' => ['required', 'exists:users,id'],
            'status' => ['required', 'in:Planned,Active,Completed,Archived'],
        ];
    }
}

