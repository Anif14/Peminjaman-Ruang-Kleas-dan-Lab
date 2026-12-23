@php
    $authUser = auth()->user();
    $unreadNotifications = $authUser ? $authUser->userNotifications()->where('is_read', false)->limit(8)->get() : collect();
    $unreadCount = $authUser ? $authUser->userNotifications()->where('is_read', false)->count() : 0;
    $recentNotifications = $authUser ? $authUser->userNotifications()->limit(6)->get() : collect();
    $pendingBookingsCount = \App\Models\Booking::where('status', \App\Models\Booking::STATUS_PENDING)->count();
@endphp
<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Pengelola') — SIM Peminjaman Ruang</title>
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
<body>
<div id="adminShell" class="admin-shell">
    <div class="sidebar-backdrop" data-mobile-sidebar-toggle></div>

    <!-- Sidebar Kiri (Collapsible: Ikon + Nama Menu vs Hanya Ikon) -->
    <aside class="admin-sidebar no-print">
        <div class="brand-box">
            <div class="brand-icon-circle">
                <i class="bi bi-buildings-fill"></i>
            </div>
            <div class="brand-text overflow-hidden">
                <div class="fw-bold lh-sm text-truncate">SIM RUANG KAMPUS</div>
                <small class="text-white-50 d-block text-truncate">{{ $authUser->roleLabel() }}</small>
            </div>
        </div>

        <div class="flex-grow-1 py-2 overflow-y-auto">
            <div class="sidebar-section-title">Pemantauan Terpadu</div>

            <a href="{{ route('admin.dashboard') }}"
               class="sidebar-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
               title="Dashboard & Pemakaian Ruang">
                <i class="bi bi-grid-1x2-fill"></i>
                <span class="sidebar-label">Pemakaian Ruangan</span>
            </a>

            <a href="{{ route('admin.calendar') }}"
               class="sidebar-nav-link {{ request()->routeIs('admin.calendar') ? 'active' : '' }}"
               title="Kalender 1 Bulan (Senin-Jumat)">
                <i class="bi bi-calendar3"></i>
                <span class="sidebar-label">Kalender 1 Bulan</span>
            </a>

            @if($authUser->role === \App\Models\User::ROLE_AKADEMIK)
                <div class="sidebar-section-title">Menu Bagian Akademik</div>

                <a href="{{ route('admin.schedules.index') }}"
                   class="sidebar-nav-link {{ request()->routeIs('admin.schedules.*') ? 'active' : '' }}"
                   title="Jadwal Perkuliahan Utama (Kelas & Lab)">
                    <i class="bi bi-journal-bookmark-fill"></i>
                    <span class="sidebar-label">Jadwal Perkuliahan</span>
                </a>

                <a href="{{ route('admin.users.index') }}"
                   class="sidebar-nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
                   title="Kelola Akun Mahasiswa & Dosen">
                    <i class="bi bi-people-fill"></i>
                    <span class="sidebar-label">Akun Mahasiswa & Dosen</span>
                </a>
            @endif

            @if($authUser->role === \App\Models\User::ROLE_SARPRAS)
                <div class="sidebar-section-title">Menu Bagian Sarpras</div>

                <a href="{{ route('admin.bookings.index') }}"
                   class="sidebar-nav-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}"
                   title="Persetujuan & Pembatalan Peminjaman">
                    <i class="bi bi-clipboard2-check-fill"></i>
                    <span class="sidebar-label flex-grow-1">Persetujuan Pinjam</span>
                    @if($pendingBookingsCount > 0)
                        <span class="badge rounded-pill bg-warning text-dark sidebar-badge">{{ $pendingBookingsCount }}</span>
                    @endif
                </a>

                <a href="{{ route('admin.rooms.index') }}"
                   class="sidebar-nav-link {{ request()->routeIs('admin.rooms.*') ? 'active' : '' }}"
                   title="Data Ruang Lab & Ruang Kelas">
                    <i class="bi bi-door-open-fill"></i>
                    <span class="sidebar-label">Data Ruang Lab & Kelas</span>
                </a>

                <a href="{{ route('admin.reports.index') }}"
                   class="sidebar-nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}"
                   title="Laporan & Cetak PDF">
                    <i class="bi bi-file-earmark-pdf-fill"></i>
                    <span class="sidebar-label">Laporan & Cetak PDF</span>
                </a>
            @endif
        </div>

        <div class="p-3 border-top border-light border-opacity-10 d-none d-lg-block">
            <button type="button" class="btn btn-sm btn-outline-light w-100 d-flex align-items-center justify-content-center gap-2 opacity-75"
                    data-sidebar-mode-toggle title="Ubah tampilan Sidebar (Ikon Saja / Ikon & Nama Menu)">
                <i class="bi bi-arrows-angle-contract"></i>
                <span class="sidebar-label sidebar-toggle-text">Hanya Ikon</span>
            </button>
        </div>
    </aside>

    <!-- Konten Utama -->
    <div class="admin-main">
        <header class="admin-topbar no-print">
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-sm btn-outline-secondary d-lg-none" data-mobile-sidebar-toggle>
                    <i class="bi bi-list fs-5"></i>
                </button>
                <button type="button" class="btn btn-sm btn-outline-purple d-none d-lg-inline-flex align-items-center gap-1"
                        data-sidebar-mode-toggle title="Atur mode tampilan sidebar">
                    <i class="bi bi-arrows-angle-contract"></i>
                    <span class="sidebar-toggle-text small">Hanya Ikon</span>
                </button>
                <div class="ms-1">
                    <h1 class="h6 mb-0 fw-bold">@yield('page_title', 'Dashboard Pengelola')</h1>
                    <small class="text-body-secondary d-none d-sm-inline">@yield('page_subtitle', 'Sistem Terintegrasi Ruang Lab & Ruang Kelas')</small>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <!-- Toggle Dark / Light Mode -->
                <button type="button" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1" data-theme-toggle title="Ubah Tema Light / Dark Mode">
                    <i class="bi bi-moon-stars-fill"></i>
                    <span class="theme-label d-none d-md-inline small">Dark Mode</span>
                </button>

                <!-- Notifikasi Lonceng In-App -->
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Notifikasi">
                        <i class="bi bi-bell-fill"></i>
                        @if($unreadCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                            </span>
                        @endif
                    </button>
                    <div class="dropdown-menu dropdown-menu-end shadow border-0 p-0" style="width: 340px; max-width: 92vw;">
                        <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                            <span class="fw-semibold small">Notifikasi Sistem ({{ $unreadCount }} baru)</span>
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

                <!-- Profil & Logout -->
                <div class="dropdown">
                    <button class="btn btn-sm btn-purple dropdown-toggle d-inline-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-badge-fill"></i>
                        <span class="d-none d-md-inline text-truncate" style="max-width: 150px;">{{ $authUser->name }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow">
                        <li class="px-3 py-2 border-bottom">
                            <div class="fw-semibold small">{{ $authUser->name }}</div>
                            <div class="text-body-secondary" style="font-size: 0.78rem;">{{ $authUser->roleLabel() }} • {{ $authUser->identityValue() }}</div>
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger small py-2">
                                    <i class="bi bi-box-arrow-right me-2"></i>Keluar Sistem
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="p-3 p-md-4 flex-grow-1 page-transition">
            @include('partials.toasts')
            @yield('content')
        </main>

        <footer class="px-4 py-3 border-top small text-body-secondary d-flex flex-wrap justify-content-between gap-2 no-print">
            <span>Sistem Informasi Peminjaman Ruang Lab & Kelas — STMIK AMIKOM Surakarta</span>
            <span>Jam Operasional: Senin – Jumat, 07.30 – 17.00 WIB</span>
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/app-ui.js') }}?v=2"></script>
@stack('scripts')
</body>
</html>
