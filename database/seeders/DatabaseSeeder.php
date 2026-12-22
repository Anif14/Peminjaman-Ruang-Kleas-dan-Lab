<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\CourseSchedule;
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
        // 1. Akun Pengelola (Akademik & Sarpras)
        $akademik = User::updateOrCreate(
            ['username' => 'akademik'],
            [
                'name' => 'Staf Bagian Akademik',
                'email' => 'akademik@kampus.ac.id',
                'nidn_nip' => '198801102015041001',
                'role' => User::ROLE_AKADEMIK,
                'department' => 'Biro Administrasi Akademik',
                'phone' => '081234567801',
                'is_active' => true,
                'password' => Hash::make('password123'),
            ]
        );

        $sarpras = User::updateOrCreate(
            ['username' => 'sarpras'],
            [
                'name' => 'Admin Sarana & Prasarana',
                'email' => 'sarpras@kampus.ac.id',
                'nidn_nip' => '198605152014031002',
                'role' => User::ROLE_SARPRAS,
                'department' => 'Unit Sarana & Prasarana',
                'phone' => '081234567802',
                'is_active' => true,
                'password' => Hash::make('password123'),
            ]
        );

        // 2. Akun Peminjam (Mahasiswa pakai NIM, Dosen pakai NIDN/NIP)
        $mhs1 = User::updateOrCreate(
            ['username' => '230101001'],
            [
                'name' => 'Rizky Pratama',
                'email' => 'rizky.pratama@mhs.kampus.ac.id',
                'nim' => '230101001',
                'nidn_nip' => null,
                'role' => User::ROLE_MAHASISWA,
                'department' => 'Teknik Informatika',
                'phone' => '081311223344',
                'is_active' => true,
                'password' => Hash::make('password123'),
            ]
        );

        $mhs2 = User::updateOrCreate(
            ['username' => '230101002'],
            [
                'name' => 'Aulia Rahmawati',
                'email' => 'aulia.rahma@mhs.kampus.ac.id',
                'nim' => '230101002',
                'nidn_nip' => null,
                'role' => User::ROLE_MAHASISWA,
                'department' => 'Sistem Informasi',
                'phone' => '081355667788',
                'is_active' => true,
                'password' => Hash::make('password123'),
            ]
        );

        $dosen1 = User::updateOrCreate(
            ['username' => '0412088901'],
            [
                'name' => 'Dr. Budi Santoso, M.Kom.',
                'email' => 'budi.santoso@kampus.ac.id',
                'nim' => null,
                'nidn_nip' => '0412088901',
                'role' => User::ROLE_DOSEN,
                'department' => 'Teknik Informatika',
                'phone' => '081299887766',
                'is_active' => true,
                'password' => Hash::make('password123'),
            ]
        );

        // 3. Data Contoh Ruang Lab & Ruang Kelas (bisa disesuaikan Sarpras kapan saja)
        $roomsData = [
            [
                'code' => 'LAB-RPL',
                'name' => 'Laboratorium Rekayasa Perangkat Lunak',
                'type' => Room::TYPE_LAB,
                'building' => 'Gedung Teknologi Lt. 2',
                'capacity' => 40,
                'facilities' => '40 PC Workstation, Proyektor Smart, AC, LAN Gigabit',
                'description' => 'Digunakan untuk praktikum pemrograman web, mobile, dan rekayasa perangkat lunak.',
            ],
            [
                'code' => 'LAB-JAR',
                'name' => 'Laboratorium Jaringan & Keamanan Siber',
                'type' => Room::TYPE_LAB,
                'building' => 'Gedung Teknologi Lt. 2',
                'capacity' => 35,
                'facilities' => '35 PC, Router & Switch Cisco, Rack Server, Proyektor, AC',
                'description' => 'Laboratorium praktikum jaringan komputer dan sistem operasi.',
            ],
            [
                'code' => 'LAB-MM',
                'name' => 'Laboratorium Multimedia & Desain',
                'type' => Room::TYPE_LAB,
                'building' => 'Gedung Teknologi Lt. 3',
                'capacity' => 30,
                'facilities' => '30 PC Grafis, Pen Tablet, Smart TV 65 Inch, AC',
                'description' => 'Laboratorium pengolahan citra, UI/UX, dan animasi.',
            ],
            [
                'code' => 'KLS-A201',
                'name' => 'Ruang Kelas Teori A-201',
                'type' => Room::TYPE_KELAS,
                'building' => 'Gedung Akademik A Lt. 2',
                'capacity' => 45,
                'facilities' => 'LCD Proyektor, Whiteboard, Sound System, AC',
                'description' => 'Ruang perkuliahan reguler kapasitas menengah.',
            ],
            [
                'code' => 'KLS-A202',
                'name' => 'Ruang Kelas Teori A-202',
                'type' => Room::TYPE_KELAS,
                'building' => 'Gedung Akademik A Lt. 2',
                'capacity' => 45,
                'facilities' => 'LCD Proyektor, Whiteboard, AC',
                'description' => 'Ruang perkuliahan reguler dan diskusi kelompok.',
            ],
            [
                'code' => 'KLS-B101',
                'name' => 'Ruang Kelas Besar B-101',
                'type' => Room::TYPE_KELAS,
                'building' => 'Gedung Akademik B Lt. 1',
                'capacity' => 80,
                'facilities' => 'Dual Proyektor, Wireless Mic, Podium, AC Central',
                'description' => 'Ruang kuliah gabungan dan seminar akademik.',
            ],
        ];

        $rooms = [];
        foreach ($roomsData as $item) {
            $rooms[$item['code']] = Room::updateOrCreate(
                ['code' => $item['code']],
                array_merge($item, ['is_active' => true])
            );
        }

        // 4. Jadwal Perkuliahan Utama Contoh (diinput oleh Akademik, Senin-Jumat 08.00-17.00)
        $schedules = [
            ['room' => 'LAB-RPL', 'code' => 'IF501', 'name' => 'Pemrograman Web Lanjut', 'lecturer' => 'Dr. Budi Santoso, M.Kom.', 'group' => 'TI-5A', 'day' => 1, 'start' => '09:30:00', 'end' => '12:00:00'],
            ['room' => 'LAB-RPL', 'code' => 'IF304', 'name' => 'Basis Data Terapan', 'lecturer' => 'Siti Aminah, S.Kom., M.T.', 'group' => 'TI-3B', 'day' => 2, 'start' => '08:00:00', 'end' => '10:30:00'],
            ['room' => 'LAB-RPL', 'code' => 'IF508', 'name' => 'Pengujian Perangkat Lunak', 'lecturer' => 'Dr. Budi Santoso, M.Kom.', 'group' => 'TI-5B', 'day' => 4, 'start' => '13:00:00', 'end' => '15:30:00'],
            ['room' => 'LAB-JAR', 'code' => 'IF402', 'name' => 'Administrasi Jaringan', 'lecturer' => 'Hendra Wijaya, M.Kom.', 'group' => 'TI-4A', 'day' => 1, 'start' => '13:00:00', 'end' => '15:30:00'],
            ['room' => 'LAB-JAR', 'code' => 'IF602', 'name' => 'Keamanan Jaringan', 'lecturer' => 'Hendra Wijaya, M.Kom.', 'group' => 'TI-6A', 'day' => 3, 'start' => '09:20:00', 'end' => '11:50:00'],
            ['room' => 'LAB-MM', 'code' => 'SI405', 'name' => 'Desain Antarmuka Pengguna (UI/UX)', 'lecturer' => 'Nadia Putri, M.Ds.', 'group' => 'SI-4A', 'day' => 5, 'start' => '08:00:00', 'end' => '10:30:00'],
            ['room' => 'KLS-A201', 'code' => 'IF503', 'name' => 'Manajemen Proyek TI', 'lecturer' => 'Prof. Ahmad Fauzi, Ph.D.', 'group' => 'TI-5A', 'day' => 1, 'start' => '08:00:00', 'end' => '09:30:00'],
            ['room' => 'KLS-A201', 'code' => 'SI301', 'name' => 'Analisis Proses Bisnis', 'lecturer' => 'Rina Kartika, M.MSI.', 'group' => 'SI-3A', 'day' => 3, 'start' => '10:00:00', 'end' => '12:00:00'],
            ['room' => 'KLS-A202', 'code' => 'IF201', 'name' => 'Matematika Diskrit', 'lecturer' => 'Drs. Wahyu Hidayat, M.Si.', 'group' => 'TI-2A', 'day' => 2, 'start' => '13:00:00', 'end' => '15:00:00'],
            ['room' => 'KLS-B101', 'code' => 'KU101', 'name' => 'Etika Profesi Teknologi Informasi', 'lecturer' => 'Prof. Ahmad Fauzi, Ph.D.', 'group' => 'GAB-5', 'day' => 4, 'start' => '09:30:00', 'end' => '11:30:00'],
        ];

        foreach ($schedules as $sc) {
            CourseSchedule::updateOrCreate(
                [
                    'room_id' => $rooms[$sc['room']]->id,
                    'day_of_week' => $sc['day'],
                    'start_time' => $sc['start'],
                ],
                [
                    'course_code' => $sc['code'],
                    'course_name' => $sc['name'],
                    'lecturer_name' => $sc['lecturer'],
                    'class_group' => $sc['group'],
                    'end_time' => $sc['end'],
                    'semester_label' => 'Ganjil 2026/2027',
                    'created_by' => $akademik->id,
                ]
            );
        }

        // 5. Contoh Peminjaman (hari kerja terdekat) agar dashboard langsung informatif saat dibuka
        $nextMonday = Carbon::now()->startOfWeek(Carbon::MONDAY);
        if ($nextMonday->lt(Carbon::today())) {
            $sampleWorkday = Carbon::today()->isWeekend() ? Carbon::today()->next(Carbon::MONDAY) : Carbon::today();
        } else {
            $sampleWorkday = $nextMonday;
        }

        $nextWednesday = $sampleWorkday->copy()->startOfWeek(Carbon::MONDAY)->addDays(2);
        if ($nextWednesday->lt(Carbon::today())) {
            $nextWednesday->addWeek();
        }

        $booking1 = Booking::updateOrCreate(
            ['booking_code' => 'PMJ-202612-0001'],
            [
                'user_id' => $mhs1->id,
                'room_id' => $rooms['LAB-RPL']->id,
                'booking_date' => $sampleWorkday->toDateString(),
                'start_time' => '13:00:00',
                'end_time' => '15:30:00',
                'purpose' => 'Latihan Tim Lomba Gemastik Divisi Pengembangan Perangkat Lunak',
                'participants_count' => 12,
                'status' => Booking::STATUS_APPROVED,
                'status_note' => 'Disetujui, harap menjaga kebersihan laboratorium.',
                'verified_by' => $sarpras->id,
                'verified_at' => now(),
            ]
        );

        $booking2 = Booking::updateOrCreate(
            ['booking_code' => 'PMJ-202612-0002'],
            [
                'user_id' => $dosen1->id,
                'room_id' => $rooms['LAB-JAR']->id,
                'booking_date' => $nextWednesday->toDateString(),
                'start_time' => '08:00:00',
                'end_time' => '09:10:00',
                'purpose' => 'Kelas Pengganti & Briefing Riset Keamanan Jaringan',
                'participants_count' => 25,
                'status' => Booking::STATUS_PENDING,
                'next_course_warning' => 'Setelah peminjaman ini terdapat perkuliahan Keamanan Jaringan (TI-6A) pukul 09:20 - 11:50.',
            ]
        );

        UserNotification::firstOrCreate(
            [
                'user_id' => $sarpras->id,
                'title' => 'Pengajuan Peminjaman Baru (' . $booking2->booking_code . ')',
            ],
            [
                'message' => $dosen1->name . ' mengajukan peminjaman ' . $rooms['LAB-JAR']->name . ' untuk tanggal ' . $nextWednesday->format('d/m/Y') . ' (08:00 - 09:10).',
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
                'message' => 'Pengajuan peminjaman ' . $rooms['LAB-RPL']->name . ' telah disetujui oleh Sarpras. Anda sudah dapat mencetak bukti PDF.',
                'type' => 'success',
                'link' => '/peminjam/riwayat',
            ]
        );
    }
}
