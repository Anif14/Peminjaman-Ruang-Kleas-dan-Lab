<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Sistem Informasi Peminjaman Ruang Lab & Kelas</title>
    <script>
        (function () {
            var t = localStorage.getItem('sim_ruang_theme') || 'light';
            document.documentElement.setAttribute('data-bs-theme', t);
        })();
    </script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/academic-purple.css') }}?v=2" rel="stylesheet">
</head>
<body>
@include('partials.toasts')

<div class="login-wrapper">
    <div class="login-card row g-0 page-transition">
        <!-- Panel Informasi Akademik -->
        <div class="col-lg-5 login-banner">
            <div>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-3" style="background: rgba(255,255,255,0.16);">
                    <i class="bi bi-mortarboard-fill"></i>
                    <span class="small fw-semibold">Portal Akademik & Sarpras</span>
                </div>
                <h1 class="h3 fw-bold mb-3">Sistem Peminjaman Ruang Lab & Ruang Kelas</h1>
                <p class="text-white-50 small mb-4">
                    Platform terintegrasi antara jadwal perkuliahan utama Bagian Akademik, persetujuan fasilitas Bagian Sarpras, serta peminjaman ruang oleh Mahasiswa dan Dosen.
                </p>

                <div class="d-flex flex-column gap-3 small">
                    <div class="d-flex align-items-start gap-2">
                        <i class="bi bi-calendar-check-fill mt-1"></i>
                        <div>
                            <div class="fw-semibold">Terintegrasi Jadwal Kuliah Utama</div>
                            <div class="text-white-50">Mencegah bentrok otomatis dan memberi peringatan jika jam berikutnya terdapat perkuliahan.</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-2">
                        <i class="bi bi-clock-fill mt-1"></i>
                        <div>
                            <div class="fw-semibold">Operasional Senin – Jumat (07.30 – 17.00)</div>
                            <div class="text-white-50">Terintegrasi Jadwal Kuliah Semester Ganjil TA. 2026/2027 STMIK AMIKOM Surakarta.</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-4 mt-4 border-top border-light border-opacity-25 small text-white-50">
                <i class="bi bi-info-circle me-1"></i>Pendaftaran akun Mahasiswa & Dosen dikelola langsung oleh Bagian Akademik.
            </div>
        </div>

        <!-- Panel Form Login -->
        <div class="col-lg-7 p-4 p-md-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="h4 fw-bold mb-1">Masuk ke Sistem</h2>
                    <p class="text-body-secondary small mb-0">Gunakan NIM, NIDN/NIP, atau Username resmi Anda</p>
                </div>
                <button type="button" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1" data-theme-toggle>
                    <i class="bi bi-moon-stars-fill"></i>
                    <span class="theme-label small">Dark Mode</span>
                </button>
            </div>

            <form action="{{ route('login.submit') }}" method="POST" class="mb-4">
                @csrf
                <div class="mb-3">
                    <label for="identity" class="form-label fw-semibold small">NIM / NIDN / NIP / Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person-vcard"></i></span>
                        <input type="text"
                               id="identity"
                               name="identity"
                               value="{{ old('identity') }}"
                               class="form-control @error('identity') is-invalid @enderror"
                               placeholder="Contoh: 230101001 / 0412088901 / akademik / sarpras"
                               required
                               autofocus>
                    </div>
                    @error('identity')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold small">Kata Sandi</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                        <input type="password"
                               id="password"
                               name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Masukkan kata sandi akun"
                               required>
                    </div>
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label small text-body-secondary" for="remember">
                        Ingat sesi masuk saya di perangkat ini
                    </label>
                </div>

                <button type="submit" class="btn btn-purple w-100 py-2">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Masuk Sekarang
                </button>
            </form>

            <div class="pt-3 border-top text-center small text-body-secondary">
                <i class="bi bi-shield-lock me-1 text-purple"></i>Gunakan akun terdaftar dari Bagian Akademik (BAAIK) untuk mengakses layanan peminjaman ruangan.
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/app-ui.js') }}?v=2"></script>
</body>
</html>
