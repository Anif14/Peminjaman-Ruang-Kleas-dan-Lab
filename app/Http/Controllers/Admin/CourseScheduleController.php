<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\CourseSchedule;
use App\Models\Room;
use App\Services\ScheduleConflictService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CourseScheduleController extends Controller
{
    public function __construct(private readonly ScheduleConflictService $conflictService)
    {
    }

    public function index(Request $request): View
    {
        $day = $request->query('day', 'all');
        $roomType = $request->query('room_type', 'all');
        $roomId = $request->query('room_id', 'all');

        $rooms = Room::where('is_active', true)->orderBy('type')->orderBy('code')->get();

        $schedules = CourseSchedule::with('room')
            ->when(in_array((int) $day, [1, 2, 3, 4, 5], true), fn ($q) => $q->where('day_of_week', (int) $day))
            ->when(in_array($roomType, [Room::TYPE_LAB, Room::TYPE_KELAS], true), function ($q) use ($roomType) {
                $q->whereHas('room', fn ($rq) => $rq->where('type', $roomType));
            })
            ->when($roomId !== 'all' && is_numeric($roomId), fn ($q) => $q->where('room_id', (int) $roomId))
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        return view('admin.schedules.index', [
            'schedules' => $schedules,
            'rooms' => $rooms,
            'days' => CourseSchedule::DAYS,
            'day' => $day,
            'roomType' => $roomType,
            'roomId' => $roomId,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateSchedule($request);

        $timeCheckError = $this->validateHours($data['start_time'], $data['end_time']);
        if ($timeCheckError) {
            return back()->withInput()->with('error', $timeCheckError);
        }

        $conflict = $this->conflictService->findCourseConflict(
            (int) $data['room_id'],
            (int) $data['day_of_week'],
            $data['start_time'],
            $data['end_time']
        );

        if ($conflict) {
            return back()->withInput()->with(
                'error',
                'Jadwal kuliah bentrok di ruangan tersebut dengan mata kuliah "' . $conflict->course_name . '" (' . $conflict->formattedTimeRange() . ').'
            );
        }

        $schedule = CourseSchedule::create([
            'room_id' => $data['room_id'],
            'course_code' => $data['course_code'] ?? null,
            'course_name' => trim($data['course_name']),
            'lecturer_name' => trim($data['lecturer_name']),
            'class_group' => trim($data['class_group']),
            'day_of_week' => (int) $data['day_of_week'],
            'start_time' => $this->conflictService->toDatabaseTime($data['start_time']),
            'end_time' => $this->conflictService->toDatabaseTime($data['end_time']),
            'semester_label' => ($data['semester_label'] ?? null) ?: 'Ganjil 2026/2027',
            'notes' => $data['notes'] ?? null,
            'created_by' => Auth::id(),
        ]);

        ActivityLog::record(
            Auth::id(),
            'Input Jadwal Kuliah: ' . $schedule->course_name . ' (' . $schedule->dayName() . ' ' . $schedule->formattedTimeRange() . ')',
            'course_schedule',
            $schedule->id,
            $data['confirmation_note']
        );

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Jadwal perkuliahan "' . $schedule->course_name . '" berhasil disimpan ke kalender utama.');
    }

    public function update(Request $request, CourseSchedule $schedule): RedirectResponse
    {
        $data = $this->validateSchedule($request);

        $timeCheckError = $this->validateHours($data['start_time'], $data['end_time']);
        if ($timeCheckError) {
            return back()->withInput()->with('error', $timeCheckError);
        }

        $conflict = $this->conflictService->findCourseConflict(
            (int) $data['room_id'],
            (int) $data['day_of_week'],
            $data['start_time'],
            $data['end_time'],
            $schedule->id
        );

        if ($conflict) {
            return back()->withInput()->with(
                'error',
                'Perubahan jadwal bentrok dengan mata kuliah "' . $conflict->course_name . '" (' . $conflict->formattedTimeRange() . ').'
            );
        }

        $schedule->update([
            'room_id' => $data['room_id'],
            'course_code' => $data['course_code'] ?? null,
            'course_name' => trim($data['course_name']),
            'lecturer_name' => trim($data['lecturer_name']),
            'class_group' => trim($data['class_group']),
            'day_of_week' => (int) $data['day_of_week'],
            'start_time' => $this->conflictService->toDatabaseTime($data['start_time']),
            'end_time' => $this->conflictService->toDatabaseTime($data['end_time']),
            'semester_label' => ($data['semester_label'] ?? null) ?: 'Ganjil 2026/2027',
            'notes' => $data['notes'] ?? null,
        ]);

        ActivityLog::record(
            Auth::id(),
            'Ubah Jadwal Kuliah: ' . $schedule->course_name,
            'course_schedule',
            $schedule->id,
            $data['confirmation_note']
        );

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Jadwal perkuliahan "' . $schedule->course_name . '" berhasil diperbarui.');
    }

    public function destroy(Request $request, CourseSchedule $schedule): RedirectResponse
    {
        $data = $request->validate([
            'confirmation_note' => ['required', 'string', 'max:300'],
        ]);

        $label = $schedule->course_name . ' (' . $schedule->dayName() . ' ' . $schedule->formattedTimeRange() . ')';
        $scheduleId = $schedule->id;
        $schedule->delete();

        ActivityLog::record(
            Auth::id(),
            'Hapus Jadwal Kuliah: ' . $label,
            'course_schedule',
            $scheduleId,
            $data['confirmation_note']
        );

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Jadwal perkuliahan "' . $label . '" telah dihapus.');
    }

    private function validateSchedule(Request $request): array
    {
        return $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'course_code' => ['nullable', 'string', 'max:30'],
            'course_name' => ['required', 'string', 'max:150'],
            'lecturer_name' => ['required', 'string', 'max:150'],
            'class_group' => ['required', 'string', 'max:50'],
            'day_of_week' => ['required', 'integer', Rule::in([1, 2, 3, 4, 5])],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i'],
            'semester_label' => ['nullable', 'string', 'max:60'],
            'notes' => ['nullable', 'string', 'max:300'],
            'confirmation_note' => ['required', 'string', 'max:300'],
        ], [
            'day_of_week.in' => 'Jadwal perkuliahan hanya untuk hari Senin sampai Jumat.',
            'confirmation_note.required' => 'Keterangan verifikasi jadwal perkuliahan wajib diisi.',
        ]);
    }

    private function validateHours(string $start, string $end): ?string
    {
        if ($start >= $end) {
            return 'Jam selesai kuliah harus lebih besar daripada jam mulai.';
        }

        if ($start < ScheduleConflictService::OPEN_TIME || $end > ScheduleConflictService::CLOSE_TIME) {
            return 'Jam perkuliahan wajib berada dalam jam operasional 07.30 - 17.00.';
        }

        return null;
    }
}
