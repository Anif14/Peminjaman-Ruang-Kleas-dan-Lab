<?php

namespace Database\Seeders;

use App\Models\CourseSchedule;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;

class AmikomScheduleSeeder extends Seeder
{
    public const S1 = ['07:30:00', '09:10:00'];
    public const S2 = ['09:20:00', '11:00:00'];
    public const S3 = ['11:10:00', '12:50:00'];
    public const S4 = ['13:00:00', '14:40:00'];
    public const S5 = ['14:50:00', '16:30:00'];

    public function run(): void
    {
        $akademikId = User::where('role', User::ROLE_AKADEMIK)->value('id');

        // 1. Master 12 Ruangan Resmi STMIK AMIKOM Surakarta (7 Ruang Kelas + 5 Ruang Lab)
        $roomsData = [
            [
                'code' => 'R.1.2.1',
                'name' => 'Ruang Kelas R.1.2.1',
                'type' => Room::TYPE_KELAS,
                'building' => 'Gedung 1 Lantai 2',
                'capacity' => 45,
                'facilities' => 'LCD Proyektor, Whiteboard, Sound System, AC',
                'description' => 'Ruang perkuliahan teori lantai 2.',
            ],
            [
                'code' => 'R.1.2.2',
                'name' => 'Ruang Kelas R.1.2.2',
                'type' => Room::TYPE_KELAS,
                'building' => 'Gedung 1 Lantai 2',
                'capacity' => 45,
                'facilities' => 'LCD Proyektor, Whiteboard, Sound System, AC',
                'description' => 'Ruang perkuliahan teori lantai 2.',
            ],
            [
                'code' => 'R.1.4.3',
                'name' => 'Ruang Kelas R.1.4.3',
                'type' => Room::TYPE_KELAS,
                'building' => 'Gedung 1 Lantai 4',
                'capacity' => 45,
                'facilities' => 'LCD Proyektor, Whiteboard, AC',
                'description' => 'Ruang perkuliahan teori lantai 4.',
            ],
            [
                'code' => 'R.1.4.4',
                'name' => 'Ruang Kelas R.1.4.4',
                'type' => Room::TYPE_KELAS,
                'building' => 'Gedung 1 Lantai 4',
                'capacity' => 45,
                'facilities' => 'LCD Proyektor, Whiteboard, AC',
                'description' => 'Ruang perkuliahan teori lantai 4.',
            ],
            [
                'code' => 'R.1.4.5',
                'name' => 'Ruang Kelas R.1.4.5',
                'type' => Room::TYPE_KELAS,
                'building' => 'Gedung 1 Lantai 4',
                'capacity' => 45,
                'facilities' => 'LCD Proyektor, Whiteboard, AC',
                'description' => 'Ruang perkuliahan teori lantai 4.',
            ],
            [
                'code' => 'R.1.4.6',
                'name' => 'Ruang Kelas R.1.4.6',
                'type' => Room::TYPE_KELAS,
                'building' => 'Gedung 1 Lantai 4',
                'capacity' => 45,
                'facilities' => 'LCD Proyektor, Whiteboard, AC',
                'description' => 'Ruang perkuliahan teori lantai 4.',
            ],
            [
                'code' => 'R.S.C',
                'name' => 'Ruang SmartClass (R.S.C)',
                'type' => Room::TYPE_KELAS,
                'building' => 'Gedung Utama',
                'capacity' => 50,
                'facilities' => 'Interactive SmartBoard, Proyektor HD, Audio Conference, AC',
                'description' => 'Ruang SmartClass STMIK AMIKOM Surakarta untuk perkuliahan interaktif.',
            ],
            [
                'code' => 'L.1.3.1',
                'name' => 'Laboratorium Komputer L.1.3.1',
                'type' => Room::TYPE_LAB,
                'building' => 'Gedung 1 Lantai 3',
                'capacity' => 36,
                'facilities' => 'PC Praktikum Pemrograman, Proyektor, LAN, AC',
                'description' => 'Laboratorium praktikum pemrograman web, Java, dan basis data.',
            ],
            [
                'code' => 'L.1.3.2-1',
                'name' => 'Laboratorium Komputer L.1.3.2-1',
                'type' => Room::TYPE_LAB,
                'building' => 'Gedung 1 Lantai 3',
                'capacity' => 32,
                'facilities' => 'PC Praktikum, Proyektor, LAN, AC',
                'description' => 'Laboratorium komputer praktikum mandiri dan perkuliahan.',
            ],
            [
                'code' => 'L.1.3.2.2',
                'name' => 'Laboratorium Jaringan (L.1.3.2.2)',
                'type' => Room::TYPE_LAB,
                'building' => 'Gedung 1 Lantai 3',
                'capacity' => 28,
                'facilities' => 'PC Praktikum Jaringan, Perangkat Jaringan & Forensik, Proyektor, AC',
                'description' => 'Lab Jaringan & Digital Forensics (kapasitas komputer terbatas sesuai catatan akademik).',
            ],
            [
                'code' => 'L.1.3.3',
                'name' => 'Laboratorium Komputer L.1.3.3',
                'type' => Room::TYPE_LAB,
                'building' => 'Gedung 1 Lantai 3',
                'capacity' => 36,
                'facilities' => 'PC Praktikum, Proyektor, LAN, AC',
                'description' => 'Laboratorium praktikum sistem operasi, cloud computing, dan mobile.',
            ],
            [
                'code' => 'L.1.3.4',
                'name' => 'Laboratorium Multimedia (L.1.3.4)',
                'type' => Room::TYPE_LAB,
                'building' => 'Gedung 1 Lantai 3',
                'capacity' => 28,
                'facilities' => 'PC Grafis & Animasi 3D, Proyektor, AC',
                'description' => 'Lab Multimedia, Visualisasi 3D, & Animasi (kapasitas komputer terbatas sesuai catatan akademik).',
            ],
        ];

        $rooms = [];
        foreach ($roomsData as $item) {
            $rooms[$item['code']] = Room::updateOrCreate(
                ['code' => $item['code']],
                array_merge($item, ['is_active' => true])
            );
        }

        // Format: [day_of_week, slot_array, room_code, class_group, course_name, lecturer_name]
        $entries = [
            // =================================================================
            // HARI 1: SENIN (49 Sesi)
            // =================================================================
            // Jam Ke-I (07.30 - 09.10)
            [1, self::S1, 'R.1.2.1', 'VII.I', 'Pemodelan dan Simulasi', 'DEWI OKTAFIANI, M.KOM.'],
            [1, self::S1, 'R.1.2.2', 'VII.H', 'Metodologi Penelitian Bidang IT', 'INA SHOLIHAH WIDIATI, M.KOM.'],
            [1, self::S1, 'R.1.4.3', 'III.H', 'Pemrograman Java', 'FAJAR BUDI HARTONO, M.KOM.'],
            [1, self::S1, 'R.1.4.4', 'DD1 (VFG)', 'Distributed Databases', 'MIFTAHURROHMAT, M.KOM.'],
            [1, self::S1, 'R.S.C', 'VII.G', 'Teknik Pengujian Sistem Informasi', 'RIYAN ABDUL AZIZ, M.KOM.'],
            [1, self::S1, 'L.1.3.1', 'III.F', 'Desain Web', 'ROBI WARIYANTO ABDULLAH, M.KOM.'],
            [1, self::S1, 'L.1.3.2.2', 'I.F', 'Dasar Jaringan Komputer', 'LILIK SUGIARTO, M.KOM.'],
            [1, self::S1, 'L.1.3.4', '3D', 'Visualisasi 3D Interaktif', 'TOMMY DWI PUTRA, M.KOM.'],

            // Jam Ke-II (09.20 - 11.00)
            [1, self::S2, 'R.1.2.1', 'V.H', 'Data Processing for IT', 'RAJNAPARAMITHA KUSUMASTUTI, M.KOM.'],
            [1, self::S2, 'R.1.2.2', 'VII.G', 'Metodologi Penelitian Bidang IT', 'INA SHOLIHAH WIDIATI, M.KOM.'],
            [1, self::S2, 'R.1.4.3', 'III.F', 'Pemrograman Java', 'FAJAR BUDI HARTONO, M.KOM.'],
            [1, self::S2, 'R.1.4.4', 'VII.I', 'Interaksi Manusia dan Komputer', 'SYAMS KURNIAWAN HIDAYAT, M.KOM.'],
            [1, self::S2, 'R.1.4.6', 'PBW', 'Pengembangan Berbasis Web', 'ROBI WARIYANTO ABDULLAH, M.KOM.'],
            [1, self::S2, 'R.S.C', 'VII.H', 'Teknik Pengujian Sistem Informasi', 'RIYAN ABDUL AZIZ, M.KOM.'],
            [1, self::S2, 'L.1.3.1', 'V.B', 'Pemrograman Client Server', 'SITI RIHASTUTI, M.KOM.'],
            [1, self::S2, 'L.1.3.2.2', 'I.F', 'Dasar Jaringan Komputer', 'LILIK SUGIARTO, M.KOM.'],
            [1, self::S2, 'L.1.3.3', 'DD1 (VFG)', 'Distributed Databases', 'MIFTAHURROHMAT, M.KOM.'],
            [1, self::S2, 'L.1.3.4', '3D', 'Visualisasi 3D Interaktif', 'TOMMY DWI PUTRA, M.KOM.'],

            // Jam Ke-III (11.10 - 12.50)
            [1, self::S3, 'R.1.2.1', 'V.G', 'Data Processing for IT', 'RAJNAPARAMITHA KUSUMASTUTI, M.KOM.'],
            [1, self::S3, 'R.1.2.2', 'VII.F', 'Metodologi Penelitian Bidang IT', 'INA SHOLIHAH WIDIATI, M.KOM.'],
            [1, self::S3, 'R.1.4.3', 'V.B', 'Kewirausahaan', 'EKO HARIADI, M.KOM.'],
            [1, self::S3, 'R.1.4.4', 'VII.G', 'Interaksi Manusia dan Komputer', 'SYAMS KURNIAWAN HIDAYAT, M.KOM.'],
            [1, self::S3, 'R.1.4.5', 'III.B', 'Perancangan Basis Data', 'SITI RIHASTUTI, M.KOM.'],
            [1, self::S3, 'R.1.4.6', 'DD2 (VH)', 'Distributed Databases', 'MIFTAHURROHMAT, M.KOM.'],
            [1, self::S3, 'R.S.C', 'VII.I', 'Teknik Pengujian Sistem Informasi', 'RIYAN ABDUL AZIZ, M.KOM.'],
            [1, self::S3, 'L.1.3.1', 'III.F', 'Pemrograman Java', 'FAJAR BUDI HARTONO, M.KOM.'],
            [1, self::S3, 'L.1.3.2.2', 'V.F', 'Digital Forensics', 'INDRAWAN ADI SAPUTRO, M.KOM.'],
            [1, self::S3, 'L.1.3.3', 'PBW', 'Pengembangan Berbasis Web', 'ROBI WARIYANTO ABDULLAH, M.KOM.'],
            [1, self::S3, 'L.1.3.4', 'III.J', 'Teknologi Visualisasi Lanjut', 'TOMMY DWI PUTRA, M.KOM.'],

            // Jam Ke-IV (13.00 - 14.40)
            [1, self::S4, 'R.1.2.1', 'V.F', 'Data Processing for IT', 'RAJNAPARAMITHA KUSUMASTUTI, M.KOM.'],
            [1, self::S4, 'R.1.2.2', 'VII.I', 'Metodologi Penelitian Bidang IT', 'INA SHOLIHAH WIDIATI, M.KOM.'],
            [1, self::S4, 'R.1.4.3', 'III.G', 'Pemrograman Java', 'FAJAR BUDI HARTONO, M.KOM.'],
            [1, self::S4, 'R.1.4.4', 'VII.H', 'Interaksi Manusia dan Komputer', 'SYAMS KURNIAWAN HIDAYAT, M.KOM.'],
            [1, self::S4, 'R.1.4.5', 'EC', 'Proyek E_Commerce', 'EKO HARIADI, M.KOM.'],
            [1, self::S4, 'R.1.4.6', 'VII.G', 'Pemodelan dan Simulasi', 'DEWI OKTAFIANI, M.KOM.'],
            [1, self::S4, 'R.S.C', 'VII.F', 'Teknik Pengujian Sistem Informasi', 'RIYAN ABDUL AZIZ, M.KOM.'],
            [1, self::S4, 'L.1.3.1', 'III.B', 'Perancangan Basis Data', 'SITI RIHASTUTI, M.KOM.'],
            [1, self::S4, 'L.1.3.2.2', 'V.G', 'Digital Forensics', 'INDRAWAN ADI SAPUTRO, M.KOM.'],
            [1, self::S4, 'L.1.3.3', 'DD2 (VH)', 'Distributed Databases', 'MIFTAHURROHMAT, M.KOM.'],
            [1, self::S4, 'L.1.3.4', 'III.J', 'Teknologi Visualisasi Lanjut', 'TOMMY DWI PUTRA, M.KOM.'],

            // Jam Ke-V (14.50 - 16.30)
            [1, self::S5, 'R.1.2.1', 'PAB', 'Pengembangan Aplikasi Mobile', 'ROBI WARIYANTO ABDULLAH, M.KOM.'],
            [1, self::S5, 'R.1.2.2', 'III.J', 'Dasar-Dasar Integrasi Sistem', 'MIFTAHURROHMAT, M.KOM.'],
            [1, self::S5, 'R.1.4.3', 'V.F', 'Rekayasa Perangkat Lunak', 'LILIK SUGIARTO, M.KOM.'],
            [1, self::S5, 'R.1.4.4', 'VII.F', 'Interaksi Manusia dan Komputer', 'SYAMS KURNIAWAN HIDAYAT, M.KOM.'],
            [1, self::S5, 'R.1.4.5', 'III.B', 'Sistem Informasi Manajemen', 'SITI RIHASTUTI, M.KOM.'],
            [1, self::S5, 'R.1.4.6', 'VII.H', 'Pemodelan dan Simulasi', 'DEWI OKTAFIANI, M.KOM.'],
            [1, self::S5, 'L.1.3.1', 'III.G', 'Pemrograman Java', 'FAJAR BUDI HARTONO, M.KOM.'],
            [1, self::S5, 'L.1.3.2.2', 'V.H', 'Digital Forensics', 'INDRAWAN ADI SAPUTRO, M.KOM.'],
            [1, self::S5, 'L.1.3.3', 'EC', 'Proyek E_Commerce', 'EKO HARIADI, M.KOM.'],

            // =================================================================
            // HARI 2: SELASA (44 Sesi)
            // =================================================================
            // Jam Ke-I (07.30 - 09.10)
            [2, self::S1, 'R.1.2.1', 'III.F', 'UX Design', 'INA SHOLIHAH WIDIATI, M.KOM.'],
            [2, self::S1, 'R.1.2.2', 'VII.F', 'Pemodelan dan Simulasi', 'DEWI OKTAFIANI, M.KOM.'],
            [2, self::S1, 'R.1.4.3', 'I.B', 'Paket Program Niaga', 'AFNAN ROSYIDI, ST, M.KOM.'],
            [2, self::S1, 'R.1.4.4', 'V.H', 'Rekayasa Perangkat Lunak', 'LILIK SUGIARTO, M.KOM.'],
            [2, self::S1, 'L.1.3.1', 'III.H', 'Pemrograman Java', 'FAJAR BUDI HARTONO, M.KOM.'],
            [2, self::S1, 'L.1.3.3', 'PAB', 'Pengembangan Aplikasi Mobile', 'ROBI WARIYANTO ABDULLAH, M.KOM.'],
            [2, self::S1, 'L.1.3.4', 'PVL', 'Pemodelan Visual Lanjut', 'TOMMY DWI PUTRA, M.KOM.'],

            // Jam Ke-II (09.20 - 11.00)
            [2, self::S2, 'R.1.2.1', 'III.G', 'Kepemimpinan dan Etika Profesi', 'WIDIYANTO HADI, M.KOM.'],
            [2, self::S2, 'R.1.2.2', 'I.F', 'Rangkaian Elektronika', 'MOCH. HARI PURWIDIANTORO, ST, MM, M.KOM.'],
            [2, self::S2, 'R.1.4.3', 'V.G', 'Pengembangan Aplikasi Berbasis Web', 'FAJAR BUDI HARTONO, M.KOM.'],
            [2, self::S2, 'R.1.4.4', 'III.B', 'Statistik', 'DIYAH ROSNA YUSTANTI TOIN, SE, AKT, M.AK.'],
            [2, self::S2, 'R.1.4.5', 'VII.H', 'Pendidikan Bahasa Indonesia', 'MUSTAFIAH NUR PRATIWI, M.PD.'],
            [2, self::S2, 'R.1.4.6', 'III.H', 'Probabilitas dan Statistik', 'NINA DEWI LASHWATY, SE, M.SI.'],
            [2, self::S2, 'R.S.C', 'I.G', 'Algoritma Pemrograman', 'SRI WIDIYANTI, M.KOM.'],
            [2, self::S2, 'L.1.3.1', 'III.F', 'UX Design', 'INA SHOLIHAH WIDIATI, M.KOM.'],
            [2, self::S2, 'L.1.3.3', 'V.F', 'Data Processing for IT', 'RAJNAPARAMITHA KUSUMASTUTI, M.KOM.'],
            [2, self::S2, 'L.1.3.4', 'PVL', 'Pemodelan Visual Lanjut', 'TOMMY DWI PUTRA, M.KOM.'],

            // Jam Ke-III (11.10 - 12.50)
            [2, self::S3, 'R.1.2.1', 'III.F', 'Kepemimpinan dan Etika Profesi', 'WIDIYANTO HADI, M.KOM.'],
            [2, self::S3, 'R.1.2.2', 'I.G', 'Rangkaian Elektronika', 'MOCH. HARI PURWIDIANTORO, ST, MM, M.KOM.'],
            [2, self::S3, 'R.1.4.3', 'V.J', 'E-commerce', 'RAJNAPARAMITHA KUSUMASTUTI, M.KOM.'],
            [2, self::S3, 'R.1.4.4', 'I.B', 'Pengantar Ekonomi', 'DIYAH ROSNA YUSTANTI TOIN, SE, AKT, M.AK.'],
            [2, self::S3, 'R.1.4.5', 'VII.I', 'Pendidikan Bahasa Indonesia', 'MUSTAFIAH NUR PRATIWI, M.PD.'],
            [2, self::S3, 'R.1.4.6', 'III.G', 'Probabilitas dan Statistik', 'NINA DEWI LASHWATY, SE, M.SI.'],
            [2, self::S3, 'R.S.C', 'I.F', 'Algoritma Pemrograman', 'SRI WIDIYANTI, M.KOM.'],
            [2, self::S3, 'L.1.3.1', 'V.G', 'Pengembangan Aplikasi Berbasis Web', 'FAJAR BUDI HARTONO, M.KOM.'],
            [2, self::S3, 'L.1.3.3', 'III.J', 'Pemrograman Berorientasi Objek', 'DEWI OKTAFIANI, M.KOM.'],
            [2, self::S3, 'L.1.3.4', 'III.H', 'Pengantar Desain Animasi', 'RIYAN ABDUL AZIZ, M.KOM.'],

            // Jam Ke-IV (13.00 - 14.40)
            [2, self::S4, 'R.1.2.1', 'V.K', 'E-commerce', 'RAJNAPARAMITHA KUSUMASTUTI, M.KOM.'],
            [2, self::S4, 'R.1.2.2', 'I.B', 'Logika Algoritma', 'SITI RIHASTUTI, M.KOM.'],
            [2, self::S4, 'R.1.4.3', 'III.J', 'Pemrograman Berorientasi Objek', 'DEWI OKTAFIANI, M.KOM.'],
            [2, self::S4, 'R.1.4.4', 'VII.H', 'Keamanan dan Keselamatan Kerja (K3)', 'INDRAWAN ADI SAPUTRO, M.KOM.'],
            [2, self::S4, 'R.1.4.5', 'VII.I', 'Teknik Pengujian Sistem Informasi', 'RIYAN ABDUL AZIZ, M.KOM.'],
            [2, self::S4, 'R.S.C', 'III.H', 'UX Design', 'SRI WIDIYANTI, M.KOM.'],
            [2, self::S4, 'R.1.4.6', 'III.F', 'Probabilitas dan Statistik', 'NINA DEWI LASHWATY, SE, M.SI.'],
            [2, self::S4, 'L.1.3.1', 'V.H', 'Pengembangan Aplikasi Berbasis Web', 'FAJAR BUDI HARTONO, M.KOM.'],
            [2, self::S4, 'L.1.3.2.2', 'I.G', 'Dasar Jaringan Komputer', 'LILIK SUGIARTO, M.KOM.'],
            [2, self::S4, 'L.1.3.3', 'III.B', 'Pemrograman Web Lanjut', 'ROBI WARIYANTO ABDULLAH, M.KOM.'],

            // Jam Ke-V (14.50 - 16.30)
            [2, self::S5, 'R.1.2.1', 'III.G', 'UX Design', 'SRI WIDIYANTI, M.KOM.'],
            [2, self::S5, 'R.1.2.2', 'V.H', 'Pengembangan Aplikasi Berbasis Web', 'FAJAR BUDI HARTONO, M.KOM.'],
            [2, self::S5, 'R.1.4.4', 'VII.I', 'Keamanan dan Keselamatan Kerja (K3)', 'INDRAWAN ADI SAPUTRO, M.KOM.'],
            [2, self::S5, 'R.1.4.5', 'III.H', 'Desain Web', 'ROBI WARIYANTO ABDULLAH, M.KOM.'],
            [2, self::S5, 'L.1.3.1', 'I.B', 'Logika Algoritma', 'SITI RIHASTUTI, M.KOM.'],
            [2, self::S5, 'L.1.3.2.2', 'I.G', 'Dasar Jaringan Komputer', 'LILIK SUGIARTO, M.KOM.'],
            [2, self::S5, 'L.1.3.4', 'III.F', 'Pengantar Desain Animasi', 'RIYAN ABDUL AZIZ, M.KOM.'],

            // =================================================================
            // HARI 3: RABU (46 Sesi)
            // =================================================================
            // Jam Ke-I (07.30 - 09.10)
            [3, self::S1, 'R.1.2.1', 'VII.G', 'Pendidikan Bahasa Indonesia', 'NURHIDAYANTO, M.PD.'],
            [3, self::S1, 'R.1.2.2', 'I.B', 'Pengenalan Teknologi Informasi', 'AFNAN ROSYIDI, ST, M.KOM.'],
            [3, self::S1, 'R.1.4.3', 'I.J', 'Matematika Diskrit', 'MIFTAHURROHMAT, M.KOM.'],
            [3, self::S1, 'R.1.4.4', 'V.G', 'Rekayasa Perangkat Lunak', 'LILIK SUGIARTO, M.KOM.'],
            [3, self::S1, 'R.1.4.5', 'VII.F', 'Teknik Pengujian Sistem Informasi', 'RIYAN ABDUL AZIZ, M.KOM.'],
            [3, self::S1, 'L.1.3.1', 'V.F', 'Pengembangan Aplikasi Berbasis Web', 'FAJAR BUDI HARTONO, M.KOM.'],
            [3, self::S1, 'L.1.3.3', 'I.F', 'Praktikum Sistem Operasi', 'TOMMY DWI PUTRA, M.KOM.'],

            // Jam Ke-II (09.20 - 11.00)
            [3, self::S2, 'R.1.2.1', 'III.H', 'Kepemimpinan dan Etika Profesi', 'WIDIYANTO HADI, M.KOM.'],
            [3, self::S2, 'R.1.2.2', 'I.F', 'Rangkaian Elektronika', 'MOCH. HARI PURWIDIANTORO, ST, MM, M.KOM.'],
            [3, self::S2, 'R.1.4.3', 'V.J', 'Cloud Computing', 'MIFTAHURROHMAT, M.KOM.'],
            [3, self::S2, 'R.1.4.4', 'VII.F', 'Kewirausahaan', 'DIYAH ROSNA YUSTANTI TOIN, SE, AKT, M.AK.'],
            [3, self::S2, 'R.1.4.5', 'V.F', 'Pengembangan Aplikasi Berbasis Web', 'FAJAR BUDI HARTONO, M.KOM.'],
            [3, self::S2, 'R.1.4.6', 'I.B', 'Dasar Akuntansi', 'NINA DEWI LASHWATY, SE, M.SI.'],
            [3, self::S2, 'L.1.3.1', 'I.G', 'Algoritma Pemrograman', 'SRI WIDIYANTI, M.KOM.'],
            [3, self::S2, 'L.1.3.2.2', 'V.K', 'Cyber Security', 'INDRAWAN ADI SAPUTRO, M.KOM.'],
            [3, self::S2, 'L.1.3.3', 'V.G', 'Data Processing for IT', 'RAJNAPARAMITHA KUSUMASTUTI, M.KOM.'],
            [3, self::S2, 'L.1.3.4', 'PM', 'Proyek Multimedia', 'ANIP MONIVA, M.KOM.'],

            // Jam Ke-III (11.10 - 12.50)
            [3, self::S3, 'R.1.2.1', 'III.F', 'Sistem Informasi Manajemen', 'WIDIYANTO HADI, M.KOM.'],
            [3, self::S3, 'R.1.2.2', 'I.G', 'Rangkaian Elektronika', 'MOCH. HARI PURWIDIANTORO, ST, MM, M.KOM.'],
            [3, self::S3, 'R.1.4.3', 'I.J', 'Interaksi Manusia dan Komputer', 'DEWI OKTAFIANI, M.KOM.'],
            [3, self::S3, 'R.1.4.4', 'VII.G', 'Kewirausahaan', 'DIYAH ROSNA YUSTANTI TOIN, SE, AKT, M.AK.'],
            [3, self::S3, 'R.1.4.5', 'V.F', 'Mobile Programming', 'SYAMS KURNIAWAN HIDAYAT, M.KOM.'],
            [3, self::S3, 'R.1.4.6', 'I.B', 'Dasar Akuntansi', 'NINA DEWI LASHWATY, SE, M.SI.'],
            [3, self::S3, 'R.S.C', 'V.K', 'Manajemen Proyek TI', 'RAJNAPARAMITHA KUSUMASTUTI, M.KOM.'],
            [3, self::S3, 'L.1.3.1', 'III.B', 'Struktur Data', 'SITI RIHASTUTI, M.KOM.'],
            [3, self::S3, 'L.1.3.3', 'V.J', 'Cloud Computing', 'MIFTAHURROHMAT, M.KOM.'],
            [3, self::S3, 'L.1.3.4', 'PM', 'Proyek Multimedia', 'ANIP MONIVA, M.KOM.'],

            // Jam Ke-IV (13.00 - 14.40)
            [3, self::S4, 'R.1.2.1', 'I.B', 'Manajemen Umum', 'M. NUR JUNIADI, MM.'],
            [3, self::S4, 'R.1.2.2', 'V.B', 'Manajemen Pemasaran', 'NINA DEWI LASHWATY, SE, M.SI.'],
            [3, self::S4, 'R.1.4.3', 'VII.F', 'Keamanan dan Keselamatan Kerja (K3)', 'INDRAWAN ADI SAPUTRO, M.KOM.'],
            [3, self::S4, 'R.1.4.4', 'V.K', 'Cloud Computing', 'MIFTAHURROHMAT, M.KOM.'],
            [3, self::S4, 'R.1.4.5', 'V.G', 'Mobile Programming', 'SYAMS KURNIAWAN HIDAYAT, M.KOM.'],
            [3, self::S4, 'R.1.4.6', 'III.B', 'Struktur Data', 'SITI RIHASTUTI, M.KOM.'],
            [3, self::S4, 'R.S.C', 'V.J', 'Manajemen Proyek TI', 'RAJNAPARAMITHA KUSUMASTUTI, M.KOM.'],
            [3, self::S4, 'L.1.3.1', 'I.F', 'Algoritma Pemrograman', 'SRI WIDIYANTI, M.KOM.'],
            [3, self::S4, 'L.1.3.3', 'III.J', 'Komputer Grafis', 'TOMMY DWI PUTRA, M.KOM.'],
            [3, self::S4, 'L.1.3.4', 'III.G', 'Pengantar Desain Animasi', 'RIYAN ABDUL AZIZ, M.KOM.'],

            // Jam Ke-V (14.50 - 16.30)
            [3, self::S5, 'R.1.2.1', 'V.G', 'Manajemen Umum', 'M. NUR JUNIADI, MM.'],
            [3, self::S5, 'R.1.2.2', 'I.J', 'Bahasa Inggris I', 'NURHIDAYANTO, M.PD.'],
            [3, self::S5, 'R.1.4.3', 'VII.G', 'Teknik Pengujian Sistem Informasi', 'RIYAN ABDUL AZIZ, M.KOM.'],
            [3, self::S5, 'R.1.4.4', 'VII.F', 'Pemodelan dan Simulasi', 'DEWI OKTAFIANI, M.KOM.'],
            [3, self::S5, 'R.1.4.5', 'V.H', 'Mobile Programming', 'SYAMS KURNIAWAN HIDAYAT, M.KOM.'],
            [3, self::S5, 'R.1.4.6', 'V.B', 'Metodologi Penelitian', 'SITI RIHASTUTI, M.KOM.'],
            [3, self::S5, 'L.1.3.1', 'III.G', 'UX Design', 'SRI WIDIYANTI, M.KOM.'],
            [3, self::S5, 'L.1.3.2.2', 'V.J', 'Cyber Security', 'INDRAWAN ADI SAPUTRO, M.KOM.'],
            [3, self::S5, 'L.1.3.3', 'V.K', 'Cloud Computing', 'MIFTAHURROHMAT, M.KOM.'],

            // =================================================================
            // HARI 4: KAMIS (47 Sesi)
            // =================================================================
            // Jam Ke-I (07.30 - 09.10)
            [4, self::S1, 'R.1.2.1', 'VII.F', 'Pendidikan Bahasa Indonesia', 'NURHIDAYANTO, M.PD.'],
            [4, self::S1, 'R.1.2.2', 'III.G', 'Desain Web', 'ROBI WARIYANTO ABDULLAH, M.KOM.'],
            [4, self::S1, 'R.1.4.3', 'VII.H', 'Teknik Pengujian Sistem Informasi', 'RIYAN ABDUL AZIZ, M.KOM.'],
            [4, self::S1, 'R.1.4.4', 'VII.G', 'Keamanan dan Keselamatan Kerja (K3)', 'INDRAWAN ADI SAPUTRO, M.KOM.'],
            [4, self::S1, 'L.1.3.1', 'I.B', 'Paket Program Niaga', 'AFNAN ROSYIDI, ST, M.KOM.'],
            [4, self::S1, 'L.1.3.2.2', 'III.J', 'Jaringan Komputer', 'LILIK SUGIARTO, M.KOM.'],
            [4, self::S1, 'L.1.3.3', 'I.G', 'Praktikum Sistem Operasi', 'TOMMY DWI PUTRA, M.KOM.'],

            // Jam Ke-II (09.20 - 11.00)
            [4, self::S2, 'R.1.2.1', 'III.G', 'Sistem Informasi Manajemen', 'WIDIYANTO HADI, M.KOM.'],
            [4, self::S2, 'R.1.2.2', 'VII.H', 'Kewirausahaan', 'DIYAH ROSNA YUSTANTI TOIN, SE, AKT, M.AK.'],
            [4, self::S2, 'R.1.4.3', 'I.J', 'Teknologi Visualisasi', 'TOMMY DWI PUTRA, M.KOM.'],
            [4, self::S2, 'R.1.4.4', 'VII.G', 'Pemodelan dan Simulasi', 'DEWI OKTAFIANI, M.KOM.'],
            [4, self::S2, 'R.1.4.5', 'III.H', 'Probabilitas dan Statistik', 'NINA DEWI LASHWATY, SE, M.SI.'],
            [4, self::S2, 'R.1.4.6', 'I.G', 'Fotografi', 'JOZUNA AZIZ KUSUMA MUKTI, M.PD.'],
            [4, self::S2, 'R.S.C', 'III.F', 'Desain Web', 'ROBI WARIYANTO ABDULLAH, M.KOM.'],
            [4, self::S2, 'L.1.3.1', 'I.F', 'Office Application', 'SRI WIDIYANTI, M.KOM.'],
            [4, self::S2, 'L.1.3.2.2', 'III.J', 'Jaringan Komputer', 'LILIK SUGIARTO, M.KOM.'],
            [4, self::S2, 'L.1.3.3', 'V.H', 'Data Processing for IT', 'RAJNAPARAMITHA KUSUMASTUTI, M.KOM.'],

            // Jam Ke-III (11.10 - 12.50)
            [4, self::S3, 'R.1.2.1', 'III.H', 'Sistem Informasi Manajemen', 'WIDIYANTO HADI, M.KOM.'],
            [4, self::S3, 'R.1.2.2', 'VII.I', 'Kewirausahaan', 'DIYAH ROSNA YUSTANTI TOIN, SE, AKT, M.AK.'],
            [4, self::S3, 'R.1.4.3', 'I.J', 'Pengantar Teknologi Informasi', 'RAJNAPARAMITHA KUSUMASTUTI, M.KOM.'],
            [4, self::S3, 'R.1.4.4', 'VII.H', 'Pemodelan dan Simulasi', 'DEWI OKTAFIANI, M.KOM.'],
            [4, self::S3, 'R.1.4.5', 'III.F', 'Probabilitas dan Statistik', 'NINA DEWI LASHWATY, SE, M.SI.'],
            [4, self::S3, 'R.1.4.6', 'I.F', 'Fotografi', 'JOZUNA AZIZ KUSUMA MUKTI, M.PD.'],
            [4, self::S3, 'R.S.C', 'III.J', 'Desain Web', 'ROBI WARIYANTO ABDULLAH, M.KOM.'],
            [4, self::S3, 'L.1.3.1', 'I.G', 'Office Application', 'SRI WIDIYANTI, M.KOM.'],
            [4, self::S3, 'L.1.3.2.2', 'V.H', 'Digital Forensics', 'INDRAWAN ADI SAPUTRO, M.KOM.'],
            [4, self::S3, 'L.1.3.3', 'V.F', 'Mobile Programming', 'SYAMS KURNIAWAN HIDAYAT, M.KOM.'],
            [4, self::S3, 'L.1.3.4', 'III.G', 'Pengantar Desain Animasi', 'RIYAN ABDUL AZIZ, M.KOM.'],

            // Jam Ke-IV (13.00 - 14.40)
            [4, self::S4, 'R.1.2.1', 'V.F', 'Manajemen Umum', 'M. NUR JUNIADI, MM.'],
            [4, self::S4, 'R.1.2.2', 'III.G', 'Probabilitas dan Statistik', 'NINA DEWI LASHWATY, SE, M.SI.'],
            [4, self::S4, 'R.1.4.3', 'III.J', 'Teknologi Platform', 'RAJNAPARAMITHA KUSUMASTUTI, M.KOM.'],
            [4, self::S4, 'R.1.4.4', 'VII.I', 'Pemodelan dan Simulasi', 'DEWI OKTAFIANI, M.KOM.'],
            [4, self::S4, 'R.1.4.5', 'I.B', 'Pendidikan Pancasila', 'DR. HADIS TURMUDI, MH.'],
            [4, self::S4, 'R.1.4.6', 'III.B', 'Bahasa Inggris III', 'NURHIDAYANTO, M.PD.'],
            [4, self::S4, 'R.S.C', 'I.J', 'Pemrograman Dasar', 'ROBI WARIYANTO ABDULLAH, M.KOM.'],
            [4, self::S4, 'L.1.3.1', 'III.H', 'UX Design', 'SRI WIDIYANTI, M.KOM.'],
            [4, self::S4, 'L.1.3.2.2', 'V.G', 'Digital Forensics', 'INDRAWAN ADI SAPUTRO, M.KOM.'],
            [4, self::S4, 'L.1.3.3', 'V.H', 'Mobile Programming', 'SYAMS KURNIAWAN HIDAYAT, M.KOM.'],
            [4, self::S4, 'L.1.3.4', 'III.F', 'Pengantar Desain Animasi', 'RIYAN ABDUL AZIZ, M.KOM.'],

            // Jam Ke-V (14.50 - 16.30)
            [4, self::S5, 'R.1.2.1', 'V.H', 'Manajemen Umum', 'M. NUR JUNIADI, MM.'],
            [4, self::S5, 'R.1.2.2', 'V.J', 'Big Data', 'DEWI OKTAFIANI, M.KOM.'],
            [4, self::S5, 'R.1.4.5', 'III.B', 'Pendidikan Kewarganegaraan', 'DR. HADIS TURMUDI, MH.'],
            [4, self::S5, 'R.1.4.6', 'I.B', 'Bahasa Inggris I', 'NURHIDAYANTO, M.PD.'],
            [4, self::S5, 'L.1.3.1', 'I.J', 'Pemrograman Dasar', 'ROBI WARIYANTO ABDULLAH, M.KOM.'],
            [4, self::S5, 'L.1.3.2.2', 'V.F', 'Digital Forensics', 'INDRAWAN ADI SAPUTRO, M.KOM.'],
            [4, self::S5, 'L.1.3.3', 'V.G', 'Mobile Programming', 'SYAMS KURNIAWAN HIDAYAT, M.KOM.'],
            [4, self::S5, 'L.1.3.4', 'III.H', 'Pengantar Desain Animasi', 'RIYAN ABDUL AZIZ, M.KOM.'],

            // =================================================================
            // HARI 5: JUM'AT (20 Sesi — Sesi III 11.10-12.50 Kosong semua)
            // =================================================================
            // Jam Ke-I (07.30 - 09.10)
            [5, self::S1, 'R.1.2.1', 'I.F', 'Pengantar Teknologi Informasi', 'JOZUNA AZIZ KUSUMA MUKTI, M.PD.'],
            [5, self::S1, 'R.1.2.2', 'I.G', 'Pendidikan Pancasila', 'DR. HADIS TURMUDI, MH.'],
            [5, self::S1, 'R.1.4.3', 'ML', 'Machine Learning', 'TOMMY DWI PUTRA, M.KOM.'],
            [5, self::S1, 'R.1.4.4', 'V.J', 'Internet Of Things (IoT)', 'LILIK SUGIARTO, M.KOM.'],
            [5, self::S1, 'L.1.3.1', 'III.G', 'Desain Web', 'ROBI WARIYANTO ABDULLAH, M.KOM.'],

            // Jam Ke-II (09.20 - 11.00)
            [5, self::S2, 'R.1.2.1', 'I.G', 'Pengantar Teknologi Informasi', 'JOZUNA AZIZ KUSUMA MUKTI, M.PD.'],
            [5, self::S2, 'R.1.2.2', 'I.F', 'Pendidikan Pancasila', 'DR. HADIS TURMUDI, MH.'],
            [5, self::S2, 'R.1.4.3', 'V.K', 'Big Data', 'DEWI OKTAFIANI, M.KOM.'],
            [5, self::S2, 'L.1.3.1', 'III.H', 'Desain Web', 'ROBI WARIYANTO ABDULLAH, M.KOM.'],
            [5, self::S2, 'L.1.3.2.2', 'V.J', 'Internet Of Things (IoT)', 'LILIK SUGIARTO, M.KOM.'],
            [5, self::S2, 'L.1.3.3', 'ML', 'Machine Learning', 'TOMMY DWI PUTRA, M.KOM.'],

            // Jam Ke-IV (13.00 - 14.40)
            [5, self::S4, 'R.1.2.1', 'III.B', 'Pemrograman Berorientasi Objek I', 'DEWI OKTAFIANI, M.KOM.'],
            [5, self::S4, 'R.1.2.2', 'III.J', 'Pendidikan Kewarganegaraan', 'DR. HADIS TURMUDI, MH.'],
            [5, self::S4, 'R.1.4.4', 'V.K', 'Internet Of Things (IoT)', 'LILIK SUGIARTO, M.KOM.'],
            [5, self::S4, 'L.1.3.3', 'I.J', 'Teknologi Visualisasi', 'TOMMY DWI PUTRA, M.KOM.'],

            // Jam Ke-V (14.50 - 16.30)
            [5, self::S5, 'R.1.2.1', 'V.B', 'Bahasa Indonesia', 'JAMALLUDIN AHMAD, M.PD.'],
            [5, self::S5, 'R.1.2.2', 'I.J', 'Pendidikan Pancasila', 'DR. HADIS TURMUDI, MH.'],
            [5, self::S5, 'L.1.3.1', 'III.J', 'Desain Web', 'ROBI WARIYANTO ABDULLAH, M.KOM.'],
            [5, self::S5, 'L.1.3.2.2', 'V.K', 'Internet Of Things (IoT)', 'LILIK SUGIARTO, M.KOM.'],
            [5, self::S5, 'L.1.3.3', 'III.B', 'Pemrograman Berorientasi Objek I', 'DEWI OKTAFIANI, M.KOM.'],
        ];

        foreach ($entries as [$day, $slot, $roomCode, $classGroup, $courseName, $lecturerName]) {
            CourseSchedule::updateOrCreate(
                [
                    'room_id' => $rooms[$roomCode]->id,
                    'day_of_week' => $day,
                    'start_time' => $slot[0],
                ],
                [
                    'course_code' => null,
                    'course_name' => $courseName,
                    'lecturer_name' => $lecturerName,
                    'class_group' => $classGroup,
                    'end_time' => $slot[1],
                    'semester_label' => 'Ganjil TA. 2026/2027',
                    'created_by' => $akademikId,
                ]
            );
        }
    }
}
