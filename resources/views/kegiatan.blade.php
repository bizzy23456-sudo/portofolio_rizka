@extends('layouts.app')

@section('content')
<style>
/* Background */
.eid-kegiatan {
    min-height: 100vh;
    background: linear-gradient(135deg, #021c15, #064e3b, #065f46);
    color: #fff;
    padding: 50px 20px;
    position: relative;
    overflow: hidden;
}

/* Dekorasi bulan & bintang */
.eid-kegiatan::before {
    content: "";
    position: absolute;
    width: 150px;
    height: 150px;
    border-radius: 50%;
    background: radial-gradient(circle, #fff, #fde68a);
    top: 50px;
    right: 50px;
    box-shadow: 0 0 60px rgba(255,255,200,0.7);
    animation: float 6s ease-in-out infinite;
    z-index: 0;
}

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-20px); }
}

/* Konten utama */
.kegiatan-container {
    position: relative;
    z-index: 1;
    max-width: 900px;
    margin: auto;
}

/* Judul */
.kegiatan-container h1 {
    font-size: 3rem;
    text-align: center;
    margin-bottom: 30px;
    text-shadow: 0 0 10px rgba(255,255,255,0.3);
}

/* Kartu kegiatan */
.kegiatan-card {
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 20px;
    padding: 20px 25px;
    margin-bottom: 20px;
    box-shadow: 0 0 30px rgba(16,185,129,0.3);
    transition: transform 0.3s, box-shadow 0.3s;
}

.kegiatan-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 0 50px rgba(16,185,129,0.5);
}

/* Teks kartu */
.kegiatan-card h3 {
    margin-bottom: 10px;
    font-size: 1.5rem;
}

.kegiatan-card p {
    line-height: 1.6;
    opacity: 0.9;
}

/* Timeline kecil (opsional) */
.timeline::before {
    content: '';
    position: absolute;
    width: 4px;
    background: rgba(255,255,255,0.2);
    top: 0;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    border-radius: 2px;
}
</style>

<section class="eid-kegiatan">
    <div class="kegiatan-container">
        <h1>🌙 Kegiatan Idul Fitri</h1>

        <div class="kegiatan-card">
            <h3>Shalat Ied di lapangan </h3>
            <p>Memulai hari Lebaran dengan berangkat ke lapangan merdeka menunaikan sholat idul fitri bersama keluarga dan tetangga, menciptakan rasa persaudaraan.</p>
        </div>

        <div class="kegiatan-card">
            <h3>Silaturahmi ke Keluarga</h3>
            <p>Berziarah ke rumah kerabat, saling memaafkan, dan mempererat hubungan keluarga.</p>
        </div>

        <div class="kegiatan-card">
            <h3>Berkunjung ke Tetangga</h3>
            <p>Membawa kebahagiaan dengan saling mengunjungi tetangga, berbagi kue Lebaran dan cerita hangat.</p>
        </div>

        <div class="kegiatan-card">
            <h3>Menerima THR</h3>
            <p>Menerima THR dari keluarga, sahabat.</p>
        </div>

        <div class="kegiatan-card">
            <h3>Makan Kue dan Hidangan Tradisional</h3>
            <p>Menikmati sajian khas Lebaran seperti rendang, ketupat, opor ayam, dan kue kering sambil berkumpul bersama orang tersayang.</p>
        </div>
    </div>
</section>
@endsection