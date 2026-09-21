<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use App\Models\Matakuliah;
use Illuminate\Database\Seeder;

class MahasiswaMatakuliahSeeder extends Seeder
{
    public function run(): void
    {
        $mahasiswa = Mahasiswa::all();
        $matakuliah = Matakuliah::all();

        foreach ($mahasiswa as $mhs) {
            $pilihan = $matakuliah
                ->random(min(3, $matakuliah->count()));

            $data = [];

            foreach ($pilihan as $mk) {
                $data[$mk->id] = [
                    'nilai' => fake()->randomFloat(2, 70, 100),
                ];
            }

            $mhs->matakuliah()->sync($data);
        }
    }
}