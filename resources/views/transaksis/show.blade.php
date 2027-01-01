@extends('layouts.app')

@section('title', 'Nota ' . $transaksi->kode_transaksi)
@section('page-title', 'Nota Penjualan')

@section('content')
@if (session('success'))
    <div class="alert alert-success py-2 small d-print-none" role="alert">
        <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
    </div>
@endif

<div class="card card-stat bg-white p-4 mx-auto" style="max-width: 720px;">
    <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-3">
        <div>
            <h4 class="fw-bold text-navy mb-0">LaptoStock</h4>
            <p class="small text-muted mb-0">Nota Transaksi Penjualan Laptop</p>
        </div>
        <div class="text-end">
            <div class="fw-bold text-navy">{{ $transaksi->kode_transaksi }}</div>
            <div class="small text-muted">{{ \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->format('d M Y') }}</div>
        </div>
    </div>

    <div class="row mb-3 small">
        <div class="col-6">
            <span class="text-muted">Pembeli:</span><br>
            <strong class="text-navy">{{ $transaksi->nama_pembeli }}</strong>
        </div>
        <div class="col-6 text-end">
            <span class="text-muted">Dilayani oleh:</span><br>
            <strong>{{ $transaksi->user->name }}</strong>
        </div>
    </div>

    <table class="table table-bordered align-middle mb-3">
        <thead class="table-light small">
            <tr>
                <th>Laptop</th>
                <th class="text-center">Qty</th>
                <th class="text-end">Harga Satuan</th>
                <th class="text-end">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transaksi->detailTransaksis as $detail)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $detail->laptop->nama_laptop }}</div>
                        <div class="small text-muted">{{ $detail->laptop->merek->nama_merek }}</div>
                    </td>
                    <td class="text-center">{{ $detail->jumlah }}</td>
                    <td class="text-end">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                    <td class="text-end fw-semibold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" class="text-end">Total Bayar</th>
                <th class="text-end text-navy fs-5">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>

    <div class="d-flex justify-content-between align-items-center d-print-none mt-3">
        <a href="{{ route('transaksis.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
        <button onclick="window.print()" class="btn btn-navy btn-sm">
            <i class="bi bi-printer me-1"></i> Cetak Nota / PDF
        </button>
    </div>
</div>
@endsection