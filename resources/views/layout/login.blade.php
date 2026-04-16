@extends('layout.auth')

@section('content')

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">

    <div class="card shadow-lg border-0 rounded-4 p-4" style="width: 100%; max-width: 400px;">

        <!-- TITLE -->
        <div class="text-center mb-4">
            <h3 class="fw-bold">Login</h3>
            <p class="text-muted mb-0">Peminjaman Barang</p>
        </div>

        <!-- ERROR -->
        @if (session('error'))
            <div class="alert alert-danger text-center">
                {{ session('error') }}
            </div>
        @endif

        <!-- FORM -->
        <form action="{{ route('login.proses') }}" method="POST">
            @csrf

            <!-- EMAIL -->
            <div class="mb-3">
                <label class="form-label">Email</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-envelope"></i>
                    </span>
                    <input type="email" name="email" class="form-control" placeholder="Masukkan email" required>
                </div>
            </div>

            <!-- PASSWORD -->
            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-lock"></i>
                    </span>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>
            </div>

            <!-- BUTTON -->
            <div class="d-grid">
                <button type="submit" class="btn btn-primary rounded-3">
                    <i class="bi bi-box-arrow-in-right"></i> Login
                </button>
            </div>

        </form>

    </div>

</div>

@endsection 
