@extends('layouts.master')

@section('title', 'Contact')

@section('content')
<div style="max-width:900px; margin:auto;">

    <h2 style="margin-bottom:20px;">Contact Me</h2>

    <div style="
        display:flex;
        gap:30px;
        align-items:center;
        flex-wrap:wrap;
        background:#f9f9f9;
        padding:25px;
        border-radius:15px;
        box-shadow:0 4px 10px rgba(0,0,0,0.1);
    ">

        <!-- Foto -->
        <div style="flex:1; min-width:250px; text-align:center;">
            <img 
                src="{{ asset('images/fotoku.jpeg') }}" 
                alt="Foto Hanisa"
                style="
                    width:200px;
                    height:200px;
                    object-fit:cover;
                    border-radius:50%;
                    border:4px solid #ddd;
                "
            >
        </div>

        <!-- Informasi Kontak -->
        <div style="flex:2; min-width:300px;">
            <h3 style="margin-bottom:15px;">Hanisa Aulia Fitriani</h3>

            <p style="line-height:1.8;">
                📧 <b>Email:</b><br>
                <a href="mailto:hanisaaulia57@gmail.com" style="text-decoration:none;">
                    hanisaaulia57@gmail.com
                </a>
            </p>

            <p style="line-height:1.8;">
                📸 <b>Instagram:</b><br>
                <a href="https://instagram.com/hns.alfitrn" target="_blank" style="text-decoration:none;">
                    @hns.alfitrn
                </a>
            </p>

            <p style="line-height:1.8;">
                📞 <b>No. Telepon:</b><br>
                <a href="tel:081234567890" style="text-decoration:none;">
                    0858-8280-2316
                </a>
            </p>
        </div>

    </div>

</div>
@endsection

