<?php

namespace Database\Seeders;

use App\Models\Alat;
use Illuminate\Database\Seeder;

class AlatSeeder extends Seeder
{
    public function run(): void
    {
        $alats = [
            ['TND-038-A', 'Tenda The North Face', 'Tenda', '4 orang', 'Sangat Baik', 2, 5, 80000, 'Tersedia'],
            ['SPT-039-B', 'Sepatu Hiking Eiger', 'Sepatu', '38', 'Baik', 4, 5, 50000, 'Tersedia'],
            ['CRR-045-A', 'Carrier Consina 55L', 'Carrier', '55L', 'Sangat Baik', 1, 3, 50000, 'Tersedia'],
            ['JKT-M-A', 'Jaket Gunung Arei', 'Jaket', 'M', 'Dicuci', 0, 4, 30000, 'Dicuci'],
            ['SLP-001-F', 'Sleeping Bag Polar', 'Sleeping Bag', 'Standar', 'Rusak ringan', 0, 2, 25000, 'Perbaikan'],
            ['KMP-010-A', 'Kompor Portable', 'Alat Masak', 'Standar', 'Baik', 6, 8, 20000, 'Tersedia'],
        ];

        foreach ($alats as [$kode, $nama, $kategori, $ukuran, $kondisi, $tersedia, $total, $harga, $status]) {
            Alat::create([
                'kode' => $kode,
                'nama' => $nama,
                'kategori' => $kategori,
                'ukuran' => $ukuran,
                'kondisi' => $kondisi,
                'stok_tersedia' => $tersedia,
                'stok_total' => $total,
                'harga_per_hari' => $harga,
                'status' => $status,
            ]);
        }
    }
}
