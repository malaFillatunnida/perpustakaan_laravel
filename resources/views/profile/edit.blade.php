@extends('layouts.master')

@section('sidebar')
    @include('part.sidebar')
@endsection

@section('topbar')
    @include('part.topbar')
@endsection

@section('judul')
    <h1 class="text-primary">Edit Profile</h1>
@endsection

@push('styles')
    <style>
        .text-primary {
            color: #0f766e !important;
        }

        .btn-primary {
            background: #0f766e !important;
        }

        .edit-wrapper {
            display: flex;
            gap: 30px;
            padding: 25px;
        }

        .left-box {
            width: 300px;
            padding: 20px;
            border-right: 1px solid #e5e7eb;
            text-align: center;
        }

        .left-box img {
            width: 200px;
            height: 200px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 20px;
            border: 2px solid #e5e7eb;
        }

        .right-box {
            flex: 1;
        }

        .form-group label {
            font-weight: 600;
            color: #0f766e;
            margin-bottom: 4px;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }
    </style>
@endpush

@section('content')
    <form action="/profile/{{ $profile->id }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="card pb-4">

            <div class="edit-wrapper">

                {{-- LEFT SIDE --}}
                <div class="left-box">
                    {{-- <img src="{{ asset('/images/' . ($profile->photoProfile ?? 'noImage.jpg')) }}" alt="Profile"> --}}
                    <img id="previewImage"
                        src="{{ $profile->photoProfile
                            ? asset('images/photoProfile/' . $profile->photoProfile)
                            : asset('images/noImage.jpg') }}"
                        style="width:200px;height:200px;object-fit:cover;border-radius:12px;border:2px solid #e5e7eb;">

                    <div class="form-group mt-3">
                        {{-- <input type="file" name="photoProfile" class="form-control-file"> --}}
                        <input type="file" name="photoProfile" id="photoProfile" class="form-control-file"
                            accept="image/*">
                    </div>

                    @error('photoProfile')
                        <div class="alert-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- RIGHT SIDE --}}
                <div class="right-box">

                    <div class="form-group my-2">
                        <label>Nama Lengkap</label>
                        <input type="text" name="name" class="form-control"
                            value="{{ old('name', $profile->user->name) }}">
                    </div>
                    @error('name')
                        <div class="alert-danger">{{ $message }}</div>
                    @enderror

                    <div class="form-group my-2">
                        <label>Nomor Induk Mahasiswa</label>
                        <input type="text" name="npm" class="form-control" value="{{ old('npm', $profile->npm) }}">
                    </div>
                    @error('npm')
                        <div class="alert-danger">{{ $message }}</div>
                    @enderror

                    <div class="form-group my-2">
                        <label>Program Studi</label>
                        <input type="text" name="prodi" class="form-control"
                            value="{{ old('prodi', $profile->prodi) }}">
                    </div>
                    @error('prodi')
                        <div class="alert-danger">{{ $message }}</div>
                    @enderror

                    <div class="form-group my-2">
                        <label>Alamat</label>
                        <textarea name="alamat" class="form-control">{{ old('alamat', $profile->alamat) }}</textarea>
                    </div>
                    @error('alamat')
                        <div class="alert-danger">{{ $message }}</div>
                    @enderror

                    <div class="form-group my-2">
                        <label>Nomor Telepon</label>
                        <input type="text" name="noTelp" class="form-control"
                            value="{{ old('noTelp', $profile->noTelp) }}">
                    </div>
                    @error('noTelp')
                        <div class="alert-danger">{{ $message }}</div>
                    @enderror

                    {{-- BUTTONS --}}
                    <div class="d-flex justify-content-end mt-4">
                        <a href="/profile" class="btn btn-danger px-4 py-1">Batal</a>
                        <button type="submit" class="btn btn-primary mx-2 px-5 py-1">Simpan</button>
                    </div>

                </div>

            </div>
        </div>

    </form>

    <script>
        document.getElementById('photoProfile').addEventListener('change', function(e) {
            const file = e.target.files[0];

            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    document.getElementById('previewImage').src = event.target.result;
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
@endsection
