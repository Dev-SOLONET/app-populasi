@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h1 class="text-2xl font-bold mb-6 text-gray-800">Form Input Data Populasi</h1>

            <form action="{{ route('population.store') }}" method="POST" class="space-y-6">
                @csrf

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
                                {{ old('province_id') == $province['id'] ? 'selected' : '' }}>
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
                    <select id="city_id" name="city_id" required disabled
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent disabled:bg-gray-100"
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
                    <select id="district_id" name="district_id" required disabled
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent disabled:bg-gray-100"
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
                    <select id="village_id" name="village_id" required disabled
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent disabled:bg-gray-100">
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
                           value="{{ old('population') }}"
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
                           value="{{ old('luas') }}"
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
                           value="{{ old('kepadatan') }}"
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
                           value="{{ old('jumlah_usia') }}"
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
                           value="{{ old('jumlah_rt') }}"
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
                           value="{{ old('jumlah_rw') }}"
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
                        Simpan Data
                    </button>
                    <a href="{{ route('population.index') }}" 
                       class="flex-1 px-6 py-2 bg-gray-300 text-gray-800 font-medium rounded-lg hover:bg-gray-400 transition-colors text-center">
                        Kembali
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
        districtSelect.disabled = true;
        villageSelect.disabled = true;

        if (!provinceId) {
            citySelect.innerHTML = '<option value="">-- Pilih Kota/Kabupaten --</option>';
            citySelect.disabled = true;
            return;
        }

        // Fetch cities via AJAX
        fetch(`/api/cities/by-province/${provinceId}`)
            .then(response => response.json())
            .then(data => {
                citySelect.innerHTML = '<option value="">-- Pilih Kota/Kabupaten --</option>';
                
                if (data.cities && Array.isArray(data.cities)) {
                    data.cities.forEach(city => {
                        if (city && city.id) {
                            const option = document.createElement('option');
                            option.value = city.id;
                            option.textContent = city.name || 'Unknown City';
                            citySelect.appendChild(option);
                        }
                    });
                }
                
                citySelect.disabled = false;
            })
            .catch(error => {
                console.error('Error loading cities:', error);
                citySelect.innerHTML = '<option value="">Error loading cities</option>';
                citySelect.disabled = false;
            });
    }

    // Load districts when city is selected
    function loadDistricts(cityId) {
        const districtSelect = document.getElementById('district_id');
        const villageSelect = document.getElementById('village_id');

        // Reset village select
        villageSelect.innerHTML = '<option value="">-- Pilih Kelurahan/Desa --</option>';
        villageSelect.disabled = true;

        if (!cityId) {
            districtSelect.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
            districtSelect.disabled = true;
            return;
        }

        // Fetch districts via AJAX
        fetch(`/api/districts/by-city/${cityId}`)
            .then(response => response.json())
            .then(data => {
                districtSelect.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
                
                if (data.districts && Array.isArray(data.districts)) {
                    data.districts.forEach(district => {
                        if (district && district.id) {
                            const option = document.createElement('option');
                            option.value = district.id;
                            option.textContent = district.name || 'Unknown District';
                            districtSelect.appendChild(option);
                        }
                    });
                }
                
                districtSelect.disabled = false;
            })
            .catch(error => {
                console.error('Error loading districts:', error);
                districtSelect.innerHTML = '<option value="">Error loading districts</option>';
                districtSelect.disabled = false;
            });
    }

    // Load villages when district is selected
    function loadVillages(districtId) {
        const villageSelect = document.getElementById('village_id');

        if (!districtId) {
            villageSelect.innerHTML = '<option value="">-- Pilih Kelurahan/Desa --</option>';
            villageSelect.disabled = true;
            return;
        }

        // Fetch villages via AJAX
        fetch(`/api/villages/by-district/${districtId}`)
            .then(response => response.json())
            .then(data => {
                villageSelect.innerHTML = '<option value="">-- Pilih Kelurahan/Desa --</option>';
                
                if (data.villages && Array.isArray(data.villages)) {
                    data.villages.forEach(village => {
                        if (village && village.id) {
                            const option = document.createElement('option');
                            option.value = village.id;
                            option.textContent = village.name || 'Unknown Village';
                            villageSelect.appendChild(option);
                        }
                    });
                }
                
                villageSelect.disabled = false;
            })
            .catch(error => {
                console.error('Error loading villages:', error);
                villageSelect.innerHTML = '<option value="">Error loading villages</option>';
                villageSelect.disabled = false;
            });
    }

    // Restore selects on page load if there are old values (from validation errors)
    document.addEventListener('DOMContentLoaded', function() {
        const provinceId = document.getElementById('province_id').value;
        const cityId = document.getElementById('city_id').value;
        const districtId = document.getElementById('district_id').value;

        if (provinceId) {
            loadCities(provinceId);
            if (cityId) {
                setTimeout(() => {
                    document.getElementById('city_id').value = cityId;
                    loadDistricts(cityId);
                    if (districtId) {
                        setTimeout(() => {
                            document.getElementById('district_id').value = districtId;
                            loadVillages(districtId);
                        }, 100);
                    }
                }, 100);
            }
        }
    });
</script>

@endsection
