<!-- Partial Kalender Grid 1 Bulan (Khusus 5 Hari: Senin s/d Jumat) + Panel Lihat Jam Kosong/Terisi -->
<div class="card-academic p-3 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h2 class="h5 fw-bold mb-0">
                <i class="bi bi-calendar3 text-purple me-2"></i>Kalender Ketersediaan Bulan {{ $monthLabel }}
            </h2>
            <small class="text-body-secondary">Pencatatan rentang 1 bulan • Hari operasional Senin – Jumat (07.30 – 17.00 WIB)</small>
        </div>

        <form method="GET" action="{{ $filterActionUrl }}" class="d-flex flex-wrap gap-2 align-items-center">
            <input type="hidden" name="selected_date" id="hiddenSelectedDate" value="{{ $selectedDate->toDateString() }}">
            <select name="room_type" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
                <option value="all" {{ $roomType === 'all' ? 'selected' : '' }}>Semua Kategori (Lab & Kelas)</option>
                <option value="lab" {{ $roomType === 'lab' ? 'selected' : '' }}>Ruang Lab Saja</option>
                <option value="kelas" {{ $roomType === 'kelas' ? 'selected' : '' }}>Ruang Kelas Saja</option>
            </select>

            <select name="room_id" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
                <option value="all" {{ $roomId === 'all' ? 'selected' : '' }}>Semua Ruangan</option>
                @foreach($allRooms as $r)
                    @if($roomType === 'all' || $r->type === $roomType)
                        <option value="{{ $r->id }}" {{ (string) $roomId === (string) $r->id ? 'selected' : '' }}>
                            [{{ $r->typeLabel() }}] {{ $r->code }} — {{ $r->name }}
                        </option>
                    @endif
                @endforeach
            </select>
        </form>
    </div>
</div>

<div class="row g-4">
    <!-- Grid Kalender 5 Kolom (Senin - Jumat) -->
    <div class="col-xl-7">
        <div class="calendar-grid-wrapper">
            <div class="calendar-grid-5 mb-2">
                <div class="calendar-day-header">Senin</div>
                <div class="calendar-day-header">Selasa</div>
                <div class="calendar-day-header">Rabu</div>
                <div class="calendar-day-header">Kamis</div>
                <div class="calendar-day-header">Jumat</div>
            </div>

            <div class="d-flex flex-column gap-2">
                @foreach($weeks as $week)
                    <div class="calendar-grid-5">
                        @foreach($week as $cell)
                            <div class="calendar-cell {{ !$cell['in_month'] ? 'outside-month' : '' }} {{ $cell['is_today'] ? 'is-today' : '' }} {{ $cell['is_selected'] ? 'selected-date' : '' }}"
                                 data-calendar-date="{{ $cell['date_str'] }}"
                                 onclick="loadCalendarDay('{{ $cell['date_str'] }}', this)">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="day-number fw-bold small">{{ $cell['day_num'] }}</span>
                                    <small class="text-body-secondary" style="font-size: 0.7rem;">{{ $cell['date']->translatedFormat('M') }}</small>
                                </div>

                                <div class="d-flex flex-column gap-1 mt-2">
                                    @if($cell['course_count'] > 0)
                                        <span class="badge badge-kuliah text-start text-truncate" style="font-size: 0.69rem;">
                                            <i class="bi bi-journal-bookmark-fill me-1"></i>{{ $cell['course_count'] }} Kuliah
                                        </span>
                                    @endif
                                    @if($cell['booking_count'] > 0)
                                        <span class="badge badge-status-approved text-start text-truncate" style="font-size: 0.69rem;">
                                            <i class="bi bi-calendar2-check me-1"></i>{{ $cell['booking_count'] }} Pinjaman
                                        </span>
                                    @endif
                                    @if($cell['course_count'] === 0 && $cell['booking_count'] === 0)
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 text-start" style="font-size: 0.69rem;">
                                            Kosong Penuh
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Menu Panel Rincian Jam Kosong & Jam Terisi -->
    <div class="col-xl-5">
        <div class="card-academic p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                <div>
                    <small class="text-body-secondary d-block">Rincian Jam Kosong & Terisi:</small>
                    <h3 class="h6 fw-bold mb-0 text-purple" id="selectedDateHeading">
                        {{ $selectedDate->translatedFormat('l, d F Y') }}
                    </h3>
                </div>
                @if(auth()->user()->isBorrower())
                    <a id="quickBookDateBtn"
                       href="{{ route('borrower.bookings.create', ['date' => $selectedDate->toDateString()]) }}"
                       class="btn btn-sm btn-purple">
                        <i class="bi bi-plus-lg me-1"></i>Pinjam Tanggal Ini
                    </a>
                @endif
            </div>

            <div id="dayDetailsPanel" class="d-flex flex-column gap-3" style="max-height: 620px; overflow-y: auto;">
                @foreach($selectedDayRooms as $item)
                    @php
                        $rm = $item['room'];
                        $tl = $item['timeline'];
                    @endphp
                    <div class="p-3 border rounded-3">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <div>
                                <span class="badge {{ $rm->type === 'lab' ? 'badge-kuliah' : 'text-bg-info' }}">
                                    {{ $rm->typeLabel() }}
                                </span>
                                <div class="fw-bold small mt-1">{{ $rm->code }} — {{ $rm->name }}</div>
                            </div>
                            <small class="text-body-secondary">{{ $rm->capacity }} kursi</small>
                        </div>

                        <!-- Slot Jam Kosong -->
                        <div class="mb-2">
                            <div class="small fw-semibold text-success mb-1"><i class="bi bi-check-circle me-1"></i>Jam Kosong:</div>
                            @if(empty($tl['free_slots']))
                                <span class="small text-danger">Penuh (07.30 – 17.00 terisi semua)</span>
                            @else
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach($tl['free_slots'] as $fs)
                                        @if(auth()->user()->isBorrower())
                                            <a href="{{ route('borrower.bookings.create', ['room_id' => $rm->id, 'date' => $selectedDate->toDateString(), 'start' => $fs['start'], 'end' => $fs['end']]) }}"
                                               class="btn btn-sm btn-outline-success py-0 px-2"
                                               style="font-size: 0.78rem;"
                                               title="Klik untuk ajukan peminjaman di jam ini">
                                                {{ $fs['start'] }} – {{ $fs['end'] }}
                                            </a>
                                        @else
                                            <span class="badge bg-success bg-opacity-10 text-success border">
                                                {{ $fs['start'] }} – {{ $fs['end'] }}
                                            </span>
                                        @endif
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <!-- Slot Jam Terisi -->
                        @if(!empty($tl['occupied']))
                            <div class="mt-2 pt-2 border-top">
                                <div class="small fw-semibold mb-1"><i class="bi bi-clock-history me-1"></i>Jam Terisi:</div>
                                <div class="d-flex flex-column gap-1">
                                    @foreach($tl['occupied'] as $occ)
                                        <div class="p-2 rounded-2 bg-purple-soft small">
                                            <div class="d-flex justify-content-between">
                                                <strong>{{ $occ['start'] }} – {{ $occ['end'] }}</strong>
                                                <span class="badge {{ $occ['category'] === 'kuliah' ? 'badge-kuliah' : 'badge-status-approved' }}">
                                                    {{ $occ['category_label'] }}
                                                </span>
                                            </div>
                                            <div>{{ $occ['title'] }}</div>
                                            <div class="text-body-secondary" style="font-size: 0.74rem;">Pemakai: {{ $occ['used_by'] }}</div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    async function loadCalendarDay(dateStr, cellEl) {
        document.querySelectorAll('.calendar-cell').forEach(c => c.classList.remove('selected-date'));
        if (cellEl) {
            cellEl.classList.add('selected-date');
        }

        const hiddenDate = document.getElementById('hiddenSelectedDate');
        if (hiddenDate) hiddenDate.value = dateStr;

        const quickBtn = document.getElementById('quickBookDateBtn');
        if (quickBtn) {
            quickBtn.href = `{{ auth()->user()->isBorrower() ? route('borrower.bookings.create') : '#' }}?date=` + encodeURIComponent(dateStr);
        }

        const params = new URLSearchParams({
            date: dateStr,
            room_type: '{{ $roomType }}',
            room_id: '{{ $roomId }}'
        });

        try {
            const res = await fetch(`{{ route('calendar.day-details') }}?` + params.toString(), {
                headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();

            document.getElementById('selectedDateHeading').textContent = data.formatted_date;
            const panel = document.getElementById('dayDetailsPanel');

            if (!data.rooms || data.rooms.length === 0) {
                panel.innerHTML = '<div class="text-center text-body-secondary p-4 small">Tidak ada ruangan pada filter ini.</div>';
                return;
            }

            let html = '';
            data.rooms.forEach(function (rm) {
                const badgeType = rm.type === 'lab' ? 'badge-kuliah' : 'text-bg-info';
                html += `<div class="p-3 border rounded-3">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <div>
                                    <span class="badge ${badgeType}">${rm.type_label}</span>
                                    <div class="fw-bold small mt-1">${rm.code} — ${rm.name}</div>
                                </div>
                                <small class="text-body-secondary">${rm.capacity} kursi</small>
                            </div>
                            <div class="mb-2">
                                <div class="small fw-semibold text-success mb-1"><i class="bi bi-check-circle me-1"></i>Jam Kosong:</div>`;

                if (!rm.free_slots || rm.free_slots.length === 0) {
                    html += `<span class="small text-danger">Penuh (07.30 – 17.00 terisi semua)</span>`;
                } else {
                    html += `<div class="d-flex flex-wrap gap-1">`;
                    rm.free_slots.forEach(function (fs) {
                        if (data.is_borrower) {
                            const bookUrl = `{{ auth()->user()->isBorrower() ? route('borrower.bookings.create') : '' }}?room_id=${rm.room_id}&date=${data.date}&start=${fs.start}&end=${fs.end}`;
                            html += `<a href="${bookUrl}" class="btn btn-sm btn-outline-success py-0 px-2" style="font-size:0.78rem;">${fs.start} – ${fs.end}</a>`;
                        } else {
                            html += `<span class="badge bg-success bg-opacity-10 text-success border">${fs.start} – ${fs.end}</span>`;
                        }
                    });
                    html += `</div>`;
                }
                html += `</div>`;

                if (rm.occupied && rm.occupied.length > 0) {
                    html += `<div class="mt-2 pt-2 border-top">
                                <div class="small fw-semibold mb-1"><i class="bi bi-clock-history me-1"></i>Jam Terisi:</div>
                                <div class="d-flex flex-column gap-1">`;
                    rm.occupied.forEach(function (occ) {
                        const occCls = occ.category === 'kuliah' ? 'badge-kuliah' : 'badge-status-approved';
                        html += `<div class="p-2 rounded-2 bg-purple-soft small">
                                    <div class="d-flex justify-content-between">
                                        <strong>${occ.start} – ${occ.end}</strong>
                                        <span class="badge ${occCls}">${occ.category_label}</span>
                                    </div>
                                    <div>${occ.title}</div>
                                    <div class="text-body-secondary" style="font-size:0.74rem;">Pemakai: ${occ.used_by}</div>
                                 </div>`;
                    });
                    html += `</div></div>`;
                }

                html += `</div>`;
            });

            panel.innerHTML = html;
        } catch (err) {
            console.error(err);
        }
    }
</script>
@endpush
