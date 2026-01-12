<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;

class AbsensiController extends Controller
{
    // Tampilkan semua data absensi
    public function index()
    {
        $absensis = Absensi::with('siswa')->get(); // ambil relasi siswa
        return response()->json($absensis);
    }

    // Tampilkan data absensi per ID
    public function show($id)
    {
        $absensi = Absensi::with('siswa')->find($id);
        if (!$absensi) {
            return response()->json(['message' => 'Absensi tidak ditemukan'], 404);
        }
        return response()->json($absensi);
    }

    // Tambah absensi baru
    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'tanggal' => 'required|date',
            'status' => 'required|in:Hadir,Sakit,Izin,Alpa'
        ]);

        $absensi = Absensi::create([
            'siswa_id' => $request->siswa_id,
            'tanggal' => $request->tanggal,
            'status' => $request->status
        ]);

        return response()->json([
            'message' => 'Absensi berhasil ditambahkan',
            'data' => $absensi
        ], 201);
    }

    // Update absensi
    public function update(Request $request, $id)
    {
        $absensi = Absensi::find($id);
        if (!$absensi) {
            return response()->json(['message' => 'Absensi tidak ditemukan'], 404);
        }

        $request->validate([
            'siswa_id' => 'exists:siswas,id',
            'tanggal' => 'date',
            'status' => 'in:Hadir,Sakit,Izin,Alpa'
        ]);

        $absensi->update($request->all());

        return response()->json([
            'message' => 'Absensi berhasil diupdate',
            'data' => $absensi
        ]);
    }

    // Hapus absensi
    public function destroy($id)
    {
        $absensi = Absensi::find($id);
        if (!$absensi) {
            return response()->json(['message' => 'Absensi tidak ditemukan'], 404);
        }

        $absensi->delete();

        return response()->json(['message' => 'Absensi berhasil dihapus']);
    }
}
