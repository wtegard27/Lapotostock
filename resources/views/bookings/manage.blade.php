@extends('layouts.app')

@section('title', 'Kelola Booking Pelanggan')
@section('page-title', 'Booking Pelanggan')

@section('content')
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
                    <th class="ps-3">Pelanggan</th>
                    <th>Laptop</th>
                    <th>Jumlah</th>
                    <th>Tanggal Ambil</th>
                    <th>Catatan</th>
                    <th>Status</th>
                    <th class="pe-3" style="width: 220px;">Ubah Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $booking)
                    <tr>
                        <td class="ps-3">
                            <div class="fw-semibold text-navy small">{{ $booking->user->name }}</div>
                            <div class="small text-muted">{{ $booking->user->email }}</div>
                        </td>
                        <td class="small fw-semibold">{{ $booking->laptop->nama_laptop }}</td>
                        <td class="small">{{ $booking->jumlah }} unit</td>
                        <td class="small">{{ \Carbon\Carbon::parse($booking->tanggal_booking)->format('d/m/Y') }}</td>
                        <td class="small text-muted">{{ $booking->catatan ?? '-' }}</td>
                        <td>
                            @php
                                $badge = match($booking->status) {
                                    'menunggu' => 'bg-warning text-dark',
                                    'dikonfirmasi' => 'bg-primary',
                                    'selesai' => 'bg-success',
                                    default => 'bg-danger',
                                };
                            @endphp
                            <span class="badge {{ $badge }} text-capitalize">{{ $booking->status }}</span>
                        </td>
                        <td class="pe-3">
                            <form action="{{ route('bookings.status', $booking) }}" method="POST" class="d-flex gap-1">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-select form-select-sm">
                                    @foreach (['menunggu', 'dikonfirmasi', 'selesai', 'dibatalkan'] as $st)
                                        <option value="{{ $st }}" {{ $booking->status === $st ? 'selected' : '' }}>
                                            {{ ucfirst($st) }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-navy btn-sm">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted small">Belum ada booking dari pelanggan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($bookings->hasPages())
        <div class="p-3 border-top">
            {{ $bookings->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection