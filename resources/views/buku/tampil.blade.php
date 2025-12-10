@extends('layouts.master')

@section('sidebar')
    @include('part.sidebar')
@endsection

@section('topbar')
    @include('part.topbar')
@endsection

@section('judul')
    <h2 class="text-primary">Daftar Buku</h2>
@endsection

@push('styles')
    <link rel="stylesheet" type="text/css"
        href="https://cdn.datatables.net/v/bs4/dt-1.12.1/date-1.1.2/fc-4.1.0/r-2.3.0/sc-2.0.7/datatables.min.css" />

    <style>
        .text-primary {
            color: #0f766e !important;
        }

        .btn-info,
        .btn-primary {
            background: #0f766e !important;
        }
    </style>
@endpush

@push('scripts')
    <script src="{{ '/template/vendor/datatables/jquery.dataTables.min.js' }}"></script>
    <script src="{{ '/template/vendor/datatables/dataTables.bootstrap4.min.js' }}"></script>

    <script>
        $(document).ready(function() {
            $('#dataTableHover').DataTable();
        });
    </script>
@endpush

@section('content')
    @if (Auth::user()->isAdmin == 1)
        <a href="/buku/create" class="btn btn-primary mb-3">Tambah Buku</a>
    @endif

    <div class="card mb-4">
        <div class="table-responsive p-3">
            <table class="table align-items-center table-flush table-hover" id="dataTableHover">
                <thead class="thead-light">
                    <tr>
                        <th>No.</th>
                        <th>Gambar</th>
                        <th>Judul</th>
                        <th>Kode</th>
                        <th>Pengarang</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($buku as $key => $item)
                        <tr>
                            <td>{{ $key + 1 }}</td>

                            <td>
                                @if ($item->gambar)
                                    <img src="{{ asset('/images/' . $item->gambar) }}" width="60">
                                @else
                                    <img src="{{ asset('/images/noImage.jpg') }}" width="60">
                                @endif
                            </td>

                            <td>{{ $item->judul }}</td>
                            <td>{{ $item->kode_buku }}</td>
                            <td>{{ $item->pengarang }}</td>

                            <td>
                                @foreach ($item->kategori_buku as $kat)
                                    <span class="badge badge-info">{{ $kat->nama }}</span>
                                @endforeach
                            </td>

                            <td>{{ $item->status }}</td>

                            <td>
                                @if (Auth::user()->isAdmin == 1)
                                    <a href="/buku/{{ $item->id }}" class="btn btn-info btn-sm">
                                        <i class="fa fa-info-circle"></i>
                                    </a>

                                    <a href="/buku/{{ $item->id }}/edit" class="btn btn-warning btn-sm">
                                        <i class="fa fa-edit"></i>
                                    </a>

                                    <button class="btn btn-danger btn-sm btnDelete" data-id="{{ $item->id }}">
                                        <i class="fa fa-trash"></i>
                                    </button>

                                    <form id="delete-form-{{ $item->id }}" action="/buku/{{ $item->id }}"
                                        method="POST" style="display:none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                @else
                                    <a href="/buku/{{ $item->id }}" class="btn btn-info btn-sm">Detail</a>
                                    <a href="/peminjaman/create" class="btn btn-danger btn-sm">Pinjam</a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).on('click', '.btnDelete', function(e) {
            e.preventDefault();
            const id = $(this).data('id');

            Swal.fire({
                title: "Hapus Buku?",
                text: "Data buku akan dihapus permanen!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#0f766e",
                cancelButtonColor: "#d33",
                confirmButtonText: "Ya, hapus!"
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(`delete-form-${id}`).submit();
                }
            });
        });
    </script>
@endsection
