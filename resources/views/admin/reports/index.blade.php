@extends('layouts.admin')

@section('title', 'Laporan & Cetak PDF')
@section('page_title', 'Laporan Rekap Peminjaman Ruang Lab & Kelas')
@section('page_subtitle', 'Cetak laporan resmi atau unduh ke dalam format PDF oleh Bagian Sarpras')

@section('content')
<div class="card-academic p-3 mb-4">
    <form method="GET" action="{{ route('admin.reports.index') }}" class="row g-2 align-items-end">
        <div class="col-sm-6 col-md-3">
            <label class="form-label small fw-semibold mb-1">Dari Tanggal</label>
            <input type="date" name="start_date" value="{{ $filters['start_date'] }}" class="form-control form-control-sm">
        </div>
        <div class="col-sm-6 col-md-3">
            <label class="form-label small fw-semibold mb-1">Sampai Tanggal</label>
            <input type="date" name="end_date" value="{{ $filters['end_date'] }}" class="form-control form-control-sm">
        </div>
        <div class="col-sm-6 col-md-2">
            <label class="form-label small fw-semibold mb-1">Kategori Ruang</label>
            <select name="room_type" class="form-select form-select-sm">
                <option value="all" {{ $filters['room_type'] === 'all' ? 'selected' : '' }}>Semua</option>
                <option value="lab" {{ $filters['room_type'] === 'lab' ? 'selected' : '' }}>Ruang Lab</option>
                <option value="kelas" {{ $filters['room_type'] === 'kelas' ? 'selected' : '' }}>Ruang Kelas</option>
            </select>
        </div>
        <div class="col-sm-6 col-md-2">
            <label class="form-label small fw-semibold mb-1">Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="all" {{ $filters['status'] === 'all' ? 'selected' : '' }}>Semua Status</option>
                <option value="approved" {{ $filters['status'] === 'approved' ? 'selected' : '' }}>Disetujui</option>
                <option value="pending" {{ $filters['status'] === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="rejected" {{ $filters['status'] === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                <option value="cancelled" {{ $filters['status'] === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
        </div>
        <div class="col-md-2 d-grid">
            <button type="submit" class="btn btn-sm btn-outline-purple">
                <i class="bi bi-funnel me-1"></i>Terapkan
            </button>
        </div>
    </form>
</div>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div class="small text-body-secondary">
        Ditemukan <strong>{{ $bookings->count() }}</strong> data peminjaman pada periode terpilih.
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.reports.print', $filters) }}" target="_blank" class="btn btn-sm btn-outline-purple">
            <i class="bi bi-printer me-1"></i>Tampilan Cetak
        </a>
        <a href="{{ route('admin.reports.pdf', $filters) }}" class="btn btn-sm btn-purple">
            <i class="bi bi-file-earmark-pdf-fill me-1"></i>Export Laporan PDF
        </a>
    </div>
</div>

<div class="card-academic p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Tanggal & Jam</th>
                    <th>Ruangan</th>
                    <th>Peminjam</th>
                    <th>Keperluan</th>
                    <th>Status</th>
                    <th class="text-end">Bukti</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $b)
                    <tr>
                        <td><code>{{ $b->booking_code }}</code></td>
                        <td>
                            <div class="fw-semibold">{{ $b->booking_date->format('d/m/Y') }}</div>
                            <div class="text-body-secondary">{{ $b->formattedTimeRange() }}</div>
                        </td>
                        <td>
                            <span class="badge {{ $b->room?->type === 'lab' ? 'badge-kuliah' : 'text-bg-info' }}">
                                {{ $b->room?->typeLabel() }}
                            </span>
                            <div class="fw-medium mt-1">{{ $b->room?->code }} — {{ $b->room?->name }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $b->user?->name }}</div>
                            <small class="text-body-secondary">{{ $b->user?->roleLabel() }} ({{ $b->user?->identityValue() }})</small>
                        </td>
                        <td>{{ $b->purpose }}</td>
                        <td><span class="badge {{ $b->statusBadgeClass() }}">{{ $b->statusLabel() }}</span></td>
                        <td class="text-end">
                            @if($b->status === \App\Models\Booking::STATUS_APPROVED)
                                <a href="{{ route('bookings.proof.pdf', $b) }}" class="btn btn-sm btn-outline-purple py-0 px-2" title="Unduh Bukti PDF">
                                    <i class="bi bi-file-earmark-pdf"></i>
                                </a>
                            @else
                                <span class="text-body-secondary">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-body-secondary">Tidak ada data peminjaman pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
