@extends('layouts.app')
@section('title', 'Detail Produk')
@section('greeting', 'Detail Produk')
@section('content')
    @php
        $margin = (int) $produk->harga_jual - (int) $produk->harga_modal;
    @endphp

    <div class="soft-card">
        <div class="page-header">
            <div>
                <h2 class="page-title">{{ $produk->nama_produk }}</h2>
                <p class="page-sub">Kode Produk: <strong>{{ $produk->kode_produk }}</strong> · Kategori: {{ $produk->kategori ?? '-' }}</p>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <a href="{{ route('produks.edit', $produk) }}" class="btn btn-sm btn-soft">Edit</a>
                <a href="{{ route('produks.index') }}" class="btn btn-sm">Kembali</a>
            </div>
        </div>

        <div class="bento-2" style="grid-template-columns:260px 1fr;align-items:start;margin-bottom:0;">
            <div class="soft-card" style="padding:14px;text-align:center;">
                @if($produk->foto)
                    <img src="{{ asset('images/produk/' . $produk->foto) }}" alt="{{ $produk->nama_produk }}" style="width:100%;max-height:240px;object-fit:cover;border-radius:12px;border:1px solid #dbeafe;">
                @else
                    <div style="padding:56px 12px;color:#64748b;font-size:13px;background:#f8fbff;border-radius:12px;border:1px dashed #cbd5e1;">
                        Belum ada foto produk
                    </div>
                @endif
            </div>

            <div class="table-wrap">
                <table>
                    <tbody>
                        <tr>
                            <th style="width:180px;">Kode Produk</th>
                            <td style="font-weight:600;color:#2563eb;">{{ $produk->kode_produk }}</td>
                        </tr>
                        <tr>
                            <th>Nama Produk</th>
                            <td style="font-weight:600;">{{ $produk->nama_produk }}</td>
                        </tr>
                        <tr>
                            <th>Kategori</th>
                            <td>{{ $produk->kategori ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Stok Tersedia</th>
                            <td><span class="badge">{{ $produk->stok }} {{ $produk->satuan }}</span></td>
                        </tr>
                        <tr>
                            <th>Harga Modal</th>
                            <td>Rp {{ number_format($produk->harga_modal, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <th>Harga Jual</th>
                            <td style="font-weight:700;">Rp {{ number_format($produk->harga_jual, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <th>Selisih / Margin</th>
                            <td style="font-weight:600;color:#1d4ed8;">Rp {{ number_format($margin, 0, ',', '.') }} / {{ $produk->satuan }}</td>
                        </tr>
                        <tr>
                            <th>Dibuat</th>
                            <td>{{ $produk->created_at?->format('d M Y H:i') ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Terakhir Diubah</th>
                            <td>{{ $produk->updated_at?->format('d M Y H:i') ?? '-' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection