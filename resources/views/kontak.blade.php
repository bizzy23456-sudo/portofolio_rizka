@extends('layouts.app')

@section('content')
<style>
/* Background utama seperti tema Lebaran */
.contact-section {
    height: 100vh;
    background: linear-gradient(135deg, #021c15, #064e3b, #065f46);
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    color: white;
    text-align: center;
    padding: 20px;
}

/* Bulan floating */
.moon {
    position: absolute;
    top: 50px;
    right: 50px;
    width: 100px;
    height: 100px;
    border-radius: 50%;
    background: radial-gradient(circle, #fff, #fde68a);
    box-shadow: 0 0 50px rgba(255,255,200,0.7);
    animation: floatMoon 6s ease-in-out infinite;
    z-index: 1;
}

@keyframes floatMoon {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-20px); }
}

/* Bintang halus */
.stars {
    position: absolute;
    width: 100%;
    height: 100%;
    background: url('/images/stars.png');
    background-size: cover;
    opacity: 0.3;
    animation: twinkle 3s infinite alternate;
    z-index: 0;
}

@keyframes twinkle {
    from { opacity: 0.1; }
    to { opacity: 0.4; }
}

/* Judul kecil */
.contact-subtitle {
    font-weight: 600;
    font-size: 1rem;
    color: #a78bfa; /* ungu lembut */
    margin-bottom: 10px;
    z-index: 2;
}

/* Judul utama */
.contact-title {
    font-size: 3rem;
    font-weight: 900;
    margin-bottom: 20px;
    z-index: 2;
    text-shadow: 0 0 10px rgba(255,255,255,0.3);
}

/* Container ikon */
.social-icons {
    display: flex;
    gap: 15px;
    z-index: 2;
}

/* Style tombol ikon bulat */
.social-icon {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 44px;
    height: 44px;
    border: 1.5px solid #a78bfa;
    border-radius: 50%;
    color: #a78bfa;
    font-size: 20px;
    transition: all 0.3s ease;
    cursor: pointer;
    background: rgba(255,255,255,0.05);
}

.social-icon:hover {
    background: #a78bfa;
    color: white;
    border-color: #7c3aed;
    box-shadow: 0 0 10px #7c3aed;
}

/* Hilangkan outline saat fokus */
.social-icon:focus {
    outline: none;
    box-shadow: 0 0 12px #7c3aed;
}
</style>

<section class="contact-section">

    <div class="moon"></div>
    <div class="stars"></div>

    <div class="contact-subtitle">Kontak</div>
    <h1 class="contact-title">Hubungi Saya</h1>

    <div class="social-icons" role="list">
        <a href="tel:+6287819130517" class="social-icon" aria-label="Telepon">
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" width="20" height="20"><path d="M6.62 10.79a15.05 15.05 0 006.59 6.59l2.2-2.2a1 1 0 011.1-.21 11.36 11.36 0 003.54.57 1 1 0 011 1v3.6a1 1 0 01-1 1A16 16 0 014 5a1 1 0 011-1h3.6a1 1 0 011 1 11.36 11.36 0 00.57 3.54 1 1 0 01-.21 1.1l-2.34 2.15z"/></svg>
        </a>
        <a href="mailto:rizkaputri020803@gmail.com" class="social-icon" aria-label="Email">
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" width="20" height="20"><path d="M4 4h16v16H4z" fill="none"/><path d="M20 6v12H4V6h16m0-2H4a2 2 0 00-2 2v12a2 2 0 002 2h16a2 2 0 002-2V6a2 2 0 00-2-2zM4 8l8 5 8-5v-2l-8 5-8-5v2z"/></svg>
        </a>
        <a href="https://www.linkedin.com/in/rizka-putri-d-106ba4262?utm_source=share_via&utm_content=profile&utm_medium=member_android" class="social-icon" aria-label="LinkedIn" target="_blank" rel="noopener noreferrer">
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" width="20" height="20"><path d="M6.94 21H3V9h3.94zm-1.97-14a2.28 2.28 0 112.28-2.28 2.29 2.29 0 01-2.28 2.28zm15.86 14h-3.94v-5.64a1.84 1.84 0 00-3.68 0V21H9.22V9h3.77v1.73a4.16 4.16 0 013.73-2.05c4 0 4.74 2.63 4.74 6.05z"/></svg>
        </a>
        <a href="https://github.com/rizka-Pd" class="social-icon" aria-label="GitHub" target="_blank" rel="noopener noreferrer">
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" width="20" height="20"><path d="M12 2a10 10 0 00-3.16 19.5c.5.09.68-.22.68-.48v-1.7c-2.78.6-3.37-1.35-3.37-1.35a2.65 2.65 0 00-1.11-1.46c-.91-.62.07-.61.07-.61a2.1 2.1 0 011.53 1.03 2.13 2.13 0 002.9.83 2.14 2.14 0 01.64-1.35c-2.22-.25-4.56-1.11-4.56-4.95a3.87 3.87 0 011-2.69 3.6 3.6 0 01.1-2.66s.84-.27 2.75 1.02a9.56 9.56 0 015 0c1.91-1.3 2.75-1.02 2.75-1.02a3.6 3.6 0 01.1 2.66 3.87 3.87 0 011 2.69c0 3.85-2.34 4.7-4.57 4.95a2.39 2.39 0 01.68 1.85v2.74c0 .26.18.58.69.48A10 10 0 0012 2z"/></svg>
        </a>
        <a href="https://www.instagram.com/rizk_ptri?utm_source=qr&igsh=MThndGZicnczdWszbQ==" class="social-icon" aria-label="Instagram" target="_blank" rel="noopener noreferrer">
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" width="20" height="20"><path d="M7.75 2h8.5A5.75 5.75 0 0122 7.75v8.5A5.75 5.75 0 0116.25 22h-8.5A5.75 5.75 0 012 16.25v-8.5A5.75 5.75 0 017.75 2zM12 7.25a4.75 4.75 0 104.75 4.75A4.75 4.75 0 0012 7.25zm6.75-1.44a1.2 1.2 0 11-2.4 0 1.2 1.2 0 012.4 0z"/></svg>
        </a>
        

    </div>

</section>
@endsection