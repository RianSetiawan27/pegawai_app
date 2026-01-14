<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    public function index()
    {
        return response()->json(Pegawai::all(), 200);
    }

    public function store(Request $request)
    {
        $pegawai = Pegawai::create($request->all());
        return response()->json($pegawai, 201);
    }

    public function show($id)
    {
        $pegawai = Pegawai::find($id);

        if (!$pegawai) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        return response()->json($pegawai, 200);
    }

    public function update(Request $request, $id)
    {
        $pegawai = Pegawai::find($id);

        if (!$pegawai) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $pegawai->update($request->all());
        return response()->json($pegawai, 200);
    }

    public function destroy($id)
    {
        $pegawai = Pegawai::find($id);

        if (!$pegawai) {
            return response()->json(['message' => 'Data berhasil dihapus'], 200);
        }

        $pegawai->delete();
        return response()->json(['message' => 'Data berhasil dihapus'], 200);
    }
}
