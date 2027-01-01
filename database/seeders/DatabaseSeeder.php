<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Kebutuhan;
use App\Models\Kriteria;
use App\Models\Merek;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Default (Owner, Karyawan, User)
        User::updateOrCreate(
            ['email' => 'owner@laptostock.com'],
            [
                'name' => 'Pemilik Toko',
                'password' => Hash::make('password'),
                'role' => 'owner',
            ]
        );

        User::updateOrCreate(
            ['email' => 'karyawan@laptostock.com'],
            [
                'name' => 'Karyawan Toko',
                'password' => Hash::make('password'),
                'role' => 'karyawan',
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@laptostock.com'],
            [
                'name' => 'Pelanggan Demo',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );

        // 2. Data Merek Laptop
        $mereks = ['ASUS', 'Acer', 'Lenovo', 'HP', 'Dell', 'MSI', 'Apple'];
        foreach ($mereks as $merek) {
            Merek::firstOrCreate(['nama_merek' => $merek]);
        }

        // 3. Data Kategori Laptop
        $kategoris = ['Ultrabook', 'Gaming', 'Bisnis', 'Entry Level', 'Workstation'];
        foreach ($kategoris as $kategori) {
            Kategori::firstOrCreate(['nama_kategori' => $kategori]);
        }

        // 4. Data Kebutuhan Penggunaan
        $kebutuhans = [
            ['nama_kebutuhan' => 'Kuliah & Sekolah', 'deskripsi' => 'Ringan, baterai awet, cocok untuk tugas harian.'],
            ['nama_kebutuhan' => 'Programming', 'deskripsi' => 'Prosesor kencang dan RAM lega untuk coding & compiling.'],
            ['nama_kebutuhan' => 'Desain Grafis', 'deskripsi' => 'Layar tajam dan GPU mumpuni untuk aplikasi desain.'],
            ['nama_kebutuhan' => 'Gaming', 'deskripsi' => 'GPU diskrit kuat dan sistem pendingin optimal.'],
            ['nama_kebutuhan' => 'Editing Video', 'deskripsi' => 'Kombinasi CPU, RAM, GPU, dan storage cepat.'],
            ['nama_kebutuhan' => 'Pekerjaan Kantor', 'deskripsi' => 'Stabil, nyaman diketik, dan hemat daya.'],
        ];
        foreach ($kebutuhans as $kebutuhan) {
            Kebutuhan::firstOrCreate(
                ['nama_kebutuhan' => $kebutuhan['nama_kebutuhan']],
                ['deskripsi' => $kebutuhan['deskripsi']]
            );
        }

        // 5. Data Kriteria Metode SAW (Total bobot = 100%)
        $kriterias = [
            ['kode_kriteria' => 'C1', 'nama_kriteria' => 'Harga', 'bobot' => 25, 'jenis' => 'cost'],
            ['kode_kriteria' => 'C2', 'nama_kriteria' => 'Prosesor', 'bobot' => 25, 'jenis' => 'benefit'],
            ['kode_kriteria' => 'C3', 'nama_kriteria' => 'RAM', 'bobot' => 20, 'jenis' => 'benefit'],
            ['kode_kriteria' => 'C4', 'nama_kriteria' => 'Penyimpanan', 'bobot' => 15, 'jenis' => 'benefit'],
            ['kode_kriteria' => 'C5', 'nama_kriteria' => 'GPU', 'bobot' => 10, 'jenis' => 'benefit'],
            ['kode_kriteria' => 'C6', 'nama_kriteria' => 'Baterai', 'bobot' => 5, 'jenis' => 'benefit'],
        ];
        foreach ($kriterias as $kriteria) {
            Kriteria::updateOrCreate(
                ['kode_kriteria' => $kriteria['kode_kriteria']],
                $kriteria
            );
        }
    }
}