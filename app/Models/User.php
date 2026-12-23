<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_PROGRAMME_MANAGER = 'programme_manager';
    public const ROLE_FIELD_OFFICER = 'field_officer';

    protected $fillable = [
        'officer_code',
        'name',
        'email',
        'password',
        'role',
        'assigned_programme_id',
        'designation',
        'avatar_initials',
        'province',
        'district',
        'city',
        'joining_date',
        'is_active',
        'module_permissions',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'joining_date' => 'date',
            'is_active' => 'boolean',
            'password' => 'hashed',
            'module_permissions' => 'array',
        ];
    }

    /**
     * @return array<string, array{label: string, actions: array<string, string>}>
     */
    public static function moduleDefinitions(): array
    {
        return [
            'programmes' => ['label' => 'Programmes', 'actions' => ['view' => 'View']],
            'beneficiaries' => ['label' => 'Beneficiaries', 'actions' => ['view' => 'View', 'create' => 'Create', 'edit' => 'Edit', 'delete' => 'Archive']],
            'businesses' => ['label' => 'Businesses', 'actions' => ['view' => 'View', 'create' => 'Create', 'edit' => 'Edit', 'delete' => 'Archive']],
            'assistance' => ['label' => 'Assistance Records', 'actions' => ['view' => 'View', 'create' => 'Record', 'edit' => 'Edit', 'delete' => 'Archive']],
            'follow_ups' => ['label' => 'Follow-Up Visits', 'actions' => ['view' => 'View', 'create' => 'Conduct / Submit', 'edit' => 'Save Draft']],
            'visit_schedule' => ['label' => 'Visit Schedule', 'actions' => ['view' => 'View', 'create' => 'Schedule', 'edit' => 'Reschedule', 'delete' => 'Cancel']],
            'support_requests' => ['label' => 'Support Requests', 'actions' => ['view' => 'View', 'edit' => 'Update Status']],
            'reports' => ['label' => 'Progress Reports', 'actions' => ['view' => 'View', 'export' => 'Export CSV']],
        ];
    }

    /**
     * @return array<string, array<string, bool>>
     */
    public static function defaultModulePermissions(): array
    {
        $permissions = [];

        foreach (self::moduleDefinitions() as $module => $definition) {
            foreach ($definition['actions'] as $action => $label) {
                $permissions[$module][$action] = $action === 'view';
            }
        }

        $permissions['follow_ups']['create'] = true;
        $permissions['follow_ups']['edit'] = true;
        $permissions['visit_schedule']['edit'] = true;
        $permissions['reports']['export'] = true;

        return $permissions;
    }

    /**
     * @return array<string, array<string, bool>>
     */
    public function resolvedModulePermissions(): array
    {
        $defaults = self::defaultModulePermissions();
        $storedPermissions = $this->module_permissions ?? [];

        foreach ($defaults as $module => $actions) {
            foreach ($actions as $action => $default) {
                $defaults[$module][$action] = (bool) data_get($storedPermissions, "{$module}.{$action}", $default);
            }
        }

        return $defaults;
    }

    public function canAccessModule(string $module, string $action = 'view'): bool
    {
        if ($this->isProgrammeManager()) {
            return true;
        }

        if (! $this->isFieldOfficer()) {
            return false;
        }

        $permissions = $this->resolvedModulePermissions();

        return $permissions[$module][$action] ?? false;
    }

    /**
     * @return list<string>
     */
    public function visibleActivityEventTypes(): array
    {
        $eventTypesByModule = [
            'programmes' => ['programme_created'],
            'beneficiaries' => ['beneficiary_created'],
            'businesses' => ['business_created'],
            'assistance' => ['assistance_provided'],
            'follow_ups' => ['visit_completed', 'demo_reopened'],
            'visit_schedule' => ['visit_scheduled', 'visit_rescheduled', 'visit_cancelled'],
            'support_requests' => ['support_requested', 'support_updated', 'support_resolved'],
        ];
        $visibleEventTypes = [];

        foreach ($eventTypesByModule as $module => $eventTypes) {
            if ($this->canAccessModule($module)) {
                array_push($visibleEventTypes, ...$eventTypes);
            }
        }

        return $visibleEventTypes;
    }

    public function isProgrammeManager(): bool
    {
        return $this->role === self::ROLE_PROGRAMME_MANAGER;
    }

    public function isFieldOfficer(): bool
    {
        return $this->role === self::ROLE_FIELD_OFFICER;
    }

    public function isActive(): bool
    {
        return (bool) ($this->is_active ?? true);
    }

    public function assignedProgramme(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Programme::class, 'assigned_programme_id');
    }

    public function assignedBeneficiaries(): HasMany
    {
        return $this->hasMany(Beneficiary::class, 'assigned_officer_id');
    }

    public function assignedBusinesses(): HasMany
    {
        return $this->hasMany(Business::class, 'assigned_officer_id');
    }

    public function assignedVisits(): HasMany
    {
        return $this->hasMany(FollowUpVisit::class, 'assigned_officer_id');
    }

    public function supportRequests(): HasMany
    {
        return $this->hasMany(SupportRequest::class, 'requested_by_id');
    }
}
