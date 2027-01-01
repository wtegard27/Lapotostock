<?php

namespace App\Http\Controllers;

use App\Models\Laptop;
use App\Models\RiwayatStok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StokController extends Controller
{
    public function index()
    {
        $laptops = Laptop::with('merek')->orderBy('nama_laptop')->get();
        $riwayats = RiwayatStok::with(['laptop', 'user'])->latest()->paginate(10);

        return view('stoks.index', compact('laptops', 'riwayats'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'laptop_id' => ['required', 'exists:laptops,id'],
            'jenis' => ['required', 'in:masuk,keluar'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            DB::transaction(function () use ($validated) {
                $laptop = Laptop::lockForUpdate()->findOrFail($validated['laptop_id']);

                if ($validated['jenis'] === 'keluar') {
                    if ($laptop->stok < $validated['jumlah']) {
                        throw new \Exception("Stok {$laptop->nama_laptop} tidak mencukupi! Sisa stok saat ini: {$laptop->stok}.");
                    }
                    $laptop->decrement('stok', $validated['jumlah']);
                } else {
                    $laptop->increment('stok', $validated['jumlah']);
                }

                RiwayatStok::create([
                    'laptop_id' => $laptop->id,
                    'user_id' => Auth::id(),
                    'jenis' => $validated['jenis'],
                    'jumlah' => $validated['jumlah'],
                    'keterangan' => $validated['keterangan'] ?? ($validated['jenis'] === 'masuk' ? 'Penambahan stok' : 'Pengurangan stok'),
                ]);
            });

            return redirect()->route('stoks.index')->with('success', 'Perubahan stok berhasil dicatat.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }
}