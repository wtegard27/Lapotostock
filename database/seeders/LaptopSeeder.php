<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Laptop;
use App\Models\Merek;
use Illuminate\Database\Seeder;

class LaptopSeeder extends Seeder
{
    public function run(): void
    {
        $mereks = Merek::pluck('id', 'nama_merek');
        $kategoris = Kategori::pluck('id', 'nama_kategori');

        $defaultMerek = $mereks->first();
        $defaultKategori = $kategoris->first();

        $data = [
            [
                'nama_laptop' => 'Lenovo IdeaPad Slim 3',
                'merek_id' => $mereks['Lenovo'] ?? $defaultMerek,
                'kategori_id' => $kategoris['Pelajar'] ?? $defaultKategori,
                'harga_beli' => 6500000,
                'harga_jual' => 7500000,
                'prosesor' => 'Intel Core i5-12450H',
                'ram' => 8,
                'storage' => 512,
                'gpu' => 'Intel UHD Graphics',
                'baterai' => 47,
                'stok' => 6,
                'deskripsi' => 'Laptop ringan dan kencang untuk kuliah dan pekerjaan sehari-hari.',
            ],
            [
                'nama_laptop' => 'ASUS Vivobook Go 14',
                'merek_id' => $mereks['ASUS'] ?? $defaultMerek,
                'kategori_id' => $kategoris['Pelajar'] ?? $defaultKategori,
                'harga_beli' => 5200000,
                'harga_jual' => 6000000,
                'prosesor' => 'AMD Ryzen 3 7320U',
                'ram' => 8,
                'storage' => 256,
                'gpu' => 'AMD Radeon 610M',
                'baterai' => 42,
                'stok' => 5,
                'deskripsi' => 'Pilihan hemat dengan baterai awet untuk tugas sekolah dan kantor.',
            ],
            [
                'nama_laptop' => 'Acer Nitro V 15',
                'merek_id' => $mereks['Acer'] ?? $defaultMerek,
                'kategori_id' => $kategoris['Gaming'] ?? $defaultKategori,
                'harga_beli' => 10800000,
                'harga_jual' => 12200000,
                'prosesor' => 'Intel Core i5-13420H',
                'ram' => 16,
                'storage' => 512,
                'gpu' => 'NVIDIA RTX 4050',
                'baterai' => 57,
                'stok' => 4,
                'deskripsi' => 'Laptop gaming dan editing video dengan kartu grafis RTX 4050.',
            ],
            [
                'nama_laptop' => 'HP Pavilion 14',
                'merek_id' => $mereks['HP'] ?? $defaultMerek,
                'kategori_id' => $kategoris['Kantor'] ?? $defaultKategori,
                'harga_beli' => 8500000,
                'harga_jual' => 9800000,
                'prosesor' => 'Intel Core i7-1355U',
                'ram' => 16,
                'storage' => 512,
                'gpu' => 'Intel Iris Xe',
                'baterai' => 43,
                'stok' => 3,
                'deskripsi' => 'Performa multitasking tinggi untuk programming dan pekerjaan kantor.',
            ],
            [
                'nama_laptop' => 'ASUS ROG Zephyrus G14',
                'merek_id' => $mereks['ASUS'] ?? $defaultMerek,
                'kategori_id' => $kategoris['Gaming'] ?? $defaultKategori,
                'harga_beli' => 19000000,
                'harga_jual' => 21500000,
                'prosesor' => 'AMD Ryzen 9 7940HS',
                'ram' => 32,
                'storage' => 1024,
                'gpu' => 'NVIDIA RTX 4060',
                'baterai' => 76,
                'stok' => 2,
                'deskripsi' => 'Laptop ringkas bertenaga tinggi untuk gaming berat dan rendering 3D.',
            ],
            [
                'nama_laptop' => 'Lenovo ThinkPad L14',
                'merek_id' => $mereks['Lenovo'] ?? $defaultMerek,
                'kategori_id' => $kategoris['Kantor'] ?? $defaultKategori,
                'harga_beli' => 9000000,
                'harga_jual' => 10500000,
                'prosesor' => 'Intel Core i5-1335U',
                'ram' => 16,
                'storage' => 512,
                'gpu' => 'Intel Iris Xe',
                'baterai' => 57,
                'stok' => 5,
                'deskripsi' => 'Daya tahan tangguh dan baterai besar untuk produktivitas tinggi.',
            ],
        ];

        foreach ($data as $item) {
            Laptop::create($item);
        }
    }
}