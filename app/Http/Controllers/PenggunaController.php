<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PenggunaController extends Controller
{
    public function index()
    {
        return view('pengguna.index', [
            'penggunas' => User::orderBy('role')->orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('pengguna.form', ['pengguna' => new User(['role' => 'petugas', 'aktif' => true])]);
    }

    public function store(Request $request)
    {
        $pengguna = User::create($this->validasi($request));
        AuditLog::catat('Akun Pengguna', "Menambahkan akun {$pengguna->name} sebagai {$pengguna->namaPeran()}");

        return redirect()->route('pengguna.index')->with('sukses', 'Pengguna baru berhasil ditambahkan.');
    }

    public function edit(User $pengguna)
    {
        return view('pengguna.form', ['pengguna' => $pengguna]);
    }

    public function update(Request $request, User $pengguna)
    {
        $data = $this->validasi($request, $pengguna);

        if ($pengguna->is($request->user()) && ($data['role'] !== 'admin' || ! $data['aktif'])) {
            return back()->withInput()->with('gagal', 'Kamu tidak bisa menurunkan peran atau menonaktifkan akunmu sendiri.');
        }

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $passwordDiganti = isset($data['password']);
        $pengguna->update($data);
        AuditLog::catat('Akun Pengguna', "Mengubah akun {$pengguna->name} ({$pengguna->namaPeran()}, "
            . ($pengguna->aktif ? 'aktif' : 'nonaktif') . ($passwordDiganti ? ', password diganti' : '') . ')');

        return redirect()->route('pengguna.index')->with('sukses', "Data {$pengguna->name} berhasil diperbarui.");
    }

    public function destroy(Request $request, User $pengguna)
    {
        if ($pengguna->is($request->user())) {
            return back()->with('gagal', 'Kamu tidak bisa menghapus akunmu sendiri.');
        }

        $pengguna->delete();
        AuditLog::catat('Akun Pengguna', "Menghapus akun {$pengguna->name}");

        return redirect()->route('pengguna.index')->with('sukses', "Akun {$pengguna->name} dihapus.");
    }

    private function validasi(Request $request, ?User $pengguna = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($pengguna)],
            'role' => ['required', Rule::in(array_keys(User::PERAN))],
            'password' => [$pengguna ? 'nullable' : 'required', 'string', 'min:6', 'confirmed'],
        ], [
            'required' => ':attribute wajib diisi.',
            'email' => 'Format email tidak valid.',
            'unique' => 'Email sudah dipakai pengguna lain.',
            'in' => 'Peran tidak valid.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'max' => ':attribute maksimal :max karakter.',
        ], [
            'name' => 'Nama',
            'email' => 'Email',
            'role' => 'Peran',
            'password' => 'Password',
        ]);

        $data['aktif'] = $request->boolean('aktif');

        return $data;
    }
}
