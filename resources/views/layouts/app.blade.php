
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Rimba Code')</title>

    <style>
        :root {
            --forest: #356b43;
            --deep-forest: #244c30;
            --leaf: #9dbb54;
            --cream: #fff5ce;
            --paper: #fffbed;
            --yellow: #f9dd43;
            --brown: #795039;
            --text: #514638;
            --white: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: var(--paper);
            color: var(--text);
            line-height: 1.7;
        }

        a {
            text-decoration: none;
        }

        /* HEADER */

        header {
            position: sticky;
            top: 0;
            z-index: 100;
            background: white;
            padding: 16px 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 3px 15px #00000012;
        }

        .logo {
            color: var(--forest);
            font-size: 25px;
            font-weight: bold;
            white-space: nowrap;
        }

        nav {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 22px;
        }

        nav a {
            color: var(--deep-forest);
            font-size: 14px;
            font-weight: bold;
            transition: 0.2s;
            padding: 6px 0;
        }

        nav a:hover {
            color: var(--leaf);
        }

        nav a.active {
            color: var(--forest);
            border-bottom: 3px solid var(--leaf);
        }

        /* MAIN */

        main {
            min-height: 75vh;
        }

        .container {
            width: 85%;
            max-width: 1150px;
            margin: auto;
        }

        section {
            padding: 75px 0;
        }

        .section-heading {
            text-align: center;
            color: var(--forest);
            font-size: 34px;
            margin-bottom: 15px;
        }

        .section-description {
            text-align: center;
            max-width: 750px;
            margin: 0 auto 40px;
            color: #746c5d;
        }

        /* BUTTON */

        .button {
            display: inline-block;
            background: var(--forest);
            color: white;
            padding: 12px 24px;
            border-radius: 30px;
            font-weight: bold;
            transition: 0.2s;
        }

        .button:hover {
            background: var(--deep-forest);
        }

        .button-yellow {
            background: var(--yellow);
            color: var(--deep-forest);
        }

        .button-yellow:hover {
            background: #ebcb28;
        }

        /* TOMBOL DOWNLOAD ITCH.IO */
        .download-app-section a.button-itchio {
            display: inline-block;
            background-color: #356b43;
            color: #ffffff !important;
            padding: 14px 28px;
            border-radius: 30px;
            font-weight: bold;
            text-decoration: none;
            transition: 0.3s;
            margin-top: 5px;
        }

        .download-app-section a.button-itchio:hover {
            background-color: #244c30;
            color: #fff5ce !important;
            transform: translateY(-3px);
            box-shadow: 0 5px 12px #00000020;
        }
        
        /* DOWNLOAD APLIKASI */
        .download-app-section {
            background: var(--cream);
            padding: 40px 25px;
            margin: 40px auto;
            border-radius: 18px;
            text-align: center;
            max-width: 850px;
        }

        .download-app-section h2 {
            color: var(--deep-forest);
            margin-bottom: 12px;
        }

        .download-app-section p {
            color: var(--text);
            margin-bottom: 22px;
        }

        .button-itchio {
            background: var(--forest);
            color: var(--white);
        }

        .button-itchio:hover {
            background: var(--deep-forest);
            transform: translateY(-2px);
        }

        .download-app-section small {
            display: block;
            margin-top: 14px;
            color: var(--brown);
        }

        /* HERO */

        .hero {
            min-height: 530px;
            padding: 85px 10%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
            background: linear-gradient(
                120deg, #d9e9bd, #edf0c9 60%, #a9c779
            );
        }

        .hero-content {
            max-width: 680px;
        }

        .hero-label {
            display: inline-block;
            background: #ffffffb8;
            color: var(--forest);
            padding: 7px 17px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .hero h1 {
            font-size: 48px;
            line-height: 1.2;
            color: var(--deep-forest);
            margin-bottom: 20px;
        }

        .hero p {
            margin-bottom: 25px;
            color: #52634d;
        }

        .hero-art {
            font-size: 95px;
            text-align: center;
        }

        /* PAGE BANNER */

        .page-banner {
            text-align: center;
            padding: 75px 10%;
            background: var(--cream);
        }

        .page-banner h1 {
            color: var(--forest);
            font-size: 38px;
            margin-bottom: 12px;
        }

        .page-banner p {
            max-width: 700px;
            margin: auto;
            color: #746c5d;
        }

        /* CARD */

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 22px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 5px 18px #0000000a;
        }

        .card h3 {
            color: var(--forest);
            margin-bottom: 10px;
        }

        .card p {
            color: #746c5d;
        }

        .card-icon {
            display: block;
            font-size: 36px;
            margin-bottom: 12px;
        }

        .highlight {
            background: var(--cream);
        }

        .food-chain {
            margin-top: 15px;
            padding: 12px;
            background: #f4f5e8;
            border-radius: 10px;
            font-size: 14px;
        }

        .food-chain strong {
            color: var(--forest);
        }

        .page-content {
            padding: 55px 0;
        }

        .content-text {
            margin-bottom: 20px;
        }

        /* FOOTER */

        footer {
            background: var(--deep-forest);
            color: white;
            padding: 35px 10%;
            text-align: center;
        }

        footer p {
            color: #dce9d6;
            font-size: 13px;
            margin-top: 8px;
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {
            header {
                flex-direction: column;
                gap: 15px;
            }

            nav {
                justify-content: center;
                gap: 14px;
            }

            .container {
                width: 90%;
            }

            .hero {
                flex-direction: column;
                text-align: center;
            }

            .hero h1 {
                font-size: 36px;
            }

            .grid-3,
            .grid-2 {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 500px) {
            nav {
                gap: 10px 15px;
            }

            nav a {
                font-size: 12px;
            }

            .hero h1 {
                font-size: 30px;
            }

            .page-banner h1 {
                font-size: 30px;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER & NAVBAR -->
    <header>

        <a href="{{ route('home') }}" class="logo">
            🌿 Rimba Code
        </a>

        <nav>
            <a href="{{ route('home') }}"
               class="{{ request()->routeIs('home') ? 'active' : '' }}">
                Home
            </a>

            <a href="{{ route('about-buku') }}"
               class="{{ request()->routeIs('about-buku') ? 'active' : '' }}">
                About Buku
            </a>

            <a href="{{ route('jelajahi-rimba') }}"
               class="{{ request()->routeIs('jelajahi-rimba') ? 'active' : '' }}">
                Jelajahi Rimba
            </a>

            <a href="{{ route('guide') }}"
               class="{{ request()->routeIs('guide') ? 'active' : '' }}">
                Guide AR
            </a>
        </nav>

    </header>

    <!-- CONTENT HALAMAN -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer>
        <h3>🌿 Rimba Code</h3>

        <p>
            Belajar mengenal kehidupan,
            menjaga keseimbangan alam.
        </p>

        <p>
            © 2026 Rimba Code. All Rights Reserved.
        </p>
    </footer>

</body>
</html>
