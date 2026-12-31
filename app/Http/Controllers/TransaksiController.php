<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        // Search & Eager Loading Relasi Kategori
        $query = Transaksi::with('kategori')->orderBy('tanggal', 'desc');

        if ($request->filled('search')) {
            $query->where('keterangan', 'like', '%' . $request->search . '%');
        }

        // Pagination 10 data per halaman (tetap bawa query ?search=... saat pindah halaman)
        $transaksi = $query->paginate(10)->withQueryString();

        // Hitung total Pemasukan & Pengeluaran berdasarkan tipe di tabel kategoris
        $totalPemasukan = Transaksi::whereHas('kategori', function ($q) {
            $q->where('tipe', 'pemasukan');
        })->sum('nominal');

        $totalPengeluaran = Transaksi::whereHas('kategori', function ($q) {
            $q->where('tipe', 'pengeluaran');
        })->sum('nominal');

        $saldo = $totalPemasukan - $totalPengeluaran;

        return view('transaksi.index', [
            'dataTransaksi' => $transaksi,
            'pemasukan' => $totalPemasukan,
            'pengeluaran' => $totalPengeluaran,
            'saldo' => $saldo,
        ]);
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('transaksi.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'keterangan' => 'required|string|max:255',
            'nominal' => 'required|numeric|min:1000',
            'tanggal' => 'required|date',
        ]);

        Transaksi::create($validated);

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil disimpan ke Database!');
    }

    public function edit($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $kategoris = Kategori::all();

        return view('transaksi.edit', compact('transaksi', 'kategoris'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'keterangan' => 'required|string|max:255',
            'nominal' => 'required|numeric|min:1000',
            'tanggal' => 'required|date',
        ]);

        $transaksi = Transaksi::findOrFail($id);
        $transaksi->update($validated);

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->delete();

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dihapus!');
    }
}