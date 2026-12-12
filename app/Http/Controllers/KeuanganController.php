<?php

namespace App\Http\Controllers;

use App\Models\Keuangan;
use Illuminate\Http\Request;

class KeuanganController extends Controller
{
    public function index(Request $request)
    {
        $query = Keuangan::orderByDesc('tanggal')->orderByDesc('id');

        if ($request->filled('tipe')) {
            $query->where('tipe', $request->input('tipe'));
        }

        $keuangans = $query->get();
        $totalPemasukan = (int) Keuangan::where('tipe', 'pemasukan')->sum('nominal');
        $totalPengeluaran = (int) Keuangan::where('tipe', 'pengeluaran')->sum('nominal');
        $saldo = $totalPemasukan - $totalPengeluaran;

        return view('keuangans.index', compact('keuangans', 'totalPemasukan', 'totalPengeluaran', 'saldo'));
    }

    public function create()
    {
        return view('keuangans.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal'    => ['required', 'date'],
            'tipe'       => ['required', 'in:pemasukan,pengeluaran'],
            'kategori'   => ['nullable', 'string', 'max:100'],
            'nominal'    => ['required', 'integer', 'min:1'],
            'keterangan' => ['nullable', 'string'],
        ]);

        Keuangan::create($validated);

        return redirect()->route('keuangans.index')->with('success', 'Catatan keuangan berhasil disimpan.');
    }

    public function show(Keuangan $keuangan)
    {
        return view('keuangans.show', compact('keuangan'));
    }

    public function edit(Keuangan $keuangan)
    {
        if (auth()->user()?->role !== 'owner') {
            abort(403, 'Hanya Owner yang dapat mengubah catatan keuangan.');
        }

        return view('keuangans.edit', compact('keuangan'));
    }

    public function update(Request $request, Keuangan $keuangan)
    {
        if (auth()->user()?->role !== 'owner') {
            abort(403, 'Hanya Owner yang dapat mengubah catatan keuangan.');
        }

        $validated = $request->validate([
            'tanggal'    => ['required', 'date'],
            'tipe'       => ['required', 'in:pemasukan,pengeluaran'],
            'kategori'   => ['nullable', 'string', 'max:100'],
            'nominal'    => ['required', 'integer', 'min:1'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $keuangan->update($validated);

        return redirect()->route('keuangans.index')->with('success', 'Catatan keuangan berhasil diperbarui.');
    }

    public function destroy(Keuangan $keuangan)
    {
        if (auth()->user()?->role !== 'owner') {
            abort(403, 'Hanya Owner yang dapat menghapus catatan keuangan.');
        }

        $keuangan->delete();

        return redirect()->route('keuangans.index')->with('success', 'Catatan keuangan berhasil dihapus.');
    }
}