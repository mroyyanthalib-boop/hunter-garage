@extends('layouts.app')

@section('title', 'Input Master Sparepart - Hunter Garage')

@section('content')
<div class="hg-sp-page">
  <div class="hg-sp-header">
    <div>
      <h2 style="margin:0;border:0;padding:0;">Input Data Master Sparepart</h2>
      <div class="hg-sp-sub">Pendataan internal sparepart, HPP, harga jual, lokasi rak, dan stok awal Hunter Garage.</div>
    </div>
    <a href="{{ route('pembina.spareparts.index') }}" class="hg-btn-outline">Kembali ke Katalog</a>
  </div>

  <form method="POST" action="{{ route('pembina.spareparts.store') }}" enctype="multipart/form-data" class="hg-sp-form">
    @csrf
    <div class="hg-sp-grid-3">
      <div>
        <label>Kode SKU</label>
        <input type="text" name="kode_sku" value="{{ old('kode_sku') }}" placeholder="Contoh: SP-OLI-003" required>
      </div>
      <div>
        <label>Nama Sparepart</label>
        <input type="text" name="nama_sparepart" value="{{ old('nama_sparepart') }}" placeholder="Contoh: Oli Gardan Gear Oil" required>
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
        <label>Foto Sparepart</label>
        <input type="file" name="foto" accept="image/*">
      </div>
    </div>

    <div class="hg-sp-actions">
      <button type="submit" class="hg-btn-primary">Simpan Sparepart</button>
      <a href="{{ route('pembina.spareparts.index') }}" class="hg-btn-outline">Batal</a>
    </div>
  </form>
</div>

<style>
  .hg-sp-page { display: flex; flex-direction: column; gap: 18px; }
  .hg-sp-header { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; padding-bottom: 14px; border-bottom: 1px solid rgba(37,99,235,0.15); }
  .hg-sp-sub { font-size: 13px; color: #475569; margin-top: 4px; }
  .hg-sp-form { display: block !important; grid-template-columns: none !important; margin: 0 !important; }
  .hg-sp-grid-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px 16px; }
  .hg-sp-grid-3 > div { display: flex; flex-direction: column; gap: 6px; }
  .hg-sp-actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 20px; padding-top: 16px; border-top: 1px solid rgba(37,99,235,0.12); }
  .hg-btn-primary { display: inline-flex; align-items: center; justify-content: center; padding: 10px 18px; border-radius: 10px; border: 0; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: #fff; font-weight: 700; font-size: 13px; text-decoration: none; cursor: pointer; box-shadow: 0 8px 18px rgba(37,99,235,0.24); }
  .hg-btn-outline { display: inline-flex; align-items: center; justify-content: center; padding: 10px 16px; border-radius: 10px; background: #eff6ff; color: #1d4ed8; border: 1px solid rgba(37,99,235,0.26); font-weight: 700; font-size: 13px; text-decoration: none; cursor: pointer; }
  @media (max-width: 900px) { .hg-sp-grid-3 { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
  @media (max-width: 600px) { .hg-sp-grid-3 { grid-template-columns: 1fr; } }
</style>




@endsection
