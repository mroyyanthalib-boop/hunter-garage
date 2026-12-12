@extends('layouts.app')

@section('title', 'Kategori Pemasukan - Hunter Garage')

@section('content')
@php
  $listKategori = $kategoriPemasukans ?? collect();
@endphp

<div class="hg-kp-page">
  @if(session('error'))
    <div class="hg-kp-alert-err">{{ session('error') }}</div>
  @endif
  @if($errors->any())
    <div class="hg-kp-alert-err">{{ $errors->first() }}</div>
  @endif

  <section class="hg-kp-card">
    <div class="hg-kp-head">
      <div>
        <h2 class="hg-kp-title">Tambah Kategori Pemasukan</h2>
        <p class="hg-kp-sub">Atur jenis sumber pemasukan Bengkel Hunter Garage &amp; Hunter Shop.</p>
      </div>
      <span class="hg-kp-badge">{{ count($listKategori) }} Kategori</span>
    </div>

    <form method="POST" action="{{ url((request()->is('admin/*') ? '/admin/' : '/pembina/') . 'kategori-pemasukan') }}" class="hg-kp-form-box">
      @csrf
      <div class="hg-kp-grid-2">
        <div class="hg-kp-field">
          <label class="hg-kp-label" for="hgKpNama">Nama Kategori Pemasukan</label>
          <input type="text" id="hgKpNama" name="nama" value="{{ old('nama') }}" placeholder="Contoh: Penjualan Sparepart" class="hg-kp-control" required>
        </div>

        <div class="hg-kp-field">
          <label class="hg-kp-label" for="hgKpKet">Keterangan (Opsional)</label>
          <input type="text" id="hgKpKet" name="keterangan" value="{{ old('keterangan') }}" placeholder="Catatan singkat sumber pemasukan" class="hg-kp-control">
        </div>
      </div>

      <div class="hg-kp-actions">
        <button type="submit" class="hg-kp-submit">Simpan Kategori Pemasukan</button>
      </div>
    </form>
  </section>

  <section class="hg-kp-card">
    <div class="hg-kp-head">
      <div>
        <h2 class="hg-kp-title">Daftar Kategori Pemasukan</h2>
        <p class="hg-kp-sub">Kategori pemasukan aktif yang tersedia untuk pencatatan kas &amp; rekap keuangan.</p>
      </div>
      <span class="hg-kp-badge">{{ count($listKategori) }} Item</span>
    </div>

    <div class="hg-kp-table-box">
      <table class="hg-kp-table">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Kategori</th>
            <th>Keterangan</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($listKategori as $idx => $kat)
            <tr>
              <td class="hg-kp-dim">{{ $idx + 1 }}</td>
              <td class="hg-kp-bold">{{ $kat->nama }}</td>
              <td class="hg-kp-dim">{{ $kat->keterangan ?: '-' }}</td>
              <td><span class="hg-kp-chip">AKTIF</span></td>
              <td>
                <form method="POST" action="{{ url('/pembina/kategori-pemasukan/' . $kat->id) }}" style="display:inline;" onsubmit="return confirm('Hapus kategori pemasukan ini?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="hg-kp-del">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="hg-kp-empty">Belum ada kategori pemasukan.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
</div>

<style>
  .hg-kp-page { display: flex !important; flex-direction: column !important; gap: 24px !important; }
  .hg-kp-alert-err { padding: 12px 16px; border-radius: 12px; background: #fef2f2; border: 1px solid #fca5a5; color: #991b1b; font-size: 13px; font-weight: 700; }
  .hg-kp-card { background: #ffffff !important; border: 1px solid rgba(37, 99, 235, 0.16) !important; border-radius: 20px !important; padding: 24px 26px !important; box-shadow: 0 12px 28px rgba(30, 58, 138, 0.08) !important; margin-bottom: 0 !important; }
  .hg-kp-head { display: flex !important; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; padding-bottom: 15px; margin-bottom: 18px; border-bottom: 1px solid rgba(37, 99, 235, 0.14); }
  .hg-kp-title { margin: 0 0 4px 0 !important; padding: 0 !important; border: 0 !important; font-size: 18px !important; font-weight: 800 !important; color: #0f172a !important; }
  .hg-kp-sub { margin: 0 !important; font-size: 13px !important; color: #475569 !important; }
  .hg-kp-badge { display: inline-flex; align-items: center; padding: 5px 13px; border-radius: 999px; background: #eff6ff; color: #1d4ed8; border: 1px solid rgba(37, 99, 235, 0.24); font-size: 12px; font-weight: 800; }
  form.hg-kp-form-box { display: block !important; float: none !important; width: 100% !important; margin: 0 !important; padding: 18px 20px !important; border-radius: 16px !important; background: linear-gradient(135deg, #eff6ff 0%, #f8faff 100%) !important; border: 1px solid rgba(37, 99, 235, 0.16) !important; box-sizing: border-box !important; }
  .hg-kp-grid-2 { display: grid !important; grid-template-columns: repeat(2, minmax(0, 1fr)) !important; gap: 14px 16px !important; align-items: start; }
  .hg-kp-field { display: flex !important; flex-direction: column !important; gap: 6px !important; min-width: 0; }
  .hg-kp-label { display: block !important; margin: 0 !important; font-size: 12.5px !important; font-weight: 700 !important; color: #1e3a8a !important; }
  .hg-kp-control { display: block !important; width: 100% !important; height: 38px !important; padding: 8px 12px !important; border-radius: 10px !important; border: 1px solid rgba(37, 99, 235, 0.26) !important; background: #ffffff !important; color: #0f172a !important; font-size: 13px !important; box-sizing: border-box !important; }
  .hg-kp-control:focus { outline: none !important; border-color: #2563eb !important; box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.16) !important; }
  .hg-kp-actions { display: flex !important; justify-content: flex-end !important; margin-top: 16px !important; padding-top: 14px; border-top: 1px solid rgba(37, 99, 235, 0.12); }
  button.hg-kp-submit { display: inline-flex !important; align-items: center !important; justify-content: center !important; width: auto !important; min-width: 200px !important; height: 38px !important; padding: 0 20px !important; border-radius: 10px !important; border: 0 !important; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%) !important; color: #ffffff !important; font-size: 13px !important; font-weight: 700 !important; cursor: pointer; box-shadow: 0 8px 18px rgba(37, 99, 235, 0.24) !important; transition: transform 0.15s ease, box-shadow 0.15s ease; }
  button.hg-kp-submit:hover { transform: translateY(-1px); box-shadow: 0 11px 22px rgba(37, 99, 235, 0.32) !important; }
  .hg-kp-table-box { overflow-x: auto; border-radius: 14px; border: 1px solid rgba(37, 99, 235, 0.16); }
  .hg-kp-table { width: 100% !important; margin: 0 !important; border: 0 !important; border-radius: 0 !important; background: #ffffff !important; }
  .hg-kp-chip { display: inline-flex; padding: 3px 9px; border-radius: 7px; background: #dbeafe; color: #1e3a8a; font-size: 11px; font-weight: 800; }
  .hg-kp-del { padding: 5px 11px; border-radius: 8px; border: 1px solid #fecaca; background: #fef2f2; color: #b91c1c; font-size: 11.5px; font-weight: 700; cursor: pointer; }
  .hg-kp-del:hover { background: #fee2e2; }
  .hg-kp-bold { font-weight: 700; color: #0f172a; }
  .hg-kp-dim { color: #475569; }
  .hg-kp-empty { text-align: center; padding: 24px 14px !important; color: #64748b !important; font-size: 13px !important; }
  @media (max-width: 820px) { .hg-kp-grid-2 { grid-template-columns: 1fr !important; } .hg-kp-actions { justify-content: stretch !important; } button.hg-kp-submit { width: 100% !important; } }
</style>




@endsection
