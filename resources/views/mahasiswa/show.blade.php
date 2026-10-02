@extends('layouts.app')

@section('judul', 'Detail Mahasiswa')

@section('konten')

<h1 class="h3 mb-4">Detail Mahasiswa</h1>

<div class="card mb-4">
    <div class="card-header">
        <strong>Informasi Mahasiswa</strong>
    </div>

    <div class="card-body">

        <div class="row mb-2">
            <div class="col-md-3">
                <strong>NIM</strong>
            </div>

            <div class="col-md-9">
                {{ $mahasiswa->nim }}
            </div>
        </div>

        <div class="row mb-2">
            <div class="col-md-3">
                <strong>Nama</strong>
            </div>

            <div class="col-md-9">
                {{ $mahasiswa->nama }}
            </div>
        </div>

        <div class="row mb-2">
            <div class="col-md-3">
                <strong>Email</strong>
            </div>

            <div class="col-md-9">
                {{ $mahasiswa->email }}
            </div>
        </div>

        <div class="row mb-2">
            <div class="col-md-3">
                <strong>Program Studi</strong>
            </div>

            <div class="col-md-9">
                {{ $mahasiswa->programStudi->nama }}
            </div>
        </div>

        <div class="row mb-2">
            <div class="col-md-3">
                <strong>Jenjang</strong>
            </div>

            <div class="col-md-9">
                {{ $mahasiswa->programStudi->jenjang }}
            </div>
        </div>

        <div class="row mb-2">
            <div class="col-md-3">
                <strong>Angkatan</strong>
            </div>

            <div class="col-md-9">
                {{ $mahasiswa->angkatan }}
            </div>
        </div>

        <div class="row mb-2">
            <div class="col-md-3">
                <strong>IPK</strong>
            </div>

            <div class="col-md-9">
                {{ $mahasiswa->ipk }}
            </div>
        </div>

        <div class="row">
            <div class="col-md-3">
                <strong>Status</strong>
            </div>

            <div class="col-md-9">
                @if ($mahasiswa->aktif)
                    <span class="badge bg-success">Aktif</span>
                @else
                    <span class="badge bg-secondary">Tidak Aktif</span>
                @endif
            </div>
        </div>

    </div>
</div>


<div class="card">

    <div class="card-header">
        <strong>Daftar Mata Kuliah</strong>
    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover mb-0">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Mata Kuliah</th>
                        <th>SKS</th>
                        <th>Semester</th>
                        <th>Nilai</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($mahasiswa->matakuliah as $mk)

                        <tr>

                            <td>
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                {{ $mk->kode }}
                            </td>

                            <td>
                                {{ $mk->nama }}
                            </td>

                            <td>
                                {{ $mk->sks }}
                            </td>

                            <td>
                                {{ $mk->semester }}
                            </td>

                            <td>
                                {{ $mk->pivot->nilai }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center">
                                Mahasiswa belum memiliki mata kuliah.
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