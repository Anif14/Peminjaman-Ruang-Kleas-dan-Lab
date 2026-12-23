@extends('layouts.admin')

@section('title', 'Dashboard Pemakaian Ruangan')
@section('page_title', 'Dashboard Monitoring Pemakaian Ruang Lab & Kelas')
@section('page_subtitle', 'Pantau ruangan yang sedang dipakai, ruangan kosong, siapa pemakainya, serta status Peminjaman vs Jadwal Mata Kuliah')

@section('content')
<!-- Pintas Menu Input Data Sesuai Role Admin -->
<div class="card-academic p-3 mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div class="small">
        <span class="fw-bold text-purple"><i class="bi bi-lightning-charge-fill me-1"></i>Aksi Cepat {{ auth()->user()->roleLabel() }}:</span>
        @if(auth()->user()->role === \App\Models\User::ROLE_AKADEMIK)
            <span class="text-body-secondary">Kelola jadwal perkuliahan utama dan akun peminjam melalui tombol di kanan atau menu sidebar kiri.</span>
        @else
            <span class="text-body-secondary">Kelola data ruang Lab/Kelas dan persetujuan peminjaman melalui tombol di kanan atau menu sidebar kiri.</span>
        @endif
    </div>
    <div class="d-flex flex-wrap gap-2">
        @if(auth()->user()->role === \App\Models\User::ROLE_AKADEMIK)
            <a href="{{ route('admin.schedules.index') }}" class="btn btn-sm btn-purple">
                <i class="bi bi-calendar-plus me-1"></i>Input Jadwal Perkuliahan
            </a>
            <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-purple">
                <i class="bi bi-person-plus-fill me-1"></i>Buat Akun Mahasiswa / Dosen
            </a>
        @else
            <a href="{{ route('admin.rooms.index') }}" class="btn btn-sm btn-purple">
                <i class="bi bi-plus-lg me-1"></i>Tambah / Edit Ruang Lab & Kelas
            </a>
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-outline-purple">
                <i class="bi bi-clipboard2-check me-1"></i>Persetujuan Peminjaman
            </a>
        @endif
    </div>
</div>

<!-- Kartu Ringkasan Statistik -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="card-academic card-hover p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-body-secondary small">Total Ruangan Aktif</div>
                    <div class="h4 fw-bold mb-0 mt-1">{{ $stats['total_rooms'] }}</div>
                    <small class="text-purple">{{ $stats['total_labs'] }} Lab • {{ $stats['total_classes'] }} Kelas</small>
                </div>
                <div class="rounded-3 p-3 bg-purple-soft fs-4"><i class="bi bi-buildings"></i></div>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="card-academic card-hover p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-body-secondary small">Sesi Pemakaian Hari Ini</div>
                    <div class="h4 fw-bold mb-0 mt-1">{{ $stats['used_slots_today'] }}</div>
                    <small class="text-body-secondary">Kuliah Utama + Peminjaman</small>
                </div>
                <div class="rounded-3 p-3 bg-purple-soft fs-4"><i class="bi bi-calendar2-week"></i></div>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="card-academic card-hover p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-body-secondary small">Ruang Kosong Seharian</div>
                    <div class="h4 fw-bold mb-0 mt-1 text-success">{{ $stats['completely_free_rooms'] }}</div>
                    <small class="text-body-secondary">Pada {{ $targetDate->translatedFormat('l') }}</small>
                </div>
                <div class="rounded-3 p-3 bg-success bg-opacity-10 text-success fs-4"><i class="bi bi-door-open"></i></div>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="card-academic card-hover p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-body-secondary small">Menunggu Persetujuan</div>
                    <div class="h4 fw-bold mb-0 mt-1 text-warning">{{ $stats['pending_approvals'] }}</div>
                    @if(auth()->user()->role === \App\Models\User::ROLE_SARPRAS)
                        <a href="{{ route('admin.bookings.index', ['status' => 'pending']) }}" class="small text-purple text-decoration-none fw-semibold">Proses Sekarang →</a>
                    @else
                        <small class="text-body-secondary">Diverifikasi Sarpras</small>
                    @endif
                </div>
                <div class="rounded-3 p-3 bg-warning bg-opacity-15 text-warning fs-4"><i class="bi bi-hourglass-split"></i></div>
            </div>
        </div>
    </div>
</div>

<!-- Filter Hari (Senin - Jumat), Tanggal, & Kategori Ruangan -->
<div class="card-academic p-3 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex flex-wrap gap-1 align-items-center">
            <span class="small fw-semibold me-2"><i class="bi bi-funnel-fill text-purple me-1"></i>Filter Hari:</span>
            @foreach($weekDaysNav as $wd)
                <a href="{{ route('admin.dashboard', ['date' => $wd['date_str'], 'room_type' => $roomType]) }}"
                   class="btn btn-sm {{ $wd['is_active'] ? 'btn-purple' : 'btn-outline-purple' }}">
                    {{ $wd['day_name'] }} <small class="opacity-75">({{ $wd['label_date'] }})</small>
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('admin.dashboard') }}" class="d-flex flex-wrap gap-2 align-items-center">
            <input type="date" name="date" value="{{ $targetDate->toDateString() }}" class="form-control form-control-sm" style="width: auto;" onchange="this.form.submit()">
            <select name="room_type" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
                <option value="all" {{ $roomType === 'all' ? 'selected' : '' }}>Semua (Lab & Kelas)</option>
                <option value="lab" {{ $roomType === 'lab' ? 'selected' : '' }}>Ruang Lab Saja</option>
                <option value="kelas" {{ $roomType === 'kelas' ? 'selected' : '' }}>Ruang Kelas Saja</option>
            </select>
        </form>
    </div>
</div>

@if(auth()->user()->role === \App\Models\User::ROLE_SARPRAS && $pendingBookings->isNotEmpty())
    <!-- Panel Cepat Persetujuan Sarpras -->
    <div class="card-academic p-3 mb-4 border-warning">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h2 class="h6 fw-bold mb-0"><i class="bi bi-bell-fill text-warning me-2"></i>Pengajuan Menunggu Persetujuan Sarpras</h2>
            <a href="{{ route('admin.bookings.index', ['status' => 'pending']) }}" class="btn btn-sm btn-outline-purple">Lihat Semua Persetujuan</a>
        </div>
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0 small">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Peminjam</th>
                        <th>Ruangan</th>
                        <th>Tanggal & Jam</th>
                        <th>Keperluan</th>
                        <th class="text-end">Tindakan Cepat</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pendingBookings as $pb)
                        <tr>
                            <td><code>{{ $pb->booking_code }}</code></td>
                            <td>
                                <div class="fw-semibold">{{ $pb->user?->name }}</div>
                                <small class="text-body-secondary">{{ $pb->user?->roleLabel() }} ({{ $pb->user?->identityValue() }})</small>
                            </td>
                            <td>{{ $pb->room?->code }} — {{ $pb->room?->name }}</td>
                            <td>{{ $pb->booking_date->format('d/m/Y') }} • {{ $pb->formattedTimeRange() }}</td>
                            <td>
                                {{ \Illuminate\Support\Str::limit($pb->purpose, 45) }}
                                @if($pb->next_course_warning)
                                    <span class="badge text-bg-warning d-inline-block" title="{{ $pb->next_course_warning }}">Ada Matkul Berikutnya</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <form action="{{ route('admin.bookings.approve', $pb) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success py-0 px-2">Approve</button>
                                </form>
                                <a href="{{ route('admin.bookings.index', ['status' => 'pending']) }}" class="btn btn-sm btn-outline-danger py-0 px-2">Reject / Detail</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

<div class="row g-4">
    <!-- Daftar Pemakaian Ruangan: Siapa Pemakainya & Keterangan Peminjaman vs Jadwal Mata Kuliah -->
    <div class="col-lg-7">
        <div class="card-academic p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h2 class="h6 fw-bold mb-0"><i class="bi bi-list-check text-purple me-2"></i>Daftar Pemakaian Ruangan — {{ $targetDate->translatedFormat('l, d F Y') }}</h2>
                    <small class="text-body-secondary">Menampilkan siapa pemakainya serta status Jadwal Mata Kuliah Utama atau Sedang Dipinjam</small>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead>
                        <tr>
                            <th>Jam</th>
                            <th>Ruangan</th>
                            <th>Pemakai & Kegiatan</th>
                            <th>Keterangan Pemakaian</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($usedEntries as $entry)
                            <tr>
                                <td class="fw-bold text-nowrap">{{ $entry['start'] }} – {{ $entry['end'] }}</td>
                                <td>
                                    <span class="badge {{ $entry['room']->type === 'lab' ? 'badge-kuliah' : 'text-bg-info' }}">
                                        {{ $entry['room']->typeLabel() }}
                                    </span>
                                    <div class="fw-semibold mt-1">{{ $entry['room']->code }}</div>
                                    <div class="text-body-secondary" style="font-size: 0.75rem;">{{ $entry['room']->name }}</div>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $entry['title'] }}</div>
                                    <div class="text-body-secondary"><i class="bi bi-person me-1"></i>{{ $entry['used_by'] }}</div>
                                </td>
                                <td>
                                    @if($entry['category'] === 'kuliah')
                                        <span class="badge badge-kuliah">
                                            <i class="bi bi-journal-bookmark-fill me-1"></i>Jadwal Mata Kuliah Utama
                                        </span>
                                    @else
                                        <span class="badge {{ $entry['status'] === 'approved' ? 'badge-status-approved' : 'badge-status-pending' }}">
                                            <i class="bi bi-calendar2-check-fill me-1"></i>{{ $entry['category_label'] }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-body-secondary">
                                    Tidak ada jadwal perkuliahan maupun peminjaman pada hari ini — seluruh ruangan kosong.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Daftar Ruangan Kosong & Jam Kosong per Ruangan -->
    <div class="col-lg-5">
        <div class="card-academic p-3 p-md-4 h-100">
            <h2 class="h6 fw-bold mb-1"><i class="bi bi-door-open-fill text-success me-2"></i>Ketersediaan & Ruangan Kosong (07.30 – 17.00)</h2>
            <p class="text-body-secondary small mb-3">Rincian ruang kosong penuh maupun sisa slot jam kosong di hari {{ $targetDate->translatedFormat('l') }}</p>

            <div class="d-flex flex-column gap-2">
                @foreach($roomAvailability as $ra)
                    <div class="p-3 border rounded-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <div>
                                <span class="badge {{ $ra['room']->type === 'lab' ? 'badge-kuliah' : 'text-bg-info' }} me-1">
                                    {{ $ra['room']->typeLabel() }}
                                </span>
                                <strong>{{ $ra['room']->code }} — {{ $ra['room']->name }}</strong>
                            </div>
                            @if($ra['is_completely_free'])
                                <span class="badge badge-status-approved">Kosong Seharian</span>
                            @elseif(empty($ra['free_slots']))
                                <span class="badge badge-status-rejected">Penuh</span>
                            @else
                                <span class="badge bg-purple-soft">{{ count($ra['free_slots']) }} Slot Kosong</span>
                            @endif
                        </div>

                        <div class="small mt-2">
                            @if(empty($ra['free_slots']))
                                <span class="text-danger">Seluruh jam 07.30 – 17.00 sudah terisi.</span>
                            @else
                                <span class="text-body-secondary me-1">Jam Kosong:</span>
                                @foreach($ra['free_slots'] as $fs)
                                    <span class="badge border text-success bg-success bg-opacity-10 me-1 mb-1">
                                        {{ $fs['start'] }} – {{ $fs['end'] }}
                                    </span>
                                @endforeach
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
