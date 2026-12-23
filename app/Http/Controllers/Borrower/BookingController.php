<?php

namespace App\Http\Controllers\Borrower;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use App\Models\UserNotification;
use App\Services\ScheduleConflictService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(private readonly ScheduleConflictService $conflictService)
    {
    }

    public function index(Request $request): View
    {
        $status = $request->query('status', 'all');

        $bookings = Booking::with(['room', 'verifier'])
            ->where('user_id', Auth::id())
            ->when(
                in_array($status, [Booking::STATUS_PENDING, Booking::STATUS_APPROVED, Booking::STATUS_REJECTED, Booking::STATUS_CANCELLED], true),
                fn ($q) => $q->where('status', $status)
            )
            ->orderByDesc('booking_date')
            ->orderByDesc('start_time')
            ->get();

        return view('borrower.bookings.index', compact('bookings', 'status'));
    }

    public function create(Request $request): View
    {
        $rooms = Room::where('is_active', true)->orderBy('type')->orderBy('code')->get();

        $defaultDate = $request->query('date');
        if (!$defaultDate) {
            $candidate = now()->format('H:i') >= ScheduleConflictService::CLOSE_TIME
                ? Carbon::tomorrow()
                : Carbon::today();
            $defaultDate = $candidate->isWeekend()
                ? $candidate->next(Carbon::MONDAY)->toDateString()
                : $candidate->toDateString();
        }

        $selectedRoomId = $request->query('room_id');
        $defaultStart = $request->query('start', '07:30');
        $defaultEnd = $request->query('end', '09:10');

        return view('borrower.bookings.create', [
            'user' => Auth::user(),
            'rooms' => $rooms,
            'selectedRoomId' => $selectedRoomId,
            'defaultDate' => $defaultDate,
            'defaultStart' => $defaultStart,
            'defaultEnd' => $defaultEnd,
            'maxDate' => Carbon::today()->addMonth()->endOfMonth()->toDateString(),
        ]);
    }

    /**
     * Endpoint AJAX real-time saat memilih ruangan, tanggal, dan jam di form peminjaman.
     * Mengecek:
     * 1) Jam operasional 08.00 - 17.00 & hari Senin-Jumat
     * 2) Bentrok jadwal kuliah utama atau peminjaman lain
     * 3) Pemberitahuan otomatis jika setelah jam selesai peminjaman ada jadwal perkuliahan berikutnya
     */
    public function checkSlot(Request $request): JsonResponse
    {
        $roomId = (int) $request->query('room_id');
        $dateString = (string) $request->query('booking_date');
        $startTime = (string) $request->query('start_time');
        $endTime = (string) $request->query('end_time');

        $room = Room::where('is_active', true)->find($roomId);
        if (!$room || !$dateString) {
            return response()->json([
                'valid' => false,
                'message' => 'Pilih ruangan dan tanggal peminjaman terlebih dahulu.',
            ]);
        }

        try {
            $dateObj = Carbon::parse($dateString)->startOfDay();
        } catch (\Throwable) {
            return response()->json([
                'valid' => false,
                'message' => 'Format tanggal tidak valid.',
            ]);
        }

        $timeline = $this->conflictService->buildRoomDayTimeline($room, $dateObj);

        if (!$startTime || !$endTime) {
            return response()->json([
                'valid' => true,
                'timeline' => $timeline,
                'has_next_course' => false,
            ]);
        }

        if ($dateObj->lt(Carbon::today())) {
            return response()->json([
                'valid' => false,
                'error_type' => 'operational',
                'message' => 'Tanggal peminjaman tidak boleh di masa lalu.',
                'timeline' => $timeline,
            ]);
        }

        $windowError = $this->conflictService->validateOperationalWindow($dateString, $startTime, $endTime);
        if ($windowError) {
            return response()->json([
                'valid' => false,
                'error_type' => 'operational',
                'message' => $windowError,
                'timeline' => $timeline,
            ]);
        }

        $courseConflict = $this->conflictService->findCourseConflict(
            $room->id,
            $dateObj->dayOfWeekIso,
            $startTime,
            $endTime
        );

        if ($courseConflict) {
            return response()->json([
                'valid' => false,
                'error_type' => 'conflict',
                'message' => 'Bentrok dengan Jadwal Perkuliahan Utama: "' . $courseConflict->course_name . '" (Kelas ' . $courseConflict->class_group . ', pukul ' . $courseConflict->formattedTimeRange() . ').',
                'timeline' => $timeline,
            ]);
        }

        $bookingConflict = $this->conflictService->findBookingConflict($room->id, $dateString, $startTime, $endTime);
        if ($bookingConflict) {
            return response()->json([
                'valid' => false,
                'error_type' => 'conflict',
                'message' => 'Bentrok dengan peminjaman lain (' . $bookingConflict->statusLabel() . ') pada pukul ' . $bookingConflict->formattedTimeRange() . '.',
                'timeline' => $timeline,
            ]);
        }

        $nextCourse = $this->conflictService->findNextCourseAfter($room->id, $dateString, $endTime);
        $nextWarning = $nextCourse ? $this->conflictService->formatNextCourseWarning($nextCourse, $endTime) : null;

        return response()->json([
            'valid' => true,
            'message' => 'Slot waktu tersedia dan dapat diajukan.',
            'has_next_course' => (bool) $nextCourse,
            'next_course_message' => $nextWarning,
            'next_course' => $nextCourse ? [
                'course_name' => $nextCourse->course_name,
                'class_group' => $nextCourse->class_group,
                'lecturer_name' => $nextCourse->lecturer_name,
                'time_range' => $nextCourse->formattedTimeRange(),
            ] : null,
            'timeline' => $timeline,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i'],
            'purpose' => ['required', 'string', 'min:5', 'max:500'],
            'participants_count' => ['nullable', 'integer', 'min:1', 'max:500'],
        ], [
            'booking_date.after_or_equal' => 'Tanggal peminjaman tidak boleh sebelum hari ini.',
            'purpose.required' => 'Keperluan peminjaman wajib diisi dengan jelas.',
        ]);

        $room = Room::where('is_active', true)->findOrFail($data['room_id']);

        $windowError = $this->conflictService->validateOperationalWindow(
            $data['booking_date'],
            $data['start_time'],
            $data['end_time']
        );

        if ($windowError) {
            return back()->withInput()->with('error', $windowError);
        }

        $dateObj = Carbon::parse($data['booking_date']);

        $courseConflict = $this->conflictService->findCourseConflict(
            $room->id,
            $dateObj->dayOfWeekIso,
            $data['start_time'],
            $data['end_time']
        );

        if ($courseConflict) {
            return back()->withInput()->with(
                'error',
                'Pengajuan gagal: Bentrok dengan Jadwal Kuliah Utama "' . $courseConflict->course_name . '" (' . $courseConflict->formattedTimeRange() . ').'
            );
        }

        $bookingConflict = $this->conflictService->findBookingConflict(
            $room->id,
            $data['booking_date'],
            $data['start_time'],
            $data['end_time']
        );

        if ($bookingConflict) {
            return back()->withInput()->with(
                'error',
                'Pengajuan gagal: Slot ruangan tersebut sudah dipesan pada pukul ' . $bookingConflict->formattedTimeRange() . '.'
            );
        }

        $nextCourse = $this->conflictService->findNextCourseAfter($room->id, $data['booking_date'], $data['end_time']);
        $nextWarning = $nextCourse ? $this->conflictService->formatNextCourseWarning($nextCourse, $data['end_time']) : null;

        $bookingCode = $this->generateBookingCode();

        $booking = Booking::create([
            'booking_code' => $bookingCode,
            'user_id' => Auth::id(),
            'room_id' => $room->id,
            'booking_date' => $data['booking_date'],
            'start_time' => $this->conflictService->toDatabaseTime($data['start_time']),
            'end_time' => $this->conflictService->toDatabaseTime($data['end_time']),
            'purpose' => trim($data['purpose']),
            'participants_count' => $data['participants_count'] ?? null,
            'status' => Booking::STATUS_PENDING,
            'next_course_warning' => $nextWarning,
        ]);

        $user = Auth::user();
        UserNotification::sendToRole(
            User::ROLE_SARPRAS,
            'Pengajuan Peminjaman Baru (' . $booking->booking_code . ')',
            $user->name . ' (' . $user->roleLabel() . ') mengajukan peminjaman ' . $room->name . ' pada ' . $dateObj->format('d/m/Y') . ' pukul ' . $booking->formattedTimeRange() . '.',
            'warning',
            '/admin/bookings?status=pending'
        );

        ActivityLog::record(
            $user->id,
            'Ajukan Peminjaman ' . $booking->booking_code . ' (' . $room->code . ')',
            'booking',
            $booking->id,
            $booking->purpose
        );

        $redirect = redirect()->route('borrower.bookings.index')
            ->with('success', 'Pengajuan peminjaman ' . $booking->booking_code . ' berhasil dikirim dan menunggu persetujuan Sarpras.');

        if ($nextWarning) {
            $redirect->with('warning', $nextWarning);
        }

        return $redirect;
    }

    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        $user = Auth::user();

        if ($booking->user_id !== $user->id || !$booking->canBeCancelledBy($user)) {
            abort(403, 'Peminjaman ini tidak dapat dibatalkan.');
        }

        $data = $request->validate([
            'cancel_reason' => ['nullable', 'string', 'max:300'],
        ]);

        $reason = trim((string) ($data['cancel_reason'] ?? '')) ?: 'Dibatalkan langsung oleh peminjam.';

        $booking->update([
            'status' => Booking::STATUS_CANCELLED,
            'status_note' => $reason,
            'cancelled_at' => now(),
        ]);

        UserNotification::sendToRole(
            User::ROLE_SARPRAS,
            'Peminjaman Dibatalkan (' . $booking->booking_code . ')',
            $user->name . ' membatalkan peminjaman ' . ($booking->room?->name ?? '') . ' tanggal ' . $booking->booking_date->format('d/m/Y') . '. Slot ruangan kini kembali kosong.',
            'info',
            '/admin/bookings?status=cancelled'
        );

        ActivityLog::record(
            $user->id,
            'Batalkan Peminjaman ' . $booking->booking_code,
            'booking',
            $booking->id,
            $reason
        );

        return redirect()->route('borrower.bookings.index')
            ->with('success', 'Peminjaman ' . $booking->booking_code . ' berhasil dibatalkan dan slot waktu kembali kosong.');
    }

    private function generateBookingCode(): string
    {
        $prefix = 'PMJ-' . now()->format('Ym') . '-';
        $lastId = (int) Booking::max('id') + 1;

        do {
            $code = $prefix . str_pad((string) $lastId, 4, '0', STR_PAD_LEFT);
            $exists = Booking::where('booking_code', $code)->exists();
            $lastId++;
        } while ($exists);

        return $code;
    }
}
