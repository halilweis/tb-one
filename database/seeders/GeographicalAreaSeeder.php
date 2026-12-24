<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Modules\Organization\Models\GeographicalArea;

class GeographicalAreaSeeder extends Seeder
{
    public function run(): void
    {
        $country = GeographicalArea::firstOrCreate(
            ['code' => 'TM'],
            [
                'name' => 'Turkmenistan',
                'type' => 'country',
                'is_active' => true,
            ]
        );

        $areas = [
            ['code' => 'TM-A', 'name' => 'Ahal', 'type' => 'region'],
            ['code' => 'TM-B', 'name' => 'Balkan', 'type' => 'region'],
            ['code' => 'TM-D', 'name' => 'Daşoguz', 'type' => 'region'],
            ['code' => 'TM-L', 'name' => 'Lebap', 'type' => 'region'],
            ['code' => 'TM-M', 'name' => 'Mary', 'type' => 'region'],
            ['code' => 'TM-S', 'name' => 'Aşgabat', 'type' => 'city'],
            ['code' => 'TM-ARK', 'name' => 'Arkadag', 'type' => 'city'],
        ];

        foreach ($areas as $area) {
            GeographicalArea::firstOrCreate(
                ['code' => $area['code']],
                [
                    'name' => $area['name'],
                    'type' => $area['type'],
                    'parent_id' => $country->id,
                    'is_active' => true,
                ]
            );
        }
    }
}
