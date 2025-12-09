<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    // CREATE
    public function create(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required',
            'jurusan' => 'required'
        ]);

        $kelas = Kelas::create($request->all());

        return response()->json([
            'message' => 'Data kelas berhasil ditambahkan',
            'data' => $kelas
        ]);
    }

    // READ
    public function read()
    {
        return response()->json(Kelas::all());
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $kelas = Kelas::find($id);

        if (!$kelas) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $kelas->update($request->all());

        return response()->json([
            'message' => 'Data kelas berhasil diupdate',
            'data' => $kelas
        ]);
    }

    // DELETE
    public function delete($id)
    {
        $kelas = Kelas::find($id);

        if (!$kelas) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $kelas->delete();

        return response()->json(['message' => 'Data kelas berhasil dihapus']);
    }
}
