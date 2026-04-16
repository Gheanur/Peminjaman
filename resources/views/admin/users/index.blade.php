@extends('layout.app')

@section('content')
<div class="container-fluid py-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">Manajemen User</h3>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createUserModal">
            <i class="bi bi-plus-circle"></i> Tambah User
        </button>
    </div>

    <!-- CARD -->
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body">

            <table class="table table-hover align-middle text-center mb-0">

                <!-- HEADER TABLE -->
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th width="180">Aksi</th>
                    </tr>
                </thead>

                <!-- BODY TABLE -->
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td class="fw-semibold">
                                {{ $user->name }}
                            </td>

                            <td>{{ $user->email }}</td>

                            <!-- ROLE BADGE -->
                            <td>
                                <span class="badge
                                    {{ $user->role == 'admin' ? 'bg-danger' : '' }}
                                    {{ $user->role == 'petugas' ? 'bg-warning text-dark' : '' }}
                                    {{ $user->role == 'peminjam' ? 'bg-success' : '' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>

                            <!-- AKSI -->
                            <td>
                                <div class="d-flex justify-content-center gap-2">

                                    <!-- EDIT -->
                                    <button
                                        class="btn btn-sm btn-warning btn-edit-user"
                                        data-id="{{ $user->id }}"
                                        data-name="{{ $user->name }}"
                                        data-email="{{ $user->email }}"
                                        data-role="{{ $user->role }}">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    <!-- DELETE -->
                                    <form action="{{ route('admin.users.destroy', $user->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin hapus user ini?')">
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
                            <td colspan="5" class="text-muted py-4">
                                Data user masih kosong 😢
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

</div>

@include('admin.users.create-modal')
@include('admin.users.edit-modal')

@endsection
