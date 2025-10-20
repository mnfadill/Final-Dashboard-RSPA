# 🏥 Dashboard Monitoring Pasien RS Puri Asih

<div align="center">

![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![Chart.js](https://img.shields.io/badge/Chart.js-4.x-FF6384?style=for-the-badge&logo=chart.js&logoColor=white)
![SQLite](https://img.shields.io/badge/SQLite-3.x-003B57?style=for-the-badge&logo=sqlite&logoColor=white)

**Dashboard monitoring data kunjungan pasien real-time dengan desain modern, responsif, dan profesional untuk keperluan rumah sakit.**

[Features](#-features) • [Demo](#-demo-preview) • [Installation](#-installation) • [Usage](#-usage) • [Documentation](#-documentation)

</div>

---

## 📋 Deskripsi Project

Dashboard Monitoring Pasien RS Puri Asih adalah aplikasi web berbasis Laravel yang dirancang khusus untuk memantau dan menganalisis data kunjungan pasien di rumah sakit. Aplikasi ini menampilkan statistik real-time, perbandingan data historis, visualisasi grafik interaktif, dan laporan bulanan yang dapat diekspor.

### 🎯 Tujuan Utama

- **Monitoring Real-time**: Memantau jumlah kunjungan pasien hari ini
- **Analisis Perbandingan**: Membandingkan data dengan minggu/bulan sebelumnya
- **Visualisasi Data**: Grafik interaktif untuk trend analysis
- **Laporan Lengkap**: Export data bulanan ke format CSV
- **Responsive Design**: Akses optimal dari desktop, tablet, dan mobile

---

## ✨ Features

### 🏠 Dashboard Utama

- **📊 Statistik Hari Ini**
  - Total pasien hari ini dengan perbandingan minggu lalu
  - Poli tersibuk dengan jumlah kunjungan
  - Pasien baru vs pasien kontrol
  - Total kunjungan bulan berjalan

- **📈 Grafik Interaktif**
  - Trend kunjungan 7 hari terakhir (Line Chart)
  - Perbandingan per-poli hari ini vs minggu lalu (Bar Chart)
  - Visualisasi dengan Chart.js yang responsive

- **📑 Tabel Detail**
  - Daftar kunjungan per-poli dengan perbandingan
  - Persentase perubahan otomatis
  - Sorting dan filtering data

### 📊 Laporan Bulanan

- **Data Lengkap**
  - Statistik bulanan per-poli
  - Total kunjungan berdasarkan jenis (baru/kontrol)
  - Filter berdasarkan bulan dan tahun
  
- **📥 Export CSV**
  - Download laporan dalam format CSV
  - Data terstruktur untuk analisis lanjutan
  - Compatible dengan Excel/Google Sheets

### 🎨 Design & UX

- **Modern Medical Theme**
  - Palette warna biru-putih profesional
  - Glass morphism effects
  - Gradient backgrounds
  - Smooth animations

- **📱 Fully Responsive**
  - Mobile-first approach
  - Adaptive layouts (1, 2, 4 columns)
  - Fluid typography
  - Touch-friendly interface

- **🏆 Logo Custom**
  - Logo RS Puri Asih terintegrasi
  - Responsive sizing (3 breakpoints)
  - Auto fallback system
  - Professional styling

### ⚡ Performance

- **Database Optimization**
  - Indexed queries untuk performa maksimal
  - Efficient data aggregation
  - No N+1 query problems
  
- **Fast Loading**
  - Server-side rendering
  - Optimized assets
  - Minimal JavaScript overhead

---

## 🛠️ Tech Stack

### Backend
- **Laravel 11.x** - PHP Framework
- **PHP 8.2+** - Programming Language
- **SQLite** - Database (lightweight & portable)

### Frontend
- **Blade Templates** - Laravel templating engine
- **Tailwind CSS 3.x** - Utility-first CSS framework
- **Chart.js 4.x** - Interactive charts
- **Font Awesome 6.x** - Icons
- **Google Fonts (Inter)** - Typography

### Development Tools
- **Composer** - PHP dependency manager
- **NPM** - JavaScript package manager
- **Vite** - Frontend build tool
- **Laravel Artisan** - CLI tool

---

## 📦 Installation

### Prerequisites

Pastikan sistem Anda sudah memiliki:

- PHP 8.2 atau lebih tinggi
- Composer
- Node.js & NPM (untuk asset compilation)
- Git

### Step 1: Clone Repository

```bash
git clone https://github.com/yourusername/dashboard-laravel.git
cd dashboard-laravel
```

### Step 2: Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install
```

### Step 3: Environment Setup

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### Step 4: Database Setup

```bash
# Create SQLite database (already included)
touch database/database.sqlite

# Run migrations
php artisan migrate

# Seed dummy data
php artisan db:seed
```

**Optional:** Untuk data bulanan lengkap (3,475 records):

```bash
php artisan db:seed --class=KunjunganPasienBulananSeeder
```

### Step 5: Build Assets

```bash
# Development
npm run dev

# Production
npm run build
```

### Step 6: Start Server

```bash
php artisan serve
```

Aplikasi akan berjalan di: **http://localhost:8000**

---

## 🚀 Usage

### Akses Dashboard

1. **Start Development Server**
   ```bash
   php artisan serve
   ```

2. **Open Browser**
   ```
   http://localhost:8000/dashboard
   ```

3. **Navigate Menu**
   - **Dashboard**: Monitoring real-time dan statistik
   - **Laporan Bulanan**: Data bulanan dan export CSV

### Hard Refresh (Jika diperlukan)

- **Mac**: `Cmd + Shift + R`
- **Windows/Linux**: `Ctrl + Shift + R`

### Database Management

```bash
# Clear cache
php artisan optimize:clear

# Reset database (warning: deletes all data)
php artisan migrate:fresh --seed

# Backup database
cp database/database.sqlite database/backup.sqlite
```

---

## 📱 Demo Preview

### Desktop View
```
┌─────────────────────────────────────────────────────┐
│  [Logo]  RS Puri Asih                    🕐 13:45   │
│          Dashboard Monitoring 2025                   │
├─────────────────────────────────────────────────────┤
│  ┌─────────┐ ┌─────────┐ ┌─────────┐ ┌─────────┐  │
│  │  Total  │ │  Poli   │ │ Pasien  │ │ Pasien  │  │
│  │  Pasien │ │ Tersibuk│ │  Baru   │ │ Kontrol │  │
│  │   145   │ │  Umum   │ │   89    │ │   56    │  │
│  └─────────┘ └─────────┘ └─────────┘ └─────────┘  │
│                                                      │
│  ┌─────────────────────┐ ┌─────────────────────┐   │
│  │  Trend 7 Hari       │ │  Perbandingan Poli  │   │
│  │  [Line Chart]       │ │  [Bar Chart]        │   │
│  └─────────────────────┘ └─────────────────────┘   │
│                                                      │
│  ┌──────────────────────────────────────────────┐  │
│  │  Tabel Kunjungan Per-Poli                    │  │
│  │  [Detailed Table]                            │  │
│  └──────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────┘
```

### Mobile View
```
┌──────────────────┐
│ [Logo] RS Puri   │
│        Dashboard  │
├──────────────────┤
│ ┌──────┐┌──────┐ │
│ │Total ││Poli  │ │
│ │ 145  ││Umum  │ │
│ └──────┘└──────┘ │
│ ┌──────┐┌──────┐ │
│ │Baru  ││Kontr │ │
│ │  89  ││ 56   │ │
│ └──────┘└──────┘ │
│                  │
│ [Grafik Trend]   │
│                  │
│ [Tabel Data]     │
└──────────────────┘
```

---

## 📊 Database Schema

### Tabel: `polis`

| Field | Type | Description |
|-------|------|-------------|
| id | integer | Primary key |
| nama_poli | string | Nama poli/unit |
| kode_poli | string | Kode unik poli |
| is_active | boolean | Status aktif |

### Tabel: `kunjungan_pasiens`

| Field | Type | Description |
|-------|------|-------------|
| id | integer | Primary key |
| poli_id | integer | Foreign key to polis |
| tanggal_kunjungan | datetime | Tanggal kunjungan |
| jenis_kunjungan | enum | 'baru' or 'kontrol' |

**Indexes:**
- `tanggal_kunjungan` (for date queries)
- `poli_id` (for poli filtering)
- `jenis_kunjungan` (for type filtering)
- Composite: `(tanggal_kunjungan, poli_id)`
- Composite: `(tanggal_kunjungan, jenis_kunjungan)`

---

## 🎨 Customization

### Logo

**Ganti logo custom:**

1. Siapkan logo (PNG/JPEG, 512x512 px recommended)
2. Upload ke: `public/images/puri-asih.jpeg`
3. Clear cache: `php artisan optimize:clear`
4. Refresh browser

**Logo features:**
- ✅ Responsive (3 breakpoints: mobile, tablet, desktop)
- ✅ Auto fallback (icon hospital jika error)
- ✅ White container dengan border & shadow
- ✅ Object-cover untuk maintain aspect ratio

Lihat: [public/images/README_LOGO.md](public/images/README_LOGO.md)

### Theme Colors

Edit: `resources/views/dashboard/index.blade.php`

```css
:root {
    --medical-primary: #0284c7;    /* Sky Blue */
    --medical-secondary: #0369a1;  /* Dark Sky */
    --medical-accent: #06b6d4;     /* Cyan */
    --medical-light: #f0f9ff;      /* Sky Light */
}
```

### Card Layout

Ubah grid columns di mobile:

```html
<!-- 2 columns di mobile -->
<div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-3">

<!-- 1 column di mobile -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
```

---

## 📁 Project Structure

```
Dashboard-Laravel/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── DashboardController.php    # Main controller
│   └── Models/
│       ├── KunjunganPasien.php            # Patient visit model
│       └── Poli.php                        # Poli/unit model
├── resources/
│   └── views/
│       └── dashboard/
│           ├── index.blade.php             # Main dashboard
│           └── laporan-bulanan.blade.php   # Monthly report
├── public/
│   ├── images/
│   │   ├── puri-asih.jpeg                  # Custom logo
│   │   └── README_LOGO.md                  # Logo documentation
│   └── index.php
├── database/
│   ├── migrations/
│   │   ├── 2025_10_10_014113_create_polis_table.php
│   │   ├── 2025_10_10_014115_create_kunjungan_pasiens_table.php
│   │   └── 2025_10_17_101258_add_indexes_to_kunjungan_pasiens_table.php
│   ├── seeders/
│   │   ├── PoliSeeder.php
│   │   ├── KunjunganPasienSeeder.php
│   │   └── KunjunganPasienBulananSeeder.php
│   └── database.sqlite                     # SQLite database
├── routes/
│   └── web.php                             # Route definitions
├── composer.json
├── package.json
├── vite.config.js
└── README.md                               # This file
```

---

## 🔧 Configuration

### Environment Variables

Key configurations in `.env`:

```env
APP_NAME="Dashboard RS Puri Asih"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database/database.sqlite
```

### Vite Configuration

Assets configuration in `vite.config.js`:

```javascript
export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
});
```

---

## 📚 Documentation

### Additional Docs

- **[LOGO_TERINTEGRASI.md](LOGO_TERINTEGRASI.md)** - Dokumentasi lengkap logo system
- **[LOGO_READY.txt](LOGO_READY.txt)** - Quick guide logo
- **[START_DASHBOARD.txt](START_DASHBOARD.txt)** - Cara start dashboard
- **[public/images/README_LOGO.md](public/images/README_LOGO.md)** - Logo technical specs

### API Endpoints (Optional)

Jika menggunakan API untuk AJAX calls:

```php
GET  /api/dashboard/data              # Dashboard statistics
GET  /api/dashboard/poli-comparison   # Poli comparison data
GET  /api/dashboard/trend             # 7-day trend data
GET  /laporan-bulanan/{month}/{year}  # Monthly report
GET  /export-csv                      # Export CSV
```

---

## 🐛 Troubleshooting

### Data tidak muncul

```bash
# Clear all cache
php artisan optimize:clear

# Hard refresh browser
Cmd+Shift+R (Mac) atau Ctrl+Shift+R (Windows)
```

### Logo tidak tampil

```bash
# Check file exists
ls -la public/images/puri-asih.jpeg

# Set proper permissions
chmod 644 public/images/puri-asih.jpeg

# Clear cache
php artisan view:clear
```

### Database error

```bash
# Reset database
php artisan migrate:fresh --seed

# Check SQLite path in .env
DB_DATABASE=/full/path/to/database.sqlite
```

### Assets not loading

```bash
# Rebuild assets
npm run build

# Clear browser cache
Hard refresh: Cmd+Shift+R
```

---

## 🎯 Performance Optimization

### Database

- ✅ Indexed columns untuk query cepat
- ✅ Efficient aggregation queries
- ✅ No N+1 problems
- ✅ Server-side data processing

### Frontend

- ✅ Minimal JavaScript overhead
- ✅ Optimized image loading
- ✅ Lazy loading untuk charts
- ✅ Responsive images

### Caching (Optional)

```php
// Enable cache for heavy queries
$data = Cache::remember('dashboard_stats', 300, function () {
    return KunjunganPasien::getStatistics();
});
```

---

## 🔐 Security Features

- ✅ Laravel CSRF protection
- ✅ SQL injection prevention (Eloquent ORM)
- ✅ XSS protection (Blade templating)
- ✅ Secure session management
- ✅ Environment variable protection

---

## 🚀 Deployment

### Production Checklist

```bash
# 1. Set environment to production
APP_ENV=production
APP_DEBUG=false

# 2. Optimize autoloader
composer install --optimize-autoloader --no-dev

# 3. Cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 4. Build assets
npm run build

# 5. Set proper permissions
chmod -R 755 storage bootstrap/cache
```

### Server Requirements

- PHP >= 8.2
- SQLite3 PHP Extension
- Ctype PHP Extension
- cURL PHP Extension
- DOM PHP Extension
- Fileinfo PHP Extension
- Filter PHP Extension
- Hash PHP Extension
- Mbstring PHP Extension
- OpenSSL PHP Extension
- PCRE PHP Extension
- PDO PHP Extension
- Session PHP Extension
- Tokenizer PHP Extension
- XML PHP Extension

---

## 📈 Future Enhancements

### Planned Features

- [ ] User authentication & authorization
- [ ] Multi-role access (admin, staff, viewer)
- [ ] Real-time notifications
- [ ] Advanced filtering & search
- [ ] Data export to PDF
- [ ] Email reporting automation
- [ ] API integration dengan sistem HIS
- [ ] Dark mode toggle
- [ ] Multi-language support (ID/EN)

---

## 🤝 Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Open Pull Request

---

## 📄 License

This project is proprietary software developed for **RS Puri Asih**.

All rights reserved © 2025 RS Puri Asih

---

## 👨‍💻 Developer

Developed with ❤️ by **RS Puri Asih Development Team**

### Tech Lead
- **Role**: Full Stack Developer, SEO Specialist, UI/UX Designer, Security Expert
- **Focus**: Professional, clean, production-ready code

---

## 📞 Support

Untuk pertanyaan, bug report, atau feature request:

- **Email**: support@rs-puri-asih.com
- **Phone**: (021) 1234-5678
- **Address**: Jl. Kesehatan No. 123, Jakarta

---

## 🌟 Acknowledgments

- **Laravel Framework** - https://laravel.com
- **Tailwind CSS** - https://tailwindcss.com
- **Chart.js** - https://www.chartjs.org
- **Font Awesome** - https://fontawesome.com
- **Google Fonts** - https://fonts.google.com

---

<div align="center">

**⭐ Star this repo if you find it helpful!**

Made with ❤️ for RS Puri Asih

[⬆ Back to Top](#-dashboard-monitoring-pasien-rs-puri-asih)

</div>

