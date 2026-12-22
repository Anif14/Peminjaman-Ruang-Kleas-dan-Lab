@extends('layouts.admin')

@section('title', 'Persetujuan & Pembatalan Peminjaman')
@section('page_title', 'Persetujuan & Pembatalan Peminjaman Ruangan')
@section('page_subtitle', 'Verifikasi terpusat oleh Bagian Sarpras (Pola A) untuk Ruang Lab maupun Ruang Kelas')

@section('content')
<div class="card-academic p-3 mb-4">
    <form method="GET" action="{{ route('admin.bookings.index') }}" class="row g-2 align-items-center">
        <div class="col-sm-4 col-md-3">
            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Semua Status Pengajuan</option>
                <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Menunggu Persetujuan (Pending)</option>
                <option value="approved" {{ $status === 'approved' ? 'selected' : '' }}>Disetujui (Approved)</option>
                <option value="rejected" {{ $status === 'rejected' ? 'selected' : '' }}>Ditolak (Rejected)</option>
                <option value="cancelled" {{ $status === 'cancelled' ? 'selected' : '' }}>Dibatalkan (Cancelled)</option>
            </select>
        </div>
        <div class="col-sm-4 col-md-3">
            <select name="room_type" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="all" {{ $roomType === 'all' ? 'selected' : '' }}>Semua Kategori (Lab & Kelas)</option>
                <option value="lab" {{ $roomType === 'lab' ? 'selected' : '' }}>Ruang Lab</option>
                <option value="kelas" {{ $roomType === 'kelas' ? 'selected' : '' }}>Ruang Kelas</option>
            </select>
        </div>
        <div class="col-sm-4 col-md-3">
            <select name="day" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="all" {{ $day === 'all' ? 'selected' : '' }}>Filter Hari (Senin – Jumat)</option>
                @foreach($days as $num => $label)
                    <option value="{{ $num }}" {{ (string) $day === (string) $num ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 text-md-end">
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-outline-secondary">Reset Filter</a>
        </div>
    </form>
</div>

<div class="d-flex flex-column gap-3">
    @forelse($bookings as $b)
        <div class="card-academic p-3 p-md-4">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                <div>
                    <span class="badge bg-purple-soft me-1">{{ $b->booking_code }}</span>
                    <span class="badge {{ $b->room?->type === 'lab' ? 'badge-kuliah' : 'text-bg-info' }} me-1">
                        {{ $b->room?->typeLabel() }}
                    </span>
                    <span class="badge text-bg-secondary">{{ $b->user?->roleLabel() }}</span>
                    <h2 class="h6 fw-bold mt-2 mb-0">{{ $b->room?->code }} — {{ $b->room?->name }}</h2>
                </div>
                <span class="badge {{ $b->statusBadgeClass() }} px-3 py-2">{{ $b->statusLabel() }}</span>
            </div>

            <div class="row g-2 small mb-2">
                <div class="col-md-4">
                    <span class="text-body-secondary">Peminjam:</span>
                    <div class="fw-semibold">
                        {{ $b->user?->name }}
                        ({{ $b->user?->identityLabel() }}: <code>{{ $b->user?->identityValue() }}</code>)
                    </div>
                </div>
                <div class="col-md-4">
                    <span class="text-body-secondary">Hari & Tanggal:</span>
                    <div class="fw-semibold">{{ $b->booking_date->translatedFormat('l, d F Y') }}</div>
                </div>
                <div class="col-md-4">
                    <span class="text-body-secondary">Jam Peminjaman:</span>
                    <div class="fw-semibold text-purple">{{ $b->formattedTimeRange() }} WIB</div>
                </div>
            </div>

            <div class="small mb-2">
                <span class="text-body-secondary">Keperluan:</span> <strong>{{ $b->purpose }}</strong>
                @if($b->participants_count)
                    <span class="text-body-secondary">({{ $b->participants_count }} peserta)</span>
                @endif
            </div>

            @if($b->next_course_warning)
                <div class="alert alert-warning py-2 px-3 small mb-2">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $b->next_course_warning }}
                </div>
            @endif

            @if($b->status_note)
                <div class="small p-2 rounded-3 bg-purple-soft mb-2">
                    <strong>Keterangan Status:</strong> {{ $b->status_note }}
                </div>
            @endif

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-2 border-top mt-2">
                <small class="text-body-secondary">Diajukan {{ $b->created_at->format('d/m/Y H:i') }}</small>

                <div class="d-flex flex-wrap gap-2">
                    @if($b->status === \App\Models\Booking::STATUS_PENDING)
                        <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#approveModal{{ $b->id }}">
                            <i class="bi bi-check-lg me-1"></i>Approve
                        </button>
                        <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $b->id }}">
                            <i class="bi bi-x-lg me-1"></i>Reject
                        </button>
                    @endif

                    @if($b->status === \App\Models\Booking::STATUS_APPROVED)
                        <a href="{{ route('bookings.proof.print', $b) }}" target="_blank" class="btn btn-sm btn-outline-purple">
                            <i class="bi bi-printer me-1"></i>Cetak Bukti
                        </a>
                        <a href="{{ route('bookings.proof.pdf', $b) }}" class="btn btn-sm btn-purple">
                            <i class="bi bi-file-earmark-pdf-fill me-1"></i>PDF
                        </a>
                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#adminCancelModal{{ $b->id }}">
                            <i class="bi bi-slash-circle me-1"></i>Batalkan
                        </button>
                    @endif
                </div>
            </div>
        </div>

        <!-- Modal Approve -->
        @if($b->status === \App\Models\Booking::STATUS_PENDING)
            <div class="modal fade" id="approveModal{{ $b->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <form class="modal-content" action="{{ route('admin.bookings.approve', $b) }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold text-success">Setujui Peminjaman ({{ $b->booking_code }})</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p class="small">Setujui peminjaman <strong>{{ $b->room?->name }}</strong> oleh <strong>{{ $b->user?->name }}</strong> pada {{ $b->booking_date->format('d/m/Y') }} ({{ $b->formattedTimeRange() }})?</p>
                            <label class="form-label small fw-semibold">Catatan Persetujuan untuk Peminjam (Opsional)</label>
                            <input type="text" name="status_note" class="form-control" placeholder="Contoh: Disetujui, ambil kunci di loket Sarpras">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-sm btn-success">Ya, Setujui (Approve)</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Modal Reject -->
            <div class="modal fade" id="rejectModal{{ $b->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <form class="modal-content" action="{{ route('admin.bookings.reject', $b) }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold text-danger">Tolak Peminjaman ({{ $b->booking_code }})</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p class="small">Tolak pengajuan <strong>{{ $b->booking_code }}</strong> dari <strong>{{ $b->user?->name }}</strong>?</p>
                            <label class="form-label small fw-semibold">Alasan Penolakan (Wajib) *</label>
                            <textarea name="status_note" rows="2" class="form-control" placeholder="Contoh: Ruangan sedang dalam pemeliharaan jaringan" required></textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-sm btn-danger">Tolak Pengajuan (Reject)</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        @if($b->status === \App\Models\Booking::STATUS_APPROVED)
            <div class="modal fade" id="adminCancelModal{{ $b->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <form class="modal-content" action="{{ route('admin.bookings.cancel', $b) }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold text-danger">Batalkan Peminjaman Disetujui</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <label class="form-label small fw-semibold">Alasan Pembatalan dari Sarpras *</label>
                            <textarea name="status_note" rows="2" class="form-control" placeholder="Jelaskan alasan pembatalan..." required></textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                            <button type="submit" class="btn btn-sm btn-danger">Konfirmasi Pembatalan</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    @empty
        <div class="card-academic p-5 text-center text-body-secondary">
            <i class="bi bi-clipboard2-x fs-1 d-block mb-2"></i>
            Tidak ada data pengajuan peminjaman pada filter ini.
        </div>
    @endforelse
</div>
@endsection
