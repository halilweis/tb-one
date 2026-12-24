<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Modules\Organization\Models\OrganizationType;

class OrganizationTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            'PROGRAMME' => 'Programme Office',
            'CENTRAL_WAREHOUSE' => 'Central Warehouse',
            'REGIONAL_WAREHOUSE' => 'Regional Warehouse',
            'TB_HOSPITAL' => 'TB Hospital',
            'DISTRICT_TB_FACILITY' => 'District TB Facility',
            'HEALTH_FACILITY' => 'Health Facility',
            'LABORATORY' => 'Laboratory',
            'PARTNER' => 'Implementing Partner',
            'VENDOR' => 'Assistance Vendor',
        ];

        foreach ($types as $code => $name) {
            OrganizationType::firstOrCreate(
                ['code' => $code],
                [
                    'name' => $name,
                    'is_active' => true,
                ]
            );
        }
    }
}
