<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\CourseSchedule;
use App\Models\Room;
use Carbon\Carbon;

class ScheduleConflictService
{
    public const OPEN_TIME = '07:30';
    public const CLOSE_TIME = '17:00';

    public function normalizeTime(string $time): string
    {
        return substr(trim($time), 0, 5);
    }

    public function toDatabaseTime(string $time): string
    {
        return $this->normalizeTime($time) . ':00';
    }

    /**
     * Validasi hari Senin-Jumat dan jam operasional 08.00 - 17.00 (tanpa batas durasi maksimal).
     */
    public function validateOperationalWindow(string $dateString, string $startTime, string $endTime): ?string
    {
        try {
            $date = Carbon::parse($dateString)->startOfDay();
        } catch (\Throwable) {
            return 'Format tanggal tidak valid.';
        }

        $dayIso = $date->dayOfWeekIso; // 1 = Senin .. 7 = Minggu
        if ($dayIso > 5) {
            return 'Peminjaman hanya dapat dilakukan pada hari kerja Senin sampai Jumat.';
        }

        // Batas pencatatan kalender dalam 1 bulan aktif (bulan berjalan s/d akhir bulan depan atau 31 hari ke depan)
        $maxDate = Carbon::today()->addMonth()->endOfMonth();
        if ($date->gt($maxDate)) {
            return 'Kalender peminjaman hanya mencatat jadwal dalam rentang 1 bulan.';
        }

        $start = $this->normalizeTime($startTime);
        $end = $this->normalizeTime($endTime);

        if ($start >= $end) {
            return 'Jam selesai harus lebih besar daripada jam mulai.';
        }

        if ($start < self::OPEN_TIME || $end > self::CLOSE_TIME) {
            return 'Jam peminjaman wajib berada dalam jam operasional ruangan (07.30 - 17.00).';
        }

        return null;
    }

    /**
     * Cek bentrok dengan Jadwal Perkuliahan Utama (prioritas tertinggi).
     */
    public function findCourseConflict(int $roomId, int $dayOfWeek, string $startTime, string $endTime, ?int $ignoreScheduleId = null): ?CourseSchedule
    {
        $startDb = $this->toDatabaseTime($startTime);
        $endDb = $this->toDatabaseTime($endTime);

        return CourseSchedule::where('room_id', $roomId)
            ->where('day_of_week', $dayOfWeek)
            ->when($ignoreScheduleId, fn ($q) => $q->where('id', '!=', $ignoreScheduleId))
            ->where('start_time', '<', $endDb)
            ->where('end_time', '>', $startDb)
            ->orderBy('start_time')
            ->first();
    }

    /**
     * Cek bentrok dengan Peminjaman lain yang aktif (Pending / Disetujui).
     */
    public function findBookingConflict(int $roomId, string $dateString, string $startTime, string $endTime, ?int $ignoreBookingId = null, array $statuses = [Booking::STATUS_APPROVED, Booking::STATUS_PENDING]): ?Booking
    {
        $startDb = $this->toDatabaseTime($startTime);
        $endDb = $this->toDatabaseTime($endTime);

        return Booking::with('user')
            ->where('room_id', $roomId)
            ->whereDate('booking_date', $dateString)
            ->whereIn('status', $statuses)
            ->when($ignoreBookingId, fn ($q) => $q->where('id', '!=', $ignoreBookingId))
            ->where('start_time', '<', $endDb)
            ->where('end_time', '>', $startDb)
            ->orderBy('start_time')
            ->first();
    }

    /**
     * Cek apakah setelah jam selesai peminjaman ada jadwal perkuliahan berikutnya di ruangan yang sama.
     */
    public function findNextCourseAfter(int $roomId, string $dateString, string $endTime): ?CourseSchedule
    {
        try {
            $dayIso = Carbon::parse($dateString)->dayOfWeekIso;
        } catch (\Throwable) {
            return null;
        }

        if ($dayIso < 1 || $dayIso > 5) {
            return null;
        }

        $endDb = $this->toDatabaseTime($endTime);

        return CourseSchedule::where('room_id', $roomId)
            ->where('day_of_week', $dayIso)
            ->where('start_time', '>=', $endDb)
            ->orderBy('start_time')
            ->first();
    }

    public function formatNextCourseWarning(CourseSchedule $schedule, string $bookingEndTime): string
    {
        $endNorm = $this->normalizeTime($bookingEndTime);
        $courseStart = substr((string) $schedule->start_time, 0, 5);
        $courseEnd = substr((string) $schedule->end_time, 0, 5);

        return "Pemberitahuan: Setelah waktu peminjaman Anda selesai ({$endNorm}), ruangan ini memiliki jadwal perkuliahan \"{$schedule->course_name}\" (Kelas {$schedule->class_group} — {$schedule->lecturer_name}) pada pukul {$courseStart} - {$courseEnd}. Harap selesaikan kegiatan tepat waktu.";
    }

    /**
     * Susun rincian pemakaian ruangan & slot jam kosong (08.00 - 17.00) untuk 1 tanggal tertentu.
     */
    public function buildRoomDayTimeline(Room $room, Carbon $date): array
    {
        $dayIso = $date->dayOfWeekIso;
        if ($dayIso > 5) {
            return [
                'occupied' => [],
                'free_slots' => [],
            ];
        }

        $courses = CourseSchedule::where('room_id', $room->id)
            ->where('day_of_week', $dayIso)
            ->orderBy('start_time')
            ->get();

        $bookings = Booking::with('user')
            ->where('room_id', $room->id)
            ->whereDate('booking_date', $date->toDateString())
            ->whereIn('status', [Booking::STATUS_APPROVED, Booking::STATUS_PENDING])
            ->orderBy('start_time')
            ->get();

        $occupied = [];

        foreach ($courses as $course) {
            $occupied[] = [
                'start' => substr((string) $course->start_time, 0, 5),
                'end' => substr((string) $course->end_time, 0, 5),
                'category' => 'kuliah',
                'category_label' => 'Jadwal Mata Kuliah Utama',
                'title' => $course->course_name . ' (' . $course->class_group . ')',
                'used_by' => $course->lecturer_name,
                'status' => 'prioritas',
                'status_label' => 'Jadwal Kuliah',
            ];
        }

        foreach ($bookings as $booking) {
            $occupied[] = [
                'start' => substr((string) $booking->start_time, 0, 5),
                'end' => substr((string) $booking->end_time, 0, 5),
                'category' => 'peminjaman',
                'category_label' => $booking->status === Booking::STATUS_APPROVED ? 'Sedang Dipinjam (Disetujui)' : 'Pengajuan Peminjaman (Pending)',
                'title' => $booking->purpose,
                'used_by' => ($booking->user?->name ?? '-') . ' (' . ($booking->user?->roleLabel() ?? '-') . ')',
                'status' => $booking->status,
                'status_label' => $booking->statusLabel(),
                'booking_code' => $booking->booking_code,
            ];
        }

        usort($occupied, fn ($a, $b) => strcmp($a['start'], $b['start']));

        // Hitung slot kosong di antara 08:00 s/d 17:00
        $freeSlots = [];
        $cursor = self::OPEN_TIME;

        foreach ($occupied as $item) {
            if ($item['start'] > $cursor) {
                $freeSlots[] = [
                    'start' => $cursor,
                    'end' => $item['start'],
                ];
            }
            if ($item['end'] > $cursor) {
                $cursor = $item['end'];
            }
        }

        if ($cursor < self::CLOSE_TIME) {
            $freeSlots[] = [
                'start' => $cursor,
                'end' => self::CLOSE_TIME,
            ];
        }

        return [
            'occupied' => $occupied,
            'free_slots' => $freeSlots,
        ];
    }
}
