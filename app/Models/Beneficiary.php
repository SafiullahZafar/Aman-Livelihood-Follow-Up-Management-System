<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Beneficiary extends Model
{
    public const STATUS_ACTIVE = 'Active';
    public const STATUS_UNDER_ASSESSMENT = 'Under Assessment';
    public const STATUS_RECEIVING_ASSISTANCE = 'Receiving Assistance';
    public const STATUS_COMPLETED = 'Completed';
    public const STATUS_INACTIVE = 'Inactive';
    public const STATUS_ARCHIVED = 'Archived';

    protected $fillable = [
        'demo_workspace_id',
        'programme_id',
        'assigned_officer_id',
        'beneficiary_code',
        'name',
        'gender',
        'age_group',
        'city',
        'district',
        'province',
        'existing_skills',
        'employment_status',
        'previous_occupation',
        'previous_monthly_income',
        'assistance_required',
        'livelihood_objectives',
        'registration_date',
        'enrollment_date',
        'status',
        'general_remarks',
        'relevant_support_needs',
        'archived_at',
    ];

    protected function casts(): array
    {
        return [
            'registration_date' => 'date',
            'enrollment_date' => 'date',
            'previous_monthly_income' => 'integer',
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

    public function programme(): BelongsTo
    {
        return $this->belongsTo(Programme::class);
    }

    public function assignedOfficer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_officer_id');
    }

    public function business(): HasOne
    {
        return $this->hasOne(Business::class);
    }

    public function businesses(): HasMany
    {
        return $this->hasMany(Business::class);
    }

    public function assistanceRecords(): HasMany
    {
        return $this->hasMany(AssistanceRecord::class);
    }

    public function followUpVisits(): HasMany
    {
        return $this->hasMany(FollowUpVisit::class);
    }

    public function supportRequests(): HasMany
    {
        return $this->hasMany(SupportRequest::class);
    }

    public function getInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/', trim($this->name)) ?: [];
        $initials = collect($parts)->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');

        return $initials !== '' ? $initials : 'BN';
    }
}
