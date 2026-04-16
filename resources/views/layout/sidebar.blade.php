<aside class="bg-dark text-white p-3 shadow" style="width:250px; min-height:100vh;">

    <!-- BRAND -->
@php
    $dashboardRoute = match(auth()->user()->role) {
        'admin' => route('admin.dashboard'),
        'petugas' => route('petugas.dashboard'),
        'peminjam' => route('peminjam.dashboard'),
    };
@endphp

<a href="{{ $dashboardRoute }}" class="text-white text-decoration-none">
    <h4 class="fw-bold mb-4 text-center">
        <i class="bi bi-box-seam"></i>
        Peminjaman
    </h4>
</a>

    <!-- MENU -->
    <ul class="nav flex-column">

        @if (auth()->user()?->role === 'admin')
            <li class="nav-item mb-2">
                <a href="{{ route('admin.users.index') }}" class="nav-link text-white">
                    <i class="bi bi-people"></i> User
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="{{ route('admin.kategori.index') }}" class="nav-link text-white">
                    <i class="bi bi-tags"></i> Kategori
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="{{ route('admin.alat.index') }}" class="nav-link text-white">
                    <i class="bi bi-geo-alt"></i> Alat
                </a>
            </li>
        @endif

        @if (auth()->user()?->role === 'petugas')
            <li class="nav-item mb-2">
                <a href="{{ route('petugas.peminjaman') }}" class="nav-link text-white">
                    <i class="bi bi-box-arrow-in-down"></i> Peminjaman
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="{{ route('petugas.riwayat') }}" class="nav-link text-white">
                    <i class="bi bi-box-arrow-up"></i> Riwayat
                </a>
            </li>
        @endif

        @if (auth()->user()?->role === 'peminjam')
            <li class="nav-item mb-2">
                <a href="{{ route('peminjam.alat') }}" class="nav-link text-white">
                    <i class="bi bi-graph-up"></i> Alat
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('peminjam.riwayat') }}" class="nav-link text-white">
                    <i class="bi bi-graph-up"></i> Riwayat
                </a>
            </li>
        @endif

    </ul>

    <!-- LOGOUT -->
    <div class="mt-auto pt-4">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-danger w-100">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </div>

</aside>
