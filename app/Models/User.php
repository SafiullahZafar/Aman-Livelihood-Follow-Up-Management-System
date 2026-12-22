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
        'name',
        'email',
        'password',
        'role',
        'designation',
        'avatar_initials',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isProgrammeManager(): bool
    {
        return $this->role === self::ROLE_PROGRAMME_MANAGER;
    }

    public function isFieldOfficer(): bool
    {
        return $this->role === self::ROLE_FIELD_OFFICER;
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
