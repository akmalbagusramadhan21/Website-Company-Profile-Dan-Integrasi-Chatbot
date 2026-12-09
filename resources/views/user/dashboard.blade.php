@extends('layouts.app')

@section('content')

<style>
@import url('https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap');

:root {
    --pr-brand: #1a56e8;
    --pr-brand-dark: #1241c4;
    --pr-brand-light: #e8effe;
    --pr-dark: #0d0f1a;
    --pr-text: #1e2130;
    --pr-muted: #6b7280;
    --pr-surface: #f8f9fc;
    --pr-border: #e5e7f0;
    --pr-white: #ffffff;
    --font-display: 'Syne', sans-serif;
    --font-body: 'DM Sans', sans-serif;
    --radius-sm: 8px;
    --radius-md: 14px;
    --radius-lg: 22px;
    --radius-xl: 32px;
    --shadow-card: 0 2px 16px 0 rgba(26,86,232,0.07), 0 1px 3px rgba(0,0,0,0.04);
    --transition: all 0.25s cubic-bezier(0.4,0,0.2,1);
}

* { box-sizing: border-box; }

.db-page {
    font-family: var(--font-body);
    color: var(--pr-text);
    max-width: 1100px;
    margin: 0 auto;
}

/* ── HEADER ── */
.db-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    margin-bottom: 32px;
    flex-wrap: wrap;
    gap: 16px;
}

.db-header-left {}

.db-header-label {
    font-family: var(--font-display);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--pr-brand);
    display: block;
    margin-bottom: 8px;
}

.db-header h1 {
    font-family: var(--font-display);
    font-size: clamp(1.7rem, 3vw, 2.2rem);
    font-weight: 800;
    letter-spacing: -0.025em;
    color: var(--pr-dark);
    margin: 0;
    line-height: 1.1;
}

.db-new-btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: var(--pr-brand);
    color: #fff;
    font-family: var(--font-body);
    font-size: 14px;
    font-weight: 500;
    padding: 11px 20px;
    border-radius: var(--radius-sm);
    text-decoration: none;
    transition: var(--transition);
    white-space: nowrap;
}

.db-new-btn:hover {
    background: var(--pr-brand-dark);
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(26,86,232,0.3);
    color: #fff;
    text-decoration: none;
}

.db-new-btn svg { width: 16px; height: 16px; flex-shrink: 0; }

/* ── STAT STRIP ── */
.db-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    margin-bottom: 32px;
}

.db-stat-card {
    background: var(--pr-white);
    border: 1px solid var(--pr-border);
    border-radius: var(--radius-md);
    padding: 22px 24px;
    display: flex;
    align-items: center;
    gap: 16px;
    box-shadow: var(--shadow-card);
}

.db-stat-icon {
    width: 46px; height: 46px;
    border-radius: var(--radius-sm);
    display: flex; align-items: center; justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
}

.db-stat-icon.blue { background: var(--pr-brand-light); }
.db-stat-icon.yellow { background: #fef9c3; }
.db-stat-icon.green { background: #dcfce7; }

.db-stat-info {}
.db-stat-info strong {
    display: block;
    font-family: var(--font-display);
    font-size: 1.5rem;
    font-weight: 800;
    color: var(--pr-dark);
    line-height: 1;
    margin-bottom: 4px;
}
.db-stat-info span {
    font-size: 0.82rem;
    color: var(--pr-muted);
}

/* ── TABLE CARD ── */
.db-card {
    background: var(--pr-white);
    border: 1px solid var(--pr-border);
    border-radius: var(--radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow-card);
}

.db-card-header {
    padding: 20px 28px;
    border-bottom: 1px solid var(--pr-border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}

.db-card-title {
    font-family: var(--font-display);
    font-size: 1rem;
    font-weight: 700;
    color: var(--pr-dark);
    margin: 0;
}

.db-card-sub {
    font-size: 0.82rem;
    color: var(--pr-muted);
}

/* ── EMPTY STATE ── */
.db-empty {
    padding: 72px 24px;
    text-align: center;
}

.db-empty-icon {
    font-size: 3rem;
    margin-bottom: 16px;
    opacity: 0.4;
    display: block;
}

.db-empty h3 {
    font-family: var(--font-display);
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--pr-dark);
    margin: 0 0 8px;
}

.db-empty p {
    font-size: 0.9rem;
    color: var(--pr-muted);
    margin: 0 0 24px;
}

.db-empty-btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: var(--pr-brand);
    color: #fff;
    font-family: var(--font-body);
    font-size: 14px;
    font-weight: 500;
    padding: 11px 22px;
    border-radius: var(--radius-sm);
    text-decoration: none;
    transition: var(--transition);
}

.db-empty-btn:hover {
    background: var(--pr-brand-dark);
    color: #fff;
    text-decoration: none;
}

/* ── TABLE ── */
.db-table-wrap {
    overflow-x: auto;
}

.db-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.9rem;
}

.db-table thead tr {
    background: var(--pr-surface);
    border-bottom: 1px solid var(--pr-border);
}

.db-table thead th {
    padding: 13px 20px;
    font-family: var(--font-display);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--pr-muted);
    text-align: left;
    white-space: nowrap;
}

.db-table thead th.center { text-align: center; }

.db-table tbody tr {
    border-bottom: 1px solid var(--pr-border);
    transition: var(--transition);
}

.db-table tbody tr:last-child { border-bottom: none; }

.db-table tbody tr:hover {
    background: #f5f7ff;
}

.db-table td {
    padding: 16px 20px;
    color: var(--pr-text);
    vertical-align: middle;
}

.db-table td.center { text-align: center; }

/* service name */
.db-service-name {
    font-weight: 500;
    color: var(--pr-dark);
}

/* price */
.db-price {
    font-family: var(--font-display);
    font-weight: 700;
    color: #16a34a;
    white-space: nowrap;
}

/* proof image */
.db-proof-img {
    width: 52px;
    height: 52px;
    object-fit: cover;
    border-radius: var(--radius-sm);
    border: 1px solid var(--pr-border);
}

.db-no-data {
    color: var(--pr-border);
    font-size: 1.1rem;
}

/* ── STATUS BADGES ── */
.db-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 12px;
    border-radius: 100px;
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
}

.db-badge.pending {
    background: #fef9c3;
    color: #a16207;
}

.db-badge.selesai {
    background: #dcfce7;
    color: #15803d;
}

.db-badge.tolak {
    background: #fee2e2;
    color: #dc2626;
}

.db-badge-dot {
    width: 6px; height: 6px;
    border-radius: 50%;
    flex-shrink: 0;
}

.db-badge.pending .db-badge-dot { background: #ca8a04; }
.db-badge.selesai .db-badge-dot { background: #16a34a; }
.db-badge.tolak   .db-badge-dot { background: #dc2626; }

/* ── INVOICE BUTTON ── */
.db-invoice-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: var(--pr-brand-light);
    color: var(--pr-brand);
    font-family: var(--font-body);
    font-size: 13px;
    font-weight: 600;
    padding: 8px 14px;
    border-radius: var(--radius-sm);
    text-decoration: none;
    transition: var(--transition);
    white-space: nowrap;
}

.db-invoice-btn:hover {
    background: var(--pr-brand);
    color: #fff;
    text-decoration: none;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(26,86,232,0.25);
}

.db-invoice-btn svg { width: 14px; height: 14px; flex-shrink: 0; }

/* ── ROW NUMBER ── */
.db-row-num {
    font-family: var(--font-display);
    font-size: 12px;
    font-weight: 700;
    color: var(--pr-border);
    letter-spacing: 0.05em;
}

/* ── RESPONSIVE ── */
@media (max-width: 640px) {
    .db-stats { grid-template-columns: 1fr; }
    .db-header { flex-direction: column; align-items: flex-start; }
    .db-card-header { flex-direction: column; align-items: flex-start; }
}
</style>

<div class="db-page">

    {{-- ── HEADER ── --}}
    <div class="db-header">
        <div class="db-header-left">
            <span class="db-header-label">User Panel</span>
            <h1>Dashboard Saya</h1>
        </div>
        <a href="/booking" class="db-new-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            Booking Baru
        </a>
    </div>

    {{-- ── STAT STRIP ── --}}
    <div class="db-stats">
        <div class="db-stat-card">
            <div class="db-stat-icon blue">📋</div>
            <div class="db-stat-info">
                <strong>{{ $bookings->count() }}</strong>
                <span>Total Booking</span>
            </div>
        </div>
        <div class="db-stat-card">
            <div class="db-stat-icon yellow">⏳</div>
            <div class="db-stat-info">
                <strong>{{ $bookings->where('status','pending')->count() }}</strong>
                <span>Menunggu Konfirmasi</span>
            </div>
        </div>
        <div class="db-stat-card">
            <div class="db-stat-icon green">✅</div>
            <div class="db-stat-info">
                <strong>{{ $bookings->where('status','selesai')->count() }}</strong>
                <span>Selesai</span>
            </div>
        </div>
    </div>

    {{-- ── TABLE CARD ── --}}
    <div class="db-card">

        <div class="db-card-header">
            <div>
                <p class="db-card-title">Riwayat Booking</p>
                <p class="db-card-sub">Semua transaksi layanan Anda</p>
            </div>
        </div>

        @if($bookings->isEmpty())
            <div class="db-empty">
                <span class="db-empty-icon">📭</span>
                <h3>Belum ada booking</h3>
                <p>Anda belum memiliki riwayat booking. Mulai pesan layanan kami sekarang.</p>
                <a href="/booking" class="db-empty-btn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                    Buat Booking Pertama
                </a>
            </div>
        @else
            <div class="db-table-wrap">
                <table class="db-table">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Layanan</th>
                            <th>Harga</th>
                            <th>Bukti Bayar</th>
                            <th>Status</th>
                            <th class="center">Invoice</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($bookings as $b)
                        <tr>

                            <td><span class="db-row-num">{{ $loop->iteration }}</span></td>

                            <td>
                                <span class="db-service-name">{{ $b->service }}</span>
                            </td>

                            <td>
                                <span class="db-price">Rp {{ number_format($b->price) }}</span>
                            </td>

                            <td>
                                @if($b->payment_proof)
                                    <img src="{{ asset('storage/'.$b->payment_proof) }}"
                                         class="db-proof-img"
                                         alt="Bukti pembayaran">
                                @else
                                    <span class="db-no-data">—</span>
                                @endif
                            </td>

                            <td>
                                @if($b->status == 'pending')
                                    <span class="db-badge pending">
                                        <span class="db-badge-dot"></span>
                                        Pending
                                    </span>
                                @elseif($b->status == 'selesai')
                                    <span class="db-badge selesai">
                                        <span class="db-badge-dot"></span>
                                        Disetujui
                                    </span>
                                @else
                                    <span class="db-badge tolak">
                                        <span class="db-badge-dot"></span>
                                        Ditolak
                                    </span>
                                @endif
                            </td>

                            <td class="center">
                                @if($b->status == 'selesai')
                                    <a href="/invoice/{{ $b->id }}" class="db-invoice-btn">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                            <polyline points="7 10 12 15 17 10"/>
                                            <line x1="12" y1="15" x2="12" y2="3"/>
                                        </svg>
                                        Download
                                    </a>
                                @else
                                    <span class="db-no-data">—</span>
                                @endif
                            </td>

                        </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>
        @endif

    </div>

</div>

@endsection