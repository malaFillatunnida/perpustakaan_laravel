<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- <link rel="stylesheet" href="css/style.css"> --}}

    <!-- Meta Seo -->
    <title>E-Perpus Indonesia | Yuk Membaca!</title>
    <meta name="description" content="Perpustakaan elektronik indonesia, tempat membaca dan upgrade ilmu pengetahuan">
    <!-- akhir meta -->

    <!-- favicon -->
    <link rel="shortcut icon" href="assets/img/logo-eperpus.svg" type="image/x-icon">

    <!-- BOOTSTRAP CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">

</head>

<body>

    {{-- NAVBAR --}}
    @include('landingpage.navbar')

    {{-- CONTENT --}}
    <main>
        <section id="beranda" class="py-5 container-landing">
            <div class="container">
                <div class="row align-items-center">

                    <!-- KIRI -->
                    <div class="col-md-6 mb-4 mb-md-0">
                        <p class="text-muted mb-1">Mari baca buku dan tingkatkan ilmu</p>
                        <h2 class="fw-bold mb-3  mt-3">
                            Selamat Datang <br>Di E-Perpus <br>Indonesia
                        </h2>
                        <p>Yuk, belajar dan membaca!</p>

                        <div class="button-landing">
                            <button class="mulai-button"><a href="#buku">Mulai Baca!</a></button>
                            <button class="jelajahi-button"><a href="#buku">Jelajahi</a></button>
                        </div>
                    </div>

                    <!-- KANAN -->
                    <div class="col-md-6 text-center">
                        <img src="{{ asset('/img/buku-landing.svg') }}" class="img-fluid" alt="Landing Image">
                    </div>

                </div>
            </div>
        </section>

        {{-- <div id="beranda" class="container-landing">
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
        </div> --}}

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

                                    <a href="{{ route('detail', $book->id) }}" class="btn book-btn">
                                        Detail <i class="bi bi-arrow-right"></i>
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

    {{-- FOOTER --}}
    @include('landingpage.footer')

    <script>
        function toggleMenu() {
            document.getElementById("nav-menu").classList.toggle("show");
        }
    </script>
</body>

</html>
