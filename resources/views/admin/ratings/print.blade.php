<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Hasil Rating Masyarakat - Dispora Provinsi Jawa Timur</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.jpeg') }}">
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #111827;
            background: #f3f4f6;
            margin: 0;
            padding: 24px;
            line-height: 1.5;
        }
        .toolbar {
            max-width: 960px;
            margin: 0 auto 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: none;
        }
        .btn-primary {
            background: #0d9488;
            color: #ffffff;
        }
        .btn-primary:hover {
            background: #0f766e;
        }
        .btn-secondary {
            background: #ffffff;
            color: #374151;
            border: 1px solid #d1d5db;
        }
        .btn-secondary:hover {
            background: #f9fafb;
        }
        .sheet {
            max-width: 960px;
            margin: 0 auto;
            background: #ffffff;
            padding: 36px 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }
        .kop {
            display: flex;
            align-items: center;
            gap: 18px;
            border-bottom: 3px double #111827;
            padding-bottom: 16px;
            margin-bottom: 24px;
        }
        .kop img {
            width: 68px;
            height: 68px;
            object-fit: contain;
        }
        .kop-text {
            flex: 1;
            text-align: center;
            padding-right: 68px;
        }
        .kop-text h1 {
            font-size: 15px;
            margin: 0;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            font-weight: 700;
        }
        .kop-text h2 {
            font-size: 19px;
            margin: 2px 0;
            text-transform: uppercase;
            font-weight: 800;
        }
        .kop-text p {
            font-size: 12px;
            margin: 0;
            color: #4b5563;
        }
        .report-title {
            text-align: center;
            margin-bottom: 20px;
        }
        .report-title h3 {
            margin: 0 0 4px;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .report-meta {
            font-size: 12px;
            color: #4b5563;
        }
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 18px;
        }
        .summary-card {
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 12px 14px;
            background: #f9fafb;
        }
        .summary-card .label {
            font-size: 11px;
            text-transform: uppercase;
            color: #6b7280;
            font-weight: 700;
        }
        .summary-card .value {
            font-size: 22px;
            font-weight: 800;
            color: #111827;
            margin-top: 4px;
        }
        .dist-box {
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 12px 16px;
            margin-bottom: 22px;
        }
        .dist-title {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            color: #374151;
            margin: 0 0 10px;
        }
        .dist-row {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 12px;
            margin-bottom: 6px;
        }
        .dist-row:last-child {
            margin-bottom: 0;
        }
        .dist-bar-bg {
            flex: 1;
            height: 8px;
            background: #e5e7eb;
            border-radius: 999px;
            overflow: hidden;
        }
        .dist-bar-fill {
            height: 100%;
            background: #f59e0b;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12.5px;
        }
        th, td {
            border: 1px solid #d1d5db;
            padding: 8px 10px;
            vertical-align: top;
            text-align: left;
        }
        th {
            background: #f3f4f6;
            font-weight: 700;
            font-size: 11.5px;
            text-transform: uppercase;
        }
        .text-center {
            text-align: center;
        }
        .stars {
            color: #d97706;
            font-weight: 700;
            white-space: nowrap;
        }
        .url-cell {
            word-break: break-all;
            font-size: 11px;
            color: #4b5563;
        }
        .footer-sign {
            margin-top: 32px;
            display: flex;
            justify-content: flex-end;
        }
        .sign-box {
            width: 260px;
            text-align: center;
            font-size: 12.5px;
        }
        .sign-space {
            height: 64px;
        }
        @media print {
            @page {
                size: A4;
                margin: 14mm;
            }
            body {
                background: #ffffff;
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
            .sheet {
                box-shadow: none;
                border-radius: 0;
                padding: 0;
                max-width: 100%;
            }
            tr {
                page-break-inside: avoid;
            }
            .dist-bar-fill, th, .summary-card {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>
    <div class="toolbar no-print">
        <a href="{{ route('admin.ratings.index', request()->query()) }}" class="btn btn-secondary">
            &larr; Kembali ke Daftar Rating
        </a>
        <button type="button" onclick="window.print()" class="btn btn-primary">
            Cetak / Simpan PDF
        </button>
    </div>

    <div class="sheet">
        <div class="kop">
            <img src="{{ asset('images/logo.jpeg') }}" alt="Logo Dispora Jatim">
            <div class="kop-text">
                <h1>Pemerintah Provinsi Jawa Timur</h1>
                <h2>Dinas Kepemudaan dan Olahraga</h2>
                <p>Jl. Kayoon No. 56, Embong Kaliasin, Kec. Genteng, Surabaya, Jawa Timur 60271</p>
            </div>
        </div>

        <div class="report-title">
            <h3>Laporan Hasil Rating &amp; Masukan Masyarakat</h3>
            <div class="report-meta">
                Dicetak pada: {{ now()->translatedFormat('d F Y, H:i') }} WIB
                @if($filters['rating'] || $filters['start_date'] || $filters['end_date'] || $filters['search'])
                    <br>
                    Filter Aktif:
                    @if($filters['rating']) Rating {{ $filters['rating'] }} Bintang; @endif
                    @if($filters['start_date']) Dari {{ $filters['start_date'] }}; @endif
                    @if($filters['end_date']) Sampai {{ $filters['end_date'] }}; @endif
                    @if($filters['search']) Kata kunci "{{ $filters['search'] }}"; @endif
                @endif
            </div>
        </div>

        <div class="summary-grid">
            <div class="summary-card">
                <div class="label">Total Penilaian</div>
                <div class="value">{{ number_format($summary['total']) }}</div>
            </div>
            <div class="summary-card">
                <div class="label">Rata-Rata Rating</div>
                <div class="value">{{ number_format($summary['average'], 2) }} / 5.00</div>
            </div>
            <div class="summary-card">
                <div class="label">Dengan Komentar</div>
                <div class="value">{{ number_format($summary['with_comment']) }}</div>
            </div>
        </div>

        <div class="dist-box">
            <p class="dist-title">Distribusi Penilaian Bintang</p>
            @foreach($summary['distribution'] as $star => $info)
                <div class="dist-row">
                    <span style="width: 68px; font-weight: 700;">{{ $star }} Bintang</span>
                    <div class="dist-bar-bg">
                        <div class="dist-bar-fill" style="width: {{ $info['percent'] }}%;"></div>
                    </div>
                    <span style="width: 96px; text-align: right;">{{ $info['count'] }} ({{ $info['percent'] }}%)</span>
                </div>
            @endforeach
        </div>

        <table>
            <thead>
                <tr>
                    <th class="text-center" style="width: 44px;">No</th>
                    <th style="width: 135px;">Tanggal</th>
                    <th class="text-center" style="width: 105px;">Rating</th>
                    <th>Komentar / Masukan</th>
                    <th style="width: 185px;">Halaman</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ratings as $index => $item)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>
                            {{ $item->created_at?->translatedFormat('d M Y') }}<br>
                            <small style="color: #6b7280;">{{ $item->created_at?->format('H:i') }} WIB</small>
                        </td>
                        <td class="text-center stars">
                            {{ $item->rating }}/5<br>
                            @for($s = 1; $s <= 5; $s++)
                                {{ $s <= $item->rating ? '★' : '☆' }}
                            @endfor
                        </td>
                        <td>{{ $item->comment ?: '-' }}</td>
                        <td class="url-cell">{{ $item->page_url ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center" style="padding: 24px; color: #6b7280;">
                            Tidak ada data rating masyarakat pada kriteria ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="footer-sign">
            <div class="sign-box">
                <div>Surabaya, {{ now()->translatedFormat('d F Y') }}</div>
                <div>Dicetak oleh: {{ Auth::user()->name ?? 'Admin' }}</div>
                <div class="sign-space"></div>
                <div style="border-top: 1px solid #374151; padding-top: 4px; font-weight: 700;">
                    Admin Website Dispora Jatim
                </div>
            </div>
        </div>
    </div>
</body>
</html>
