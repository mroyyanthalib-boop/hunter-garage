@extends('layouts.app')
@section('title', 'Kasir (POS)')
@section('greeting', 'Kasir Point of Sale')
@section('content')
    <div class="soft-card" style="margin-bottom:18px;">
        <div class="page-header">
            <div>
                <h2 class="page-title">Transaksi Kasir Baru</h2>
                <p class="page-sub">Pilih produk dan jumlah, lalu proses pembayaran untuk memotong stok &amp; mencatat kas otomatis.</p>
            </div>
            <span class="badge">POS Aktif</span>
        </div>

        <form action="{{ route('kasir.store') }}" method="POST">
            @csrf
            <div class="form-grid-3">
                <div class="field"><label>Nama Pelanggan</label><input type="text" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" placeholder="Umum"></div>
                <div class="field">
                    <label>Metode Pembayaran</label>
                    <select name="metode_pembayaran">
                        <option value="tunai">Tunai</option>
                        <option value="transfer">Transfer</option>
                        <option value="qris">QRIS</option>
                    </select>
                </div>
                <div class="field"><label>Uang Diterima (Rp)</label><input type="number" name="uang_diterima" value="{{ old('uang_diterima', 0) }}" min="0" required></div>
            </div>

            <div class="field">
                <label>Daftar Item Belanja</label>
                <div id="items-wrap">
                    <div class="kasir-row" style="display:grid;grid-template-columns:1fr 130px;gap:10px;margin-bottom:10px;">
                        <select name="items[0][produk_id]" required>
                            <option value="">-- Pilih Produk --</option>
                            @foreach($produks as $p)
                                <option value="{{ $p->id }}">{{ $p->nama_produk }} (Stok: {{ $p->stok }}) - Rp {{ number_format($p->harga_jual, 0, ',', '.') }}</option>
                            @endforeach
                        </select>
                        <input type="number" name="items[0][qty]" value="1" min="1" required>
                    </div>
                </div>
                <button type="button" class="btn btn-sm btn-soft" onclick="addRow()">+ Tambah Item</button>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Proses Transaksi</button>
            </div>
        </form>
    </div>

    <div class="soft-card">
        <div class="section-head">
            <h2 class="section-title">Riwayat Transaksi Terakhir</h2>
            <span class="badge">{{ $transaksis->count() }} Invoice</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Invoice</th><th>Pelanggan</th><th>Total Bayar</th><th>Diterima</th><th>Kembalian</th></tr></thead>
                <tbody>
                    @forelse($transaksis as $trx)
                        <tr>
                            <td style="font-weight:600;color:#2563eb;">{{ $trx->no_invoice }}</td>
                            <td>{{ $trx->nama_pelanggan }}</td>
                            <td style="font-weight:600;">Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($trx->uang_diterima, 0, ',', '.') }}</td>
                            <td style="font-weight:600;">Rp {{ number_format($trx->kembalian, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" style="color:#64748b;text-align:center;padding:22px;">Belum ada transaksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        let rowIdx = 1;
        const optionsHtml = `@foreach($produks as $p)<option value="{{ $p->id }}">{{ addslashes($p->nama_produk) }} (Stok: {{ $p->stok }}) - Rp {{ number_format($p->harga_jual, 0, ',', '.') }}</option>@endforeach`;
        function addRow() {
            const wrap = document.getElementById('items-wrap');
            const div = document.createElement('div');
            div.className = 'kasir-row';
            div.style.cssText = 'display:grid;grid-template-columns:1fr 130px;gap:10px;margin-bottom:10px;animation:popRow 0.3s cubic-bezier(0.22, 1, 0.36, 1) both;';
            div.innerHTML = `<select name="items[${rowIdx}][produk_id]" required><option value="">-- Pilih Produk --</option>${optionsHtml}</select><input type="number" name="items[${rowIdx}][qty]" value="1" min="1" required>`;
            wrap.appendChild(div);
            rowIdx++;
        }
    </script>
@endsection