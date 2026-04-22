<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndonesiaController;

Route::get('/test-indonesia', function () {
    try {
        $provinces = \Indonesia::allProvinces();
        $provinceCount = count($provinces);
        
        $cities = \Indonesia::allCities();
        $citiesCount = count($cities);
        
        $districts = \Indonesia::allDistricts();
        $districtsCount = count($districts);
        
        $villages = \Indonesia::allVillages();
        $villagesCount = count($villages);
        
        return response()->json([
            'status' => 'success',
            'message' => 'Laravolt Indonesia berhasil diinstall dan data terseeding!',
            'data' => [
                'provinces' => $provinceCount,
                'cities' => $citiesCount,
                'districts' => $districtsCount,
                'villages' => $villagesCount,
                'first_province' => $provinces->first()?->name ?? 'N/A',
                'first_city' => $cities->first()?->name ?? 'N/A',
            ]
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage()
        ], 500);
    }
});

