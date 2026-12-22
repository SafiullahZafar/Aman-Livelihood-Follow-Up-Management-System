<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RescheduleVisitRequest extends FormRequest
{
    public function authorize(): bool
    {
        $visit = $this->route('followUpVisit');
        return $visit && $this->user()?->can('reschedule', $visit);
    }

    public function rules(): array
    {
        return [
            'scheduled_date' => ['required', 'date'],
            'purpose' => ['nullable', 'string', 'max:255'],
        ];
    }
}

