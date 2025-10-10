# 🔧 Contoh Modifikasi Database - RS Puri Asih

## Skenario: Menambah Fitur Lengkap untuk Sistem RS

### 1. Tambah Tabel Dokter

```bash
php artisan make:migration create_dokters_table
php artisan make:model Dokter
```

**Migration: `create_dokters_table.php`**
```php
public function up(): void
{
    Schema::create('dokters', function (Blueprint $table) {
        $table->id();
        $table->foreignId('poli_id')->constrained('polis')->onDelete('cascade');
        $table->string('nama_dokter');
        $table->string('nip')->unique();
        $table->string('spesialisasi')->nullable();
        $table->string('no_telepon', 15)->nullable();
        $table->string('email')->nullable();
        $table->enum('status', ['aktif', 'cuti', 'non-aktif'])->default('aktif');
        $table->text('jadwal_praktek')->nullable(); // JSON format
        $table->timestamps();
        
        $table->index('poli_id');
        $table->index('status');
    });
}
```

**Model: `app/Models/Dokter.php`**
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dokter extends Model
{
    protected $fillable = [
        'poli_id',
        'nama_dokter',
        'nip',
        'spesialisasi',
        'no_telepon',
        'email',
        'status',
        'jadwal_praktek',
    ];

    protected $casts = [
        'jadwal_praktek' => 'array',
    ];

    public function poli(): BelongsTo
    {
        return $this->belongsTo(Poli::class);
    }

    public function kunjunganPasiens(): HasMany
    {
        return $this->hasMany(KunjunganPasien::class);
    }

    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }
}
```

---

### 2. Tambah Kolom ke Kunjungan Pasien

```bash
php artisan make:migration enhance_kunjungan_pasiens_table
```

**Migration:**
```php
public function up(): void
{
    Schema::table('kunjungan_pasiens', function (Blueprint $table) {
        // Informasi Dokter
        $table->foreignId('dokter_id')->nullable()->after('poli_id')
              ->constrained('dokters')->onDelete('set null');
        
        // Informasi Pasien Lengkap
        $table->string('nik', 16)->nullable()->after('no_rm');
        $table->enum('jenis_kelamin', ['L', 'P'])->nullable()->after('nama_pasien');
        $table->date('tanggal_lahir')->nullable()->after('jenis_kelamin');
        $table->integer('umur')->nullable()->after('tanggal_lahir');
        $table->text('alamat')->nullable()->after('umur');
        $table->string('no_telepon', 15)->nullable()->after('alamat');
        
        // Informasi Kunjungan Tambahan
        $table->string('cara_bayar')->default('umum')->after('jenis_kunjungan'); // umum, BPJS, asuransi
        $table->string('no_kartu_bpjs')->nullable()->after('cara_bayar');
        $table->decimal('biaya_pemeriksaan', 10, 2)->nullable()->after('status');
        
        // Hasil Pemeriksaan
        $table->text('diagnosa')->nullable()->after('keluhan');
        $table->text('tindakan')->nullable()->after('diagnosa');
        $table->text('resep_obat')->nullable()->after('tindakan');
        $table->text('catatan_dokter')->nullable()->after('resep_obat');
        
        // Index untuk optimasi
        $table->index('dokter_id');
        $table->index('nik');
        $table->index('cara_bayar');
    });
}

public function down(): void
{
    Schema::table('kunjungan_pasiens', function (Blueprint $table) {
        $table->dropForeign(['dokter_id']);
        $table->dropColumn([
            'dokter_id', 'nik', 'jenis_kelamin', 'tanggal_lahir', 'umur',
            'alamat', 'no_telepon', 'cara_bayar', 'no_kartu_bpjs',
            'biaya_pemeriksaan', 'diagnosa', 'tindakan', 'resep_obat',
            'catatan_dokter'
        ]);
    });
}
```

---

### 3. Tambah Tabel Pasien (Master Data)

```bash
php artisan make:migration create_pasiens_table
php artisan make:model Pasien
```

**Migration:**
```php
public function up(): void
{
    Schema::create('pasiens', function (Blueprint $table) {
        $table->id();
        $table->string('no_rm')->unique();
        $table->string('nik', 16)->unique()->nullable();
        $table->string('nama_lengkap');
        $table->enum('jenis_kelamin', ['L', 'P']);
        $table->date('tanggal_lahir');
        $table->string('tempat_lahir')->nullable();
        $table->text('alamat');
        $table->string('no_telepon', 15)->nullable();
        $table->string('email')->nullable();
        $table->string('golongan_darah', 3)->nullable(); // A, B, AB, O
        $table->string('pekerjaan')->nullable();
        $table->string('nama_wali')->nullable(); // Untuk anak-anak
        $table->string('no_telepon_wali', 15)->nullable();
        $table->timestamps();
        
        $table->index('no_rm');
        $table->index('nik');
    });
}
```

**Model: `app/Models/Pasien.php`**
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Pasien extends Model
{
    protected $fillable = [
        'no_rm', 'nik', 'nama_lengkap', 'jenis_kelamin', 'tanggal_lahir',
        'tempat_lahir', 'alamat', 'no_telepon', 'email', 'golongan_darah',
        'pekerjaan', 'nama_wali', 'no_telepon_wali',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    public function kunjunganPasiens(): HasMany
    {
        return $this->hasMany(KunjunganPasien::class);
    }

    // Accessor: Hitung umur otomatis
    public function getUmurAttribute()
    {
        return Carbon::parse($this->tanggal_lahir)->age;
    }

    // Accessor: Format jenis kelamin
    public function getJenisKelaminTextAttribute()
    {
        return $this->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
    }
}
```

**Update `KunjunganPasien` model untuk relasi:**
```php
// Tambahkan ke app/Models/KunjunganPasien.php

public function pasien(): BelongsTo
{
    return $this->belongsTo(Pasien::class);
}

public function dokter(): BelongsTo
{
    return $this->belongsTo(Dokter::class);
}
```

---

### 4. Tambah Tabel Ruangan (Untuk Rawat Inap)

```bash
php artisan make:migration create_ruangans_table
php artisan make:model Ruangan
```

**Migration:**
```php
public function up(): void
{
    Schema::create('ruangans', function (Blueprint $table) {
        $table->id();
        $table->string('nama_ruangan');
        $table->string('kode_ruangan')->unique();
        $table->enum('kelas', ['VIP', 'Kelas 1', 'Kelas 2', 'Kelas 3', 'ICU', 'NICU'])->default('Kelas 3');
        $table->integer('kapasitas');
        $table->integer('terisi')->default(0);
        $table->decimal('tarif_per_hari', 10, 2);
        $table->text('fasilitas')->nullable();
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}
```

---

### 5. Tambah Tabel Obat (Apotek)

```bash
php artisan make:migration create_obats_table
php artisan make:model Obat
```

**Migration:**
```php
public function up(): void
{
    Schema::create('obats', function (Blueprint $table) {
        $table->id();
        $table->string('kode_obat')->unique();
        $table->string('nama_obat');
        $table->string('jenis_obat'); // tablet, sirup, kapsul, salep, dll
        $table->string('satuan')->default('strip'); // strip, botol, tube, dll
        $table->integer('stok')->default(0);
        $table->decimal('harga_beli', 10, 2);
        $table->decimal('harga_jual', 10, 2);
        $table->date('tanggal_kadaluarsa')->nullable();
        $table->text('deskripsi')->nullable();
        $table->boolean('is_active')->default(true);
        $table->timestamps();
        
        $table->index('kode_obat');
        $table->index('nama_obat');
    });
}
```

---

### 6. Update Seeders untuk Data Baru

**Dokter Seeder:**
```php
// database/seeders/DokterSeeder.php

public function run(): void
{
    $dokters = [
        ['poli_id' => 1, 'nama_dokter' => 'Dr. Ahmad Wijaya, Sp.PD', 'nip' => 'DOK001', 'spesialisasi' => 'Penyakit Dalam', 'status' => 'aktif'],
        ['poli_id' => 2, 'nama_dokter' => 'drg. Siti Nurhaliza', 'nip' => 'DOK002', 'spesialisasi' => 'Gigi', 'status' => 'aktif'],
        ['poli_id' => 3, 'nama_dokter' => 'Dr. Budi Santoso, Sp.A', 'nip' => 'DOK003', 'spesialisasi' => 'Anak', 'status' => 'aktif'],
        ['poli_id' => 4, 'nama_dokter' => 'Dr. Dewi Lestari, Sp.M', 'nip' => 'DOK004', 'spesialisasi' => 'Mata', 'status' => 'aktif'],
        ['poli_id' => 5, 'nama_dokter' => 'Dr. Rizki Pratama, Sp.JP', 'nip' => 'DOK005', 'spesialisasi' => 'Jantung', 'status' => 'aktif'],
    ];

    foreach ($dokters as $dokter) {
        Dokter::create($dokter);
    }
}
```

---

## 🔄 Cara Menjalankan Modifikasi

### Step by Step:

```bash
# 1. Buat semua migration yang dibutuhkan
php artisan make:migration create_dokters_table
php artisan make:migration create_pasiens_table
php artisan make:migration enhance_kunjungan_pasiens_table
# dst...

# 2. Edit file migration sesuai kebutuhan

# 3. Jalankan migration
php artisan migrate

# 4. Jika ada error, rollback dan perbaiki
php artisan migrate:rollback
# Perbaiki migration, lalu:
php artisan migrate

# 5. Update seeder jika perlu
php artisan make:seeder DokterSeeder
# Edit seeder, lalu:
php artisan db:seed --class=DokterSeeder

# 6. Atau reset semua dan seed ulang
php artisan migrate:fresh --seed
```

---

## 🎯 Best Practices

### 1. Selalu Buat Backup Sebelum Modifikasi
```bash
# Backup database SQLite
cp database/database.sqlite database/backup_$(date +%Y%m%d_%H%M%S).sqlite

# Backup database MySQL
mysqldump -u root -p rs_puri_asih > backup_$(date +%Y%m%d_%H%M%S).sql
```

### 2. Testing di Environment Development Dulu
```bash
# Gunakan database testing
php artisan migrate --database=testing
```

### 3. Gunakan Rollback untuk Keamanan
```php
// Selalu sediakan method down() di migration
public function down(): void
{
    Schema::dropIfExists('nama_tabel');
    // atau
    Schema::table('nama_tabel', function (Blueprint $table) {
        $table->dropColumn('nama_kolom');
    });
}
```

### 4. Dokumentasikan Perubahan
Setiap kali modifikasi database, update file `database_schema.sql` Anda.

---

## 💡 Tips Modifikasi Database

### Jika Menggunakan SQLite:
SQLite memiliki keterbatasan dalam ALTER TABLE. Workaround:
```php
// Untuk mengubah kolom di SQLite, harus:
// 1. Buat tabel baru
// 2. Copy data
// 3. Drop tabel lama
// 4. Rename tabel baru

// Atau gunakan package:
composer require doctrine/dbal

// Lalu bisa menggunakan ->change()
$table->string('no_rm', 50)->change();
```

### Jika Menggunakan MySQL:
Lebih fleksibel, bisa langsung ALTER TABLE.

---

## 📞 Butuh Contoh Lebih Spesifik?

Beritahu saya kebutuhan spesifik Anda, misalnya:
- "Saya ingin tambah tabel untuk rawat inap"
- "Saya ingin tambah kolom untuk BPJS"
- "Saya ingin tracking history perubahan data"
- "Saya ingin tambah tabel untuk manajemen obat"

Dan saya akan buatkan migration + model + seeder lengkap untuk Anda! 🚀



