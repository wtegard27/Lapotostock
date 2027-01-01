@extends('layouts.app')

@section('title', 'Rekomendasi Laptop SAW')
@section('page-title', 'Rekomendasi Laptop Otomatis (SAW)')

@section('content')
<div class="row g-4">
    <!-- Form Input Kebutuhan -->
    <div class="col-lg-4">
        <div class="card card-stat bg-white p-4">
            <h6 class="fw-bold text-navy mb-3"><i class="bi bi-sliders me-1"></i> Tentukan Kebutuhan Anda</h6>
            <form action="{{ route('rekomendasi.hitung') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-navy">Kebutuhan Penggunaan</label>
                    <select name="kebutuhan" class="form-select" required>
                        @foreach ($kebutuhans as $k)
                            <option value="{{ $k }}" {{ ($input['kebutuhan'] ?? '') === $k ? 'selected' : '' }}>{{ $k }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-navy">Budget Maksimal (Rp)</label>
                    <input type="number" name="budget" class="form-control" min="1000000" step="500000"
                           value="{{ $input['budget'] ?? 10000000 }}" required>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold text-navy">RAM Minimal (GB)</label>
                    <select name="ram_min" class="form-select" required>
                        @foreach ([4, 8, 16, 32] as $ram)
                            <option value="{{ $ram }}" {{ ($input['ram_min'] ?? 8) == $ram ? 'selected' : '' }}>Minimal {{ $ram }} GB</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-navy w-100">
                    <i class="bi bi-stars me-1"></i> Hitung Rekomendasi
                </button>
            </form>

            @if ($bobotAktif)
                <hr class="my-4">
                <h6 class="small fw-bold text-navy mb-2">Bobot Kriteria ({{ $input['kebutuhan'] }})</h6>
                <div class="d-flex flex-wrap gap-1">
                    @foreach ($bobotAktif as $nama => $nilai)
                        <span class="badge bg-light text-navy border">{{ ucfirst($nama) }}: {{ $nilai }}%</span>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Hasil Perankingan SAW -->
    <div class="col-lg-8">
        <div class="card card-stat bg-white p-4">
            <h6 class="fw-bold text-navy mb-3"><i class="bi bi-trophy me-1"></i> Hasil Rekomendasi Laptop</h6>

            @if ($hasil === null)
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-laptop fs-1 d-block mb-2 opacity-50"></i>
                    <p class="mb-0">Pilih kebutuhan, budget, dan RAM di samping lalu klik <strong>Hitung Rekomendasi</strong>.</p>
                </div>
            @elseif ($hasil->isEmpty())
                <div class="alert alert-warning mb-0">
                    <i class="bi bi-info-circle me-1"></i> Tidak ada laptop dengan stok tersedia yang sesuai dengan budget dan RAM minimal tersebut. Coba naikkan budget atau turunkan RAM minimal.
                </div>
            @else
                <div class="d-flex flex-column gap-3">
                    @foreach ($hasil as $index => $row)
                        @php $laptop = $row['laptop']; @endphp
                        <div class="border rounded-3 p-3 d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 {{ $index === 0 ? 'border-primary bg-light' : '' }}">
                            <div class="d-flex align-items-center gap-3">
                                <div class="fw-bold fs-5 text-navy text-center" style="min-width: 36px;">
                                    #{{ $index + 1 }}
                                </div>
                                @if ($laptop->gambar)
                                    <img src="{{ asset('storage/' . $laptop->gambar) }}" class="rounded" style="width: 72px; height: 54px; object-fit: cover;">
                                @else
                                    <div class="bg-white border rounded d-flex align-items-center justify-content-center text-muted" style="width: 72px; height: 54px;">
                                        <i class="bi bi-laptop fs-4"></i>
                                    </div>
                                @endif
                                <div>
                                    <div class="fw-bold text-navy">
                                        {{ $laptop->nama_laptop }}
                                        @if ($index === 0)
                                            <span class="badge bg-primary ms-1">Rekomendasi Terbaik</span>
                                        @endif
                                    </div>
                                    <div class="small text-muted">
                                        {{ $laptop->prosesor }} • RAM {{ $laptop->ram }} GB • SSD {{ $laptop->storage }} GB • {{ $laptop->gpu }}
                                    </div>
                                    <div class="small fw-semibold text-success mt-1">
                                        Rp {{ number_format($laptop->harga_jual, 0, ',', '.') }}
                                        <span class="text-muted fw-normal">• Stok: {{ $laptop->stok }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="text-sm-end">
                                <div class="small text-muted">Skor SAW</div>
                                <div class="fs-4 fw-bold text-navy">{{ $row['skor'] }}%</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection