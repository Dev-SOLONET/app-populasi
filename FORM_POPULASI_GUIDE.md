# Dokumentasi Form Input Data Populasi

## Ringkasan

Telah dibuat sistem form input data populasi dengan fitur dropdown berjenjang (cascading dropdown) yang terhubung dengan database `indonesia_villages` dan tabel-tabel relasi lainnya.

## File-File yang Dibuat

### 1. Database & Model

#### Migration
- **File**: `database/migrations/2026_04_22_050429_create_populations_table.php`
- **Fungsi**: Membuat tabel `populations` dengan struktur:
  - `id` - Primary key
  - `province_id` - Foreign key ke `indonesia_provinces`
  - `city_id` - Foreign key ke `indonesia_cities`
  - `district_id` - Foreign key ke `indonesia_districts`
  - `village_id` - Foreign key ke `indonesia_villages`
  - `population` - Jumlah populasi (integer)
  - `timestamps` - Created at & Updated at

#### Model
- **File**: `app/Models/Population.php`
- **Fitur**:
  - Relationships dengan Province, City, District, Village
  - Fillable attributes
  - Type casting untuk population field

### 2. Controller

- **File**: `app/Http/Controllers/PopulationController.php`
- **Methods**:
  - `index()` - Menampilkan daftar data populasi dengan pagination
  - `create()` - Menampilkan form input
  - `store()` - Menyimpan data dengan validasi
  - `show()` - Menampilkan detail data
  - `edit()` - Menampilkan form edit
  - `update()` - Update data
  - `destroy()` - Menghapus data

### 3. Views

#### Form Input (`resources/views/form.blade.php`)
- **Fitur**:
  - Input jumlah populasi
  - Dropdown provinsi (dari semua provinsi Indonesia)
  - Dropdown kota (berisi cities berdasarkan provinsi yang dipilih)
  - Dropdown kecamatan (berisi districts berdasarkan kota yang dipilih)
  - Dropdown kelurahan (berisi villages berdasarkan kecamatan yang dipilih)
  - Validasi form
  - Error handling
  - Styling dengan Tailwind CSS

#### Daftar Populasi (`resources/views/population/index.blade.php`)
- Tabel dengan pagination
- Tombol edit, hapus, dan lihat detail
- Format populasi dengan thousands separator

#### Detail Populasi (`resources/views/population/show.blade.php`)
- Tampilan read-only dari data
- Tombol edit, hapus, dan kembali

#### Edit Populasi (`resources/views/population/edit.blade.php`)
- Form yang sama dengan form input
- Pre-populated dengan data lama
- Dependent dropdown yang restore state sebelumnya

#### Layout (`resources/views/layouts/app.blade.php`)
- Base template untuk semua views
- Navigation bar
- Flash message (success/error)
- Footer
- Styled dengan Tailwind CSS

### 4. Routes

File: `routes/web.php`

```php
Route::resource('population', PopulationController::class);
```

Menghasilkan 7 routes:
- `GET /population` - Index
- `GET /population/create` - Create form
- `POST /population` - Store
- `GET /population/{id}` - Show detail
- `GET /population/{id}/edit` - Edit form
- `PUT /population/{id}` - Update
- `DELETE /population/{id}` - Delete

### 5. API Endpoints (Untuk Dependent Dropdown)

API endpoints yang sudah ada di `IndonesiaController`:

- `GET /api/cities/by-province/{provinceId}` - Get kota berdasarkan provinsi
- `GET /api/districts/by-city/{cityId}` - Get kecamatan berdasarkan kota
- `GET /api/villages/by-district/{districtId}` - Get desa berdasarkan kecamatan

Return format:
```json
{
  "cities": [...],
  "districts": [...],
  "villages": [...]
}
```

## Cara Menggunakan Form

### 1. Akses Form Input
- URL: `http://localhost/peta-populasi/population/create`
- Atau klik tombol "Input Data" di navbar

### 2. Isi Form
1. **Pilih Provinsi** - Dropdown akan otomatis ter-disable hingga provinsi dipilih
2. **Pilih Kota** - Otomatis muncul kota-kota dari provinsi yang dipilih
3. **Pilih Kecamatan** - Otomatis muncul kecamatan-kecamatan dari kota yang dipilih
4. **Pilih Kelurahan/Desa** - Otomatis muncul desa-desa dari kecamatan yang dipilih
5. **Input Jumlah Populasi** - Masukkan angka populasi

### 3. Submit Form
- Klik tombol "Simpan Data"
- Jika ada error validasi, form akan kembali dengan pesan error
- Jika berhasil, akan redirect ke daftar data dengan pesan sukses

### 4. Lihat Data
- URL: `http://localhost/peta-populasi/population`
- Menampilkan tabel dengan semua data populasi
- Fitur pagination (15 data per halaman)

### 5. Edit Data
- Klik tombol "Edit" di tabel
- Form akan terisi dengan data lama
- Dropdown akan restore ke nilai sebelumnya
- Ubah data sesuai kebutuhan
- Klik "Perbarui Data"

### 6. Hapus Data
- Klik tombol "Hapus" di tabel
- Konfirmasi penghapusan
- Data akan dihapus dari database

## Fitur Dependent Dropdown

### Cara Kerja
1. Saat halaman load, semua dropdown sudah terbuka tapi hanya Provinsi yang aktif
2. Saat Provinsi dipilih:
   - Fetch ke `/api/cities/by-province/{id}` via AJAX
   - Populate dropdown Kota
   - Enable dropdown Kota
   - Reset Kecamatan dan Kelurahan

3. Saat Kota dipilih:
   - Fetch ke `/api/districts/by-city/{id}` via AJAX
   - Populate dropdown Kecamatan
   - Reset Kelurahan

4. Saat Kecamatan dipilih:
   - Fetch ke `/api/villages/by-district/{id}` via AJAX
   - Populate dropdown Kelurahan

### Validasi Form

```php
// Backend Validation (PopulationController@store)
$validated = $request->validate([
    'province_id' => 'required|integer|exists:indonesia_provinces,id',
    'city_id' => 'required|integer|exists:indonesia_cities,id',
    'district_id' => 'required|integer|exists:indonesia_districts,id',
    'village_id' => 'required|integer|exists:indonesia_villages,id',
    'population' => 'required|integer|min:0',
]);
```

## Struktur Database

```sql
-- Table: populations
CREATE TABLE populations (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  province_id BIGINT NOT NULL,
  city_id BIGINT NOT NULL,
  district_id BIGINT NOT NULL,
  village_id BIGINT NOT NULL,
  population BIGINT NOT NULL DEFAULT 0,
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  
  FOREIGN KEY (province_id) REFERENCES indonesia_provinces(id) ON DELETE CASCADE,
  FOREIGN KEY (city_id) REFERENCES indonesia_cities(id) ON DELETE CASCADE,
  FOREIGN KEY (district_id) REFERENCES indonesia_districts(id) ON DELETE CASCADE,
  FOREIGN KEY (village_id) REFERENCES indonesia_villages(id) ON DELETE CASCADE
);
```

## Contoh Penggunaan di Code

### Query Data
```php
// Get semua populasi dengan relasi
$populations = Population::with('province', 'city', 'district', 'village')->get();

// Get populasi spesifik
$population = Population::find(1)->load('province', 'city', 'district', 'village');

// Filter berdasarkan provinsi
$populations = Population::where('province_id', 11)->get();
```

### Create Data Programmatically
```php
Population::create([
    'province_id' => 11,
    'city_id' => 1101,
    'district_id' => 110101,
    'village_id' => 1101011,
    'population' => 50000,
]);
```

## Styling

Semua form dan views menggunakan **Tailwind CSS** untuk styling yang modern dan responsive.

### Komponen UI:
- Input fields dengan focus state
- Dropdown dengan disabled state
- Tombol dengan hover effect
- Tabel dengan striped rows
- Alert messages (success/error)
- Pagination links

## Error Handling

### Frontend
- Disabled dropdown sampai parent dipilih
- Clear dropdown saat parent berubah
- Error messages dari backend ditampilkan

### Backend
- Validation rules untuk setiap field
- Foreign key constraints
- Exception handling di API endpoints

## Testing

### Manual Testing Checklist
- [ ] Load form.blade.php
- [ ] Pilih provinsi, check dropdown Kota ter-populate
- [ ] Ubah provinsi, check dropdown Kota ter-reset dan ter-populate lagi
- [ ] Pilih kota, check dropdown Kecamatan ter-populate
- [ ] Pilih kecamatan, check dropdown Kelurahan ter-populate
- [ ] Input populasi
- [ ] Submit form
- [ ] Check data tersimpan di database
- [ ] Check data muncul di tabel index
- [ ] Test edit: ubah populasi
- [ ] Test delete
- [ ] Test pagination

## Catatan Penting

1. **Foreign Keys**: Semua foreign key di cascade delete untuk menjaga integritas referensial
2. **Population Value**: Hanya menerima angka positif (min: 0)
3. **API Response**: API endpoints return collection dalam format `{cities: [...]}`, bukan return object langsung
4. **CSRF Protection**: Form sudah include `@csrf` token
5. **Old Values**: Form restore old values jika ada validation error

## Referensi Tabel Indonesia

- **Provinsi**: 34 provinsi
- **Kota/Kabupaten**: 514+ kota/kabupaten
- **Kecamatan**: 7000+ kecamatan
- **Kelurahan/Desa**: 80,000+ desa/kelurahan

Data dari package `laravolt/indonesia`
