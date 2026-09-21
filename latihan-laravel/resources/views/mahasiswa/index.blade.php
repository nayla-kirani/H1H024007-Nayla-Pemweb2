@extends('layouts.app')

@section('judul', 'Daftar Mahasiswa')

@section('konten')

<h1 class="h3 mb-4">Daftar Mahasiswa</h1>

<div class="card">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Program Studi</th>
                        <th>Angkatan</th>
                        <th>IPK</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($mahasiswa as $mhs)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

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
                                {{ $mhs->ipk }}
                            </td>

                            <td>
                                @if ($mhs->aktif)
                                    <span class="badge bg-success">
                                        Aktif
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        Tidak Aktif
                                    </span>
                                @endif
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
                            <td colspan="8" class="text-center">
                                Data mahasiswa tidak ditemukan.
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

    </div>
</div>

@endsection