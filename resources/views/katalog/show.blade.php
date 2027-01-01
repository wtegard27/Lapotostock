@extends('layouts.app')

@section('title', $laptop->nama_laptop)
@section('page-title', 'Detail Spesifikasi Laptop')

@section('content')
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show py-2 small" role="alert">
        <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card card-stat bg-white p-4">
    <div class="row g-4">
        <div class="col-md-5">
            @if ($laptop->gambar)
                <img src="{{ asset('storage/' . $laptop->gambar) }}" class="w-100 rounded-3 border" style="max-height: 320px; object-fit: cover;" alt="{{ $laptop->nama_laptop }}">
            @else
                <div class="bg-light rounded-3 d-flex align-items-center justify-content-center text-muted" style="height: 280px;">
                    <i class="bi bi-laptop fs-1 opacity-50"></i>
                </div>
            @endif
        </div>
        <div class="col-md-7">
            <div class="small text-muted mb-1">{{ $laptop->merek->nama_merek }} • {{ $laptop->kategori->nama_kategori }}</div>
            <h3 class="fw-bold text-navy mb-2">{{ $laptop->nama_laptop }}</h3>
            <h4 class="fw-bold text-success mb-3">Rp {{ number_format($laptop->harga_jual, 0, ',', '.') }}</h4>

            <table class="table table-sm table-bordered small mb-3">
                <tr><th class="bg-light w-25">Prosesor</th><td>{{ $laptop->prosesor }}</td></tr>
                <tr><th class="bg-light">RAM</th><td>{{ $laptop->ram }} GB</td></tr>
                <tr><th class="bg-light">Penyimpanan</th><td>{{ $laptop->storage }} GB</td></tr>
                <tr><th class="bg-light">GPU</th><td>{{ $laptop->gpu }}</td></tr>
                <tr><th class="bg-light">Baterai</th><td>{{ $laptop->baterai }} Wh</td></tr>
                <tr>
                    <th class="bg-light">Status Stok</th>
                    <td>
                        @if ($laptop->stok > 0)
                            <span class="badge bg-success">Tersedia ({{ $laptop->stok }} unit)</span>
                        @else
                            <span class="badge bg-danger">Stok Habis</span>
                        @endif
                    </td>
                </tr>
            </table>

            @if ($laptop->deskripsi)
                <p class="small text-muted mb-3">{{ $laptop->deskripsi }}</p>
            @endif

            <div class="d-flex gap-2">
                <a href="{{ route('katalog.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
                @if (auth()->user()->role === 'user')
                    <form action="{{ route('favorit.toggle', $laptop) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-sm {{ $isFavorit ? 'btn-danger' : 'btn-outline-danger' }}">
                            <i class="bi {{ $isFavorit ? 'bi-heart-fill' : 'bi-heart' }} me-1"></i>
                            {{ $isFavorit ? 'Hapus Favorit' : 'Simpan Favorit' }}
                        </button>
                    </form>
                @endif
            </div>
            @if (auth()->user()->role === 'user' && $laptop->stok > 0)
    <hr class="my-4">
    <h6 class="fw-bold text-navy mb-2"><i class="bi bi-calendar-plus me-1"></i> Booking Laptop Ini</h6>

    @if (session('error'))
        <div class="alert alert-danger py-2 small">{{ session('error') }}</div>
    @endif

    <form action="{{ route('bookings.store', $laptop) }}" method="POST" class="row g-2">
        @csrf
        <div class="col-md-4">
            <label class="form-label small fw-semibold mb-1">Jumlah</label>
            <input type="number" name="jumlah" class="form-control form-control-sm" min="1" max="{{ $laptop->stok }}" value="1" required>
        </div>
        <div class="col-md-8">
            <label class="form-label small fw-semibold mb-1">Rencana Tanggal Ambil</label>
            <input type="date" name="tanggal_booking" class="form-control form-control-sm" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}" required>
        </div>
        <div class="col-12">
            <label class="form-label small fw-semibold mb-1">Catatan (Opsional)</label>
            <input type="text" name="catatan" class="form-control form-control-sm" placeholder="Contoh: Ambil sore jam 4">
        </div>
        <div class="col-12 mt-2">
            <button type="submit" class="btn btn-navy btn-sm">
                <i class="bi bi-calendar-check me-1"></i> Ajukan Booking
            </button>
        </div>
    </form>
@endif
        </div>
    </div>
</div>
@endsection