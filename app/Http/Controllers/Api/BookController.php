<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    // MENAMPILKAN SEMUA BUKU
    public function index()
    {
        return response()->json([
            'message' => 'Daftar buku berhasil diambil',
            'data' => Book::all()
        ], 200);
    }

    // MENAMPILKAN DETAIL BUKU
    public function show($id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'message' => 'Buku tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'message' => 'Detail buku berhasil diambil',
            'data' => $book
        ], 200);
    }

    // MENAMBAHKAN BUKU
    public function store(StoreBookRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers');
        }

        $book = Book::create($data);

        return response()->json([
            'message' => 'Buku berhasil ditambahkan',
            'data' => $book
        ], 201);
    }

    // MENGUBAH DATA BUKU
    public function update(UpdateBookRequest $request, $id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'message' => 'Buku tidak ditemukan'
            ], 404);
        }

        $data = $request->validated();

        if ($request->hasFile('cover')) {
            if ($book->cover) {
                Storage::disk('local')->delete($book->cover);
            }

            $data['cover'] = $request->file('cover')->store('covers');
        }

        $book->update($data);

        return response()->json([
            'message' => 'Buku berhasil diperbarui',
            'data' => $book
        ], 200);
    }

    // MENGHAPUS BUKU
    public function destroy($id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'message' => 'Buku tidak ditemukan'
            ], 404);
        }

        if ($book->cover) {
            Storage::disk('local')->delete($book->cover);
        }

        $book->delete();

        return response()->json([
            'message' => 'Buku berhasil dihapus'
        ], 200);
    }

    // MENAMPILKAN COVER BUKU
public function cover($id)
{
    $book = Book::find($id);

    if (!$book) {
        return response()->json([
            'message' => 'Buku tidak ditemukan'
        ], 404);
    }

    if (!$book->cover || !Storage::disk('local')->exists($book->cover)) {
        return response()->json([
            'message' => 'Cover buku tidak ditemukan'
        ], 404);
    }

    return response()->file(
        Storage::disk('local')->path($book->cover)
    );
}
}