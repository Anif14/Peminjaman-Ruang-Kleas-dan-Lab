<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekap Peminjaman Ruangan</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            color: #1e1b2e;
            font-size: 11px;
            padding: 18px;
        }
        .toolbar {
            margin-bottom: 16px;
            padding: 10px 14px;
            background: #f5f3ff;
            border: 1px solid #c4b5fd;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .btn-purple {
            background: #5b21b6;
            color: #fff;
            padding: 6px 14px;
            border-radius: 6px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }
        .header {
            border-bottom: 3px solid #5b21b6;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .header h1 {
            font-size: 16px;
            color: #4c1d95;
            margin: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #cfc9e2;
            padding: 6px 8px;
            text-align: left;
        }
        th {
            background: #4c1d95;
            color: #ffffff;
        }
        tr:nth-child(even) td {
            background: #faf9fe;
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
            <span>Laporan Siap Cetak</span>
            <div>
                <button type="button" class="btn-purple" onclick="window.print()">Cetak Laporan</button>
                <a href="{{ route('admin.reports.pdf', $filters) }}" class="btn-purple" style="margin-left:6px;">Export PDF</a>
            </div>
        </div>
    @endif

    <div class="header">
        <h1>LAPORAN REKAPITULASI PEMINJAMAN RUANG LAB & RUANG KELAS</h1>
        <div style="margin-top:4px; color:#555;">
            Periode: <strong>{{ $filters['start_date'] }}</strong> s/d <strong>{{ $filters['end_date'] }}</strong>
            &nbsp;|&nbsp; Dicetak pada {{ now()->format('d/m/Y H:i') }} WIB oleh {{ $printedBy?->name }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Kategori & Ruangan</th>
                <th>Peminjam (NIM / NIDN)</th>
                <th>Keperluan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bookings as $idx => $b)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>{{ $b->booking_code }}</td>
                    <td>{{ $b->booking_date->format('d/m/Y') }}</td>
                    <td>{{ $b->formattedTimeRange() }}</td>
                    <td>[{{ $b->room?->typeLabel() }}] {{ $b->room?->code }} — {{ $b->room?->name }}</td>
                    <td>{{ $b->user?->name }} ({{ $b->user?->roleLabel() }}: {{ $b->user?->identityValue() }})</td>
                    <td>{{ $b->purpose }}</td>
                    <td>{{ $b->statusLabel() }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align:center; padding:18px;">Tidak ada data peminjaman pada periode terpilih.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
