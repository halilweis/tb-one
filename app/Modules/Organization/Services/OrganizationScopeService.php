<?php

namespace App\Modules\Organization\Services;

use App\Models\User;
use App\Modules\Organization\Models\Organization;
use Illuminate\Support\Collection;

class OrganizationScopeService
{
    public function accessibleOrganizationIds(
        User $user,
        int $organizationId
    ): Collection {
        $organization = Organization::query()
            ->where('is_active', true)
            ->find($organizationId);

        if (! $organization) {
            return collect();
        }

        $hasMembership = $user->organizationMemberships()
            ->where('organization_id', $organizationId)
            ->where('is_active', true)
            ->exists();

        if (! $hasMembership) {
            return collect();
        }

        // Roles must be evaluated in the active organization.
        if ((int) getPermissionsTeamId() !== $organizationId) {
            return collect();
        }

        $user->unsetRelation('roles');
        $user->unsetRelation('permissions');

        if ($user->hasRole('Super Administrator')) {
            return Organization::query()
                ->where('is_active', true)
                ->pluck('id');
        }

        if ($user->hasAnyRole([
            'Programme Manager',
            'Regional Coordinator',
        ])) {
            return $this->descendantIds($organizationId);
        }

        return collect([$organizationId]);
    }

    public function descendantIds(
        int $organizationId
    ): Collection {
        $rootExists = Organization::query()
            ->where('is_active', true)
            ->whereKey($organizationId)
            ->exists();

        if (! $rootExists) {
            return collect();
        }

        $visited = collect([$organizationId]);
        $pending = collect([$organizationId]);

        while ($pending->isNotEmpty()) {
            $children = Organization::query()
                ->where('is_active', true)
                ->whereIn('parent_id', $pending->all())
                ->pluck('id')
                ->diff($visited)
                ->values();

            $visited = $visited->merge($children);
            $pending = $children;
        }

        return $visited->unique()->values();
    }

    public function canAccess(
        User $user,
        int $activeOrganizationId,
        int $targetOrganizationId
    ): bool {
        return $this->accessibleOrganizationIds(
            $user,
            $activeOrganizationId
        )->contains($targetOrganizationId);
    }

    public function authorize(
        User $user,
        int $activeOrganizationId,
        int $targetOrganizationId
    ): void {
        abort_unless(
            $this->canAccess(
                $user,
                $activeOrganizationId,
                $targetOrganizationId
            ),
            403,
            'You do not have access to this organization.'
        );
    }
}
