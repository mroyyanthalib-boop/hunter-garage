@extends('layouts.app')
@section('title', 'Overview')
@section('greeting', 'Selamat Datang, Kasir')
@section('content')
    @php
        $persenPemasukan = $totalPemasukan > 0 ? min(100, max(0, round(($saldoBersih / max(1, $totalPemasukan)) * 100))) : 0;
        $persenPengeluaran = $totalPemasukan > 0 ? min(100, max(0, round(($pengeluaran / max(1, $totalPemasukan)) * 100))) : 0;
        $persenStokAman = $totalProduk > 0 ? min(100, max(0, round((max(0, $totalProduk - $stokMenipis->count()) / max(1, $totalProduk)) * 100))) : 0;
    @endphp

    <div class="kpi-row">
        <div class="soft-card">
            <div class="kpi-head">
                <div>
                    <div class="kpi-label">Total Produk</div>
                    <div class="kpi-num" data-countup="{{ (int) $totalProduk }}">{{ number_format($totalProduk, 0, ',', '.') }}</div>
                </div>
                <div class="kpi-icon">▣</div>
            </div>
            <div class="kpi-sub">{{ $stokMenipis->count() }} item stok menipis</div>
        </div>

        <div class="soft-card">
            <div class="kpi-head">
                <div>
                    <div class="kpi-label">Total Transaksi</div>
                    <div class="kpi-num" data-countup="{{ (int) $totalTransaksi }}">{{ number_format($totalTransaksi, 0, ',', '.') }}</div>
                </div>
                <div class="kpi-icon">⇄</div>
            </div>
            <div class="kpi-sub">Pemasukan: Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
        </div>

        <div class="soft-card">
            <div class="kpi-head">
                <div>
                    <div class="kpi-label">Saldo Bersih</div>
                    <div class="kpi-num" data-countup="{{ (int) $saldoBersih }}" data-prefix="Rp ">Rp {{ number_format($saldoBersih, 0, ',', '.') }}</div>
                </div>
                <div class="kpi-icon">◈</div>
            </div>
            <div class="kpi-sub">Pengeluaran: Rp {{ number_format($pengeluaran, 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="bento-2">
        <div class="soft-card">
            <div class="section-head">
                <div>
                    <div class="kpi-label">Arus Kas &amp; Omzet</div>
                    <div class="kpi-num" style="font-size:26px;margin-top:4px;" data-countup="{{ (int) $totalPemasukan }}" data-prefix="Rp ">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
                </div>
                <span class="badge">Real-time</span>
            </div>
            <svg viewBox="0 0 500 130" style="width:100%;height:130px;display:block;margin-top:8px;">
                <defs>
                    <linearGradient id="softWave" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#3b82f6" stop-opacity="0.35"/>
                        <stop offset="100%" stop-color="#3b82f6" stop-opacity="0.02"/>
                    </linearGradient>
                </defs>
                <path class="wave-area" d="M 0 95 Q 70 38, 140 76 T 280 54 T 420 70 L 500 40 L 500 130 L 0 130 Z" fill="url(#softWave)"/>
                <path class="wave-line" d="M 0 95 Q 70 38, 140 76 T 280 54 T 420 70 L 500 40" fill="none" stroke="#2563eb" stroke-width="3" stroke-linecap="round"/>
            </svg>
        </div>

        <div class="soft-card">
            <div class="section-head">
                <h2 class="section-title">Transaksi Hari Ini</h2>
                <a href="{{ route('kasir.index') }}" class="section-link">Buka kasir</a>
            </div>
            <div class="table-wrap">
                <table>
                    <tbody>
                        @forelse($transaksiTerbaru->take(4) as $trx)
                            <tr>
                                <td style="font-weight:600;color:#2563eb;white-space:nowrap;">{{ $trx->created_at->format('H:i') }}</td>
                                <td>{{ $trx->nama_pelanggan }}</td>
                                <td style="text-align:right;font-weight:700;color:#0f172a;white-space:nowrap;">Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" style="color:#64748b;">Belum ada transaksi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="bento-2">
        <div class="soft-card">
            <div class="section-head">
                <h2 class="section-title">Riwayat Invoice Terbaru</h2>
                <a href="{{ route('keuangans.index') }}" class="section-link">Lihat kas</a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>Invoice</th><th>Pelanggan</th><th>Metode</th><th>Total</th></tr>
                    </thead>
                    <tbody>
                        @forelse($transaksiTerbaru as $trx)
                            <tr>
                                <td style="font-weight:600;">{{ $trx->no_invoice }}</td>
                                <td>{{ $trx->nama_pelanggan }}</td>
                                <td><span class="badge">{{ strtoupper($trx->metode_pembayaran) }}</span></td>
                                <td style="font-weight:600;">Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" style="color:#64748b;">Belum ada data transaksi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="soft-card">
            <div class="section-head">
                <h2 class="section-title">Ringkasan Kas &amp; Stok</h2>
                <span class="badge">Ringkasan</span>
            </div>

            <div style="margin-bottom:15px;">
                <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:6px;">
                    <span style="font-weight:600;">Rasio Saldo Bersih</span>
                    <span style="color:#2563eb;font-weight:600;">{{ $persenPemasukan }}%</span>
                </div>
                <div style="height:8px;background:#e0edff;border-radius:999px;overflow:hidden;">
                    <div class="bar-fill" data-target="{{ $persenPemasukan }}%" style="width:0%;height:100%;background:#3b82f6;border-radius:999px;"></div>
                </div>
            </div>

            <div style="margin-bottom:15px;">
                <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:6px;">
                    <span style="font-weight:600;">Porsi Pengeluaran</span>
                    <span style="color:#2563eb;font-weight:600;">{{ $persenPengeluaran }}%</span>
                </div>
                <div style="height:8px;background:#e0edff;border-radius:999px;overflow:hidden;">
                    <div class="bar-fill" data-target="{{ $persenPengeluaran }}%" style="width:0%;height:100%;background:#60a5fa;border-radius:999px;"></div>
                </div>
            </div>

            <div>
                <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:6px;">
                    <span style="font-weight:600;">Stok Produk Aman</span>
                    <span style="color:#2563eb;font-weight:600;">{{ $persenStokAman }}%</span>
                </div>
                <div style="height:8px;background:#e0edff;border-radius:999px;overflow:hidden;">
                    <div class="bar-fill" data-target="{{ $persenStokAman }}%" style="width:0%;height:100%;background:#2563eb;border-radius:999px;"></div>
                </div>
            </div>
        </div>
    </div>


@endsection
