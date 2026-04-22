@extends('layouts.app')

@section('title', 'Edit Data Populasi')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h1 class="text-2xl font-bold mb-6 text-gray-800">Edit Data Populasi</h1>

            <form action="{{ route('population.update', $population) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Provinsi -->
                <div>
                    <label for="province_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Provinsi <span class="text-red-500">*</span>
                    </label>
                    <select id="province_id" name="province_id" required 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            onchange="loadCities(this.value)">
                        <option value="">-- Pilih Provinsi --</option>
                        @forelse($provinces as $province)
                            <option value="{{ $province['id'] }}" 
                                {{ $population->province_id == $province['id'] ? 'selected' : '' }}>
                                {{ $province['name'] }}
                            </option>
                        @empty
                            <option value="" disabled>-- Data tidak tersedia --</option>
                        @endforelse
                    </select>
                    @error('province_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kota/Kabupaten -->
                <div>
                    <label for="city_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Kota/Kabupaten <span class="text-red-500">*</span>
                    </label>
                    <select id="city_id" name="city_id" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            onchange="loadDistricts(this.value)">
                        <option value="">-- Pilih Kota/Kabupaten --</option>
                    </select>
                    @error('city_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kecamatan -->
                <div>
                    <label for="district_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Kecamatan <span class="text-red-500">*</span>
                    </label>
                    <select id="district_id" name="district_id" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            onchange="loadVillages(this.value)">
                        <option value="">-- Pilih Kecamatan --</option>
                    </select>
                    @error('district_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kelurahan/Desa -->
                <div>
                    <label for="village_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Kelurahan/Desa <span class="text-red-500">*</span>
                    </label>
                    <select id="village_id" name="village_id" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">-- Pilih Kelurahan/Desa --</option>
                    </select>
                    @error('village_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Jumlah Populasi -->
                <div>
                    <label for="population" class="block text-sm font-medium text-gray-700 mb-2">
                        Jumlah Populasi <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="population" name="population" 
                           value="{{ old('population', $population->population) }}"
                           min="0" step="1" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Masukkan jumlah populasi">
                    @error('population')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Luas -->
                <div>
                    <label for="luas" class="block text-sm font-medium text-gray-700 mb-2">
                        Luas (km²)
                    </label>
                    <input type="number" id="luas" name="luas" 
                           value="{{ old('luas', $population->luas) }}"
                           min="0" step="0.01"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Masukkan luas wilayah">
                    @error('luas')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kepadatan -->
                <div>
                    <label for="kepadatan" class="block text-sm font-medium text-gray-700 mb-2">
                        Kepadatan Penduduk (per km²)
                    </label>
                    <input type="number" id="kepadatan" name="kepadatan" 
                           value="{{ old('kepadatan', $population->kepadatan) }}"
                           min="0" step="0.01"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Masukkan kepadatan penduduk">
                    @error('kepadatan')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Jumlah Usia -->
                <div>
                    <label for="jumlah_usia" class="block text-sm font-medium text-gray-700 mb-2">
                        Jumlah Usia/Kelompok Usia
                    </label>
                    <input type="number" id="jumlah_usia" name="jumlah_usia" 
                           value="{{ old('jumlah_usia', $population->jumlah_usia) }}"
                           min="0" step="1"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Masukkan jumlah usia">
                    @error('jumlah_usia')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Jumlah RT -->
                <div>
                    <label for="jumlah_rt" class="block text-sm font-medium text-gray-700 mb-2">
                        Jumlah RT (Rukun Tetangga)
                    </label>
                    <input type="number" id="jumlah_rt" name="jumlah_rt" 
                           value="{{ old('jumlah_rt', $population->jumlah_rt) }}"
                           min="0" step="1"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Masukkan jumlah RT">
                    @error('jumlah_rt')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Jumlah RW -->
                <div>
                    <label for="jumlah_rw" class="block text-sm font-medium text-gray-700 mb-2">
                        Jumlah RW (Rukun Warga)
                    </label>
                    <input type="number" id="jumlah_rw" name="jumlah_rw" 
                           value="{{ old('jumlah_rw', $population->jumlah_rw) }}"
                           min="0" step="1"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Masukkan jumlah RW">
                    @error('jumlah_rw')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Button -->
                <div class="flex gap-4">
                    <button type="submit" 
                            class="flex-1 px-6 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
                        Perbarui Data
                    </button>
                    <a href="{{ route('population.show', $population) }}" 
                       class="flex-1 px-6 py-2 bg-gray-300 text-gray-800 font-medium rounded-lg hover:bg-gray-400 transition-colors text-center">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Load cities when province is selected
    function loadCities(provinceId) {
        const citySelect = document.getElementById('city_id');
        const districtSelect = document.getElementById('district_id');
        const villageSelect = document.getElementById('village_id');

        // Reset dependent selects
        districtSelect.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
        villageSelect.innerHTML = '<option value="">-- Pilih Kelurahan/Desa --</option>';

        if (!provinceId) {
            citySelect.innerHTML = '<option value="">-- Pilih Kota/Kabupaten --</option>';
            return;
        }

        // Fetch cities via AJAX
        fetch(`/api/cities/by-province/${provinceId}`)
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok');
                return response.json();
            })
            .then(data => {
                citySelect.innerHTML = '<option value="">-- Pilih Kota/Kabupaten --</option>';
                
                if (data && data.cities && Array.isArray(data.cities) && data.cities.length > 0) {
                    data.cities.forEach(city => {
                        if (city && city.id) {
                            const option = document.createElement('option');
                            option.value = city.id;
                            option.textContent = city.name || 'Unknown City';
                            citySelect.appendChild(option);
                        }
                    });
                } else {
                    citySelect.innerHTML += '<option value="" disabled>Tidak ada kota/kabupaten</option>';
                }
            })
            .catch(error => {
                console.error('Error loading cities:', error);
                citySelect.innerHTML = '<option value="">Error loading cities</option>';
            });
    }

    // Load districts when city is selected
    function loadDistricts(cityId) {
        const districtSelect = document.getElementById('district_id');
        const villageSelect = document.getElementById('village_id');

        // Reset village select
        villageSelect.innerHTML = '<option value="">-- Pilih Kelurahan/Desa --</option>';

        if (!cityId) {
            districtSelect.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
            return;
        }

        // Fetch districts via AJAX
        fetch(`/api/districts/by-city/${cityId}`)
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok');
                return response.json();
            })
            .then(data => {
                districtSelect.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
                
                if (data && data.districts && Array.isArray(data.districts) && data.districts.length > 0) {
                    data.districts.forEach(district => {
                        if (district && district.id) {
                            const option = document.createElement('option');
                            option.value = district.id;
                            option.textContent = district.name || 'Unknown District';
                            districtSelect.appendChild(option);
                        }
                    });
                } else {
                    districtSelect.innerHTML += '<option value="" disabled>Tidak ada kecamatan</option>';
                }
            })
            .catch(error => {
                console.error('Error loading districts:', error);
                districtSelect.innerHTML = '<option value="">Error loading districts</option>';
            });
    }

    // Load villages when district is selected
    function loadVillages(districtId) {
        const villageSelect = document.getElementById('village_id');

        if (!districtId) {
            villageSelect.innerHTML = '<option value="">-- Pilih Kelurahan/Desa --</option>';
            return;
        }

        // Fetch villages via AJAX
        fetch(`/api/villages/by-district/${districtId}`)
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok');
                return response.json();
            })
            .then(data => {
                villageSelect.innerHTML = '<option value="">-- Pilih Kelurahan/Desa --</option>';
                
                if (data && data.villages && Array.isArray(data.villages) && data.villages.length > 0) {
                    data.villages.forEach(village => {
                        if (village && village.id) {
                            const option = document.createElement('option');
                            option.value = village.id;
                            option.textContent = village.name || 'Unknown Village';
                            villageSelect.appendChild(option);
                        }
                    });
                } else {
                    villageSelect.innerHTML += '<option value="" disabled>Tidak ada kelurahan/desa</option>';
                }
            })
            .catch(error => {
                console.error('Error loading villages:', error);
                villageSelect.innerHTML = '<option value="">Error loading villages</option>';
            });
    }

    // Restore selects on page load
    document.addEventListener('DOMContentLoaded', function() {
        const provinceId = document.getElementById('province_id').value;
        const cityId = document.getElementById('city_id').value;
        const districtId = document.getElementById('district_id').value;
        const villageId = document.getElementById('village_id').value;

        if (provinceId) {
            loadCities(provinceId);
            
            // Wait for cities to load, then set city value and load districts
            setTimeout(() => {
                if (cityId) {
                    document.getElementById('city_id').value = cityId;
                    loadDistricts(cityId);
                    
                    // Wait for districts to load, then set district value and load villages
                    setTimeout(() => {
                        if (districtId) {
                            document.getElementById('district_id').value = districtId;
                            loadVillages(districtId);
                            
                            // Wait for villages to load, then set village value
                            setTimeout(() => {
                                if (villageId) {
                                    document.getElementById('village_id').value = villageId;
                                }
                            }, 300);
                        }
                    }, 300);
                }
            }, 300);
        }
    });
</script>
@endsection
