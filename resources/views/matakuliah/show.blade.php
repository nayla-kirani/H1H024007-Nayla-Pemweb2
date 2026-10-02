@extends('layouts.app')

@section('judul', 'Detail Matakuliah')

@section('konten')

<h1 class="mb-4">Detail Matakuliah</h1>

<x-kartu-info judul="Informasi Matakuliah">
    <p>
        <strong>Kode:</strong>
        {{ $mk['kode'] }}
    </p>

    <p>
        <strong>Nama:</strong>
        {{ $mk['nama'] }}
    </p>

    <p>
        <strong>SKS:</strong>
        <x-badge-sks :sks="$mk['sks']" />
    </p>
</x-kartu-info>

<a
    href="{{ route('matakuliah.index') }}"
    class="btn btn-secondary"
>
    Kembali
</a>

@endsection