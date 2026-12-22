<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Business extends Model
{
    protected $fillable = [
        'demo_workspace_id',
        'beneficiary_id',
        'assigned_officer_id',
        'business_code',
        'name',
        'category',
        'location',
        'starting_date',
        'initial_assistance_value',
        'operational_status',
        'latest_monthly_revenue',
        'latest_monthly_expenses',
        'latest_monthly_profit',
        'latest_customer_count',
        'next_agreed_action',
        'next_action_responsible',
        'next_visit_date',
    ];

    protected function casts(): array
    {
        return [
            'starting_date' => 'date',
            'next_visit_date' => 'date',
            'initial_assistance_value' => 'integer',
            'latest_monthly_revenue' => 'integer',
            'latest_monthly_expenses' => 'integer',
            'latest_monthly_profit' => 'integer',
            'latest_customer_count' => 'integer',
        ];
    }

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(DemoWorkspace::class, 'demo_workspace_id');
    }

    public function beneficiary(): BelongsTo
    {
        return $this->belongsTo(Beneficiary::class);
    }

    public function assignedOfficer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_officer_id');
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

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }
}

