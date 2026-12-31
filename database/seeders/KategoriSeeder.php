<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('kategoris')->insert([
            [
                'nama_kategori' => 'Gaji',
                'tipe' => 'pemasukan',
                'deskripsi' => 'Pendapatan gaji bulanan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kategori' => 'Makanan',
                'tipe' => 'pengeluaran',
                'deskripsi' => 'Kebutuhan makan dan minum sehari-hari',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kategori' => 'Transportasi',
                'tipe' => 'pengeluaran',
                'deskripsi' => 'Bensin, ojek online, dan ongkos perjalanan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kategori' => 'Hiburan',
                'tipe' => 'pengeluaran',
                'deskripsi' => 'Nonton, nongkrong, dan hobi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kategori' => 'Tagihan',
                'tipe' => 'pengeluaran',
                'deskripsi' => 'Listrik, internet, kos, dan cicilan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}