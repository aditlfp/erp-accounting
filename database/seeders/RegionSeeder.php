<?php

namespace Database\Seeders;

use App\Models\Region;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RegionSeeder extends Seeder
{
    public function run(): void
    {
        $regions = [
            ['code' => 'REG-WEST', 'name' => 'Region West', 'description' => 'Wilayah operasional barat Indonesia.'],
            ['code' => 'REG-CENTRAL', 'name' => 'Region Central', 'description' => 'Wilayah operasional tengah Indonesia.'],
            ['code' => 'REG-EAST', 'name' => 'Region East', 'description' => 'Wilayah operasional timur Indonesia.'],
        ];

        foreach ($regions as $region) {
            Region::query()->updateOrCreate(
                ['code' => $region['code']],
                [
                    'uuid' => Region::query()->where('code', $region['code'])->value('uuid') ?? (string) Str::uuid(),
                    'name' => $region['name'],
                    'description' => $region['description'],
                    'is_active' => true,
                ],
            );
        }
    }
}
