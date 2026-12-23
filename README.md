# Sistem Informasi Peminjaman Ruang Lab & Ruang Kelas Terintegrasi

Aplikasi berbasis **Laravel 12 + MySQL (XAMPP) + Bootstrap 5 + DomPDF** untuk mengelola jadwal perkuliahan utama serta peminjaman **Ruang Laboratorium** dan **Ruang Kelas** secara terintegrasi.

## Cara Menjalankan di XAMPP (Ramah Pemula)

1. Buka **XAMPP Control Panel**, lalu klik **Start** pada **MySQL** (dan **Apache** bila ingin membuka phpMyAdmin).
2. Klik dua kali file **`jalankan-xampp.bat`** di dalam folder `peminjaman-lab`, **atau** jalankan perintah berikut di terminal dalam folder `peminjaman-lab`:
   ```powershell
   C:\xampp\mysql\bin\mysql.exe -h 127.0.0.1 -P 3307 -u root -e "CREATE DATABASE IF NOT EXISTS sim_peminjaman_lab;"
   php artisan migrate:fresh --seed
   php artisan serve
   ```
3. Buka browser dan akses: **`http://127.0.0.1:8000`** (otomatis mengarah ke Halaman Login).

## Daftar Akun Uji Coba (Seeder 4 Role)

| Role | Identitas Login | Kata Sandi | Antarmuka & Wewenang |
| :--- | :--- | :--- | :--- |
| **Bagian Akademik** | `akademik` | `password123` | Sidebar Kiri — Input Jadwal Perkuliahan Utama (Kelas & Lab), Buat Akun Mahasiswa (NIM) & Dosen (NIDN/NIP) |
| **Admin Sarpras** | `sarpras` | `password123` | Sidebar Kiri — CRUD Ruang Lab & Kelas, Approve/Reject Peminjaman (Pola A), Monitoring Ruang, Laporan PDF |
| **Mahasiswa** | `230101001` *(NIM)* | `password123` | Top Navbar — Kalender 1 Bulan (Senin–Jumat), Ajukan Pinjam + Alert Kuliah Berikutnya, Batal Langsung, Bukti PDF |
| **Dosen** | `0412088901` *(NIDN)* | `password123` | Top Navbar — Kalender 1 Bulan (Senin–Jumat), Ajukan Pinjam + Alert Kuliah Berikutnya, Batal Langsung, Bukti PDF |
