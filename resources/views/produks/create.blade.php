@extends('layouts.app')

@section('title', 'Input Data Sparepart / Produk - Hunter Garage')

@section('content')
<div class="hg-form-card">
  <div class="hg-form-head">
    <div>
      <h2 style="margin:0;border:0;padding:0;">Input Data Master Sparepart &amp; Produk</h2>
      <div class="hg-form-sub">Pendataan internal untuk Admin &amp; Pembina Hunter Garage.</div>
    </div>
    <a href="{{ \Illuminate\Support\Facades\Route::has('pembina.spareparts.index') ? route('pembina.spareparts.index') : (\Illuminate\Support\Facades\Route::has('produks.index') ? route('produks.index') : url('/pembina/spareparts')) }}" class="hg-btn-sec">Kembali ke Katalog</a>
  </div>

  <form method="POST" action="{{ \Illuminate\Support\Facades\Route::has('pembina.spareparts.store') ? route('pembina.spareparts.store') : (\Illuminate\Support\Facades\Route::has('produks.store') ? route('produks.store') : url('/pembina/spareparts')) }}" enctype="multipart/form-data" class="hg-sp-form">
    @csrf
    <div class="hg-sp-grid">
      <div>
        <label>Kode SKU</label>
        <input type="text" name="kode_sku" value="{{ old('kode_sku') }}" placeholder="Contoh: SP-OLI-003" required>
      </div>
      <div>
        <label>Nama Sparepart / Barang</label>
        <input type="text" name="nama_sparepart" value="{{ old('nama_sparepart') }}" placeholder="Contoh: Oli Mesin MPX2" required>
      </div>
      <div>
        <label>Kategori</label>
        <input type="text" name="kategori" value="{{ old('kategori') }}" placeholder="Oli / Pengereman / CVT">
      </div>
      <div>
        <label>Merk</label>
        <input type="text" name="merk" value="{{ old('merk') }}" placeholder="AHM / Nissin / Federal">
      </div>
      <div>
        <label>Tipe Kendaraan</label>
        <input type="text" name="tipe_kendaraan" value="{{ old('tipe_kendaraan') }}" placeholder="Vario 125 / Beat / NMAX">
      </div>
      <div>
        <label>Lokasi Rak</label>
        <input type="text" name="lokasi_rak" value="{{ old('lokasi_rak', 'RAK-A1') }}" placeholder="RAK-A1">
      </div>
      <div>
        <label>Satuan</label>
        <input type="text" name="satuan" value="{{ old('satuan', 'pcs') }}" placeholder="pcs / botol / set">
      </div>
      <div>
        <label>Stok Minimum</label>
        <input type="number" name="stok_minimum" value="{{ old('stok_minimum', 5) }}" min="0">
      </div>
      <div>
        <label>Stok Awal</label>
        <input type="number" name="stok_awal" value="{{ old('stok_awal', 0) }}" min="0">
      </div>
      <div>
        <label>Harga Modal / HPP (Rp)</label>
        <input type="number" name="harga_modal" value="{{ old('harga_modal', 0) }}" min="0">
      </div>
      <div>
        <label>Harga Jual (Rp)</label>
        <input type="number" name="harga_jual" value="{{ old('harga_jual', 0) }}" min="0">
      </div>
      <div>
        <label>Foto Barang</label>
        <input type="file" name="foto" accept="image/*">
      </div>
    </div>

    <div class="hg-sp-foot">
      <button type="submit" class="hg-btn-main">Simpan Data</button>
      <a href="{{ \Illuminate\Support\Facades\Route::has('pembina.spareparts.index') ? route('pembina.spareparts.index') : url('/pembina/spareparts') }}" class="hg-btn-sec">Batal</a>
    </div>
  </form>
</div>

<style>
  .hg-form-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; padding-bottom: 14px; margin-bottom: 18px; border-bottom: 1px solid rgba(37,99,235,0.15); }
  .hg-form-sub { font-size: 13px; color: #475569; margin-top: 3px; }
  .hg-sp-form { display: block !important; grid-template-columns: none !important; margin: 0 !important; }
  .hg-sp-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px 16px; }
  .hg-sp-grid > div { display: flex; flex-direction: column; gap: 6px; }
  .hg-sp-foot { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 20px; padding-top: 16px; border-top: 1px solid rgba(37,99,235,0.12); }
  .hg-btn-main { display: inline-flex; align-items: center; justify-content: center; padding: 10px 18px; border-radius: 10px; border: 0; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: #fff !important; font-weight: 700; font-size: 13px; text-decoration: none; cursor: pointer; box-shadow: 0 8px 18px rgba(37,99,235,0.25); }
  .hg-btn-sec { display: inline-flex; align-items: center; justify-content: center; padding: 10px 16px; border-radius: 10px; background: #eff6ff; color: #1d4ed8 !important; border: 1px solid rgba(37,99,235,0.26); font-weight: 700; font-size: 13px; text-decoration: none; }
  @media (max-width: 900px) { .hg-sp-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
  @media (max-width: 600px) { .hg-sp-grid { grid-template-columns: 1fr; } }
</style>
@endsection
