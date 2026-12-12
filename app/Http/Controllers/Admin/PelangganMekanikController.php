<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PelangganMekanikController extends Controller
{
    public function index()
    {
        $pelanggans = DB::table('pelanggans')->orderByDesc('id')->get();
        $mekaniks = DB::table('mekaniks')->orderByDesc('id')->get();

        return view('admin.pelanggan_mekanik.index', compact('pelanggans', 'mekaniks'));
    }

    public function storePelanggan(Request $request)
    {
        $v = $request->validate([
            'nama'   => ['required', 'string', 'max:150'],
            'no_hp'  => ['nullable', 'string', 'max:30'],
            'alamat' => ['nullable', 'string'],
        ]);
        DB::table('pelanggans')->insert($v + ['created_at' => now(), 'updated_at' => now()]);

        return back()->with('success', 'Data pelanggan ditambahkan.');
    }

    public function storeMekanik(Request $request)
    {
        $v = $request->validate([
            'nama'         => ['required', 'string', 'max:150'],
            'no_hp'        => ['nullable', 'string', 'max:30'],
            'spesialisasi' => ['nullable', 'string', 'max:120'],
        ]);
        DB::table('mekaniks')->insert($v + ['komisi_per_servis' => 15000, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]);

        return back()->with('success', 'Data mekanik ditambahkan.');
    }
}