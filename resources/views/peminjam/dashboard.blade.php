@extends('layout.app')

@section('title', 'Dashboard Peminjam')

@section('content')
<div class="container py-4">

    <h4 class="mb-4">Dashboard Peminjam</h4>

    <div class="row">

        <div class="col-md-4 mb-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h6>Total Pinjam</h6>
                    <h3>{{ $totalPinjam }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h6>Dipinjam</h6>
                    <h3>{{ $dipinjam }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h6>Menunggu</h6>
                    <h3>{{ $pending }}</h3>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
