@extends('layouts.master')

@section('title', 'Tambah Mahasiswa')

@section('content')

<h2>Tambah Mahasiswa</h2>

<form action="{{ route('mahasiswa.store') }}" method="POST">
    @csrf

    <label>Nama:</label><br>
    <input type="text" name="nama" required><br><br>

    <label>ID_Tiket:</label><br>
    <input type="text" name="nim" required><br><br>

    <label>Wahana:</label><br>
    <input type="text" name="fakultas" required><br><br>

    <button type="submit" style="padding:10px 20px; background:green; color:white;">Simpan</button>
</form>

@endsection
