<?php

namespace App\Http\Controllers;

use App\Models\Laptop;
use Illuminate\Http\Request;

class RekomendasiController extends Controller
{
    public function index()
    {
        $kebutuhans = array_keys($this->bobotByKebutuhan());
        return view('rekomendasi.index', [
            'kebutuhans' => $kebutuhans,
            'hasil' => null,
            'input' => null,
            'bobotAktif' => null,
        ]);
    }

    public function hitung(Request $request)
    {
        $validated = $request->validate([
            'kebutuhan' => ['required', 'string'],
            'budget' => ['required', 'numeric', 'min:1000000'],
            'ram_min' => ['required', 'integer', 'min:1'],
        ]);

        $bobotList = $this->bobotByKebutuhan();
        $bobot = $bobotList[$validated['kebutuhan']] ?? $bobotList['Umum'];

        // 1. Filter awal: stok tersedia, harga <= budget, RAM >= minimal
        $laptops = Laptop::with(['merek', 'kategori'])
            ->where('stok', '>', 0)
            ->where('harga_jual', '<=', $validated['budget'])
            ->where('ram', '>=', $validated['ram_min'])
            ->get();

        if ($laptops->isEmpty()) {
            return view('rekomendasi.index', [
                'kebutuhans' => array_keys($bobotList),
                'hasil' => collect(),
                'input' => $validated,
                'bobotAktif' => $bobot,
            ]);
        }

        // 2. Matriks Keputusan (konversi nilai setiap kriteria)
        $matrix = $laptops->map(function ($laptop) {
            return [
                'laptop' => $laptop,
                'harga' => (float) $laptop->harga_jual, // Cost
                'prosesor' => $this->skorProsesor($laptop->prosesor), // Benefit
                'ram' => (float) $laptop->ram, // Benefit
                'storage' => (float) $laptop->storage, // Benefit
                'gpu' => $this->skorGpu($laptop->gpu), // Benefit
                'baterai' => (float) $laptop->baterai, // Benefit
            ];
        });

        // 3. Nilai Min (untuk Cost) & Max (untuk Benefit)
        $minHarga = max(1, $matrix->min('harga'));
        $maxProsesor = max(1, $matrix->max('prosesor'));
        $maxRam = max(1, $matrix->max('ram'));
        $maxStorage = max(1, $matrix->max('storage'));
        $maxGpu = max(1, $matrix->max('gpu'));
        $maxBaterai = max(1, $matrix->max('baterai'));

        // 4. Normalisasi & Perhitungan Skor Akhir SAW
        $hasil = $matrix->map(function ($item) use (
            $minHarga, $maxProsesor, $maxRam, $maxStorage, $maxGpu, $maxBaterai, $bobot
        ) {
            $rHarga = $minHarga / $item['harga']; // Cost
            $rProsesor = $item['prosesor'] / $maxProsesor; // Benefit
            $rRam = $item['ram'] / $maxRam; // Benefit
            $rStorage = $item['storage'] / $maxStorage; // Benefit
            $rGpu = $item['gpu'] / $maxGpu; // Benefit
            $rBaterai = $item['baterai'] / $maxBaterai; // Benefit

            $skor = (
                ($rHarga * $bobot['harga']) +
                ($rProsesor * $bobot['prosesor']) +
                ($rRam * $bobot['ram']) +
                ($rStorage * $bobot['storage']) +
                ($rGpu * $bobot['gpu']) +
                ($rBaterai * $bobot['baterai'])
            ) / 100;

            return [
                'laptop' => $item['laptop'],
                'skor' => round($skor * 100, 2), // dalam persen
                'normalisasi' => [
                    'harga' => round($rHarga, 2),
                    'prosesor' => round($rProsesor, 2),
                    'ram' => round($rRam, 2),
                    'storage' => round($rStorage, 2),
                    'gpu' => round($rGpu, 2),
                    'baterai' => round($rBaterai, 2),
                ],
            ];
        })->sortByDesc('skor')->values();

        return view('rekomendasi.index', [
            'kebutuhans' => array_keys($bobotList),
            'hasil' => $hasil,
            'input' => $validated,
            'bobotAktif' => $bobot,
        ]);
    }

    private function bobotByKebutuhan(): array
    {
        return [
            'Kuliah & Sekolah' => ['harga' => 30, 'prosesor' => 20, 'ram' => 20, 'storage' => 15, 'gpu' => 5, 'baterai' => 10],
            'Programming'      => ['harga' => 20, 'prosesor' => 25, 'ram' => 25, 'storage' => 15, 'gpu' => 5, 'baterai' => 10],
            'Gaming'           => ['harga' => 15, 'prosesor' => 25, 'ram' => 15, 'storage' => 10, 'gpu' => 30, 'baterai' => 5],
            'Editing Video'    => ['harga' => 15, 'prosesor' => 25, 'ram' => 20, 'storage' => 15, 'gpu' => 20, 'baterai' => 5],
            'Desain Grafis'    => ['harga' => 15, 'prosesor' => 20, 'ram' => 20, 'storage' => 15, 'gpu' => 20, 'baterai' => 10],
            'Pekerjaan Kantor' => ['harga' => 30, 'prosesor' => 20, 'ram' => 15, 'storage' => 15, 'gpu' => 5, 'baterai' => 15],
            'Umum'             => ['harga' => 25, 'prosesor' => 25, 'ram' => 20, 'storage' => 15, 'gpu' => 10, 'baterai' => 5],
        ];
    }

    private function skorProsesor(string $cpu): float
    {
        $cpu = strtolower($cpu);
        if (str_contains($cpu, 'i9') || str_contains($cpu, 'ryzen 9') || str_contains($cpu, 'm3 max') || str_contains($cpu, 'm2 max')) return 5;
        if (str_contains($cpu, 'i7') || str_contains($cpu, 'ryzen 7') || str_contains($cpu, 'm3') || str_contains($cpu, 'm2')) return 4;
        if (str_contains($cpu, 'i5') || str_contains($cpu, 'ryzen 5') || str_contains($cpu, 'm1')) return 3;
        if (str_contains($cpu, 'i3') || str_contains($cpu, 'ryzen 3')) return 2;
        return 1;
    }

    private function skorGpu(string $gpu): float
    {
        $gpu = strtolower($gpu);
        if (str_contains($gpu, '4070') || str_contains($gpu, '4080') || str_contains($gpu, '4090')) return 5;
        if (str_contains($gpu, '4050') || str_contains($gpu, '4060') || str_contains($gpu, '3060') || str_contains($gpu, '3070')) return 4;
        if (str_contains($gpu, 'rtx') || str_contains($gpu, 'gtx') || str_contains($gpu, 'radeon rx')) return 3;
        if (str_contains($gpu, 'iris') || str_contains($gpu, 'arc') || str_contains($gpu, 'vega')) return 2;
        return 1;
    }
}