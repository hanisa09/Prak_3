@extends('layouts.master')

@section('title', 'Edit Mahasiswa')

@section('content')

<h2>Edit Data Mahasiswa</h2>

<form action="{{ route('mahasiswa.update', $m->id) }}" method="POST">
    @csrf

    <label>Nama:</label><br>
    <input type="text" name="nama" value="{{ $m->nama }}" required><br><br>

    <label>ID_Tiket:</label><br>
    <input type="text" name="nim" value="{{ $m->nim }}" required><br><br>

    <label>Wahana:</label><br>
    <input type="text" name="fakultas" value="{{ $m->fakultas }}" required><br><br>

    <button type="submit" style="padding:10px 20px; background:blue; color:white;">Update</button>
</form>

@endsection
