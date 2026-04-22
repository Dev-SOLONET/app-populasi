@extends('layouts.app')

@section('title', 'Detail Data Populasi')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6 flex justify-between items-center">
        <h2 class="text-3xl font-bold text-gray-800">Detail Data Populasi</h2>
        <a href="{{ route('population.index') }}" class="text-gray-600 hover:text-gray-900">← Kembali</a>
    </div>

    <div class="bg-white rounded-lg shadow-md p-8 space-y-6">
        <!-- Provinsi -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Provinsi</label>
            <p class="text-lg text-gray-900 bg-gray-50 px-4 py-3 rounded">
                {{ $population->province?->name ?? '-' }}
            </p>
        </div>

        <!-- Kota/Kabupaten -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Kota/Kabupaten</label>
            <p class="text-lg text-gray-900 bg-gray-50 px-4 py-3 rounded">
                {{ $population->city?->name ?? '-' }}
            </p>
        </div>

        <!-- Kecamatan -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Kecamatan</label>
            <p class="text-lg text-gray-900 bg-gray-50 px-4 py-3 rounded">
                {{ $population->district?->name ?? '-' }}
            </p>
        </div>

        <!-- Kelurahan/Desa -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Kelurahan/Desa</label>
            <p class="text-lg text-gray-900 bg-gray-50 px-4 py-3 rounded">
                {{ $population->village?->name ?? '-' }}
            </p>
        </div>

        <!-- Jumlah Populasi -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Populasi</label>
            <p class="text-2xl font-bold text-blue-600 bg-blue-50 px-4 py-3 rounded">
                {{ number_format($population->population, 0, ',', '.') }} orang
            </p>
        </div>

        <!-- Luas -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Luas (km²)</label>
            <p class="text-lg text-gray-900 bg-gray-50 px-4 py-3 rounded">
                {{ $population->luas ? number_format($population->luas, 2, ',', '.') : '-' }}
            </p>
        </div>

        <!-- Kepadatan -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Kepadatan Penduduk (per km²)</label>
            <p class="text-lg text-gray-900 bg-gray-50 px-4 py-3 rounded">
                {{ $population->kepadatan ? number_format($population->kepadatan, 2, ',', '.') : '-' }}
            </p>
        </div>

        <!-- Jumlah Usia -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Usia/Kelompok Usia</label>
            <p class="text-lg text-gray-900 bg-gray-50 px-4 py-3 rounded">
                {{ $population->jumlah_usia ?? '-' }}
            </p>
        </div>

        <!-- Jumlah RT -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah RT (Rukun Tetangga)</label>
            <p class="text-lg text-gray-900 bg-gray-50 px-4 py-3 rounded">
                {{ $population->jumlah_rt ?? '-' }}
            </p>
        </div>

        <!-- Jumlah RW -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah RW (Rukun Warga)</label>
            <p class="text-lg text-gray-900 bg-gray-50 px-4 py-3 rounded">
                {{ $population->jumlah_rw ?? '-' }}
            </p>
        </div>

        <!-- Tanggal -->
        <div class="grid grid-cols-2 gap-4 text-sm text-gray-600">
            <div>
                <p class="font-medium">Dibuat pada:</p>
                <p>{{ $population->created_at->format('d M Y H:i') }}</p>
            </div>
            <div>
                <p class="font-medium">Diperbarui pada:</p>
                <p>{{ $population->updated_at->format('d M Y H:i') }}</p>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex gap-4 pt-6 border-t border-gray-200">
            <a href="{{ route('population.edit', $population) }}" 
               class="flex-1 px-6 py-2 bg-yellow-600 text-white font-medium rounded-lg hover:bg-yellow-700 transition-colors text-center">
                Edit Data
            </a>
            <form action="{{ route('population.destroy', $population) }}" method="POST" class="flex-1">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="w-full px-6 py-2 bg-red-600 text-white font-medium rounded-lg hover:bg-red-700 transition-colors"
                        onclick="return confirm('Yakin ingin menghapus data ini?')">
                    Hapus Data
                </button>
            </form>
            <a href="{{ route('population.index') }}" 
               class="flex-1 px-6 py-2 bg-gray-600 text-white font-medium rounded-lg hover:bg-gray-700 transition-colors text-center">
                Kembali
            </a>
        </div>
    </div>
</div>
@endsection
