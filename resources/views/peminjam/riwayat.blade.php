@extends('layout.app')

@section('content')
<div class="container py-4">

    <h4 class="mb-4">Riwayat Peminjaman</h4>

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-hover text-center">
                <thead class="table-light">
                    <tr>
                        <th>Alat</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($data as $d)
                    <tr>
                        <td class="fw-semibold">
                            {{ $d->alat->nama_alat }}
                        </td>

                        <td>{{ $d->tanggal_pinjam }}</td>

                        <td>
                            {{ $d->tanggal_kembali ?? '-' }}
                        </td>

                        <td>
                            <!-- STATUS BADGE -->
                            <span class="badge
                                {{ $d->status == 'pending' ? 'bg-warning text-dark' : '' }}
                                {{ $d->status == 'dipinjam' ? 'bg-primary' : '' }}
                                {{ $d->status == 'dikembalikan' ? 'bg-success' : '' }}
                                {{ $d->status == 'dibatalkan' ? 'bg-danger' : '' }}
                            ">
                                {{ ucfirst($d->status) }}
                            </span>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="4" class="text-muted">
                            Belum ada peminjaman 😢
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

</div>
@endsection
