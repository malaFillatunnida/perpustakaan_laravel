@extends('layouts.master')

@section('sidebar')
    @include('part.sidebar')
@endsection

@section('topbar')
    @include('part.topbar')
@endsection

@push('styles')
    <style>
        :root {
            --primary: #0f766e;
            --text-dark: #1f2d3d;
            --text-muted: #6c757d;
        }

        /* Card Utama */
        .profile-card {
            border: none;
            border-radius: 18px;
            background: #ffffff;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.06);
        }

        /* Kiri */
        .profile-left {
            background: var(--primary);
            padding: 35px 20px;
            color: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            border-right: none !important;
        }

        .profile-photo {
            width: 135px;
            height: 135px;
            border-radius: 50%;
            object-fit: cover;
            box-shadow: 0 5px 15px rgba(15, 118, 110, 0.25);
        }

        .profile-role {
            color: white
        }

        .btn-primary {
            background-color: whitesmoke;
            border: none !important;
            padding: 10px 24px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
            transition: .2s ease-in-out;
            color: #0f766e
        }

        .btn-primary:hover {
            background-color: #0c5e56 !important;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(15, 118, 110, 0.25);
        }

        /* Kanan */
        .info-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 18px;
        }

        .info-label {
            font-size: 13px;
            color: var(--text-muted);
            font-weight: 600;
            margin-bottom: 2px;
        }

        .info-value {
            font-size: 16px;
            font-weight: 500;
            color: var(--text-dark);
            margin-bottom: 14px;
            border-bottom: 1px solid #eaeaea;
            padding-bottom: 10px;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid py-4">

        <div class="card profile-card mx-auto" style="max-width: 900px;">

            <div class="row">

                <!-- =========================
                                                                                                                                             KOLOM KIRI
                                                                                                                                        ========================== -->
                <div class="col-md-4 d-flex flex-column align-items-center text-center profile-left">

                    @if ($profile->photoProfile)
                        <img src="{{ asset('/images/photoProfile/' . $profile->photoProfile) }}" class="profile-photo mb-3">
                    @else
                        <img src="{{ asset('template/img/boy.png') }}" class="profile-photo mb-3">
                    @endif

                    <div class="profile-role mt-1">
                        {{ $profile->users_id == 0 ? 'Admin' : 'Anggota' }}
                    </div>


                    <a href="/profile/{{ $profile->id }}/edit" class="btn btn-primary mt-3 ">
                        Edit Profil
                    </a>

                </div>

                <!-- =========================
                                                                                                                                             KOLOM KANAN INFORMASI
                                                                                                                                        ========================== -->
                <div class="col-md-8 pl-4 pt-3">

                    <div class="info-title">Informasi Lengkap</div>

                    <div>
                        <div class="info-label">Nama Lengkap</div>
                        <div class="info-value">{{ $profile->user->name }}</div>
                    </div>

                    <div>
                        <div class="info-label">Nomor Induk Mahasiswa</div>
                        <div class="info-value">{{ $profile->npm }}</div>
                    </div>

                    <div>
                        <div class="info-label">Program Studi</div>
                        <div class="info-value">{{ $profile->prodi }}</div>
                    </div>

                    <div>
                        <div class="info-label">Alamat</div>
                        <div class="info-value">{{ $profile->alamat }}</div>
                    </div>

                    <div>
                        <div class="info-label">Nomor Telepon</div>
                        <div class="info-value">{{ $profile->noTelp }}</div>
                    </div>

                </div>

            </div>
        </div>

    </div>
@endsection
