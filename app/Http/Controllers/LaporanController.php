<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;

class LaporanController extends Controller
{
    public function index()
    {
        $totalPemasukan = Transaksi::whereHas('kategori', function ($q) {
            $q->where('tipe', 'pemasukan');
        })->sum('nominal');

        $totalPengeluaran = Transaksi::whereHas('kategori', function ($q) {
            $q->where('tipe', 'pengeluaran');
        })->sum('nominal');

        $saldo = $totalPemasukan - $totalPengeluaran;

        return view('laporan', [
            'pemasukan' => $totalPemasukan,
            'pengeluaran' => $totalPengeluaran,
            'saldo' => $saldo,
        ]);
    }
}