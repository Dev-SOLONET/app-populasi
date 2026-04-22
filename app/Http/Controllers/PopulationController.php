<?php

namespace App\Http\Controllers;

use App\Models\Population;
use Illuminate\Http\Request;
use Laravolt\Indonesia\Models\Province;

class PopulationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $populations = Population::with('province', 'city', 'district', 'village')
            ->latest()
            ->paginate(15);
        
        return view('population.index', compact('populations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Only show Jawa Tengah
        $provinces = \Indonesia::allProvinces()
            ->filter(function ($item) {
                return strpos($item->name, 'JAWA TENGAH') !== false;
            })
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                ];
            });

        return view('form', compact('provinces'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'province_id' => 'required|integer|exists:indonesia_provinces,id',
            'city_id' => 'required|integer|exists:indonesia_cities,id',
            'district_id' => 'required|integer|exists:indonesia_districts,id',
            'village_id' => 'required|integer|exists:indonesia_villages,id',
            'population' => 'required|integer|min:0',
            'luas' => 'nullable|numeric|min:0',
            'kepadatan' => 'nullable|numeric|min:0',
            'jumlah_usia' => 'nullable|integer|min:0',
            'jumlah_rt' => 'nullable|integer|min:0',
            'jumlah_rw' => 'nullable|integer|min:0',
        ]);

        Population::create($validated);

        return redirect()->route('population.index')
            ->with('success', 'Data populasi berhasil disimpan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Population $population)
    {
        $population->load('province', 'city', 'district', 'village');
        return view('population.show', compact('population'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Population $population)
    {
        // Only show Jawa Tengah
        $provinces = \Indonesia::allProvinces()
            ->filter(function ($item) {
                return strpos($item->name, 'JAWA TENGAH') !== false;
            })
            ->values();
        return view('population.edit', compact('population', 'provinces'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Population $population)
    {
        $validated = $request->validate([
            'province_id' => 'required|integer|exists:indonesia_provinces,id',
            'city_id' => 'required|integer|exists:indonesia_cities,id',
            'district_id' => 'required|integer|exists:indonesia_districts,id',
            'village_id' => 'required|integer|exists:indonesia_villages,id',
            'population' => 'required|integer|min:0',
            'luas' => 'nullable|numeric|min:0',
            'kepadatan' => 'nullable|numeric|min:0',
            'jumlah_usia' => 'nullable|integer|min:0',
            'jumlah_rt' => 'nullable|integer|min:0',
            'jumlah_rw' => 'nullable|integer|min:0',
        ]);

        $population->update($validated);

        return redirect()->route('population.show', $population)
            ->with('success', 'Data populasi berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Population $population)
    {
        $population->delete();

        return redirect()->route('population.index')
            ->with('success', 'Data populasi berhasil dihapus!');
    }
}
