
@extends('layouts.app')

@section('title', 'About Buku - Rimba Code')

@section('content')

<section class="page-banner">
    <h1>📖 Tentang Buku Rimba Code</h1>
    <p>
        Mengenal alam dan memahami hubungan antar makhluk
        hidup melalui media pembelajaran yang menyenangkan.
    </p>
</section>

<section>
    <div class="container">

        <div class="grid-2">
            <div class="card">
                <span class="card-icon">🌳</span>
                <h3>Apa Itu Rimba Code?</h3>
                <p>
                    Rimba Code merupakan media pembelajaran
                    interaktif yang mengenalkan dunia hewan,
                    tumbuhan, ekosistem, dan rantai makanan.
                </p>
            </div>

            <div class="card">
                <span class="card-icon">📚</span>
                <h3>Media Pembelajaran</h3>
                <p>
                    Menggabungkan buku edukasi dengan teknologi
                    Augmented Reality untuk memberikan pengalaman
                    belajar yang lebih interaktif.
                </p>
            </div>
        </div>

    </div>
</section>

<section class="highlight">
    <div class="container">

        <h2 class="section-heading">
            Apa yang Dipelajari?
        </h2>

        <p class="section-description">
            Rimba Code mengajak pembaca memahami kehidupan
            dalam ekosistem melalui beberapa materi utama.
        </p>

        <div class="grid-3">

            <div class="card">
                <span class="card-icon">🐸</span>
                <h3>Mengenal Hewan</h3>
                <p>
                    Mengenal karakteristik, habitat, dan
                    peran hewan dalam ekosistem.
                </p>
            </div>

            <div class="card">
                <span class="card-icon">🌱</span>
                <h3>Rantai Makanan</h3>
                <p>
                    Mempelajari proses perpindahan energi
                    melalui hubungan makan dan dimakan.
                </p>
            </div>

            <div class="card">
                <span class="card-icon">🔬</span>
                <h3>Ekosistem</h3>
                <p>
                    Memahami hubungan antara makhluk hidup
                    dan lingkungan tempat tinggalnya.
                </p>
            </div>

        </div>
    </div>
</section>

<section>
    <div class="container" style="text-align:center;">
        <h2 class="section-heading">
            Yuk, Mulai Petualangan!
        </h2>

        <p class="section-description">
            Kenali kehidupan di dalam hutan bersama Rimba Code.
        </p>

        <a href="{{ route('jelajahi-rimba') }}" class="button">
            Jelajahi Rimba →
        </a>
    </div>
</section>

@endsection
