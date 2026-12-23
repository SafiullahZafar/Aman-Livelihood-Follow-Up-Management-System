<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FollowUpVisit extends Model
{
    public const STATUS_SCHEDULED = 'Scheduled';
    public const STATUS_COMPLETED = 'Completed';
    public const STATUS_OVERDUE = 'Overdue';
    public const STATUS_CANCELLED = 'Cancelled';

    protected $fillable = [
        'demo_workspace_id',
        'business_id',
        'beneficiary_id',
        'assigned_officer_id',
        'visit_code',
        'follow_up_number',
        'scheduled_date',
        'visit_date',
        'visit_status',
        'visit_type',
        'purpose',
        'additional_instructions',
        'previous_agreed_action',
        'previous_action_completed',
        'previous_action_remarks',
        'is_operational',
        'equipment_functional',
        'equipment_used_regularly',
        'beneficiary_active',
        'raw_materials_available',
        'has_operational_difficulties',
        'operational_difficulties_description',
        'customers_count',
        'monthly_revenue',
        'monthly_expenses',
        'monthly_net_profit',
        'performance_comparison',
        'financial_remarks',
        'has_challenges',
        'challenge_description',
        'requires_support',
        'support_type',
        'support_description',
        'support_priority',
        'welfare_independent_income',
        'welfare_household_contribution',
        'welfare_financial_situation',
        'welfare_additional_assistance',
        'welfare_new_skills',
        'welfare_independent_management',
        'welfare_equipment_effective',
        'welfare_training_required',
        'welfare_difficulties',
        'welfare_assessment_notes',
        'welfare_recommended_assistance',
        'overall_business_status',
        'officer_observations',
        'beneficiary_feedback',
        'recommended_action',
        'next_agreed_action',
        'responsible_person',
        'next_follow_up_date',
        'is_draft',
        'draft_payload',
        'submitted_at',
        'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_date' => 'date',
            'visit_date' => 'date',
            'next_follow_up_date' => 'date',
            'submitted_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'requires_support' => 'boolean',
            'is_draft' => 'boolean',
            'draft_payload' => 'array',
            'follow_up_number' => 'integer',
            'customers_count' => 'integer',
            'monthly_revenue' => 'integer',
            'monthly_expenses' => 'integer',
            'monthly_net_profit' => 'integer',
        ];
    }

    public function scopeNotCancelled(Builder $query): Builder
    {
        return $query->whereNull('cancelled_at')->where('visit_status', '!=', self::STATUS_CANCELLED);
    }

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(DemoWorkspace::class, 'demo_workspace_id');
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function beneficiary(): BelongsTo
    {
        return $this->belongsTo(Beneficiary::class);
    }

    public function assignedOfficer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_officer_id');
    }

    public function supportRequests(): HasMany
    {
        return $this->hasMany(SupportRequest::class);
    }

    public function isCompleted(): bool
    {
        return $this->visit_status === self::STATUS_COMPLETED;
    }

    public function isCancelled(): bool
    {
        return $this->visit_status === self::STATUS_CANCELLED || $this->cancelled_at !== null;
    }

    public function isEligibleToConduct(): bool
    {
        return in_array($this->visit_status, [self::STATUS_SCHEDULED, self::STATUS_OVERDUE], true) && ! $this->isCancelled();
    }
}
