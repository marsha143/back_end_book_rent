<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    public function index()
    {
        $borrowings = Borrowing::with(['user', 'book.category'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data peminjaman berhasil diambil',
            'data' => $borrowings
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_jatuh_tempo' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        return DB::transaction(function () use ($validated) {
            $book = Book::whereKey($validated['book_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($book->stok <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stok buku habis, tidak bisa dipinjam'
                ], 422);
            }

            $borrowing = Borrowing::create([
                'user_id' => $validated['user_id'],
                'book_id' => $validated['book_id'],
                'tanggal_pinjam' => $validated['tanggal_pinjam'],
                'tanggal_jatuh_tempo' => $validated['tanggal_jatuh_tempo'],
                'status' => 'dipinjam',
            ]);

            $book->decrement('stok');

            return response()->json([
                'success' => true,
                'message' => 'Peminjaman buku berhasil ditambahkan',
                'data' => $borrowing->fresh()->load([
                    'user',
                    'book.category'
                ])
            ], 201);
        });
    }

    public function show(string $id)
    {
        $borrowing = Borrowing::with(['user', 'book.category'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail peminjaman berhasil diambil',
            'data' => $borrowing
        ]);
    }

    public function pengembalian(string $id)
    {
        return DB::transaction(function () use ($id) {
            $borrowing = Borrowing::with('book')
                ->lockForUpdate()
                ->findOrFail($id);

            if ($borrowing->status === 'dikembalikan') {
                return response()->json([
                    'success' => false,
                    'message' => 'Buku sudah dikembalikan sebelumnya'
                ], 422);
            }

            $book = $borrowing->book()
                ->lockForUpdate()
                ->firstOrFail();

            $borrowing->update([
                'tanggal_kembali' => now()->toDateString(),
                'status' => 'dikembalikan'
            ]);

            $book->increment('stok');

            return response()->json([
                'success' => true,
                'message' => 'Buku berhasil dikembalikan',
                'data' => $borrowing->fresh()->load([
                    'user',
                    'book.category'
                ])
            ]);
        });
    }
}
