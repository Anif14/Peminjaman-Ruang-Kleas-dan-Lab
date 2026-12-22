<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\CourseSchedule;
use App\Models\Room;
use App\Models\UserNotification;
use App\Services\ScheduleConflictService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BookingApprovalController extends Controller
{
    public function __construct(private readonly ScheduleConflictService $conflictService)
    {
    }

    public function index(Request $request): View
    {
        $status = $request->query('status', 'all');
        $roomType = $request->query('room_type', 'all');
        $day = $request->query('day', 'all');

        $bookings = Booking::with(['user', 'room', 'verifier'])
            ->when(
                in_array($status, [Booking::STATUS_PENDING, Booking::STATUS_APPROVED, Booking::STATUS_REJECTED, Booking::STATUS_CANCELLED], true),
                fn ($q) => $q->where('status', $status)
            )
            ->when(in_array($roomType, [Room::TYPE_LAB, Room::TYPE_KELAS], true), function ($q) use ($roomType) {
                $q->whereHas('room', fn ($rq) => $rq->where('type', $roomType));
            })
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->orderByDesc('booking_date')
            ->orderBy('start_time')
            ->get();

        if (in_array((int) $day, [1, 2, 3, 4, 5], true)) {
            $targetDay = (int) $day;
            $bookings = $bookings->filter(fn (Booking $b) => $b->booking_date->dayOfWeekIso === $targetDay)->values();
        }

        return view('admin.bookings.index', [
            'bookings' => $bookings,
            'status' => $status,
            'roomType' => $roomType,
            'day' => $day,
            'days' => CourseSchedule::DAYS,
        ]);
    }

    public function approve(Request $request, Booking $booking): RedirectResponse
    {
        if ($booking->status !== Booking::STATUS_PENDING) {
            return back()->with('error', 'Hanya pengajuan berstatus menunggu persetujuan yang dapat disetujui.');
        }

        $data = $request->validate([
            'status_note' => ['nullable', 'string', 'max:300'],
        ]);

        // Validasi ulang bentrok sebelum mengunci slot resmi
        $dateObj = $booking->booking_date;
        $startNorm = substr((string) $booking->start_time, 0, 5);
        $endNorm = substr((string) $booking->end_time, 0, 5);

        $courseConflict = $this->conflictService->findCourseConflict(
            $booking->room_id,
            $dateObj->dayOfWeekIso,
            $startNorm,
            $endNorm
        );

        if ($courseConflict) {
            return back()->with(
                'error',
                'Tidak dapat menyetujui: Slot bertabrakan dengan jadwal kuliah "' . $courseConflict->course_name . '" (' . $courseConflict->formattedTimeRange() . ').'
            );
        }

        $approvedConflict = $this->conflictService->findBookingConflict(
            $booking->room_id,
            $dateObj->toDateString(),
            $startNorm,
            $endNorm,
            $booking->id,
            [Booking::STATUS_APPROVED]
        );

        if ($approvedConflict) {
            return back()->with(
                'error',
                'Tidak dapat menyetujui: Ruangan sudah disetujui untuk peminjaman ' . $approvedConflict->booking_code . ' pada jam tersebut.'
            );
        }

        $note = trim((string) ($data['status_note'] ?? '')) ?: 'Disetujui oleh Bagian Sarpras.';

        $booking->update([
            'status' => Booking::STATUS_APPROVED,
            'status_note' => $note,
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        UserNotification::sendToUser(
            $booking->user_id,
            'Peminjaman Disetujui (' . $booking->booking_code . ')',
            'Pengajuan peminjaman ' . ($booking->room?->name ?? '') . ' tanggal ' . $dateObj->format('d/m/Y') . ' (' . $booking->formattedTimeRange() . ') telah DISETUJUI oleh Sarpras. Bukti PDF siap diunduh.',
            'success',
            '/peminjam/riwayat'
        );

        ActivityLog::record(
            Auth::id(),
            'Approve Peminjaman ' . $booking->booking_code,
            'booking',
            $booking->id,
            $note
        );

        return back()->with('success', 'Peminjaman ' . $booking->booking_code . ' berhasil disetujui dan slot ruangan resmi terkunci.');
    }

    public function reject(Request $request, Booking $booking): RedirectResponse
    {
        if ($booking->status !== Booking::STATUS_PENDING) {
            return back()->with('error', 'Hanya pengajuan berstatus menunggu persetujuan yang dapat ditolak.');
        }

        $data = $request->validate([
            'status_note' => ['required', 'string', 'max:300'],
        ], [
            'status_note.required' => 'Alasan penolakan peminjaman wajib diisi agar peminjam mendapat keterangan jelas.',
        ]);

        $booking->update([
            'status' => Booking::STATUS_REJECTED,
            'status_note' => trim($data['status_note']),
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        UserNotification::sendToUser(
            $booking->user_id,
            'Peminjaman Ditolak (' . $booking->booking_code . ')',
            'Pengajuan peminjaman ' . ($booking->room?->name ?? '') . ' ditolak oleh Sarpras. Keterangan: ' . $booking->status_note,
            'danger',
            '/peminjam/riwayat'
        );

        ActivityLog::record(
            Auth::id(),
            'Reject Peminjaman ' . $booking->booking_code,
            'booking',
            $booking->id,
            $booking->status_note
        );

        return back()->with('success', 'Peminjaman ' . $booking->booking_code . ' telah ditolak beserta keterangannya.');
    }

    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        if (!in_array($booking->status, [Booking::STATUS_PENDING, Booking::STATUS_APPROVED], true)) {
            return back()->with('error', 'Peminjaman ini tidak dapat dibatalkan.');
        }

        $data = $request->validate([
            'status_note' => ['required', 'string', 'max:300'],
        ], [
            'status_note.required' => 'Alasan pembatalan wajib diisi.',
        ]);

        $booking->update([
            'status' => Booking::STATUS_CANCELLED,
            'status_note' => 'Dibatalkan Sarpras: ' . trim($data['status_note']),
            'cancelled_at' => now(),
        ]);

        UserNotification::sendToUser(
            $booking->user_id,
            'Peminjaman Dibatalkan Sarpras (' . $booking->booking_code . ')',
            'Peminjaman ' . ($booking->room?->name ?? '') . ' pada ' . $booking->booking_date->format('d/m/Y') . ' dibatalkan. Keterangan: ' . trim($data['status_note']),
            'warning',
            '/peminjam/riwayat'
        );

        ActivityLog::record(
            Auth::id(),
            'Batalkan Peminjaman oleh Sarpras ' . $booking->booking_code,
            'booking',
            $booking->id,
            $booking->status_note
        );

        return back()->with('success', 'Peminjaman ' . $booking->booking_code . ' telah dibatalkan dan slot kembali kosong.');
    }
}
