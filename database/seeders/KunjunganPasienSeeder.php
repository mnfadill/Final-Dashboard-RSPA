<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\KunjunganPasien;
use App\Models\Poli;
use Carbon\Carbon;
use Faker\Factory as Faker;

class KunjunganPasienSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $polis = Poli::all();
        
        if ($polis->isEmpty()) {
            $this->command->warn('Tidak ada data poli. Jalankan PoliSeeder terlebih dahulu.');
            return;
        }

        // Data untuk 14 hari terakhir (termasuk minggu lalu untuk perbandingan)
        for ($i = 13; $i >= 0; $i--) {
            $tanggal = Carbon::today()->subDays($i);
            
            // Generate random kunjungan untuk setiap poli
            foreach ($polis as $poli) {
                // Random jumlah kunjungan per poli per hari (10-30 pasien)
                $jumlahKunjungan = rand(10, 30);
                
                for ($j = 0; $j < $jumlahKunjungan; $j++) {
                    KunjunganPasien::create([
                        'poli_id' => $poli->id,
                        'no_rm' => 'RM' . str_pad(rand(1, 9999), 6, '0', STR_PAD_LEFT),
                        'nama_pasien' => $faker->name(),
                        'jenis_kunjungan' => $faker->randomElement(['baru', 'kontrol']),
                        'tanggal_kunjungan' => $tanggal,
                        'waktu_kunjungan' => $tanggal->copy()->setTime(rand(8, 16), rand(0, 59)),
                        'keluhan' => $faker->sentence(6),
                        'status' => $faker->randomElement(['menunggu', 'diperiksa', 'selesai']),
                    ]);
                }
            }
        }

        $this->command->info('Data kunjungan pasien berhasil di-seed untuk 14 hari terakhir (termasuk minggu lalu).');
    }
}
