@extends('layouts.app')

@section('title', 'Manajemen Stok')
@section('page-title', 'Manajemen Stok (Masuk & Keluar)')

@section('content')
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

<div class="row g-4">
    <!-- Form Catat Stok Masuk / Keluar -->
    <div class="col-lg-4">
        <div class="card card-stat bg-white p-4">
            <h6 class="fw-bold text-navy mb-3"><i class="bi bi-arrow-left-right me-1"></i> Catat Perubahan Stok</h6>
            <form action="{{ route('stoks.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-navy">Pilih Laptop</label>
                    <select name="laptop_id" class="form-select" required>
                        <option value="">-- Pilih Laptop --</option>
                        @foreach ($laptops as $laptop)
                            <option value="{{ $laptop->id }}" {{ old('laptop_id') == $laptop->id ? 'selected' : '' }}>
                                {{ $laptop->nama_laptop }} (Sisa: {{ $laptop->stok }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-navy">Jenis Perubahan</label>
                    <select name="jenis" class="form-select" required>
                        <option value="masuk" {{ old('jenis') == 'masuk' ? 'selected' : '' }}>Stok Masuk (+)</option>
                        <option value="keluar" {{ old('jenis') == 'keluar' ? 'selected' : '' }}>Stok Keluar (-)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-navy">Jumlah Unit</label>
                    <input type="number" name="jumlah" class="form-control" min="1" value="{{ old('jumlah', 1) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-navy">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="2" placeholder="Contoh: Restock supplier / Barang rusak">{{ old('keterangan') }}</textarea>
                </div>

                <button type="submit" class="btn btn-navy w-100">
                    <i class="bi bi-save me-1"></i> Simpan Perubahan Stok
                </button>
            </form>
        </div>
    </div>

    <!-- Tabel Riwayat Stok -->
    <div class="col-lg-8">
        <div class="card card-stat bg-white overflow-hidden">
            <div class="p-3 border-bottom">
                <h6 class="fw-bold text-navy mb-0"><i class="bi bi-clock-history me-1"></i> Riwayat Stok Masuk & Keluar</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Waktu</th>
                            <th>Laptop</th>
                            <th>Jenis</th>
                            <th>Jumlah</th>
                            <th>Petugas</th>
                            <th class="pe-3">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($riwayats as $riwayat)
                            <tr>
                                <td class="ps-3 small text-muted">{{ $riwayat->created_at->format('d/m/Y H:i') }}</td>
                                <td class="fw-semibold text-navy small">{{ $riwayat->laptop->nama_laptop }}</td>
                                <td>
                                    @if ($riwayat->jenis === 'masuk')
                                        <span class="badge bg-success">Masuk</span>
                                    @else
                                        <span class="badge bg-danger">Keluar</span>
                                    @endif
                                </td>
                                <td class="fw-bold">{{ $riwayat->jenis === 'masuk' ? '+' : '-' }}{{ $riwayat->jumlah }}</td>
                                <td class="small">{{ $riwayat->user->name }}</td>
                                <td class="small text-muted pe-3">{{ $riwayat->keterangan ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted small">Belum ada riwayat perubahan stok.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($riwayats->hasPages())
                <div class="p-3 border-top">
                    {{ $riwayats->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection