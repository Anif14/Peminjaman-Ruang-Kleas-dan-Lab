<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(Request $request): View
    {
        $type = $request->query('type', 'all');
        $search = trim((string) $request->query('q', ''));

        $rooms = Room::withCount(['courseSchedules', 'bookings'])
            ->when(in_array($type, [Room::TYPE_LAB, Room::TYPE_KELAS], true), fn ($q) => $q->where('type', $type))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('building', 'like', "%{$search}%");
                });
            })
            ->orderBy('type')
            ->orderBy('code')
            ->get();

        $recentLogs = ActivityLog::with('user')
            ->where('target_type', 'room')
            ->latest()
            ->limit(8)
            ->get();

        return view('admin.rooms.index', compact('rooms', 'type', 'search', 'recentLogs'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:30', 'unique:rooms,code'],
            'name' => ['required', 'string', 'max:150'],
            'type' => ['required', Rule::in([Room::TYPE_LAB, Room::TYPE_KELAS])],
            'building' => ['nullable', 'string', 'max:120'],
            'capacity' => ['required', 'integer', 'min:1', 'max:500'],
            'facilities' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
            'confirmation_note' => ['required', 'string', 'max:300'],
        ], [
            'code.unique' => 'Kode ruangan tersebut sudah terdaftar.',
            'confirmation_note.required' => 'Keterangan verifikasi penambahan ruangan wajib diisi.',
        ]);

        $room = Room::create([
            'code' => strtoupper(trim($data['code'])),
            'name' => trim($data['name']),
            'type' => $data['type'],
            'building' => $data['building'] ?? null,
            'capacity' => $data['capacity'],
            'facilities' => $data['facilities'] ?? null,
            'description' => $data['description'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLog::record(
            Auth::id(),
            'Tambah ' . $room->typeLabel() . ' (' . $room->code . ')',
            'room',
            $room->id,
            $data['confirmation_note']
        );

        return redirect()->route('admin.rooms.index')
            ->with('success', $room->typeLabel() . ' "' . $room->name . '" berhasil ditambahkan.');
    }

    public function update(Request $request, Room $room): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:30', Rule::unique('rooms', 'code')->ignore($room->id)],
            'name' => ['required', 'string', 'max:150'],
            'type' => ['required', Rule::in([Room::TYPE_LAB, Room::TYPE_KELAS])],
            'building' => ['nullable', 'string', 'max:120'],
            'capacity' => ['required', 'integer', 'min:1', 'max:500'],
            'facilities' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
            'confirmation_note' => ['required', 'string', 'max:300'],
        ], [
            'confirmation_note.required' => 'Keterangan perubahan data ruangan wajib diisi.',
        ]);

        $room->update([
            'code' => strtoupper(trim($data['code'])),
            'name' => trim($data['name']),
            'type' => $data['type'],
            'building' => $data['building'] ?? null,
            'capacity' => $data['capacity'],
            'facilities' => $data['facilities'] ?? null,
            'description' => $data['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        ActivityLog::record(
            Auth::id(),
            'Ubah ' . $room->typeLabel() . ' (' . $room->code . ')',
            'room',
            $room->id,
            $data['confirmation_note']
        );

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Data ruangan "' . $room->name . '" berhasil diperbarui.');
    }

    public function destroy(Request $request, Room $room): RedirectResponse
    {
        $data = $request->validate([
            'confirmation_note' => ['required', 'string', 'max:300'],
        ], [
            'confirmation_note.required' => 'Alasan penghapusan ruangan wajib diisi.',
        ]);

        $label = $room->typeLabel() . ' ' . $room->code . ' - ' . $room->name;
        $roomId = $room->id;
        $room->delete();

        ActivityLog::record(
            Auth::id(),
            'Hapus ' . $label,
            'room',
            $roomId,
            $data['confirmation_note']
        );

        return redirect()->route('admin.rooms.index')
            ->with('success', $label . ' telah dihapus.');
    }
}
