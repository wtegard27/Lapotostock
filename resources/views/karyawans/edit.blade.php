@extends('layouts.app')

@section('title', 'Edit Karyawan')
@section('page-title', 'Edit Akun Karyawan')

@section('content')
<div class="card card-stat bg-white p-4" style="max-width: 550px;">
    <form action="{{ route('karyawans.update', $karyawan) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label small fw-semibold text-navy">Nama Lengkap</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $karyawan->name) }}" required>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label small fw-semibold text-navy">Email</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $karyawan->email) }}" required>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-4">
            <label class="form-label small fw-semibold text-navy">Password Baru (Opsional)</label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Kosongkan jika tidak diubah">
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-navy"><i class="bi bi-save me-1"></i> Perbarui</button>
            <a href="{{ route('karyawans.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection