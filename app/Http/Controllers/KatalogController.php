<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Laptop;
use App\Models\Merek;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Laptop::with(['merek', 'kategori']);

        if ($request->filled('q')) {
            $query->where('nama_laptop', 'like', '%' . $request->q . '%');
        }
        if ($request->filled('merek_id')) {
            $query->where('merek_id', $request->merek_id);
        }
        if ($request->filled('harga_max')) {
            $query->where('harga_jual', '<=', $request->harga_max);
        }
        if ($request->filled('ram_min')) {
            $query->where('ram', '>=', $request->ram_min);
        }

        $laptops = $query->latest()->paginate(9)->withQueryString();
        $mereks = Merek::orderBy('nama_merek')->get();
        $favoritIds = Favorite::where('user_id', Auth::id())
            ->pluck('laptop_id')
            ->toArray();

        return view('katalog.index', compact('laptops', 'mereks', 'favoritIds'));
    }

    public function show(Laptop $laptop)
    {
        $laptop->load(['merek', 'kategori']);
        $isFavorit = Favorite::where('user_id', Auth::id())
            ->where('laptop_id', $laptop->id)
            ->exists();

        return view('katalog.show', compact('laptop', 'isFavorit'));
    }

    public function favorites()
    {
        $favorites = Favorite::with(['laptop.merek', 'laptop.kategori'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('katalog.favorites', compact('favorites'));
    }

    public function toggleFavorite(Laptop $laptop)
    {
        $existing = Favorite::where('user_id', Auth::id())
            ->where('laptop_id', $laptop->id)
            ->first();

        if ($existing) {
            $existing->delete();
            return back()->with('success', "{$laptop->nama_laptop} dihapus dari favorit.");
        }

        Favorite::create([
            'user_id' => Auth::id(),
            'laptop_id' => $laptop->id,
        ]);

        return back()->with('success', "{$laptop->nama_laptop} ditambahkan ke favorit!");
    }
    public function compare(Request $request)
    {
        $allLaptops = Laptop::with('merek')->orderBy('nama_laptop')->get();

        // Ambil ID laptop yang dipilih dari query string (?ids[]=1&ids[]=2)
        $selectedIds = array_filter((array) $request->input('ids', []));
        $selectedLaptops = collect();

        if (!empty($selectedIds)) {
            $selectedLaptops = Laptop::with(['merek', 'kategori'])
                ->whereIn('id', $selectedIds)
                ->take(3)
                ->get();
        }

        return view('katalog.compare', compact('allLaptops', 'selectedLaptops', 'selectedIds'));
    }
}