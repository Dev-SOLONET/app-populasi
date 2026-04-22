@extends('layouts.app')

@section('title', 'Daftar Data Populasi')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h2 class="text-3xl font-bold text-gray-800">Data Populasi Penduduk</h2>
    <a href="{{ route('population.create') }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors">
        + Tambah Data
    </a>
</div>

@if ($populations->isEmpty())
    <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded">
        <p>Belum ada data populasi. <a href="{{ route('population.create') }}" class="font-bold underline">Tambahkan data sekarang</a></p>
    </div>
@else
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full border-collapse">
            <thead class="bg-gray-100 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">No</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Provinsi</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Kota/Kabupaten</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Kecamatan</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Kelurahan/Desa</th>
                    <th class="px-6 py-3 text-right text-sm font-semibold text-gray-700">Populasi</th>
                    <th class="px-6 py-3 text-right text-sm font-semibold text-gray-700">Luas (km²)</th>
                    <th class="px-6 py-3 text-right text-sm font-semibold text-gray-700">Kepadatan</th>
                    <th class="px-6 py-3 text-right text-sm font-semibold text-gray-700">Jml. Usia</th>
                    <th class="px-6 py-3 text-right text-sm font-semibold text-gray-700">RT</th>
                    <th class="px-6 py-3 text-right text-sm font-semibold text-gray-700">RW</th>
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach ($populations as $index => $population)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 text-sm text-gray-700">
                            {{ ($populations->currentPage() - 1) * $populations->perPage() + $loop->iteration }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700">
                            {{ $population->province?->name ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700">
                            {{ $population->city?->name ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700">
                            {{ $population->district?->name ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700">
                            {{ $population->village?->name ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700 text-right font-semibold">
                            {{ number_format($population->population, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700 text-right">
                            {{ $population->luas ? number_format($population->luas, 2, ',', '.') : '-' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700 text-right">
                            {{ $population->kepadatan ? number_format($population->kepadatan, 2, ',', '.') : '-' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700 text-right">
                            {{ $population->jumlah_usia ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700 text-right">
                            {{ $population->jumlah_rt ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700 text-right">
                            {{ $population->jumlah_rw ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-center">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('population.show', $population) }}" 
                                   class="text-blue-600 hover:text-blue-900 font-medium">
                                    Lihat
                                </a>
                                <a href="{{ route('population.edit', $population) }}" 
                                   class="text-yellow-600 hover:text-yellow-900 font-medium">
                                    Edit
                                </a>
                                <form action="{{ route('population.destroy', $population) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 font-medium"
                                            onclick="return confirm('Yakin ingin menghapus data ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $populations->links() }}
    </div>
@endif
@endsection
