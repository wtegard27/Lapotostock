@extends('layouts.app')

@section('title', 'Data Laptop')
@section('page-title', 'Data Laptop')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="text-muted mb-0">Kelola katalog, spesifikasi, dan stok laptop toko.</h6>
    <a href="{{ route('laptops.create') }}" class="btn btn-navy btn-sm">
        <i class="bi bi-plus-circle me-1"></i> Tambah Laptop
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
                    <th class="ps-3">Gambar</th>
                    <th>Nama Laptop</th>
                    <th>Spesifikasi Utama</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                    <th class="text-end pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($laptops as $laptop)
                    <tr>
                        <td class="ps-3" style="width: 80px;">
                            @if ($laptop->gambar)
                                <img src="{{ asset('storage/' . $laptop->gambar) }}" alt="{{ $laptop->nama_laptop }}" class="rounded" style="width: 60px; height: 45px; object-fit: cover;">
                            @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center text-muted" style="width: 60px; height: 45px;">
                                    <i class="bi bi-laptop"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold text-navy">{{ $laptop->nama_laptop }}</div>
                            <div class="small text-muted">{{ $laptop->merek->nama_merek }} • {{ $laptop->kategori->nama_kategori }}</div>
                        </td>
                        <td class="small">
                            {{ $laptop->prosesor }} | RAM {{ $laptop->ram }} GB<br>
                            <span class="text-muted">SSD {{ $laptop->storage }} GB • {{ $laptop->gpu }}</span>
                        </td>
                        <td class="fw-semibold">Rp {{ number_format($laptop->harga_jual, 0, ',', '.') }}</td>
                        <td>
                            @if ($laptop->stok == 0)
                                <span class="badge bg-danger">Habis (0)</span>
                            @elseif ($laptop->stok <= 2)
                                <span class="badge bg-warning text-dark">Menipis ({{ $laptop->stok }})</span>
                            @else
                                <span class="badge bg-success">Tersedia ({{ $laptop->stok }})</span>
                            @endif
                        </td>
                        <td class="text-end pe-3">
                            <a href="{{ route('laptops.edit', $laptop) }}" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @if (auth()->user()->role === 'owner')
                                <form action="{{ route('laptops.destroy', $laptop) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus laptop ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada data laptop. Klik tombol <strong>Tambah Laptop</strong> untuk mulai mengisi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection