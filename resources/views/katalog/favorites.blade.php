@extends('layouts.app')

@section('title', 'Laptop Favorit')
@section('page-title', 'Laptop Favorit Saya')

@section('content')
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show py-2 small" role="alert">
        <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-3">
    @forelse ($favorites as $fav)
        @php $laptop = $fav->laptop; @endphp
        <div class="col-sm-6 col-lg-4">
            <div class="card card-stat bg-white h-100 overflow-hidden p-3 d-flex flex-column">
                <div class="small text-muted">{{ $laptop->merek->nama_merek }} • {{ $laptop->kategori->nama_kategori }}</div>
                <h6 class="fw-bold text-navy mb-1">{{ $laptop->nama_laptop }}</h6>
                <div class="small text-muted mb-2">{{ $laptop->prosesor }} • RAM {{ $laptop->ram }} GB</div>
                <div class="fw-bold text-success mb-3">Rp {{ number_format($laptop->harga_jual, 0, ',', '.') }}</div>
                <div class="mt-auto d-flex gap-2">
                    <a href="{{ route('katalog.show', $laptop) }}" class="btn btn-outline-primary btn-sm flex-grow-1">Detail</a>
                    <form action="{{ route('favorit.toggle', $laptop) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card card-stat bg-white p-5 text-center text-muted">
                <i class="bi bi-heart fs-1 opacity-50 mb-2"></i>
                <p class="mb-3">Belum ada laptop favorit yang disimpan.</p>
                <div>
                    <a href="{{ route('katalog.index') }}" class="btn btn-navy btn-sm">Jelajahi Katalog</a>
                </div>
            </div>
        </div>
    @endforelse
</div>
@endsection