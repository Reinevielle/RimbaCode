
@extends('layouts.app')

@section('title', 'Guide AR - Rimba Code')

@section('content')

<section class="page-banner">
    <h1>📱 Panduan Penggunaan AR</h1>
    <p>
        Pelajari cara menggunakan Augmented Reality
        untuk menjelajahi dunia Rimba Code.
    </p>
</section>

<section>
    <div class="container">

        <h2 class="section-heading">
            Bagaimana Cara Menggunakannya?
        </h2>

        <p class="section-description">
            Ikuti langkah-langkah sederhana berikut
            untuk memulai pengalaman AR.
        </p>

        <div class="grid-2">

            <div class="card">
                <span class="card-icon">📖</span>
                <h3>01. Siapkan Buku</h3>
                <p>
                    Buka buku Rimba Code dan pilih halaman
                    yang memiliki marker AR.
                </p>
            </div>

            <div class="card">
                <span class="card-icon">📲</span>
                <h3>02. Buka Aplikasi</h3>
                <p>
                    Jalankan aplikasi Rimba Code
                    pada perangkat Android.
                </p>
            </div>

            <div class="card">
                <span class="card-icon">📷</span>
                <h3>03. Pindai Marker</h3>
                <p>
                    Arahkan kamera perangkat ke marker
                    yang terdapat pada halaman buku.
                </p>
            </div>

            <div class="card">
                <span class="card-icon">🦋</span>
                <h3>04. Jelajahi AR</h3>
                <p>
                    Amati objek digital dan pelajari
                    informasi mengenai hewan serta rantai makanan.
                </p>
            </div>

        </div>
    </div>
</section>

<section class="highlight">
    <div class="container">

        <h2 class="section-heading">
            Tips Menggunakan AR
        </h2>

        <div class="card">
            <p class="content-text">
                ✓ Pastikan kamera perangkat dapat digunakan.
            </p>

            <p class="content-text">
                ✓ Pastikan marker terlihat jelas.
            </p>

            <p class="content-text">
                ✓ Hindari pencahayaan yang terlalu gelap.
            </p>

            <p class="content-text">
                ✓ Arahkan kamera dengan stabil ke marker.
            </p>

            <p class="content-text">
                ✓ Ikuti petunjuk yang tersedia pada aplikasi.
            </p>
        </div>

        <!-- DOWNLOAD APLIKASI RIMBA CODE -->
        <div class="download-app-section">
            <h3>Siap Menjelajahi Rimba Code?</h3>

            <p>
                Unduh aplikasi Rimba Code dan mulai pengalaman
                belajar rantai makanan berbasis Augmented Reality!
            </p>

            <a href="https://zjahraa.itch.io/rimba-code"
            class="btn-download-app"
            target="_blank"
            rel="noopener noreferrer">

                <span>⬇</span>
                Download Aplikasi Rimba Code
            </a>

            <small>Download aplikasi melalui itch.io</small>
        </div>
    </div>
</section>

@endsection
