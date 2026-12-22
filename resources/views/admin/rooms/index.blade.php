@extends('layouts.admin')

@section('title', 'Data Ruang Lab & Ruang Kelas')
@section('page_title', 'Manajemen Data Ruang Lab & Ruang Kelas')
@section('page_subtitle', 'Kelola daftar ruangan kampus oleh Bagian Sarpras dengan pencatatan konfirmasi')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <form method="GET" action="{{ route('admin.rooms.index') }}" class="d-flex flex-wrap gap-2 align-items-center">
        <select name="type" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
            <option value="all" {{ $type === 'all' ? 'selected' : '' }}>Semua Kategori Ruangan</option>
            <option value="lab" {{ $type === 'lab' ? 'selected' : '' }}>Ruang Lab Saja</option>
            <option value="kelas" {{ $type === 'kelas' ? 'selected' : '' }}>Ruang Kelas Saja</option>
        </select>
        <div class="input-group input-group-sm" style="width: 250px;">
            <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Cari kode, nama, gedung...">
            <button class="btn btn-outline-purple" type="submit"><i class="bi bi-search"></i></button>
        </div>
    </form>

    <button type="button" class="btn btn-purple btn-sm px-3" data-bs-toggle="modal" data-bs-target="#createRoomModal">
        <i class="bi bi-plus-lg me-1"></i>Tambah Ruangan Baru
    </button>
</div>

<div class="row g-3 mb-4">
    @forelse($rooms as $room)
        <div class="col-md-6 col-xl-4">
            <div class="card-academic card-hover h-100 p-3 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <div>
                            <span class="badge {{ $room->type === 'lab' ? 'badge-kuliah' : 'text-bg-info' }} mb-1">
                                <i class="bi {{ $room->type === 'lab' ? 'bi-pc-display' : 'bi-easel2' }} me-1"></i>{{ $room->typeLabel() }}
                            </span>
                            <h2 class="h6 fw-bold mb-0">{{ $room->code }} — {{ $room->name }}</h2>
                        </div>
                        <span class="badge {{ $room->is_active ? 'badge-status-approved' : 'badge-status-cancelled' }}">
                            {{ $room->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>

                    <div class="small text-body-secondary mb-2">
                        <div><i class="bi bi-geo-alt me-1"></i>{{ $room->building ?: 'Gedung belum diisi' }} • Kapasitas: <strong>{{ $room->capacity }} kursi</strong></div>
                        @if($room->facilities)
                            <div class="mt-1"><i class="bi bi-tools me-1"></i>{{ $room->facilities }}</div>
                        @endif
                    </div>

                    @if($room->description)
                        <p class="small text-body-secondary mb-2">{{ $room->description }}</p>
                    @endif
                </div>

                <div class="pt-2 mt-2 border-top d-flex justify-content-between align-items-center">
                    <small class="text-body-secondary">
                        {{ $room->course_schedules_count }} Jadwal Kuliah • {{ $room->bookings_count }} Riwayat Pinjam
                    </small>
                    <div class="d-flex gap-1">
                        <button type="button" class="btn btn-sm btn-outline-purple py-1 px-2"
                                data-bs-toggle="modal" data-bs-target="#editRoomModal{{ $room->id }}">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-danger py-1 px-2"
                                data-bs-toggle="modal" data-bs-target="#deleteRoomModal{{ $room->id }}">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Edit Ruangan -->
        <div class="modal fade" id="editRoomModal{{ $room->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <form class="modal-content" action="{{ route('admin.rooms.update', $room) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Ubah Data Ruangan ({{ $room->code }})</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Kode Ruangan *</label>
                            <input type="text" name="code" value="{{ $room->code }}" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Kategori Ruangan *</label>
                            <select name="type" class="form-select" required>
                                <option value="lab" {{ $room->type === 'lab' ? 'selected' : '' }}>Ruang Lab</option>
                                <option value="kelas" {{ $room->type === 'kelas' ? 'selected' : '' }}>Ruang Kelas</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Kapasitas (Orang) *</label>
                            <input type="number" name="capacity" value="{{ $room->capacity }}" min="1" class="form-control" required>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label small fw-semibold">Nama Lengkap Ruangan *</label>
                            <input type="text" name="name" value="{{ $room->name }}" class="form-control" required>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold">Gedung / Lokasi</label>
                            <input type="text" name="building" value="{{ $room->building }}" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Fasilitas Ruangan</label>
                            <input type="text" name="facilities" value="{{ $room->facilities }}" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Deskripsi / Catatan Ruangan</label>
                            <textarea name="description" rows="2" class="form-control">{{ $room->description }}</textarea>
                        </div>
                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="activeRoom{{ $room->id }}" {{ $room->is_active ? 'checked' : '' }}>
                                <label class="form-check-label small fw-semibold" for="activeRoom{{ $room->id }}">Ruangan aktif dan dapat dipinjam</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="p-3 rounded-3 bg-purple-soft">
                                <label class="form-label small fw-bold mb-1"><i class="bi bi-shield-check me-1"></i>Konfirmasi & Keterangan Perubahan *</label>
                                <input type="text" name="confirmation_note" class="form-control form-control-sm" placeholder="Contoh: Pembaruan kapasitas kursi semester baru" required>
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

        <!-- Modal Hapus Ruangan -->
        <div class="modal fade" id="deleteRoomModal{{ $room->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <form class="modal-content" action="{{ route('admin.rooms.destroy', $room) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold text-danger">Konfirmasi Hapus Ruangan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p class="small mb-3">Anda yakin ingin menghapus <strong>{{ $room->code }} — {{ $room->name }}</strong>? Jadwal dan riwayat terkait ruangan ini akan ikut terhapus.</p>
                        <label class="form-label small fw-semibold">Alasan / Keterangan Penghapusan *</label>
                        <input type="text" name="confirmation_note" class="form-control" placeholder="Contoh: Ruangan dialihfungsikan permanen" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm btn-danger">Ya, Hapus Ruangan</button>
                    </div>
                </form>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card-academic p-5 text-center text-body-secondary">
                <i class="bi bi-door-closed fs-1 d-block mb-2"></i>
                Belum ada data ruangan yang sesuai filter.
            </div>
        </div>
    @endforelse
</div>

@if($recentLogs->isNotEmpty())
    <div class="card-academic p-3">
        <h3 class="h6 fw-bold mb-3"><i class="bi bi-clock-history text-purple me-2"></i>Log Verifikasi Perubahan Data Ruangan Terbaru</h3>
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0 small">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Petugas</th>
                        <th>Aksi</th>
                        <th>Keterangan Verifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentLogs as $log)
                        <tr>
                            <td class="text-body-secondary">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $log->user?->name ?? '-' }}</td>
                            <td class="fw-medium">{{ $log->action }}</td>
                            <td>{{ $log->confirmation_note }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

<!-- Modal Tambah Ruangan -->
<div class="modal fade" id="createRoomModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form class="modal-content" action="{{ route('admin.rooms.store') }}" method="POST">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Ruang Lab / Ruang Kelas Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Kode Ruangan *</label>
                    <input type="text" name="code" class="form-control" placeholder="Misal: LAB-AI / KLS-B201" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Kategori Ruangan *</label>
                    <select name="type" class="form-select" required>
                        <option value="lab">Ruang Lab</option>
                        <option value="kelas">Ruang Kelas</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Kapasitas (Orang) *</label>
                    <input type="number" name="capacity" value="35" min="1" class="form-control" required>
                </div>
                <div class="col-md-7">
                    <label class="form-label small fw-semibold">Nama Lengkap Ruangan *</label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Laboratorium Kecerdasan Buatan" required>
                </div>
                <div class="col-md-5">
                    <label class="form-label small fw-semibold">Gedung / Lantai</label>
                    <input type="text" name="building" class="form-control" placeholder="Contoh: Gedung Teknologi Lt. 3">
                </div>
                <div class="col-12">
                    <label class="form-label small fw-semibold">Fasilitas</label>
                    <input type="text" name="facilities" class="form-control" placeholder="Contoh: 35 PC GPU, Proyektor, AC">
                </div>
                <div class="col-12">
                    <label class="form-label small fw-semibold">Deskripsi Ruangan</label>
                    <textarea name="description" rows="2" class="form-control" placeholder="Keterangan peruntukan ruangan..."></textarea>
                </div>
                <input type="hidden" name="is_active" value="1">
                <div class="col-12">
                    <div class="p-3 rounded-3 bg-purple-soft">
                        <label class="form-label small fw-bold mb-1"><i class="bi bi-shield-check me-1"></i>Keterangan Verifikasi Penambahan Ruangan *</label>
                        <input type="text" name="confirmation_note" class="form-control form-control-sm" placeholder="Contoh: Penambahan ruang lab baru sesuai SK Sarpras" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-purple">Konfirmasi & Simpan Ruangan</button>
            </div>
        </form>
    </div>
</div>
@endsection
