<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\CourseSchedule;
use App\Models\Room;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoomBookingSystemTest extends TestCase
{
    use RefreshDatabase;

    private function nextWeekday(int $isoDay): Carbon
    {
        $date = Carbon::today()->addDay();
        while ($date->dayOfWeekIso !== $isoDay) {
            $date->addDay();
        }

        return $date;
    }

    public function test_all_four_roles_can_login_and_redirect_properly(): void
    {
        $this->seed(DatabaseSeeder::class);

        // 1. Akademik
        $this->post('/login', ['identity' => 'akademik', 'password' => 'password123'])
            ->assertRedirect(route('admin.dashboard'));
        $this->post('/logout');

        // 2. Sarpras
        $this->post('/login', ['identity' => 'sarpras', 'password' => 'password123'])
            ->assertRedirect(route('admin.dashboard'));
        $this->post('/logout');

        // 3. Mahasiswa via NIM (Anif Nur Wahid)
        $this->post('/login', ['identity' => '2414010005', 'password' => 'Anifnur123'])
            ->assertRedirect(route('borrower.calendar'));
        $this->post('/logout');

        // 4. Dosen via NIDN/NIP
        $this->post('/login', ['identity' => '0412088901', 'password' => 'password123'])
            ->assertRedirect(route('borrower.calendar'));
    }

    public function test_role_permissions_between_akademik_and_sarpras(): void
    {
        $this->seed(DatabaseSeeder::class);

        $akademik = User::where('role', User::ROLE_AKADEMIK)->firstOrFail();
        $sarpras = User::where('role', User::ROLE_SARPRAS)->firstOrFail();

        // Akademik boleh membuat akun Mahasiswa (NIM) & Dosen (NIDN/NIP terpisah)
        $this->actingAs($akademik)
            ->post(route('admin.users.store'), [
                'role' => User::ROLE_MAHASISWA,
                'name' => 'Mahasiswa Baru',
                'nim' => '240101099',
                'department' => 'Teknik Informatika',
                'password' => 'rahasia123',
                'confirmation_note' => 'Pembuatan akun mahasiswa aktif',
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'nim' => '240101099',
            'nidn_nip' => null,
            'role' => User::ROLE_MAHASISWA,
        ]);

        $this->actingAs($akademik)
            ->post(route('admin.users.store'), [
                'role' => User::ROLE_DOSEN,
                'name' => 'Dr. Dosen Baru',
                'nidn_nip' => '0422099001',
                'department' => 'Sistem Informasi',
                'password' => 'rahasia123',
                'confirmation_note' => 'Pembuatan akun dosen tetap',
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'nim' => null,
            'nidn_nip' => '0422099001',
            'role' => User::ROLE_DOSEN,
        ]);

        // Akademik TIDAK boleh mengakses menu persetujuan Sarpras atau CRUD Ruangan
        $this->actingAs($akademik)->get(route('admin.bookings.index'))->assertStatus(403);
        $this->actingAs($akademik)->get(route('admin.rooms.index'))->assertStatus(403);

        // Sarpras boleh menambah Ruang Kelas & Ruang Lab, tapi TIDAK boleh buat akun atau jadwal kuliah
        $this->actingAs($sarpras)
            ->post(route('admin.rooms.store'), [
                'code' => 'KLS-C301',
                'name' => 'Ruang Kelas C-301',
                'type' => Room::TYPE_KELAS,
                'building' => 'Gedung C Lt. 3',
                'capacity' => 50,
                'is_active' => 1,
                'confirmation_note' => 'Penambahan ruang kelas baru gedung C',
            ])
            ->assertRedirect(route('admin.rooms.index'));

        $this->assertDatabaseHas('rooms', ['code' => 'KLS-C301', 'type' => 'kelas']);
        $this->actingAs($sarpras)->get(route('admin.users.index'))->assertStatus(403);
        $this->actingAs($sarpras)->get(route('admin.schedules.index'))->assertStatus(403);
    }

    public function test_operational_hours_0730_to_1700_no_duration_limit_and_next_course_warning(): void
    {
        $this->seed(DatabaseSeeder::class);

        $mahasiswa = User::where('role', User::ROLE_MAHASISWA)->firstOrFail();
        $akademik = User::where('role', User::ROLE_AKADEMIK)->firstOrFail();

        $room = Room::create([
            'code' => 'LAB-TEST',
            'name' => 'Lab Pengujian Sistem',
            'type' => Room::TYPE_LAB,
            'capacity' => 30,
            'is_active' => true,
        ]);

        // Akademik menginput jadwal kuliah hari Selasa pukul 09:20 - 11:00
        $this->actingAs($akademik)
            ->post(route('admin.schedules.store'), [
                'room_id' => $room->id,
                'course_code' => 'IF999',
                'course_name' => 'Kecerdasan Buatan',
                'lecturer_name' => 'FAJAR BUDI HARTONO, M.KOM.',
                'class_group' => 'III.F',
                'day_of_week' => 2, // Selasa
                'start_time' => '09:20',
                'end_time' => '11:00',
                'confirmation_note' => 'Input jadwal kuliah Selasa',
            ])
            ->assertRedirect(route('admin.schedules.index'));

        $tuesday = $this->nextWeekday(2)->toDateString();
        $friday = $this->nextWeekday(5)->toDateString();

        // 1. Ditolak jika sebelum 07:30 (misal 07:00 - 09:00)
        $this->actingAs($mahasiswa)
            ->getJson(route('borrower.bookings.check-slot', [
                'room_id' => $room->id,
                'booking_date' => $tuesday,
                'start_time' => '07:00',
                'end_time' => '09:00',
            ]))
            ->assertOk()
            ->assertJson(['valid' => false]);

        // 2. Ditolak jika bentrok dengan jadwal kuliah (09:00 - 10:00 bertabrakan dengan 09:20 - 11:00)
        $this->actingAs($mahasiswa)
            ->getJson(route('borrower.bookings.check-slot', [
                'room_id' => $room->id,
                'booking_date' => $tuesday,
                'start_time' => '09:00',
                'end_time' => '10:00',
            ]))
            ->assertOk()
            ->assertJson(['valid' => false, 'error_type' => 'conflict']);

        // 3. Valid jika meminjam Sesi I (07:30 - 09:10) DAN muncul pemberitahuan otomatis bahwa pukul 09:20 ada perkuliahan!
        $liveCheck = $this->actingAs($mahasiswa)
            ->getJson(route('borrower.bookings.check-slot', [
                'room_id' => $room->id,
                'booking_date' => $tuesday,
                'start_time' => '07:30',
                'end_time' => '09:10',
            ]));

        $liveCheck->assertOk()
            ->assertJson([
                'valid' => true,
                'has_next_course' => true,
            ]);
        $this->assertStringContainsString('Kecerdasan Buatan', $liveCheck->json('next_course_message'));
        $this->assertStringContainsString('09:20', $liveCheck->json('next_course_message'));

        // Simpan pengajuan 07:30 - 09:10
        $this->actingAs($mahasiswa)
            ->post(route('borrower.bookings.store'), [
                'room_id' => $room->id,
                'booking_date' => $tuesday,
                'start_time' => '07:30',
                'end_time' => '09:10',
                'purpose' => 'Persiapan Presentasi Proyek',
            ])
            ->assertRedirect(route('borrower.bookings.index'));

        $createdBooking = Booking::where('room_id', $room->id)->firstOrFail();
        $this->assertNotNull($createdBooking->next_course_warning);
        $this->assertStringContainsString('09:20', $createdBooking->next_course_warning);

        // 4. Tanpa batas durasi maksimal: pinjam seharian (07:30 - 16:30) pada hari Jumat yang kosong berhasil!
        $this->actingAs($mahasiswa)
            ->post(route('borrower.bookings.store'), [
                'room_id' => $room->id,
                'booking_date' => $friday,
                'start_time' => '07:30',
                'end_time' => '16:30',
                'purpose' => 'Workshop Seharian Himpunan Mahasiswa',
            ])
            ->assertRedirect(route('borrower.bookings.index'));

        $this->assertDatabaseHas('bookings', [
            'room_id' => $room->id,
            'purpose' => 'Workshop Seharian Himpunan Mahasiswa',
            'status' => Booking::STATUS_PENDING,
        ]);

        // Pastikan 12 ruang resmi + 1 ruang test = 13 ruang, dan 206 jadwal resmi + 1 jadwal test = 207 jadwal
        $this->assertSame(13, Room::count());
        $this->assertSame(207, CourseSchedule::count());
    }

    public function test_sarpras_approval_pdf_generation_and_direct_borrower_cancellation(): void
    {
        $this->seed(DatabaseSeeder::class);

        $dosen = User::where('role', User::ROLE_DOSEN)->firstOrFail();
        $sarpras = User::where('role', User::ROLE_SARPRAS)->firstOrFail();
        $kelas = Room::where('code', 'R.1.4.3')->firstOrFail(); // Kamis Sesi V (14:50 - 16:30) kosong di R.1.4.3
        $thursday = $this->nextWeekday(4)->toDateString();

        // Dosen mengajukan peminjaman Ruang Kelas R.1.4.3 pukul 14:50 - 16:30
        $this->actingAs($dosen)
            ->post(route('borrower.bookings.store'), [
                'room_id' => $kelas->id,
                'booking_date' => $thursday,
                'start_time' => '14:50',
                'end_time' => '16:30',
                'purpose' => 'Kuliah Tambahan Metodologi Penelitian',
            ])
            ->assertRedirect(route('borrower.bookings.index'));

        $booking = Booking::where('user_id', $dosen->id)
            ->where('purpose', 'Kuliah Tambahan Metodologi Penelitian')
            ->firstOrFail();

        // Sarpras menyetujui (Approve - Pola A)
        $this->actingAs($sarpras)
            ->post(route('admin.bookings.approve', $booking), [
                'status_note' => 'Ruang kelas siap digunakan.',
            ])
            ->assertSessionHas('success');

        $booking->refresh();
        $this->assertSame(Booking::STATUS_APPROVED, $booking->status);

        // Unduh Bukti PDF berhasil (200 application/pdf)
        $this->actingAs($dosen)
            ->get(route('bookings.proof.pdf', $booking))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        // Export Laporan PDF Sarpras berhasil
        $this->actingAs($sarpras)
            ->get(route('admin.reports.pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        // Peminjam dapat membatalkan langsung meskipun status sudah Disetujui!
        $this->actingAs($dosen)
            ->post(route('borrower.bookings.cancel', $booking), [
                'cancel_reason' => 'Jadwal diganti minggu depan',
            ])
            ->assertRedirect(route('borrower.bookings.index'));

        $booking->refresh();
        $this->assertSame(Booking::STATUS_CANCELLED, $booking->status);
    }

    public function test_all_dashboards_and_5_day_monthly_calendars_render_cleanly(): void
    {
        $this->seed(DatabaseSeeder::class);

        $akademik = User::where('role', User::ROLE_AKADEMIK)->firstOrFail();
        $sarpras = User::where('role', User::ROLE_SARPRAS)->firstOrFail();
        $mahasiswa = User::where('role', User::ROLE_MAHASISWA)->firstOrFail();

        $this->actingAs($akademik)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($akademik)->get(route('admin.calendar'))->assertOk();
        $this->actingAs($akademik)->get(route('admin.schedules.index'))->assertOk();
        $this->actingAs($akademik)->get(route('admin.users.index'))->assertOk();

        $this->actingAs($sarpras)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($sarpras)->get(route('admin.rooms.index'))->assertOk();
        $this->actingAs($sarpras)->get(route('admin.bookings.index'))->assertOk();
        $this->actingAs($sarpras)->get(route('admin.reports.index'))->assertOk();

        $this->actingAs($mahasiswa)->get(route('borrower.calendar'))->assertOk();
        $this->actingAs($mahasiswa)->get(route('borrower.bookings.create'))->assertOk();
        $this->actingAs($mahasiswa)->get(route('borrower.bookings.index'))->assertOk();
        $this->actingAs($mahasiswa)->getJson(route('calendar.day-details'))->assertOk();
    }

    public function test_secure_artisan_admin_create_command_creates_encrypted_admin(): void
    {
        $this->artisan('admin:create', [
            '--role' => 'sarpras',
            '--name' => 'Petugas Sarpras Utama',
            '--username' => 'sarpras_utama',
            '--nip' => '199203042022011009',
            '--email' => 'sarpras.utama@amikomsolo.ac.id',
            '--department' => 'Unit Sarpras',
            '--password' => 'SarprasAman2026',
        ])->assertExitCode(0);

        $this->assertDatabaseHas('users', [
            'username' => 'sarpras_utama',
            'role' => User::ROLE_SARPRAS,
        ]);

        $this->post('/login', ['identity' => 'sarpras_utama', 'password' => 'SarprasAman2026'])
            ->assertRedirect(route('admin.dashboard'));
    }
}
