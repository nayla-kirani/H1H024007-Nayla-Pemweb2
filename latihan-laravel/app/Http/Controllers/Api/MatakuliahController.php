<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMatakuliahRequest;
use App\Http\Requests\UpdateMatakuliahRequest;
use App\Http\Resources\MatakuliahResource;
use App\Models\Matakuliah;
use Illuminate\Http\Request;

class MatakuliahController extends Controller
{
    public function index(Request $request)
    {
        $kueri = Matakuliah::query();

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $kueri->where(function ($q) use ($cari) {
                $q->where('kode', 'like', "%{$cari}%")
                    ->orWhere('nama', 'like', "%{$cari}%");
            });
        }

        if ($request->filled('semester')) {
            $kueri->where('semester', $request->semester);
        }

        if ($request->filled('sks')) {
            $kueri->where('sks', $request->sks);
        }

        $kolomUrut = $request->get('urut', 'kode');
        $arah = $request->get('arah', 'asc');

        $kolomDiizinkan = ['kode', 'nama', 'sks', 'semester'];

        if (!in_array($kolomUrut, $kolomDiizinkan)) {
            $kolomUrut = 'kode';
        }

        if (!in_array($arah, ['asc', 'desc'])) {
            $arah = 'asc';
        }

        $kueri->orderBy($kolomUrut, $arah);

        $perHalaman = min((int) $request->get('per_halaman', 10), 100);

        return MatakuliahResource::collection(
            $kueri->paginate($perHalaman)
        );
    }

    public function store(StoreMatakuliahRequest $request)
    {
        $matakuliah = Matakuliah::create($request->validated());

        return response()->json([
            'sukses' => true,
            'pesan' => 'Mata kuliah berhasil ditambahkan',
            'data' => new MatakuliahResource($matakuliah),
        ], 201);
    }

    public function show(Matakuliah $matakuliah)
    {
        return new MatakuliahResource($matakuliah);
    }

    public function update(
        UpdateMatakuliahRequest $request,
        Matakuliah $matakuliah
    ) {
        $matakuliah->update($request->validated());

        return response()->json([
            'sukses' => true,
            'pesan' => 'Data mata kuliah berhasil diperbarui',
            'data' => new MatakuliahResource($matakuliah),
        ]);
    }

    public function destroy(Matakuliah $matakuliah)
    {
        $matakuliah->delete();

        return response()->json([
            'sukses' => true,
            'pesan' => 'Mata kuliah berhasil dihapus',
        ]);
    }
}