@extends('layouts.master')

@section('sidebar')
    @include('part.sidebar')
@endsection

@section('topbar')
    @include('part.topbar')
@endsection

@section('judul')
    <h1 class="text-primary">Form Pengembalian Buku</h1>
@endsection

@push('styles')
    <style>
        .text-primary {
            color: #0f766e !important;
        }

        .btn-primary {
            background: #0f766e !important;
            border-color: #0f766e !important;
        }
    </style>
@endpush

@section('content')
    <div class="card">
        <div class="card-body">

            <form action="/pengembalian" method="POST">
                @csrf

                <label class="text-primary font-weight-bold">Pilih Transaksi Peminjaman</label>
                <select name="peminjaman_id" class="form-control @error('peminjaman_id') is-invalid @enderror">
                    <option value="">-- pilih --</option>

                    @foreach ($peminjaman as $item)
                        <option value="{{ $item->id }}">

                            {{-- Aman meski relasi user/buku ada yg null --}}
                            {{ $item->user->name ?? 'User tidak ditemukan' }}
                            -
                            {{ $item->buku->judul ?? 'Buku sudah dihapus' }}

                            {{-- Format tanggal --}}
                            ({{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }})
                        </option>
                    @endforeach
                </select>

                {{-- pesan error --}}
                @error('peminjaman_id')
                    <div class="text-danger mt-2">{{ $message }}</div>
                @enderror

                <div class="d-flex justify-content-end mt-4">
                    <a href="/peminjaman" class="btn btn-danger px-3">Kembali</a>
                    <button type="submit" class="btn btn-primary mx-1 px-4">Submit</button>
                </div>
            </form>

        </div>
    </div>
@endsection
