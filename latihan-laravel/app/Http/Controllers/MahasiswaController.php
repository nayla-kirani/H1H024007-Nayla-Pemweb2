<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Support\Facades\DB;

class MahasiswaController extends Controller
{
    public function index()
{
    DB::listen(function ($kueri) {
        logger($kueri->sql);
    });

    $mahasiswa = Mahasiswa::orderBy('nama')
        ->get();

    return view('mahasiswa.index', compact('mahasiswa'));
}

    public function show(Mahasiswa $mahasiswa)
    {
        $mahasiswa->load([
            'programStudi',
            'matakuliah',
        ]);

        return view('mahasiswa.show', compact('mahasiswa'));
    }

    public function top()
    {
        $mahasiswa = Mahasiswa::with('programStudi')
            ->whereHas('programStudi', function ($query) {
                $query->where('kode', 'TK');
            })
            ->orderByDesc('ipk')
            ->limit(10)
            ->get();

        return view('mahasiswa.top', compact('mahasiswa'));
    }
}