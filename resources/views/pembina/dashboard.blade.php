@extends('layouts.app')
@section('title', 'Dashboard Analitik')
@section('greeting', 'Dashboard Keuangan & Analitik (Pembina)')
@section('content')
    <div class="kpi-row">
        <div class="soft-card"><div class="kpi-label">Total Omzet</div><div class="kpi-num">Rp {{ number_format($omzet, 0, ',', '.') }}</div></div>
        <div class="soft-card"><div class="kpi-label">Laba Kotor</div><div class="kpi-num">Rp {{ number_format($labaKotor, 0, ',', '.') }}</div></div>
        <div class="soft-card"><div class="kpi-label">Biaya Operasional</div><div class="kpi-num">Rp {{ number_format($biayaOperasional, 0, ',', '.') }}</div></div>
        <div class="soft-card"><div class="kpi-label">Laba Bersih Real-Time</div><div class="kpi-num" style="color:#1d4ed8;">Rp {{ number_format($labaBersih, 0, ',', '.') }}</div></div>
    </div>

    <div class="form-grid-2">
        <div class="soft-card">
            <h3 style="margin:0 0 10px;font-size:15px;">Perbandingan Jasa Servis vs Sparepart</h3>
            @php
                $tot = max(1, $pendapatanSparepart + $pendapatanJasa);
                $pSp = round(($pendapatanSparepart / $tot) * 100);
                $pJs = round(($pendapatanJasa / $tot) * 100);
            @endphp
            <div style="margin-bottom:12px;">
                <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:5px;"><span>Penjualan Sparepart</span><strong>Rp {{ number_format($pendapatanSparepart, 0, ',', '.') }} ({{ $pSp }}%)</strong></div>
                <div style="height:10px;background:#dbeafe;border-radius:999px;"><div style="width:{{ $pSp }}%;height:100%;background:#2563eb;border-radius:999px;"></div></div>
            </div>
            <div>
                <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:5px;"><span>Pendapatan Jasa Servis</span><strong>Rp {{ number_format($pendapatanJasa, 0, ',', '.') }} ({{ $pJs }}%)</strong></div>
                <div style="height:10px;background:#dbeafe;border-radius:999px;"><div style="width:{{ $pJs }}%;height:100%;background:#60a5fa;border-radius:999px;"></div></div>
            </div>
        </div>

        <div class="soft-card">
            <h3 style="margin:0 0 10px;font-size:15px;">Tren Omzet Harian</h3>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Tanggal</th><th>Omzet</th></tr></thead>
                    <tbody>
                        @forelse($tren as $row)
                            <tr><td>{{ $row->label }}</td><td style="font-weight:600;">Rp {{ number_format($row->total, 0, ',', '.') }}</td></tr>
                        @empty
                            <tr><td colspan="2" style="color:#64748b;">Belum ada data transaksi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>




@endsection
