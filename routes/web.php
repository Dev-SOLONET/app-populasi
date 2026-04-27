<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndonesiaController;
use App\Http\Controllers\PopulationController;

Route::get('/', function () {
    return redirect()->route('population.index');
});

// Population Routes
Route::resource('population', PopulationController::class);

// Test Route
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

// Debug route to check provinces data
Route::get('/debug/provinces', function () {
    try {
        $provinces = \Indonesia::allProvinces();
        $provincesArray = [];
        
        foreach ($provinces as $item) {
            $provincesArray[] = [
                'id' => $item->id ?? 'NO ID',
                'name' => $item->name ?? 'NO NAME',
                'type' => get_class($item),
            ];
        }
        
        return response()->json([
            'total' => count($provincesArray),
            'first_10' => array_slice($provincesArray, 0, 10),
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ], 500);
    }
});

// Import data instructions - simple version
Route::get('/import-instructions', function () {
    $dbStats = [
        'provinces' => \DB::table('indonesia_provinces')->count(),
        'cities' => \DB::table('indonesia_cities')->count(),
        'districts' => \DB::table('indonesia_districts')->count(),
        'villages' => \DB::table('indonesia_villages')->count(),
    ];

    return view('import-instructions', compact('dbStats'));
});

// Indonesia Regional Data Routes
Route::prefix('api')->group(function () {
    // Provinces
    Route::get('/provinces', [IndonesiaController::class, 'provinces']);
    Route::get('/provinces/paginate', [IndonesiaController::class, 'paginateProvinces']);
    Route::get('/provinces/{id}', [IndonesiaController::class, 'provinceDetail']);

    // Cities
    Route::get('/cities', [IndonesiaController::class, 'cities']);
    Route::get('/cities/by-province/{provinceId}', [IndonesiaController::class, 'citiesByProvince']);

    // Districts
    Route::get('/districts', [IndonesiaController::class, 'districts']);
    Route::get('/districts/by-city/{cityId}', [IndonesiaController::class, 'districtsByCity']);

    // Villages
    Route::get('/villages', [IndonesiaController::class, 'villages']);
    Route::get('/villages/by-district/{districtId}', [IndonesiaController::class, 'villagesByDistrict']);

    // Search
    Route::get('/search', [IndonesiaController::class, 'search']);
    Route::get('/search/provinces', [IndonesiaController::class, 'searchProvinces']);
    Route::get('/search/cities', [IndonesiaController::class, 'searchCities']);
});
