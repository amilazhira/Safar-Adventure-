<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Booking;
use Illuminate\Http\Request;

class CariController extends Controller
{
    public function index(Request $request)
    {
        $kata = trim((string) $request->query('q'));

        if ($kata === '') {
            return view('cari.index', ['kata' => $kata, 'bookings' => collect(), 'alats' => collect()]);
        }

        $bookings = Booking::with('alat')
            ->where(function ($query) use ($kata) {
                $query->where('kode', 'like', "%{$kata}%")
                    ->orWhere('nama_pelanggan', 'like', "%{$kata}%")
                    ->orWhere('telepon', 'like', "%{$kata}%");
            })
            ->orderByDesc('tanggal_ambil')
            ->take(20)
            ->get();

        $alats = Alat::where('kode', 'like', "%{$kata}%")
            ->orWhere('nama', 'like', "%{$kata}%")
            ->orWhere('kategori', 'like', "%{$kata}%")
            ->orderBy('kode')
            ->take(20)
            ->get();

        return view('cari.index', compact('kata', 'bookings', 'alats'));
    }
}
