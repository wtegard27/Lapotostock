@extends('layouts.app')

@section('title', 'Data Karyawan')
@section('page-title', 'Manajemen Karyawan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="text-muted mb-0">Kelola akun petugas toko (role karyawan).</h6>
    <a href="{{ route('karyawans.create') }}" class="btn btn-navy btn-sm">
        <i class="bi bi-plus-circle me-1"></i> Tambah Karyawan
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
                    <th class="ps-3">#</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Terdaftar</th>
                    <th class="text-end pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($karyawans as $karyawan)
                    <tr>
                        <td class="ps-3 small text-muted">{{ $loop->iteration + ($karyawans->currentPage() - 1) * $karyawans->perPage() }}</td>
                        <td class="fw-semibold text-navy small">{{ $karyawan->name }}</td>
                        <td class="small">{{ $karyawan->email }}</td>
                        <td class="small text-muted">{{ $karyawan->created_at->format('d/m/Y') }}</td>
                        <td class="text-end pe-3">
                            <a href="{{ route('karyawans.edit', $karyawan) }}" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('karyawans.destroy', $karyawan) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus akun karyawan ini?');">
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
                        <td colspan="5" class="text-center py-4 text-muted small">Belum ada akun karyawan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($karyawans->hasPages())
        <div class="p-3 border-top">
            {{ $karyawans->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection