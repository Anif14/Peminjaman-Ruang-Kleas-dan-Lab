@extends('layouts.admin')

@section('title', 'Jadwal Perkuliahan Utama')
@section('page_title', 'Jadwal Perkuliahan Utama (Ruang Kelas & Ruang Lab)')
@section('page_subtitle', 'Diatur oleh Bagian Akademik — otomatis menjadi prioritas utama dan mengunci slot kalender')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <form method="GET" action="{{ route('admin.schedules.index') }}" class="d-flex flex-wrap gap-2">
        <select name="day" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
            <option value="all" {{ $day === 'all' ? 'selected' : '' }}>Semua Hari (Senin – Jumat)</option>
            @foreach($days as $num => $label)
                <option value="{{ $num }}" {{ (string) $day === (string) $num ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>

        <select name="room_type" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
            <option value="all" {{ $roomType === 'all' ? 'selected' : '' }}>Semua Kategori (Lab & Kelas)</option>
            <option value="lab" {{ $roomType === 'lab' ? 'selected' : '' }}>Ruang Lab</option>
            <option value="kelas" {{ $roomType === 'kelas' ? 'selected' : '' }}>Ruang Kelas</option>
        </select>

        <select name="room_id" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
            <option value="all" {{ $roomId === 'all' ? 'selected' : '' }}>Semua Ruangan</option>
            @foreach($rooms as $r)
                <option value="{{ $r->id }}" {{ (string) $roomId === (string) $r->id ? 'selected' : '' }}>
                    [{{ $r->typeLabel() }}] {{ $r->code }} — {{ $r->name }}
                </option>
            @endforeach
        </select>
    </form>

    <button type="button" class="btn btn-purple btn-sm px-3" data-bs-toggle="modal" data-bs-target="#createScheduleModal">
        <i class="bi bi-calendar-plus me-1"></i>Input Jadwal Kuliah Utama
    </button>
</div>

<div class="card-academic p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead>
                <tr>
                    <th>Hari & Jam</th>
                    <th>Ruangan</th>
                    <th>Mata Kuliah</th>
                    <th>Kelas</th>
                    <th>Dosen Pengampu</th>
                    <th>Semester</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($schedules as $sc)
                    <tr>
                        <td>
                            <div class="fw-bold text-purple">{{ $sc->dayName() }}</div>
                            <div>{{ $sc->formattedTimeRange() }} WIB</div>
                        </td>
                        <td>
                            <span class="badge {{ $sc->room?->type === 'lab' ? 'badge-kuliah' : 'text-bg-info' }}">
                                {{ $sc->room?->typeLabel() }}
                            </span>
                            <div class="fw-semibold mt-1">{{ $sc->room?->code }} — {{ $sc->room?->name }}</div>
                        </td>
                        <td>
                            @if($sc->course_code)
                                <code class="me-1">{{ $sc->course_code }}</code>
                            @endif
                            <span class="fw-semibold">{{ $sc->course_name }}</span>
                        </td>
                        <td><span class="badge text-bg-secondary">{{ $sc->class_group }}</span></td>
                        <td>{{ $sc->lecturer_name }}</td>
                        <td>{{ $sc->semester_label }}</td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-outline-purple py-1 px-2"
                                    data-bs-toggle="modal" data-bs-target="#editScheduleModal{{ $sc->id }}">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-danger py-1 px-2"
                                    data-bs-toggle="modal" data-bs-target="#deleteScheduleModal{{ $sc->id }}">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>

                    <!-- Modal Edit Jadwal -->
                    <div class="modal fade" id="editScheduleModal{{ $sc->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <form class="modal-content" action="{{ route('admin.schedules.update', $sc) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">Ubah Jadwal Perkuliahan Utama</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body row g-3">
                                    <div class="col-md-8">
                                        <label class="form-label small fw-semibold">Pilih Ruang Kelas / Ruang Lab *</label>
                                        <select name="room_id" class="form-select" required>
                                            @foreach($rooms as $r)
                                                <option value="{{ $r->id }}" {{ $sc->room_id === $r->id ? 'selected' : '' }}>
                                                    [{{ $r->typeLabel() }}] {{ $r->code }} — {{ $r->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small fw-semibold">Hari Perkuliahan *</label>
                                        <select name="day_of_week" class="form-select" required>
                                            @foreach($days as $num => $label)
                                                <option value="{{ $num }}" {{ $sc->day_of_week === $num ? 'selected' : '' }}>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small fw-semibold">Kode MK</label>
                                        <input type="text" name="course_code" value="{{ $sc->course_code }}" class="form-control">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">Nama Mata Kuliah *</label>
                                        <input type="text" name="course_name" value="{{ $sc->course_name }}" class="form-control" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small fw-semibold">Kelas *</label>
                                        <input type="text" name="class_group" value="{{ $sc->class_group }}" class="form-control" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">Dosen Pengampu *</label>
                                        <input type="text" name="lecturer_name" value="{{ $sc->lecturer_name }}" class="form-control" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small fw-semibold">Jam Mulai (08:00-17:00) *</label>
                                        <input type="time" name="start_time" value="{{ substr($sc->start_time, 0, 5) }}" class="form-control" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small fw-semibold">Jam Selesai (08:00-17:00) *</label>
                                        <input type="time" name="end_time" value="{{ substr($sc->end_time, 0, 5) }}" class="form-control" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">Semester</label>
                                        <input type="text" name="semester_label" value="{{ $sc->semester_label }}" class="form-control">
                                    </div>
                                    <div class="col-12">
                                        <div class="p-3 rounded-3 bg-purple-soft">
                                            <label class="form-label small fw-bold mb-1">Keterangan Perubahan Jadwal *</label>
                                            <input type="text" name="confirmation_note" class="form-control form-control-sm" placeholder="Contoh: Penyesuaian jam kuliah semester berjalan" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-sm btn-purple">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Modal Hapus Jadwal -->
                    <div class="modal fade" id="deleteScheduleModal{{ $sc->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <form class="modal-content" action="{{ route('admin.schedules.destroy', $sc) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold text-danger">Hapus Jadwal Kuliah</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <p class="small">Hapus jadwal <strong>{{ $sc->course_name }} ({{ $sc->dayName() }}, {{ $sc->formattedTimeRange() }})</strong> di <strong>{{ $sc->room?->name }}</strong>?</p>
                                    <label class="form-label small fw-semibold">Keterangan Penghapusan *</label>
                                    <input type="text" name="confirmation_note" class="form-control" placeholder="Contoh: Kelas digabung / jadwal selesai" required>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-sm btn-danger">Ya, Hapus Jadwal</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-body-secondary">Belum ada jadwal perkuliahan utama untuk filter ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Jadwal Kuliah -->
<div class="modal fade" id="createScheduleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form class="modal-content" action="{{ route('admin.schedules.store') }}" method="POST">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Input Jadwal Perkuliahan Utama Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-8">
                    <label class="form-label small fw-semibold">Ruang Kelas / Ruang Lab *</label>
                    <select name="room_id" class="form-select" required>
                        <option value="">-- Pilih Ruangan --</option>
                        @foreach($rooms as $r)
                            <option value="{{ $r->id }}">[{{ $r->typeLabel() }}] {{ $r->code }} — {{ $r->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Hari (Senin – Jumat) *</label>
                    <select name="day_of_week" class="form-select" required>
                        @foreach($days as $num => $label)
                            <option value="{{ $num }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Kode MK</label>
                    <input type="text" name="course_code" class="form-control" placeholder="IF501">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Nama Mata Kuliah *</label>
                    <input type="text" name="course_name" class="form-control" placeholder="Contoh: Pemrograman Web" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Kelas *</label>
                    <input type="text" name="class_group" class="form-control" placeholder="TI-5A" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Dosen Pengampu *</label>
                    <input type="text" name="lecturer_name" class="form-control" placeholder="Nama lengkap dosen" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Jam Mulai (08:00-17:00) *</label>
                    <input type="time" name="start_time" value="08:00" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Jam Selesai (08:00-17:00) *</label>
                    <input type="time" name="end_time" value="10:30" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Semester</label>
                    <input type="text" name="semester_label" value="Ganjil 2026/2027" class="form-control">
                </div>
                <div class="col-12">
                    <div class="p-3 rounded-3 bg-purple-soft">
                        <label class="form-label small fw-bold mb-1"><i class="bi bi-shield-check me-1"></i>Keterangan Verifikasi Jadwal *</label>
                        <input type="text" name="confirmation_note" class="form-control form-control-sm" placeholder="Contoh: Jadwal resmi KRS Semester Ganjil" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-purple">Simpan Jadwal Kuliah</button>
            </div>
        </form>
    </div>
</div>
@endsection
