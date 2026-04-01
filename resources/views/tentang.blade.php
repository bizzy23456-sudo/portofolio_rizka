@extends('layouts.app')

@section('content')
<style>
/* Background utama */
.eid-about {
    height: 100vh;
    background: linear-gradient(135deg, #021c15, #064e3b, #065f46);
    overflow: hidden;
    position: relative;
}

/* 🌙 Bulan */
.moon {
    position: absolute;
    top: 80px;
    right: 120px;
    width: 110px;
    height: 110px;
    border-radius: 50%;
    background: radial-gradient(circle, #fff, #fde68a);
    box-shadow: 0 0 60px rgba(255,255,200,0.8);
    animation: floatMoon 6s ease-in-out infinite;
}

@keyframes floatMoon {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-20px); }
}

/* ✨ Bintang */
.stars {
    position: absolute;
    width: 100%;
    height: 100%;
    background: url('/images/stars.png');
    animation: twinkle 3s infinite alternate;
    opacity: 0.5;
}

@keyframes twinkle {
    from { opacity: 0.2; }
    to { opacity: 0.7; }
}

/* 🕌 Masjid */
.mosque {
    position: absolute;
    bottom: 0;
    width: 100%;
    height: 200px;
    background: url('/images/mosque-silhouette.png') no-repeat bottom center;
    background-size: contain;
    opacity: 0.25;
}

/* ✨ Partikel */
.particles {
    position: absolute;
    width: 100%;
    height: 100%;
}

.particle {
    position: absolute;
    top: -10px;
    width: 6px;
    height: 6px;
    background: #fef08a;
    border-radius: 50%;
    box-shadow: 0 0 10px #fde68a;
    animation: fall linear infinite;
}

@keyframes fall {
    to {
        transform: translateY(110vh);
    }
}

/* Konten */
.content {
    position: relative;
    z-index: 2;
    max-width: 700px;
    margin: auto;
    top: 50%;
    transform: translateY(-50%);
    animation: fadeUp 1.5s ease;
}

@keyframes fadeUp {
    from {
        opacity: 0;
        transform: translateY(50px);
    }
    to {
        opacity: 1;
        transform: translateY(-50%);
    }
}

/* Teks */
.title {
    font-size: 3rem;
    font-weight: bold;
}

.greeting {
    margin: 15px 0;
}

.text {
    line-height: 1.8;
}

/* Card Lebaran */
.eid-card {
    margin: 30px 0;
    padding: 25px;
    border-radius: 20px;
    backdrop-filter: blur(15px);
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.2);
    box-shadow: 0 0 40px rgba(16,185,129,0.4);
}

.closing {
    font-style: italic;
    opacity: 0.8;
}

/* Paksa semua teks jadi putih */
.eid-about,
.eid-about h1,
.eid-about h2,
.eid-about h3,
.eid-about h4,
.eid-about h5,
.eid-about h6,
.eid-about p {
    color: #ffffff !important;
}

/* Glow halus untuk teks */
.eid-about .title,
.eid-about .greeting,
.eid-about .text,
.eid-about .closing {
    text-shadow: 0 0 10px rgba(255,255,255,0.3);
}
</style>

<section class="eid-about">

    <!-- Dekorasi -->
    <div class="moon"></div>
    <div class="stars"></div>
    <div class="particles" id="particles"></div>
    <div class="mosque"></div>

    <!-- Konten -->
    <div class="content text-center">
        <h1 class="title">🌙 Tentang Saya</h1>

        <p class="greeting">
            Assalamu’alaikum Warahmatullahi Wabarakatuh 🤍
        </p>

        <p class="text">
            Dalam hangatnya suasana Idul Fitri, saya menikmati setiap perjalanan hidup,
            menghargai proses, dan terus tumbuh menjadi lebih baik.
        </p>

        <div class="eid-card">
            <h3>✨ Selamat Hari Raya Idul Fitri ✨</h3>
            <p>
                Mohon maaf lahir dan batin 🙏 <br>
                Semoga kebahagiaan dan keberkahan selalu menyertai.
            </p>
        </div>

        <p class="closing">
            "Setiap cahaya membawa harapan baru."
        </p>
    </div>

</section>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const container = document.getElementById('particles');

    for (let i = 0; i < 40; i++) {
        let span = document.createElement('span');
        span.classList.add('particle');

        span.style.left = Math.random() * 100 + 'vw';
        span.style.animationDuration = (5 + Math.random() * 5) + 's';
        span.style.opacity = Math.random();

        container.appendChild(span);
    }
});
</script>
@endsection