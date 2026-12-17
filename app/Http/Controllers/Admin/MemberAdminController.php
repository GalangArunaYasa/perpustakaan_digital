<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MemberAdminController extends Controller
{
    private const MEMBER_ROLE_ID = 3;

    public function index(): View
    {
        $members = User::where('role_id', self::MEMBER_ROLE_ID)->latest()->get();

        return view('admin.member.index', compact('members'));
    }

    public function create(): View
    {
        return view('admin.member.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role_id' => self::MEMBER_ROLE_ID,
        ]);

        return redirect()
            ->route('admin.member.index')
            ->with('success', 'Data member berhasil ditambahkan.');
    }

    public function edit(string $id): View
    {
        $member = User::where('role_id', self::MEMBER_ROLE_ID)->findOrFail($id);

        return view('admin.member.edit', compact('member'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $member = User::where('role_id', self::MEMBER_ROLE_ID)->findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($member->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $member->update($data);

        return redirect()
            ->route('admin.member.index')
            ->with('success', 'Data member berhasil diperbarui.');
    }

    public function destroy(string $id): RedirectResponse
    {
        $member = User::where('role_id', self::MEMBER_ROLE_ID)->findOrFail($id);
        $member->delete();

        return redirect()
            ->route('admin.member.index')
            ->with('success', 'Data member berhasil dihapus.');
    }
}