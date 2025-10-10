# 🏥 Dashboard Rumah Sakit Puri Asih

Dashboard monitoring real-time untuk data kunjungan pasien harian dengan perbandingan antar hari di Rumah Sakit Puri Asih.

## 📋 Fitur Utama

### ✅ Dashboard Interaktif
- **Statistik Real-time**: Menampilkan total pasien hari ini, kemarin, dan selisihnya
- **Perbandingan Data**: Perbandingan kunjungan pasien hari ini vs kemarin per poli
- **Visualisasi Chart**: 
  - Bar chart untuk perbandingan per poli
  - Line chart untuk trend 7 hari terakhir
- **Tabel Detail**: Detail kunjungan lengkap dengan persentase perubahan
- **Auto Refresh**: Otomatis refresh setiap 5 menit
- **Export Data**: Export ke CSV dan Print

### 🎨 UI/UX Modern
- **Responsive Design**: Mobile-first, optimized untuk semua device
- **Beautiful Cards**: Gradient cards dengan hover effects
- **Real-time Clock**: Menampilkan tanggal dan waktu saat ini
- **Loading States**: Skeleton loading untuk UX yang lebih baik
- **Smooth Animations**: Fade-in animations dan transitions

### 🔒 Keamanan & Optimasi
- **CSRF Protection**: Laravel CSRF token protection
- **Database Indexing**: Index untuk optimasi query performance
- **API Endpoints**: RESTful API endpoints yang terstruktur
- **Clean Code**: PSR-12 coding standards
- **SEO Optimized**: Meta tags yang optimized untuk SEO

## 🗂️ Struktur Database

### Tabel: `polis`
```sql
- id (primary key)
- nama_poli (string)
- kode_poli (string, unique)
- deskripsi (text, nullable)
- is_active (boolean)
- timestamps
```

### Tabel: `kunjungan_pasiens`
```sql
- id (primary key)
- poli_id (foreign key -> polis.id)
- no_rm (string, nullable)
- nama_pasien (string)
- jenis_kunjungan (enum: baru, kontrol)
- tanggal_kunjungan (date)
- waktu_kunjungan (time, nullable)
- keluhan (text, nullable)
- status (enum: menunggu, diperiksa, selesai)
- timestamps
- indexes: tanggal_kunjungan, [poli_id, tanggal_kunjungan]
```

## 🚀 Instalasi & Setup

### Prerequisites
- PHP 8.2+
- Composer
- Laravel 12.x
- SQLite / MySQL / PostgreSQL

### Langkah Instalasi

1. **Clone atau sudah ada project Laravel**
   ```bash
   cd /Users/macbook/Dashboard-Laravel
   ```

2. **Install Dependencies** (jika belum)
   ```bash
   composer install
   ```

3. **Setup Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi Database di `.env`**
   ```env
   DB_CONNECTION=sqlite
   # Atau gunakan MySQL:
   # DB_CONNECTION=mysql
   # DB_HOST=127.0.0.1
   # DB_PORT=3306
   # DB_DATABASE=rs_puri_asih
   # DB_USERNAME=root
   # DB_PASSWORD=
   ```

5. **Buat Database File (untuk SQLite)**
   ```bash
   touch database/database.sqlite
   ```

6. **Jalankan Migration & Seeder**
   ```bash
   php artisan migrate:fresh --seed
   ```
   
   Ini akan:
   - Membuat tabel `polis` dengan 8 poli default
   - Membuat tabel `kunjungan_pasiens`
   - Mengisi data dummy untuk 7 hari terakhir (5-25 pasien per poli per hari)

7. **Jalankan Development Server**
   ```bash
   php artisan serve
   ```

8. **Akses Dashboard**
   ```
   http://127.0.0.1:8000
   ```

## 📡 API Endpoints

### Dashboard APIs

| Method | Endpoint | Deskripsi |
|--------|----------|-----------|
| GET | `/` | Tampilkan dashboard utama |
| GET | `/api/dashboard/statistics` | Data statistik (total hari ini, kemarin, dll) |
| GET | `/api/dashboard/poli-comparison` | Perbandingan kunjungan per poli |
| GET | `/api/dashboard/trend` | Trend kunjungan 7 hari terakhir |
| GET | `/api/dashboard/detail-table` | Detail tabel kunjungan per poli |
| GET | `/api/dashboard/data` | Semua data dashboard (single request) |

### Contoh Response API

#### GET `/api/dashboard/statistics`
```json
{
  "success": true,
  "data": {
    "total_today": 125,
    "total_yesterday": 118,
    "difference": 7,
    "percentage_change": 5.93,
    "busiest_poli": {
      "name": "Poli Umum",
      "count": 23
    },
    "yesterday_date": "09 Oct 2025"
  }
}
```

#### GET `/api/dashboard/poli-comparison`
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "nama_poli": "Poli Umum",
      "kode_poli": "POL-001",
      "today": 23,
      "yesterday": 18,
      "difference": 5,
      "percentage_change": 27.78
    }
    // ... poli lainnya
  ]
}
```

## 🎯 Fitur Business Logic

### 1. Perbandingan Hari Ini vs Kemarin
- Menghitung selisih kunjungan
- Menghitung persentase perubahan
- Visual indicator (naik/turun/sama)

### 2. Poli Tersibuk
- Query optimized dengan groupBy dan aggregate
- Menampilkan poli dengan kunjungan terbanyak hari ini

### 3. Trend Analysis
- Data 7 hari terakhir
- Line chart untuk visualisasi trend
- Mudah melihat pattern kunjungan

### 4. Real-time Updates
- Auto refresh setiap 5 menit
- Manual refresh button
- Loading states untuk better UX

## 🔧 Customization

### Menambah Poli Baru
Edit `database/seeders/PoliSeeder.php`:
```php
[
    'nama_poli' => 'Poli Baru',
    'kode_poli' => 'POL-009',
    'deskripsi' => 'Deskripsi poli baru',
    'is_active' => true,
],
```

### Mengubah Periode Data
Edit `database/seeders/KunjunganPasienSeeder.php`:
```php
// Ubah dari 7 hari ke periode lain
for ($i = 6; $i >= 0; $i--) { // 7 hari
    // ...
}
```

### Mengubah Range Jumlah Pasien
```php
$jumlahKunjungan = rand(5, 25); // Ubah min-max sesuai kebutuhan
```

## 📊 Cara Menambah Data Pasien Baru

### Via Laravel Tinker
```bash
php artisan tinker
```

```php
use App\Models\KunjunganPasien;
use Carbon\Carbon;

KunjunganPasien::create([
    'poli_id' => 1,
    'no_rm' => 'RM000123',
    'nama_pasien' => 'John Doe',
    'jenis_kunjungan' => 'baru',
    'tanggal_kunjungan' => Carbon::today(),
    'waktu_kunjungan' => Carbon::now(),
    'keluhan' => 'Demam dan batuk',
    'status' => 'menunggu',
]);
```

### Via API (Tambahkan Controller Method)
Anda bisa menambahkan method di `DashboardController.php`:
```php
public function store(Request $request)
{
    $validated = $request->validate([
        'poli_id' => 'required|exists:polis,id',
        'nama_pasien' => 'required|string',
        'jenis_kunjungan' => 'required|in:baru,kontrol',
        'tanggal_kunjungan' => 'required|date',
        // ... validasi lainnya
    ]);

    $kunjungan = KunjunganPasien::create($validated);
    
    return response()->json([
        'success' => true,
        'data' => $kunjungan
    ]);
}
```

## 🛡️ Security Best Practices

### ✅ Yang Sudah Diimplementasi:
- CSRF token protection
- SQL Injection prevention (Eloquent ORM)
- XSS protection (Blade escaping)
- Database foreign key constraints
- Input validation ready (tinggal tambah di controller)

### 📝 Rekomendasi Tambahan:
- Implementasi authentication (Laravel Sanctum/Breeze)
- Rate limiting untuk API endpoints
- Input validation yang ketat
- Logging untuk audit trail
- Backup database berkala

## 🎨 Teknologi Stack

- **Backend**: Laravel 12.x
- **Frontend**: Blade Templates + Vanilla JavaScript
- **Styling**: Tailwind CSS (CDN)
- **Charts**: Chart.js 4.4.0
- **Icons**: Font Awesome 6.4.0
- **Fonts**: Google Fonts (Inter)
- **Database**: SQLite (default) / MySQL / PostgreSQL

## 📱 Browser Support

- Chrome/Edge (latest)
- Firefox (latest)
- Safari (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## 🐛 Troubleshooting

### Error: "No application encryption key has been specified"
```bash
php artisan key:generate
```

### Error: Migration failed
```bash
php artisan migrate:fresh --seed
```

### Dashboard tidak menampilkan data
1. Cek apakah seeder sudah dijalankan
2. Cek browser console untuk error
3. Test API endpoint: `curl http://127.0.0.1:8000/api/dashboard/statistics`

### Chart tidak muncul
- Pastikan internet connection aktif (Chart.js dari CDN)
- Cek browser console untuk JavaScript errors

## 📈 Future Enhancements

### Fitur yang Bisa Ditambahkan:
- [ ] Authentication & Authorization
- [ ] User management (Admin, Dokter, Petugas)
- [ ] Form input kunjungan pasien
- [ ] Detail profil pasien
- [ ] History kunjungan pasien
- [ ] Laporan bulanan/tahunan
- [ ] Export PDF
- [ ] Notifikasi real-time (WebSocket)
- [ ] Filter & Search advanced
- [ ] Dark mode
- [ ] Multi-language support
- [ ] Integration dengan sistem EMR
- [ ] Mobile app (React Native/Flutter)

## 👨‍💻 Development Notes

### Models
- `Poli`: Model untuk data poliklinik
- `KunjunganPasien`: Model untuk data kunjungan pasien

### Controllers
- `DashboardController`: Main controller untuk dashboard & API endpoints

### Views
- `resources/views/dashboard/index.blade.php`: Main dashboard view

### Routes
- `routes/web.php`: Web & API routes

## 📄 License

Developed for RS Puri Asih - 2025

## 💡 Support

Untuk bantuan atau pertanyaan, silakan hubungi tim development.

---

**Developed with ❤️ by Full Stack Developer Team**

*Last Updated: October 10, 2025*



