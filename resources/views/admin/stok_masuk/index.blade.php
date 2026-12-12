@extends('layouts.app')
@section('title', 'Barang Masuk')
@section('greeting', 'Input Barang Masuk (Stok Supplier)')
@section('content')
    <div class="soft-card">
        <p style="margin:0 0 12px;font-size:13px;color:#475569;">Admin hanya dapat melihat harga jual sparepart; harga modal/HPP disembunyikan sesuai kebijakan akses.</p>
        <form method="POST" action="{{ route('admin.stok_masuk.store') }}">
            @csrf
            <div class="form-grid-2">
                <div class="field">
                    <label>Sparepart</label>
                    <select name="sparepart_id" required>
                        <option value="">-- Pilih Sparepart --</option>
                        @foreach($spareparts as $sp)
                            <option value="{{ $sp->id }}">[{{ $sp->kode_sku }}] {{ $sp->nama_sparepart }} (Stok: {{ $sp->stok }} · Harga Jual: Rp {{ number_format($sp->harga_jual, 0, ',', '.') }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label>Supplier</label>
                    <select name="supplier_id">
                        <option value="">-- Pilih Supplier --</option>
                        @foreach($suppliers as $sup)<option value="{{ $sup->id }}">{{ $sup->nama_supplier }}</option>@endforeach
                    </select>
                </div>
                <div class="field"><label>Jumlah Masuk (Qty)</label><input type="number" name="qty" value="1" min="1" required></div>
                <div class="field"><label>Tanggal Masuk</label><input type="date" name="tanggal_masuk" value="{{ date('Y-m-d') }}" required></div>
            </div>
            <div class="field"><label>Catatan</label><input type="text" name="catatan" placeholder="No surat jalan / keterangan"></div>
            <button type="submit" class="btn">Simpan Stok Masuk</button>
        </form>
    </div>

    <div class="soft-card">
        <h3 style="margin:0 0 8px;font-size:15px;">Riwayat Barang Masuk</h3>
        <div class="table-wrap">
            <table>
                <thead><tr><th>No Masuk</th><th>Tanggal</th><th>Supplier</th><th>Petugas</th><th>Catatan</th></tr></thead>
                <tbody>
                    @forelse($riwayat as $r)
                        <tr>
                            <td style="font-weight:600;color:#2563eb;">{{ $r->no_masuk }}</td>
                            <td>{{ $r->tanggal_masuk }}</td>
                            <td>{{ $r->nama_supplier ?? '-' }}</td>
                            <td>{{ $r->penginput ?? '-' }}</td>
                            <td>{{ $r->catatan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" style="color:#64748b;">Belum ada riwayat barang masuk.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

{{-- HG_ADMIN_KASIR_WO_POLISH --}}
<style>
  .content-area .card, .main-content .card, section.card, div.card {
    background: #ffffff !important;
    border: 1px solid rgba(37, 99, 235, 0.16) !important;
    border-radius: 20px !important;
    padding: 22px 24px !important;
    box-shadow: 0 12px 28px rgba(30, 58, 138, 0.08) !important;
    margin-bottom: 20px !important;
  }
  .content-area label, .main-content label {
    display: block; font-size: 12.5px !important; font-weight: 700 !important; color: #1e3a8a !important; margin-bottom: 6px !important;
  }
  .content-area input[type="text"], .content-area input[type="number"], .content-area input[type="date"],
  .content-area select, .content-area textarea,
  .main-content input[type="text"], .main-content input[type="number"], .main-content input[type="date"],
  .main-content select, .main-content textarea {
    height: 39px !important; padding: 8px 12px !important; border-radius: 10px !important;
    border: 1px solid rgba(37, 99, 235, 0.26) !important; background: #ffffff !important;
    color: #0f172a !important; font-size: 13px !important; box-sizing: border-box !important;
  }
  .content-area textarea, .main-content textarea { height: auto !important; min-height: 76px !important; }
  .content-area button, .content-area .btn, .main-content button, .main-content .btn {
    display: inline-flex !important; align-items: center !important; justify-content: center !important;
    min-height: 39px !important; padding: 8px 16px !important; border-radius: 10px !important;
    border: 1px solid rgba(37, 99, 235, 0.26) !important; background: #eff6ff !important;
    color: #1d4ed8 !important; font-size: 13px !important; font-weight: 700 !important; cursor: pointer !important;
  }
  .content-area button[type="submit"], .content-area .btn-primary,
  .main-content button[type="submit"], .main-content .btn-primary {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%) !important;
    color: #ffffff !important; border: 0 !important; box-shadow: 0 8px 18px rgba(37, 99, 235, 0.24) !important;
  }
  .content-area table, .main-content table {
    width: 100% !important; border-collapse: collapse !important; border-radius: 14px !important;
    overflow: hidden !important; border: 1px solid rgba(37, 99, 235, 0.16) !important; background: #ffffff !important;
  }
  .content-area table thead th, .main-content table thead th {
    background: #eff6ff !important; color: #1e3a8a !important; font-size: 11.5px !important; font-weight: 800 !important;
    text-transform: uppercase !important; padding: 12px 14px !important; border-bottom: 1px solid rgba(37, 99, 235, 0.16) !important;
  }
  .content-area table tbody td, .main-content table tbody td {
    padding: 12px 14px !important; border-bottom: 1px solid rgba(37, 99, 235, 0.10) !important; font-size: 13px !important; color: #0f172a !important;
  }
</style>
@endsection
