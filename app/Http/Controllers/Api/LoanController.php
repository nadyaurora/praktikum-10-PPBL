<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    // MENAMPILKAN PEMINJAMAN MILIK USER
    public function index(Request $request)
    {
        $loans = Loan::with('book')
            ->where('user_id', $request->user()->id)
            ->get();

        return response()->json([
            'message' => 'Daftar peminjaman berhasil diambil',
            'data' => $loans
        ], 200);
    }

    // MENAMBAHKAN PEMINJAMAN
    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
        ]);

        $validated['user_id'] = $request->user()->id;
        $validated['status'] = 'Dipinjam';

        $loan = Loan::create($validated);

        return response()->json([
            'message' => 'Peminjaman berhasil ditambahkan',
            'data' => $loan
        ], 201);
    }

    // MELIHAT DETAIL PEMINJAMAN
    public function show(Request $request, $id)
    {
        $loan = Loan::with('book')->find($id);

        if (!$loan) {
            return response()->json([
                'message' => 'Peminjaman tidak ditemukan'
            ], 404);
        }

        if ($loan->user_id != $request->user()->id) {
            return response()->json([
                'message' => 'Anda tidak memiliki akses'
            ], 403);
        }

        return response()->json([
            'message' => 'Detail peminjaman berhasil diambil',
            'data' => $loan
        ], 200);
    }

    // MENGUBAH PEMINJAMAN
    public function update(Request $request, $id)
    {
        $loan = Loan::find($id);

        if (!$loan) {
            return response()->json([
                'message' => 'Peminjaman tidak ditemukan'
            ], 404);
        }

        if ($loan->user_id != $request->user()->id) {
            return response()->json([
                'message' => 'Anda tidak memiliki akses'
            ], 403);
        }

        $validated = $request->validate([
            'book_id' => 'sometimes|required|exists:books,id',
            'tanggal_pinjam' => 'sometimes|required|date',
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
            'status' => 'sometimes|required|in:Dipinjam,Dikembalikan',
        ]);

        $loan->update($validated);

        return response()->json([
            'message' => 'Peminjaman berhasil diperbarui',
            'data' => $loan
        ], 200);
    }

    // MENGHAPUS PEMINJAMAN
    public function destroy(Request $request, $id)
    {
        $loan = Loan::find($id);

        if (!$loan) {
            return response()->json([
                'message' => 'Peminjaman tidak ditemukan'
            ], 404);
        }

        if ($loan->user_id != $request->user()->id) {
            return response()->json([
                'message' => 'Anda tidak memiliki akses'
            ], 403);
        }

        $loan->delete();

        return response()->json([
            'message' => 'Peminjaman berhasil dihapus'
        ], 200);
    }
}