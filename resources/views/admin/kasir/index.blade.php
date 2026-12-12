@extends('layouts.app')

@section('title', 'POS & Kasir - Hunter Garage')

@section('content')
@php
    // Ambil data Sparepart dari variabel controller atau langsung dari DB agar tidak pernah kosong
    $listSpareparts = $spareparts ?? collect();
    if ($listSpareparts->isEmpty() && \Illuminate\Support\Facades\Schema::hasTable('spareparts')) {
        $listSpareparts = \Illuminate\Support\Facades\DB::table('spareparts')->orderBy('nama')->get();
    }

    // Ambil data Jasa Servis dari variabel controller atau tabel tarif jasa
    $listJasas = $jasas ?? ($tarifJasas ?? ($services ?? collect()));
    if ($listJasas->isEmpty()) {
        foreach (['tarif_jasas', 'jasa_servis', 'jasas', 'services'] as $tbl) {
            if (\Illuminate\Support\Facades\Schema::hasTable($tbl)) {
                $listJasas = \Illuminate\Support\Facades\DB::table($tbl)->get();
                break;
            }
        }
    }

    // Ambil data Work Order aktif
    $listWorkOrders = $workOrders ?? ($wos ?? collect());
    if ($listWorkOrders->isEmpty() && \Illuminate\Support\Facades\Schema::hasTable('work_orders')) {
        $listWorkOrders = \Illuminate\Support\Facades\DB::table('work_orders')
            ->whereNotIn('status', ['Selesai', 'selesai', 'Paid', 'paid'])
            ->orderByDesc('id')
            ->get();
    }

    // Ambil data Pelanggan
    $listPelanggans = $pelanggans ?? ($customers ?? collect());
    if ($listPelanggans->isEmpty() && \Illuminate\Support\Facades\Schema::hasTable('pelanggans')) {
        $listPelanggans = \Illuminate\Support\Facades\DB::table('pelanggans')->orderBy('nama')->get();
    }

    // Ambil Riwayat Input Operasional Hari Ini
    $listTransaksis = $transaksis ?? ($riwayat ?? collect());
    if ($listTransaksis->isEmpty()) {
        foreach (['transaksis', 'transactions', 'penjualans'] as $tbl) {
            if (\Illuminate\Support\Facades\Schema::hasTable($tbl)) {
                $listTransaksis = \Illuminate\Support\Facades\DB::table($tbl)
                    ->whereDate('created_at', now()->toDateString())
                    ->orderByDesc('id')
                    ->get();
                break;
            }
        }
    }
@endphp

<div class="hg-pos-wrap">
  @if(session('success'))
    <div style="background:#ecfdf5;border:1px solid #6ee7b7;color:#065f46;padding:13px 18px;border-radius:14px;font-size:13.5px;font-weight:700;">
      {{ session('success') }}
    </div>
  @endif
  

  {{-- KARTU 1: POS & KASIR --}}
  <section class="hg-pos-card">
    <div class="hg-pos-header">
      <div>
        <h2>Input Transaksi &amp; Operasional Bengkel</h2>
        <p>Pencatatan detail penjualan produk sparepart, jasa servis, dan arus kas yang otomatis tersinkron ke Pembina.</p>
      </div>
      <span class="hg-pos-badge">Sinkron Pembina Aktif</span>
    </div>

    {{-- Baris Pencarian Barang --}}
    <div class="hg-pos-search">
      <input type="text" id="cari_sparepart_input" placeholder="Cari sparepart berdasarkan nama, kode SKU, atau tipe kendaraan...">
      <button type="button" id="btn_cari_barang" class="hg-btn-blue">Cari Barang</button>
    </div>

    <form action="{{ route('admin.kasir.store') }}" method="POST" id="form_kasir_utama">
      @csrf
      <input type="hidden" name="items_json" id="items_json" value="[]">
      <input type="hidden" name="no_struk_redirect" value="1">
      <input type="hidden" name="total_harga" id="input_total_harga" value="0">
      <input type="hidden" name="total" id="input_total_alt" value="0">
      <input type="hidden" name="kembalian" id="input_kembalian" value="0">
      <div id="hidden_array_inputs"></div>

      <div class="hg-pos-grid">
        {{-- KOLOM KIRI: DATA TRANSAKSI & RINGKASAN NOTA --}}
        <div class="hg-pos-left">
          <div class="hg-field">
            <label for="work_order_id">Work Order (Opsional)</label>
            <select name="work_order_id" id="work_order_id">
              <option value="">-- Penjualan Langsung --</option>
              @foreach($listWorkOrders as $wo)
                @php
                  $woKode = $wo->kode_wo ?? $wo->no_wo ?? ('WO-' . $wo->id);
                  $woPlat = $wo->plat_nomor ?? $wo->no_polisi ?? '';
                  $woMotor = $wo->jenis_kendaraan ?? $wo->kendaraan ?? '';
                @endphp
                <option value="{{ $wo->id }}" data-pelanggan="{{ $wo->pelanggan_id ?? '' }}">
                  {{ $woKode }} - {{ $woPlat }} ({{ $woMotor }})
                </option>
              @endforeach
            </select>
          </div>

          <div class="hg-field">
            <label for="pelanggan_id">Pelanggan</label>
            <select name="pelanggan_id" id="pelanggan_id">
              <option value="">-- Pelanggan Umum --</option>
              @foreach($listPelanggans as $plg)
                <option value="{{ $plg->id }}">{{ $plg->nama ?? $plg->name ?? ('Pelanggan #' . $plg->id) }}</option>
              @endforeach
            </select>
          </div>

          <div class="hg-field">
            <label for="metode_pembayaran">Metode Pembayaran</label>
            <select name="metode_pembayaran" id="metode_pembayaran">
              <option value="tunai">Tunai</option>
              <option value="qris">Qris</option>
              <option value="transfer">Transfer</option>
            </select>
          </div>

          <div class="hg-nota-box">
            <div class="hg-nota-row">
              <span>Total Nominal</span>
              <div class="hg-nota-big" id="total_nota_display">Rp 0</div>
            </div>
            <div class="hg-field" style="margin: 12px 0;">
              <label for="uang_diterima">Uang Diterima (Rp)</label>
              <input type="number" name="uang_diterima" id="uang_diterima" value="0" min="0" step="500">
            </div>
            <div class="hg-nota-row">
              <span>Kembalian</span>
              <div class="hg-nota-kembali" id="kembalian_display">Rp 0</div>
            </div>
          </div>
        </div>

        {{-- KOLOM KANAN: PILIH SPAREPART, JASA SERVIS, KERANJANG & TOMBOL SIMPAN --}}
        <div class="hg-pos-right">
          <div class="hg-picker-grid">
            <div class="hg-picker-card">
              <label for="select_sparepart">Item Sparepart (Harga Jual)</label>
              <div class="hg-picker-inputs">
                <select id="select_sparepart">
                  <option value="">-- Pilih Sparepart --</option>
                  @foreach($listSpareparts as $sp)
                    @php
                      $spKode = $sp->kode ?? $sp->sku ?? ('SP-' . $sp->id);
                      $spNama = $sp->nama ?? $sp->nama_sparepart ?? 'Sparepart';
                      $spMotor = $sp->tipe_kendaraan ?? $sp->kendaraan ?? '';
                      $spHarga = (int) ($sp->harga_jual ?? $sp->harga ?? 0);
                      $spStok = (int) ($sp->stok ?? 0);
                    @endphp
                    <option value="{{ $sp->id }}"
                            data-kode="{{ $spKode }}"
                            data-nama="{{ $spNama }}"
                            data-motor="{{ $spMotor }}"
                            data-harga="{{ $spHarga }}"
                            data-stok="{{ $spStok }}">
                      [{{ $spKode }}] {{ $spNama }} - Rp {{ number_format($spHarga, 0, ',', '.') }} (Stok: {{ $spStok }})
                    </option>
                  @endforeach
                </select>
                <input type="number" id="qty_sparepart" value="1" min="1" class="hg-qty-input">
              </div>
              <button type="button" id="btn_tambah_sparepart" class="hg-btn-soft">+ Tambah Sparepart</button>
            </div>

            <div class="hg-picker-card">
              <label for="select_jasa">Biaya Jasa Servis</label>
              <div class="hg-picker-inputs">
                <select id="select_jasa">
                  <option value="">-- Pilih Jasa Servis --</option>
                  @foreach($listJasas as $js)
                    @php
                      $jsKode = $js->kode ?? $js->kode_jasa ?? ('JS-' . $js->id);
                      $jsNama = $js->nama ?? $js->nama_jasa ?? 'Jasa Servis';
                      $jsHarga = (int) ($js->tarif ?? $js->harga ?? 0);
                    @endphp
                    <option value="{{ $js->id }}"
                            data-kode="{{ $jsKode }}"
                            data-nama="{{ $jsNama }}"
                            data-harga="{{ $jsHarga }}">
                      [{{ $jsKode }}] {{ $jsNama }} - Rp {{ number_format($jsHarga, 0, ',', '.') }}
                    </option>
                  @endforeach
                </select>
                <input type="number" id="qty_jasa" value="1" min="1" class="hg-qty-input">
              </div>
              <button type="button" id="btn_tambah_jasa" class="hg-btn-soft">+ Tambah Jasa Servis</button>
            </div>
          </div>

          <div class="hg-cart-panel">
            <div class="hg-cart-title">Rincian Produk &amp; Jasa yang Diinput</div>
            <div id="keranjang_empty" class="hg-empty-cart">
              Belum ada produk sparepart atau jasa servis yang ditambahkan.
            </div>
            <div id="keranjang_table_wrap" style="display:none;overflow-x:auto;">
              <table class="hg-table" style="margin-top:0;">
                <thead>
                  <tr>
                    <th>Tipe</th>
                    <th>Nama Item / Jasa</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody id="keranjang_tbody"></tbody>
              </table>
            </div>
          </div>

          <button type="submit" id="btn_simpan_struk" class="hg-btn-submit">Simpan &amp; Kirim Detail ke Pembina</button>
        </div>
      </div>
    </form>
  </section>

  {{-- KARTU 2: RIWAYAT TRANSAKSI HARI INI --}}
  <section class="hg-pos-card">
    <div class="hg-pos-header">
      <div>
        <h2>Riwayat Input Operasional Hari Ini</h2>
        <p>Setiap inputan di bawah ini otomatis tercatat lengkap di laporan keuangan, stok, dan jasa milik Pembina.</p>
      </div>
      <span class="hg-pos-badge">{{ $listTransaksis->count() }} Transaksi</span>
    </div>

    <div class="hg-table-wrap">
      <table class="hg-table">
        <thead>
          <tr>
            <th>No Invoice</th>
            <th>Pelanggan / Plat</th>
            <th>Metode</th>
            <th>Total Bayar</th>
            <th>Rincian &amp; Sinkron Pembina</th>
          </tr>
        </thead>
        <tbody>
          @forelse($listTransaksis as $trx)
            @php
              $inv = $trx->no_invoice ?? $trx->kode_transaksi ?? ('INV-' . str_pad($trx->id, 4, '0', STR_PAD_LEFT));
              $plgText = $trx->nama_pelanggan ?? $trx->plat_nomor ?? 'Pelanggan Umum';
              $mtdText = $trx->metode_pembayaran ?? $trx->metode ?? 'Tunai';
              $totVal = (int) ($trx->total_harga ?? $trx->total_bayar ?? $trx->total ?? 0);
            @endphp
            <tr>
              <td><strong>{{ $inv }}</strong></td>
              <td>{{ $plgText }}</td>
              <td>{{ $mtdText }}</td>
              <td><strong>Rp {{ number_format($totVal, 0, ',', '.') }}</strong></td>
              <td>
                @php
                  $detailTeks = $trx->catatan ?? $trx->keterangan ?? $trx->rincian ?? 'Tercatat di Kas, Stok & Laporan Pembina';
                @endphp
                <div style="font-size:12px;color:#334155;margin-bottom:4px;">{{ \Illuminate\Support\Str::limit($detailTeks, 65) }}</div>
                <span style="display:inline-flex;align-items:center;padding:3px 10px;border-radius:999px;background:#ecfdf5;color:#047857;font-weight:800;font-size:11px;border:1px solid #a7f3d0;">
                  Tersinkron ke Pembina
                </span>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" style="text-align:center;color:#64748b;padding:20px;">Belum ada transaksi hari ini.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
</div>

<style>
  .hg-pos-wrap { display: flex !important; flex-direction: column !important; gap: 22px !important; width: 100% !important; max-width: 100% !important; box-sizing: border-box !important; }
  .hg-pos-card {
    display: block !important; background: #ffffff !important; border: 1px solid rgba(37, 99, 235, 0.16) !important;
    border-radius: 20px !important; padding: 24px 26px !important; box-shadow: 0 12px 28px rgba(30, 58, 138, 0.08) !important;
    width: 100% !important; max-width: 100% !important; box-sizing: border-box !important;
  }
  .hg-pos-card form, #form_kasir_utama { display: block !important; width: 100% !important; max-width: 100% !important; margin: 0 !important; padding: 0 !important; }
  .hg-pos-header {
    display: flex !important; flex-wrap: wrap !important; align-items: center !important; justify-content: space-between !important;
    gap: 12px !important; padding-bottom: 16px !important; margin-bottom: 20px !important; border-bottom: 1px solid rgba(37, 99, 235, 0.14) !important; width: 100% !important;
  }
  .hg-pos-header h2 { margin: 0 0 4px 0 !important; font-size: 18px !important; font-weight: 800 !important; color: #0f172a !important; }
  .hg-pos-header p { margin: 0 !important; font-size: 13px !important; color: #475569 !important; }
  .hg-pos-badge {
    display: inline-flex !important; align-items: center !important; padding: 5px 14px !important; border-radius: 999px !important;
    background: #eff6ff !important; color: #1d4ed8 !important; border: 1px solid rgba(37, 99, 235, 0.24) !important; font-size: 12px !important; font-weight: 800 !important;
  }
  .hg-pos-search { display: grid !important; grid-template-columns: 1fr auto !important; gap: 12px !important; margin-bottom: 22px !important; width: 100% !important; }
  .hg-pos-grid { display: grid !important; grid-template-columns: minmax(290px, 1fr) minmax(0, 1.65fr) !important; gap: 24px !important; align-items: start !important; width: 100% !important; }
  .hg-pos-left, .hg-pos-right { display: flex !important; flex-direction: column !important; gap: 15px !important; width: 100% !important; min-width: 0 !important; }
  .hg-picker-grid { display: grid !important; grid-template-columns: repeat(2, minmax(0, 1fr)) !important; gap: 16px !important; width: 100% !important; }
  .hg-picker-card {
    background: #f8fbff !important; border: 1px solid rgba(37, 99, 235, 0.16) !important; border-radius: 16px !important; padding: 15px !important;
    display: flex !important; flex-direction: column !important; gap: 10px !important; min-width: 0 !important;
  }
  .hg-picker-inputs { display: grid !important; grid-template-columns: minmax(0, 1fr) 68px !important; gap: 8px !important; width: 100% !important; }
  .hg-field label, .hg-picker-card label { display: block !important; font-size: 12.5px !important; font-weight: 700 !important; color: #1e3a8a !important; margin-bottom: 6px !important; }
  .hg-pos-card input[type="text"], .hg-pos-card input[type="number"], .hg-pos-card select {
    width: 100% !important; max-width: 100% !important; min-width: 0 !important; height: 40px !important; padding: 8px 12px !important;
    border-radius: 11px !important; border: 1px solid rgba(37, 99, 235, 0.26) !important; background: #ffffff !important; color: #0f172a !important; font-size: 13px !important; box-sizing: border-box !important;
  }
  .hg-qty-input { text-align: center !important; padding: 8px 4px !important; }
  .hg-nota-box {
    background: linear-gradient(135deg, #eff6ff 0%, #f8faff 100%) !important;
    border: 1px solid rgba(37, 99, 235, 0.22) !important; border-radius: 16px !important; padding: 16px 18px !important; width: 100% !important; box-sizing: border-box !important;
  }
  .hg-nota-row { display: flex !important; align-items: center !important; justify-content: space-between !important; font-size: 13px !important; font-weight: 700 !important; color: #1e3a8a !important; }
  .hg-nota-big { font-size: 20px !important; font-weight: 800 !important; color: #1d4ed8 !important; }
  .hg-nota-kembali { font-size: 16px !important; font-weight: 800 !important; color: #0f172a !important; }
  .hg-cart-panel {
    background: #ffffff !important; border: 1px dashed rgba(37, 99, 235, 0.28) !important; border-radius: 16px !important; padding: 16px !important; min-height: 132px !important; width: 100% !important; box-sizing: border-box !important;
  }
  .hg-cart-title { font-size: 12px !important; font-weight: 800 !important; color: #1e3a8a !important; margin-bottom: 10px !important; text-transform: uppercase !important; letter-spacing: 0.03em !important; }
  .hg-empty-cart { font-size: 13px !important; color: #64748b !important; text-align: center !important; padding: 28px 10px !important; }
  .hg-btn-soft {
    width: 100% !important; height: 39px !important; border-radius: 10px !important; border: 1px solid rgba(37, 99, 235, 0.28) !important;
    background: #ffffff !important; color: #1d4ed8 !important; font-size: 13px !important; font-weight: 700 !important; cursor: pointer !important;
  }
  .hg-btn-soft:hover { background: #dbeafe !important; }
  .hg-btn-blue {
    height: 40px !important; padding: 0 22px !important; border-radius: 11px !important; border: 0 !important;
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%) !important; color: #ffffff !important; font-size: 13px !important; font-weight: 700 !important; cursor: pointer !important; white-space: nowrap !important;
  }
  .hg-btn-submit {
    width: 100% !important; height: 44px !important; border-radius: 12px !important; border: 0 !important;
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%) !important; color: #ffffff !important;
    font-size: 14px !important; font-weight: 800 !important; box-shadow: 0 8px 18px rgba(37, 99, 235, 0.26) !important; cursor: pointer !important;
  }
  .hg-table-wrap { overflow-x: auto !important; border-radius: 14px !important; border: 1px solid rgba(37, 99, 235, 0.16) !important; width: 100% !important; }
  .hg-table { width: 100% !important; border-collapse: collapse !important; }
  .hg-table th {
    background: #eff6ff !important; color: #1e3a8a !important; font-size: 11.5px !important; font-weight: 800 !important; text-transform: uppercase !important;
    padding: 12px 14px !important; border-bottom: 1px solid rgba(37, 99, 235, 0.16) !important; text-align: left !important;
  }
  .hg-table td { padding: 12px 14px !important; border-bottom: 1px solid rgba(37, 99, 235, 0.10) !important; font-size: 13px !important; color: #0f172a !important; }
  @media (max-width: 980px) { .hg-pos-grid, .hg-picker-grid { grid-template-columns: 1fr !important; } }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const cart = [];

  const searchInput = document.getElementById('cari_sparepart_input');
  const btnCari = document.getElementById('btn_cari_barang');
  const selSparepart = document.getElementById('select_sparepart');
  const qtySparepart = document.getElementById('qty_sparepart');
  const btnTambahSp = document.getElementById('btn_tambah_sparepart');

  const selJasa = document.getElementById('select_jasa');
  const qtyJasa = document.getElementById('qty_jasa');
  const btnTambahJs = document.getElementById('btn_tambah_jasa');

  const woSelect = document.getElementById('work_order_id');
  const plgSelect = document.getElementById('pelanggan_id');

  const cartEmpty = document.getElementById('keranjang_empty');
  const cartWrap = document.getElementById('keranjang_table_wrap');
  const cartTbody = document.getElementById('keranjang_tbody');

  const totalDisp = document.getElementById('total_nota_display');
  const uangInput = document.getElementById('uang_diterima');
  const kembaliDisp = document.getElementById('kembalian_display');

  const itemsJsonInput = document.getElementById('items_json');
  const totalHargaInput = document.getElementById('input_total_harga');
  const totalAltInput = document.getElementById('input_total_alt');
  const kembalianInput = document.getElementById('input_kembalian');
  const hiddenArrayBox = document.getElementById('hidden_array_inputs');
  const formUtama = document.getElementById('form_kasir_utama');

  const formatRp = (num) => 'Rp ' + (Number(num) || 0).toLocaleString('id-ID');

  // Simpan salinan semua opsi sparepart untuk fitur pencarian
  const allSparepartOptions = Array.from(selSparepart.options).slice(1).map(opt => ({
    value: opt.value,
    text: opt.textContent,
    kode: (opt.dataset.kode || '').toLowerCase(),
    nama: (opt.dataset.nama || '').toLowerCase(),
    motor: (opt.dataset.motor || '').toLowerCase(),
    harga: Number(opt.dataset.harga || 0),
    stok: Number(opt.dataset.stok || 0),
    rawEl: opt.cloneNode(true)
  }));

  function filterSpareparts() {
    const q = (searchInput.value || '').trim().toLowerCase();
    selSparepart.innerHTML = '<option value="">-- Pilih Sparepart --</option>';
    const filtered = allSparepartOptions.filter(item =>
      !q || item.nama.includes(q) || item.kode.includes(q) || item.motor.includes(q)
    );
    filtered.forEach(item => selSparepart.appendChild(item.rawEl.cloneNode(true)));
    if (q && filtered.length > 0) {
      selSparepart.value = filtered[0].value;
    }
  }

  btnCari.addEventListener('click', filterSpareparts);
  searchInput.addEventListener('input', filterSpareparts);

  // Sinkronisasi Pelanggan otomatis saat Work Order dipilih
  woSelect.addEventListener('change', function () {
    const opt = woSelect.options[woSelect.selectedIndex];
    if (opt && opt.dataset.pelanggan) {
      plgSelect.value = opt.dataset.pelanggan;
    }
  });

  function updateSummaryAndHidden() {
    const total = cart.reduce((sum, it) => sum + (it.harga * it.qty), 0);
    const uang = Number(uangInput.value || 0);
    const kembali = Math.max(0, uang - total);

    totalDisp.textContent = formatRp(total);
    kembaliDisp.textContent = formatRp(kembali);

    totalHargaInput.value = total;
    totalAltInput.value = total;
    kembalianInput.value = kembali;
    itemsJsonInput.value = JSON.stringify(cart);

    // Generate hidden array inputs agar kompatibel dengan berbagai bentuk request controller Laravel
    hiddenArrayBox.innerHTML = '';
    cart.forEach((it, idx) => {
      const fields = {
        [`items[${idx}][type]`]: it.type,
        [`items[${idx}][id]`]: it.id,
        [`items[${idx}][nama]`]: it.nama,
        [`items[${idx}][harga]`]: it.harga,
        [`items[${idx}][qty]`]: it.qty,
        [`items[${idx}][subtotal]`]: it.harga * it.qty
      };
      if (it.type === 'sparepart') {
        fields[`spareparts[${idx}][id]`] = it.id;
        fields[`spareparts[${idx}][qty]`] = it.qty;
      } else {
        fields[`jasas[${idx}][id]`] = it.id;
        fields[`jasas[${idx}][qty]`] = it.qty;
      }
      Object.entries(fields).forEach(([k, v]) => {
        const inp = document.createElement('input');
        inp.type = 'hidden';
        inp.name = k;
        inp.value = v;
        hiddenArrayBox.appendChild(inp);
      });
    });
  }

  function renderCart() {
    if (cart.length === 0) {
      cartEmpty.style.display = 'block';
      cartWrap.style.display = 'none';
      cartTbody.innerHTML = '';
      updateSummaryAndHidden();
      return;
    }
    cartEmpty.style.display = 'none';
    cartWrap.style.display = 'block';
    cartTbody.innerHTML = '';

    cart.forEach((it, idx) => {
      const tr = document.createElement('tr');
      const badge = it.type === 'sparepart'
        ? '<span style="background:#eff6ff;color:#1d4ed8;padding:3px 9px;border-radius:999px;font-size:11px;font-weight:800;">Sparepart</span>'
        : '<span style="background:#ecfdf5;color:#047857;padding:3px 9px;border-radius:999px;font-size:11px;font-weight:800;">Jasa Servis</span>';

      tr.innerHTML = `
        <td>${badge}</td>
        <td><strong>${it.nama}</strong></td>
        <td>${formatRp(it.harga)}</td>
        <td>
          <div style="display:inline-flex;align-items:center;gap:6px;">
            <button type="button" data-act="dec" data-idx="${idx}" style="width:26px;height:26px;border-radius:7px;border:1px solid #bfdbfe;background:#eff6ff;color:#1d4ed8;font-weight:800;cursor:pointer;">-</button>
            <span style="min-width:20px;text-align:center;font-weight:700;">${it.qty}</span>
            <button type="button" data-act="inc" data-idx="${idx}" style="width:26px;height:26px;border-radius:7px;border:1px solid #bfdbfe;background:#eff6ff;color:#1d4ed8;font-weight:800;cursor:pointer;">+</button>
          </div>
        </td>
        <td><strong>${formatRp(it.harga * it.qty)}</strong></td>
        <td>
          <button type="button" data-act="del" data-idx="${idx}" style="padding:4px 10px;border-radius:8px;border:1px solid #fecaca;background:#fef2f2;color:#b91c1c;font-size:12px;font-weight:700;cursor:pointer;">Hapus</button>
        </td>
      `;
      cartTbody.appendChild(tr);
    });

    updateSummaryAndHidden();
  }

  cartTbody.addEventListener('click', function (e) {
    const btn = e.target.closest('button[data-act]');
    if (!btn) return;
    const idx = Number(btn.dataset.idx);
    const act = btn.dataset.act;
    if (act === 'del') {
      cart.splice(idx, 1);
    } else if (act === 'dec') {
      if (cart[idx].qty > 1) cart[idx].qty--;
      else cart.splice(idx, 1);
    } else if (act === 'inc') {
      if (cart[idx].type === 'sparepart' && cart[idx].stok > 0 && cart[idx].qty >= cart[idx].stok) {
        alert('Stok sparepart tidak mencukupi (maksimal ' + cart[idx].stok + ').');
        return;
      }
      cart[idx].qty++;
    }
    renderCart();
  });

  btnTambahSp.addEventListener('click', function () {
    const opt = selSparepart.options[selSparepart.selectedIndex];
    if (!opt || !opt.value) {
      alert('Pilih item sparepart terlebih dahulu.');
      return;
    }
    const id = opt.value;
    const nama = opt.dataset.nama || opt.textContent;
    const harga = Number(opt.dataset.harga || 0);
    const stok = Number(opt.dataset.stok || 0);
    const qty = Math.max(1, Number(qtySparepart.value || 1));

    if (stok <= 0) {
      alert('Stok "' + nama + '" habis (0).');
      return;
    }
    const existing = cart.find(c => c.type === 'sparepart' && c.id === id);
    const totalReq = (existing ? existing.qty : 0) + qty;
    if (totalReq > stok) {
      alert('Jumlah melebihi stok tersedia (' + stok + ').');
      return;
    }

    if (existing) {
      existing.qty += qty;
    } else {
      cart.push({ type: 'sparepart', id, nama, harga, qty, stok });
    }
    qtySparepart.value = 1;
    renderCart();
  });

  btnTambahJs.addEventListener('click', function () {
    const opt = selJasa.options[selJasa.selectedIndex];
    if (!opt || !opt.value) {
      alert('Pilih biaya jasa servis terlebih dahulu.');
      return;
    }
    const id = opt.value;
    const nama = opt.dataset.nama || opt.textContent;
    const harga = Number(opt.dataset.harga || 0);
    const qty = Math.max(1, Number(qtyJasa.value || 1));

    const existing = cart.find(c => c.type === 'jasa' && c.id === id);
    if (existing) {
      existing.qty += qty;
    } else {
      cart.push({ type: 'jasa', id, nama, harga, qty, stok: 999999 });
    }
    qtyJasa.value = 1;
    renderCart();
  });

  uangInput.addEventListener('input', updateSummaryAndHidden);

  formUtama.addEventListener('submit', function (e) {
    if (cart.length === 0) {
      e.preventDefault();
      alert('Tambahkan minimal 1 item sparepart atau jasa servis ke dalam nota sebelum menyimpan.');
      return;
    }
    const total = cart.reduce((sum, it) => sum + (it.harga * it.qty), 0);
    const uang = Number(uangInput.value || 0);
    if (uang < total) {
      e.preventDefault();
      alert('Uang diterima (' + formatRp(uang) + ') masih kurang dari Total Nominal (' + formatRp(total) + ').');
      return;
    }
    updateSummaryAndHidden();
  });
});
</script>
@endsection