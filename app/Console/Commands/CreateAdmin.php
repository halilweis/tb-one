<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Modules\Organization\Models\GeographicalArea;
use App\Modules\Organization\Models\Organization;
use App\Modules\Organization\Models\OrganizationType;
use App\Modules\Organization\Models\OrganizationMembership;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class CreateAdmin extends Command
{
    protected $signature = 'tb:create-admin';

    protected $description = 'Initialize the TB One programme administrator';

    public function handle(): int
    {
        if (User::exists()) {
            $this->error('Initialization is only allowed when no users exist.');

            return self::FAILURE;
        }

        $this->info('TB One Administrator Initialization');

        $name = $this->ask('Administrator full name');

        $email = $this->ask('Administrator email');

        $password = $this->secret('Administrator password');

        $confirmation = $this->secret('Confirm password');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $confirmation,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $registrar = app(PermissionRegistrar::class);

        $previousTeamId = $registrar->getPermissionsTeamId();

        try {
            DB::transaction(function () use (
                $name,
                $email,
                $password,
                $registrar
            ) {
                $organizationType = OrganizationType::where(
                    'code',
                    'PROGRAMME'
                )->firstOrFail();

                $geographicalArea = GeographicalArea::where(
                    'code',
                    'TM'
                )->firstOrFail();

                $organization = Organization::firstOrCreate(
                    ['code' => 'UNDP-TB'],
                    [
                        'name' => 'UNDP TB Programme',
                        'short_name' => 'UNDP TB',
                        'organization_type_id' => $organizationType->id,
                        'geographical_area_id' => $geographicalArea->id,
                        'is_active' => true,
                    ]
                );

                if (!$organization->is_active) {
                    throw new \RuntimeException(
                        'The programme organization is inactive.'
                    );
                }

                $role = Role::where('name', 'Super Administrator')
                    ->where('guard_name', 'web')
                    ->whereNull('organization_id')
                    ->firstOrFail();

                $user = new User();

                $user->name = $name;
                $user->email = $email;
                $user->password = Hash::make($password);

                $user->save();

                OrganizationMembership::create([
                    'user_id' => $user->id,
                    'organization_id' => $organization->id,
                    'is_active' => true,
                    'assigned_by' => null,
                ]);

                $registrar->setPermissionsTeamId(
                    $organization->id
                );

                $user->assignRole($role);
            });

            $registrar->forgetCachedPermissions();

            $this->newLine();

            $this->info('Administrator created successfully.');

            $this->table(
                ['Property', 'Value'],
                [
                    ['Name', $name],
                    ['Email', $email],
                    ['Organization', 'UNDP TB Programme'],
                    ['Role', 'Super Administrator'],
                ]
            );

            return self::SUCCESS;

        } catch (\Throwable $exception) {
            $this->error(
                'Initialization failed: ' . $exception->getMessage()
            );

            return self::FAILURE;

        } finally {
            $registrar->setPermissionsTeamId($previousTeamId);
        }
    }
}
