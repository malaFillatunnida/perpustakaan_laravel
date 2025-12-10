@extends('layouts.welcome')

@section('content')
    <div class="container mt-5 pt-5 mb-3">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="rk-login-card">

                    <!-- Header -->
                    <div class="rk-login-header">
                        <div class="rk-login-icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <h3>Buat Akun Baru</h3>
                        <p class="mb-0 text-light">Silakan isi data lengkap Anda untuk mendaftar</p>
                    </div>

                    <!-- Body -->
                    <div class="rk-login-body">
                        <form method="POST" action="{{ route('register') }}">
                            @csrf


                            {{-- Nama Lengkap --}}
                            <div class="mb-4">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="name"
                                    class="form-control rk-form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name') }}">
                                @error('name')
                                    <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- NPM --}}
                            <div class="mb-4">
                                <label class="form-label">NPM</label>
                                <input type="text" name="npm"
                                    class="form-control rk-form-control @error('npm') is-invalid @enderror"
                                    value="{{ old('npm') }}">
                                @error('npm')
                                    <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Program Studi --}}
                            <div class="mb-4">
                                <label class="form-label">Program Studi</label>
                                <input type="text" name="prodi"
                                    class="form-control rk-form-control @error('prodi') is-invalid @enderror"
                                    value="{{ old('prodi') }}">
                                @error('prodi')
                                    <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Alamat --}}
                            <div class="mb-4">
                                <label class="form-label">Alamat</label>
                                <textarea name="alamat" class="form-control rk-form-control @error('alamat') is-invalid @enderror" rows="2">{{ old('alamat') }}</textarea>
                                @error('alamat')
                                    <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Nomor Telepon --}}
                            <div class="mb-4">
                                <label class="form-label">No. Telp</label>
                                <input type="text" name="noTelp"
                                    class="form-control rk-form-control @error('noTelp') is-invalid @enderror"
                                    value="{{ old('noTelp') }}">
                                @error('noTelp')
                                    <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Email --}}
                            <div class="mb-4">
                                <label class="form-label">Email</label>
                                <input type="email" name="email"
                                    class="form-control rk-form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}">
                                @error('email')
                                    <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Password --}}
                            <div class="mb-4">
                                <label class="form-label">Password</label>
                                <input type="password" name="password"
                                    class="form-control rk-form-control @error('password') is-invalid @enderror">
                                @error('password')
                                    <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Confirm Password --}}
                            <div class="mb-4">
                                <label class="form-label">Konfirmasi Password</label>
                                <input type="password" name="password_confirmation" class="form-control rk-form-control">
                            </div>

                            <!-- Sudah punya akun? -->
                            <div class="rk-login-footer mt-3 mb-3">
                                <p class="mb-0">
                                    Sudah punya akun?
                                    <a href="{{ route('login') }}">Masuk di sini</a>
                                </p>
                            </div>

                            <!-- Button Register -->
                            <button type="submit" class="btn rk-btn-login text-light">
                                <i class="fas fa-user-check me-2"></i> Daftar
                            </button>

                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

<style>
    .rk-login-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        transition: .3s ease;
    }

    .rk-login-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.12);
    }

    /* Header */
    .rk-login-header {
        background: linear-gradient(135deg, #14b8a6 0%, #0d9488 100%);
        color: white;
        padding: 2.5rem 2rem;
        text-align: center;
    }

    .rk-login-icon {
        width: 80px;
        height: 80px;
        background-color: rgba(255, 255, 255, 0.25);
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 0 auto 1.3rem;
        font-size: 2.2rem;
    }

    .rk-login-body {
        padding: 2.3rem 2rem;
    }

    /* Input */
    .rk-form-control {
        padding: 0.9rem;
        border-radius: 8px;
        border: 1px solid #e1e5eb;
        transition: .3s ease;
    }

    .rk-form-control:focus {
        border-color: #0d9488;
        box-shadow: 0 0 0 0.15rem rgba(13, 148, 136, 0.25);
    }

    .rk-input-group-text {
        background: #ffffff;
        border: 1px solid #e1e5eb;
        border-right: none;
        border-radius: 8px 0 0 8px;
        color: #0d9488;
    }

    .rk-password-toggle {
        cursor: pointer;
        background: #ffffff;
        border: 1px solid #e1e5eb;
        border-left: none;
        border-radius: 0 8px 8px 0;
        color: #6b7280;
    }

    /* Tombol Login */
    .rk-btn-login {
        background: linear-gradient(135deg, #0d9488 0%, #0f766e 100%);
        width: 100%;
        color: white;
        padding: 0.9rem;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        transition: .3s ease;
        box-shadow: 0 4px 12px rgba(13, 148, 136, 0.25);
    }

    .rk-btn-login:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 18px rgba(13, 148, 136, 0.35);
    }

    /* Footer */
    .rk-login-footer {
        text-align: center;
        /* border-top: 1px solid #e5e7eb; */
        margin-top: 1rem;
        padding-top: 1.2rem;
    }

    .rk-login-footer a {
        color: #0d9488;
        font-weight: 600;
    }

    .rk-login-footer a:hover {
        color: #0f766e;
    }

    .rk-form-check-input:checked {
        background-color: #0d9488;
        border-color: #0d9488;
    }

    .text-teal {
        color: #0d9488 !important;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        document.getElementById('togglePassword').addEventListener('click', function() {
            const pwd = document.getElementById('password');
            const icon = this.querySelector('i');

            pwd.type = (pwd.type === "password") ? "text" : "password";
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
        });

    });
</script>
