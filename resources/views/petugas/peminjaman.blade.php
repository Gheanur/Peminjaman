@extends('layout.app')

@section('title', 'Data Peminjaman')

@section('content')
<div class="container-fluid py-4">

    <h4 class="mb-4 fw-bold">Data Peminjaman</h4>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <table class="table table-hover align-middle text-center">

                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>User</th>
                        <th>Alat</th>
                        <th>Tanggal Pinjam</th>
                        <th>Kembali</th>
                        <th>Status</th>
                        <th width="200">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($data as $d)

                    @php
                        $status = $d->status;

                        // 🔥 LOGIC TERLAMBAT
                        if ($d->status == 'dipinjam' && $d->tanggal_kembali && now()->gt($d->tanggal_kembali)) {
                            $status = 'terlambat';
                        }
                    @endphp

                    <tr class="{{ $status == 'pending' ? 'table-warning' : '' }}">

                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $d->user->name }}</td>
                        <td>{{ $d->alat->nama_alat }}</td>
                        <td>{{ $d->tanggal_pinjam ?? '-' }}</td>

                        <!-- TANGGAL KEMBALI -->
                        <td>
                            {{ $d->tanggal_kembali ?? '-' }}

                            @if ($status == 'terlambat')
                                <br><small class="text-danger fw-bold">Lewat batas!</small>
                            @endif
                        </td>

                        <!-- STATUS -->
                        <td>
                            <span class="badge
                                {{ $status == 'pending' ? 'bg-warning text-dark' : '' }}
                                {{ $status == 'dipinjam' ? 'bg-primary' : '' }}
                                {{ $status == 'terlambat' ? 'bg-danger' : '' }}
                                {{ $status == 'dikembalikan' ? 'bg-success' : '' }}
                                {{ $status == 'dibatalkan' ? 'bg-secondary' : '' }}
                            ">
                                {{ ucfirst($status) }}
                            </span>
                        </td>

                        <!-- AKSI -->
                        <td>
                            <div class="d-flex justify-content-center gap-2">

                                <!-- APPROVE -->
                                @if ($d->status == 'pending')
                                <button
                                    class="btn btn-sm btn-success"
                                    data-bs-toggle="modal"
                                    data-bs-target="#approveModal{{ $d->id }}">
                                    ✔
                                </button>

                                <!-- TOLAK -->
                                <form action="{{ route('petugas.tolak', $d->id) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-sm btn-danger">
                                        ✖
                                    </button>
                                </form>
                                @endif

                                <!-- KEMBALIKAN -->
                                @if ($d->status == 'dipinjam' || $status == 'terlambat')
                                <form action="{{ route('petugas.kembalikan', $d->id) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-sm btn-primary">
                                        Dikembalikan
                                    </button>
                                </form>
                                @endif

                            </div>
                        </td>

                    </tr>

                    <!-- 🔥 MODAL APPROVE -->
                    <div class="modal fade" id="approveModal{{ $d->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">

                                <form action="{{ route('petugas.approve', $d->id) }}" method="POST">
                                    @csrf

                                    <div class="modal-header">
                                        <h5 class="modal-title">Approve Peminjaman</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body">

                                        <div class="mb-3">
                                            <label>Tanggal Pinjam</label>
                                            <input type="date" name="tanggal_pinjam" class="form-control" required>
                                        </div>

                                        <div class="mb-3">
                                            <label>Tanggal Kembali</label>
                                            <input type="date" name="tanggal_kembali" class="form-control" required>
                                        </div>

                                    </div>

                                    <div class="modal-footer">
                                        <button class="btn btn-success w-100">
                                            Simpan & Approve
                                        </button>
                                    </div>

                                </form>

                            </div>
                        </div>
                    </div>

                    @empty
                    <tr>
                        <td colspan="7" class="text-muted py-4">
                            Belum ada data peminjaman 😢
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

</div>
@endsection
