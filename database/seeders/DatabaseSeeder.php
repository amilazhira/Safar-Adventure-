<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Alya Ramadhani',
            'email'    => 'admin@safar.test',
            'password' => Hash::make('123456'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Bagas Prakoso',
            'email'    => 'petugas@safar.test',
            'password' => Hash::make('123456'),
            'role'     => 'petugas',
        ]);

        $this->call([
            AlatSeeder::class,
            BookingSeeder::class,
            TransaksiSeeder::class,
            BudgetSeeder::class,
            FeedbackSeeder::class,
        ]);
    }
}
