@extends('layouts.app')

@section('title', 'Edit Merek')
@section('page-title', 'Edit Merek Laptop')

@section('content')
<div class="card card-stat bg-white p-4" style="max-width: 500px;">
    <form action="{{ route('mereks.update', $merek) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="form-label small fw-semibold text-navy">Nama Merek</label>
            <input type="text" name="nama_merek" class="form-control @error('nama_merek') is-invalid @enderror" value="{{ old('nama_merek', $merek->nama_merek) }}" required>
            @error('nama_merek') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-navy"><i class="bi bi-save me-1"></i> Perbarui</button>
            <a href="{{ route('mereks.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection