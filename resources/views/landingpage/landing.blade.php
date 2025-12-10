<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">

    <!-- Meta Seo -->
    <title>E-Perpus Indonesia | Yuk Membaca!</title>
    <meta name="description" content="Perpustakaan elektronik indonesia, tempat membaca dan upgrade ilmu pengetahuan">
    <!-- akhir meta -->

    <!-- favicon -->
    <link rel="shortcut icon" href="assets/img/logo-eperpus.svg" type="image/x-icon">
    <!-- BOOTSTRAP CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        /* font */
        @import url("https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&family=Roboto:wght@400;500&display=swap");

        /* tutup font */
        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: "Quicksand", sans-serif;
            font-family: "Roboto", sans-serif;
        }

        /* Awal style css header */
        /* ======= HEADER PREMIUM ======= */
        header {
            width: 100%;
            position: fixed;
            top: 0;
            left: 0;
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            padding: 12px 0;
            z-index: 9999;
            transition: all .25s ease-in-out;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
        }

        /* Wrapper */
        .nav-container {
            max-width: 1300px;
            margin: auto;
            padding: 0 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Logo */
        .nav-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
        }

        .nav-logo img {
            width: 48px;
        }

        .nav-logo span {
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: .4px;
        }

        /* Navigation Menu */
        nav ul {
            display: flex;
            gap: 32px;
            list-style: none;
            margin: 0;
        }

        nav ul li a {
            text-decoration: none;
            color: #334155;
            font-size: 16px;
            font-weight: 500;
            transition: .25s ease;
        }

        nav ul li a:hover {
            color: #0d9488;
            transform: translateY(-2px);
        }

        /* Login Button */
        .nav-btn {
            padding: 7px 20px;
            border-radius: 25px;
            background-color: #0d9488;
            color: #fff !important;
            text-decoration: none;
            font-size: 15px;
            transition: .25s ease;
        }

        .nav-btn:hover {
            background-color: #0f766e;
            transform: translateY(-2px);
        }

        /* ========== MOBILE NAV ========== */
        .menu-toggle {
            display: none;
            cursor: pointer;
        }

        .menu-toggle i {
            font-size: 28px;
            color: #0f172a;
        }

        @media (max-width: 900px) {

            nav ul {
                position: fixed;
                top: 70px;
                right: -100%;
                width: 260px;
                height: 100vh;
                background: #ffffff;
                flex-direction: column;
                padding: 40px 30px;
                gap: 25px;
                box-shadow: -2px 0 10px rgba(0, 0, 0, 0.1);
                transition: .35s ease;
            }

            nav ul.show {
                right: 0;
            }

            .menu-toggle {
                display: block;
            }
        }

        /* Akhir style css header */

        /* landing */
        main .container-landing {
            display: flex;
            background-color: #fff;
            height: 100vh;
            justify-content: space-around;
        }

        /* landing kiri */
        main .container-landing .landing-kiri {
            width: 50%;
            padding-left: 140px;
            letter-spacing: 1px;
            box-sizing: border-box;
        }

        main .container-landing .landing-kiri h2 {
            font-size: 2.5rem;
        }

        button.mulai-button {
            height: 33px;
            width: 100px;
            background-color: #0d9488;
            border-radius: 30px;
            border: none;
            color: #fff;
            margin-top: 30px;
            margin-right: 20px;
        }

        button.mulai-button a {
            text-decoration: none;
            color: #ffffff;
        }

        button.mulai-button:hover {
            cursor: pointer;
            background-color: #16877d;
            transform: translate(-0.05em, -0.05em);
        }

        button.jelajahi-button {
            height: 33px;
            width: 100px;
            border: 2px solid #0d9488;
            border-radius: 30px;
            color: #000;
            margin-top: 30px;
        }

        button.jelajahi-button a {
            text-decoration: none;
            color: #000000;
        }

        button.jelajahi-button:hover {
            cursor: pointer;
            border: 2px solid #16877d;
            transform: translate(-0.05em, -0.05em);
        }

        /* akhir landing kiri */
        /* awal landing kanan */
        main .container-landing .landing-kanan {
            width: 50%;
            padding-right: 140px;
            box-sizing: border-box;
            display: flex;
            justify-content: center;
            align-items: center;
            -webkit-animation-name: fadeInUp;
            animation-name: fadeInUp;
            -webkit-animation-duration: 1s;
            animation-duration: 1s;
            -webkit-animation-fill-mode: both;
            animation-fill-mode: both;
        }

        @-webkit-keyframes fadeInUp {
            0% {
                opacity: 0;
                -webkit-transform: translate3d(0, 100%, 0);
                transform: translate3d(0, 100%, 0);
            }

            100% {
                opacity: 1;
                -webkit-transform: none;
                transform: none;
            }
        }

        main .container-landing .landing-kanan img {
            width: 480px;
            margin-top: 75px;
        }

        /* akhir landing kanan */
        /* Akhir landing */

        /* Awal footer */

        /* ======= FOOTER PREMIUM ======= */
        footer {
            background: linear-gradient(180deg, #0f1b2d 0%, #0c2524 100%);
            color: #d7e1e9;
            padding-top: 70px;
            padding-bottom: 0;
            font-family: "Inter", sans-serif;
        }

        /* Grid wrapper */
        .footer-wrap {
            max-width: 1300px;
            margin: auto;
            padding: 0 40px 70px;
            display: grid;
            grid-template-columns: 1.3fr 1fr 1fr 1fr;
            gap: 60px;
        }

        /* Logo + deskripsi */
        .footer-logo img {
            width: 150px;
            margin-bottom: 15px;
        }

        .footer-logo p {
            line-height: 1.7;
            color: #b7c2cc;
            font-size: 15px;
        }

        /* Section title */
        footer h2 {
            font-size: 18px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 20px;
            letter-spacing: .5px;
        }

        /* Links */
        footer ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        footer ul li a {
            display: block;
            text-decoration: none;
            padding: 5px 0;
            font-size: 15px;
            color: #b9c7d4;
            transition: .25s ease;
        }

        footer ul li a:hover {
            color: #2dd4bf;
            transform: translateX(4px);
        }

        /* Divider */
        .footer-divider {
            width: 100%;
            height: 1px;
            background-color: rgba(255, 255, 255, 0.08);
            margin: 0;
        }

        /* Bottom */
        .footer-bottom {
            text-align: center;
            padding: 18px 0 25px;
            font-size: 14px;
            color: #8897a6;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .footer-wrap {
                grid-template-columns: 1fr 1fr;
                gap: 40px;
                text-align: left;
            }
        }

        @media (max-width: 600px) {
            .footer-wrap {
                grid-template-columns: 1fr;
                gap: 30px;
                padding: 0 25px 60px;
                text-align: center;
            }

            footer ul li a:hover {
                transform: none;
            }
        }

        /* Akhir footer */
        /* responsive */
        @media only screen and (max-width: 600px) {
            header .login-header {
                display: none;
            }

            header .menu-mobile {
                background-color: #0d9488;
                width: 60px;
                height: 30px;
                border-radius: 30px;
                display: flex;
                z-index: 8999;
            }

            header .menu-mobile input {
                width: 150%;
                opacity: 0;
                z-index: 99;
            }

            header .menu-mobile p {
                position: absolute;
                top: 15px;
                right: 30px;
                color: #fff;
                z-index: 80;
            }

            nav ul {
                position: absolute;
                right: 0;
                top: -20px;
                width: 60%;
                height: 100vh;
                flex-direction: column;
                align-items: center;
                background-color: #ffffff;
                transform: translateX(100%);
                transition: all 1s;
                opacity: 0;
                color: #ffffff;
                z-index: -1;
            }

            nav ul.nyala {
                transform: translateX(0);
                opacity: 1;
                z-index: 899;
            }

            main .container-landing {
                flex-direction: column;
            }

            main .container-landing .landing-kiri {
                width: 100%;
                height: 100vh;
                display: flex;
                flex-direction: column;
                justify-content: center;
                margin-top: 600px;
                padding-left: 20px;
                padding-top: 0;
                letter-spacing: 1px;
                box-sizing: border-box;
            }

            main .container-landing .landing-kanan {
                visibility: hidden;
            }

            .content-sidebar {
                display: flex;
                flex-direction: column;
                box-sizing: border-box;
                padding-left: 10px;
                padding-right: 10px;
                margin-top: 20px;
                box-sizing: border-box;
                scroll-margin-top: 90px;
            }

            .content {
                border: 1px solid #0d9488;
                flex-grow: 1;
                justify-content: start;
                width: 100%;
                padding: 3px;
                gap: 30px 20px;
                border: none;
            }

            .content .card-book {
                width: 300px;
                height: 120px;
                background-color: #fff;
                display: flex;
            }

            .footer-satu {
                height: 900px;
                flex-direction: column;
            }

            header {
                padding-left: 20px;
                padding-right: 20px;
            }
        }

        /* akhir responsive */

        .container-landing {
            display: flex;
            justify-content: space-between;
            align-items: center;

            margin-top: 20px;
            margin-bottom: 20px;
            padding: 35px 35px;
            /* border-radius: 18px; */

            background: linear-gradient(135deg,
                    #fafffe 0%,
                    #c3f1ec 35%,
                    #7cdacf 75%,
                    #0d9488 110%);

            animation: luxReveal 1.3s ease-out forwards;
            transform-origin: 50% 70%;
            /* memberi efek tilt realistik */
        }

        @keyframes luxReveal {
            0% {
                opacity: 0;
                transform:
                    translateY(50px) translateZ(-80px) rotateX(12deg) scale(0.92);
                filter: blur(10px) brightness(1.4);
            }

            45% {
                opacity: 1;
                transform:
                    translateY(-10px) translateZ(10px) rotateX(2deg) scale(1.03);
                filter: blur(0) brightness(1);
            }

            75% {
                transform:
                    translateY(4px) translateZ(0) rotateX(0.5deg) scale(0.995);
            }

            100% {
                transform:
                    translateY(0) translateZ(0) rotateX(0) scale(1);
            }
        }

        /* book card */
        /* Card Wrapper */
        .book-card {
            background: #fff;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: transform .3s ease, box-shadow .3s ease;
        }

        .book-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.15);
        }

        /* Image Animation */
        .book-img-wrapper {
            overflow: hidden;
            height: 260px;
        }

        .book-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .4s ease;
        }

        .book-card:hover .book-img {
            transform: scale(1.09);
        }

        /* Title & Author */
        .book-card-title {
            font-weight: 700;
            font-size: 17px;
            margin-top: 10px;
        }

        .book-card-author {
            font-size: 14px;
            color: #666;
            margin-bottom: 6px;
        }

        /* Description (2 lines only) */
        .book-desc {
            font-size: 13px;
            color: #555;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            text-align: justify;
        }

        /* Button */
        .book-btn {
            width: 100%;
            border: none;
            background: #0d9488;
            color: #fff;
            border-radius: 25px;
            padding: 8px 0;
            font-weight: 600;
            transition: .3s ease;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 6px;
        }

        .book-btn i {
            font-size: 16px;
        }

        .book-btn:hover {
            background: #0b7a70;
            cursor: pointer;
        }

        /* about section */
        .about-section {
            padding: 80px 0;
            background: linear-gradient(to bottom right, #f1f5f9, #e2e8f0);
            font-family: 'Poppins', sans-serif;
            gap: 25px;
        }

        .about-section .container {
            max-width: 1100px;
            margin: auto;
            padding: 0 20px;
        }

        .card-about {
            /* margin: 20px; */
            padding: 30px;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.08);
            transition: 0.3s ease;
        }

        .card-about:hover {
            transform: translateY(-8px);
            box-shadow: 0px 16px 35px rgba(0, 0, 0, 0.12);
        }

        .card-about h3 {
            font-size: 22px;
            color: #0f766e;
            margin-bottom: 12px;
            text-align: center
        }

        .card-about p {
            font-size: 15px;
            color: #334155;
            line-height: 1.6;
            text-align: justify
        }

        .title {
            font-size: 42px;
            color: #0f766e;
            text-align: center;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .subtitle {
            font-size: 18px;
            color: #475569;
            text-align: center;
            max-width: 750px;
            margin: 0 auto 50px;
        }
    </style>
</head>

<body>
    <header>
        <div class="nav-container">
            <div class="nav-logo">
                <img src="{{ asset('/img/logo-eperpus.svg') }}" alt="Logo">
                <span>E-Perpus</span>
            </div>
            <nav>
                <ul id="nav-menu">
                    <li><a href="#beranda">Beranda</a></li>
                    <li><a href="#buku">Buku</a></li>
                    <li><a href="#tentang">Tentang</a></li>
                    <li><a class="nav-btn" href="/login">Login</a></li>
                </ul>
            </nav>
            <div class="menu-toggle" onclick="toggleMenu()">
                <i class="bi bi-list"></i>
            </div>
        </div>
    </header>

    <main>
        <div id="beranda" class="container-landing">
            <div class="landing-kiri">
                <p>Mari baca buku dan tingkatkan ilmu</p>
                <h2>Selamat Datang <br>Di E-Perpus <br>Indonesia</h2>
                <p>Yuk, belajar dan membaca!</p>

                <div class="button-landing">
                    <button class="mulai-button"><a href="#buku">Mulai Baca!</a></button>
                    <button class="jelajahi-button"><a href="#buku">Jelajahi</a></button>
                </div>
            </div>
            <div class="landing-kanan">
                <img src="{{ asset('/img/buku-landing.svg') }}" alt="Landing Image">
            </div>
        </div>

        <div id="buku" class="container mt-5 mb-5 text-center">
            <h2 class="fw-bold mb-" style="color:#008080;">Koleksi Buku</h2>
            <div style="width: 80px; height: 3px; background:#008080; margin:0 auto; border-radius:10px;"></div>

            <div class="container my-4">
                <div class="row g-4">
                    @foreach ($books as $book)
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="book-card">

                                <div class="book-img-wrapper">
                                    <img src="{{ asset('/images/' . $book->gambar) }}" class="book-img"
                                        alt="{{ $book->judul }}">
                                </div>

                                <div class="p-3 text-center">
                                    <div class="book-card-title">{{ $book->judul }}</div>
                                    <div class="book-card-author">{{ $book->pengarang }}</div>

                                    <p class="book-desc">
                                        {{ $book->deskripsi }}
                                    </p>

                                    {{-- <button class="book-btn mt-2">
                                        Detail <i class="bi bi-arrow-right"></i>
                                    </button> --}}
                                    <a href="{{ route('detail', $book->id) }}" class="btn btn-info">
                                        Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </main>

    <section id="tentang" class="about-section mt-5 pt-5">
        <div class="container">
            <h1 class="title">Tentang Perpustakaan Digital</h1>
            <p class="subtitle mt-4">
                Perpustakaan Digital hadir untuk memberikan kemudahan bagi pelajar dan guru
                dalam mengakses berbagai koleksi buku secara cepat, modern, dan tanpa batasan ruang.
            </p>
            <div class="row">
                <div class="col-md-4">
                    <div class="card-about">
                        <h3>Apa Itu Platform Ini?</h3>
                        <p>
                            Sebuah sistem peminjaman dan pengelolaan buku berbasis web
                            yang dirancang untuk mempermudah kegiatan literasi di sekolah.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card-about">
                        <h3>Visi Kami</h3>
                        <p>
                            Menjadi pusat literasi digital yang mendorong budaya membaca
                            melalui teknologi yang mudah diakses oleh semua.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card-about">
                        <h3>Misi Kami</h3>
                        <p>
                            Menyediakan layanan peminjaman buku yang cepat, mudah, dan nyaman bagi seluruh pengguna
                            secara efisien modern.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="footer-wrap">

            <div class="footer-logo">
                <img src="{{ asset('/img/logo-eperpus.svg') }}" alt="logo e-perpus">
                <p>Perpustakaan digital modern untuk membaca, belajar, dan meningkatkan wawasan kapan saja.</p>
            </div>

            <div>
                <h2>Kategori</h2>
                <ul>
                    <li><a href="#">Pemrograman</a></li>
                    <li><a href="#">Pengembangan Diri</a></li>
                    <li><a href="#">Keuangan</a></li>
                    <li><a href="#">Novel & Cerita</a></li>
                </ul>
            </div>

            <div>
                <h2>Sosial Media</h2>
                <ul>
                    <li><a href="#">Instagram</a></li>
                    <li><a href="#">Twitter</a></li>
                    <li><a href="#">Youtube</a></li>
                    <li><a href="#">TikTok</a></li>
                </ul>
            </div>

            <div>
                <h2>Informasi</h2>
                <ul>
                    <li><a href="#">Tentang Kami</a></li>
                    <li><a href="#">FAQ</a></li>
                    <li><a href="#">Kontak</a></li>
                </ul>
            </div>

        </div>

        <div class="footer-divider"></div>

        <div class="footer-bottom">
            © {{ date('Y') }} Mala Fillatunnida. All rights reserved.
        </div>
    </footer>

    <script>
        const menuMobile = document.querySelector(".menu-mobile input");
        const nav = document.querySelector("nav ul");

        menuMobile.addEventListener("click", function() {
            nav.classList.toggle("nyala");
        });

        function toggleMenu() {
            document.getElementById("nav-menu").classList.toggle("show");
        }
    </script>
</body>

</html>
