<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssistanceRecord extends Model
{
    public const STAGE_INITIAL = 'Initial Assistance';
    public const STAGE_ADDITIONAL = 'Additional Assistance';

    protected $fillable = [
        'demo_workspace_id',
        'beneficiary_id',
        'business_id',
        'programme_id',
        'assistance_code',
        'assistance_type',
        'description',
        'quantity',
        'unit_value',
        'financial_value',
        'assistance_date',
        'assistance_stage',
        'provided_by',
        'recorded_by_id',
        'equipment_provided',
        'training_provided',
        'purpose',
        'remarks',
        'is_value_unknown',
        'archived_at',
    ];

    protected function casts(): array
    {
        return [
            'assistance_date' => 'date',
            'quantity' => 'integer',
            'unit_value' => 'integer',
            'financial_value' => 'integer',
            'is_value_unknown' => 'boolean',
            'archived_at' => 'datetime',
        ];
    }

    public function scopeNotArchived(Builder $query): Builder
    {
        return $query->whereNull('archived_at');
    }

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(DemoWorkspace::class, 'demo_workspace_id');
    }

    public function beneficiary(): BelongsTo
    {
        return $this->belongsTo(Beneficiary::class);
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function programme(): BelongsTo
    {
        return $this->belongsTo(Programme::class);
    }

    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by_id');
    }

    public function getFormattedValueAttribute(): string
    {
        if ($this->is_value_unknown || $this->financial_value === null) {
            return 'Value not recorded';
        }

        return 'PKR ' . number_format($this->financial_value);
    }
}
