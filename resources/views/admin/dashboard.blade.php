@extends('layout.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container-fluid py-4">

    <!-- HEADER -->
    <div class="mb-4">
        <h3 class="fw-bold">Dashboard</h3>
        <p class="text-muted">
            Selamat datang, <strong>{{ auth()->user()->name }}</strong>
        </p>
    </div>

    <!-- STAT -->
    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body">
                    <h6>Total User</h6>
                    <h2>{{ $totalUser }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body">
                    <h6>Total Kategori</h6>
                    <h2>{{ $totalKategori }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body">
                    <h6>Total Alat</h6>
                    <h2>{{ $totalAlat }}</h2>
                </div>
            </div>
        </div>
    </div>
        <div class="row mt-3">

            <!-- INFO -->
            <div class="col-md-6">
                <div class="card mb-3 shadow-sm border-0">
                    <div class="card-body">
                        <h6>Kategori Terbanyak</h6>
                    <strong>{{ $maxKategori->nama_kategori }}</strong><br>
                    <small>{{ $maxKategori->alat_count }} alat</small>
                </div>
            </div>

        </div>
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6>Kategori Tersedikit</h6>
                    <strong>{{ $minKategori->nama_kategori }}</strong><br>
                    <small>{{ $minKategori->alat_count }} alat</small>
                </div>
            </div>
        </div>
    </div>

    <!-- CHART -->
    <div class="mt-4">

        <div class="col-md-12">
            <div class="card shadow-sm border-0">
                <div class="card-header">
                    Statistik Alat per Kategori
                </div>
                <div class="card-body">
                    <canvas id="chartBar" height="120"></canvas>
                </div>
            </div>
        </div>



    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const labels = {!! json_encode($labels ?? []) !!};
    const values = {!! json_encode($values ?? []) !!};

    const ctx = document.getElementById('chartBar').getContext('2d');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Jumlah Alat',
                data: values,
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
@endpush
