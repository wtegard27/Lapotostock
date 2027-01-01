@extends('layouts.app')

@section('title', 'Tambah Laptop')
@section('page-title', 'Tambah Data Laptop')

@section('content')
<div class="card card-stat bg-white p-4">
    <form action="{{ route('laptops.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label small fw-semibold text-navy">Nama Laptop</label>
                <input type="text" name="nama_laptop" class="form-control" value="{{ old('nama_laptop') }}" placeholder="Contoh: ASUS Vivobook 14" required>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-navy">Merek</label>
                <select name="merek_id" class="form-select" required>
                    <option value="">-- Pilih Merek --</option>
                    @foreach ($mereks as $merek)
                        <option value="{{ $merek->id }}" {{ old('merek_id') == $merek->id ? 'selected' : '' }}>{{ $merek->nama_merek }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-navy">Kategori</label>
                <select name="kategori_id" class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($kategoris as $kategori)
                        <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-semibold text-navy">Prosesor</label>
                <input type="text" name="prosesor" class="form-control" value="{{ old('prosesor') }}" placeholder="Contoh: Intel Core i5-12450H" required>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-navy">RAM (GB)</label>
                <input type="number" name="ram" class="form-control" value="{{ old('ram', 8) }}" required>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-navy">Storage (GB)</label>
                <input type="number" name="storage" class="form-control" value="{{ old('storage', 512) }}" required>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-navy">GPU</label>
                <input type="text" name="gpu" class="form-control" value="{{ old('gpu') }}" placeholder="Iris Xe / RTX 3050" required>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-navy">Baterai (Wh)</label>
                <input type="number" name="baterai" class="form-control" value="{{ old('baterai', 50) }}" required>
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-semibold text-navy">Harga Beli (Rp)</label>
                <input type="number" name="harga_beli" class="form-control" value="{{ old('harga_beli') }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold text-navy">Harga Jual (Rp)</label>
                <input type="number" name="harga_jual" class="form-control" value="{{ old('harga_jual') }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold text-navy">Stok Awal</label>
                <input type="number" name="stok" class="form-control" value="{{ old('stok', 0) }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-semibold text-navy">Gambar Laptop</label>
                <input type="file" name="gambar" class="form-control" accept="image/*">
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold text-navy">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="2">{{ old('deskripsi') }}</textarea>
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-navy"><i class="bi bi-save me-1"></i> Simpan Laptop</button>
            <a href="{{ route('laptops.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection