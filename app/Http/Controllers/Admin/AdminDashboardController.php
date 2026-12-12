<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Schema;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $transaksiHariIni = Schema::hasTable('transaksis')
            ? \DB::table('transaksis')->whereDate('created_at', now()->toDateString())->count()
            : 0;
        $pemasukanHariIni = Schema::hasTable('transaksis')
            ? (int) \DB::table('transaksis')->whereDate('created_at', now()->toDateString())->sum('total_bayar')
            : 0;
        $servisAktif = Schema::hasTable('work_orders')
            ? \DB::table('work_orders')->whereIn('status', ['antre', 'dikerjakan'])->orderByDesc('id')->get()
            : collect();
        $stokMenipis = Schema::hasTable('spareparts')
            ? \DB::table('spareparts')->whereColumn('stok', '<=' , 'stok_minimum')->orderBy('stok')->get()
            : collect();

        return view('admin.dashboard', compact(
            'transaksiHariIni',
            'pemasukanHariIni',
            'servisAktif',
            'stokMenipis'
        ));
    }
}