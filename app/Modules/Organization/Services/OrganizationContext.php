<?php

namespace App\Modules\Organization\Services;

use App\Modules\Organization\Models\Organization;
use Spatie\Permission\PermissionRegistrar;

class OrganizationContext
{
    protected ?Organization $organization = null;

    public function set(Organization $organization): void
    {
        $this->organization = $organization;

        app(PermissionRegistrar::class)
            ->setPermissionsTeamId($organization->id);
    }

    public function get(): ?Organization
    {
        return $this->organization;
    }

    public function id(): ?int
    {
        return $this->organization?->id;
    }

    public function hasOrganization(): bool
    {
        return $this->organization !== null;
    }

    public function clear(): void
    {
        $this->organization = null;

        app(PermissionRegistrar::class)
            ->setPermissionsTeamId(null);
    }
}
