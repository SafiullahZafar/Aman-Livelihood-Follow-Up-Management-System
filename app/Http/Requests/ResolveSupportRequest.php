<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ResolveSupportRequest extends FormRequest
{
    public function authorize(): bool
    {
        $supportRequest = $this->route('supportRequest');
        return $supportRequest && $this->user()?->can('resolve', $supportRequest);
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'in:Pending,In Progress,Resolved'],
            'management_remarks' => ['nullable', 'string', 'max:2000'],
            'resolution_notes' => ['nullable', 'required_if:status,Resolved', 'string', 'max:2000'],
        ];
    }
}

