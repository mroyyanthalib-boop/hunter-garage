@extends('layouts.app')
@section('title', 'Pelanggan & Mekanik')
@section('greeting', 'Data Pelanggan & Mekanik Aktif')
@section('content')
    <div class="form-grid-2">
        <div class="soft-card">
            <h3 style="margin:0 0 10px;font-size:15px;">Tambah Pelanggan</h3>
            <form method="POST" action="{{ route('admin.pelanggans.store') }}">
                @csrf
                <div class="field"><label>Nama Pelanggan</label><input type="text" name="nama" required></div>
                <div class="field"><label>No HP</label><input type="text" name="no_hp"></div>
                <div class="field"><label>Alamat</label><input type="text" name="alamat"></div>
                <button type="submit" class="btn">Simpan Pelanggan</button>
            </form>
            <div class="table-wrap" style="margin-top:14px;">
                <table>
                    <thead><tr><th>Nama</th><th>No HP</th><th>Alamat</th></tr></thead>
                    <tbody>
                        @forelse($pelanggans as $p)
                            <tr><td style="font-weight:600;">{{ $p->nama }}</td><td>{{ $p->no_hp ?? '-' }}</td><td>{{ $p->alamat ?? '-' }}</td></tr>
                        @empty
                            <tr><td colspan="3" style="color:#64748b;">Belum ada pelanggan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="soft-card">
            <h3 style="margin:0 0 10px;font-size:15px;">Tambah Mekanik</h3>
            <form method="POST" action="{{ route('admin.mekaniks.store') }}">
                @csrf
                <div class="field"><label>Nama Mekanik</label><input type="text" name="nama" required></div>
                <div class="field"><label>No HP</label><input type="text" name="no_hp"></div>
                <div class="field"><label>Spesialisasi</label><input type="text" name="spesialisasi" placeholder="Mesin / CVT / Kelistrikan"></div>
                <button type="submit" class="btn">Simpan Mekanik</button>
            </form>
            <div class="table-wrap" style="margin-top:14px;">
                <table>
                    <thead><tr><th>Nama</th><th>No HP</th><th>Spesialisasi</th></tr></thead>
                    <tbody>
                        @forelse($mekaniks as $m)
                            <tr><td style="font-weight:600;">{{ $m->nama }}</td><td>{{ $m->no_hp ?? '-' }}</td><td>{{ $m->spesialisasi ?? '-' }}</td></tr>
                        @empty
                            <tr><td colspan="3" style="color:#64748b;">Belum ada mekanik.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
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
