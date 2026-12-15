
@extends('layouts.app')

@section('title', 'Home | Rimba Code')

@section('content')

<section class="hero">
    <div class="hero-content">
        <span class="hero-label">
            INTERAKTIF RANTAI MAKANAN & EKOSISTEM
        </span>

        <h1>Jelajahi Keajaiban Hutan Tropis Indonesia!</h1>

        <p>
            Pelajari bagaimana tumbuhan, hewan, dan makhluk hidup
            lainnya saling terhubung dalam satu rantai kehidupan.
            Temukan pengalaman belajar menyenangkan melalui
            buku dan teknologi Augmented Reality Rimba Code.
        </p>

        <a href="{{ route('about-buku') }}" class="button">
            Kenali Rimba Code
        </a>

        <a href="{{ route('jelajahi-rimba') }}" class="button button-yellow">
            Mulai Petualangan
        </a>
    </div>

    <div class="hero-art">
        🌳 🦋 🐒
        <br>
        🦌 🐢 🌿
    </div>
</section>

<section>
    <div class="container">
        <h2 class="section-heading">Selamat Datang di Rimba Code!</h2>

        <p class="section-description">
            Media pembelajaran interaktif untuk mengenal
            rantai makanan dan ekosistem hutan tropis Indonesia.
        </p>

        <div class="grid-3">
            <div class="card">
                <span class="card-icon">📖</span>
                <h3>Buku Edukasi</h3>
                <p>
                    Belajar mengenal ekosistem dan hubungan
                    antarmakhluk hidup.
                </p>
            </div>

            <div class="card">
                <span class="card-icon">🌳</span>
                <h3>Petualangan Rimba</h3>
                <p>
                    Jelajahi lima lingkungan berbeda
                    di dalam ekosistem hutan tropis.
                </p>
            </div>

            <div class="card">
                <span class="card-icon">📱</span>
                <h3>Augmented Reality</h3>
                <p>
                    Lihat visualisasi makhluk hidup dalam
                    bentuk objek 3D melalui aplikasi Android.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="highlight">
    <div class="container" style="text-align:center">
        <h2 class="section-heading">Siap Memulai Petualangan?</h2>

        <p class="section-description">
            Kenali kehidupan di lantai hutan, tajuk pohon,
            sungai, hutan malam, serta tanah dan serasah.
        </p>

        <a href="{{ route('jelajahi-rimba') }}" class="button">
            Jelajahi Rimba
        </a>
    </div>
</section>

@endsection
