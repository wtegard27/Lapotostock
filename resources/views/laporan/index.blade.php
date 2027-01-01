@extends('layouts.app')

@section('title', 'Laporan Penjualan')
@section('page-title', 'Laporan Penjualan')

@section('content')
<!-- Filter Tanggal -->
<div class="card card-stat bg-white p-3 mb-4 d-print-none">
    <form action="{{ route('laporan.index') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small fw-semibold text-navy mb-1">Tanggal Mulai</label>
            <input type="date" name="mulai" class="form-control form-control-sm" value="{{ $mulai }}" required>
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold text-navy mb-1">Tanggal Selesai</label>
            <input type="date" name="selesai" class="form-control form-control-sm" value="{{ $selesai }}" required>
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-navy btn-sm flex-grow-1">
                <i class="bi bi-filter me-1"></i> Tampilkan
            </button>
            <button type="button" onclick="window.print()" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-printer me-1"></i> Cetak / PDF
            </button>
        </div>
    </form>
</div>

<!-- Ringkasan Laporan -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card card-stat bg-white p-3">
            <div class="small text-muted">Total Transaksi</div>
            <div class="fs-4 fw-bold text-navy">{{ $totalTransaksi }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-stat bg-white p-3">
            <div class="small text-muted">Total Omzet</div>
            <div class="fs-4 fw-bold text-primary">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-stat bg-white p-3">
            <div class="small text-muted">Total Keuntungan</div>
            <div class="fs-4 fw-bold text-success">Rp {{ number_format($totalKeuntungan, 0, ',', '.') }}</div>
        </div>
    </div>
</div>

<!-- Tabel Detail Laporan -->
<div class="card card-stat bg-white overflow-hidden">
    <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
        <h6 class="fw-bold text-navy mb-0">Periode: {{ \Carbon\Carbon::parse($mulai)->format('d/m/Y') }} – {{ \Carbon\Carbon::parse($selesai)->format('d/m/Y') }}</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Kode</th>
                    <th>Tanggal</th>
                    <th>Pembeli</th>
                    <th>Kasir</th>
                    <th class="text-end">Total Harga</th>
                    <th class="text-end pe-3">Keuntungan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transaksis as $trx)
                    <tr>
                        <td class="ps-3 fw-semibold text-navy">{{ $trx->kode_transaksi }}</td>
                        <td>{{ \Carbon\Carbon::parse($trx->tanggal_transaksi)->format('d/m/Y') }}</td>
                        <td>{{ $trx->nama_pembeli }}</td>
                        <td class="text-muted">{{ $trx->user->name }}</td>
                        <td class="text-end">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                        <td class="text-end pe-3 text-success fw-semibold">Rp {{ number_format($trx->total_keuntungan, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Tidak ada transaksi pada periode tanggal ini.</td>
                    </tr>
                @endforelse
            </tbody>
            @if ($transaksis->isNotEmpty())
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td colspan="4" class="text-end">TOTAL</td>
                        <td class="text-end">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</td>
                        <td class="text-end pe-3 text-success">Rp {{ number_format($totalKeuntungan, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection