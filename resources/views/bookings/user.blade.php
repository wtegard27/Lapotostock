@extends('layouts.app')

@section('title', 'Booking Saya')
@section('page-title', 'Daftar Booking Saya')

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

<div class="card card-stat bg-white overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Laptop</th>
                    <th>Jumlah</th>
                    <th>Tanggal Ambil</th>
                    <th>Catatan</th>
                    <th>Status</th>
                    <th class="text-end pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $booking)
                    <tr>
                        <td class="ps-3">
                            <div class="fw-semibold text-navy small">{{ $booking->laptop->nama_laptop }}</div>
                            <div class="small text-muted">{{ $booking->laptop->merek->nama_merek }}</div>
                        </td>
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
                        <td class="text-end pe-3">
                            @if ($booking->status === 'menunggu')
                                <form action="{{ route('bookings.cancel', $booking) }}" method="POST" onsubmit="return confirm('Batalkan booking ini?');">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Batalkan</button>
                                </form>
                            @else
                                <span class="small text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted small">Belum ada data booking.</td>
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