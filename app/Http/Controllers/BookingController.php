<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Laptop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    // Daftar booking milik User yang sedang login
    public function userIndex()
    {
        $bookings = Booking::with(['laptop.merek'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('bookings.user', compact('bookings'));
    }

    // Simpan booking baru dari halaman Detail Katalog
    public function store(Request $request, Laptop $laptop)
    {
        $validated = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_booking' => ['required', 'date', 'after_or_equal:today'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ]);

        if ($laptop->stok < $validated['jumlah']) {
            return back()->with('error', "Stok {$laptop->nama_laptop} tidak mencukupi untuk jumlah yang dipilih (sisa: {$laptop->stok}).");
        }

        Booking::create([
            'user_id' => Auth::id(),
            'laptop_id' => $laptop->id,
            'jumlah' => $validated['jumlah'],
            'tanggal_booking' => $validated['tanggal_booking'],
            'catatan' => $validated['catatan'] ?? null,
            'status' => 'menunggu',
        ]);

        return redirect()->route('bookings.user')->with('success', "Booking {$laptop->nama_laptop} berhasil dibuat! Silakan tunggu konfirmasi dari toko.");
    }

    // User membatalkan booking miliknya (selama masih menunggu)
    public function cancel(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        if ($booking->status !== 'menunggu') {
            return back()->with('error', 'Hanya booking berstatus menunggu yang dapat dibatalkan.');
        }

        $booking->update(['status' => 'dibatalkan']);

        return back()->with('success', 'Booking berhasil dibatalkan.');
    }

    // Daftar semua booking pelanggan (untuk Karyawan & Owner)
    public function manageIndex()
    {
        $bookings = Booking::with(['user', 'laptop.merek'])
            ->latest()
            ->paginate(10);

        return view('bookings.manage', compact('bookings'));
    }

    // Update status booking oleh Karyawan / Owner
    public function updateStatus(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:menunggu,dikonfirmasi,selesai,dibatalkan'],
        ]);

        $booking->update(['status' => $validated['status']]);

        return back()->with('success', "Status booking #{$booking->id} berhasil diubah menjadi {$validated['status']}.");
    }
}