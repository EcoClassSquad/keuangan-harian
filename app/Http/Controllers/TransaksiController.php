<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    /**
     * Halaman utama (index / dashboard)
     */
    public function index()
    {
        $transaksi = Transaksi::latest()->get();

        $totalMasuk = Transaksi::where('jenis', 'masuk')->sum('jumlah');
        $totalKeluar = Transaksi::where('jenis', 'keluar')->sum('jumlah');
        $saldo = $totalMasuk - $totalKeluar;

        return view('transaksi.index', compact(
            'transaksi',
            'totalMasuk',
            'totalKeluar',
            'saldo'
        ));
    }

    /**
     * Menampilkan form create
     */
    public function create()
    {
        return view('transaksi.create');
    }

    /**
     * Simpan data → langsung ke index
     */
    public function store(Request $request)
    {
        // Validasi
        $validated = $request->validate([
            'keterangan' => 'required|string|max:255',
            'jumlah' => 'required|integer',
            'jenis' => 'required|in:masuk,keluar',
            'tanggal' => 'required|date',
        ]);

        // Simpan ke database
        Transaksi::create($validated);

        // Redirect ke index (DASHBOARD)
        return redirect('/transaksi')
            ->with('success', 'Transaksi berhasil ditambahkan!');
    }
}