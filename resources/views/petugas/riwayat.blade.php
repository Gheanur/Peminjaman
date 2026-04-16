@extends('layout.app')

@section('title', 'Data Peminjaman')

@section('content')
<div class="container-fluid py-4">

    <h4 class="mb-4 fw-bold">Data Peminjaman</h4>

    @php
        $status = $status ?? null;
    @endphp

    <!-- FILTER -->
    <div class="mb-3">

        <a href="{{ route('petugas.peminjaman') }}"
            class="btn btn-sm {{ !$status ? 'btn-dark' : 'btn-outline-dark' }}">
            Semua
        </a>

        <a href="{{ route('petugas.peminjaman', ['status' => 'pending']) }}"
            class="btn btn-sm {{ $status == 'pending' ? 'btn-warning' : 'btn-outline-warning' }}">
            Pending
        </a>

        <a href="{{ route('petugas.peminjaman', ['status' => 'dipinjam']) }}"
            class="btn btn-sm {{ $status == 'dipinjam' ? 'btn-primary' : 'btn-outline-primary' }}">
            Dipinjam
        </a>

    </div>

    <!-- TABLE -->
    <div class="card shadow-sm border-0">
        <div class="card-body">

            <table class="table table-hover align-middle text-center mb-0">

                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>User</th>
                        <th>Alat</th>
                        <th>Tanggal Pinjam</th>
                        <th>Kembali</th>
                        <th>Status</th>
                        <th width="220">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($data as $d)
                    <tr class="{{ $d->status == 'pending' ? 'table-warning' : '' }}">

                        <td>{{ $loop->iteration }}</td>

                        <td class="fw-semibold">
                            {{ $d->user->name }}
                        </td>

                        <td>
                            {{ $d->alat->nama_alat }}
                        </td>

                        <td>{{ $d->tanggal_pinjam }}</td>

                        <td>
                            {{ $d->tanggal_kembali ?? '-' }}
                        </td>

                        <!-- STATUS -->
                        <td>
<span class="badge
    {{ $d->status == 'pending' ? 'bg-warning text-dark' : '' }}
    {{ $d->status == 'dipinjam' ? 'bg-primary' : '' }}
    {{ $d->status == 'dikembalikan' ? 'bg-success' : '' }}
    {{ $d->status == 'dibatalkan' ? 'bg-danger' : '' }}
">
    {{ ucfirst($d->status) }}
</span>
                        </td>

                        <!-- AKSI -->
                        <td>
                            <div class="d-flex flex-column gap-2">

                                <!-- APPROVE + INPUT TANGGAL -->
                                @if ($d->status == 'pending')
                                <form action="{{ route('petugas.approve', $d->id) }}" method="POST">
                                    @csrf

                                    <input type="date" name="tanggal_kembali"
                                        class="form-control form-control-sm mb-1" required>

                                    <button class="btn btn-sm btn-success w-100">
                                        Approve
                                    </button>
                                </form>
                                @endif

                                <!-- KEMBALIKAN -->
                                @if ($d->status == 'dipinjam')
                                <form action="{{ route('petugas.kembalikan', $d->id) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-sm btn-primary w-100">
                                        Dikembalikan
                                    </button>
                                </form>
                                @endif

                            </div>
                        </td>

                    </tr>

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
