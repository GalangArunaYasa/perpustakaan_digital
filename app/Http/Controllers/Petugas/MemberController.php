<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Member;

class MemberController extends Controller
{
    public function index()
    {
        return view('petugas.member.index');
    }

    public function history()
    {
        return view('petugas.history.index');
    }

    public function create()
    {
        return view('petugas.member.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nomor_induk' => 'required|string|max:50|unique:anggota,nomor_induk',
            'nama' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
        ]);

        Member::create($data);

        return redirect()->route('petugas.member.index')
            ->with('success', 'Anggota berhasil ditambahkan.');
    }
}
