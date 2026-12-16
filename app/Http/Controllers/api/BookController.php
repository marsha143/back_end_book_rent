<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with(['category', 'author', 'publisher'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data buku berhasil diambil',
            'data' => $books
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'author_id' => ['required', 'exists:authors,id'],
            'publisher_id' => ['required', 'exists:publishers,id'],
            'judul' => ['required', 'string', 'max:255'],
            'tahun_terbit' => ['required', 'integer', 'digits:4'],
            'stok' => ['required', 'integer', 'min:0'],
            'gambar' => ['nullable', 'string', 'max:255'],
        ]);

        $book = Book::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Buku berhasil ditambahkan',
            'data' => $book->load(['category', 'author', 'publisher'])
        ], 201);
    }

    public function show(string $id)
    {
        $book = Book::with(['category', 'author', 'publisher'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail buku berhasil diambil',
            'data' => $book
        ]);
    }

    public function update(Request $request, string $id)
    {
        $book = Book::findOrFail($id);

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'author_id' => ['required', 'exists:authors,id'],
            'publisher_id' => ['required', 'exists:publishers,id'],
            'judul' => ['required', 'string', 'max:255'],
            'tahun_terbit' => ['required', 'integer', 'digits:4'],
            'stok' => ['required', 'integer', 'min:0'],
            'gambar' => ['nullable', 'string', 'max:255'],
        ]);

        $book->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Buku berhasil diperbarui',
            'data' => $book->load(['category', 'author', 'publisher'])
        ]);
    }

    public function destroy(string $id)
    {
        $book = Book::findOrFail($id);

        if ($book->borrowings()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Buku tidak dapat dihapus karena memiliki riwayat peminjaman'
            ], 422);
        }

        $book->delete();

        return response()->json([
            'success' => true,
            'message' => 'Buku berhasil dihapus'
        ]);
    }
}
