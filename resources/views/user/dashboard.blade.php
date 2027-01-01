@extends('layouts.app')

@section('title', 'Beranda Pelanggan')
@section('page-title', 'Beranda Pelanggan')

@section('content')
<div class="card card-stat bg-navy text-white p-4 mb-4">
    <h4 class="fw-bold mb-1">Bingung Memilih Laptop?</h4>
    <p class="text-white-50 mb-3">Gunakan fitur rekomendasi otomatis berbasis metode SAW untuk mendapatkan laptop paling sesuai dengan kebutuhan dan budget kamu.</p>
    <div>
        <a href="#" class="btn btn-light text-navy fw-semibold btn-sm">
            <i class="bi bi-stars me-1"></i> Mulai Rekomendasi Laptop
        </a>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card card-stat p-3 bg-white">
            <p class="text-muted small mb-1">Laptop Tersedia</p>
            <h4 class="fw-bold text-navy mb-0">{{ $totalLaptopTersedia }}</h4>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-stat p-3 bg-white">
            <p class="text-muted small mb-1">Favorit Saya</p>
            <h4 class="fw-bold text-danger mb-0">{{ $totalFavorit }}</h4>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-stat p-3 bg-white">
            <p class="text-muted small mb-1">Booking Saya</p>
            <h4 class="fw-bold text-primary mb-0">{{ $totalBooking }}</h4>
        </div>
    </div>
</div>
@endsection