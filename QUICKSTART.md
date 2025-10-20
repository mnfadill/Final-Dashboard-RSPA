# ⚡ Quick Start Guide - Dashboard RS Puri Asih

Panduan cepat untuk menjalankan dashboard dalam **5 menit**!

---

## 🚀 Installation (5 Menit)

### 1️⃣ Clone & Install

```bash
# Clone repository
git clone https://github.com/yourusername/dashboard-laravel.git
cd dashboard-laravel

# Install dependencies
composer install
npm install
```

### 2️⃣ Setup Environment

```bash
# Copy .env
cp .env.example .env

# Generate key
php artisan key:generate

# Run migrations & seed
php artisan migrate --seed
```

### 3️⃣ Build & Start

```bash
# Build assets
npm run build

# Start server
php artisan serve
```

### 4️⃣ Open Dashboard

```
http://localhost:8000/dashboard
```

**✅ DONE! Dashboard siap digunakan!**

---

## 📱 Quick Access

### Menu Utama

- **Dashboard**: http://localhost:8000/dashboard
- **Laporan Bulanan**: http://localhost:8000/laporan-bulanan

### Hard Refresh (jika diperlukan)

- **Mac**: `Cmd + Shift + R`
- **Windows**: `Ctrl + Shift + R`

---

## 🎨 Ganti Logo (2 Menit)

### Step 1: Siapkan Logo
- Format: PNG atau JPEG
- Ukuran: 512x512 px (recommended)
- Background: Transparent (recommended)

### Step 2: Upload
```bash
# Copy logo ke folder
cp /path/to/your-logo.png public/images/puri-asih.jpeg
```

### Step 3: Refresh
```bash
# Clear cache
php artisan optimize:clear

# Hard refresh browser
Cmd+Shift+R
```

**✅ Logo baru langsung muncul!**

---

## 🔧 Commands Penting

### Development

```bash
# Start server
php artisan serve

# Build assets (dev)
npm run dev

# Build assets (production)
npm run build

# Clear cache
php artisan optimize:clear
```

### Database

```bash
# Reset database
php artisan migrate:fresh --seed

# Seed dummy data bulanan (3,475 records)
php artisan db:seed --class=KunjunganPasienBulananSeeder

# Backup database
cp database/database.sqlite database/backup.sqlite
```

---

## 🐛 Troubleshooting

### Data tidak muncul?
```bash
php artisan optimize:clear
# Lalu hard refresh browser
```

### Logo tidak tampil?
```bash
# Check file
ls -la public/images/puri-asih.jpeg

# Clear cache
php artisan view:clear
```

### Assets error?
```bash
npm run build
# Hard refresh browser
```

---

## 📊 Data Dummy

### Seeder Tersedia

1. **PoliSeeder** - 8 poli/unit
2. **KunjunganPasienSeeder** - Data sample
3. **KunjunganPasienBulananSeeder** - 3,475 records untuk Oktober 2025

### Run Seeder

```bash
# All seeders
php artisan db:seed

# Specific seeder
php artisan db:seed --class=KunjunganPasienBulananSeeder
```

---

## 🎯 Next Steps

1. ✅ Dashboard sudah running
2. 📊 Explore fitur-fitur
3. 🎨 Customize logo (optional)
4. 🔧 Adjust theme colors (optional)
5. 📚 Baca [README.md](README.md) untuk detail lengkap

---

## 📞 Need Help?

Baca dokumentasi lengkap:
- **[README.md](README.md)** - Dokumentasi lengkap
- **[LOGO_TERINTEGRASI.md](LOGO_TERINTEGRASI.md)** - Logo system
- **[START_DASHBOARD.txt](START_DASHBOARD.txt)** - Start guide

---

**Status: ✅ Ready to Use!**

Dashboard RS Puri Asih siap digunakan dalam 5 menit! 🚀

