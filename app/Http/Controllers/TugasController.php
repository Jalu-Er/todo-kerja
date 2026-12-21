<?php

namespace App\Http\Controllers;

use App\Models\Tugas;
use Illuminate\Http\Request;

class TugasController extends Controller
{
    public function index()
    {
        return response()->json(Tugas::all(), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_tugas' => 'required',
            'kategori' => 'required',
            'deadline' => 'required|date',
            'status' => 'required',
        ]);

        $tugas = Tugas::create($validated);

        return response()->json([
            'message' => 'Tugas berhasil ditambahkan',
            'data' => $tugas
        ], 201);
    }

    public function destroy($id)
    {
        $tugas = Tugas::findOrFail($id);
        $tugas->delete();

        return response()->json([
            'message' => 'Tugas berhasil dihapus'
        ], 200);
    }
}