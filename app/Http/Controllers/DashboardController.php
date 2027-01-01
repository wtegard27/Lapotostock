<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Favorite;
use App\Models\Laptop;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function owner()
    {
        // 1. Hitung data untuk kartu ringkasan
        $totalLaptop = Laptop::count();
        $totalKaryawan = User::where('role', 'karyawan')->count();
        $stokMenipis = Laptop::where('stok', '<=', 5)->count();
        $transaksiBulanIni = Transaksi::whereMonth('tanggal_transaksi', date('m'))
            ->whereYear('tanggal_transaksi', date('Y'))
            ->count();
        $totalPendapatan = Transaksi::sum('total_harga');

        // 2. Ambil total penjualan per bulan untuk tahun berjalan
        $penjualanPerBulan = Transaksi::selectRaw('MONTH(tanggal_transaksi) as bulan, SUM(total_harga) as total')
            ->whereYear('tanggal_transaksi', date('Y'))
            ->groupBy('bulan')
            ->pluck('total', 'bulan')
            ->toArray();

        // 3. Pastikan 12 bulan lengkap (Jan = 1 s.d. Des = 12), isi 0 jika kosong
        $dataGrafik = [];
        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $dataGrafik[] = (float) ($penjualanPerBulan[$bulan] ?? 0);
        }

        return view('owner.dashboard', compact(
            'totalLaptop',
            'totalKaryawan',
            'stokMenipis',
            'transaksiBulanIni',
            'totalPendapatan',
            'dataGrafik'
        ));
    }

    public function karyawan()
    {
        $totalLaptop = Laptop::count();
        $stokMenipis = Laptop::where('stok', '<=', 5)->count();
        $transaksiHariIni = Transaksi::whereDate('tanggal_transaksi', today())->count();
        $bookingMenunggu = Booking::where('status', 'menunggu')->count();

        $laptopStokMenipis = Laptop::with('merek')
            ->where('stok', '<=', 5)
            ->orderBy('stok', 'asc')
            ->take(5)
            ->get();

        return view('karyawan.dashboard', compact(
            'totalLaptop',
            'stokMenipis',
            'transaksiHariIni',
            'bookingMenunggu',
            'laptopStokMenipis'
        ));
    }
    public function user()
    {
        $totalLaptopTersedia = Laptop::where('stok', '>', 0)->count();
        $totalFavorit = Favorite::where('user_id', Auth::id())->count();
        $totalBooking = Booking::where('user_id', Auth::id())->count();

        return view('user.dashboard', compact(
            'totalLaptopTersedia',
            'totalFavorit',
            'totalBooking'
        ));
    }
}