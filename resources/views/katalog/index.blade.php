@extends('layouts.app')

@section('title', 'Katalog Laptop')
@section('page-title', 'Katalog Laptop')

@section('content')
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show py-2 small" role="alert">
        <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Form Pencarian & Filter -->
<div class="card card-stat bg-white p-3 mb-4">
    <form action="{{ route('katalog.index') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small fw-semibold text-navy mb-1">Cari Laptop</label>
            <input type="text" name="q" class="form-control form-control-sm" value="{{ request('q') }}" placeholder="Nama laptop...">
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold text-navy mb-1">Merek</label>
            <select name="merek_id" class="form-select form-select-sm">
                <option value="">Semua Merek</option>
                @foreach ($mereks as $merek)
                    <option value="{{ $merek->id }}" {{ request('merek_id') == $merek->id ? 'selected' : '' }}>{{ $merek->nama_merek }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold text-navy mb-1">Harga Maksimal (Rp)</label>
            <input type="number" name="harga_max" class="form-control form-control-sm" value="{{ request('harga_max') }}" placeholder="Contoh: 10000000">
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold text-navy mb-1">RAM Minimal</label>
            <select name="ram_min" class="form-select form-select-sm">
                <option value="">Semua</option>
                @foreach ([4, 8, 16, 32] as $ram)
                    <option value="{{ $ram }}" {{ request('ram_min') == $ram ? 'selected' : '' }}>≥ {{ $ram }} GB</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-navy btn-sm w-100"><i class="bi bi-search me-1"></i> Filter</button>
            <a href="{{ route('katalog.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
        </div>
    </form>
</div>

<!-- Grid Kartu Produk -->
<div class="row g-3">
    @forelse ($laptops as $laptop)
        <div class="col-sm-6 col-lg-4">
            <div class="card card-stat bg-white h-100 overflow-hidden d-flex flex-column">
                <div class="position-relative">
                    @if ($laptop->gambar)
                        <img src="{{ asset('storage/' . $laptop->gambar) }}" class="w-100" style="height: 180px; object-fit: cover;" alt="{{ $laptop->nama_laptop }}">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center text-muted" style="height: 180px;">
                            <i class="bi bi-laptop fs-1 opacity-50"></i>
                        </div>
                    @endif

                    @if (auth()->user()->role === 'user')
                        <form action="{{ route('favorit.toggle', $laptop) }}" method="POST" class="position-absolute top-0 end-0 m-2">
                            @csrf
                            <button type="submit" class="btn btn-sm rounded-circle shadow-sm {{ in_array($laptop->id, $favoritIds) ? 'btn-danger' : 'btn-light' }}">
                                <i class="bi {{ in_array($laptop->id, $favoritIds) ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                            </button>
                        </form>
                    @endif
                </div>

                <div class="p-3 flex-grow-1 d-flex flex-column">
                    <div class="small text-muted mb-1">{{ $laptop->merek->nama_merek }} • {{ $laptop->kategori->nama_kategori }}</div>
                    <h6 class="fw-bold text-navy mb-2">{{ $laptop->nama_laptop }}</h6>
                    <p class="small text-muted mb-2">
                        {{ $laptop->prosesor }}<br>
                        RAM {{ $laptop->ram }} GB • SSD {{ $laptop->storage }} GB
                    </p>
                    <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-bold text-navy">Rp {{ number_format($laptop->harga_jual, 0, ',', '.') }}</div>
                            @if ($laptop->stok == 0)
                                <span class="badge bg-danger small">Habis</span>
                            @elseif ($laptop->stok <= 2)
                                <span class="badge bg-warning text-dark small">Sisa {{ $laptop->stok }}</span>
                            @else
                                <span class="badge bg-success small">Stok {{ $laptop->stok }}</span>
                            @endif
                        </div>
                        <a href="{{ route('katalog.show', $laptop) }}" class="btn btn-outline-primary btn-sm">Detail</a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card card-stat bg-white p-5 text-center text-muted">
                <i class="bi bi-search fs-1 opacity-50 mb-2"></i>
                <p class="mb-0">Tidak ada laptop yang sesuai dengan filter pencarian.</p>
            </div>
        </div>
    @endforelse
</div>

@if ($laptops->hasPages())
    <div class="mt-4 d-flex justify-content-center">
        {{ $laptops->links('pagination::bootstrap-5') }}
    </div>
@endif
@endsection