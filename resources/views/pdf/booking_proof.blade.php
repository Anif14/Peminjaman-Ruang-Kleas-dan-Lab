<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Peminjaman Ruangan — {{ $booking->booking_code }}</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            color: #1e1b2e;
            font-size: 12px;
            line-height: 1.5;
            margin: 0;
            padding: 24px;
        }
        .toolbar {
            margin-bottom: 18px;
            padding: 10px 14px;
            background: #f5f3ff;
            border: 1px solid #c4b5fd;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .btn {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            font-size: 12px;
            cursor: pointer;
            border: none;
        }
        .btn-purple { background: #5b21b6; color: #ffffff; }
        .header-box {
            border-bottom: 3px solid #5b21b6;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }
        .header-title {
            font-size: 18px;
            font-weight: bold;
            color: #4c1d95;
            margin: 0;
        }
        .header-sub {
            font-size: 11px;
            color: #555555;
            margin: 3px 0 0;
        }
        .status-stamp {
            display: inline-block;
            padding: 4px 12px;
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #34d399;
            border-radius: 4px;
            font-weight: bold;
            font-size: 11px;
        }
        table.detail-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }
        table.detail-table th,
        table.detail-table td {
            padding: 9px 12px;
            border: 1px solid #dcd7eb;
            text-align: left;
            vertical-align: top;
        }
        table.detail-table th {
            width: 34%;
            background: #f5f3ff;
            color: #3b1578;
        }
        .warning-note {
            margin-top: 14px;
            padding: 10px 12px;
            background: #fef3c7;
            border: 1px solid #f59e0b;
            color: #92400e;
            border-radius: 6px;
            font-size: 11px;
        }
        .signature-box {
            margin-top: 34px;
            width: 100%;
        }
        @media print {
            .toolbar { display: none !important; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    @if(empty($isPdf))
        <div class="toolbar">
            <span>Dokumen siap dicetak atau diunduh ke PDF</span>
            <div>
                <button type="button" class="btn btn-purple" onclick="window.print()">Cetak Sekarang</button>
                <a href="{{ route('bookings.proof.pdf', $booking) }}" class="btn btn-purple" style="margin-left: 6px;">Unduh PDF</a>
            </div>
        </div>
    @endif

    <div class="header-box">
        <p class="header-title">SURAT BUKTI PERSETUJUAN PEMINJAMAN RUANGAN</p>
        <p class="header-sub">Sistem Informasi Peminjaman Ruang Laboratorium & Ruang Kelas Terintegrasi — Unit Sarana & Prasarana</p>
    </div>

    <div style="margin-bottom: 12px;">
        <strong>Kode Peminjaman:</strong> {{ $booking->booking_code }} &nbsp;|&nbsp;
        <span class="status-stamp">DISETUJUI SARPRAS</span>
    </div>

    <table class="detail-table">
        <tr>
            <th>Nama Peminjam</th>
            <td>{{ $booking->user?->name }}</td>
        </tr>
        <tr>
            <th>Kategori & {{ $booking->user?->identityLabel() }}</th>
            <td>{{ $booking->user?->roleLabel() }} — <strong>{{ $booking->user?->identityValue() }}</strong></td>
        </tr>
        <tr>
            <th>Program Studi / Unit</th>
            <td>{{ $booking->user?->department ?: '-' }}</td>
        </tr>
        <tr>
            <th>Ruangan yang Dipinjam</th>
            <td><strong>[{{ $booking->room?->typeLabel() }}] {{ $booking->room?->code }} — {{ $booking->room?->name }}</strong> ({{ $booking->room?->building ?: 'Kampus Utama' }})</td>
        </tr>
        <tr>
            <th>Hari & Tanggal Peminjaman</th>
            <td>{{ $booking->booking_date->translatedFormat('l, d F Y') }}</td>
        </tr>
        <tr>
            <th>Waktu Penggunaan</th>
            <td><strong>{{ $booking->formattedTimeRange() }} WIB</strong></td>
        </tr>
        <tr>
            <th>Keperluan Kegiatan</th>
            <td>{{ $booking->purpose }}</td>
        </tr>
        <tr>
            <th>Catatan Persetujuan Sarpras</th>
            <td>{{ $booking->status_note ?: 'Disetujui untuk digunakan sesuai jadwal.' }}</td>
        </tr>
        <tr>
            <th>Diverifikasi Oleh</th>
            <td>{{ $booking->verifier?->name ?? 'Admin Sarpras' }} ({{ $booking->verified_at?->format('d/m/Y H:i') }} WIB)</td>
        </tr>
    </table>

    @if($booking->next_course_warning)
        <div class="warning-note">
            <strong>Perhatian Jadwal Berikutnya:</strong> {{ $booking->next_course_warning }}
        </div>
    @endif

    <table class="signature-box">
        <tr>
            <td style="width: 55%; font-size: 11px; color: #555;">
                Harap tunjukkan bukti persetujuan ini kepada petugas ruangan/keamanan kampus sebelum menggunakan fasilitas serta menjaga ketertiban ruangan.
            </td>
            <td style="width: 45%; text-align: center;">
                <div>Disahkan secara elektronik, {{ now()->format('d/m/Y') }}</div>
                <div style="font-weight: bold; margin-top: 4px;">Unit Sarana & Prasarana (Sarpras)</div>
                <div style="height: 45px;"></div>
                <div style="font-weight: bold; text-decoration: underline;">{{ $booking->verifier?->name ?? 'Admin Sarpras' }}</div>
            </td>
        </tr>
    </table>
</body>
</html>
