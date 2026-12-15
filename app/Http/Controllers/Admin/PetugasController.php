<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PetugasController extends Controller
{
    public function index()
    {
        $petugas = User::where('role_id', 2)->latest()->get();
        return view('admin.petugas.index', compact('petugas'));
    }

    public function create()
    {
        return view('admin.petugas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'status'   => ['required', Rule::in(['aktif', 'nonaktif','suspended'])],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required'      => 'Nama wajib diisi!',
            'name.string'        => 'Nama harus berupa teks/huruf!',
            'name.max'           => 'Nama maksimal 255 karakter!',
            'email.required'     => 'Email wajib diisi!',
            'email.email'        => 'Format email tidak valid (harus menggunakan @)!',
            'email.max'          => 'Email maksimal 255 karakter!',
            'email.unique'       => 'Email sudah terdaftar/digunakan!',
            'status.required'    => 'Status wajib dipilih!',
            'status.in'          => 'Status petugas hanya boleh Aktif atau Nonaktif!',
            'password.required'  => 'Password wajib diisi!',
            'password.string'    => 'Password harus berupa teks!',
            'password.min'       => 'Password minimal 8 karakter!',
            'password.confirmed' => 'Konfirmasi password tidak cocok!',
        ]);

        User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'status'   => $validated['status'],
            'role_id'  => 2,
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('admin.petugas.index')
            ->with('success', 'Data petugas berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $petugas = User::where('role_id', 2)->findOrFail($id);
        return view('admin.petugas.edit', compact('petugas'));
    }

    public function update(Request $request, $id)
    {
        $petugas = User::where('role_id', 2)->findOrFail($id);

        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($petugas->id)],
            'status'   => ['required', Rule::in(['aktif', 'nonaktif','suspended'])],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required'      => 'Nama wajib diisi!',
            'name.string'        => 'Nama harus berupa teks/huruf!',
            'name.max'           => 'Nama maksimal 255 karakter!',
            'email.required'     => 'Email wajib diisi!',
            'email.email'        => 'Format email tidak valid (harus menggunakan @)!',
            'email.max'          => 'Email maksimal 255 karakter!',
            'email.unique'       => 'Email sudah terdaftar/digunakan oleh akun lain!',
            'status.required'    => 'Status wajib dipilih!',
            'status.in'          => 'Status petugas hanya boleh Aktif atau Nonaktif!',
            'password.string'    => 'Password harus berupa teks!',
            'password.min'       => 'Password baru minimal 8 karakter!',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok!',
        ]);

        $data = [
            'name'   => $validated['name'],
            'email'  => $validated['email'],
            'status' => $validated['status'],
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $petugas->update($data);

        return redirect()
            ->route('admin.petugas.index')
            ->with('success', 'Data petugas berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $petugas = User::where('role_id', 2)->findOrFail($id);
        $petugas->delete();

        return redirect()
            ->route('admin.petugas.index')
            ->with('success', 'Data petugas berhasil dihapus.');
    }
}
