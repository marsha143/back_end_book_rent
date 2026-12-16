<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::latest()->get();

        return response()->json([
            'message' => 'Data anggota berhasil diambil.',
            'data' => $members,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'alamat' => 'required|string',
            'no_hp' => 'required|string|max:20',
        ]);

        $member = Member::create($validated);

        return response()->json([
            'message' => 'Anggota berhasil ditambahkan.',
            'data' => $member,
        ], 201);
    }

    public function show(string $id)
    {
        $member = Member::findOrFail($id);

        return response()->json([
            'message' => 'Detail anggota berhasil diambil.',
            'data' => $member,
        ]);
    }

    public function update(Request $request, string $id)
    {
        $member = Member::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($member->id),
            ],
            'alamat' => 'required|string',
            'no_hp' => 'required|string|max:20',
        ]);

        $member->update($validated);

        return response()->json([
            'message' => 'Anggota berhasil diperbarui.',
            'data' => $member,
        ]);
    }

    public function destroy(string $id)
    {
        $member = Member::findOrFail($id);

        $member->delete();

        return response()->json([
            'message' => 'Anggota berhasil dihapus.',
        ]);
    }
}
