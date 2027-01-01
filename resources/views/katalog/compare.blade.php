@extends('layouts.app')

@section('title', 'Bandingkan Laptop')
@section('page-title', 'Bandingkan Spesifikasi Laptop')

@section('content')
<!-- Form Pilih Laptop -->
<div class="card card-stat bg-white p-4 mb-4">
    <form action="{{ route('katalog.compare') }}" method="GET" class="row g-3 align-items-end">
        @for ($i = 0; $i < 3; $i++)
            <div class="col-md-4 col-lg-3">
                <label class="form-label small fw-semibold text-navy mb-1">
                    Laptop {{ $i + 1 }} {{ $i < 2 ? '(Wajib)' : '(Opsional)' }}
                </label>
                <select name="ids[]" class="form-select form-select-sm" {{ $i < 2 ? 'required' : '' }}>
                    <option value="">-- Pilih Laptop --</option>
                    @foreach ($allLaptops as $item)
                        <option value="{{ $item->id }}" {{ ($selectedIds[$i] ?? '') == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_laptop }}
                        </option>
                    @endforeach
                </select>
            </div>
        @endfor
        <div class="col-lg-3 d-flex gap-2">
            <button type="submit" class="btn btn-navy btn-sm flex-grow-1">
                <i class="bi bi-arrow-left-right me-1"></i> Bandingkan
            </button>
            <a href="{{ route('katalog.compare') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
        </div>
    </form>
</div>

<!-- Tabel Perbandingan Berdampingan -->
@if ($selectedLaptops->count() >= 2)
    <div class="card card-stat bg-white overflow-hidden">
        <div class="table-responsive">
            <table class="table table-bordered align-middle mb-0 text-center">
                <thead class="table-light">
                    <tr>
                        <th class="text-start ps-3 bg-light" style="width: 180px;">Spesifikasi</th>
                        @foreach ($selectedLaptops as $laptop)
                            <th class="p-3" style="min-width: 220px;">
                                @if ($laptop->gambar)
                                    <img src="{{ asset('storage/' . $laptop->gambar) }}" class="rounded mb-2" style="height: 110px; object-fit: cover;">
                                @else
                                    <div class="bg-white border rounded d-flex align-items-center justify-content-center mx-auto mb-2 text-muted" style="height: 110px; width: 150px;">
                                        <i class="bi bi-laptop fs-1 opacity-50"></i>
                                    </div>
                                @endif
                                <div class="fw-bold text-navy">{{ $laptop->nama_laptop }}</div>
                                <div class="small text-muted fw-normal">{{ $laptop->merek->nama_merek }} • {{ $laptop->kategori->nama_kategori }}</div>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="small">
                    <tr>
                        <th class="text-start ps-3 bg-light">Harga Jual</th>
                        @foreach ($selectedLaptops as $laptop)
                            <td class="fw-bold text-success fs-6">
                                Rp {{ number_format($laptop->harga_jual, 0, ',', '.') }}
                            </td>
                        @endforeach
                    </tr>
                    <tr>
                        <th class="text-start ps-3 bg-light">Prosesor</th>
                        @foreach ($selectedLaptops as $laptop)
                            <td>{{ $laptop->prosesor }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <th class="text-start ps-3 bg-light">RAM</th>
                        @foreach ($selectedLaptops as $laptop)
                            <td class="fw-semibold">{{ $laptop->ram }} GB</td>
                        @endforeach
                    </tr>
                    <tr>
                        <th class="text-start ps-3 bg-light">Penyimpanan</th>
                        @foreach ($selectedLaptops as $laptop)
                            <td>{{ $laptop->storage }} GB</td>
                        @endforeach
                    </tr>
                    <tr>
                        <th class="text-start ps-3 bg-light">GPU / Grafis</th>
                        @foreach ($selectedLaptops as $laptop)
                            <td>{{ $laptop->gpu }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <th class="text-start ps-3 bg-light">Baterai</th>
                        @foreach ($selectedLaptops as $laptop)
                            <td>{{ $laptop->baterai }} Wh</td>
                        @endforeach
                    </tr>
                    <tr>
                        <th class="text-start ps-3 bg-light">Status Stok</th>
                        @foreach ($selectedLaptops as $laptop)
                            <td>
                                @if ($laptop->stok > 0)
                                    <span class="badge bg-success">Tersedia ({{ $laptop->stok }})</span>
                                @else
                                    <span class="badge bg-danger">Habis</span>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                    <tr>
                        <th class="text-start ps-3 bg-light">Aksi</th>
                        @foreach ($selectedLaptops as $laptop)
                            <td>
                                <a href="{{ route('katalog.show', $laptop) }}" class="btn btn-outline-primary btn-sm">
                                    Lihat Detail / Booking
                                </a>
                            </td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@else
    <div class="card card-stat bg-white p-5 text-center text-muted">
        <i class="bi bi-arrow-left-right fs-1 opacity-50 mb-2"></i>
        <p class="mb-0">Pilih minimal <strong>2 laptop</strong> di atas lalu klik <strong>Bandingkan</strong>.</p>
    </div>
@endif
@endsection