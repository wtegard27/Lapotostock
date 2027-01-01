<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaksi;
use App\Models\Laptop;
use App\Models\RiwayatStok;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with(['user', 'detailTransaksis.laptop'])
            ->latest()
            ->paginate(10);

        return view('transaksis.index', compact('transaksis'));
    }

    public function create()
    {
        $laptops = Laptop::with('merek')
            ->where('stok', '>', 0)
            ->orderBy('nama_laptop')
            ->get();

        return view('transaksis.create', compact('laptops'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pembeli' => ['required', 'string', 'max:255'],
            'laptop_id' => ['required', 'exists:laptops,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_transaksi' => ['required', 'date'],
        ]);

        try {
            $transaksi = DB::transaction(function () use ($validated) {
                $laptop = Laptop::lockForUpdate()->findOrFail($validated['laptop_id']);

                if ($laptop->stok < $validated['jumlah']) {
                    throw new \Exception("Stok {$laptop->nama_laptop} tidak mencukupi! Sisa stok: {$laptop->stok}.");
                }

                $subtotal = $laptop->harga_jual * $validated['jumlah'];
                $keuntungan = ($laptop->harga_jual - $laptop->harga_beli) * $validated['jumlah'];

                // Generate kode transaksi unik, contoh: TRX-20261231-001
                $countToday = Transaksi::whereDate('created_at', today())->count() + 1;
                $kode = 'TRX-' . now()->format('Ymd') . '-' . str_pad($countToday, 3, '0', STR_PAD_LEFT);

                $transaksi = Transaksi::create([
                    'kode_transaksi' => $kode,
                    'user_id' => Auth::id(),
                    'nama_pembeli' => $validated['nama_pembeli'],
                    'total_harga' => $subtotal,
                    'total_keuntungan' => $keuntungan,
                    'tanggal_transaksi' => $validated['tanggal_transaksi'],
                ]);

                DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'laptop_id' => $laptop->id,
                    'jumlah' => $validated['jumlah'],
                    'harga_satuan' => $laptop->harga_jual,
                    'subtotal' => $subtotal,
                ]);

                // Kurangi stok laptop otomatis
                $laptop->decrement('stok', $validated['jumlah']);

                // Catat di riwayat stok keluar
                RiwayatStok::create([
                    'laptop_id' => $laptop->id,
                    'user_id' => Auth::id(),
                    'jenis' => 'keluar',
                    'jumlah' => $validated['jumlah'],
                    'keterangan' => "Penjualan {$kode} a.n. {$validated['nama_pembeli']}",
                ]);

                return $transaksi;
            });

            return redirect()->route('transaksis.show', $transaksi)
                ->with('success', 'Transaksi berhasil disimpan! Stok telah dikurangi otomatis.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function show(Transaksi $transaksi)
    {
        $transaksi->load(['user', 'detailTransaksis.laptop.merek']);
        return view('transaksis.show', compact('transaksi'));
    }
}