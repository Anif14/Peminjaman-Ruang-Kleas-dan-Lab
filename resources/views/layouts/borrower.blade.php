@php
    $authUser = auth()->user();
    $unreadCount = $authUser ? $authUser->userNotifications()->where('is_read', false)->count() : 0;
    $recentNotifications = $authUser ? $authUser->userNotifications()->limit(6)->get() : collect();
@endphp
<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portal Peminjam') — SIM Peminjaman Ruang</title>
    <script>
        (function () {
            var t = localStorage.getItem('sim_ruang_theme') || 'light';
            document.documentElement.setAttribute('data-bs-theme', t);
        })();
    </script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/academic-purple.css') }}?v=2" rel="stylesheet">
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

<!-- Top Navbar untuk Mahasiswa & Dosen -->
<nav class="navbar navbar-expand-lg navbar-dark borrower-navbar sticky-top no-print py-2">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ route('borrower.calendar') }}">
            <span class="brand-icon-circle" style="width:36px;height:36px;font-size:1.05rem;">
                <i class="bi bi-buildings-fill"></i>
            </span>
            <div>
                <div class="lh-1" style="font-size: 0.98rem;">SIM PEMINJAMAN RUANG</div>
                <small class="fw-normal text-white-50" style="font-size: 0.72rem;">Portal {{ $authUser->roleLabel() }} (Lab & Kelas)</small>
            </div>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#borrowerNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="borrowerNav">
            <ul class="navbar-nav me-auto ms-lg-3 my-2 my-lg-0 gap-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('borrower.calendar') ? 'active' : '' }}" href="{{ route('borrower.calendar') }}">
                        <i class="bi bi-calendar3 me-1"></i>Kalender & Ketersediaan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('borrower.bookings.create') ? 'active' : '' }}" href="{{ route('borrower.bookings.create') }}">
                        <i class="bi bi-plus-circle-fill me-1"></i>Ajukan Peminjaman
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('borrower.bookings.index') ? 'active' : '' }}" href="{{ route('borrower.bookings.index') }}">
                        <i class="bi bi-clock-history me-1"></i>Status & Riwayat
                    </a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-2 flex-wrap">
                <!-- Toggle Light/Dark Mode -->
                <button type="button" class="btn btn-sm btn-outline-light d-inline-flex align-items-center gap-1" data-theme-toggle>
                    <i class="bi bi-moon-stars-fill"></i>
                    <span class="theme-label small">Dark Mode</span>
                </button>

                <!-- Notifikasi Lonceng -->
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-light position-relative" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-bell-fill"></i>
                        @if($unreadCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark">
                                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                            </span>
                        @endif
                    </button>
                    <div class="dropdown-menu dropdown-menu-end shadow border-0 p-0" style="width: 340px; max-width: 92vw;">
                        <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                            <span class="fw-semibold small">Notifikasi Anda ({{ $unreadCount }} baru)</span>
                            @if($unreadCount > 0)
                                <form action="{{ route('notifications.read-all') }}" method="POST" class="m-0">
                                    @csrf
                                    <button type="submit" class="btn btn-link btn-sm p-0 text-decoration-none text-purple">Tandai dibaca</button>
                                </form>
                            @endif
                        </div>
                        <div style="max-height: 320px; overflow-y: auto;">
                            @forelse($recentNotifications as $notif)
                                <a href="{{ route('notifications.open', $notif) }}"
                                   class="dropdown-item py-2 px-3 border-bottom text-wrap {{ !$notif->is_read ? 'bg-purple-soft' : '' }}">
                                    <div class="d-flex justify-content-between align-items-start gap-2">
                                        <span class="fw-semibold small">{{ $notif->title }}</span>
                                        <small class="text-body-secondary" style="font-size: 0.7rem;">{{ $notif->created_at->diffForHumans() }}</small>
                                    </div>
                                    <div class="small text-body-secondary mt-1">{{ $notif->message }}</div>
                                </a>
                            @empty
                                <div class="p-4 text-center text-body-secondary small">
                                    <i class="bi bi-bell-slash d-block fs-4 mb-1"></i>
                                    Belum ada notifikasi.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Identitas Peminjam -->
                <div class="dropdown">
                    <button class="btn btn-sm btn-light text-dark fw-medium dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle text-purple me-1"></i>
                        {{ $authUser->name }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow">
                        <li class="px-3 py-2 border-bottom">
                            <div class="fw-semibold small">{{ $authUser->name }}</div>
                            <div class="text-body-secondary" style="font-size: 0.78rem;">
                                {{ $authUser->roleLabel() }} • {{ $authUser->identityLabel() }}: <strong>{{ $authUser->identityValue() }}</strong>
                            </div>
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger small py-2">
                                    <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</nav>

<main class="container py-4 flex-grow-1 page-transition">
    @include('partials.toasts')
    @yield('content')
</main>

<footer class="border-top py-3 mt-auto no-print">
    <div class="container d-flex flex-wrap justify-content-between small text-body-secondary gap-2">
        <span>Portal Peminjaman Ruang Lab & Kelas — STMIK AMIKOM Surakarta</span>
        <span>Operasional: Senin – Jumat, Pukul 07.30 – 17.00 WIB</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/app-ui.js') }}?v=2"></script>
@stack('scripts')
</body>
</html>
