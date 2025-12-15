@extends('layouts.master')

@section('title', 'Data Mahasiswa')

@section('content')

<h2>Data Pengunjung</h2>

@if(session('success'))
<div style="padding:10px; background:#d4edda; color:#155724; margin-bottom:15px;">
    {{ session('success') }}
</div>
@endif

<a href="{{ route('mahasiswa.create') }}" 
   style="padding:10px 15px; background:#ff8c00; color:white; border-radius:5px; text-decoration:none;">
   + Tambah Pengunjung
</a>

<br><br>

<table border="1" width="100%" cellpadding="8" cellspacing="0">
    <tr style="background:#e0e0e0; color:#000;">
        <th>No</th>
        <th>Nama</th>
        <th>ID_Tiket</th>
        <th>Wahana</th>
        <th>Aksi</th>
    </tr>

    @foreach ($mahasiswa as $m)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $m->nama }}</td>
        <td>{{ $m->nim }}</td>
        <td>{{ $m->fakultas }}</td>
        <td>
            <a href="{{ route('mahasiswa.edit', $m->id) }}" style="color:blue;">Edit</a> |
            <a href="{{ route('mahasiswa.delete', $m->id) }}" onclick="return confirm('Hapus data?')" style="color:red;">Delete</a>
        </td>
    </tr>
    @endforeach
</table>

@endsection
