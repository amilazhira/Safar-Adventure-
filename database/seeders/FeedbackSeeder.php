<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Feedback;
use Illuminate\Database\Seeder;

class FeedbackSeeder extends Seeder
{
    public function run(): void
    {
        if (Feedback::exists()) {
            return;
        }

        $masukan = [
            ['Nadia Putri', 'Pelayanannya cepat, carrier bersih dan nyaman', 7],
            ['Rizky Maulana', 'Pilihan ukuran sepatu bisa ditambah lagi', 6],
            ['Tia Rahma', 'Proses pengembalian sangat mudah', 6],
        ];

        foreach ($masukan as [$nama, $isi, $hariLalu]) {
            $feedback = Feedback::create([
                'booking_id' => Booking::where('nama_pelanggan', $nama)->value('id'),
                'nama_pelanggan' => $nama,
                'isi' => $isi,
            ]);

            $feedback->created_at = now()->subDays($hariLalu)->setTime(14, 0);
            $feedback->save();
        }
    }
}
