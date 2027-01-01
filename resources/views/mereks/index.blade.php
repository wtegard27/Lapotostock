@extends('layouts.app')

@section('title', 'Data Merek')
@section('page-title', 'Data Merek Laptop')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="text-muted mb-0">Kelola daftar merek laptop yang tersedia di toko.</h6>
    <a href="{{ route('mereks.create') }}" class="btn btn-navy btn-sm">
        <i class="bi bi-plus-circle me-1"></i> Tambah Merek
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show py-2 small" role="alert">
        <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show py-2 small" role="alert">
        <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card card-stat bg-white overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3" style="width: 60px;">#</th>
                    <th>Nama Merek</th>
                    <th>Jumlah Laptop</th>
                    <th class="text-end pe-3" style="width: 150px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($mereks as $merek)
                    <tr>
                        <td class="ps-3 small text-muted">{{ $loop->iteration + ($mereks->currentPage() - 1) * $mereks->perPage() }}</td>
                        <td class="fw-semibold text-navy small">{{ $merek->nama_merek }}</td>
                        <td>
                            <span class="badge bg-light text-navy border">{{ $merek->laptops_count }} laptop</span>
                        </td>
                        <td class="text-end pe-3">
                            <a href="{{ route('mereks.edit', $merek) }}" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('mereks.destroy', $merek) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus merek ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted small">Belum ada data merek.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($mereks->hasPages())
        <div class="p-3 border-top">
            {{ $mereks->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection