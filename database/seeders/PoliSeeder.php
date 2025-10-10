<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Poli;

class PoliSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $polis = [
            [
                'nama_poli' => 'Poli Umum',
                'kode_poli' => 'POL-001',
                'deskripsi' => 'Pelayanan kesehatan umum untuk berbagai keluhan',
                'is_active' => true,
            ],
            [
                'nama_poli' => 'Poli Gigi',
                'kode_poli' => 'POL-002',
                'deskripsi' => 'Pelayanan kesehatan gigi dan mulut',
                'is_active' => true,
            ],
            [
                'nama_poli' => 'Poli Anak',
                'kode_poli' => 'POL-003',
                'deskripsi' => 'Pelayanan kesehatan khusus anak-anak',
                'is_active' => true,
            ],
            [
                'nama_poli' => 'Poli Mata',
                'kode_poli' => 'POL-004',
                'deskripsi' => 'Pelayanan kesehatan mata',
                'is_active' => true,
            ],
            [
                'nama_poli' => 'Poli Jantung',
                'kode_poli' => 'POL-005',
                'deskripsi' => 'Pelayanan kesehatan jantung dan pembuluh darah',
                'is_active' => true,
            ],
            [
                'nama_poli' => 'Poli Kulit',
                'kode_poli' => 'POL-006',
                'deskripsi' => 'Pelayanan kesehatan kulit dan kelamin',
                'is_active' => true,
            ],
            [
                'nama_poli' => 'Poli Penyakit Dalam',
                'kode_poli' => 'POL-007',
                'deskripsi' => 'Pelayanan kesehatan penyakit dalam',
                'is_active' => true,
            ],
            [
                'nama_poli' => 'Poli Bedah',
                'kode_poli' => 'POL-008',
                'deskripsi' => 'Pelayanan kesehatan bedah',
                'is_active' => true,
            ],
        ];

        foreach ($polis as $poli) {
            Poli::create($poli);
        }
    }
}
