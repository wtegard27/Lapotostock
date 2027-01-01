@extends('layouts.app')

@section('title', 'Dashboard Karyawan')
@section('page-title', 'Dashboard Karyawan')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card card-stat p-3 bg-white">
            <p class="text-muted small mb-1">Total Laptop</p>
            <h4 class="fw-bold text-navy mb-0">{{ $totalLaptop }}</h4>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card card-stat p-3 bg-white">
            <p class="text-muted small mb-1">Stok Menipis</p>
            <h4 class="fw-bold text-danger mb-0">{{ $stokMenipis }}</h4>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card card-stat p-3 bg-white">
            <p class="text-muted small mb-1">Booking Menunggu</p>
            <h4 class="fw-bold text-warning mb-0">{{ $bookingMenunggu }}</h4>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card card-stat p-3 bg-white">
            <p class="text-muted small mb-1">Transaksi Hari Ini</p>
            <h4 class="fw-bold text-success mb-0">{{ $transaksiHariIni }}</h4>
        </div>
    </div>
</div>

<div class="card card-stat bg-white p-4">
    <h6 class="fw-bold text-navy mb-2">Selamat Datang, {{ auth()->user()->name }}</h6>
    <p class="text-muted mb-0">Gunakan menu di samping untuk mencatat stok masuk/keluar, memproses transaksi penjualan, dan mengelola booking pelanggan.</p>
</div>
@endsection