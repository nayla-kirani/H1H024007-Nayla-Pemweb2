<?php

namespace Database\Seeders;

use App\Models\Matakuliah;
use Illuminate\Database\Seeder;

class MatakuliahSeeder extends Seeder
{
    public function run(): void
    {
        $daftar = [
            [
                'kode' => 'TK101',
                'nama' => 'Dasar Pemrograman',
                'sks' => 3,
                'semester' => 1,
            ],
            [
                'kode' => 'TK102',
                'nama' => 'Sistem Digital',
                'sks' => 3,
                'semester' => 1,
            ],
            [
                'kode' => 'TK201',
                'nama' => 'Pemrograman Web',
                'sks' => 3,
                'semester' => 2,
            ],
            [
                'kode' => 'TK202',
                'nama' => 'Basis Data',
                'sks' => 3,
                'semester' => 2,
            ],
            [
                'kode' => 'TK301',
                'nama' => 'Jaringan Komputer',
                'sks' => 3,
                'semester' => 3,
            ],
            [
                'kode' => 'TK302',
                'nama' => 'Sistem Operasi',
                'sks' => 3,
                'semester' => 3,
            ],
            [
                'kode' => 'TK401',
                'nama' => 'Rekayasa Perangkat Lunak',
                'sks' => 3,
                'semester' => 4,
            ],
            [
                'kode' => 'TK402',
                'nama' => 'Keamanan Komputer',
                'sks' => 3,
                'semester' => 4,
            ],
        ];

        foreach ($daftar as $item) {
            Matakuliah::create($item);
        }
    }
}