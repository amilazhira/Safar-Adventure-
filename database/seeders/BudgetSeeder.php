<?php

namespace Database\Seeders;

use App\Models\Budget;
use Illuminate\Database\Seeder;

class BudgetSeeder extends Seeder
{
    public function run(): void
    {
        $anggaran = [
            'Perawatan alat' => 1500000,
            'Pembelian alat' => 2000000,
            'Operasional' => 1000000,
            'Gaji' => 3000000,
            'Pengeluaran lain' => 500000,
        ];

        foreach ([now()->subMonthNoOverflow()->startOfMonth(), now()->startOfMonth()] as $bulan) {
            foreach ($anggaran as $kategori => $nominal) {
                Budget::firstOrCreate(
                    ['bulan' => $bulan->toDateString(), 'kategori' => $kategori],
                    ['nominal' => $nominal],
                );
            }
        }
    }
}
