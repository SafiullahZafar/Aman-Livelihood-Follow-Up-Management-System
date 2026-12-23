<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOfficerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isProgrammeManager();
    }

    public function rules(): array
    {
        /** @var User|null $officer */
        $officer = $this->route('user');
        $workspaceId = $this->attributes->get('demoWorkspace')?->id;

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($officer?->id),
            ],
            'assigned_programme_id' => [
                'nullable',
                Rule::exists('programmes', 'id')->where('demo_workspace_id', $workspaceId),
            ],
            'province' => ['required', 'string', 'max:100'],
            'district' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'joining_date' => ['required', 'date'],
            'is_active' => ['required', 'boolean'],
        ];

        if ($officer === null) {
            $rules['password'] = ['required', 'string', 'min:8', 'confirmed'];
        } else {
            $rules['password'] = ['nullable', 'string', 'min:8', 'confirmed'];
        }

        return $rules;
    }
}

