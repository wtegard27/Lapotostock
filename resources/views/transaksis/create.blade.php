@extends('layouts.app')

@section('title', 'Transaksi Baru')
@section('page-title', 'Input Transaksi Penjualan')

@section('content')
@if (session('error'))
    <div class="alert alert-danger py-2 small" role="alert">
        <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
    </div>
@endif

<div class="card card-stat bg-white p-4" style="max-width: 650px;">
    <form action="{{ route('transaksis.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label small fw-semibold text-navy">Nama Pembeli</label>
            <input type="text" name="nama_pembeli" class="form-control" value="{{ old('nama_pembeli') }}" placeholder="Masukkan nama pelanggan" required>
        </div>

        <div class="mb-3">
            <label class="form-label small fw-semibold text-navy">Pilih Laptop (Stok Tersedia)</label>
            <select name="laptop_id" class="form-select" required>
                <option value="">-- Pilih Laptop --</option>
                @foreach ($laptops as $laptop)
                    <option value="{{ $laptop->id }}" {{ old('laptop_id') == $laptop->id ? 'selected' : '' }}>
                        {{ $laptop->nama_laptop }} — Rp {{ number_format($laptop->harga_jual, 0, ',', '.') }} (Stok: {{ $laptop->stok }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label class="form-label small fw-semibold text-navy">Jumlah Unit</label>
                <input type="number" name="jumlah" class="form-control" min="1" value="{{ old('jumlah', 1) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold text-navy">Tanggal Transaksi</label>
                <input type="date" name="tanggal_transaksi" class="form-control" value="{{ old('tanggal_transaksi', date('Y-m-d')) }}" required>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-navy">
                <i class="bi bi-check-circle me-1"></i> Proses Transaksi
            </button>
            <a href="{{ route('transaksis.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection