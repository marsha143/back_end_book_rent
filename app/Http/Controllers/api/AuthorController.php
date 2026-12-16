<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AuthorController extends Controller
{
    public function index()
    {
        return response()->json([
            'message' => 'Data penulis berhasil diambil.',
            'data' => Author::latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_penulis' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:authors,email',
        ]);

        $author = Author::create($validated);

        return response()->json([
            'message' => 'Penulis berhasil ditambahkan.',
            'data' => $author,
        ], 201);
    }

    public function show(string $id)
    {
        $author = Author::findOrFail($id);

        return response()->json([
            'message' => 'Detail penulis berhasil diambil.',
            'data' => $author,
        ]);
    }

    public function update(Request $request, string $id)
    {
        $author = Author::findOrFail($id);

        $validated = $request->validate([
            'nama_penulis' => 'required|string|max:255',
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('authors', 'email')->ignore($author->id),
            ],
        ]);

        $author->update($validated);

        return response()->json([
            'message' => 'Penulis berhasil diperbarui.',
            'data' => $author,
        ]);
    }

    public function destroy(string $id)
    {
        $author = Author::findOrFail($id);

        $author->delete();

        return response()->json([
            'message' => 'Penulis berhasil dihapus.',
        ]);
    }
}
