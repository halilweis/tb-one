<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use App\Modules\Organization\Models\Organization;
use App\Modules\Organization\Models\OrganizationMembership;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $guard_name = 'web';

    protected $fillable = [
        'name',
        'email',
        'password',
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


public function organizationMemberships(): HasMany
{
    return $this->hasMany(OrganizationMembership::class);
}

public function organizations(): BelongsToMany
{
    return $this->belongsToMany(
        Organization::class,
        'organization_memberships'
    )->withPivot([
        'is_active',
        'joined_at',
        'ended_at',
        'assigned_by',
    ])->withTimestamps();
}

    public function activeOrganizations(): BelongsToMany
    {
        return $this->organizations()
            ->wherePivot('is_active', true)
            ->wherePivotNull('ended_at');
    }

    public function belongsToOrganization(int $organizationId): bool
    {
        return $this->activeOrganizations()
            ->where('organizations.id', $organizationId)
            ->exists();
    }

}