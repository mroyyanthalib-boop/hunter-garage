@extends('layouts.app')
@section('title', 'Edit Produk')
@section('greeting', 'Edit Data Produk')
@section('content')
    <div class="soft-card">
        <div class="page-header">
            <div>
                <h2 class="page-title">Edit Produk: {{ $produk->nama_produk }}</h2>
                <p class="page-sub">Perbarui informasi harga, stok, atau foto produk.</p>
            </div>
        </div>

        <form action="{{ route('produks.update', $produk) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="form-grid-2">
                <div class="field"><label>Kode Produk</label><input type="text" name="kode_produk" value="{{ old('kode_produk', $produk->kode_produk) }}" required></div>
                <div class="field"><label>Nama Produk</label><input type="text" name="nama_produk" value="{{ old('nama_produk', $produk->nama_produk) }}" required></div>
                <div class="field"><label>Kategori</label><input type="text" name="kategori" value="{{ old('kategori', $produk->kategori) }}"></div>
                <div class="field"><label>Satuan</label><input type="text" name="satuan" value="{{ old('satuan', $produk->satuan) }}"></div>
                @if(auth()->user()?->role === 'owner')<div class="field"><label>Harga Modal (Rp)</label><input type="number" name="harga_modal" value="{{ old('harga_modal', $produk->harga_modal) }}" min="0" required></div>@endif
                <div class="field"><label>Harga Jual (Rp)</label><input type="number" name="harga_jual" value="{{ old('harga_jual', $produk->harga_jual) }}" min="0" required></div>
                <div class="field"><label>Stok</label><input type="number" name="stok" value="{{ old('stok', $produk->stok) }}" min="0" required></div>
                <div class="field"><label>Foto Produk Baru</label><input type="file" name="foto" accept="image/*"></div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn">Perbarui Produk</button>
                <a href="{{ route('produks.index') }}" class="btn btn-soft">Batal</a>
            </div>
        </form>
    </div>
@endsection