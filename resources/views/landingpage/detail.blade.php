<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Detail Buku</title>

    <!-- CSS Bootstrap & Ruang Admin -->
    <link href="{{ asset('/template/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('/template/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('/template/css/ruang-admin.min.css') }}" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">

    <style>
        /* .container {
            padding-top: 70px
        } */

        .text-primary {
            color: #0f766e !important;
        }

        .btn-primary {
            background: #0f766e !important;
            border-color: #0f766e !important;
        }

        .btn-primary:hover {
            background: #0c5d56 !important;
            border-color: #0c5d56 !important;
        }

        /* CARD */
        .detail-wrapper {
            display: flex;
            gap: 35px;
            background: #ffffff;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            transition: .3s;
        }

        .detail-wrapper:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
        }

        /* GAMBAR */
        .book-img {
            width: 250px;
            height: 360px;
            object-fit: cover;
            border-radius: 15px;
            box-shadow: 0px 6px 18px rgba(0, 0, 0, 0.15);
        }

        /* INFO SAMPING KANAN */
        .book-info {
            flex: 1;
        }

        .info-title {
            font-size: 1.3rem;
            font-weight: bold;
            color: #0f766e;
        }

        .book-info h5 {
            margin-bottom: 7px;
            font-weight: 600;
        }

        .info-value {
            font-weight: normal;
            color: #444;
        }

        /* DESKRIPSI */
        .desc-box {
            margin-top: 15px;
            padding: 18px;
            background: #f8faf9;
            border-radius: 12px;
            border-left: 4px solid #0f766e;
        }

        .desc-box p {
            text-align: justify;
            line-height: 1.6;
        }

        /* RESPONSIVE */
        @media(max-width: 768px) {
            .detail-wrapper {
                flex-direction: column;
                align-items: center;
            }

            .book-img {
                width: 100%;
                height: auto;
            }
        }
    </style>
</head>

<body>
    {{-- NAVBAR --}}
    @include('landingpage.navbar')

    {{-- CONTENT --}}
    <div class="container mt-5 mb-5 pt-5">
        <div class="text-center mb-4">
            <h2 class="text-primary">{{ $book->judul }}</h2>
            <div style="width: 80px; height: 3px; background:#008080; margin:0 auto; border-radius:10px;"></div>
        </div>

        <div class="detail-wrapper">
            {{-- GAMBAR KIRI --}}
            <div>
                @if ($book->gambar)
                    <img src="{{ asset('/images/' . $book->gambar) }}" class="book-img">
                @else
                    <img src="{{ asset('/images/noImage.jpg') }}" class="book-img">
                @endif
            </div>

            {{-- INFO DAN DESKRIPSI DI KANAN --}}
            <div class="book-info">
                <h3 class="info-title mb-3">Informasi Buku</h3>
                <h6>Pengarang :
                    <span class="info-value">{{ $book->pengarang }}</span>
                </h6>
                <h6>Penerbit :
                    <span class="info-value">{{ $book->penerbit }}</span>
                </h6>
                <h6>Tahun Terbit :
                    <span class="info-value">{{ $book->tahun_terbit }}</span>
                </h6>
                <div class="desc-box mt-3">
                    <h5 style="color:#0f766e"><b>Deskripsi</b></h5>
                    <p>{{ $book->deskripsi }}</p>
                </div>
                <div class="d-flex justify-content-end mt-4">
                    <a href="/" class="btn btn-primary px-4 py-2">Kembali</a>
                </div>
            </div>
        </div>
    </div>

    {{-- FOOTER --}}
    @include('landingpage.footer')

    <!-- Script -->
    <script src="{{ asset('/template/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('/template/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

</body>

</html>
