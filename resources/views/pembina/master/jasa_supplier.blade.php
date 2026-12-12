@extends('layouts.app')

@section('title', 'Tarif Jasa & Supplier - Hunter Garage')

@section('content')
@php
  $jasas = $jasaServis ?? ($jasas ?? ($services ?? collect()));
  $suppliers = $suppliers ?? ($dataSupplier ?? collect());

  $storeJasaRoute = \Illuminate\Support\Facades\Route::has('pembina.jasa_supplier.store_jasa')
      ? route('pembina.jasa_supplier.store_jasa')
      : (\Illuminate\Support\Facades\Route::has('pembina.jasa.store') ? route('pembina.jasa.store') : url((request()->is('admin/*') ? '/admin/' : '/pembina/') . 'jasa-supplier/jasa'));

  $storeSupplierRoute = \Illuminate\Support\Facades\Route::has('pembina.jasa_supplier.store_supplier')
      ? route('pembina.jasa_supplier.store_supplier')
      : (\Illuminate\Support\Facades\Route::has('pembina.supplier.store') ? route('pembina.supplier.store') : url((request()->is('admin/*') ? '/admin/' : '/pembina/') . 'suppliers'));
@endphp

<div class="hg-js-page">
  {{-- Bagian Tarif Jasa Servis --}}
  <section class="hg-js-box">
    <div class="hg-js-top">
      <div>
        <h2 class="hg-js-heading">Tarif Jasa Servis</h2>
        <p class="hg-js-caption">Kelola kode, nama layanan, dan tarif jasa bengkel Hunter Garage.</p>
      </div>
      <span class="hg-js-badge">{{ count($jasas) }} Layanan</span>
    </div>

    <form method="POST" action="{{ $storeJasaRoute }}" class="hg-js-form-card">
      @csrf
      <div class="hg-js-row-3">
        <div class="hg-js-field">
          <label class="hg-js-label">Kode Jasa</label>
          <input type="text" name="kode_jasa" value="{{ old('kode_jasa') }}" placeholder="JS-004" class="hg-js-input" required>
        </div>
        <div class="hg-js-field">
          <label class="hg-js-label">Nama Jasa</label>
          <input type="text" name="nama_jasa" value="{{ old('nama_jasa') }}" placeholder="Contoh: Servis Injector & Throttle Body" class="hg-js-input" required>
        </div>
        <div class="hg-js-field">
          <label class="hg-js-label">Tarif (Rp)</label>
          <input type="number" name="tarif" value="{{ old('tarif') }}" placeholder="50000" min="0" class="hg-js-input" required>
        </div>
      </div>
      <div class="hg-js-submit-row">
        <button type="submit" class="hg-js-btn-primary">Simpan Tarif Jasa</button>
      </div>
    </form>

    <div class="hg-js-table-box">
      <table class="hg-js-tbl">
        <thead>
          <tr>
            <th style="width:130px;">Kode</th>
            <th>Nama Jasa</th>
            <th style="width:165px;">Tarif</th>
            <th style="width:165px;text-align:right;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($jasas as $jasa)
            @php
              $kode = $jasa->kode_jasa ?? ($jasa->kode ?? '-');
              $namaJasa = $jasa->nama_jasa ?? ($jasa->nama ?? '-');
              $tarifVal = (float) ($jasa->tarif ?? ($jasa->harga ?? 0));
              $updJasaUrl = \Illuminate\Support\Facades\Route::has('pembina.jasa_supplier.update_jasa')
                  ? route('pembina.jasa_supplier.update_jasa', $jasa->id)
                  : (\Illuminate\Support\Facades\Route::has('pembina.jasa.update') ? route('pembina.jasa.update', $jasa->id) : url('pembina/jasa-supplier/jasa/' . $jasa->id));
              $delJasaUrl = \Illuminate\Support\Facades\Route::has('pembina.jasa_supplier.destroy_jasa')
                  ? route('pembina.jasa_supplier.destroy_jasa', $jasa->id)
                  : (\Illuminate\Support\Facades\Route::has('pembina.jasa.destroy') ? route('pembina.jasa.destroy', $jasa->id) : url('pembina/jasa-supplier/jasa/' . $jasa->id));
            @endphp
            <tr>
              <td><span class="hg-js-code-tag">{{ $kode }}</span></td>
              <td class="hg-js-bold">{{ $namaJasa }}</td>
              <td class="hg-js-price">Rp {{ number_format($tarifVal, 0, ',', '.') }}</td>
              <td style="text-align:right;white-space:nowrap;">
                <button
                  type="button"
                  class="hg-js-btn-edit"
                  onclick="openEditJasaModal(this)"
                  data-url="{{ $updJasaUrl }}"
                  data-kode="{{ $kode }}"
                  data-nama="{{ $namaJasa }}"
                  data-tarif="{{ (int) round($tarifVal) }}">
                  Edit
                </button>
                <form method="POST" action="{{ $delJasaUrl }}" onsubmit="return confirm('Hapus tarif jasa ini?')" class="hg-js-inline-form">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="hg-js-btn-delete">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="hg-js-empty-row">Belum ada data tarif jasa servis.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>

  {{-- Bagian Data Supplier --}}
  <section class="hg-js-box">
    <div class="hg-js-top">
      <div>
        <h2 class="hg-js-heading">Data Supplier</h2>
        <p class="hg-js-caption">Kelola daftar supplier sparepart dan kebutuhan operasional bengkel.</p>
      </div>
      <span class="hg-js-badge">{{ count($suppliers) }} Supplier</span>
    </div>

    <form method="POST" action="{{ $storeSupplierRoute }}" class="hg-js-form-card">
      @csrf
      <div class="hg-js-row-3">
        <div class="hg-js-field">
          <label class="hg-js-label">Nama Supplier</label>
          <input type="text" name="nama_supplier" value="{{ old('nama_supplier') }}" placeholder="Contoh: PT Borneo Part Motor" class="hg-js-input" required>
        </div>
        <div class="hg-js-field">
          <label class="hg-js-label">Kontak</label>
          <input type="text" name="kontak" value="{{ old('kontak') }}" placeholder="08115009988" class="hg-js-input">
        </div>
        <div class="hg-js-field">
          <label class="hg-js-label">Alamat</label>
          <input type="text" name="alamat" value="{{ old('alamat') }}" placeholder="Jl. A. Yani KM..." class="hg-js-input">
        </div>
      </div>
      <div class="hg-js-submit-row">
        <button type="submit" class="hg-js-btn-primary">Simpan Supplier</button>
      </div>
    </form>

    <div class="hg-js-table-box">
      <table class="hg-js-tbl">
        <thead>
          <tr>
            <th>Supplier</th>
            <th style="width:190px;">Kontak</th>
            <th>Alamat</th>
            <th style="width:165px;text-align:right;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($suppliers as $sup)
            @php
              $namaSup = $sup->nama_supplier ?? ($sup->nama ?? '-');
              $kontakSup = $sup->kontak ?? ($sup->telepon ?? '-');
              $alamatSup = $sup->alamat ?? '-';
              $updSupUrl = \Illuminate\Support\Facades\Route::has('pembina.jasa_supplier.update_supplier')
                  ? route('pembina.jasa_supplier.update_supplier', $sup->id)
                  : (\Illuminate\Support\Facades\Route::has('pembina.supplier.update') ? route('pembina.supplier.update', $sup->id) : url('pembina/jasa-supplier/supplier/' . $sup->id));
              $delSupUrl = \Illuminate\Support\Facades\Route::has('pembina.jasa_supplier.destroy_supplier')
                  ? route('pembina.jasa_supplier.destroy_supplier', $sup->id)
                  : (\Illuminate\Support\Facades\Route::has('pembina.supplier.destroy') ? route('pembina.supplier.destroy', $sup->id) : url('pembina/jasa-supplier/supplier/' . $sup->id));
            @endphp
            <tr>
              <td class="hg-js-bold">{{ $namaSup }}</td>
              <td class="hg-js-blue">{{ $kontakSup }}</td>
              <td class="hg-js-subtext">{{ $alamatSup }}</td>
              <td style="text-align:right;white-space:nowrap;">
                <button
                  type="button"
                  class="hg-js-btn-edit"
                  onclick="openEditSupplierModal(this)"
                  data-url="{{ $updSupUrl }}"
                  data-nama="{{ $namaSup }}"
                  data-kontak="{{ $kontakSup }}"
                  data-alamat="{{ $alamatSup }}">
                  Edit
                </button>
                <form method="POST" action="{{ $delSupUrl }}" onsubmit="return confirm('Hapus data supplier ini?')" class="hg-js-inline-form">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="hg-js-btn-delete">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="hg-js-empty-row">Belum ada data supplier.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
</div>

{{-- Modal Edit Tarif Jasa --}}
<div id="hgModalJasa" class="hg-js-modal" onclick="if(event.target===this) closeJsModals()">
  <div class="hg-js-modal-box">
    <div class="hg-js-modal-head">
      <h3 class="hg-js-modal-title">Edit Tarif Jasa Servis</h3>
      <button type="button" class="hg-js-modal-close" onclick="closeJsModals()">&times;</button>
    </div>
    <form id="hgFormEditJasa" method="POST" class="hg-js-modal-form">
      @csrf
      @method('PUT')
      <div class="hg-js-modal-row">
        <label class="hg-js-label">Kode Jasa</label>
        <input type="text" id="editJasaKode" name="kode_jasa" class="hg-js-input" required>
      </div>
      <div class="hg-js-modal-row">
        <label class="hg-js-label">Nama Jasa</label>
        <input type="text" id="editJasaNama" name="nama_jasa" class="hg-js-input" required>
      </div>
      <div class="hg-js-modal-row">
        <label class="hg-js-label">Tarif (Rp)</label>
        <input type="number" id="editJasaTarif" name="tarif" min="0" class="hg-js-input" required>
      </div>
      <div class="hg-js-modal-foot">
        <button type="button" class="hg-js-btn-cancel" onclick="closeJsModals()">Batal</button>
        <button type="submit" class="hg-js-btn-primary">Update Tarif Jasa</button>
      </div>
    </form>
  </div>
</div>

{{-- Modal Edit Supplier --}}
<div id="hgModalSupplier" class="hg-js-modal" onclick="if(event.target===this) closeJsModals()">
  <div class="hg-js-modal-box">
    <div class="hg-js-modal-head">
      <h3 class="hg-js-modal-title">Edit Data Supplier</h3>
      <button type="button" class="hg-js-modal-close" onclick="closeJsModals()">&times;</button>
    </div>
    <form id="hgFormEditSupplier" method="POST" class="hg-js-modal-form">
      @csrf
      @method('PUT')
      <div class="hg-js-modal-row">
        <label class="hg-js-label">Nama Supplier</label>
        <input type="text" id="editSupNama" name="nama_supplier" class="hg-js-input" required>
      </div>
      <div class="hg-js-modal-row">
        <label class="hg-js-label">Kontak</label>
        <input type="text" id="editSupKontak" name="kontak" class="hg-js-input">
      </div>
      <div class="hg-js-modal-row">
        <label class="hg-js-label">Alamat</label>
        <input type="text" id="editSupAlamat" name="alamat" class="hg-js-input">
      </div>
      <div class="hg-js-modal-foot">
        <button type="button" class="hg-js-btn-cancel" onclick="closeJsModals()">Batal</button>
        <button type="submit" class="hg-js-btn-primary">Update Supplier</button>
      </div>
    </form>
  </div>
</div>

<style>
  .hg-js-page { display: flex !important; flex-direction: column !important; gap: 28px !important; }
  .hg-js-box { background: #ffffff !important; border: 1px solid rgba(37, 99, 235, 0.16) !important; border-radius: 20px !important; padding: 24px 26px !important; box-shadow: 0 12px 28px rgba(30, 58, 138, 0.08) !important; margin-bottom: 0 !important; }
  .hg-js-top { display: flex !important; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; padding-bottom: 16px; margin-bottom: 20px; border-bottom: 1px solid rgba(37, 99, 235, 0.14); }
  .hg-js-heading { margin: 0 0 4px 0 !important; padding: 0 !important; border: 0 !important; font-size: 18.5px !important; font-weight: 800 !important; color: #0f172a !important; }
  .hg-js-caption { margin: 0 !important; font-size: 13px !important; color: #475569 !important; }
  .hg-js-badge { display: inline-flex; align-items: center; padding: 5px 13px; border-radius: 999px; background: #eff6ff; color: #1d4ed8; border: 1px solid rgba(37, 99, 235, 0.24); font-size: 12px; font-weight: 800; }

  .hg-js-form-card { display: block !important; grid-template-columns: none !important; margin: 0 0 22px 0 !important; padding: 18px 20px !important; border-radius: 16px !important; background: linear-gradient(135deg, #eff6ff 0%, #f8faff 100%) !important; border: 1px solid rgba(37, 99, 235, 0.16) !important; }
  .hg-js-row-3 { display: grid !important; grid-template-columns: repeat(3, minmax(0, 1fr)) !important; gap: 16px 18px !important; align-items: start; }
  .hg-js-field { display: flex !important; flex-direction: column !important; gap: 6px !important; min-width: 0; }
  .hg-js-label { font-size: 12.5px !important; font-weight: 700 !important; color: #1e3a8a !important; }
  .hg-js-input { width: 100% !important; padding: 9.5px 13px !important; border-radius: 10px !important; border: 1px solid rgba(37, 99, 235, 0.26) !important; background: #ffffff !important; color: #0f172a !important; font-size: 13px !important; }
  .hg-js-input:focus { outline: none !important; border-color: #2563eb !important; box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.16) !important; }

  .hg-js-submit-row { display: flex !important; justify-content: flex-end !important; margin-top: 16px !important; padding-top: 14px; border-top: 1px solid rgba(37, 99, 235, 0.12); }
  .hg-js-btn-primary { display: inline-flex !important; align-items: center !important; justify-content: center !important; width: auto !important; min-width: 156px !important; padding: 9.5px 20px !important; border-radius: 10px !important; border: 0 !important; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%) !important; color: #ffffff !important; font-size: 13px !important; font-weight: 700 !important; cursor: pointer; box-shadow: 0 8px 18px rgba(37, 99, 235, 0.24) !important; transition: transform 0.15s ease, box-shadow 0.15s ease; }
  .hg-js-btn-primary:hover { transform: translateY(-1px); box-shadow: 0 11px 22px rgba(37, 99, 235, 0.32) !important; }

  .hg-js-table-box { overflow-x: auto; border-radius: 14px; border: 1px solid rgba(37, 99, 235, 0.16); }
  .hg-js-tbl { width: 100% !important; margin: 0 !important; border: 0 !important; border-radius: 0 !important; background: #ffffff !important; }
  .hg-js-code-tag { display: inline-flex; padding: 4px 10px; border-radius: 8px; background: #dbeafe; color: #1e3a8a; font-size: 12px; font-weight: 800; }
  .hg-js-bold { font-weight: 700; color: #0f172a; }
  .hg-js-price { font-weight: 800; color: #1d4ed8; white-space: nowrap; }
  .hg-js-blue { font-weight: 600; color: #1e3a8a; }
  .hg-js-subtext { color: #475569; }
  .hg-js-empty-row { text-align: center; padding: 24px 14px !important; color: #64748b !important; font-size: 13px !important; }

  .hg-js-inline-form { display: inline-flex !important; grid-template-columns: none !important; margin: 0 !important; }
  .hg-js-btn-edit { display: inline-flex !important; align-items: center !important; justify-content: center !important; width: auto !important; min-width: 0 !important; padding: 6px 13px !important; border-radius: 8px !important; border: 1px solid rgba(37, 99, 235, 0.30) !important; background: #eff6ff !important; color: #1d4ed8 !important; font-size: 12px !important; font-weight: 700 !important; cursor: pointer; box-shadow: none !important; margin-right: 6px; transition: all 0.15s ease; }
  .hg-js-btn-edit:hover { background: #2563eb !important; color: #ffffff !important; }

  .hg-js-btn-delete { display: inline-flex !important; align-items: center !important; justify-content: center !important; width: auto !important; min-width: 0 !important; padding: 6px 13px !important; border-radius: 8px !important; border: 1px solid rgba(225, 29, 72, 0.28) !important; background: #ffe4e6 !important; color: #be123c !important; font-size: 12px !important; font-weight: 700 !important; cursor: pointer; box-shadow: none !important; transition: all 0.15s ease; }
  .hg-js-btn-delete:hover { background: #e11d48 !important; color: #ffffff !important; }

  /* Override penuh layout modal agar tidak terpecah 3 kolom */
  .hg-js-modal { display: none; position: fixed; inset: 0; z-index: 9999; background: rgba(15, 23, 42, 0.45); backdrop-filter: blur(4px); align-items: center; justify-content: center; padding: 18px; }
  .hg-js-modal.is-show { display: flex !important; }
  .hg-js-modal-box { width: 100%; max-width: 500px; background: #ffffff !important; border-radius: 20px !important; border: 1px solid rgba(37, 99, 235, 0.24) !important; padding: 24px 26px !important; box-shadow: 0 24px 52px rgba(15, 23, 42, 0.24) !important; }
  .hg-js-modal-head { display: flex !important; align-items: center; justify-content: space-between; gap: 12px; padding-bottom: 14px; margin-bottom: 18px; border-bottom: 1px solid rgba(37, 99, 235, 0.14); }
  .hg-js-modal-title { margin: 0 !important; padding: 0 !important; border: 0 !important; font-size: 18px !important; font-weight: 800 !important; color: #0f172a !important; }
  .hg-js-modal-close { width: 34px !important; height: 34px !important; min-width: 34px !important; padding: 0 !important; border-radius: 10px !important; background: #eff6ff !important; color: #1d4ed8 !important; border: 1px solid rgba(37, 99, 235, 0.24) !important; font-size: 19px !important; line-height: 1 !important; box-shadow: none !important; }
  .hg-js-modal-form { display: flex !important; flex-direction: column !important; grid-template-columns: none !important; gap: 16px !important; margin: 0 !important; }
  .hg-js-modal-row { display: flex !important; flex-direction: column !important; gap: 6px !important; width: 100% !important; grid-column: 1 / -1 !important; }
  .hg-js-modal-foot { display: flex !important; flex-direction: row !important; justify-content: flex-end !important; align-items: center !important; gap: 10px !important; margin-top: 8px !important; padding-top: 14px; border-top: 1px solid rgba(37, 99, 235, 0.12); }
  .hg-js-btn-cancel { display: inline-flex !important; align-items: center !important; justify-content: center !important; padding: 9.5px 16px !important; border-radius: 10px !important; border: 1px solid rgba(37, 99, 235, 0.26) !important; background: #eff6ff !important; color: #1d4ed8 !important; font-size: 13px !important; font-weight: 700 !important; cursor: pointer; box-shadow: none !important; min-width: 0 !important; width: auto !important; }

  @media (max-width: 900px) {
    .hg-js-row-3 { grid-template-columns: 1fr !important; }
    .hg-js-submit-row { justify-content: stretch !important; }
    .hg-js-btn-primary { width: 100% !important; }
  }
</style>

<script>
  function openEditJasaModal(btn) {
    const form = document.getElementById('hgFormEditJasa');
    form.action = btn.getAttribute('data-url');
    document.getElementById('editJasaKode').value = btn.getAttribute('data-kode') || '';
    document.getElementById('editJasaNama').value = btn.getAttribute('data-nama') || '';
    document.getElementById('editJasaTarif').value = btn.getAttribute('data-tarif') || 0;
    document.getElementById('hgModalJasa').classList.add('is-show');
  }

  function openEditSupplierModal(btn) {
    const form = document.getElementById('hgFormEditSupplier');
    form.action = btn.getAttribute('data-url');
    document.getElementById('editSupNama').value = btn.getAttribute('data-nama') || '';
    document.getElementById('editSupKontak').value = btn.getAttribute('data-kontak') || '';
    document.getElementById('editSupAlamat').value = btn.getAttribute('data-alamat') || '';
    document.getElementById('hgModalSupplier').classList.add('is-show');
  }

  function closeJsModals() {
    document.getElementById('hgModalJasa').classList.remove('is-show');
    document.getElementById('hgModalSupplier').classList.remove('is-show');
  }
</script>





{{-- HG_JASA_ROLE_AND_AUDIT_UI --}}
@php
    $jasaTblName = null;
    foreach (['tarif_jasas', 'jasa_servis', 'jasas', 'services'] as $jt) {
        if (\Illuminate\Support\Facades\Schema::hasTable($jt)) { $jasaTblName = $jt; break; }
    }
    $jasaItemsJson = $jasaTblName
        ? \Illuminate\Support\Facades\DB::table($jasaTblName)->get()->keyBy('id')
        : collect();
    $isPembinaUser = auth()->check() && strtolower(auth()->user()->role ?? '') === 'pembina';
@endphp

<div id="hgJasaEditBackdrop" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,0.52);backdrop-filter:blur(3px);z-index:99999;align-items:center;justify-content:center;padding:18px;">
  <div style="background:#ffffff;border:1px solid rgba(37,99,235,0.2);border-radius:20px;max-width:460px;width:100%;padding:24px 26px;box-shadow:0 24px 48px rgba(15,23,42,0.22);">
    <div style="display:flex;align-items:center;justify-content:space-between;padding-bottom:14px;margin-bottom:16px;border-bottom:1px solid rgba(37,99,235,0.14);">
      <div>
        <h3 style="margin:0 0 3px 0;font-size:17px;font-weight:800;color:#0f172a;">Edit Tarif Jasa Servis</h3>
        <p style="margin:0;font-size:12px;color:#475569;">Setiap perubahan harga otomatis tercatat (nama pengubah, hari, tanggal, tahun &amp; jam) di Laporan Pembina.</p>
      </div>
      <button type="button" id="hgJasaCloseBtn" style="width:32px;height:32px;border-radius:9px;border:1px solid #cbd5e1;background:#f8fafc;color:#334155;font-weight:800;cursor:pointer;">✕</button>
    </div>

    <form id="hgJasaEditForm" method="POST" style="display:flex;flex-direction:column;gap:13px;">
      @csrf
      <div>
        <label style="display:block;font-size:12px;font-weight:700;color:#1e3a8a;margin-bottom:5px;">Kode Jasa</label>
        <input type="text" name="kode" id="ej_kode" readonly style="width:100%;height:39px;padding:7px 12px;border-radius:10px;border:1px solid #dbeafe;background:#f8fafc;color:#475569;box-sizing:border-box;">
      </div>
      <div>
        <label style="display:block;font-size:12px;font-weight:700;color:#1e3a8a;margin-bottom:5px;">Nama Jasa Servis *</label>
        <input type="text" name="nama" id="ej_nama" required style="width:100%;height:39px;padding:7px 12px;border-radius:10px;border:1px solid #bfdbfe;box-sizing:border-box;">
      </div>
      <div>
        <label style="display:block;font-size:12px;font-weight:700;color:#1e3a8a;margin-bottom:5px;">Tarif Jasa Baru (Rp) *</label>
        <input type="number" name="tarif" id="ej_tarif" required min="0" step="500" style="width:100%;height:39px;padding:7px 12px;border-radius:10px;border:1px solid #bfdbfe;box-sizing:border-box;">
      </div>
      <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:6px;">
        <button type="button" id="hgJasaCancelBtn" style="height:39px;padding:0 16px;border-radius:10px;border:1px solid #cbd5e1;background:#ffffff;color:#334155;font-weight:700;cursor:pointer;">Batal</button>
        <button type="submit" style="height:39px;padding:0 20px;border-radius:10px;border:0;background:linear-gradient(135deg,#3b82f6,#2563eb);color:#ffffff;font-weight:800;cursor:pointer;">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const isPembina = @json($isPembinaUser);
  const jasaMap = @json($jasaItemsJson);
  const jasaList = Object.values(jasaMap || {});
  const prefix = isPembina ? '/pembina/jasa-supplier/tarif-jasa' : '/admin/jasa-supplier/tarif-jasa';

  // 1. Arahkan form tambah "Simpan Tarif Jasa" ke endpoint audit-tracked
  const simpanBtn = Array.from(document.querySelectorAll('button')).find(b => /Simpan\s*Tarif\s*Jasa/i.test(b.textContent));
  if (simpanBtn) {
    const createForm = simpanBtn.closest('form');
    if (createForm) {
      createForm.setAttribute('action', prefix);
    }
  }

  // 2. Pada tabel Tarif Jasa: jika bukan Pembina (role Admin), sembunyikan/hapus tombol "Hapus" agar Admin hanya bisa Tambah & Edit
  const jasaTable = Array.from(document.querySelectorAll('table')).find(t => /KODE/i.test(t.textContent) && /NAMA\s*JASA/i.test(t.textContent) && /TARIF/i.test(t.textContent));
  const backdrop = document.getElementById('hgJasaEditBackdrop');
  const editForm = document.getElementById('hgJasaEditForm');
  const closeModal = () => { backdrop.style.display = 'none'; };
  document.getElementById('hgJasaCloseBtn').addEventListener('click', closeModal);
  document.getElementById('hgJasaCancelBtn').addEventListener('click', closeModal);

  if (jasaTable) {
    jasaTable.querySelectorAll('tbody tr').forEach(tr => {
      const rowTxt = tr.textContent || '';
      const matched = jasaList.find(j => (j.kode && rowTxt.includes(j.kode)) || (j.nama && rowTxt.includes(j.nama)));

      tr.querySelectorAll('button, a').forEach(btn => {
        const lbl = (btn.textContent || '').trim();
        if (/^Hapus$/i.test(lbl)) {
          if (!isPembina) {
            const parentForm = btn.closest('form');
            if (parentForm) parentForm.remove();
            else btn.remove();
          } else if (matched) {
            const parentForm = btn.closest('form');
            if (parentForm) {
              parentForm.setAttribute('action', prefix + '/' + matched.id + '/delete');
              const mInp = parentForm.querySelector('input[name="_method"]');
              if (mInp) mInp.remove();
            }
          }
        }

        if (/^Edit$/i.test(lbl) && matched) {
          btn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopImmediatePropagation();
            editForm.action = prefix + '/' + matched.id;
            document.getElementById('ej_kode').value = matched.kode || matched.kode_jasa || '';
            document.getElementById('ej_nama').value = matched.nama || matched.nama_jasa || '';
            document.getElementById('ej_tarif').value = matched.tarif ?? matched.harga ?? 0;
            backdrop.style.display = 'flex';
          }, true);
        }
      });
    });
  }
});
</script>
{{-- END_HG_JASA_ROLE_AND_AUDIT_UI --}}
@endsection
