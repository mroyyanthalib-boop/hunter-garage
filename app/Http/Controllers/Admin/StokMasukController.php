<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StokMasukController extends Controller
{
    public function index()
    {
        $spareparts = DB::table('spareparts')->orderBy('nama_sparepart')->get();
        $suppliers = DB::table('suppliers')->orderBy('nama_supplier')->get();
        $riwayat = DB::table('stok_masuks')
            ->leftJoin('suppliers', 'stok_masuks.supplier_id', '=', 'suppliers.id')
            ->leftJoin('users', 'stok_masuks.user_id', '=', 'users.id')
            ->select('stok_masuks.*', 'suppliers.nama_supplier', 'users.name as penginput')
            ->orderByDesc('stok_masuks.id')
            ->take(20)
            ->get();

        return view('admin.stok_masuk.index', compact('spareparts', 'suppliers', 'riwayat'));
    }

    public function store(Request $request)
    {
        $v = $request->validate([
            'supplier_id'   => ['nullable', 'integer'],
            'sparepart_id'  => ['required', 'integer', 'exists:spareparts,id'],
            'qty'           => ['required', 'integer', 'min:1'],
            'tanggal_masuk' => ['required', 'date'],
            'catatan'       => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($v) {
            $sp = DB::table('spareparts')->where('id', (int)$v['sparepart_id'])->lockForUpdate()->firstOrFail();
            $qty = (int) $v['qty'];
            $noMasuk = 'SM-' . now()->format('YmdHis') . '-' . random_int(10, 99);

            $smId = DB::table('stok_masuks')->insertGetId([
                'no_masuk'      => $noMasuk,
                'supplier_id'   => $v['supplier_id'] ?? null,
                'user_id'       => auth()->id(),
                'tanggal_masuk' => $v['tanggal_masuk'],
                'catatan'       => $v['catatan'] ?? null,
                'created_at'    => now(),
                'updated_at'    => now(),
            ]);

            DB::table('stok_masuk_items')->insert([
                'stok_masuk_id' => $smId,
                'sparepart_id'  => $sp->id,
                'qty'           => $qty,
                'harga_modal'   => $sp->harga_modal,
                'subtotal'      => (int)$sp->harga_modal * $qty,
                'created_at'    => now(),
                'updated_at'    => now(),
            ]);

            $stokBaru = $sp->stok + $qty;
            DB::table('spareparts')->where('id', $sp->id)->update(['stok' => $stokBaru, 'updated_at' => now()]);

            DB::table('stock_movements')->insert([
                'sparepart_id'  => $sp->id,
                'user_id'       => auth()->id(),
                'jenis'         => 'masuk',
                'qty_perubahan' => $qty,
                'stok_sebelum'  => $sp->stok,
                'stok_sesudah'  => $stokBaru,
                'referensi'     => $noMasuk,
                'catatan'       => $v['catatan'] ?? 'Barang masuk dari supplier',
                'created_at'    => now(),
                'updated_at'    => now(),
            ]);
        });

        return back()->with('success', 'Stok masuk berhasil dicatat.');
    }
}