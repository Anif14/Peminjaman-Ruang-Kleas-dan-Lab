<?php

use App\Http\Controllers\Admin\BookingApprovalController;
use App\Http\Controllers\Admin\CourseScheduleController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\UserAccountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Borrower\BookingController as BorrowerBookingController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReportPdfController;
use Illuminate\Support\Facades\Route;

// Halaman depan langsung mengarah ke halaman Login
Route::get('/', [AuthController::class, 'root'])->name('root');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    // Notifikasi Lonceng In-App & Endpoint Detail Kalender Harian
    Route::get('/notifications/{notification}/open', [NotificationController::class, 'open'])->name('notifications.open');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::get('/calendar/day-details', [CalendarController::class, 'dayDetailsJson'])->name('calendar.day-details');

    // Cetak & Unduh PDF Bukti Peminjaman (Peminjam pemilik atau Pengelola)
    Route::get('/bookings/{booking}/proof/pdf', [ReportPdfController::class, 'downloadBookingProofPdf'])->name('bookings.proof.pdf');
    Route::get('/bookings/{booking}/proof/print', [ReportPdfController::class, 'printBookingProof'])->name('bookings.proof.print');

    // =====================================================================
    // Area Dashboard Pengelola (Sidebar Kiri: Bagian Akademik & Bagian Sarpras)
    // =====================================================================
    Route::prefix('admin')->name('admin.')->middleware('role:akademik,sarpras')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/calendar', [CalendarController::class, 'adminCalendar'])->name('calendar');

        // Menu Khusus Bagian Akademik: Jadwal Perkuliahan Utama & Pembuatan Akun Mahasiswa/Dosen
        Route::middleware('role:akademik')->group(function () {
            Route::get('/schedules', [CourseScheduleController::class, 'index'])->name('schedules.index');
            Route::post('/schedules', [CourseScheduleController::class, 'store'])->name('schedules.store');
            Route::put('/schedules/{schedule}', [CourseScheduleController::class, 'update'])->name('schedules.update');
            Route::delete('/schedules/{schedule}', [CourseScheduleController::class, 'destroy'])->name('schedules.destroy');

            Route::get('/users', [UserAccountController::class, 'index'])->name('users.index');
            Route::post('/users', [UserAccountController::class, 'store'])->name('users.store');
            Route::put('/users/{user}', [UserAccountController::class, 'update'])->name('users.update');
            Route::delete('/users/{user}', [UserAccountController::class, 'destroy'])->name('users.destroy');
        });

        // Menu Khusus Bagian Sarpras: CRUD Ruangan, Approve/Reject/Batal Peminjaman (Pola A), & Laporan PDF
        Route::middleware('role:sarpras')->group(function () {
            Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');
            Route::post('/rooms', [RoomController::class, 'store'])->name('rooms.store');
            Route::put('/rooms/{room}', [RoomController::class, 'update'])->name('rooms.update');
            Route::delete('/rooms/{room}', [RoomController::class, 'destroy'])->name('rooms.destroy');

            Route::get('/bookings', [BookingApprovalController::class, 'index'])->name('bookings.index');
            Route::post('/bookings/{booking}/approve', [BookingApprovalController::class, 'approve'])->name('bookings.approve');
            Route::post('/bookings/{booking}/reject', [BookingApprovalController::class, 'reject'])->name('bookings.reject');
            Route::post('/bookings/{booking}/cancel', [BookingApprovalController::class, 'cancel'])->name('bookings.cancel');

            Route::get('/reports', [ReportPdfController::class, 'index'])->name('reports.index');
            Route::get('/reports/pdf', [ReportPdfController::class, 'exportReportPdf'])->name('reports.pdf');
            Route::get('/reports/print', [ReportPdfController::class, 'printReport'])->name('reports.print');
        });
    });

    // =====================================================================
    // Area Halaman Peminjam (Top Navbar: Mahasiswa & Dosen)
    // =====================================================================
    Route::prefix('peminjam')->name('borrower.')->middleware('role:mahasiswa,dosen')->group(function () {
        Route::get('/kalender', [CalendarController::class, 'borrowerCalendar'])->name('calendar');
        Route::get('/ajukan', [BorrowerBookingController::class, 'create'])->name('bookings.create');
        Route::get('/cek-slot', [BorrowerBookingController::class, 'checkSlot'])->name('bookings.check-slot');
        Route::post('/ajukan', [BorrowerBookingController::class, 'store'])->name('bookings.store');
        Route::get('/riwayat', [BorrowerBookingController::class, 'index'])->name('bookings.index');
        Route::post('/riwayat/{booking}/batal', [BorrowerBookingController::class, 'cancel'])->name('bookings.cancel');
    });
});
