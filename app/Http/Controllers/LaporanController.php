<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $mulai = $request->input('mulai', now()->startOfMonth()->format('Y-m-d'));
        $selesai = $request->input('selesai', now()->format('Y-m-d'));

        $transaksis = Transaksi::with(['user', 'detailTransaksis.laptop'])
            ->whereBetween('tanggal_transaksi', [$mulai, $selesai])
            ->orderBy('tanggal_transaksi', 'desc')
            ->get();

        $totalTransaksi = $transaksis->count();
        $totalOmzet = $transaksis->sum('total_harga');
        $totalKeuntungan = $transaksis->sum('total_keuntungan');

        return view('laporan.index', compact(
            'transaksis', 'mulai', 'selesai',
            'totalTransaksi', 'totalOmzet', 'totalKeuntungan'
        ));
    }
}