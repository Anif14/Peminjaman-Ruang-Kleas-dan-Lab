@extends('layouts.borrower')

@section('title', 'Ajukan Peminjaman Ruangan')

@section('content')
<div class="row g-4">
    <!-- Kolom Form Pengajuan -->
    <div class="col-lg-7">
        <div class="card-academic p-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h1 class="h5 fw-bold mb-1">Form Pengajuan Peminjaman Ruang Lab / Kelas</h1>
                    <p class="text-body-secondary small mb-0">
                        Operasional Senin – Jumat (07.30 – 17.00 WIB) • Tanpa batas durasi selama tidak bentrok jadwal
                    </p>
                </div>
                <span class="badge bg-purple-soft">{{ $user->roleLabel() }}</span>
            </div>

            <form action="{{ route('borrower.bookings.store') }}" method="POST" id="bookingForm">
                @csrf

                <!-- Identitas Peminjam (Otomatis Terhubung dengan Akun Login) -->
                <div class="p-3 rounded-3 bg-purple-soft mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <div class="small text-body-secondary">Identitas Peminjam (Terisi Otomatis dari Akun Login):</div>
                        <div class="fw-bold">
                            {{ $user->name }}
                            <span class="mx-1">•</span>
                            @if($user->role === \App\Models\User::ROLE_MAHASISWA)
                                NIM: <code>{{ $user->nim }}</code>
                            @else
                                NIDN / NIP: <code>{{ $user->nidn_nip }}</code>
                            @endif
                        </div>
                    </div>
                    <span class="badge badge-status-approved"><i class="bi bi-patch-check-fill me-1"></i>Akun Terdaftar</span>
                </div>

                <!-- Pilihan Kategori & Ruangan -->
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label for="roomCategoryFilter" class="form-label small fw-semibold">Filter Kategori</label>
                        <select id="roomCategoryFilter" class="form-select">
                            <option value="all">Semua (Lab & Kelas)</option>
                            <option value="lab">Ruang Lab Saja</option>
                            <option value="kelas">Ruang Kelas Saja</option>
                        </select>
                    </div>
                    <div class="col-md-8">
                        <label for="room_id" class="form-label small fw-semibold">Pilih Ruang Lab / Ruang Kelas *</label>
                        <select name="room_id" id="room_id" class="form-select" required>
                            <option value="">-- Pilih Ruangan --</option>
                            @foreach($rooms as $r)
                                <option value="{{ $r->id }}"
                                        data-room-type="{{ $r->type }}"
                                        {{ (string) old('room_id', $selectedRoomId) === (string) $r->id ? 'selected' : '' }}>
                                    [{{ $r->typeLabel() }}] {{ $r->code }} — {{ $r->name }} (Kapasitas {{ $r->capacity }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Tanggal & Rentang Jam -->
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label for="booking_date" class="form-label small fw-semibold">Tanggal (Senin – Jumat) *</label>
                        <input type="date"
                               id="booking_date"
                               name="booking_date"
                               value="{{ old('booking_date', $defaultDate) }}"
                               min="{{ now()->toDateString() }}"
                               max="{{ $maxDate }}"
                               class="form-control"
                               required>
                    </div>
                    <div class="col-md-4">
                        <label for="start_time" class="form-label small fw-semibold">Jam Mulai (07:30 – 17:00) *</label>
                        <input type="time"
                               id="start_time"
                               name="start_time"
                               value="{{ old('start_time', $defaultStart) }}"
                               class="form-control"
                               required>
                    </div>
                    <div class="col-md-4">
                        <label for="end_time" class="form-label small fw-semibold">Jam Selesai (07:30 – 17:00) *</label>
                        <input type="time"
                               id="end_time"
                               name="end_time"
                               value="{{ old('end_time', $defaultEnd) }}"
                               class="form-control"
                               required>
                    </div>
                </div>

                <!-- Area Live Status Validasi & Pemberitahuan Otomatis Jadwal Kuliah Berikutnya -->
                <div id="liveSlotFeedback" class="mb-3" style="display: none;"></div>
                <div id="nextCourseWarningBox" class="alert alert-warning border-warning d-none align-items-start gap-2 small mb-3" role="alert">
                    <i class="bi bi-exclamation-triangle-fill fs-5 mt-1 flex-shrink-0"></i>
                    <div>
                        <div class="fw-bold mb-1">Pemberitahuan Jadwal Perkuliahan Berikutnya!</div>
                        <div id="nextCourseWarningText"></div>
                    </div>
                </div>

                <!-- Jumlah Peserta & Keperluan -->
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label for="participants_count" class="form-label small fw-semibold">Estimasi Peserta</label>
                        <input type="number"
                               id="participants_count"
                               name="participants_count"
                               value="{{ old('participants_count') }}"
                               min="1"
                               max="500"
                               class="form-control"
                               placeholder="Contoh: 25">
                    </div>
                    <div class="col-md-8">
                        <label for="purpose" class="form-label small fw-semibold">Keperluan Peminjaman *</label>
                        <textarea id="purpose"
                                  name="purpose"
                                  rows="3"
                                  class="form-control"
                                  placeholder="Jelaskan kegiatan secara spesifik, contoh: Kelas Pengganti Basis Data TI-3B / Praktikum Mandiri"
                                  required>{{ old('purpose') }}</textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center gap-2">
                    <a href="{{ route('borrower.calendar') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-calendar3 me-1"></i>Lihat Kalender 1 Bulan
                    </a>
                    <button type="submit" id="submitBookingBtn" class="btn btn-purple px-4">
                        <i class="bi bi-send-check-fill me-2"></i>Kirim Pengajuan ke Sarpras
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Kolom Informasi Ketersediaan Jam Kosong & Jadwal Hari Tersebut -->
    <div class="col-lg-5">
        <div class="card-academic p-4 h-100">
            <h2 class="h6 fw-bold mb-1"><i class="bi bi-clock-fill text-purple me-2"></i>Rincian Jam Kosong & Terisi (07.30 – 17.00)</h2>
            <p class="text-body-secondary small mb-3">Otomatis diperbarui sesuai ruangan dan tanggal yang Anda pilih</p>

            <div id="timelineContainer" class="small">
                <div class="p-4 text-center text-body-secondary border rounded-3">
                    <i class="bi bi-door-open fs-3 d-block mb-1"></i>
                    Pilih ruangan dan tanggal untuk melihat jam kosong serta jadwal perkuliahan hari tersebut.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const categoryFilter = document.getElementById('roomCategoryFilter');
        const roomSelect = document.getElementById('room_id');
        const dateInput = document.getElementById('booking_date');
        const startInput = document.getElementById('start_time');
        const endInput = document.getElementById('end_time');
        const feedbackBox = document.getElementById('liveSlotFeedback');
        const warningBox = document.getElementById('nextCourseWarningBox');
        const warningText = document.getElementById('nextCourseWarningText');
        const timelineBox = document.getElementById('timelineContainer');
        const submitBtn = document.getElementById('submitBookingBtn');

        categoryFilter.addEventListener('change', function () {
            const val = this.value;
            Array.from(roomSelect.options).forEach(function (opt) {
                if (!opt.value) return;
                const rType = opt.getAttribute('data-room-type');
                opt.hidden = (val !== 'all' && rType !== val);
            });
            if (roomSelect.selectedOptions[0] && roomSelect.selectedOptions[0].hidden) {
                roomSelect.value = '';
            }
            checkSlotLive();
        });

        async function checkSlotLive() {
            const roomId = roomSelect.value;
            const dateVal = dateInput.value;
            const startVal = startInput.value;
            const endVal = endInput.value;

            warningBox.classList.add('d-none');
            warningBox.classList.remove('d-flex');

            if (!roomId || !dateVal) {
                feedbackBox.style.display = 'none';
                return;
            }

            const params = new URLSearchParams({
                room_id: roomId,
                booking_date: dateVal,
                start_time: startVal,
                end_time: endVal
            });

            try {
                const res = await fetch(`{{ route('borrower.bookings.check-slot') }}?` + params.toString(), {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await res.json();

                renderTimeline(data.timeline);

                feedbackBox.style.display = 'block';
                if (!data.valid) {
                    feedbackBox.className = 'alert alert-danger py-2 px-3 small mb-3';
                    feedbackBox.innerHTML = `<i class="bi bi-x-octagon-fill me-2"></i>${data.message}`;
                } else {
                    feedbackBox.className = 'alert alert-success py-2 px-3 small mb-3';
                    feedbackBox.innerHTML = `<i class="bi bi-check-circle-fill me-2"></i>${data.message || 'Slot tersedia.'}`;

                    if (data.has_next_course && data.next_course_message) {
                        warningText.textContent = data.next_course_message;
                        warningBox.classList.remove('d-none');
                        warningBox.classList.add('d-flex');
                    }
                }
            } catch (e) {
                feedbackBox.style.display = 'none';
            }
        }

        function renderTimeline(timeline) {
            if (!timeline) return;

            let html = '<div class="mb-3"><div class="fw-semibold mb-2 text-success"><i class="bi bi-check2-circle me-1"></i>Jam Kosong Tersedia:</div>';
            if (!timeline.free_slots || timeline.free_slots.length === 0) {
                html += '<div class="text-body-secondary">Tidak ada slot kosong (atau hari akhir pekan Sabtu/Minggu).</div>';
            } else {
                html += '<div class="d-flex flex-wrap gap-2">';
                timeline.free_slots.forEach(function (slot) {
                    html += `<button type="button" class="btn btn-sm btn-outline-success py-1 px-2" onclick="applyFreeSlot('${slot.start}','${slot.end}')" title="Klik untuk memakai jam ini">
                                <i class="bi bi-plus-circle me-1"></i>${slot.start} – ${slot.end}
                             </button>`;
                });
                html += '</div><small class="text-body-secondary d-block mt-1">Klik salah satu jam kosong di atas untuk mengisi jam otomatis.</small>';
            }
            html += '</div><hr>';

            html += '<div><div class="fw-semibold mb-2"><i class="bi bi-list-ul me-1"></i>Jadwal Terisi di Tanggal Ini:</div>';
            if (!timeline.occupied || timeline.occupied.length === 0) {
                html += '<div class="p-3 rounded-3 bg-purple-soft text-center">Seluruh jam (07.30 – 17.00) masih kosong di ruangan ini.</div>';
            } else {
                html += '<div class="d-flex flex-column gap-2">';
                timeline.occupied.forEach(function (item) {
                    const badgeCls = item.category === 'kuliah' ? 'badge-kuliah' : 'badge-status-approved';
                    html += `<div class="p-2 border rounded-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong>${item.start} – ${item.end}</strong>
                                    <span class="badge ${badgeCls}">${item.category_label}</span>
                                </div>
                                <div class="fw-medium mt-1">${item.title}</div>
                                <div class="text-body-secondary" style="font-size:0.78rem;">Pemakai: ${item.used_by}</div>
                             </div>`;
                });
                html += '</div>';
            }
            html += '</div>';

            timelineBox.innerHTML = html;
        }

        window.applyFreeSlot = function (start, end) {
            startInput.value = start;
            endInput.value = end;
            checkSlotLive();
        };

        [roomSelect, dateInput, startInput, endInput].forEach(function (el) {
            el.addEventListener('change', checkSlotLive);
            el.addEventListener('input', checkSlotLive);
        });

        if (roomSelect.value && dateInput.value) {
            checkSlotLive();
        }
    })();
</script>
@endpush
