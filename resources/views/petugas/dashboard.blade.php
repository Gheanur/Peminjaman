@extends('layout.app')

@section('title', 'Dashboard Petugas')

@section('content')
<div class="container py-4">

    <h4 class="mb-4">Dashboard Petugas</h4>

    <!-- CARD -->
    <div class="row">

        <div class="col-md-3 mb-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h6>Total</h6>
                    <h3>{{ $total }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h6>Pending</h6>
                    <h3 class="text-warning">{{ $pending }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h6>Dipinjam</h6>
                    <h3 class="text-primary">{{ $dipinjam }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h6>Selesai</h6>
                    <h3 class="text-success">{{ $selesai }}</h3>
                </div>
            </div>
        </div>

    </div>

    <!-- DATA TERBARU -->
    <div class="card shadow-sm mt-4">
        <div class="card-header">
            <h6 class="mb-0">Peminjaman Terbaru</h6>
        </div>
        <div class="card-body">

            <table class="table table-sm text-center">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Alat</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($latest as $d)
                    <tr>
                        <td>{{ $d->user->name }}</td>
                        <td>{{ $d->alat->nama_alat }}</td>
                        <td>
                            <span class="badge
                                {{ $d->status == 'pending' ? 'bg-warning text-dark' : '' }}
                                {{ $d->status == 'dipinjam' ? 'bg-primary' : '' }}
                                {{ $d->status == 'dikembalikan' ? 'bg-success' : '' }}
                            ">
                                {{ $d->status }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>

        </div>
    </div>

</div>
@endsection
