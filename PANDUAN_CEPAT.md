# 🚀 Panduan Cepat - Dashboard RS Puri Asih

## ⚡ Quick Start

### 1. Jalankan Server
```bash
cd /Users/macbook/Dashboard-Laravel
php artisan serve
```

### 2. Akses Dashboard
Buka browser: **http://127.0.0.1:8000**

---

## 📊 Fitur Dashboard

### Halaman Utama (/)
- ✅ Statistik kunjungan hari ini vs kemarin
- ✅ Poli tersibuk
- ✅ Chart perbandingan per poli
- ✅ Trend 7 hari terakhir
- ✅ Tabel detail lengkap
- ✅ Export CSV & Print

### Tombol & Fungsi
- **Refresh**: Update data terbaru (auto refresh tiap 5 menit)
- **Export CSV**: Download data ke file CSV
- **Print**: Cetak laporan

---

## 🗄️ Database Management

### Reset Database & Isi Ulang Data
```bash
php artisan migrate:fresh --seed
```
⚠️ **Perhatian**: Ini akan menghapus semua data lama!

### Isi Data Saja (Tanpa Reset)
```bash
php artisan db:seed
```

### Tambah Data Custom via Tinker
```bash
php artisan tinker
```

```php
// Tambah kunjungan pasien hari ini
use App\Models\KunjunganPasien;
use Carbon\Carbon;

KunjunganPasien::create([
    'poli_id' => 1, // ID Poli (1-8)
    'no_rm' => 'RM123456',
    'nama_pasien' => 'Nama Pasien',
    'jenis_kunjungan' => 'baru', // atau 'kontrol'
    'tanggal_kunjungan' => Carbon::today(),
    'waktu_kunjungan' => Carbon::now(),
    'keluhan' => 'Keluhan pasien',
    'status' => 'menunggu', // 'menunggu', 'diperiksa', atau 'selesai'
]);
```

### Lihat Data Poli
```php
use App\Models\Poli;
Poli::all(); // Lihat semua poli
```

### Lihat Kunjungan Hari Ini
```php
use App\Models\KunjunganPasien;
KunjunganPasien::today()->count(); // Jumlah hari ini
KunjunganPasien::today()->get(); // Detail kunjungan hari ini
```

---

## 🔧 Konfigurasi

### Ganti Database ke MySQL

1. Edit file `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rs_puri_asih
DB_USERNAME=root
DB_PASSWORD=your_password
```

2. Buat database:
```bash
mysql -u root -p
CREATE DATABASE rs_puri_asih;
exit;
```

3. Jalankan migration:
```bash
php artisan migrate:fresh --seed
```

### Ubah Auto Refresh Interval

Edit file `resources/views/dashboard/index.blade.php`:
```javascript
// Cari baris ini (sekitar line 234):
setInterval(loadDashboardData, 300000); // 300000 ms = 5 menit

// Ubah menjadi:
setInterval(loadDashboardData, 60000);  // 1 menit
setInterval(loadDashboardData, 120000); // 2 menit
```

---

## 📡 API Endpoints

### Test API via cURL

```bash
# Statistik utama
curl http://127.0.0.1:8000/api/dashboard/statistics

# Perbandingan per poli
curl http://127.0.0.1:8000/api/dashboard/poli-comparison

# Trend 7 hari
curl http://127.0.0.1:8000/api/dashboard/trend

# Semua data sekaligus
curl http://127.0.0.1:8000/api/dashboard/data
```

### Test API via Browser
Langsung buka URL di browser:
- http://127.0.0.1:8000/api/dashboard/statistics
- http://127.0.0.1:8000/api/dashboard/poli-comparison
- http://127.0.0.1:8000/api/dashboard/trend
- http://127.0.0.1:8000/api/dashboard/data

---

## 🎨 Customization

### Tambah Poli Baru

Edit `database/seeders/PoliSeeder.php`, tambahkan:
```php
[
    'nama_poli' => 'Poli Orthopedi',
    'kode_poli' => 'POL-009',
    'deskripsi' => 'Pelayanan kesehatan tulang dan sendi',
    'is_active' => true,
],
```

Lalu jalankan:
```bash
php artisan db:seed --class=PoliSeeder
```

### Ubah Warna Card

Edit `resources/views/dashboard/index.blade.php`:
```html
<!-- Cari class gradient, contoh: -->
from-blue-500 to-blue-600   <!-- Card biru -->
from-purple-500 to-purple-600 <!-- Card ungu -->
from-green-500 to-green-600   <!-- Card hijau -->
from-orange-500 to-orange-600 <!-- Card orange -->

<!-- Ubah ke warna lain: -->
from-red-500 to-red-600
from-pink-500 to-pink-600
from-indigo-500 to-indigo-600
```

---

## 🐛 Troubleshooting

### Dashboard Blank / Error 500
```bash
# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Restart server
# Tekan Ctrl+C di terminal server
php artisan serve
```

### Data Tidak Muncul
```bash
# Cek apakah ada data
php artisan tinker
```
```php
use App\Models\KunjunganPasien;
KunjunganPasien::count(); // Harus > 0

# Jika 0, seed ulang
exit;
```
```bash
php artisan db:seed
```

### Chart Tidak Muncul
1. Cek koneksi internet (Chart.js dari CDN)
2. Buka Browser Console (F12) → cek error
3. Refresh halaman (Ctrl+R atau Cmd+R)

### Port 8000 Sudah Terpakai
```bash
# Gunakan port lain
php artisan serve --port=8001
# Akses: http://127.0.0.1:8001
```

---

## 📋 Checklist Setup Awal

- [ ] Clone/buka project
- [ ] `composer install` (jika dependencies belum terinstall)
- [ ] Copy `.env.example` ke `.env` (jika belum ada)
- [ ] `php artisan key:generate`
- [ ] Setup database (SQLite: `touch database/database.sqlite`)
- [ ] `php artisan migrate:fresh --seed`
- [ ] `php artisan serve`
- [ ] Buka http://127.0.0.1:8000
- [ ] Dashboard tampil dengan data ✅

---

## 💡 Tips & Tricks

### 1. Lihat Log Laravel
```bash
tail -f storage/logs/laravel.log
```

### 2. Debug Query
Tambahkan di method controller:
```php
use Illuminate\Support\Facades\DB;

DB::enableQueryLog();
// ... kode query
dd(DB::getQueryLog());
```

### 3. Generate Data Lebih Banyak
Edit `KunjunganPasienSeeder.php`:
```php
// Ubah range random
$jumlahKunjungan = rand(20, 50); // Lebih banyak pasien
```

### 4. Backup Database SQLite
```bash
cp database/database.sqlite database/backup_$(date +%Y%m%d).sqlite
```

### 5. Export Data ke CSV via Command
```bash
php artisan tinker
```
```php
use App\Models\KunjunganPasien;
$data = KunjunganPasien::with('poli')->today()->get();
// Process data sesuai kebutuhan
```

---

## 📞 Kontak & Support

Untuk pertanyaan atau issue:
1. Cek `README_DASHBOARD.md` untuk dokumentasi lengkap
2. Cek `PANDUAN_CEPAT.md` (file ini) untuk quick reference
3. Hubungi tim development

---

**Happy Coding! 🎉**

*RS Puri Asih Dashboard - 2025*



