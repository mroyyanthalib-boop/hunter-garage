@extends('layouts.app')

@section('title', 'Pengeluaran Operasional - Hunter Garage')

@section('content')
@php
  $listPengeluaran = $pengeluarans ?? ($items ?? ($expenses ?? collect()));
  $storePengeluaranUrl = \Illuminate\Support\Facades\Route::has('pembina.pengeluaran.store')
      ? route('pembina.pengeluaran.store')
      : url((request()->is('admin/*') ? '/admin/' : '/pembina/') . 'pengeluaran');
@endphp

<div class="hg-pg-page">
  @if(session('error'))
    <div class="hg-pg-alert-err">{{ session('error') }}</div>
  @endif
  @if($errors->any())
    <div class="hg-pg-alert-err">{{ $errors->first() }}</div>
  @endif

  {{-- Kartu 1: Form Pengeluaran --}}
  <section class="hg-pg-card">
    <div class="hg-pg-head">
      <div>
        <h2 class="hg-pg-title">Catat Pengeluaran Operasional</h2>
        <p class="hg-pg-sub">Kelola biaya operasional harian dan bulanan Hunter Garage.</p>
      </div>
      <span class="hg-pg-badge">{{ count($listPengeluaran) }} Data</span>
    </div>

    <form method="POST" action="{{ $storePengeluaranUrl }}" class="hg-pg-form-box">
      @csrf
      <div class="hg-pg-grid-4">
        <div class="hg-pg-field">
          <label class="hg-pg-label" for="hgPgTanggal">Tanggal</label>
          <input type="date" id="hgPgTanggal" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}" class="hg-pg-control" required>
        </div>

        <div class="hg-pg-field">
          <label class="hg-pg-label" for="hgPgKategori">Kategori Biaya</label>
          <select id="hgPgKategori" name="kategori" class="hg-pg-control" required>
            <option value="Listrik & Air">Listrik &amp; Air</option>
            <option value="Gaji & Insentif">Gaji &amp; Insentif</option>
            <option value="Perlengkapan Bengkel">Perlengkapan Bengkel</option>
            <option value="Konsumsi & Kebersihan">Konsumsi &amp; Kebersihan</option>
            <option value="Lain-lain">Lain-lain</option>
          </select>
        </div>

        <div class="hg-pg-field">
          <label class="hg-pg-label" for="hgPgNominal">Nominal (Rp)</label>
          <input type="number" id="hgPgNominal" name="nominal" value="{{ old('nominal') }}" min="0" step="any" placeholder="0" class="hg-pg-control" required>
        </div>

        <div class="hg-pg-field">
          <label class="hg-pg-label" for="hgPgKeterangan">Keterangan</label>
          <input type="text" id="hgPgKeterangan" name="keterangan" value="{{ old('keterangan') }}" placeholder="Rincian pengeluaran" class="hg-pg-control">
        </div>
      </div>

      <div class="hg-pg-actions">
        <button type="submit" class="hg-pg-submit">Simpan Pengeluaran</button>
      </div>
    </form>
  </section>

  {{-- Kartu 2: Tabel Riwayat Pengeluaran --}}
  <section class="hg-pg-card">
    <div class="hg-pg-head">
      <div>
        <h2 class="hg-pg-title">Riwayat Pengeluaran Operasional</h2>
        <p class="hg-pg-sub">Daftar pengeluaran tercatat yang memengaruhi laba bersih bengkel.</p>
      </div>
      <span class="hg-pg-badge">{{ count($listPengeluaran) }} Item</span>
    </div>

    <div class="hg-pg-table-box">
      <table class="hg-pg-table">
        <thead>
          <tr>
            <th>Tanggal</th>
            <th>Kategori</th>
            <th>Nominal</th>
            <th>Keterangan</th>
            <th>Petugas</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($listPengeluaran as $item)
            @php
              $id = $item->id ?? null;
              $tgl = $item->tanggal ?? ($item->created_at ?? '-');
              $kat = $item->kategori ?? ($item->kategori_biaya ?? 'Operasional');
              $nom = (float) ($item->nominal ?? ($item->jumlah ?? 0));
              $ket = $item->keterangan ?? ($item->catatan ?? '-');
              $petugas = $item->petugas ?? ($item->user_name ?? 'Pembina');
              $destroyUrl = ($id && \Illuminate\Support\Facades\Route::has('pembina.pengeluaran.destroy'))
                  ? route('pembina.pengeluaran.destroy', $id)
                  : ($id ? url('/pembina/pengeluaran/' . $id) : null);
            @endphp
            <tr>
              <td class="hg-pg-dim">{{ $tgl }}</td>
              <td><span class="hg-pg-chip">{{ $kat }}</span></td>
              <td class="hg-pg-accent">Rp {{ number_format($nom, 0, ',', '.') }}</td>
              <td class="hg-pg-bold">{{ $ket }}</td>
              <td class="hg-pg-dim">{{ $petugas }}</td>
              <td>
                @if($destroyUrl)
                  <form method="POST" action="{{ $destroyUrl }}" style="display:inline;" onsubmit="return confirm('Hapus data pengeluaran ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="hg-pg-del">Hapus</button>
                  </form>
                @else
                  <span class="hg-pg-dim">-</span>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="hg-pg-empty">Belum ada pengeluaran operasional.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
</div>

<style>
  .hg-pg-page {
    display: flex !important;
    flex-direction: column !important;
    gap: 24px !important;
  }

  .hg-pg-alert-err {
    padding: 12px 16px;
    border-radius: 12px;
    background: #fef2f2;
    border: 1px solid #fca5a5;
    color: #991b1b;
    font-size: 13px;
    font-weight: 700;
  }

  .hg-pg-card {
    background: #ffffff !important;
    border: 1px solid rgba(37, 99, 235, 0.16) !important;
    border-radius: 20px !important;
    padding: 24px 26px !important;
    box-shadow: 0 12px 28px rgba(30, 58, 138, 0.08) !important;
    margin-bottom: 0 !important;
  }

  .hg-pg-head {
    display: flex !important;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding-bottom: 15px;
    margin-bottom: 18px;
    border-bottom: 1px solid rgba(37, 99, 235, 0.14);
  }

  .hg-pg-title {
    margin: 0 0 4px 0 !important;
    padding: 0 !important;
    border: 0 !important;
    font-size: 18px !important;
    font-weight: 800 !important;
    color: #0f172a !important;
  }

  .hg-pg-sub {
    margin: 0 !important;
    font-size: 13px !important;
    color: #475569 !important;
  }

  .hg-pg-badge {
    display: inline-flex;
    align-items: center;
    padding: 5px 13px;
    border-radius: 999px;
    background: #eff6ff;
    color: #1d4ed8;
    border: 1px solid rgba(37, 99, 235, 0.24);
    font-size: 12px;
    font-weight: 800;
  }

  .hg-pg-form-box {
    display: block !important;
    grid-template-columns: none !important;
    margin: 0 !important;
    padding: 18px 20px !important;
    border-radius: 16px !important;
    background: linear-gradient(135deg, #eff6ff 0%, #f8faff 100%) !important;
    border: 1px solid rgba(37, 99, 235, 0.16) !important;
  }

  .hg-pg-grid-4 {
    display: grid !important;
    grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
    gap: 14px 16px !important;
    align-items: start;
  }

  .hg-pg-field {
    display: flex !important;
    flex-direction: column !important;
    gap: 6px !important;
    min-width: 0;
  }

  .hg-pg-label {
    display: block !important;
    margin: 0 !important;
    font-size: 12.5px !important;
    font-weight: 700 !important;
    color: #1e3a8a !important;
  }

  .hg-pg-control {
    display: block !important;
    width: 100% !important;
    height: 38px !important;
    padding: 8px 12px !important;
    border-radius: 10px !important;
    border: 1px solid rgba(37, 99, 235, 0.26) !important;
    background: #ffffff !important;
    color: #0f172a !important;
    font-size: 13px !important;
    box-sizing: border-box !important;
  }

  .hg-pg-control:focus {
    outline: none !important;
    border-color: #2563eb !important;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.16) !important;
  }

  .hg-pg-actions {
    display: flex !important;
    justify-content: flex-end !important;
    margin-top: 16px !important;
    padding-top: 14px;
    border-top: 1px solid rgba(37, 99, 235, 0.12);
  }

  button.hg-pg-submit {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: auto !important;
    min-width: 180px !important;
    height: 38px !important;
    padding: 0 20px !important;
    border-radius: 10px !important;
    border: 0 !important;
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%) !important;
    color: #ffffff !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    cursor: pointer;
    box-shadow: 0 8px 18px rgba(37, 99, 235, 0.24) !important;
    transition: transform 0.15s ease, box-shadow 0.15s ease;
  }

  button.hg-pg-submit:hover {
    transform: translateY(-1px);
    box-shadow: 0 11px 22px rgba(37, 99, 235, 0.32) !important;
  }

  .hg-pg-table-box {
    overflow-x: auto;
    border-radius: 14px;
    border: 1px solid rgba(37, 99, 235, 0.16);
  }

  .hg-pg-table {
    width: 100% !important;
    margin: 0 !important;
    border: 0 !important;
    border-radius: 0 !important;
    background: #ffffff !important;
  }

  .hg-pg-chip {
    display: inline-flex;
    padding: 3px 9px;
    border-radius: 7px;
    background: #dbeafe;
    color: #1e3a8a;
    font-size: 11px;
    font-weight: 800;
  }

  .hg-pg-del {
    padding: 5px 11px;
    border-radius: 8px;
    border: 1px solid #fecaca;
    background: #fef2f2;
    color: #b91c1c;
    font-size: 11.5px;
    font-weight: 700;
    cursor: pointer;
  }

  .hg-pg-del:hover {
    background: #fee2e2;
  }

  .hg-pg-bold { font-weight: 700; color: #0f172a; }
  .hg-pg-accent { font-weight: 800; color: #1d4ed8; }
  .hg-pg-dim { color: #475569; }
  .hg-pg-empty { text-align: center; padding: 24px 14px !important; color: #64748b !important; font-size: 13px !important; }

  @media (max-width: 1024px) {
    .hg-pg-grid-4 { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; }
  }

  @media (max-width: 680px) {
    .hg-pg-grid-4 { grid-template-columns: 1fr !important; }
    .hg-pg-actions { justify-content: stretch !important; }
    button.hg-pg-submit { width: 100% !important; }
  }
</style>




@endsection
