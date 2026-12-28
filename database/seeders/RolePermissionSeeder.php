<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)
            ->forgetCachedPermissions();

        $catalogue = config('tb_permissions');
        $roleDefinitions = config('tb_roles');

        DB::transaction(function () use (
            $catalogue,
            $roleDefinitions
        ) {
            $allPermissions = collect($catalogue)
                ->flatten()
                ->unique()
                ->values();

            foreach ($allPermissions as $permission) {
                Permission::findOrCreate(
                    $permission,
                    'web'
                );
            }

            foreach ($roleDefinitions as $roleName => $patterns) {

                $role = Role::query()->firstOrCreate([
                    'name' => $roleName,
                    'guard_name' => 'web',
                    'organization_id' => null,
                ]);

                $permissions = collect();

                foreach ($patterns as $pattern) {

                    if (Str::endsWith($pattern, '.*')) {

                        $group = Str::beforeLast(
                            $pattern,
                            '.*'
                        );

                        if (!array_key_exists($group, $catalogue)) {
                            throw new \RuntimeException(
                                "Unknown permission group: {$group}"
                            );
                        }

                        $permissions = $permissions->merge(
                            $catalogue[$group]
                        );

                    } else {

                        if (!$allPermissions->contains($pattern)) {
                            throw new \RuntimeException(
                                "Unknown permission: {$pattern}"
                            );
                        }

                        $permissions->push($pattern);
                    }
                }

                if ($role->wasRecentlyCreated) {
                    $role->syncPermissions(
                        $permissions->unique()->values()->all()
                    );
                }
            }
        });

        app(PermissionRegistrar::class)
            ->forgetCachedPermissions();
    }
}
