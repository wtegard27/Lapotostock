@extends('layouts.app')

@section('title', 'Transaksi Penjualan')
@section('page-title', 'Transaksi Penjualan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="text-muted mb-0">Riwayat penjualan dan cetak nota transaksi.</h6>
    <a href="{{ route('transaksis.create') }}" class="btn btn-navy btn-sm">
        <i class="bi bi-plus-circle me-1"></i> Transaksi Baru
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show py-2 small" role="alert">
        <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card card-stat bg-white overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Kode</th>
                    <th>Tanggal</th>
                    <th>Pembeli</th>
                    <th>Kasir</th>
                    <th>Total Harga</th>
                    @if (auth()->user()->role === 'owner')
                        <th>Keuntungan</th>
                    @endif
                    <th class="text-end pe-3">Nota</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transaksis as $trx)
                    <tr>
                        <td class="ps-3 fw-semibold text-navy small">{{ $trx->kode_transaksi }}</td>
                        <td class="small">{{ \Carbon\Carbon::parse($trx->tanggal_transaksi)->format('d/m/Y') }}</td>
                        <td class="small">{{ $trx->nama_pembeli }}</td>
                        <td class="small text-muted">{{ $trx->user->name }}</td>
                        <td class="fw-semibold">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                        @if (auth()->user()->role === 'owner')
                            <td class="text-success fw-semibold small">Rp {{ number_format($trx->total_keuntungan, 0, ',', '.') }}</td>
                        @endif
                        <td class="text-end pe-3">
                            <a href="{{ route('transaksis.show', $trx) }}" class="btn btn-outline-navy btn-sm">
                                <i class="bi bi-printer"></i> Nota
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->role === 'owner' ? 7 : 6 }}" class="text-center py-4 text-muted small">
                            Belum ada transaksi penjualan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($transaksis->hasPages())
        <div class="p-3 border-top">
            {{ $transaksis->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection