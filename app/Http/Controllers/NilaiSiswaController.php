<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NilaiSiswa;
use App\Models\Siswa;

class NilaiSiswaController extends Controller
{
    // Daftar semua nilai siswa
    public function index()
    {
        $nilai = NilaiSiswa::with('siswa')->get();
        return response()->json($nilai);
    }

    // Detail nilai berdasarkan ID
    public function show($id)
    {
        $nilai = NilaiSiswa::with('siswa')->find($id);
        if (!$nilai) {
            return response()->json(['message' => 'Nilai tidak ditemukan'], 404);
        }
        return response()->json($nilai);
    }

    // Tambah nilai baru
    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'mata_pelajaran' => 'required|string',
            'nilai' => 'required|integer|min:0|max:100',
            'semester' => 'required|string'
        ]);

        $nilai = NilaiSiswa::create($request->all());

        return response()->json([
            'message' => 'Nilai berhasil ditambahkan',
            'data' => $nilai
        ], 201);
    }

    // Update nilai
    public function update(Request $request, $id)
    {
        $nilai = NilaiSiswa::find($id);
        if (!$nilai) {
            return response()->json(['message' => 'Nilai tidak ditemukan'], 404);
        }

        $request->validate([
            'siswa_id' => 'exists:siswas,id',
            'mata_pelajaran' => 'string',
            'nilai' => 'integer|min:0|max:100',
            'semester' => 'string'
        ]);

        $nilai->update($request->all());

        return response()->json([
            'message' => 'Nilai berhasil diupdate',
            'data' => $nilai
        ]);
    }

    // Hapus nilai
    public function destroy($id)
    {
        $nilai = NilaiSiswa::find($id);
        if (!$nilai) {
            return response()->json(['message' => 'Nilai tidak ditemukan'], 404);
        }

        $nilai->delete();

        return response()->json(['message' => 'Nilai berhasil dihapus']);
    }
}
