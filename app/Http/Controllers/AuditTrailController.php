<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditTrailController extends Controller
{
    public function index(Request $request)
    {
        $modul = in_array($request->query('modul'), AuditLog::MODUL) ? $request->query('modul') : null;
        $cari = $request->query('cari');

        $logs = AuditLog::query()
            ->when($modul, fn ($query) => $query->where('modul', $modul))
            ->when($cari, fn ($query) => $query->where(function ($query) use ($cari) {
                $query->where('nama_pengguna', 'like', "%{$cari}%")
                    ->orWhere('aktivitas', 'like', "%{$cari}%");
            }))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('audit-trail.index', [
            'logs' => $logs,
            'daftarModul' => AuditLog::MODUL,
            'modul' => $modul,
            'cari' => $cari,
        ]);
    }
}
