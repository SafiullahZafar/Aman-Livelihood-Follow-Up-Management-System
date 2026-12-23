<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Programme extends Model
{
    public const STATUS_PLANNED = 'Planned';
    public const STATUS_ACTIVE = 'Active';
    public const STATUS_COMPLETED = 'Completed';
    public const STATUS_ARCHIVED = 'Archived';

    protected $fillable = [
        'demo_workspace_id',
        'code',
        'name',
        'category',
        'description',
        'objectives',
        'target_beneficiaries',
        'province',
        'district',
        'city',
        'starting_date',
        'expected_ending_date',
        'assigned_manager_id',
        'status',
        'archived_at',
    ];

    protected function casts(): array
    {
        return [
            'starting_date' => 'date',
            'expected_ending_date' => 'date',
            'archived_at' => 'datetime',
        ];
    }

    public function scopeNotArchived(Builder $query): Builder
    {
        return $query->whereNull('archived_at')->where('status', '!=', self::STATUS_ARCHIVED);
    }

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(DemoWorkspace::class, 'demo_workspace_id');
    }

    public function assignedManager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_manager_id');
    }

    public function beneficiaries(): HasMany
    {
        return $this->hasMany(Beneficiary::class);
    }

    public function businesses(): HasMany
    {
        return $this->hasMany(Business::class);
    }

    public function assistanceRecords(): HasMany
    {
        return $this->hasMany(AssistanceRecord::class);
    }

    public function getLocationAttribute(): string
    {
        return collect([$this->city, $this->district, $this->province])->filter()->unique()->implode(', ');
    }
}
