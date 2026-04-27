<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class ImportIndonesiaRegions extends Command
{
    protected $signature = 'import:indonesia-regions';
    protected $description = 'Import Indonesia provinces, cities, districts, and villages from external API';

    private $apiBaseUrl = 'https://api-regional-indonesia.vercel.app/api';

    public function handle()
    {
        $this->info('Starting import of Indonesia regional data...');

        try {
            // Import provinces
            $this->importProvinces();
            
            // Import cities
            $this->importCities();
            
            // Import districts
            $this->importDistricts();
            
            // Import villages
            $this->importVillages();

            $this->info('✓ Import completed successfully!');
            return 0;
        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
            return 1;
        }
    }

    private function importProvinces()
    {
        $this->info('Importing provinces...');
        
        try {
            $response = Http::get($this->apiBaseUrl . '/provinces');
            $data = $response->json();
            
            // Check if response is valid
            if (!is_array($data)) {
                throw new \Exception('Invalid API response format');
            }
            
            // Get data array - it might be nested under 'data' key
            $provinces = isset($data['data']) ? $data['data'] : $data;
            
            if (!is_array($provinces)) {
                throw new \Exception('Provinces data is not an array');
            }

            $count = 0;
            foreach ($provinces as $province) {
                $id = $province['id'] ?? null;
                $name = $province['name'] ?? null;
                
                if (!$id || !$name) {
                    continue;
                }
                
                // Use id as code with leading zeros (e.g., "01", "02")
                $code = str_pad($id, 2, '0', STR_PAD_LEFT);
                
                // Use raw insert/update
                DB::table('indonesia_provinces')->updateOrInsert(
                    ['id' => $id],
                    [
                        'code' => $code,
                        'name' => $name,
                        'meta' => json_encode($province),
                        'updated_at' => now(),
                    ]
                );
                $count++;
            }

            $this->info("✓ Imported {$count} provinces");
        } catch (\Exception $e) {
            throw new \Exception('Failed to import provinces: ' . $e->getMessage());
        }
    }

    private function importCities()
    {
        $this->info('Importing cities...');

        try {
            $provinces = DB::table('indonesia_provinces')->get();
            $count = 0;

            foreach ($provinces as $province) {
                try {
                    $response = Http::get($this->apiBaseUrl . '/cities/' . $province->id);
                    $data = $response->json();
                    
                    // Extract data from response envelope
                    $cities = isset($data['data']) ? $data['data'] : [];
                    
                    if (!is_array($cities)) {
                        continue;
                    }

                    foreach ($cities as $city) {
                        $id = $city['id'] ?? null;
                        $name = $city['name'] ?? null;
                        
                        if (!$id || !$name) {
                            continue;
                        }
                        
                        // Generate 4-digit code
                        $code = str_pad($id, 4, '0', STR_PAD_LEFT);
                        
                        DB::table('indonesia_cities')->updateOrInsert(
                            ['id' => $id],
                            [
                                'code' => $code,
                                'province_code' => $province->code,
                                'name' => $name,
                                'meta' => json_encode($city),
                                'updated_at' => now(),
                            ]
                        );
                        $count++;
                    }
                } catch (\Exception $e) {
                    $this->warn("Failed to fetch cities for province {$province->id}");
                }
            }

            $this->info("✓ Imported {$count} cities");
        } catch (\Exception $e) {
            throw new \Exception('Failed to import cities: ' . $e->getMessage());
        }
    }

    private function importDistricts()
    {
        $this->info('Importing districts...');

        try {
            $cities = DB::table('indonesia_cities')->get();
            $count = 0;

            foreach ($cities as $city) {
                try {
                    $response = Http::get($this->apiBaseUrl . '/districts/' . $city->id);
                    $data = $response->json();
                    
                    // Extract data from response envelope
                    $districts = isset($data['data']) ? $data['data'] : [];
                    
                    if (!is_array($districts)) {
                        continue;
                    }

                    foreach ($districts as $district) {
                        $id = $district['id'] ?? null;
                        $name = $district['name'] ?? null;
                        
                        if (!$id || !$name) {
                            continue;
                        }
                        
                        // Generate 7-digit code
                        $code = str_pad($id, 7, '0', STR_PAD_LEFT);
                        
                        DB::table('indonesia_districts')->updateOrInsert(
                            ['id' => $id],
                            [
                                'code' => $code,
                                'city_code' => $city->code,
                                'name' => $name,
                                'meta' => json_encode($district),
                                'updated_at' => now(),
                            ]
                        );
                        $count++;
                    }
                } catch (\Exception $e) {
                    $this->warn("Failed to fetch districts for city {$city->id}");
                }
            }

            $this->info("✓ Imported {$count} districts");
        } catch (\Exception $e) {
            throw new \Exception('Failed to import districts: ' . $e->getMessage());
        }
    }

    private function importVillages()
    {
        $this->info('Importing villages...');

        try {
            $districts = DB::table('indonesia_districts')->get();
            $count = 0;
            $total = count($districts);
            $current = 0;

            foreach ($districts as $district) {
                $current++;
                try {
                    $response = Http::get($this->apiBaseUrl . '/villages/' . $district->id);
                    $data = $response->json();
                    
                    // Extract data from response envelope
                    $villages = isset($data['data']) ? $data['data'] : [];
                    
                    if (!is_array($villages)) {
                        continue;
                    }

                    foreach ($villages as $village) {
                        $id = $village['id'] ?? null;
                        $name = $village['name'] ?? null;
                        
                        if (!$id || !$name) {
                            continue;
                        }
                        
                        // Generate 10-digit code
                        $code = str_pad($id, 10, '0', STR_PAD_LEFT);
                        
                        DB::table('indonesia_villages')->updateOrInsert(
                            ['id' => $id],
                            [
                                'code' => $code,
                                'district_code' => $district->code,
                                'name' => $name,
                                'meta' => json_encode($village),
                                'updated_at' => now(),
                            ]
                        );
                        $count++;
                    }

                    if ($current % 100 == 0) {
                        $this->line("Progress: {$current}/{$total} districts processed, {$count} villages imported");
                    }
                } catch (\Exception $e) {
                    $this->warn("Failed to fetch villages for district {$district->id}");
                }
            }

            $this->info("✓ Imported {$count} villages");
        } catch (\Exception $e) {
            throw new \Exception('Failed to import villages: ' . $e->getMessage());
        }
    }
}
