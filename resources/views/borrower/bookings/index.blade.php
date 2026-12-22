@extends('layouts.borrower')

@section('title', 'Status & Riwayat Peminjaman')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h5 fw-bold mb-1">Status Pengajuan & Riwayat Peminjaman Saya</h1>
        <p class="text-body-secondary small mb-0">Pantau verifikasi dari Bagian Sarpras, unduh bukti PDF, atau lakukan pembatalan</p>
    </div>
    <div class="d-flex gap-2 align-items-center">
        <form method="GET" action="{{ route('borrower.bookings.index') }}">
            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Semua Status</option>
                <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                <option value="approved" {{ $status === 'approved' ? 'selected' : '' }}>Disetujui</option>
                <option value="rejected" {{ $status === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                <option value="cancelled" {{ $status === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
        </form>
        <a href="{{ route('borrower.bookings.create') }}" class="btn btn-purple btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Pinjam Ruangan
        </a>
    </div>
</div>

<div class="row g-3">
    @forelse($bookings as $b)
        <div class="col-12">
            <div class="card-academic card-hover p-3 p-md-4">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                    <div>
                        <span class="badge bg-purple-soft me-1">{{ $b->booking_code }}</span>
                        <span class="badge {{ $b->room?->type === 'lab' ? 'badge-kuliah' : 'text-bg-info' }}">
                            {{ $b->room?->typeLabel() }}
                        </span>
                        <h2 class="h6 fw-bold mt-2 mb-0">{{ $b->room?->code }} — {{ $b->room?->name }}</h2>
                    </div>
                    <span class="badge {{ $b->statusBadgeClass() }} px-3 py-2">
                        {{ $b->statusLabel() }}
                    </span>
                </div>

                <div class="row g-2 small text-body-secondary mb-2">
                    <div class="col-md-4">
                        <i class="bi bi-calendar-event me-1 text-purple"></i>
                        <strong>{{ $b->booking_date->translatedFormat('l, d F Y') }}</strong>
                    </div>
                    <div class="col-md-4">
                        <i class="bi bi-clock me-1 text-purple"></i>
                        Pukul <strong>{{ $b->formattedTimeRange() }} WIB</strong>
                    </div>
                    <div class="col-md-4">
                        <i class="bi bi-people me-1 text-purple"></i>
                        Peserta: {{ $b->participants_count ? $b->participants_count . ' orang' : '-' }}
                    </div>
                </div>

                <div class="small mb-2">
                    <span class="fw-semibold">Keperluan:</span> {{ $b->purpose }}
                </div>

                @if($b->next_course_warning)
                    <div class="alert alert-warning py-2 px-3 small mb-2">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $b->next_course_warning }}
                    </div>
                @endif

                @if($b->status_note)
                    <div class="p-2 rounded-3 bg-purple-soft small mb-2">
                        <strong>Catatan / Keterangan Status:</strong> {{ $b->status_note }}
                    </div>
                @endif

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-2 border-top mt-2">
                    <small class="text-body-secondary">
                        Diajukan {{ $b->created_at->format('d/m/Y H:i') }}
                        @if($b->verifier)
                            • Diverifikasi oleh {{ $b->verifier->name }}
                        @endif
                    </small>

                    <div class="d-flex flex-wrap gap-2">
                        @if($b->status === \App\Models\Booking::STATUS_APPROVED)
                            <a href="{{ route('bookings.proof.print', $b) }}" target="_blank" class="btn btn-sm btn-outline-purple">
                                <i class="bi bi-printer me-1"></i>Cetak Bukti
                            </a>
                            <a href="{{ route('bookings.proof.pdf', $b) }}" class="btn btn-sm btn-purple">
                                <i class="bi bi-file-earmark-pdf-fill me-1"></i>Unduh PDF
                            </a>
                        @endif

                        @if($b->canBeCancelledBy(auth()->user()))
                            <button type="button" class="btn btn-sm btn-outline-danger"
                                    data-bs-toggle="modal" data-bs-target="#cancelBookingModal{{ $b->id }}">
                                <i class="bi bi-x-circle me-1"></i>Batalkan Peminjaman
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        @if($b->canBeCancelledBy(auth()->user()))
            <div class="modal fade" id="cancelBookingModal{{ $b->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <form class="modal-content" action="{{ route('borrower.bookings.cancel', $b) }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold text-danger">Konfirmasi Pembatalan Peminjaman</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p class="small">
                                Batalkan peminjaman <strong>{{ $b->booking_code }}</strong> untuk ruangan <strong>{{ $b->room?->name }}</strong> pada {{ $b->booking_date->format('d/m/Y') }} ({{ $b->formattedTimeRange() }})?
                                Slot ruangan akan langsung dikosongkan kembali.
                            </p>
                            <label class="form-label small fw-semibold">Alasan Pembatalan (Opsional)</label>
                            <input type="text" name="cancel_reason" class="form-control" placeholder="Contoh: Kegiatan dijadwalkan ulang">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                            <button type="submit" class="btn btn-sm btn-danger">Ya, Batalkan Sekarang</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    @empty
        <div class="col-12">
            <div class="card-academic p-5 text-center text-body-secondary">
                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                Belum ada data pengajuan peminjaman.
            </div>
        </div>
    @endforelse
</div>
@endsection
