<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Publisher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PublisherController extends Controller
{
    public function index()
    {
        return response()->json([
            'message' => 'Data penerbit berhasil diambil.',
            'data' => Publisher::latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_penerbit' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:publishers,email',
            'telepon' => 'nullable|string|max:20',
        ]);

        $publisher = Publisher::create($validated);

        return response()->json([
            'message' => 'Penerbit berhasil ditambahkan.',
            'data' => $publisher,
        ], 201);
    }

    public function show(string $id)
    {
        $publisher = Publisher::findOrFail($id);

        return response()->json([
            'message' => 'Detail penerbit berhasil diambil.',
            'data' => $publisher,
        ]);
    }

    public function update(Request $request, string $id)
    {
        $publisher = Publisher::findOrFail($id);

        $validated = $request->validate([
            'nama_penerbit' => 'required|string|max:255',
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('publishers', 'email')->ignore($publisher->id),
            ],
            'telepon' => 'nullable|string|max:20',
        ]);

        $publisher->update($validated);

        return response()->json([
            'message' => 'Penerbit berhasil diperbarui.',
            'data' => $publisher,
        ]);
    }

    public function destroy(string $id)
    {
        $publisher = Publisher::findOrFail($id);

        $publisher->delete();

        return response()->json([
            'message' => 'Penerbit berhasil dihapus.',
        ]);
    }
}
