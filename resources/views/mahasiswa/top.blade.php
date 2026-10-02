@extends('layouts.app')

@section('judul', 'Top 10 Mahasiswa')

@section('konten')

<h1 class="h3 mb-4">Top 10 Mahasiswa Teknik Komputer</h1>

<div class="card">

    <div class="card-header">
        <strong>Mahasiswa dengan IPK Tertinggi</strong>
    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover mb-0">

                <thead>
                    <tr>
                        <th>Ranking</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Program Studi</th>
                        <th>Angkatan</th>
                        <th>IPK</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($mahasiswa as $mhs)

                        <tr>
                            <td>
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                {{ $mhs->nim }}
                            </td>

                            <td>
                                {{ $mhs->nama }}
                            </td>

                            <td>
                                {{ $mhs->programStudi->nama }}
                            </td>

                            <td>
                                {{ $mhs->angkatan }}
                            </td>

                            <td>
                                {{ number_format($mhs->ipk, 2) }}
                            </td>

                            <td>
                                <a
                                    href="{{ route('mahasiswa.show', $mhs) }}"
                                    class="btn btn-sm btn-primary"
                                >
                                    Detail
                                </a>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center">
                                Data mahasiswa tidak ditemukan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

<a
    href="{{ route('mahasiswa.index') }}"
    class="btn btn-secondary mt-3"
>
    Kembali
</a>

@endsection