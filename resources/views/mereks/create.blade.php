@extends('layouts.app')

@section('title', 'Tambah Merek')
@section('page-title', 'Tambah Merek Laptop')

@section('content')
<div class="card card-stat bg-white p-4" style="max-width: 500px;">
    <form action="{{ route('mereks.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="form-label small fw-semibold text-navy">Nama Merek</label>
            <input type="text" name="nama_merek" class="form-control @error('nama_merek') is-invalid @enderror" value="{{ old('nama_merek') }}" placeholder="Contoh: Apple, Dell, MSI" required>
            @error('nama_merek') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-navy"><i class="bi bi-save me-1"></i> Simpan</button>
            <a href="{{ route('mereks.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection