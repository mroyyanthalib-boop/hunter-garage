@extends('layouts.app')
@section('title', 'Keuangan')
@section('greeting', 'Buku Kas & Keuangan')
@section('content')
    <div class="kpi-row">
        <div class="soft-card">
            <div class="kpi-head">
                <div>
                    <div class="kpi-label">Total Pemasukan</div>
                    <div class="kpi-num" data-countup="{{ (int) $totalPemasukan }}" data-prefix="Rp ">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
                </div>
                <div class="kpi-icon">+</div>
            </div>
        </div>
        <div class="soft-card">
            <div class="kpi-head">
                <div>
                    <div class="kpi-label">Total Pengeluaran</div>
                    <div class="kpi-num" data-countup="{{ (int) $totalPengeluaran }}" data-prefix="Rp ">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</div>
                </div>
                <div class="kpi-icon">−</div>
            </div>
        </div>
        <div class="soft-card">
            <div class="kpi-head">
                <div>
                    <div class="kpi-label">Saldo Kas</div>
                    <div class="kpi-num" data-countup="{{ (int) $saldo }}" data-prefix="Rp ">Rp {{ number_format($saldo, 0, ',', '.') }}</div>
                </div>
                <div class="kpi-icon">◈</div>
            </div>
        </div>
    </div>

    <div class="soft-card">
        <div class="page-header">
            <div>
                <h2 class="page-title">Catatan Kas Masuk &amp; Keluar</h2>
                <p class="page-sub">Termasuk pemasukan otomatis dari transaksi kasir maupun input manual.</p>
            </div>
            <a href="{{ route('keuangans.create') }}" class="btn">+ Catat Kas</a>
        </div>

        <div class="table-wrap">
            <table>
                <thead><tr><th>Tanggal</th><th>Tipe</th><th>Kategori</th><th>Nominal</th><th>Keterangan</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($keuangans as $k)
                        <tr>
                            <td style="white-space:nowrap;">{{ $k->tanggal }}</td>
                            <td><span class="badge">{{ ucfirst($k->tipe) }}</span></td>
                            <td>{{ $k->kategori ?? '-' }}</td>
                            <td style="font-weight:600;white-space:nowrap;">Rp {{ number_format($k->nominal, 0, ',', '.') }}</td>
                            <td>{{ $k->keterangan ?? '-' }}</td>
                            <td>
                                <form action="{{ route('keuangans.destroy', $k) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus catatan ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-soft">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" style="color:#64748b;text-align:center;padding:22px;">Belum ada catatan keuangan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection