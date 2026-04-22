# Laravolt Indonesia - Implementasi Panduan

## Apa itu Laravolt Indonesia?

**laravolt/indonesia** adalah package Laravel yang berisi data lengkap wilayah administratif Indonesia:
- **Provinsi** (34 provinsi)
- **Kabupaten/Kota** (Kota dan Kabupaten)
- **Kecamatan** (Districts)
- **Kelurahan/Desa** (Villages)

Package ini menyediakan:
- Database tables dengan semua data regional
- Eloquent models untuk akses data
- Facade untuk query mudah
- Fungsi search dan pagination
- Relationship antar model

## Instalasi (Sudah Selesai)

✅ Package sudah diinstall via composer
✅ Database migrations sudah dijalankan
✅ Data sudah diseed ke database

## Cara Penggunaan

### 1. Menggunakan Facade (Cara Paling Mudah)

```php
// Get semua provinsi
$provinces = \Indonesia::allProvinces();

// Get semua kota
$cities = \Indonesia::allCities();

// Get semua kecamatan
$districts = \Indonesia::allDistricts();

// Get semua desa/kelurahan
$villages = \Indonesia::allVillages();

// Dengan pagination (15 items per page)
$provinces = \Indonesia::paginateProvinces(15);
$cities = \Indonesia::paginateCities(20);
$districts = \Indonesia::paginateDistricts(10);
$villages = \Indonesia::paginateVillages(25);
```

### 2. Menggunakan Models

```php
use Laravolt\Indonesia\Models\Province;
use Laravolt\Indonesia\Models\City;
use Laravolt\Indonesia\Models\District;
use Laravolt\Indonesia\Models\Village;

// Query menggunakan Eloquent
$province = Province::find(11); // Aceh
$cities = $province->cities; // Get cities di provinsi ini
$districts = $city->districts; // Get districts di kota ini
$villages = $district->villages; // Get villages di kecamatan ini
```

### 3. Mencari Data Spesifik

```php
// Find by ID dengan relasi
$province = \Indonesia::findProvince(11, ['cities']);
// Include multiple relations
$province = \Indonesia::findProvince(11, ['cities', 'districts', 'villages']);

// Find city
$city = \Indonesia::findCity(1101, ['province', 'districts']);

// Find district
$district = \Indonesia::findDistrict(110101, ['city', 'villages']);

// Find village
$village = \Indonesia::findVillage(1101011, ['district']);
```

### 4. Fungsi Search

```php
// Cari semua data yang cocok dengan keyword "Jakarta"
$results = \Indonesia::search('jakarta')->all();

// Cari hanya provinsi
$provinces = \Indonesia::search('jakarta')->allProvinces();

// Cari hanya kota
$cities = \Indonesia::search('jakarta')->allCities();

// Cari dengan pagination
$cities = \Indonesia::search('jakarta')->paginateCities(15);
```

## API Routes yang Tersedia

Sudah dibuat IndonesiaController dengan routes berikut:

### Endpoints Provinsi
- `GET /api/provinces` - Semua provinsi
- `GET /api/provinces/paginate?per_page=15` - Provinsi dengan pagination
- `GET /api/provinces/{id}` - Detail provinsi dengan semua relasi

### Endpoints Kota/Kabupaten
- `GET /api/cities` - Semua kota
- `GET /api/cities/by-province/{provinceId}` - Kota di provinsi tertentu

### Endpoints Kecamatan
- `GET /api/districts` - Semua kecamatan
- `GET /api/districts/by-city/{cityId}` - Kecamatan di kota tertentu

### Endpoints Desa/Kelurahan
- `GET /api/villages` - Semua desa
- `GET /api/villages/by-district/{districtId}` - Desa di kecamatan tertentu

### Endpoints Search
- `GET /api/search?q=jakarta` - Cari semua
- `GET /api/search/provinces?q=jawa` - Cari provinsi
- `GET /api/search/cities?q=jakarta` - Cari kota

## Contoh Penggunaan di View (Blade Template)

```blade
<!-- Select Province -->
<select name="province_id">
    @foreach(\Indonesia::allProvinces() as $province)
        <option value="{{ $province->id }}">{{ $province->name }}</option>
    @endforeach
</select>

<!-- Select Cities by Province -->
<select name="city_id">
    @php
        $cityId = old('province_id', request('province_id'));
        $cities = $cityId ? \Indonesia::findProvince($cityId, ['cities'])->cities : [];
    @endphp
    @foreach($cities as $city)
        <option value="{{ $city->id }}">{{ $city->name }}</option>
    @endforeach
</select>

<!-- Display hierarchy -->
@php
    $province = \Indonesia::findProvince(11, ['cities.districts.villages']);
@endphp

<h2>{{ $province->name }}</h2>
@foreach($province->cities as $city)
    <div>
        <h3>{{ $city->name }}</h3>
        @foreach($city->districts as $district)
            <p>- {{ $district->name }}</p>
        @endforeach
    </div>
@endforeach
```

## Contoh di Controller

Lihat file `app/Http/Controllers/IndonesiaController.php` untuk contoh lengkap.

## Database Tables

Package membuat 4 tabel:
- `indonesia_provinces` - 34 provinsi
- `indonesia_cities` - Kota dan Kabupaten
- `indonesia_districts` - Kecamatan
- `indonesia_villages` - Desa dan Kelurahan

Setiap tabel memiliki foreign keys untuk relasi yang benar.

## Tips & Tricks

### 1. Caching untuk Performance
```php
// Cache semua provinsi
$provinces = \Cache::remember('indonesia_provinces', 60*24, function () {
    return \Indonesia::allProvinces();
});
```

### 2. Eager Loading untuk Relasi
```php
use Laravolt\Indonesia\Models\Province;

// Load relasi untuk menghindari N+1 query
$provinces = Province::with('cities.districts.villages')->get();
```

### 3. Custom Table Prefix (jika ingin)
Di `config/laravolt.php`:
```php
return [
    'indonesia' => [
        'table_prefix' => 'id_',
    ],
];
```

## Referensi

- [GitHub Repository](https://github.com/laravolt/indonesia)
- [Packagist](https://packagist.org/packages/laravolt/indonesia)

## Integrasi Lebih Lanjut

Package ini bisa diintegrasikan dengan:
- Form dropdown untuk pilih lokasi
- Google Maps untuk menampilkan koordinat geografis
- Sistem shipping berdasarkan wilayah
- Reporting berdasarkan regional
- User profiling dengan lokasi

## Support

Untuk dokumentasi lebih detail, kunjungi:
- Laravolt Indonesia: https://github.com/laravolt/indonesia
- Package ini sudah auto-discovered oleh Laravel, jadi bisa langsung digunakan
