<?php

namespace App\Modules\Organization\Services;

use App\Models\User;
use App\Modules\Organization\Models\Organization;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class OrganizationAccessService
{
    public function accessibleQuery(User $user): Builder
    {
        return Organization::query()
            ->where('is_active', true)
            ->whereIn('id', function ($query) use ($user) {
                $query->select('organization_id')
                    ->from('organization_memberships')
                    ->where('user_id', $user->id)
                    ->where('is_active', true);
            });
    }

    public function accessibleOrganizations(
        User $user
    ): Collection {
        return $this->accessibleQuery($user)
            ->orderBy('name')
            ->get();
    }

    public function canAccess(
        User $user,
        int $organizationId
    ): bool {
        return $this->accessibleQuery($user)
            ->whereKey($organizationId)
            ->exists();
    }

    public function findAccessible(
        User $user,
        int $organizationId
    ): Organization {
        $organization = $this->accessibleQuery($user)
            ->whereKey($organizationId)
            ->first();

        abort_unless(
            $organization,
            403,
            'Organization access denied.'
        );

        return $organization;
    }
}
