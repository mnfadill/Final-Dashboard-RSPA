# 🎨 Panduan Menambah Card Baru di Dashboard

**Untuk Pemula - Step by Step** ⭐

---

## 🎯 Tujuan
Menambahkan card statistik baru di dashboard, misalnya:
- Total Pasien Bulan Ini
- Pasien BPJS vs Umum
- Rata-rata Kunjungan Per Hari
- Pasien Baru vs Kontrol
- Dan lainnya

---

## 📚 Ada 2 Cara:

### 🟢 CARA 1: Mudah (Tanpa Coding Backend)
**Cocok untuk pemula, hanya edit HTML + JavaScript**

### 🔵 CARA 2: Advanced (Dengan Backend Logic)
**Untuk fitur lebih kompleks, perlu edit Controller + API**

---

# 🟢 CARA 1: MUDAH - Copy Paste Card

## Contoh: Menambah Card "Total Pasien Bulan Ini"

### Step 1: Buka File View

Buka file: **`resources/views/dashboard/index.blade.php`**

### Step 2: Cari Bagian Cards (Line 114-215)

Cari kode seperti ini:
```html
<!-- Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
```

### Step 3: Tambahkan Card Baru

**SEBELUM** tag penutup `</div>` dari grid, tambahkan:

```html
<!-- Card: Total Pasien Bulan Ini (CARD BARU) -->
<div class="bg-gradient-to-br from-teal-500 to-teal-600 rounded-xl shadow-lg p-6 text-white card-hover fade-in">
    <div class="flex justify-between items-start mb-4">
        <div>
            <p class="text-teal-100 text-sm font-medium">Total Pasien Bulan Ini</p>
            <h3 class="text-4xl font-bold mt-2" id="totalMonthly">
                <span class="loading-skeleton inline-block w-20 h-10 rounded"></span>
            </h3>
        </div>
        <div class="bg-white bg-opacity-20 p-3 rounded-lg">
            <i class="fas fa-calendar-month text-2xl"></i>
        </div>
    </div>
    <div class="text-sm text-teal-100" id="monthlyInfo">
        <i class="far fa-calendar mr-1"></i>
        <span id="currentMonth">Loading...</span>
    </div>
</div>
```

### Step 4: Ubah Grid Layout (Opsional)

Kalau mau card di baris baru, ubah dari:
```html
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
```

Menjadi:
```html
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
```

Atau buat grid baru untuk baris kedua:
```html
<!-- Baris 1 - Card Utama -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
    <!-- 4 card yang sudah ada -->
</div>

<!-- Baris 2 - Card Tambahan -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
    <!-- Card baru di sini -->
</div>
```

### Step 5: Tambah JavaScript untuk Update Data

Cari fungsi `updateStatistics` (sekitar line 318), tambahkan:

```javascript
// Update statistik cards
function updateStatistics(data) {
    document.getElementById('totalToday').textContent = data.total_today;
    document.getElementById('totalYesterday').textContent = data.total_yesterday;
    document.getElementById('yesterdayDate').textContent = data.yesterday_date;
    
    // ... kode yang sudah ada ...
    
    // ✨ TAMBAHAN BARU - Update card bulan ini
    if (data.total_monthly) {
        document.getElementById('totalMonthly').textContent = data.total_monthly;
        document.getElementById('currentMonth').textContent = data.current_month;
    }
}
```

### Step 6: Selesai! Refresh Browser ✅

Simpan file, lalu refresh browser (Ctrl+R atau Cmd+R).

---

## 🎨 Customize Warna Card

Ganti warna gradient:

| Warna | Class |
|-------|-------|
| **Biru** | `from-blue-500 to-blue-600` |
| **Ungu** | `from-purple-500 to-purple-600` |
| **Hijau** | `from-green-500 to-green-600` |
| **Orange** | `from-orange-500 to-orange-600` |
| **Merah** | `from-red-500 to-red-600` |
| **Pink** | `from-pink-500 to-pink-600` |
| **Teal** | `from-teal-500 to-teal-600` |
| **Indigo** | `from-indigo-500 to-indigo-600` |
| **Kuning** | `from-yellow-500 to-yellow-600` |
| **Abu-abu** | `from-gray-500 to-gray-600` |

---

## 🎯 Customize Icon

Ganti icon Font Awesome:

| Icon | Class |
|------|-------|
| 👥 Users | `fas fa-users` |
| 📅 Calendar | `fas fa-calendar` |
| 📊 Chart | `fas fa-chart-bar` |
| 🏥 Hospital | `fas fa-hospital` |
| 💊 Medicine | `fas fa-pills` |
| 🩺 Stethoscope | `fas fa-stethoscope` |
| 📋 Clipboard | `fas fa-clipboard-list` |
| 📈 Trending | `fas fa-chart-line` |
| ⏰ Clock | `fas fa-clock` |
| 💰 Money | `fas fa-money-bill-wave` |

Cari icon lainnya di: https://fontawesome.com/icons

---

# 🔵 CARA 2: ADVANCED - Dengan Backend Logic

## Contoh: Card "Total Pasien Bulan Ini" dengan Data Real

### Step 1: Tambah Method di Controller

Buka file: **`app/Http/Controllers/DashboardController.php`**

Tambahkan method baru:

```php
/**
 * API: Get statistik tambahan
 */
public function getAdditionalStatistics()
{
    // Total pasien bulan ini
    $totalMonthly = KunjunganPasien::whereMonth('tanggal_kunjungan', Carbon::now()->month)
        ->whereYear('tanggal_kunjungan', Carbon::now()->year)
        ->count();
    
    // Rata-rata kunjungan per hari bulan ini
    $daysInMonth = Carbon::now()->daysInMonth;
    $averageDaily = round($totalMonthly / $daysInMonth, 1);
    
    // Total pasien baru vs kontrol hari ini
    $pasienbaru = KunjunganPasien::today()
        ->where('jenis_kunjungan', 'baru')
        ->count();
    
    $pasienKontrol = KunjunganPasien::today()
        ->where('jenis_kunjungan', 'kontrol')
        ->count();
    
    return response()->json([
        'success' => true,
        'data' => [
            'total_monthly' => $totalMonthly,
            'average_daily' => $averageDaily,
            'current_month' => Carbon::now()->format('F Y'),
            'pasien_baru' => $pasienbaru,
            'pasien_kontrol' => $pasienKontrol,
        ]
    ]);
}
```

### Step 2: Tambah Route

Buka file: **`routes/web.php`**

Tambahkan di dalam group API:

```php
Route::prefix('api/dashboard')->group(function () {
    Route::get('/statistics', [DashboardController::class, 'getStatistics']);
    Route::get('/poli-comparison', [DashboardController::class, 'getPoliComparison']);
    Route::get('/trend', [DashboardController::class, 'getTrend']);
    Route::get('/detail-table', [DashboardController::class, 'getDetailTable']);
    Route::get('/data', [DashboardController::class, 'getDashboardData']);
    
    // ✨ ROUTE BARU
    Route::get('/additional-statistics', [DashboardController::class, 'getAdditionalStatistics']);
});
```

### Step 3: Update Method getDashboardData (Opsional)

Jika ingin data langsung tersedia saat load pertama, update method `getDashboardData`:

```php
public function getDashboardData()
{
    return response()->json([
        'success' => true,
        'data' => [
            'statistics' => $this->getStatistics()->getData()->data,
            'poli_comparison' => $this->getPoliComparison()->getData()->data,
            'trend' => $this->getTrend()->getData()->data,
            'additional_statistics' => $this->getAdditionalStatistics()->getData()->data, // BARU
        ]
    ]);
}
```

### Step 4: Update JavaScript di View

Tambahkan HTML card (sama seperti Cara 1), lalu update JavaScript:

```javascript
// Load semua data dashboard
async function loadDashboardData() {
    try {
        const response = await fetch('/api/dashboard/data');
        const result = await response.json();
        
        if (result.success) {
            dashboardData = result.data;
            updateStatistics(dashboardData.statistics);
            updatePoliComparison(dashboardData.poli_comparison);
            updateTrend(dashboardData.trend);
            updateAdditionalStatistics(dashboardData.additional_statistics); // BARU
            updateTable(dashboardData.poli_comparison);
        }
    } catch (error) {
        console.error('Error loading dashboard data:', error);
    }
}

// ✨ FUNCTION BARU untuk update card tambahan
function updateAdditionalStatistics(data) {
    // Update card bulan ini
    document.getElementById('totalMonthly').textContent = data.total_monthly;
    document.getElementById('currentMonth').textContent = data.current_month;
    
    // Update card lainnya jika ada
    if (document.getElementById('pasienbaru')) {
        document.getElementById('pasienbaru').textContent = data.pasien_baru;
    }
    if (document.getElementById('pasienKontrol')) {
        document.getElementById('pasienKontrol').textContent = data.pasien_kontrol;
    }
}
```

### Step 5: Test API

```bash
curl http://127.0.0.1:8000/api/dashboard/additional-statistics
```

### Step 6: Selesai! ✅

---

# 🎨 Ide-Ide Card untuk RS Puri Asih

## 📊 Statistik Umum

### 1. Total Pasien Minggu Ini
```html
<div class="bg-gradient-to-br from-cyan-500 to-cyan-600 rounded-xl shadow-lg p-6 text-white card-hover">
    <p class="text-cyan-100 text-sm">Total Pasien Minggu Ini</p>
    <h3 class="text-4xl font-bold mt-2" id="totalWeekly">-</h3>
    <div class="text-sm mt-3">
        <i class="fas fa-calendar-week mr-1"></i>
        <span id="weekRange">-</span>
    </div>
</div>
```

**Controller:**
```php
$totalWeekly = KunjunganPasien::whereBetween('tanggal_kunjungan', [
    Carbon::now()->startOfWeek(),
    Carbon::now()->endOfWeek()
])->count();
```

---

### 2. Pasien Baru vs Kontrol (Hari Ini)
```html
<div class="bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl shadow-lg p-6 text-white card-hover">
    <p class="text-indigo-100 text-sm">Pasien Baru vs Kontrol</p>
    <div class="flex justify-between mt-3">
        <div>
            <p class="text-xs text-indigo-200">Baru</p>
            <h3 class="text-3xl font-bold" id="pasienbaru">-</h3>
        </div>
        <div>
            <p class="text-xs text-indigo-200">Kontrol</p>
            <h3 class="text-3xl font-bold" id="pasienKontrol">-</h3>
        </div>
    </div>
</div>
```

---

### 3. Rata-rata Kunjungan Per Hari
```html
<div class="bg-gradient-to-br from-rose-500 to-rose-600 rounded-xl shadow-lg p-6 text-white card-hover">
    <p class="text-rose-100 text-sm">Rata-rata Kunjungan/Hari</p>
    <h3 class="text-4xl font-bold mt-2" id="averageDaily">-</h3>
    <div class="text-sm mt-3">
        <i class="fas fa-chart-line mr-1"></i>
        Bulan ini
    </div>
</div>
```

---

### 4. Pasien Menunggu (Real-time)
```html
<div class="bg-gradient-to-br from-amber-500 to-amber-600 rounded-xl shadow-lg p-6 text-white card-hover">
    <p class="text-amber-100 text-sm">Pasien Menunggu</p>
    <h3 class="text-4xl font-bold mt-2" id="waitingPatients">-</h3>
    <div class="text-sm mt-3">
        <i class="fas fa-clock mr-1"></i>
        Status: Menunggu
    </div>
</div>
```

**Controller:**
```php
$waitingPatients = KunjunganPasien::today()
    ->where('status', 'menunggu')
    ->count();
```

---

### 5. Pasien Selesai Hari Ini
```html
<div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl shadow-lg p-6 text-white card-hover">
    <p class="text-emerald-100 text-sm">Pasien Selesai</p>
    <h3 class="text-4xl font-bold mt-2" id="completedPatients">-</h3>
    <div class="text-sm mt-3">
        <i class="fas fa-check-circle mr-1"></i>
        Hari ini
    </div>
</div>
```

---

### 6. Poli Paling Sepi (Terendah)
```html
<div class="bg-gradient-to-br from-slate-500 to-slate-600 rounded-xl shadow-lg p-6 text-white card-hover">
    <p class="text-slate-100 text-sm">Poli Paling Sepi</p>
    <h3 class="text-2xl font-bold mt-2" id="quietestPoli">-</h3>
    <div class="text-sm mt-3" id="quietestPoliCount">
        - pasien hari ini
    </div>
</div>
```

---

## 💰 Statistik Keuangan (Jika Ada)

### 7. Total Pendapatan Hari Ini
```html
<div class="bg-gradient-to-br from-lime-500 to-lime-600 rounded-xl shadow-lg p-6 text-white card-hover">
    <p class="text-lime-100 text-sm">Pendapatan Hari Ini</p>
    <h3 class="text-3xl font-bold mt-2" id="todayRevenue">Rp -</h3>
    <div class="text-sm mt-3">
        <i class="fas fa-money-bill-wave mr-1"></i>
        <span id="revenueComparison">vs kemarin</span>
    </div>
</div>
```

---

### 8. Perbandingan BPJS vs Umum
```html
<div class="bg-gradient-to-br from-violet-500 to-violet-600 rounded-xl shadow-lg p-6 text-white card-hover">
    <p class="text-violet-100 text-sm">Cara Bayar</p>
    <div class="flex justify-between mt-3">
        <div>
            <p class="text-xs text-violet-200">BPJS</p>
            <h3 class="text-2xl font-bold" id="bpjsCount">-</h3>
        </div>
        <div>
            <p class="text-xs text-violet-200">Umum</p>
            <h3 class="text-2xl font-bold" id="umumCount">-</h3>
        </div>
    </div>
</div>
```

---

# 📝 Template Lengkap Card Baru

Copy paste template ini dan sesuaikan:

```html
<!-- Card: [NAMA CARD] -->
<div class="bg-gradient-to-br from-[WARNA]-500 to-[WARNA]-600 rounded-xl shadow-lg p-6 text-white card-hover fade-in">
    <div class="flex justify-between items-start mb-4">
        <div>
            <p class="text-[WARNA]-100 text-sm font-medium">[JUDUL CARD]</p>
            <h3 class="text-4xl font-bold mt-2" id="[ID_ELEMENT]">
                <span class="loading-skeleton inline-block w-20 h-10 rounded"></span>
            </h3>
        </div>
        <div class="bg-white bg-opacity-20 p-3 rounded-lg">
            <i class="fas fa-[ICON] text-2xl"></i>
        </div>
    </div>
    <div class="text-sm text-[WARNA]-100" id="[ID_INFO]">
        <i class="[ICON_CLASS] mr-1"></i>
        <span>[TEKS INFO]</span>
    </div>
</div>
```

**Ganti:**
- `[NAMA CARD]` → Nama card Anda
- `[WARNA]` → blue, purple, green, orange, dll
- `[JUDUL CARD]` → Judul yang ditampilkan
- `[ID_ELEMENT]` → ID unique untuk update data
- `[ICON]` → Icon dari Font Awesome
- `[TEKS INFO]` → Informasi tambahan

---

# 🎓 Tips untuk Pemula

### 1. Mulai dengan Copy Paste
Jangan takut copy paste card yang sudah ada, lalu ubah:
- Warna gradient
- Icon
- ID element
- Teks

### 2. Test Satu-satu
Tambah 1 card dulu, test, baru tambah berikutnya.

### 3. Gunakan Browser Console
Press F12, cek tab Console untuk lihat error JavaScript.

### 4. Backup Sebelum Edit
```bash
cp resources/views/dashboard/index.blade.php resources/views/dashboard/index.blade.php.backup
```

### 5. Gunakan Ctrl+Z
Jika ada yang error, tinggal undo (Ctrl+Z).

---

# 🐛 Troubleshooting

### Card Tidak Muncul?
- Cek apakah HTML benar (tutup semua tag)
- Refresh browser dengan Ctrl+Shift+R (hard refresh)
- Cek browser console untuk error

### Data Tidak Muncul?
- Cek apakah ID element benar
- Cek browser console
- Test API endpoint: `curl http://127.0.0.1:8000/api/dashboard/additional-statistics`

### Layout Berantakan?
- Cek grid columns
- Pastikan div tertutup dengan benar
- Coba resize browser window

---

# 🚀 Next Steps

Setelah mahir menambah card, coba:
1. Tambah chart baru
2. Tambah tabel baru
3. Tambah filter data
4. Tambah animasi custom
5. Tambah export PDF

---

# 💡 Butuh Bantuan?

Jika stuck atau butuh contoh spesifik, beritahu saya card apa yang ingin ditambahkan, misalnya:
- "Saya ingin card untuk track pasien rawat inap"
- "Saya ingin card untuk jadwal dokter hari ini"
- "Saya ingin card untuk stok obat menipis"

Dan saya akan buatkan **kode lengkap siap pakai**! 🎉

---

**Selamat Belajar! 📚✨**

*Remember: Practice makes perfect! Jangan takut coba-coba!*



