<?php

namespace App\Http\Controllers;

use App\Models\Keuangan;
use App\Models\Produk;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Produk::count();
        $stokMenipis = Produk::where('stok', '<=' , 5)->get();
        $totalTransaksi = Transaksi::count();
        $omzet = (int) Transaksi::sum('total_bayar');
        $pemasukanLain = (int) Keuangan::where('tipe', 'pemasukan')->sum('nominal');
        $pengeluaran = (int) Keuangan::where('tipe', 'pengeluaran')->sum('nominal');
        $totalPemasukan = $omzet + $pemasukanLain;
        $saldoBersih = $totalPemasukan - $pengeluaran;
        $transaksiTerbaru = Transaksi::with('detailTransaksis.produk')->latest()->take(5)->get();

        return view('dashboard.index', compact(
            'totalProduk',
            'stokMenipis',
            'totalTransaksi',
            'omzet',
            'totalPemasukan',
            'pengeluaran',
            'saldoBersih',
            'transaksiTerbaru'
        ));
    }
}