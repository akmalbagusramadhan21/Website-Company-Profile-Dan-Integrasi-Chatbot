<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $invoiceNumber }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: Arial, sans-serif;
            font-size: 13px;
            color: #1e2130;
            background: #ffffff;
        }

        .page {
            padding: 36px 40px;
        }

        /* ── TOP BAR ── */
        .topbar {
            background: #0d0f1a;
            margin: -36px -40px 32px -40px;
            padding: 20px 40px;
            display: table;
            width: calc(100% + 80px);
        }

        .topbar-left {
            display: table-cell;
            vertical-align: middle;
        }

        .topbar-right {
            display: table-cell;
            vertical-align: middle;
            text-align: right;
        }

        .brand {
            font-size: 18px;
            font-weight: bold;
            color: #ffffff;
            letter-spacing: -0.3px;
        }

        .brand span {
            color: #60a5fa;
        }

        .brand-sub {
            font-size: 10px;
            color: rgba(255,255,255,0.45);
            margin-top: 2px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .inv-num {
            font-size: 13px;
            font-weight: bold;
            color: #ffffff;
        }

        .inv-date {
            font-size: 11px;
            color: rgba(255,255,255,0.5);
            margin-top: 3px;
        }

        /* ── STATUS BADGE ── */
        .status-row {
            margin-bottom: 24px;
            display: table;
            width: 100%;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 16px;
            border-radius: 100px;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .status-selesai { background: #dcfce7; color: #15803d; }
        .status-pending { background: #fef9c3; color: #a16207; }
        .status-ditolak { background: #fee2e2; color: #dc2626; }

        /* ── TWO COL INFO ── */
        .info-row {
            display: table;
            width: 100%;
            margin-bottom: 24px;
        }

        .info-col {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }

        .info-col:last-child {
            text-align: right;
        }

        .info-label {
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #9ca3af;
            margin-bottom: 8px;
        }

        .info-value {
            font-size: 13px;
            color: #1e2130;
            line-height: 1.8;
        }

        .info-value strong {
            font-size: 15px;
            font-weight: bold;
            color: #0d0f1a;
            display: block;
            margin-bottom: 2px;
        }

        /* ── DIVIDER ── */
        .divider {
            border: none;
            border-top: 1px solid #e5e7f0;
            margin: 20px 0;
        }

        /* ── TABLE ── */
        .section-title {
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #9ca3af;
            margin-bottom: 12px;
        }

        .inv-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 0;
        }

        .inv-table thead tr {
            background: #f8f9fc;
            border-bottom: 2px solid #e5e7f0;
        }

        .inv-table thead th {
            padding: 10px 14px;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #6b7280;
            text-align: left;
        }

        .inv-table thead th.right { text-align: right; }

        .inv-table tbody td {
            padding: 14px 14px;
            border-bottom: 1px solid #f0f1f5;
            font-size: 13px;
            color: #1e2130;
            vertical-align: middle;
        }

        .inv-table tbody td.right { text-align: right; }

        .service-name {
            font-weight: bold;
            color: #0d0f1a;
        }

        .service-sub {
            font-size: 11px;
            color: #9ca3af;
            margin-top: 2px;
        }

        /* ── TOTAL BOX ── */
        .total-section {
            margin-top: 0;
        }

        .total-row {
            display: table;
            width: 100%;
            padding: 8px 14px;
        }

        .total-row-label {
            display: table-cell;
            font-size: 12px;
            color: #6b7280;
        }

        .total-row-value {
            display: table-cell;
            text-align: right;
            font-size: 12px;
            color: #1e2130;
        }

        .total-final {
            background: #0d0f1a;
            border-radius: 0 0 8px 8px;
            padding: 14px 14px;
            display: table;
            width: 100%;
        }

        .total-final-label {
            display: table-cell;
            font-size: 13px;
            font-weight: bold;
            color: #fff;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .total-final-value {
            display: table-cell;
            text-align: right;
            font-size: 16px;
            font-weight: bold;
            color: #60a5fa;
        }

        /* ── PAYMENT METHOD ── */
        .pay-pill {
            display: inline-block;
            background: #e8effe;
            color: #1a56e8;
            padding: 4px 12px;
            border-radius: 100px;
            font-size: 11px;
            font-weight: bold;
        }

        /* ── FOOTER ── */
        .footer {
            margin-top: 32px;
            padding-top: 18px;
            border-top: 1px solid #e5e7f0;
            display: table;
            width: 100%;
        }

        .footer-left {
            display: table-cell;
            vertical-align: middle;
            font-size: 11px;
            color: #9ca3af;
            line-height: 1.6;
        }

        .footer-right {
            display: table-cell;
            vertical-align: middle;
            text-align: right;
        }

        .footer-thanks {
            font-size: 12px;
            font-weight: bold;
            color: #1a56e8;
        }

        .footer-sub {
            font-size: 10px;
            color: #9ca3af;
            margin-top: 2px;
        }

        /* ── WATERMARK (opsional, hanya pending/ditolak) ── */
        .watermark {
            position: fixed;
            top: 35%;
            left: 10%;
            font-size: 72px;
            font-weight: bold;
            color: rgba(239,68,68,0.07);
            transform: rotate(-30deg);
            letter-spacing: 4px;
            text-transform: uppercase;
            pointer-events: none;
        }
    </style>
</head>
<body>

<div class="page">

    {{-- TOP BAR --}}
    <div class="topbar">
        <div class="topbar-left">
            <div class="brand"> Palaka <span>Rental</span></div>
            <div class="brand-sub">Print · Service · Rental Komputer</div>
        </div>
        <div class="topbar-right">
            <div class="inv-num">{{ $invoiceNumber }}</div>
            <div class="inv-date">{{ $date }}</div>
        </div>
    </div>

    {{-- STATUS --}}
    <div style="margin-bottom: 24px;">
        @if($booking->status == 'selesai')
            <span class="status-badge status-selesai"> Lunas / Disetujui</span>
        @elseif($booking->status == 'pending')
            <span class="status-badge status-pending"> Menunggu Konfirmasi</span>
        @else
            <span class="status-badge status-ditolak"> Ditolak</span>
        @endif
    </div>

    {{-- INFO PELANGGAN & INVOICE --}}
    <div class="info-row">
        <div class="info-col">
            <div class="info-label">Tagihan Kepada</div>
            <div class="info-value">
                <strong>{{ $booking->name }}</strong>
                {{ $booking->email }}<br>
                {{ $booking->phone }}<br>
                {{ $booking->address }}
            </div>
        </div>
        <div class="info-col">
            <div class="info-label">Detail Invoice</div>
            <div class="info-value">
                No. Invoice: <strong>{{ $invoiceNumber }}</strong>
                Tanggal: {{ $date }}<br>
                Metode: <span class="pay-pill">{{ $booking->payment_method }}</span>
            </div>
        </div>
    </div>

    <hr class="divider">

    {{-- TABLE --}}
    <div class="section-title">Rincian Layanan</div>

    <table class="inv-table">
        <thead>
            <tr>
                <th>Deskripsi Layanan</th>
                <th class="right">Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <div class="service-name">{{ $booking->service }}</div>
                    @if($booking->notes)
                        <div class="service-sub">Catatan: {{ $booking->notes }}</div>
                    @endif
                </td>
                <td class="right">Rp {{ number_format($booking->price, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    {{-- TOTAL --}}
    <div class="total-section">
        <div class="total-final">
            <div class="total-final-label">Total Pembayaran</div>
            <div class="total-final-value">Rp {{ number_format($booking->price, 0, ',', '.') }}</div>
        </div>
    </div>

    {{-- FOOTER --}}
    <div class="footer">
        <div class="footer-left">
             Jl. Palakali No.71, RT.04/RW.05, Kukusan, Kecamatan Beji, Kota Depok, Jawa Barat 16425<br>
            Dokumen ini digenerate otomatis oleh sistem Palaka Rental
        </div>
        <div class="footer-right">
            <div class="footer-thanks">Terima kasih! </div>
            <div class="footer-sub">palaka-rental.com</div>
        </div>
    </div>

</div>

</body>
</html>