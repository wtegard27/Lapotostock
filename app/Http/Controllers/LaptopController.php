<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Laptop;
use App\Models\Merek;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LaptopController extends Controller
{
    public function index()
    {
        $laptops = Laptop::with(['merek', 'kategori'])->latest()->get();
        return view('laptops.index', compact('laptops'));
    }

    public function create()
    {
        $mereks = Merek::orderBy('nama_merek')->get();
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        return view('laptops.create', compact('mereks', 'kategoris'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'merek_id' => ['required', 'exists:mereks,id'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'nama_laptop' => ['required', 'string', 'max:255'],
            'prosesor' => ['required', 'string', 'max:255'],
            'ram' => ['required', 'integer', 'min:1'],
            'storage' => ['required', 'integer', 'min:64'],
            'gpu' => ['required', 'string', 'max:255'],
            'baterai' => ['required', 'integer', 'min:1'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
            'harga_jual' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('laptops', 'public');
        }

        Laptop::create($validated);

        return redirect()->route('laptops.index')->with('success', 'Data laptop berhasil ditambahkan.');
    }

    public function edit(Laptop $laptop)
    {
        $mereks = Merek::orderBy('nama_merek')->get();
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        return view('laptops.edit', compact('laptop', 'mereks', 'kategoris'));
    }

    public function update(Request $request, Laptop $laptop)
    {
        $validated = $request->validate([
            'merek_id' => ['required', 'exists:mereks,id'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'nama_laptop' => ['required', 'string', 'max:255'],
            'prosesor' => ['required', 'string', 'max:255'],
            'ram' => ['required', 'integer', 'min:1'],
            'storage' => ['required', 'integer', 'min:64'],
            'gpu' => ['required', 'string', 'max:255'],
            'baterai' => ['required', 'integer', 'min:1'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
            'harga_jual' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        if ($request->hasFile('gambar')) {
            if ($laptop->gambar) {
                Storage::disk('public')->delete($laptop->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('laptops', 'public');
        }

        $laptop->update($validated);

        return redirect()->route('laptops.index')->with('success', 'Data laptop berhasil diperbarui.');
    }

    public function destroy(Laptop $laptop)
    {
        // Sesuai hak akses: hanya Owner yang boleh menghapus laptop
        if (auth()->user()->role !== 'owner') {
            abort(403, 'Hanya Owner yang diizinkan menghapus data laptop.');
        }

        if ($laptop->gambar) {
            Storage::disk('public')->delete($laptop->gambar);
        }

        $laptop->delete();

        return redirect()->route('laptops.index')->with('success', 'Data laptop berhasil dihapus.');
    }
}