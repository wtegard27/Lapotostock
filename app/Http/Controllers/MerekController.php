<?php

namespace App\Http\Controllers;

use App\Models\Merek;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MerekController extends Controller
{
    public function index()
    {
        $mereks = Merek::withCount('laptops')->orderBy('nama_merek')->paginate(10);
        return view('mereks.index', compact('mereks'));
    }

    public function create()
    {
        return view('mereks.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_merek' => ['required', 'string', 'max:100', 'unique:mereks,nama_merek'],
        ]);

        Merek::create($validated);

        return redirect()->route('mereks.index')->with('success', 'Data merek berhasil ditambahkan.');
    }

    public function edit(Merek $merek)
    {
        return view('mereks.edit', compact('merek'));
    }

    public function update(Request $request, Merek $merek)
    {
        $validated = $request->validate([
            'nama_merek' => ['required', 'string', 'max:100', Rule::unique('mereks', 'nama_merek')->ignore($merek->id)],
        ]);

        $merek->update($validated);

        return redirect()->route('mereks.index')->with('success', 'Data merek berhasil diperbarui.');
    }

    public function destroy(Merek $merek)
    {
        if ($merek->laptops()->exists()) {
            return back()->with('error', "Merek {$merek->nama_merek} tidak dapat dihapus karena masih digunakan oleh data laptop.");
        }

        $merek->delete();

        return redirect()->route('mereks.index')->with('success', 'Data merek berhasil dihapus.');
    }
}