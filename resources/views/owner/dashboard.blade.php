@extends('layouts.app')

@section('title', 'Dashboard Owner')
@section('page-title', 'Dashboard Owner')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="card card-stat p-3 bg-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted small mb-1">Total Laptop</p>
                    <h4 class="fw-bold text-navy mb-0">{{ $totalLaptop }}</h4>
                </div>
                <i class="bi bi-laptop fs-2 text-navy opacity-75"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card card-stat p-3 bg-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted small mb-1">Total Karyawan</p>
                    <h4 class="fw-bold text-navy mb-0">{{ $totalKaryawan }}</h4>
                </div>
                <i class="bi bi-people fs-2 text-primary opacity-75"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card card-stat p-3 bg-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted small mb-1">Stok Menipis</p>
                    <h4 class="fw-bold text-danger mb-0">{{ $stokMenipis }}</h4>
                </div>
                <i class="bi bi-exclamation-triangle fs-2 text-danger opacity-75"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card card-stat p-3 bg-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted small mb-1">Pendapatan</p>
                    <h5 class="fw-bold text-success mb-0">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h5>
                </div>
                <i class="bi bi-cash-stack fs-2 text-success opacity-75"></i>
            </div>
        </div>
    </div>
</div>

<div class="card card-stat bg-white p-4">
    <h6 class="fw-bold text-navy mb-3">Grafik Penjualan Bulanan</h6>
    <canvas id="salesChart" height="95"></canvas>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx, {
        type: 'line', // atau 'bar' sesuai tampilanmu
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: [{
                label: 'Total Penjualan (Rp)',
                data: @json($dataGrafik),
                borderColor: '#1e3a8a',
                backgroundColor: 'rgba(30, 58, 138, 0.15)',
                borderWidth: 2,
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
@endpush