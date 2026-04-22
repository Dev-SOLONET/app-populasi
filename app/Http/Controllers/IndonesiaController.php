<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IndonesiaController extends Controller
{
    /**
     * Get all provinces
     */
    public function provinces()
    {
        $provinces = \Indonesia::allProvinces();
        return response()->json($provinces);
    }

    /**
     * Get paginated provinces
     */
    public function paginateProvinces(Request $request)
    {
        $perPage = $request->get('per_page', 15);
        $provinces = \Indonesia::paginateProvinces($perPage);
        return response()->json($provinces);
    }

    /**
     * Get all cities/regencies
     */
    public function cities()
    {
        $cities = \Indonesia::allCities();
        return response()->json($cities);
    }

    /**
     * Get cities by province (for dropdown)
     */
    public function citiesByProvince($provinceId)
    {
        try {
            $province = \Indonesia::findProvince($provinceId, ['cities']);
            $cities = $province && isset($province->cities) ? $province->cities : collect([]);
            
            $cityData = $cities->map(function($city) {
                return [
                    'id' => (string)($city->id ?? $city['id'] ?? null),
                    'name' => (string)($city->name ?? $city['name'] ?? 'Unknown')
                ];
            })->filter(function($city) {
                return !empty($city['id']);
            })->values();
            
            return response()->json([
                'cities' => $cityData
            ]);
        } catch (\Exception $e) {
            return response()->json(['cities' => []]);
        }
    }

    /**
     * Get all districts
     */
    public function districts()
    {
        $districts = \Indonesia::allDistricts();
        return response()->json($districts);
    }

    /**
     * Get districts by city (for dropdown)
     */
    public function districtsByCity($cityId)
    {
        try {
            $city = \Indonesia::findCity($cityId, ['districts']);
            $districts = $city && isset($city->districts) ? $city->districts : collect([]);
            
            $districtData = $districts->map(function($district) {
                return [
                    'id' => (string)($district->id ?? $district['id'] ?? null),
                    'name' => (string)($district->name ?? $district['name'] ?? 'Unknown')
                ];
            })->filter(function($district) {
                return !empty($district['id']);
            })->values();
            
            return response()->json([
                'districts' => $districtData
            ]);
        } catch (\Exception $e) {
            return response()->json(['districts' => []]);
        }
    }

    /**
     * Get all villages
     */
    public function villages()
    {
        $villages = \Indonesia::allVillages();
        return response()->json($villages);
    }

    /**
     * Get villages by district (for dropdown)
     */
    public function villagesByDistrict($districtId)
    {
        try {
            $district = \Indonesia::findDistrict($districtId, ['villages']);
            $villages = $district && isset($district->villages) ? $district->villages : collect([]);
            
            $villageData = $villages->map(function($village) {
                return [
                    'id' => (string)($village->id ?? $village['id'] ?? null),
                    'name' => (string)($village->name ?? $village['name'] ?? 'Unknown')
                ];
            })->filter(function($village) {
                return !empty($village['id']);
            })->values();
            
            return response()->json([
                'villages' => $villageData
            ]);
        } catch (\Exception $e) {
            return response()->json(['villages' => []]);
        }
    }

    /**
     * Get province with all related data
     */
    public function provinceDetail($provinceId)
    {
        $province = \Indonesia::findProvince($provinceId, [
            'cities',
            'districts',
            'villages',
            'cities.districts',
            'cities.districts.villages'
        ]);
        return response()->json($province);
    }

    /**
     * Search regions
     */
    public function search(Request $request)
    {
        $query = $request->get('q', '');
        
        if (empty($query)) {
            return response()->json(['error' => 'Search query is required'], 400);
        }

        $results = \Indonesia::search($query)->all();
        return response()->json($results);
    }

    /**
     * Search provinces
     */
    public function searchProvinces(Request $request)
    {
        $query = $request->get('q', '');
        
        if (empty($query)) {
            return response()->json(['error' => 'Search query is required'], 400);
        }

        $results = \Indonesia::search($query)->allProvinces();
        return response()->json($results);
    }

    /**
     * Search cities
     */
    public function searchCities(Request $request)
    {
        $query = $request->get('q', '');
        
        if (empty($query)) {
            return response()->json(['error' => 'Search query is required'], 400);
        }

        $results = \Indonesia::search($query)->allCities();
        return response()->json($results);
    }
}
