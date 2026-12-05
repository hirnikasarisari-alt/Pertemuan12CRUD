<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MahasiswaController extends Controller
{
    // Menampilkan semua data mahasiswa
    public function index()
    {
        return response()->json([
            'message' => 'Data mahasiswa berhasil ditampilkan',
            'data' => Mahasiswa::all()
        ]);
    }

    // Menambahkan data mahasiswa
    public function store(Request $request)
    {
        $validated = $request->validate([
         'nim' => 'required|string|max:20|unique:mahasiswas,nim',
         'nama' => 'required|string|max:100',
         'prodi' => 'required|string|max:100',
         'email' => 'required|email|max:100|unique:mahasiswas,email'
       ]);

        $mahasiswa = Mahasiswa::create($validated);

        return response()->json([
            'message' => 'Data mahasiswa berhasil ditambahkan',
            'data' => $mahasiswa
        ], 201);
    }

    // Menampilkan satu data mahasiswa
    public function show(string $id)
    {
        $mahasiswa = Mahasiswa::find($id);

        if (!$mahasiswa) {
            return response()->json([
                'message' => 'Data mahasiswa tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'data' => $mahasiswa
        ]);
    }

    // Mengubah data mahasiswa
    public function update(Request $request, string $id)
    {
        $mahasiswa = Mahasiswa::find($id);

        if (!$mahasiswa) {
            return response()->json([
                'message' => 'Data mahasiswa tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
        'nim' => [
        'required',
        'string',
        'max:20',
        Rule::unique('mahasiswas', 'nim')->ignore($mahasiswa->id)
        ],
        'nama' => 'required|string|max:100',
        'prodi' => 'required|string|max:100',
        'email' => [
        'required',
        'email',
        'max:100',
        Rule::unique('mahasiswas', 'email')->ignore($mahasiswa->id)
       ]
        ]);

        $mahasiswa->update($validated);

        return response()->json([
            'message' => 'Data mahasiswa berhasil diubah',
            'data' => $mahasiswa
        ]);
    }

    // Menghapus data mahasiswa
    public function destroy(string $id)
    {
        $mahasiswa = Mahasiswa::find($id);

        if (!$mahasiswa) {
            return response()->json([
                'message' => 'Data mahasiswa tidak ditemukan'
            ], 404);
        }

        $mahasiswa->delete();

        return response()->json([
            'message' => 'Data mahasiswa berhasil dihapus'
        ]);
    }

    // Mencari mahasiswa berdasarkan NIM (Pencegahan SQL Injection)
public function search(Request $request)
{
    $request->validate([
        'nim' => 'required|string|max:20'
    ]);

    $nim = $request->nim;

    $mahasiswa = Mahasiswa::where('nim', $nim)->first();

    if (!$mahasiswa) {
        return response()->json([
            'message' => 'Data mahasiswa tidak ditemukan'
        ], 404);
    }

    return response()->json([
        'message' => 'Data mahasiswa berhasil ditemukan',
        'data' => $mahasiswa
    ]);
}
}