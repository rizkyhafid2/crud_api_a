<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    // CREATE
    public function create(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nip' => 'required|unique:gurus,nip',
            'mapel' => 'required'
        ]);

        $guru = Guru::create($request->all());

        return response()->json([
            'message' => 'Data guru berhasil ditambahkan',
            'data' => $guru
        ]);
    }

    // READ
    public function read()
    {
        return response()->json(Guru::all());
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $guru = Guru::find($id);

        if (!$guru) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $guru->update($request->all());

        return response()->json([
            'message' => 'Data guru berhasil diupdate',
            'data' => $guru
        ]);
    }

    // DELETE
    public function delete($id)
    {
        $guru = Guru::find($id);

        if (!$guru) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $guru->delete();

        return response()->json(['message' => 'Data guru berhasil dihapus']);
    }
}
