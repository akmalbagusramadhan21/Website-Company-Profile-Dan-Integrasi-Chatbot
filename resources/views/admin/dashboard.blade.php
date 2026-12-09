@extends('layouts.app')

@section('content')

<style>
@import url('https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap');

:root {
    --pr-brand: #1a56e8;
    --pr-brand-dark: #1241c4;
    --pr-brand-light: #e8effe;
    --pr-accent: #f97316;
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
    --shadow-hover: 0 12px 40px 0 rgba(26,86,232,0.15), 0 2px 8px rgba(0,0,0,0.06);
    --transition: all 0.25s cubic-bezier(0.4,0,0.2,1);
}

* { box-sizing: border-box; }

.ad-page {
    font-family: var(--font-body);
    color: var(--pr-text);
    max-width: 1200px;
    margin: 0 auto;
    padding-bottom: 48px;
}

/* ── TOPBAR ── */
.ad-topbar {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 28px;
}

.ad-topbar-label {
    font-family: var(--font-display);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--pr-brand);
    display: block;
    margin-bottom: 6px;
}

.ad-topbar h1 {
    font-family: var(--font-display);
    font-size: clamp(1.6rem, 3vw, 2.1rem);
    font-weight: 800;
    letter-spacing: -0.025em;
    color: var(--pr-dark);
    margin: 0;
    line-height: 1.1;
}

.ad-export-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #16a34a;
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

.ad-export-btn:hover {
    background: #15803d;
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(22,163,74,0.3);
    color: #fff;
    text-decoration: none;
}

.ad-export-btn svg { width: 16px; height: 16px; }

/* ── STAT CARDS ── */
.ad-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 28px;
}

.ad-stat {
    background: var(--pr-white);
    border: 1px solid var(--pr-border);
    border-radius: var(--radius-md);
    padding: 20px 22px;
    display: flex;
    align-items: center;
    gap: 16px;
    box-shadow: var(--shadow-card);
    transition: var(--transition);
    position: relative;
    overflow: hidden;
}

.ad-stat::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    border-radius: 3px 3px 0 0;
}

.ad-stat.blue::before  { background: var(--pr-brand); }
.ad-stat.yellow::before { background: #f59e0b; }
.ad-stat.green::before  { background: #16a34a; }
.ad-stat.red::before    { background: #dc2626; }

.ad-stat-icon {
    width: 44px; height: 44px;
    border-radius: var(--radius-sm);
    display: flex; align-items: center; justify-content: center;
    font-size: 19px;
    flex-shrink: 0;
}

.ad-stat.blue  .ad-stat-icon { background: var(--pr-brand-light); }
.ad-stat.yellow .ad-stat-icon { background: #fef9c3; }
.ad-stat.green  .ad-stat-icon { background: #dcfce7; }
.ad-stat.red    .ad-stat-icon { background: #fee2e2; }

.ad-stat-body strong {
    display: block;
    font-family: var(--font-display);
    font-size: 1.6rem;
    font-weight: 800;
    line-height: 1;
    margin-bottom: 3px;
}

.ad-stat.blue  .ad-stat-body strong { color: var(--pr-brand); }
.ad-stat.yellow .ad-stat-body strong { color: #d97706; }
.ad-stat.green  .ad-stat-body strong { color: #16a34a; }
.ad-stat.red    .ad-stat-body strong { color: #dc2626; }

.ad-stat-body span {
    font-size: 12px;
    color: var(--pr-muted);
}

/* ── TABLE CARD ── */
.ad-card {
    background: var(--pr-white);
    border: 1px solid var(--pr-border);
    border-radius: var(--radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow-card);
}

.ad-card-header {
    padding: 20px 28px;
    border-bottom: 1px solid var(--pr-border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}

.ad-card-title {
    font-family: var(--font-display);
    font-size: 1rem;
    font-weight: 700;
    color: var(--pr-dark);
    margin: 0;
}

.ad-card-sub {
    font-size: 12px;
    color: var(--pr-muted);
    margin-top: 2px;
}

.ad-total-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: var(--pr-brand-light);
    color: var(--pr-brand);
    font-size: 12px;
    font-weight: 600;
    padding: 5px 12px;
    border-radius: 100px;
}

/* ── TABLE ── */
.ad-table-wrap { overflow-x: auto; }

.ad-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.88rem;
}

.ad-table thead tr {
    background: var(--pr-surface);
    border-bottom: 1px solid var(--pr-border);
}

.ad-table thead th {
    padding: 12px 18px;
    font-family: var(--font-display);
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--pr-muted);
    text-align: left;
    white-space: nowrap;
}

.ad-table thead th.center { text-align: center; }

.ad-table tbody tr {
    border-bottom: 1px solid var(--pr-border);
    transition: var(--transition);
}

.ad-table tbody tr:last-child { border-bottom: none; }

.ad-table tbody tr:hover { background: #f5f7ff; }

.ad-table td {
    padding: 14px 18px;
    vertical-align: middle;
}

.ad-table td.center { text-align: center; }

/* customer name */
.ad-customer {
    font-weight: 600;
    color: var(--pr-dark);
    font-size: 0.9rem;
}

.ad-customer-phone {
    font-size: 11px;
    color: var(--pr-muted);
    margin-top: 2px;
}

/* service */
.ad-service {
    color: var(--pr-text);
    font-size: 0.88rem;
}

/* price */
.ad-price {
    font-family: var(--font-display);
    font-weight: 700;
    color: #16a34a;
    white-space: nowrap;
    font-size: 0.92rem;
}

/* proof */
.ad-proof {
    width: 48px; height: 48px;
    object-fit: cover;
    border-radius: var(--radius-sm);
    border: 1px solid var(--pr-border);
    cursor: pointer;
    transition: var(--transition);
}

.ad-proof:hover { transform: scale(1.08); box-shadow: var(--shadow-hover); }

.ad-no-proof {
    color: var(--pr-border);
    font-size: 1.1rem;
}

/* ── STATUS BADGES ── */
.ad-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 11px;
    border-radius: 100px;
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
}

.ad-badge-dot {
    width: 6px; height: 6px;
    border-radius: 50%;
    flex-shrink: 0;
}

.ad-badge.pending { background: #fef9c3; color: #a16207; }
.ad-badge.pending .ad-badge-dot { background: #ca8a04; }

.ad-badge.selesai { background: #dcfce7; color: #15803d; }
.ad-badge.selesai .ad-badge-dot { background: #16a34a; }

.ad-badge.ditolak { background: #fee2e2; color: #dc2626; }
.ad-badge.ditolak .ad-badge-dot { background: #dc2626; }

/* ── ACTION BUTTONS ── */
.ad-actions {
    display: flex;
    align-items: center;
    gap: 6px;
    justify-content: center;
}

.ad-btn-approve {
    border: none;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px; height: 32px;
    background: #dcfce7;
    color: #16a34a;
    border-radius: var(--radius-sm);
    text-decoration: none;
    font-size: 15px;
    transition: var(--transition);
    font-weight: bold;
}

.ad-btn-approve:hover {
    background: #16a34a;
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(22,163,74,0.3);
    text-decoration: none;
}

.ad-btn-reject {
    border: none;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px; height: 32px;
    background: #fee2e2;
    color: #dc2626;
    border-radius: var(--radius-sm);
    text-decoration: none;
    font-size: 15px;
    transition: var(--transition);
    font-weight: bold;
}

.ad-btn-reject:hover {
    background: #dc2626;
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(220,38,38,0.3);
    text-decoration: none;
}

/* ── PAGINATION ── */
.ad-pagination {
    padding: 16px 24px;
    border-top: 1px solid var(--pr-border);
    background: var(--pr-surface);
}

/* ── FOOTER ── */
.ad-footer {
    margin-top: 28px;
    text-align: center;
    font-size: 12px;
    color: var(--pr-muted);
}

/* ── ROW NUM ── */
.ad-row-num {
    font-family: var(--font-display);
    font-size: 11px;
    font-weight: 700;
    color: var(--pr-border);
}

/* ── LIGHTBOX ── */
.ad-lightbox {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.75);
    z-index: 9999;
    align-items: center;
    justify-content: center;
}

.ad-lightbox.active { display: flex; }

.ad-lightbox img {
    max-width: 90vw;
    max-height: 85vh;
    border-radius: var(--radius-md);
    box-shadow: 0 24px 64px rgba(0,0,0,0.5);
}

.ad-lightbox-close {
    position: absolute;
    top: 20px; right: 24px;
    background: rgba(255,255,255,0.15);
    border: none;
    color: #fff;
    font-size: 22px;
    width: 40px; height: 40px;
    border-radius: 50%;
    cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    transition: var(--transition);
}

.ad-lightbox-close:hover { background: rgba(255,255,255,0.3); }

/* ── RESPONSIVE ── */
@media (max-width: 900px) {
    .ad-stats { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 540px) {
    .ad-stats { grid-template-columns: 1fr 1fr; }
    .ad-topbar { flex-direction: column; align-items: flex-start; }
}
</style>

{{-- LIGHTBOX --}}
<div class="ad-lightbox" id="lightbox" onclick="closeLightbox()">
    <button class="ad-lightbox-close" onclick="closeLightbox()">✕</button>
    <img id="lightbox-img" src="" alt="Bukti Pembayaran">
</div>

<div class="ad-page">

    {{-- ── TOPBAR ── --}}
    <div class="ad-topbar">
        <div>
            <span class="ad-topbar-label">Admin Panel</span>
            <h1>Dashboard Admin</h1>
        </div>
        <a href="/admin/export" class="ad-export-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                <polyline points="7 10 12 15 17 10"/>
                <line x1="12" y1="15" x2="12" y2="3"/>
            </svg>
            Export Excel
        </a>
    </div>

    {{-- ── STAT CARDS ── --}}
    <div class="ad-stats">
        <div class="ad-stat blue">
            <div class="ad-stat-icon">📋</div>
            <div class="ad-stat-body">
                <strong>{{ $total }}</strong>
                <span>Total Booking</span>
            </div>
        </div>
        <div class="ad-stat yellow">
            <div class="ad-stat-icon">⏳</div>
            <div class="ad-stat-body">
                <strong>{{ $pending }}</strong>
                <span>Pending</span>
            </div>
        </div>
        <div class="ad-stat green">
            <div class="ad-stat-icon">✅</div>
            <div class="ad-stat-body">
                <strong>{{ $selesai }}</strong>
                <span>Selesai</span>
            </div>
        </div>
        <div class="ad-stat red">
            <div class="ad-stat-icon">❌</div>
            <div class="ad-stat-body">
                <strong>{{ $ditolak }}</strong>
                <span>Ditolak</span>
            </div>
        </div>
    </div>

    <!-- {{-- ── ANALITIK CHATBOT ── --}}
<div class="ad-card" style="margin-bottom:25px;">
    <div class="ad-card-header">
        <div>
            <p class="ad-card-title">🤖 Analitik Chatbot</p>
            <p class="ad-card-sub">Statistik pertanyaan yang paling sering diajukan pengguna</p>
        </div>

        <span class="ad-total-pill">
            Total Pertanyaan : 125
        </span>
    </div>

    <div style="padding:25px">

        <table class="ad-table">
            <thead>
                <tr>
                    <th>Peringkat</th>
                    <th>Intent</th>
                    <th>Total Ditanyakan</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>1</td>
                    <td>Jam Operasional</td>
                    <td><strong>42</strong></td>
                </tr>

                <tr>
                    <td>2</td>
                    <td>Harga Print</td>
                    <td><strong>31</strong></td>
                </tr>

                <tr>
                    <td>3</td>
                    <td>Booking Rental</td>
                    <td><strong>24</strong></td>
                </tr>

                <tr>
                    <td>4</td>
                    <td>Servis Laptop</td>
                    <td><strong>18</strong></td>
                </tr>

                <tr>
                    <td>5</td>
                    <td>Lokasi Toko</td>
                    <td><strong>10</strong></td>
                </tr>

            </tbody>
        </table>

    </div>

</div> -->

    {{-- ── TABLE CARD ── --}}
    <div class="ad-card">

        <div class="ad-card-header">
            <div>
                <p class="ad-card-title">Data Booking</p>
                <p class="ad-card-sub">Kelola semua pesanan masuk dari pelanggan</p>
            </div>
            <span class="ad-total-pill">
                📦 {{ $total }} Total
            </span>
        </div>

        <div class="ad-table-wrap">
            <table class="ad-table">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Pelanggan</th>
                        <th>Layanan</th>
                        <th>Harga</th>
                        <th>Bukti Bayar</th>
                        <th>Status</th>
                        <th class="center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                @foreach($bookings as $b)
                    <tr>
                        <td><span class="ad-row-num">{{ $loop->iteration }}</span></td>

                        <td>
                            <div class="ad-customer">{{ $b->name }}</div>
                            @if($b->phone)
                                <div class="ad-customer-phone">📱 {{ $b->phone }}</div>
                            @endif
                        </td>

                        <td>
                            <span class="ad-service">{{ $b->service }}</span>
                        </td>

                        <td>
                            <span class="ad-price">Rp {{ number_format($b->price, 0, ',', '.') }}</span>
                        </td>

                        <td>
                            @if($b->payment_proof)
                                <img src="{{ asset('storage/'.$b->payment_proof) }}"
                                     class="ad-proof"
                                     alt="Bukti Bayar"
                                     onclick="openLightbox('{{ asset('storage/'.$b->payment_proof) }}')">
                            @else
                                <span class="ad-no-proof">—</span>
                            @endif
                        </td>

                        <td>
                            @if($b->status == 'pending')
                                <span class="ad-badge pending">
                                    <span class="ad-badge-dot"></span>Pending
                                </span>
                            @elseif($b->status == 'selesai')
                                <span class="ad-badge selesai">
                                    <span class="ad-badge-dot"></span>Selesai
                                </span>
                            @else
                                <span class="ad-badge ditolak">
                                    <span class="ad-badge-dot"></span>Ditolak
                                </span>
                            @endif
                        </td>

                        <td class="center">
                            <div class="ad-actions">
                                <form method="POST" action="/admin/status/{{ $b->id }}/selesai" style="display:inline">
                                    @csrf
                                    <button type="submit" class="ad-btn-approve" title="Setujui">&#10003;</button>
                                </form>
                                <form method="POST" action="/admin/status/{{ $b->id }}/ditolak" style="display:inline">
                                    @csrf
                                    <button type="submit" class="ad-btn-reject" title="Tolak">&#10005;</button>
                                </form>
                            </div>
                        </td>

                    </tr>
                @endforeach
                </tbody>

            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="ad-pagination">
            {{ $bookings->links() }}
        </div>

    </div>

    {{-- FOOTER --}}
    <div class="ad-footer">
        &copy; {{ date('Y') }} Palaka Rental. All rights reserved.
    </div>

</div>

<script>
function openLightbox(src) {
    document.getElementById('lightbox-img').src = src;
    document.getElementById('lightbox').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    document.getElementById('lightbox').classList.remove('active');
    document.body.style.overflow = '';
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeLightbox();
});
</script>

@endsection