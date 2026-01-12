<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;

class SiswaController extends Controller
{
    // 1. Tampilkan semua siswa
    public function index()
    {
        $siswas = Siswa::all();

        return response()->json([
            'message' => 'Daftar semua siswa',
            'data' => $siswas
        ]);
    }

    // 2. Tampilkan detail siswa berdasarkan ID
    public function show($id)
    {
        $siswa = Siswa::find($id);

        if (!$siswa) {
            return response()->json([
                'message' => 'Siswa tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'message' => 'Detail siswa',
            'data' => $siswa
        ]);
    }

    // 3. Tambah siswa baru
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama' => 'required|string',
            'email' => 'required|email|unique:siswas',
            'nis' => 'required|unique:siswas',
            'kelas' => 'required|string'
        ]);

        $siswa = Siswa::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'nis' => $request->nis,
            'kelas' => $request->kelas
        ]);

        return response()->json([
            'message' => 'Siswa berhasil ditambahkan',
            'data' => $siswa
        ], 201);
    }

    // 4. Update data siswa
    public function update(Request $request, $id)
    {
        $siswa = Siswa::find($id);

        if (!$siswa) {
            return response()->json([
                'message' => 'Siswa tidak ditemukan'
            ], 404);
        }

        // Validasi input
        $request->validate([
            'nama' => 'sometimes|required|string',
            'email' => 'sometimes|required|email|unique:siswas,email,' . $id,
            'nis' => 'sometimes|required|unique:siswas,nis,' . $id,
            'kelas' => 'sometimes|required|string'
        ]);

        // Update siswa
        $siswa->update($request->only(['nama','email','nis','kelas']));

        return response()->json([
            'message' => 'Siswa berhasil diperbarui',
            'data' => $siswa
        ]);
    }

    // 5. Hapus siswa
    public function destroy($id)
    {
        $siswa = Siswa::find($id);

        if (!$siswa) {
            return response()->json([
                'message' => 'Siswa tidak ditemukan'
            ], 404);
        }

        $siswa->delete();

        return response()->json([
            'message' => 'Siswa berhasil dihapus'
        ]);
    }
}

