<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akses Ditolak (403) — SIM Peminjaman Ruang</title>
    <script>
        (function () {
            var t = localStorage.getItem('sim_ruang_theme') || 'light';
            document.documentElement.setAttribute('data-bs-theme', t);
        })();
    </script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/academic-purple.css') }}" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 p-3">
    <div class="card-academic p-4 p-md-5 text-center" style="max-width: 480px;">
        <div class="display-4 text-purple fw-bold mb-2">403</div>
        <h1 class="h5 fw-bold mb-2">Akses Tidak Diizinkan</h1>
        <p class="text-body-secondary small mb-4">
            {{ $exception->getMessage() ?: 'Role akun Anda tidak memiliki izin untuk mengakses halaman tersebut.' }}
        </p>
        <a href="{{ url('/') }}" class="btn btn-purple">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Halaman Utama Role Saya
        </a>
    </div>
</body>
</html>
