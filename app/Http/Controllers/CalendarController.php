<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\CourseSchedule;
use App\Models\Room;
use App\Services\ScheduleConflictService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CalendarController extends Controller
{
    public function __construct(private readonly ScheduleConflictService $conflictService)
    {
    }

    public function adminCalendar(Request $request): View
    {
        return view('admin.calendar', $this->buildCalendarPayload($request));
    }

    public function borrowerCalendar(Request $request): View
    {
        return view('borrower.calendar', $this->buildCalendarPayload($request));
    }

    public function dayDetailsJson(Request $request): JsonResponse
    {
        $dateStr = (string) $request->query('date', Carbon::today()->toDateString());
        $roomType = (string) $request->query('room_type', 'all');
        $roomId = $request->query('room_id', 'all');

        try {
            $selectedDate = Carbon::parse($dateStr)->startOfDay();
        } catch (\Throwable) {
            $selectedDate = Carbon::today();
        }

        $rooms = Room::where('is_active', true)
            ->when(in_array($roomType, [Room::TYPE_LAB, Room::TYPE_KELAS], true), fn ($q) => $q->where('type', $roomType))
            ->when($roomId !== 'all' && is_numeric($roomId), fn ($q) => $q->where('id', (int) $roomId))
            ->orderBy('type')
            ->orderBy('code')
            ->get();

        $details = [];
        foreach ($rooms as $room) {
            $timeline = $this->conflictService->buildRoomDayTimeline($room, $selectedDate);
            $details[] = [
                'room_id' => $room->id,
                'code' => $room->code,
                'name' => $room->name,
                'type' => $room->type,
                'type_label' => $room->typeLabel(),
                'capacity' => $room->capacity,
                'occupied' => $timeline['occupied'],
                'free_slots' => $timeline['free_slots'],
            ];
        }

        return response()->json([
            'date' => $selectedDate->toDateString(),
            'formatted_date' => $selectedDate->translatedFormat('l, d F Y'),
            'is_borrower' => Auth::user()?->isBorrower() ?? false,
            'rooms' => $details,
        ]);
    }

    private function buildCalendarPayload(Request $request): array
    {
        // Kalender hanya mencatat dalam 1 bulan berjalan (bulan ini)
        $monthStart = Carbon::today()->startOfMonth();
        $monthEnd = Carbon::today()->endOfMonth();

        $roomType = (string) $request->query('room_type', 'all');
        $roomId = $request->query('room_id', 'all');

        $allRooms = Room::where('is_active', true)->orderBy('type')->orderBy('code')->get();

        $filteredRooms = $allRooms
            ->when(in_array($roomType, [Room::TYPE_LAB, Room::TYPE_KELAS], true), fn ($c) => $c->where('type', $roomType))
            ->when($roomId !== 'all' && is_numeric($roomId), fn ($c) => $c->where('id', (int) $roomId))
            ->values();

        $filteredRoomIds = $filteredRooms->pluck('id')->all();

        // Ambil tanggal terpilih (default hari kerja hari ini / Senin terdekat di bulan ini)
        $selectedDateParam = $request->query('selected_date');
        if ($selectedDateParam) {
            try {
                $selectedDate = Carbon::parse($selectedDateParam)->startOfDay();
            } catch (\Throwable) {
                $selectedDate = Carbon::today();
            }
        } else {
            $selectedDate = Carbon::today();
        }

        if ($selectedDate->isWeekend()) {
            $nextMon = $selectedDate->copy()->next(Carbon::MONDAY);
            $selectedDate = $nextMon->month === $monthStart->month ? $nextMon : $selectedDate->copy()->previous(Carbon::FRIDAY);
        }

        // Susun baris minggu (Senin s/d Jumat saja — 5 kolom)
        $gridStart = $monthStart->copy()->startOfWeek(Carbon::MONDAY);
        $gridEnd = $monthEnd->copy()->endOfWeek(Carbon::SUNDAY);

        $schedulesByDay = CourseSchedule::whereIn('room_id', $filteredRoomIds)
            ->get()
            ->groupBy('day_of_week');

        $bookingsByDate = Booking::whereIn('room_id', $filteredRoomIds)
            ->whereBetween('booking_date', [$gridStart->toDateString(), $gridEnd->toDateString()])
            ->whereIn('status', [Booking::STATUS_APPROVED, Booking::STATUS_PENDING])
            ->get()
            ->groupBy(fn (Booking $b) => $b->booking_date->toDateString());

        $weeks = [];
        $cursor = $gridStart->copy();

        while ($cursor->lte($gridEnd)) {
            $weekDays = [];
            $hasInMonthDay = false;

            for ($i = 0; $i < 5; $i++) { // Hanya Senin (0) sampai Jumat (4)
                $dayDate = $cursor->copy()->addDays($i);
                $inMonth = $dayDate->month === $monthStart->month;
                if ($inMonth) {
                    $hasInMonthDay = true;
                }

                $dayIso = $dayDate->dayOfWeekIso;
                $dateKey = $dayDate->toDateString();

                $courseCount = isset($schedulesByDay[$dayIso]) ? $schedulesByDay[$dayIso]->count() : 0;
                $bookingCount = isset($bookingsByDate[$dateKey]) ? $bookingsByDate[$dateKey]->count() : 0;

                $weekDays[] = [
                    'date' => $dayDate,
                    'date_str' => $dateKey,
                    'day_num' => $dayDate->day,
                    'in_month' => $inMonth,
                    'is_today' => $dayDate->isToday(),
                    'is_selected' => $dayDate->isSameDay($selectedDate),
                    'course_count' => $courseCount,
                    'booking_count' => $bookingCount,
                    'rooms_count' => count($filteredRoomIds),
                ];
            }

            if ($hasInMonthDay) {
                $weeks[] = $weekDays;
            }

            $cursor->addWeek();
        }

        // Rincian awal untuk tanggal yang sedang dipilih
        $selectedDayRooms = [];
        foreach ($filteredRooms as $room) {
            $selectedDayRooms[] = [
                'room' => $room,
                'timeline' => $this->conflictService->buildRoomDayTimeline($room, $selectedDate),
            ];
        }

        return [
            'monthLabel' => $monthStart->translatedFormat('F Y'),
            'weeks' => $weeks,
            'allRooms' => $allRooms,
            'roomType' => $roomType,
            'roomId' => $roomId,
            'selectedDate' => $selectedDate,
            'selectedDayRooms' => $selectedDayRooms,
        ];
    }
}
