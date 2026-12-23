<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupportRequest extends Model
{
    public const STATUS_PENDING = 'Pending';
    public const STATUS_IN_PROGRESS = 'In Progress';
    public const STATUS_RESOLVED = 'Resolved';

    protected $fillable = [
        'demo_workspace_id',
        'follow_up_visit_id',
        'business_id',
        'beneficiary_id',
        'requested_by_id',
        'request_code',
        'request_type',
        'problem_description',
        'requested_assistance',
        'priority',
        'status',
        'request_date',
        'management_remarks',
        'resolution_notes',
        'resolution_date',
        'resolved_by_id',
        'assistance_record_id',
    ];

    protected function casts(): array
    {
        return [
            'request_date' => 'date',
            'resolution_date' => 'date',
        ];
    }

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(DemoWorkspace::class, 'demo_workspace_id');
    }

    public function followUpVisit(): BelongsTo
    {
        return $this->belongsTo(FollowUpVisit::class);
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function beneficiary(): BelongsTo
    {
        return $this->belongsTo(Beneficiary::class);
    }

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by_id');
    }

    public function resolvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by_id');
    }

    public function assistanceRecord(): BelongsTo
    {
        return $this->belongsTo(AssistanceRecord::class);
    }
}
