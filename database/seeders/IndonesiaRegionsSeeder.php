<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class IndonesiaRegionsSeeder extends Seeder
{
    private $apiBaseUrl = 'https://api-regional-indonesia.vercel.app/api';

    public function run(): void
    {
        $this->command->info('Seeding Indonesia regional data from external API...');

        try {
            // Seed provinces
            $this->seedProvinces();
            
            // Seed cities
            $this->seedCities();
            
            // Seed districts
            $this->seedDistricts();
            
            // Seed villages
            $this->seedVillages();

            $this->command->info('✓ Seeding completed successfully!');
        } catch (\Exception $e) {
            $this->command->error('Error: ' . $e->getMessage());
        }
    }

    private function seedProvinces()
    {
        $this->command->info('Seeding provinces...');

        try {
            $response = Http::get($this->apiBaseUrl . '/provinces');
            $provinces = $response->json();

            $count = 0;
            foreach ($provinces as $province) {
                DB::table('indonesia_provinces')->updateOrCreate(
                    ['id' => $province['id']],
                    [
                        'code' => $province['code'] ?? null,
                        'name' => $province['name'],
                        'meta' => json_encode($province),
                    ]
                );
                $count++;
            }

            $this->command->info("✓ Seeded {$count} provinces");
        } catch (\Exception $e) {
            throw new \Exception('Failed to seed provinces: ' . $e->getMessage());
        }
    }

    private function seedCities()
    {
        $this->command->info('Seeding cities...');

        try {
            $provinces = DB::table('indonesia_provinces')->get();
            $count = 0;

            foreach ($provinces as $province) {
                try {
                    $response = Http::get($this->apiBaseUrl . '/cities/' . $province->id);
                    $cities = $response->json();

                    foreach ($cities as $city) {
                        DB::table('indonesia_cities')->updateOrCreate(
                            ['id' => $city['id']],
                            [
                                'code' => $city['code'] ?? null,
                                'province_code' => $province->code,
                                'name' => $city['name'],
                                'meta' => json_encode($city),
                            ]
                        );
                        $count++;
                    }
                } catch (\Exception $e) {
                    $this->command->warn("Failed to fetch cities for province {$province->id}");
                }
            }

            $this->command->info("✓ Seeded {$count} cities");
        } catch (\Exception $e) {
            throw new \Exception('Failed to seed cities: ' . $e->getMessage());
        }
    }

    private function seedDistricts()
    {
        $this->command->info('Seeding districts...');

        try {
            $cities = DB::table('indonesia_cities')->get();
            $count = 0;

            foreach ($cities as $city) {
                try {
                    $response = Http::get($this->apiBaseUrl . '/districts/' . $city->id);
                    $districts = $response->json();

                    foreach ($districts as $district) {
                        DB::table('indonesia_districts')->updateOrCreate(
                            ['id' => $district['id']],
                            [
                                'code' => $district['code'] ?? null,
                                'city_code' => $city->code,
                                'name' => $district['name'],
                                'meta' => json_encode($district),
                            ]
                        );
                        $count++;
                    }
                } catch (\Exception $e) {
                    $this->command->warn("Failed to fetch districts for city {$city->id}");
                }
            }

            $this->command->info("✓ Seeded {$count} districts");
        } catch (\Exception $e) {
            throw new \Exception('Failed to seed districts: ' . $e->getMessage());
        }
    }

    private function seedVillages()
    {
        $this->command->info('Seeding villages...');

        try {
            $districts = DB::table('indonesia_districts')->get();
            $count = 0;
            $total = count($districts);
            $current = 0;

            foreach ($districts as $district) {
                $current++;
                try {
                    $response = Http::get($this->apiBaseUrl . '/villages/' . $district->id);
                    $villages = $response->json();

                    foreach ($villages as $village) {
                        DB::table('indonesia_villages')->updateOrCreate(
                            ['id' => $village['id']],
                            [
                                'code' => $village['code'] ?? null,
                                'district_code' => $district->code,
                                'name' => $village['name'],
                                'meta' => json_encode($village),
                            ]
                        );
                        $count++;
                    }

                    if ($current % 10 == 0) {
                        $this->command->line("Progress: {$current}/{$total} districts, {$count} villages");
                    }
                } catch (\Exception $e) {
                    $this->command->warn("Failed to fetch villages for district {$district->id}");
                }
            }

            $this->command->info("✓ Seeded {$count} villages");
        } catch (\Exception $e) {
            throw new \Exception('Failed to seed villages: ' . $e->getMessage());
        }
    }
}
