<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\KunjunganPasien;
use App\Models\Poli;
use Carbon\Carbon;
use Faker\Factory as Faker;

class KunjunganPasienBulananSeeder extends Seeder
{
    /**
     * Seed data kunjungan pasien untuk 1 bulan penuh (Oktober 2025)
     * Dengan variasi jumlah pasien per hari yang realistis
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $polis = Poli::all();
        
        if ($polis->isEmpty()) {
            $this->command->warn('Tidak ada data poli. Jalankan PoliSeeder terlebih dahulu.');
            return;
        }

        // Bulan Oktober 2025 (1 - 31 Oktober)
        $startDate = Carbon::create(2025, 10, 1);
        $endDate = Carbon::create(2025, 10, 31);
        
        $this->command->info('Generating data untuk bulan Oktober 2025...');
        $this->command->info('Dari: ' . $startDate->format('d M Y'));
        $this->command->info('Sampai: ' . $endDate->format('d M Y'));
        $this->command->newLine();

        $totalPasien = 0;
        $laporanHarian = [];

        // Loop untuk setiap hari di bulan Oktober
        for ($date = $startDate->copy(); $date <= $endDate; $date->addDay()) {
            $dayOfWeek = $date->dayOfWeek; // 0 = Minggu, 6 = Sabtu
            
            // Tentukan jumlah pasien per hari (realistis)
            // Senin-Jumat: 80-150 pasien
            // Sabtu: 50-80 pasien
            // Minggu: 30-50 pasien (tutup/sedikit)
            if ($dayOfWeek == 0) { // Minggu
                $totalHarian = rand(30, 50);
            } elseif ($dayOfWeek == 6) { // Sabtu
                $totalHarian = rand(50, 80);
            } else { // Senin-Jumat
                $totalHarian = rand(80, 150);
            }
            
            $dailyCount = 0;
            
            // Distribusi pasien ke poli-poli secara proporsional
            foreach ($polis as $poli) {
                // Jumlah pasien per poli (random tapi proporsional)
                $jumlahPerPoli = (int) ($totalHarian / $polis->count()) + rand(-5, 10);
                
                // Minimal 2 pasien per poli
                if ($jumlahPerPoli < 2) $jumlahPerPoli = 2;
                
                // Generate pasien untuk poli ini
                for ($i = 0; $i < $jumlahPerPoli; $i++) {
                    // Variasi waktu kunjungan (08:00 - 16:00)
                    $jamKunjungan = rand(8, 16);
                    $menitKunjungan = rand(0, 59);
                    
                    KunjunganPasien::create([
                        'poli_id' => $poli->id,
                        'no_rm' => 'RM' . $date->format('Ymd') . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT),
                        'nama_pasien' => $faker->name(),
                        'jenis_kunjungan' => $faker->randomElement(['baru', 'baru', 'kontrol']), // 66% baru, 33% kontrol
                        'tanggal_kunjungan' => $date->toDateString(),
                        'waktu_kunjungan' => $date->copy()->setTime($jamKunjungan, $menitKunjungan),
                        'keluhan' => $faker->sentence(6),
                        'status' => $faker->randomElement(['selesai', 'selesai', 'selesai', 'diperiksa', 'menunggu']), // Mayoritas selesai
                    ]);
                    
                    $dailyCount++;
                }
            }
            
            // Simpan laporan harian
            $laporanHarian[] = [
                'tanggal' => $date->format('Y-m-d'),
                'hari' => $date->translatedFormat('l'),
                'jumlah' => $dailyCount,
            ];
            
            $totalPasien += $dailyCount;
            
            // Progress bar
            $progress = $date->day;
            $this->command->info(
                sprintf(
                    "[%d/31] %s, %s - %d pasien",
                    $progress,
                    $date->format('d/m/Y'),
                    $date->translatedFormat('l'),
                    $dailyCount
                )
            );
        }

        $this->command->newLine();
        $this->command->info('════════════════════════════════════════════════════════');
        $this->command->info('LAPORAN KUNJUNGAN PASIEN - OKTOBER 2025');
        $this->command->info('════════════════════════════════════════════════════════');
        $this->command->newLine();

        // Tampilkan laporan detail per hari
        $this->command->table(
            ['Tanggal', 'Hari', 'Jumlah Pasien'],
            array_map(function($item) {
                return [
                    $item['tanggal'],
                    $item['hari'],
                    $item['jumlah'] . ' pasien'
                ];
            }, $laporanHarian)
        );

        $this->command->newLine();
        $this->command->info('════════════════════════════════════════════════════════');
        $this->command->info('TOTAL KUNJUNGAN BULAN OKTOBER 2025: ' . number_format($totalPasien) . ' PASIEN');
        $this->command->info('RATA-RATA PER HARI: ' . number_format($totalPasien / 31, 0) . ' PASIEN');
        $this->command->info('════════════════════════════════════════════════════════');
        $this->command->newLine();
        
        $this->command->info('✅ Data kunjungan pasien untuk Oktober 2025 berhasil di-generate!');
    }
}
