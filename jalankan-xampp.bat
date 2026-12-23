@echo off
title Setup & Jalankan SIM Peminjaman Ruang Lab dan Kelas (XAMPP)
echo ================================================================
echo   SIM PEMINJAMAN RUANG LAB ^& RUANG KELAS (LARAVEL + MYSQL XAMPP)
echo ================================================================
echo.
echo [1/3] Memastikan database MySQL 'sim_peminjaman_lab' tersedia di XAMPP (Port 3307)...
"C:\xampp\mysql\bin\mysql.exe" -h 127.0.0.1 -P 3307 -u root -e "CREATE DATABASE IF NOT EXISTS sim_peminjaman_lab CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
if %ERRORLEVEL% NEQ 0 (
    echo.
    echo [PERHATIAN] MySQL XAMPP belum menyala!
    echo Silakan buka XAMPP Control Panel lalu klik tombol START pada MySQL,
    echo kemudian jalankan kembali file jalankan-xampp.bat ini.
    pause
    exit /b 1
)

echo [2/3] Menjalankan migrasi tabel dan akun contoh ^(4 Role^)...
"C:\xampp\php\php.exe" artisan migrate --seed

echo.
echo [3/3] Menjalankan server lokal di http://127.0.0.1:8000 ...
echo Buka browser ke: http://127.0.0.1:8000
echo Tekan Ctrl+C untuk menghentikan server.
echo.
"C:\xampp\php\php.exe" artisan serve
