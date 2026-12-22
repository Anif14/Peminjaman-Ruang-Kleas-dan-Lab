<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\CourseSchedule;
use App\Models\Room;
use App\Services\ScheduleConflictService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly ScheduleConflictService $conflictService)
    {
    }

    public function index(Request $request): View
    {
        // Tentukan tanggal hari kerja (Senin - Jumat) yang dipantau
        $requestedDate = $request->query('date');
        $selectedDay = $request->query('day');

        $weekStart = Carbon::today()->isWeekend()
            ? Carbon::today()->next(Carbon::MONDAY)
            : Carbon::today()->startOfWeek(Carbon::MONDAY);

        if ($requestedDate) {
            try {
                $targetDate = Carbon::parse($requestedDate)->startOfDay();
                if ($targetDate->isWeekend()) {
                    $targetDate = $targetDate->next(Carbon::MONDAY);
                }
            } catch (\Throwable) {
                $targetDate = $weekStart->copy();
            }
        } elseif ($selectedDay && in_array((int) $selectedDay, [1, 2, 3, 4, 5], true)) {
            $targetDate = $weekStart->copy()->addDays((int) $selectedDay - 1);
        } else {
            $targetDate = Carbon::today()->isWeekend() ? $weekStart->copy() : Carbon::today();
        }

        $activeDayIso = $targetDate->dayOfWeekIso;
        $roomType = $request->query('room_type', 'all');

        $rooms = Room::where('is_active', true)
            ->when(in_array($roomType, [Room::TYPE_LAB, Room::TYPE_KELAS], true), fn ($q) => $q->where('type', $roomType))
            ->orderBy('type')
            ->orderBy('code')
            ->get();

        $usedEntries = [];
        $roomAvailability = [];
        $completelyFreeRoomsCount = 0;

        foreach ($rooms as $room) {
            $timeline = $this->conflictService->buildRoomDayTimeline($room, $targetDate);

            if (empty($timeline['occupied'])) {
                $completelyFreeRoomsCount++;
            }

            foreach ($timeline['occupied'] as $occ) {
                $usedEntries[] = array_merge($occ, [
                    'room' => $room,
                ]);
            }

            $roomAvailability[] = [
                'room' => $room,
                'is_completely_free' => empty($timeline['occupied']),
                'occupied_count' => count($timeline['occupied']),
                'free_slots' => $timeline['free_slots'],
                'occupied' => $timeline['occupied'],
            ];
        }

        usort($usedEntries, fn ($a, $b) => strcmp($a['start'], $b['start']));

        $pendingBookings = Booking::with(['user', 'room'])
            ->where('status', Booking::STATUS_PENDING)
            ->orderBy('booking_date')
            ->orderBy('start_time')
            ->limit(6)
            ->get();

        // Daftar tombol filter cepat Senin-Jumat pada minggu dari tanggal terpilih
        $mondayOfSelectedWeek = $targetDate->copy()->startOfWeek(Carbon::MONDAY);
        $weekDaysNav = [];
        foreach (CourseSchedule::DAYS as $num => $name) {
            $d = $mondayOfSelectedWeek->copy()->addDays($num - 1);
            $weekDaysNav[] = [
                'day_num' => $num,
                'day_name' => $name,
                'date_str' => $d->toDateString(),
                'label_date' => $d->format('d M'),
                'is_active' => $d->isSameDay($targetDate),
            ];
        }

        $stats = [
            'total_rooms' => Room::where('is_active', true)->count(),
            'total_labs' => Room::where('is_active', true)->where('type', Room::TYPE_LAB)->count(),
            'total_classes' => Room::where('is_active', true)->where('type', Room::TYPE_KELAS)->count(),
            'used_slots_today' => count($usedEntries),
            'completely_free_rooms' => $completelyFreeRoomsCount,
            'pending_approvals' => Booking::where('status', Booking::STATUS_PENDING)->count(),
        ];

        return view('admin.dashboard', compact(
            'targetDate',
            'activeDayIso',
            'roomType',
            'weekDaysNav',
            'usedEntries',
            'roomAvailability',
            'pendingBookings',
            'stats'
        ));
    }
}
