<?php

namespace Database\Seeders;

use App\Models\Criterion;
use Illuminate\Database\Seeder;

class CriterionSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['C1', 'Jumlah terjual per bulan', 'benefit', 30],
            ['C2', 'Margin per porsi (Rp)', 'benefit', 30],
            ['C3', 'Biaya bahan per porsi (Rp)', 'cost', 15],
            ['C4', 'Lama penyajian (menit)', 'cost', 10],
            ['C5', 'Bahan terbuang per bulan (porsi)', 'cost', 15],
        ];

        foreach ($data as [$kode, $nama, $jenis, $bobot]) {
            // firstOrCreate: bobot yang sudah diubah lewat aplikasi tidak ditimpa saat seeder dijalankan lagi.
            Criterion::firstOrCreate(['kode' => $kode], compact('nama', 'jenis', 'bobot'));
        }
    }
}
