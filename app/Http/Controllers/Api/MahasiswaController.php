<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Mahasiswa::query();

        // Optional filter by prodi
        if ($request->filled('prodi')) {
            $query->where('prodi', 'like', '%' . $request->query('prodi') . '%');
        }

        // Optional filter by angkatan
        if ($request->filled('angkatan')) {
            $query->where('angkatan', $request->query('angkatan'));
        }

        // Optional search by nama or nim
        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nim', 'like', "%{$search}%");
            });
        }

        $mahasiswa = $query->orderBy('nama', 'asc')->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Data mahasiswa berhasil diambil',
            'total' => $mahasiswa->count(),
            'data' => $mahasiswa,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nim' => 'required|string|max:20|unique:mahasiswas,nim',
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:mahasiswas,email',
            'prodi' => 'required|string|max:100',
            'angkatan' => 'required|string|max:4',
            'jenis_kelamin' => 'required|in:L,P',
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
        ]);

        $mahasiswa = Mahasiswa::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Data mahasiswa berhasil ditambahkan',
            'data' => $mahasiswa,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $mahasiswa = Mahasiswa::find($id);

        if (!$mahasiswa) {
            // Also allow finding by NIM
            $mahasiswa = Mahasiswa::where('nim', $id)->first();
        }

        if (!$mahasiswa) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data mahasiswa tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Detail data mahasiswa',
            'data' => $mahasiswa,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $mahasiswa = Mahasiswa::find($id);

        if (!$mahasiswa) {
            $mahasiswa = Mahasiswa::where('nim', $id)->first();
        }

        if (!$mahasiswa) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data mahasiswa tidak ditemukan',
            ], 404);
        }

        $validated = $request->validate([
            'nim' => 'sometimes|required|string|max:20|unique:mahasiswas,nim,' . $mahasiswa->id,
            'nama' => 'sometimes|required|string|max:100',
            'email' => 'sometimes|required|email|max:100|unique:mahasiswas,email,' . $mahasiswa->id,
            'prodi' => 'sometimes|required|string|max:100',
            'angkatan' => 'sometimes|required|string|max:4',
            'jenis_kelamin' => 'sometimes|required|in:L,P',
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
        ]);

        $mahasiswa->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Data mahasiswa berhasil diperbarui',
            'data' => $mahasiswa,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $mahasiswa = Mahasiswa::find($id);

        if (!$mahasiswa) {
            $mahasiswa = Mahasiswa::where('nim', $id)->first();
        }

        if (!$mahasiswa) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data mahasiswa tidak ditemukan',
            ], 404);
        }

        $mahasiswa->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Data mahasiswa berhasil dihapus',
        ]);
    }
}
