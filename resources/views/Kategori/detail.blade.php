@extends('layouts.master')

@section('sidebar')
    @include('part.sidebar')
@endsection

@section('topbar')
    @include('part.topbar')
@endsection

@section('judul')
    <h2 class="text-primary">Detail Kategori</h2>
@endsection

@push('styles')
    <link rel="stylesheet" type="text/css"
        href="https://cdn.datatables.net/v/bs4/dt-1.12.1/date-1.1.2/fc-4.1.0/r-2.3.0/sc-2.0.7/datatables.min.css" />

    <style>
        .text-primary {
            color: #0f766e !important;
        }

        .btn-info {
            background: #0f766e !important;
        }

        /* ===== PERBAIKAN DATATABLES ===== */

        /* Search ke kanan */
        div.dataTables_filter {
            text-align: right !important;
        }

        /* Pagination rapi di kanan */
        .dataTables_paginate {
            text-align: right !important;
        }

        /* Show entries di kiri */
        div.dataTables_length {
            text-align: left !important;
        }

        /* Kolom aksi lebih lebar */
        table td:last-child,
        table th:last-child {
            width: 160px !important;
            white-space: nowrap !important;
            text-align: center;
        }

        /* Tombol aksi rapi sejajar */
        .btn-action {
            margin: 1px;
        }
    </style>
@endpush

@section('content')
    <div class="card">
        <h3 class="judul m-3 text-primary" style="font-weight:bold;">{{ $kategori->nama }}</h3>

        @if ($kategori->deskripsi != null)
            <p class="deskripsi m-3">{{ $kategori->deskripsi }}</p>
        @else
            <p class="deskripsi m-3">Tidak Ada Deskripsi</p>
        @endif

        <div class="d-flex justify-content-end">
            <a href="/kategori" class="btn btn-info mx-3 my-3">Kembali</a>
        </div>
    </div>

    <h4 class="m-3 text-primary" style="font-weight: bold;">Buku Terkait Kategori :</h4>

    <div class="card container-fluid mb-3 p-3">

        <table id="dataTableHover" class="table table-striped table-bordered">
            <thead class="thead-light">
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Judul</th>
                    <th>Kode</th>
                    <th>Pengarang</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($kategori->kategori_buku as $key => $item)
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
                        <td>{{ $item->status }}</td>

                        <td>
                            {{-- DETAIL --}}
                            <a href="/buku/{{ $item->id }}" class="btn btn-info btn-sm btn-action">
                                <i class="fa-solid fa-circle-info"></i>
                            </a>

                            @if (Auth::user()->isAdmin == 1)
                                {{-- EDIT --}}
                                <a href="/buku/{{ $item->id }}/edit" class="btn btn-warning btn-sm btn-action">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>

                                {{-- DELETE --}}
                                <button class="btn btn-danger btn-sm btn-action btnDelete" data-id="{{ $item->id }}">
                                    <i class="fa-solid fa-trash"></i>
                                </button>

                                <form id="delete-form-{{ $item->id }}" action="/buku/{{ $item->id }}"
                                    method="POST" style="display:none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Tidak ada buku</td>
                    </tr>
                @endforelse
            </tbody>

        </table>

    </div>
@endsection


@push('scripts')
    <script src="{{ '/template/vendor/datatables/jquery.dataTables.min.js' }}"></script>
    <script src="{{ '/template/vendor/datatables/dataTables.bootstrap4.min.js' }}"></script>

    <script>
        $(document).ready(function() {
            $('#dataTableHover').DataTable({
                pageLength: 10,
                lengthMenu: [10, 25, 50, 100],
                autoWidth: false
            });
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- SWEET ALERT DELETE --}}
    <script>
        $(document).on('click', '.btnDelete', function(e) {
            e.preventDefault();

            const id = $(this).data('id');

            Swal.fire({
                title: "Apa kamu yakin?",
                text: "Anda tidak dapat mengembalikannya!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Ya"
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(`delete-form-${id}`).submit();
                }
            });
        });
    </script>
@endpush
