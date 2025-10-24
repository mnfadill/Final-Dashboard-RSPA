# 🏥 Dashboard RS Puri Asih - Perbandingan Pasien

Dashboard monitoring untuk perbandingan kunjungan pasien hari ini vs minggu kemarin (hari yang sama) di Rumah Sakit Puri Asih.

## 🎯 Fokus Utama

Sistem ini dirancang khusus untuk **perbandingan pasien harian** dengan fitur:

- ✅ **Perbandingan Hari Ini vs Minggu Lalu** - Data kunjungan pasien hari ini dibandingkan dengan hari yang sama di minggu lalu
- ✅ **Perbandingan Per Poli** - Analisis detail kunjungan per poliklinik
- ✅ **Trend 7 Hari** - Grafik tren kunjungan harian
- ✅ **Export CSV** - Export data untuk analisis lebih lanjut
- ✅ **Responsive Design** - Mobile, tablet, desktop friendly

## 🚀 Quick Start

### 1. Install Dependencies
```bash
composer install
```

### 2. Setup Environment
```bash
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
```

### 3. Start Server
```bash
php artisan serve
```

### 4. Akses Dashboard
```
http://localhost:8000
```

## 📊 Fitur Dashboard

### Statistik Cards
- **Total Pasien Hari Ini** - Dengan perbandingan minggu lalu
- **Poli Tersibuk** - Poli dengan kunjungan terbanyak hari ini
- **Pasien Baru & Kontrol** - Breakdown jenis kunjungan
- **Total Bulan Ini** - Akumulasi kunjungan bulanan

### Charts & Visualisasi
- **Perbandingan Per Poli** - Bar chart hari ini vs minggu lalu
- **Trend Kunjungan** - Line chart 7 hari terakhir

### Tabel Detail
- **Perbandingan Per Poli** - Tabel lengkap dengan persentase perubahan
- **Export CSV** - Download data untuk analisis

## 🗄️ Database Schema

### Tabel Utama
- `polis` - Data poliklinik
- `kunjungan_pasiens` - Data kunjungan pasien

### Key Fields untuk Perbandingan
- `tanggal_kunjungan` - Tanggal kunjungan (indexed)
- `poli_id` - ID poliklinik (foreign key)
- `jenis_kunjungan` - 'baru' atau 'kontrol'

## 🔧 Optimasi Query

### Database Indexes
```sql
-- Optimized indexes untuk perbandingan
INDEX idx_tanggal_kunjungan (tanggal_kunjungan)
INDEX idx_poli_tanggal (poli_id, tanggal_kunjungan)
```

### Query Optimization
- Single query dengan `groupBy` untuk efisiensi
- Server-side rendering (no AJAX overhead)
- Caching untuk performa optimal

## 📱 Responsive Design

### Breakpoints
- **Mobile**: < 640px (2 kolom cards)
- **Tablet**: 640-1024px (2 kolom cards)
- **Desktop**: 1024px+ (4 kolom cards)

### Mobile Features
- Touch-friendly navigation
- Compact clock widget
- Slide-out menu
- Optimized table scrolling

## 🎨 Design System

### Medical Blue Theme
- Primary: #0284c7 (Sky Blue)
- Secondary: #0369a1 (Dark Sky)
- Accent: #06b6d4 (Cyan)

### Components
- Glass morphism cards
- Gradient backgrounds
- Interactive charts (Chart.js)
- Custom logo integration

## 📈 Performance

- **Load Time**: < 1 detik
- **Database**: SQLite dengan 3,475 records
- **Queries**: Optimized dengan indexes
- **Frontend**: Server-side rendering

## 🔐 Security

- CSRF protection
- SQL injection prevention
- XSS protection
- Input validation

## 📝 API Endpoints

### Essential APIs
```
POST /api/dashboard/refresh - Refresh data
GET /api/dashboard/export-csv - Export CSV
GET /api/dashboard/laporan-bulanan - Monthly report
GET /api/dashboard/export-pasien-bulanan - Export monthly data
```

## 🚀 Deployment

### Production Ready
```bash
# Optimize for production
php artisan optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Environment Variables
```env
APP_ENV=production
APP_DEBUG=false
DB_CONNECTION=sqlite
```

## 📊 Data Sample

### Poli Available
- Poli Umum
- Poli Gigi
- Poli Anak
- Poli Mata
- Poli Jantung
- Poli Kulit
- Poli Penyakit Dalam
- Poli Bedah

### Sample Data
- 3,475 records kunjungan pasien
- Data Oktober 2025
- Realistic patient names and visits

## 🛠️ Tech Stack

- **Backend**: Laravel 11.x, PHP 8.2+
- **Database**: SQLite
- **Frontend**: Blade Templates, Tailwind CSS, Chart.js
- **Icons**: Font Awesome 6.x

## 📞 Support

Dashboard ini dibuat khusus untuk RS Puri Asih dengan fokus pada perbandingan kunjungan pasien harian.

---

**Status**: ✅ Production Ready  
**Version**: v1.0.0  
**Last Updated**: 17 Oktober 2025