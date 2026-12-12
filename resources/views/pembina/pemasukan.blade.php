@extends('layouts.app')

@section('title', 'Pemasukan - Hunter Garage')

@section('content')
@php
  $listPemasukan = $pemasukans ?? collect();
  $listKategori = ($kategoris ?? collect())->filter(function ($k) {
      return stripos((string) ($k->nama ?? ''), 'car wash') === false;
  })->values();
  $totalMasuk = (float) $listPemasukan->sum(fn($r) => (float) ($r->nominal ?? 0));
@endphp

<div class="hg-pm-page">
  @if(session('error'))
    <div class="hg-pm-alert-err">{{ session('error') }}</div>
  @endif
  @if($errors->any())
    <div class="hg-pm-alert-err">{{ $errors->first() }}</div>
  @endif

  {{-- Kartu 1: Form Input Pemasukan (gaya Audit / Kartu Stok) --}}
  <section class="hg-pm-card">
    <div class="hg-pm-head">
      <div>
        <h2 class="hg-pm-title">Input Pemasukan Bengkel</h2>
        <p class="hg-pm-sub">Catat pemasukan servis, sparepart, atau kas masuk Bengkel Hunter Garage.</p>
      </div>
      <span class="hg-pm-badge">{{ count($listPemasukan) }} Data</span>
    </div>

    <form method="POST" action="{{ url((request()->is('admin/*') ? '/admin/' : '/pembina/') . 'pemasukan') }}" class="hg-pm-form-box">
      @csrf
      <div class="hg-pm-grid-3">
        <div class="hg-pm-field">
          <label class="hg-pm-label" for="hgPmKategori">Kategori Pemasukan</label>
          <input
            type="text"
            id="hgPmKategori"
            name="kategori"
            list="hgPmKategoriList"
            value="{{ old('kategori') }}"
            placeholder="Ketik kategori pemasukan..."
            class="hg-pm-control"
            autocomplete="off"
            required
          >
          <datalist id="hgPmKategoriList">
            @foreach($listKategori as $kat)
              <option value="{{ $kat->nama }}">
            @endforeach
          </datalist>
        </div>

        <div class="hg-pm-field">
          <label class="hg-pm-label" for="hgPmNominal">Nominal (Rp)</label>
          <input
            type="number"
            id="hgPmNominal"
            name="nominal"
            value="{{ old('nominal', 0) }}"
            min="0"
            step="any"
            class="hg-pm-control"
            required
          >
        </div>

        <div class="hg-pm-field">
          <label class="hg-pm-label" for="hgPmKeterangan">Keterangan</label>
          <input
            type="text"
            id="hgPmKeterangan"
            name="keterangan"
            value="{{ old('keterangan') }}"
            placeholder="Contoh: Servis rutin / penjualan oli"
            class="hg-pm-control"
          >
        </div>
      </div>

      <input type="hidden" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}">

      <button type="submit" class="hg-pm-submit">Simpan Pemasukan</button>
    </form>
  </section>

  {{-- Kartu 2: Riwayat Pemasukan --}}
  <section class="hg-pm-card">
    <div class="hg-pm-head">
      <div>
        <h2 class="hg-pm-title">Riwayat Pemasukan</h2>
        <p class="hg-pm-sub">Daftar pemasukan tercatat pada sistem Hunter Garage (Total: Rp {{ number_format($totalMasuk, 0, ',', '.') }}).</p>
      </div>
      <span class="hg-pm-badge">{{ count($listPemasukan) }} Item</span>
    </div>

    <div class="hg-pm-table-box">
      <table class="hg-pm-table">
        <thead>
          <tr>
            <th>Waktu / Tanggal</th>
            <th>Kategori</th>
            <th>Nominal</th>
            <th>Keterangan</th>
            <th>Petugas</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($listPemasukan as $row)
            <tr>
              <td class="hg-pm-dim">{{ $row->tanggal }}</td>
              <td><span class="hg-pm-chip">{{ $row->kategori }}</span></td>
              <td class="hg-pm-accent">Rp {{ number_format((float) $row->nominal, 0, ',', '.') }}</td>
              <td class="hg-pm-bold">{{ $row->keterangan ?: '-' }}</td>
              <td class="hg-pm-dim">{{ $row->petugas ?: 'Pembina' }}</td>
              <td>
                <form method="POST" action="{{ url('/pembina/pemasukan/' . $row->id) }}" style="display:inline;" onsubmit="return confirm('Hapus data pemasukan ini?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="hg-pm-del">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="hg-pm-empty">Belum ada data pemasukan.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
</div>

<style>
  .hg-pm-page { display: flex !important; flex-direction: column !important; gap: 24px !important; }
  .hg-pm-alert-err { padding: 12px 16px; border-radius: 12px; background: #fef2f2; border: 1px solid #fca5a5; color: #991b1b; font-size: 13px; font-weight: 700; }
  .hg-pm-card { background: #ffffff !important; border: 1px solid rgba(37, 99, 235, 0.16) !important; border-radius: 20px !important; padding: 24px 26px !important; box-shadow: 0 12px 28px rgba(30, 58, 138, 0.08) !important; margin-bottom: 0 !important; }
  .hg-pm-head { display: flex !important; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; padding-bottom: 15px; margin-bottom: 18px; border-bottom: 1px solid rgba(37, 99, 235, 0.14); }
  .hg-pm-title { margin: 0 0 4px 0 !important; padding: 0 !important; border: 0 !important; font-size: 18px !important; font-weight: 800 !important; color: #0f172a !important; }
  .hg-pm-sub { margin: 0 !important; font-size: 13px !important; color: #475569 !important; }
  .hg-pm-badge { display: inline-flex; align-items: center; padding: 5px 13px; border-radius: 999px; background: #eff6ff; color: #1d4ed8; border: 1px solid rgba(37, 99, 235, 0.24); font-size: 12px; font-weight: 800; }
  form.hg-pm-form-box { display: block !important; float: none !important; width: 100% !important; margin: 0 !important; padding: 18px 20px !important; border-radius: 16px !important; background: linear-gradient(135deg, #eff6ff 0%, #f8faff 100%) !important; border: 1px solid rgba(37, 99, 235, 0.16) !important; box-sizing: border-box !important; }
  .hg-pm-grid-3 { display: grid !important; grid-template-columns: repeat(3, minmax(0, 1fr)) !important; gap: 14px 16px !important; align-items: start; }
  .hg-pm-field { display: flex !important; flex-direction: column !important; gap: 6px !important; min-width: 0; }
  .hg-pm-label { display: block !important; margin: 0 !important; font-size: 12.5px !important; font-weight: 700 !important; color: #1e3a8a !important; }
  .hg-pm-control { display: block !important; width: 100% !important; height: 38px !important; padding: 8px 12px !important; border-radius: 10px !important; border: 1px solid rgba(37, 99, 235, 0.26) !important; background: #ffffff !important; color: #0f172a !important; font-size: 13px !important; box-sizing: border-box !important; }
  .hg-pm-control:focus { outline: none !important; border-color: #2563eb !important; box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.16) !important; }
  button.hg-pm-submit { display: flex !important; align-items: center !important; justify-content: center !important; width: 100% !important; height: 40px !important; margin-top: 16px !important; padding: 0 20px !important; border-radius: 10px !important; border: 0 !important; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%) !important; color: #ffffff !important; font-size: 13px !important; font-weight: 700 !important; cursor: pointer; box-shadow: 0 8px 18px rgba(37, 99, 235, 0.24) !important; transition: transform 0.15s ease, box-shadow 0.15s ease; }
  button.hg-pm-submit:hover { transform: translateY(-1px); box-shadow: 0 11px 22px rgba(37, 99, 235, 0.32) !important; }
  .hg-pm-table-box { overflow-x: auto; border-radius: 14px; border: 1px solid rgba(37, 99, 235, 0.16); }
  .hg-pm-table { width: 100% !important; margin: 0 !important; border: 0 !important; border-radius: 0 !important; background: #ffffff !important; }
  .hg-pm-chip { display: inline-flex; padding: 3px 9px; border-radius: 7px; background: #dbeafe; color: #1e3a8a; font-size: 11px; font-weight: 800; }
  .hg-pm-del { padding: 5px 11px; border-radius: 8px; border: 1px solid #fecaca; background: #fef2f2; color: #b91c1c; font-size: 11.5px; font-weight: 700; cursor: pointer; }
  .hg-pm-del:hover { background: #fee2e2; }
  .hg-pm-bold { font-weight: 700; color: #0f172a; }
  .hg-pm-accent { font-weight: 800; color: #1d4ed8; }
  .hg-pm-dim { color: #475569; }
  .hg-pm-empty { text-align: center; padding: 24px 14px !important; color: #64748b !important; font-size: 13px !important; }
  @media (max-width: 900px) { .hg-pm-grid-3 { grid-template-columns: 1fr !important; } }
</style>




@endsection
