# Sistem Informasi Peminjaman Ruang Lab & Ruang Kelas Terintegrasi

Aplikasi berbasis **Laravel 12**, **MySQL (XAMPP)**, **Bootstrap 5**, dan **DomPDF** untuk mengelola jadwal perkuliahan utama serta peminjaman **Ruang Laboratorium** dan **Ruang Kelas** secara terintegrasi.

## Fitur Utama

- **Integrasi Jadwal Perkuliahan Utama:** Mencegah bentrok jadwal otomatis pada jam operasional **Senin – Jumat (07.30 – 17.00 WIB)** dan memberikan peringatan otomatis apabila terdapat perkuliahan pada sesi berikutnya.
- **Manajemen 4 Role Terpisah:** Bagian Akademik, Admin Sarpras, Mahasiswa (login dengan NIM), dan Dosen (login dengan NIDN/NIP).
- **Kalender Ketersediaan 1 Bulan:** Pemantauan pemakaian 12 ruangan resmi (7 Ruang Kelas & 5 Ruang Laboratorium) beserta detail jadwal harian.
- **Cetak Bukti & Laporan PDF:** Unduh/cetak bukti persetujuan peminjaman ruang serta rekap laporan peminjaman berformat PDF.

---

## Prasyarat Sistem

- **PHP** >= 8.2 (sudah termasuk dalam XAMPP terbaru)
- **Composer**
- **XAMPP** (menggunakan **MySQL / MariaDB** pada port **`3307`**)

---

## Cara Instalasi

1. Buka terminal (PowerShell / Command Prompt) dan masuk ke folder proyek:
   ```powershell
   cd peminjaman-lab
   ```

2. Instal dependensi Laravel melalui Composer *(lewati langkah ini jika folder `vendor` sudah ada)*:
   ```powershell
   composer install
   ```

3. Siapkan file konfigurasi `.env` *(lewati langkah ini jika file `.env` sudah ada)*:
   ```powershell
   copy .env.example .env
   php artisan key:generate
   ```

4. Pastikan pengaturan koneksi database MySQL di dalam file **`.env`** sudah sesuai:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3307
   DB_DATABASE=sim_peminjaman_lab
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   > **Catatan:** Apabila MySQL XAMPP di komputer lain menggunakan port standar, sesuaikan `DB_PORT=3306`.

---

## Penyiapan Database MySQL (`sim_peminjaman_lab`)

Nyalakan **MySQL** (serta **Apache** jika menggunakan phpMyAdmin) melalui **XAMPP Control Panel**, lalu pilih **salah satu** dari dua cara berikut:

### Cara 1: Import File `.sql` via phpMyAdmin (Praktis)

1. Buka browser dan akses **`http://localhost/phpmyadmin`**.
2. Klik menu **Import** pada panel atas *(file SQL sudah dilengkapi perintah pembuatan database `sim_peminjaman_lab` otomatis)*, atau buat terlebih dahulu database bernama **`sim_peminjaman_lab`** lalu buka tab **Import**.
3. Klik **Choose File / Browse**, pilih file **`database/sim_peminjaman_lab.sql`** di dalam folder proyek ini.
4. Klik tombol **Import / Go** di bagian bawah dan tunggu hingga proses selesai.

### Cara 2: Migrasi & Seeder Otomatis via Terminal Laravel

1. Buat database kosong `sim_peminjaman_lab` di MySQL XAMPP (port `3307`):
   ```powershell
   C:\xampp\mysql\bin\mysql.exe -h 127.0.0.1 -P 3307 -u root -e "CREATE DATABASE IF NOT EXISTS sim_peminjaman_lab CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   ```
2. Jalankan migrasi tabel beserta pengisian data awal (akun 4 role, 12 ruangan, dan 206 jadwal kuliah):
   ```powershell
   php artisan migrate:fresh --seed
   ```

---

## Cara Menjalankan Aplikasi

1. Buka **XAMPP Control Panel** dan pastikan modul **MySQL** sudah berstatus **Running** (**Start**).
2. Jalankan server lokal Laravel melalui terminal di folder proyek:
   ```powershell
   php artisan serve
   ```
3. Buka browser dan akses:
   ```text
   http://127.0.0.1:8000
   ```
   *(Halaman utama otomatis mengarahkan ke halaman Login).*
4. Untuk menghentikan server, tekan **`Ctrl + C`** pada terminal.

---

## Daftar Akun Uji Coba (4 Role)

| Role | Identitas Login | Kata Sandi | Antarmuka & Wewenang |
| :--- | :--- | :--- | :--- |
| **Bagian Akademik** | `akademik` | `password123` | Sidebar Kiri — Kelola Jadwal Perkuliahan Utama (Kelas & Lab), Kelola Akun Mahasiswa (NIM) & Dosen (NIDN/NIP) |
| **Admin Sarpras** | `sarpras` | `password123` | Sidebar Kiri — CRUD Ruang Lab & Kelas, Persetujuan/Penolakan Peminjaman, Monitoring Ruang, Laporan PDF |
| **Mahasiswa** | `230101001` *(NIM)* | `password123` | Top Navbar — Kalender 1 Bulan (Senin–Jumat), Ajukan Pinjam + Peringatan Kuliah Berikutnya, Pembatalan, Bukti PDF |
| **Dosen** | `0412088901` *(NIDN)* | `password123` | Top Navbar — Kalender 1 Bulan (Senin–Jumat), Ajukan Pinjam + Peringatan Kuliah Berikutnya, Pembatalan, Bukti PDF |
