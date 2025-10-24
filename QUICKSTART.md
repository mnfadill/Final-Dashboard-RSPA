# 🚀 Quick Start - Dashboard RS Puri Asih

Dashboard perbandingan kunjungan pasien hari ini vs minggu kemarin.

## ⚡ Setup Cepat (5 Menit)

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

### 4. Buka Dashboard
```
http://localhost:8000
```

## ✅ Selesai!

Dashboard siap digunakan dengan:
- ✅ Data 3,475 kunjungan pasien
- ✅ 8 poliklinik
- ✅ Perbandingan hari ini vs minggu lalu
- ✅ Export CSV
- ✅ Responsive design

## 🔧 Troubleshooting

### Data tidak muncul?
```bash
php artisan optimize:clear
php artisan migrate:fresh --seed
```

### Server tidak start?
```bash
php artisan serve --host=0.0.0.0 --port=8000
```

### Logo tidak tampil?
Check file: `public/images/puri-asih.jpeg`

## 📊 Fitur Utama

- **Perbandingan Harian** - Hari ini vs minggu lalu
- **Per Poli** - Breakdown per poliklinik
- **Trend 7 Hari** - Grafik kunjungan
- **Export CSV** - Download data
- **Mobile Ready** - Responsive design

## 🎯 Focus

Dashboard ini dirancang khusus untuk **perbandingan kunjungan pasien** dengan analisis yang cepat dan akurat.

---

**Ready to use!** 🎉