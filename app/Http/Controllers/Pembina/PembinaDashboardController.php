<?php

namespace App\Http\Controllers\Pembina;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembinaDashboardController extends Controller
{
    public function index(Request $request)
    {
        $periode = $request->input('periode', 'harian');
        $omzet = (int) DB::table('transaksis')->sum('total_bayar');
        $pendapatanSparepart = (int) DB::table('transaksis')->sum('total_sparepart');
        $pendapatanJasa = (int) DB::table('transaksis')->sum('total_jasa');
        $totalHpp = (int) DB::table('transaksis')->sum('total_hpp');
        $biayaOperasional = (int) DB::table('pengeluaran_operasionals')->sum('nominal');
        $labaKotor = $omzet - $totalHpp;
        $labaBersih = $labaKotor - $biayaOperasional;

        $tren = DB::table('transaksis')
            ->selectRaw("DATE(created_at) as label, SUM(total_bayar) as total")
            ->groupByRaw("DATE(created_at)")
            ->orderByDesc('label')
            ->take(7)
            ->get()
            ->reverse()
            ->values();

        return view('pembina.dashboard', compact(
            'periode', 'omzet', 'pendapatanSparepart', 'pendapatanJasa',
            'totalHpp', 'biayaOperasional', 'labaKotor', 'labaBersih', 'tren'
        ));
    }
}