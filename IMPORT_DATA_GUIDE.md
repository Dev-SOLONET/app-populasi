# 📊 Import Data Wilayah Indonesia ke Database

Panduan lengkap untuk mengimpor data provinsi, kota, kecamatan, dan desa dari API eksternal ke database lokal.

## 🌐 Sumber Data

**External API:** https://api-regional-indonesia.vercel.app/

API ini menyediakan data wilayah administratif Indonesia lengkap:
- 📍 38 Provinsi
- 🏙️ Kota/Kabupaten
- 🏘️ Kecamatan
- 🏡 Desa/Kelurahan

---

## 🚀 Metode 1: Menggunakan Artisan Command (⭐ Recommended)

### Cara Menjalankan:

```bash
php artisan import:indonesia-regions
```

### Fitur Command:
✅ Dapat dijalankan kapan saja  
✅ Otomatis update data yang sudah ada  
✅ Menampilkan progress real-time  
✅ Error handling yang baik  
✅ Skip data yang gagal tanpa menghentikan proses  

### Contoh Output:
```
Starting import of Indonesia regional data...
Importing provinces...
✓ Imported 38 provinces
Importing cities...
✓ Imported 514 cities
Importing districts...
✓ Imported 7201 districts
Importing villages...
Progress: 10/7201 districts processed, 156 villages imported
Progress: 20/7201 districts processed, 345 villages imported
...
✓ Imported 80000+ villages
✓ Import completed successfully!
```

---

## 🌱 Metode 2: Menggunakan Database Seeder

### Option A: Jalankan Seeder Saja
```bash
php artisan db:seed --class=IndonesiaRegionsSeeder
```

### Option B: Fresh Migration + Seeding
```bash
php artisan migrate:fresh --seed
```

### Setup di DatabaseSeeder:

Edit file `database/seeders/DatabaseSeeder.php`:

```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ... other seeders ...
        
        $this->call([
            IndonesiaRegionsSeeder::class,
        ]);
    }
}
```

---

## 📋 Persyaratan

- ✅ Koneksi internet (untuk fetch API eksternal)
- ✅ Database sudah dikonfigurasi
- ✅ Migration sudah dijalankan: `php artisan migrate`
- ✅ Cukup waktu (import bisa 10-30 menit tergantung internet)

---

## 🔍 Verifikasi Import

### Via Web Interface:

Akses halaman instruksi import:
```
http://your-domain.com/import-instructions
```

Halaman ini menampilkan:
- 📊 Statistik data yang sudah ada di database
- 📝 Instruksi lengkap
- 🔗 Link ke form population

### Via Database Query:

```sql
SELECT COUNT(*) as total FROM indonesia_provinces;
SELECT COUNT(*) as total FROM indonesia_cities;
SELECT COUNT(*) as total FROM indonesia_districts;
SELECT COUNT(*) as total FROM indonesia_villages;
```

### Via Artisan Tinker:

```bash
php artisan tinker
```

```php
// Check provinces
DB::table('indonesia_provinces')->count()

// Check cities
DB::table('indonesia_cities')->count()

// Get first province
DB::table('indonesia_provinces')->first()
```

---

## 🛠️ Troubleshooting

### ❌ "Command not found"
**Solusi:** Pastikan file command sudah dibuat di `app/Console/Commands/ImportIndonesiaRegions.php`

### ❌ "Connection refused"
**Solusi:** Periksa koneksi internet atau akses ke https://api-regional-indonesia.vercel.app/

### ❌ "SQLSTATE[HY000]"
**Solusi:** 
- Pastikan database sudah dibuat
- Jalankan `php artisan migrate`
- Check database credentials di `.env`

### ❌ "Timeout Error"
**Solusi:** 
- Tingkatkan `max_execution_time` di `php.ini`
- Atau jalankan command dengan timeout lebih lama

### ❌ Data tidak muncul di form
**Solusi:**
- Reload halaman browser
- Clear Laravel cache: `php artisan cache:clear`
- Pastikan migrations sudah running

---

## 📊 Struktur Data

### Provinces Table
```
id (bigint) - ID provinsi
code (char 2) - Kode provinsi
name (string) - Nama provinsi
meta (text) - Data JSON tambahan
```

### Cities Table
```
id (bigint)
code (char 4)
province_code (char 2) - FK to provinces
name (string)
meta (text)
```

### Districts Table
```
id (bigint)
code (char 7)
city_code (char 4) - FK to cities
name (string)
meta (text)
```

### Villages Table
```
id (bigint)
code (char 10)
district_code (char 7) - FK to districts
name (string)
meta (text)
```

---

## 🔄 Update/Re-import Data

Untuk mengupdate data ke versi terbaru:

```bash
# Seeder akan otomatis update data yang sudah ada
php artisan db:seed --class=IndonesiaRegionsSeeder

# Atau gunakan command
php artisan import:indonesia-regions
```

Kedua metode menggunakan `updateOrCreate()` sehingga aman untuk dijalankan berkali-kali.

---

## 💡 Tips & Best Practices

1. **Jalankan di saat traffic rendah** - Import membutuhkan resources
2. **Check logs setelah import** - Lihat `storage/logs/laravel.log`
3. **Cache clear setelah import** - `php artisan cache:clear`
4. **Backup database sebelumnya** - Untuk jaga-jaga
5. **Test di environment development dulu** - Sebelum production

---

## 📚 Referensi

- [Laravolt Indonesia Package](https://github.com/laravolt/indonesia)
- [External Regional API](https://api-regional-indonesia.vercel.app/)
- [Laravel Database Seeding](https://laravel.com/docs/seeding)

---

## ✨ Selesai!

Setelah import selesai, data provinces, cities, districts, dan villages akan tersedia di dropdown form population input. 

**Next Step:**
- Akses `/population/create` untuk test form
- Mulai input data populasi

---

**Created:** 2026-04-27  
**Last Updated:** 2026-04-27
