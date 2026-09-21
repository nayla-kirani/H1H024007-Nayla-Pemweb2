<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MatakuliahController extends Controller
{
    private function dataMatakuliah()
    {
        return [
            [
                'kode' => 'IF101',
                'nama' => 'Pemrograman Web II',
                'sks' => 3
            ],
            [
                'kode' => 'IF102',
                'nama' => 'Basis Data',
                'sks' => 3
            ],
            [
                'kode' => 'IF103',
                'nama' => 'Jaringan Komputer',
                'sks' => 2
            ],
            [
                'kode' => 'IF104',
                'nama' => 'Kecerdasan Buatan',
                'sks' => 3
            ],
            [
                'kode' => 'IF105',
                'nama' => 'Sistem Operasi',
                'sks' => 2
            ],
        ];
    }

    public function index(Request $request)
    {
        $matakuliah = $this->dataMatakuliah();

        $q = $request->query('q');

        if ($q) {
            $matakuliah = array_filter($matakuliah, function ($mk) use ($q) {
                return stripos($mk['kode'], $q) !== false
                    || stripos($mk['nama'], $q) !== false;
            });
        }

        return view('matakuliah.index', compact('matakuliah', 'q'));
    }

    public function show(string $kode)
    {
        $matakuliah = $this->dataMatakuliah();

        foreach ($matakuliah as $mk) {
            if ($mk['kode'] === $kode) {
                return view('matakuliah.show', compact('mk'));
            }
        }

        abort(404);
    }
}