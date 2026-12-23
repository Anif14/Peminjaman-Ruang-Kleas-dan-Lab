<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use App\Models\UserNotification;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Pengelola (BAAIK / Bagian Akademik & Unit Sarpras STMIK AMIKOM Surakarta)
        User::updateOrCreate(
            ['username' => 'akademik'],
            [
                'name' => 'BAAIK (Bagian Akademik)',
                'email' => 'baaik@amikomsolo.ac.id',
                'nidn_nip' => '198801102015041001',
                'role' => User::ROLE_AKADEMIK,
                'department' => 'BAAIK STMIK AMIKOM Surakarta',
                'phone' => '081234567801',
                'is_active' => true,
                'password' => Hash::make('password123'),
            ]
        );

        $sarpras = User::updateOrCreate(
            ['username' => 'sarpras'],
            [
                'name' => 'Admin Sarana & Prasarana',
                'email' => 'sarpras@amikomsolo.ac.id',
                'nidn_nip' => '198605152014031002',
                'role' => User::ROLE_SARPRAS,
                'department' => 'Unit Sarpras STMIK AMIKOM Surakarta',
                'phone' => '081234567802',
                'is_active' => true,
                'password' => Hash::make('password123'),
            ]
        );

        // 2. Akun Peminjam (Mahasiswa menggunakan NIM, Dosen menggunakan NIDN/NIP)
        $mhs1 = User::updateOrCreate(
            ['username' => '230101001'],
            [
                'name' => 'Rizky Pratama',
                'email' => 'rizky.pratama@mhs.amikomsolo.ac.id',
                'nim' => '230101001',
                'nidn_nip' => null,
                'role' => User::ROLE_MAHASISWA,
                'department' => 'Informatika',
                'phone' => '081311223344',
                'is_active' => true,
                'password' => Hash::make('password123'),
            ]
        );

        User::updateOrCreate(
            ['username' => '230101002'],
            [
                'name' => 'Aulia Rahmawati',
                'email' => 'aulia.rahma@mhs.amikomsolo.ac.id',
                'nim' => '230101002',
                'nidn_nip' => null,
                'role' => User::ROLE_MAHASISWA,
                'department' => 'Informatika',
                'phone' => '081355667788',
                'is_active' => true,
                'password' => Hash::make('password123'),
            ]
        );

        $dosen1 = User::updateOrCreate(
            ['username' => '0412088901'],
            [
                'name' => 'FAJAR BUDI HARTONO, M.KOM.',
                'email' => 'fajar.budi@amikomsolo.ac.id',
                'nim' => null,
                'nidn_nip' => '0412088901',
                'role' => User::ROLE_DOSEN,
                'department' => 'STMIK AMIKOM Surakarta',
                'phone' => '081299887766',
                'is_active' => true,
                'password' => Hash::make('password123'),
            ]
        );

        User::updateOrCreate(
            ['username' => '0615048802'],
            [
                'name' => 'ROBI WARIYANTO ABDULLAH, M.KOM.',
                'email' => 'robi.wariyanto@amikomsolo.ac.id',
                'nim' => null,
                'nidn_nip' => '0615048802',
                'role' => User::ROLE_DOSEN,
                'department' => 'STMIK AMIKOM Surakarta',
                'phone' => '081299887755',
                'is_active' => true,
                'password' => Hash::make('password123'),
            ]
        );

        // 3. Jalankan Seeder Resmi 12 Ruangan + 206 Jadwal Kuliah STMIK AMIKOM Surakarta
        $this->call(AmikomScheduleSeeder::class);

        // 4. Contoh Peminjaman pada Slot Kosong Nyata di Jadwal STMIK AMIKOM Surakarta
        // Senin Sesi I (07.30 - 09.10): L.1.3.3 kosong, lalu pukul 09.20 - 11.00 ada kuliah Distributed Databases!
        $nextMonday = Carbon::today();
        while ($nextMonday->dayOfWeekIso !== 1) {
            $nextMonday->addDay();
        }

        $lab321 = Room::where('code', 'L.1.3.2-1')->first();
        $lab33 = Room::where('code', 'L.1.3.3')->first();

        if ($lab321 && $lab33) {
            $booking1 = Booking::updateOrCreate(
                ['booking_code' => 'PMJ-202612-0001'],
                [
                    'user_id' => $mhs1->id,
                    'room_id' => $lab321->id,
                    'booking_date' => $nextMonday->toDateString(),
                    'start_time' => '09:20:00',
                    'end_time' => '12:50:00',
                    'purpose' => 'Praktikum Mandiri & Persiapan Proyek UAS Pemrograman Web',
                    'participants_count' => 18,
                    'status' => Booking::STATUS_APPROVED,
                    'status_note' => 'Disetujui Sarpras, harap menjaga kebersihan Lab L.1.3.2-1.',
                    'verified_by' => $sarpras->id,
                    'verified_at' => now(),
                ]
            );

            $booking2 = Booking::updateOrCreate(
                ['booking_code' => 'PMJ-202612-0002'],
                [
                    'user_id' => $dosen1->id,
                    'room_id' => $lab33->id,
                    'booking_date' => $nextMonday->toDateString(),
                    'start_time' => '07:30:00',
                    'end_time' => '09:10:00',
                    'purpose' => 'Kelas Pengganti Praktikum Pemrograman Java',
                    'participants_count' => 30,
                    'status' => Booking::STATUS_PENDING,
                    'next_course_warning' => 'Pemberitahuan: Setelah waktu peminjaman Anda selesai (09:10), ruangan ini memiliki jadwal perkuliahan "Distributed Databases" (Kelas DD1 (VFG) — MIFTAHURROHMAT, M.KOM.) pada pukul 09:20 - 11:00. Harap selesaikan kegiatan tepat waktu.',
                ]
            );

            UserNotification::firstOrCreate(
                [
                    'user_id' => $sarpras->id,
                    'title' => 'Pengajuan Peminjaman Baru (' . $booking2->booking_code . ')',
                ],
                [
                    'message' => $dosen1->name . ' mengajukan peminjaman ' . $lab33->name . ' untuk tanggal ' . $nextMonday->format('d/m/Y') . ' (07:30 - 09:10).',
                    'type' => 'warning',
                    'link' => '/admin/bookings?status=pending',
                ]
            );

            UserNotification::firstOrCreate(
                [
                    'user_id' => $mhs1->id,
                    'title' => 'Peminjaman Disetujui (' . $booking1->booking_code . ')',
                ],
                [
                    'message' => 'Pengajuan peminjaman ' . $lab321->name . ' telah disetujui oleh Sarpras. Anda sudah dapat mencetak bukti PDF.',
                    'type' => 'success',
                    'link' => '/peminjam/riwayat',
                ]
            );
        }
    }
}
