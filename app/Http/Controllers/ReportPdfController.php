<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ReportPdfController extends Controller
{
    /**
     * Halaman Laporan Rekap Peminjaman untuk Sarpras.
     */
    public function index(Request $request): View
    {
        [$bookings, $filters] = $this->queryReportBookings($request);
        $rooms = Room::orderBy('type')->orderBy('code')->get();

        return view('admin.reports.index', compact('bookings', 'filters', 'rooms'));
    }

    /**
     * Export PDF Laporan Rekap untuk Sarpras (DomPDF).
     */
    public function exportReportPdf(Request $request): Response
    {
        [$bookings, $filters] = $this->queryReportBookings($request);

        $pdf = Pdf::loadView('pdf.report_bookings', [
            'bookings' => $bookings,
            'filters' => $filters,
            'printedBy' => Auth::user(),
            'isPdf' => true,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('Laporan-Peminjaman-Ruang-' . now()->format('Ymd-His') . '.pdf');
    }

    /**
     * Tampilan Cetak Browser (Print View) Laporan Rekap.
     */
    public function printReport(Request $request): View
    {
        [$bookings, $filters] = $this->queryReportBookings($request);

        return view('pdf.report_bookings', [
            'bookings' => $bookings,
            'filters' => $filters,
            'printedBy' => Auth::user(),
            'isPdf' => false,
        ]);
    }

    /**
     * Unduh Bukti Peminjaman PDF (DomPDF) untuk Peminjaman yang Disetujui.
     */
    public function downloadBookingProofPdf(Booking $booking): Response
    {
        $this->authorizeProofAccess($booking);
        $booking->load(['user', 'room', 'verifier']);

        $pdf = Pdf::loadView('pdf.booking_proof', [
            'booking' => $booking,
            'isPdf' => true,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('Bukti-Peminjaman-' . $booking->booking_code . '.pdf');
    }

    /**
     * Tampilan Cetak Browser (Print View) Bukti Peminjaman.
     */
    public function printBookingProof(Booking $booking): View
    {
        $this->authorizeProofAccess($booking);
        $booking->load(['user', 'room', 'verifier']);

        return view('pdf.booking_proof', [
            'booking' => $booking,
            'isPdf' => false,
        ]);
    }

    private function authorizeProofAccess(Booking $booking): void
    {
        $user = Auth::user();
        if (!$user) {
            abort(403);
        }

        $isOwner = $booking->user_id === $user->id;
        if (!$isOwner && !$user->isAdminPanel()) {
            abort(403, 'Anda tidak berhak mengakses bukti peminjaman ini.');
        }

        if ($booking->status !== Booking::STATUS_APPROVED) {
            abort(403, 'Bukti peminjaman hanya tersedia untuk pengajuan yang telah disetujui Sarpras.');
        }
    }

    private function queryReportBookings(Request $request): array
    {
        $startDate = $request->query('start_date', Carbon::today()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', Carbon::today()->endOfMonth()->toDateString());
        $roomType = $request->query('room_type', 'all');
        $status = $request->query('status', 'all');

        $bookings = Booking::with(['user', 'room', 'verifier'])
            ->whereBetween('booking_date', [$startDate, $endDate])
            ->when(in_array($roomType, [Room::TYPE_LAB, Room::TYPE_KELAS], true), function ($q) use ($roomType) {
                $q->whereHas('room', fn ($rq) => $rq->where('type', $roomType));
            })
            ->when(
                in_array($status, [Booking::STATUS_PENDING, Booking::STATUS_APPROVED, Booking::STATUS_REJECTED, Booking::STATUS_CANCELLED], true),
                fn ($q) => $q->where('status', $status)
            )
            ->orderBy('booking_date')
            ->orderBy('start_time')
            ->get();

        return [
            $bookings,
            [
                'start_date' => $startDate,
                'end_date' => $endDate,
                'room_type' => $roomType,
                'status' => $status,
            ],
        ];
    }
}
