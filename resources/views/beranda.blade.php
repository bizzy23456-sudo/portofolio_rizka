@extends('layouts.app')

@section('content')

<style>
    .hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
    }

    .hero-text {
        max-width: 50%;
    }

    .hero-text h1 {
        font-size: 42px;
        margin: 10px 0;
    }

    .hero-text h3 {
        color: purple;
    }

    .hero-text p {
        font-size: 16px;
        color: #555;
    }

    .btn {
        background: purple;
        color: white;
        padding: 10px 20px;
        border-radius: 20px;
        text-decoration: none;
        display: inline-block;
        margin-top: 15px;
    }

    .hero img {
        width: 300px;
        border-radius: 50%;
    }

    /* Animasi cursor */
    #typing::after {
        content: "|";
        animation: blink 1s infinite;
        margin-left: 5px;
    }

    @keyframes blink {
        0% { opacity: 1; }
        50% { opacity: 0; }
        100% { opacity: 1; }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .hero {
            flex-direction: column;
            text-align: center;
        }

        .hero-text {
            max-width: 100%;
        }

        .hero img {
            margin-top: 20px;
        }
    }
</style>

<div class="hero">
    
    <div class="hero-text">
        <h3>Halo Semua 👋, Saya</h3>
        <h1>Rizka Putri Darwani</h1>

        <!-- TEXT ANIMASI -->
        <p id="typing"></p>

        <a href="/kontak" class="btn">Hubungi Saya</a>
    </div>

    <div>
        <img src="/images/profile.jpeg" alt="Profile">
    </div>

</div>

<!-- SCRIPT ANIMASI KETIK -->
<script>
    const text = "Saya Mahasiswa UIN BUKITTINGGI, Website ini menampilkan kegiatan saya di Lebaran Idul Fitri 1447 H.";
    let index = 0;

    function typeEffect() {
        if (index < text.length) {
            document.getElementById("typing").innerHTML += text.charAt(index);
            index++;
            setTimeout(typeEffect, 50); // kecepatan ketik
        }
    }

    window.onload = function() {
        typeEffect();
    };
</script>

@endsection