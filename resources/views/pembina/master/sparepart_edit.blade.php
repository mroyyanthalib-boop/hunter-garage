@extends('layouts.app')
@section('title', 'Edit Sparepart')
@section('greeting', 'Edit Master Sparepart & Harga (HPP)')
@section('content')
    <div class="soft-card">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:14px;">
            <div>
                <h2 style="margin:0;font-size:18px;">Edit: {{ $sp->nama_sparepart }}</h2>
                <div style="font-size:12px;color:#64748b;">SKU: <strong>{{ $sp->kode_sku }}</strong> · Stok saat ini: {{ $sp->stok }} {{ $sp->satuan }}</div>
            </div>
            <a href="{{ route('pembina.spareparts.index') }}" class="btn btn-soft">Kembali</a>
        </div>

        <form method="POST" action="{{ route('pembina.spareparts.update', $sp->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-grid-3">
                <div class="field"><label>Kode SKU</label><input type="text" name="kode_sku" value="{{ old('kode_sku', $sp->kode_sku) }}" required></div>
                <div class="field"><label>Nama Sparepart</label><input type="text" name="nama_sparepart" value="{{ old('nama_sparepart', $sp->nama_sparepart) }}" required></div>
                <div class="field"><label>Kategori</label><input type="text" name="kategori" value="{{ old('kategori', $sp->kategori) }}"></div>
                <div class="field"><label>Merk</label><input type="text" name="merk" value="{{ old('merk', $sp->merk) }}"></div>
                <div class="field"><label>Tipe Kendaraan</label><input type="text" name="tipe_kendaraan" value="{{ old('tipe_kendaraan', $sp->tipe_kendaraan) }}"></div>
                <div class="field"><label>Lokasi Rak</label><input type="text" name="lokasi_rak" value="{{ old('lokasi_rak', $sp->lokasi_rak) }}" placeholder="RAK-A1"></div>
                <div class="field"><label>Satuan</label><input type="text" name="satuan" value="{{ old('satuan', $sp->satuan) }}"></div>
                <div class="field"><label>Stok Minimum</label><input type="number" name="stok_minimum" value="{{ old('stok_minimum', $sp->stok_minimum) }}" min="0" required></div>
                <div class="field"><label>Harga Modal / HPP (Rp)</label><input type="number" name="harga_modal" value="{{ old('harga_modal', $sp->harga_modal) }}" min="0" required></div>
                <div class="field"><label>Harga Jual (Rp)</label><input type="number" name="harga_jual" value="{{ old('harga_jual', $sp->harga_jual) }}" min="0" required></div>
                <div class="field">
                    <label>Ganti Foto Sparepart</label>
                    <input type="file" name="foto" accept="image/*">
                    @if(!empty($sp->foto))
                        <div style="margin-top:8px;display:flex;align-items:center;gap:8px;">
                            <img src="{{ asset('images/sparepart/' . $sp->foto) }}" alt="{{ $sp->nama_sparepart }}" style="width:44px;height:44px;object-fit:cover;border-radius:8px;border:1px solid #dbeafe;">
                            <span style="font-size:11px;color:#64748b;">Foto saat ini</span>
                        </div>
                    @endif
                </div>
            </div>
            <div style="display:flex;gap:8px;margin-top:8px;">
                <button type="submit" class="btn">Simpan Perubahan</button>
                <a href="{{ route('pembina.spareparts.index') }}" class="btn btn-soft">Batal</a>
            </div>
        </form>
    </div>




@endsection
