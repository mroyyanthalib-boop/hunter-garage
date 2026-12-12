@extends('layouts.app')
@section('title', 'Catat Kas')
@section('greeting', 'Catat Pemasukan / Pengeluaran')
@section('content')
    <div class="soft-card">
        <div class="page-header">
            <div>
                <h2 class="page-title">Form Catatan Kas</h2>
                <p class="page-sub">Tambahkan catatan pemasukan lain atau pengeluaran operasional.</p>
            </div>
        </div>

        <form action="{{ route('keuangans.store') }}" method="POST">
            @csrf
            <div class="form-grid-2">
                <div class="field"><label>Tanggal</label><input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required></div>
                <div class="field">
                    <label>Tipe</label>
                    <select name="tipe" required>
                        <option value="pemasukan">Pemasukan</option>
                        <option value="pengeluaran">Pengeluaran</option>
                    </select>
                </div>
                <div class="field"><label>Kategori</label><input type="text" name="kategori" value="{{ old('kategori') }}" placeholder="Contoh: Operasional / Restok"></div>
                <div class="field"><label>Nominal (Rp)</label><input type="number" name="nominal" value="{{ old('nominal') }}" min="1" required></div>
            </div>
            <div class="field"><label>Keterangan</label><textarea name="keterangan" rows="3" placeholder="Catatan tambahan...">{{ old('keterangan') }}</textarea></div>
            <div class="form-actions">
                <button type="submit" class="btn">Simpan Catatan</button>
                <a href="{{ route('keuangans.index') }}" class="btn btn-soft">Batal</a>
            </div>
        </form>
    </div>
@endsection