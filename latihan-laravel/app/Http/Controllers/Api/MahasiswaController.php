<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMahasiswaRequest;
use App\Http\Requests\UpdateMahasiswaRequest;
use App\Http\Resources\MahasiswaResource;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $kueri = Mahasiswa::query()->with('programStudi');

        // Pencarian berdasarkan NIM atau nama
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $kueri->where(function ($q) use ($cari) {
                $q->where('nim', 'like', "%{$cari}%")
                    ->orWhere('nama', 'like', "%{$cari}%");
            });
        }

        // Filter berdasarkan angkatan
        if ($request->filled('angkatan')) {
            $kueri->where('angkatan', $request->angkatan);
        }

        // Filter berdasarkan program studi
        if ($request->filled('program_studi_id')) {
            $kueri->where('program_studi_id', $request->program_studi_id);
        }

        // Sorting
        $kolomUrut = $request->get('urut', 'nama');
        $arah = $request->get('arah', 'asc');

        $kolomDiizinkan = ['nama', 'nim', 'angkatan', 'ipk'];

        if (!in_array($kolomUrut, $kolomDiizinkan)) {
            $kolomUrut = 'nama';
        }

        if (!in_array($arah, ['asc', 'desc'])) {
            $arah = 'asc';
        }

        $kueri->orderBy($kolomUrut, $arah);

        // Pagination
        $perHalaman = min((int) $request->get('per_halaman', 10), 100);

        return MahasiswaResource::collection(
            $kueri->paginate($perHalaman)
        );
    }

    public function store(StoreMahasiswaRequest $request)
    {
        $mahasiswa = Mahasiswa::create($request->validated());

        $mahasiswa->load('programStudi');

        return response()->json([
            'sukses' => true,
            'pesan' => 'Mahasiswa berhasil ditambahkan',
            'data' => new MahasiswaResource($mahasiswa),
        ], 201);
    }

    public function show(Mahasiswa $mahasiswa)
    {
        $mahasiswa->load('programStudi');

        return new MahasiswaResource($mahasiswa);
    }

    public function update(
        UpdateMahasiswaRequest $request,
        Mahasiswa $mahasiswa
    ) {
        $mahasiswa->update($request->validated());

        $mahasiswa->load('programStudi');

        return response()->json([
            'sukses' => true,
            'pesan' => 'Data mahasiswa berhasil diperbarui',
            'data' => new MahasiswaResource($mahasiswa),
        ]);
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();

        return response()->json([
            'sukses' => true,
            'pesan' => 'Mahasiswa berhasil dihapus',
        ]);
    }
}