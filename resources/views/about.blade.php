@extends('layouts.master')

@section('title', 'About')

@section('content')
<div style="max-width:1000px; margin:auto;">

    <h2 style="margin-bottom:20px;">Tentang Telaga Menjer</h2>

    <div style="
        display:flex;
        gap:30px;
        align-items:center;
        flex-wrap:wrap;
    ">

        <!-- Kolom Kiri: Teks -->
        <div style="flex:1; min-width:300px;">
            <p style="text-align:justify; line-height:1.8;">
                Telaga Menjer merupakan telaga alami yang terletak di Kabupaten Wonosobo,
                Jawa Tengah. Telaga ini berada di kawasan pegunungan dengan udara yang sejuk
                serta pemandangan alam yang masih asri.
            </p>

            <p style="text-align:justify; line-height:1.8;">
                Selain berfungsi sebagai sumber air, Telaga Menjer juga dimanfaatkan sebagai
                tempat budidaya ikan dan objek wisata. Keindahan telaga yang dikelilingi
                perbukitan hijau menjadikannya tempat yang cocok untuk bersantai.
            </p>

            <p style="text-align:justify; line-height:1.8;">
                Suasana yang tenang dan panorama alam yang indah membuat Telaga Menjer
                menjadi destinasi favorit bagi wisatawan lokal maupun luar daerah.
            </p>
        </div>

        <!-- Kolom Kanan: Gambar -->
        <div style="flex:1; min-width:300px;">
            <img 
                src="{{ asset('images/menjer2.jpg') }}" 
                alt="Telaga Menjer"
                style="width:100%; border-radius:15px;"
            >
        </div>

    </div>
</div>
@endsection

