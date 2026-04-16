@extends('layout.app')

@section('content')
    <div class="container-fluid py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-0">Manajemen Alat</h3>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createAlatModal">
                <i class="bi bi-plus-circle"></i> Tambah Alat
            </button>
        </div>

        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-body">

                <table class="table table-hover align-middle text-center mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Nama Alat</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($alats as $alat)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $alat->nama_alat }}</td>
                                <td>{{ $alat->kategori->nama_kategori }}</td>
                                <td>{{ $alat->stok }}</td>

                                <td>
                                    <div class="d-flex justify-content-center gap-2">

                                        <button style="height: 25px" class="btn btn-sm btn-warning btn-edit-alat"
                                            data-id="{{ $alat->id }}" data-nama="{{ $alat->nama_alat }}">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>

                                        <form action="{{ route('admin.alat.destroy', $alat->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin hapus kategori ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>

            </div>
        </div>

    </div>

    @include('admin.alat.create-modal')
    @endsection
    @include('admin.alat.edit-modal')

