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
            // Get province code first
            $province = \DB::table('indonesia_provinces')->find($provinceId);
            
            if (!$province) {
                return response()->json(['cities' => []]);
            }
            
            // Get cities by province_code
            $cities = \DB::table('indonesia_cities')
                ->where('province_code', $province->code)
                ->orderBy('name')
                ->get(['id', 'name']);
            
            $cityData = $cities->map(function($city) {
                return [
                    'id' => (string)$city->id,
                    'name' => (string)$city->name
                ];
            })->values();
            
            return response()->json(['cities' => $cityData]);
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
            // Get city code first
            $city = \DB::table('indonesia_cities')->find($cityId);
            
            if (!$city) {
                return response()->json(['districts' => []]);
            }
            
            // Get districts by city_code
            $districts = \DB::table('indonesia_districts')
                ->where('city_code', $city->code)
                ->orderBy('name')
                ->get(['id', 'name']);
            
            $districtData = $districts->map(function($district) {
                return [
                    'id' => (string)$district->id,
                    'name' => (string)$district->name
                ];
            })->values();
            
            return response()->json(['districts' => $districtData]);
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
            // Get district code first
            $district = \DB::table('indonesia_districts')->find($districtId);
            
            if (!$district) {
                return response()->json(['villages' => []]);
            }
            
            // Get villages by district_code
            $villages = \DB::table('indonesia_villages')
                ->where('district_code', $district->code)
                ->orderBy('name')
                ->get(['id', 'name']);
            
            $villageData = $villages->map(function($village) {
                return [
                    'id' => (string)$village->id,
                    'name' => (string)$village->name
                ];
            })->values();
            
            return response()->json(['villages' => $villageData]);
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
