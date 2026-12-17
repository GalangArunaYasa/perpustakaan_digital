<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\User;
use App\Models\Denda;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    private const MEMBER_ROLE_ID = 3;

    public function index()
    {
        $members = User::where('role_id', self::MEMBER_ROLE_ID)->latest()->get();
        // Ambil semua data denda beserta data pengembaliannya
        $dendas = Denda::with('pengembalian')->latest()->get();

        return view('petugas.member.index', compact('members','dendas'));
    }
    public function denda()
    {
        $members = User::where('role_id', self::MEMBER_ROLE_ID)->latest()->get();
        // Ambil semua data denda beserta data pengembaliannya
        $dendas = Denda::with('pengembalian')->latest()->get();

        return view('petugas.denda.index', compact('members','dendas'));
    }

    public function history()
    {
        return view('petugas.history.index');
    }
    public function edit($id)
    {
        $member = User::where('role_id', self::MEMBER_ROLE_ID)->findOrFail($id);
        return view('petugas.member.edit',compact('member'));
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
    public function update(Request $request)
    {
        $data = $request->validate([
            'nomor_induk' => 'required|string|max:50|unique:anggota,nomor_induk',
            'nama' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
        ]);

        Member::create($data);

        return redirect()->route('petugas.member.index')->with('success', 'Anggota berhasil ditambahkan.');
    }
}
