<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssistanceRecord extends Model
{
    protected $fillable = [
        'demo_workspace_id',
        'business_id',
        'programme_id',
        'assistance_type',
        'assistance_date',
        'financial_value',
        'equipment_provided',
        'training_provided',
        'purpose',
    ];

    protected function casts(): array
    {
        return [
            'assistance_date' => 'date',
            'financial_value' => 'integer',
        ];
    }

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(DemoWorkspace::class, 'demo_workspace_id');
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function programme(): BelongsTo
    {
        return $this->belongsTo(Programme::class);
    }
}

