@extends('layout.app')

@section('content')
    <div class="container-fluid py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-0">Manajemen Kategori</h3>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createKategoriModal">
                <i class="bi bi-plus-circle"></i> Tambah Kategori
            </button>
        </div>

        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-body">

                <table class="table table-hover align-middle text-center mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Nama Kategori</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($kategoris as $kategori)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-semibold">{{ $kategori->nama_kategori }}</td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">

                                        <button class="btn btn-sm btn-warning btn-edit-kategori"
                                            data-id="{{ $kategori->id }}" data-nama="{{ $kategori->nama_kategori }}">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>

                                        <form action="{{ route('admin.kategori.destroy', $kategori->id) }}" method="POST"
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
                        @empty
                            <tr>
                                <td colspan="3" class="text-muted py-4">
                                    Data kategori masih kosong 😢
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>
        </div>

    </div>

    @include('admin.kategori.create-modal')
    @include('admin.kategori.edit-modal')
@endsection
