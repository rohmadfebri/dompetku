<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransaksiSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('transaksis')->insert([
            [
                'kategori_id' => 1, // Gaji
                'keterangan' => 'Gaji Bulanan',
                'tanggal' => '2026-12-01',
                'nominal' => 5000000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kategori_id' => 2, // Makanan
                'keterangan' => 'Belanja Bulanan',
                'tanggal' => '2026-12-02',
                'nominal' => 1500000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}