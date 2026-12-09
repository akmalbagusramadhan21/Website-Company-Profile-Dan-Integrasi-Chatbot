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
    --transition: all 0.28s cubic-bezier(0.4,0,0.2,1);
}


* { box-sizing: border-box; }

.sv-page {
    font-family: var(--font-body);
    color: var(--pr-text);
}

/* ── HERO ── */
.sv-hero {
    text-align: center;
    padding: 64px 24px 56px;
    position: relative;
    margin-bottom: 56px;
}

.sv-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(ellipse 70% 90% at 50% 0%, rgba(26,86,232,0.07) 0%, transparent 70%);
    pointer-events: none;
    border-radius: var(--radius-xl);
}

.sv-hero-label {
    display: inline-block;
    font-family: var(--font-display);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--pr-brand);
    background: var(--pr-brand-light);
    padding: 5px 14px;
    border-radius: 100px;
    margin-bottom: 20px;
}

.sv-hero h1 {
    font-family: var(--font-display);
    font-size: clamp(2rem, 4.5vw, 3rem);
    font-weight: 800;
    letter-spacing: -0.025em;
    color: var(--pr-dark);
    margin: 0 0 16px;
    line-height: 1.1;
}

.sv-hero p {
    font-size: 1rem;
    color: var(--pr-muted);
    max-width: 480px;
    margin: 0 auto;
    line-height: 1.75;
    font-weight: 300;
}

/* ── SERVICE CARDS ── */
.sv-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 22px;
    margin-bottom: 72px;
}

.sv-card {
    background: var(--pr-white);
    border: 1px solid var(--pr-border);
    border-radius: var(--radius-lg);
    padding: 36px 28px 32px;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    position: relative;
    overflow: hidden;
    transition: var(--transition);
    box-shadow: var(--shadow-card);
}

.sv-card::after {
    content: '';
    position: absolute;
    bottom: 0; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--pr-brand), #818cf8);
    opacity: 0;
    transition: var(--transition);
}

.sv-card:hover {
    transform: translateY(-6px);
    box-shadow: var(--shadow-hover);
    border-color: rgba(26,86,232,0.18);
}

.sv-card:hover::after { opacity: 1; }

/* number watermark */
.sv-card-num {
    position: absolute;
    top: 16px; right: 20px;
    font-family: var(--font-display);
    font-size: 4.5rem;
    font-weight: 800;
    color: rgba(26,86,232,0.05);
    line-height: 1;
    letter-spacing: -0.04em;
    pointer-events: none;
    user-select: none;
}

.sv-card-icon {
    width: 60px; height: 60px;
    background: var(--pr-brand-light);
    border-radius: var(--radius-sm);
    display: flex; align-items: center; justify-content: center;
    font-size: 28px;
    margin-bottom: 24px;
    flex-shrink: 0;
}

.sv-card h2 {
    font-family: var(--font-display);
    font-size: 1.15rem;
    font-weight: 700;
    margin: 0 0 10px;
    color: var(--pr-text);
}

.sv-card p {
    font-size: 0.9rem;
    color: var(--pr-muted);
    line-height: 1.7;
    margin: 0 0 20px;
    flex: 1;
}

.sv-card-price {
    display: inline-flex;
    align-items: baseline;
    gap: 4px;
    margin-bottom: 22px;
}

.sv-card-price .label {
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--pr-muted);
}

.sv-card-price .amount {
    font-family: var(--font-display);
    font-size: 1.5rem;
    font-weight: 800;
    color: var(--pr-brand);
    letter-spacing: -0.02em;
}

.sv-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--pr-brand);
    color: #fff;
    font-family: var(--font-body);
    font-size: 14px;
    font-weight: 500;
    padding: 11px 22px;
    border-radius: var(--radius-sm);
    text-decoration: none;
    transition: var(--transition);
    width: 100%;
    justify-content: center;
}

.sv-btn:hover {
    background: var(--pr-brand-dark);
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(26,86,232,0.3);
    color: #fff;
    text-decoration: none;
}

.sv-btn svg { width: 16px; height: 16px; flex-shrink: 0; }

/* ── WHY US ── */
.sv-why {
    margin-bottom: 72px;
}

.sv-why-inner {
    background: var(--pr-dark);
    border-radius: var(--radius-xl);
    padding: 60px 48px;
    position: relative;
    overflow: hidden;
}

.sv-why-inner::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
        radial-gradient(ellipse 55% 70% at 0% 50%, rgba(26,86,232,0.35) 0%, transparent 55%),
        radial-gradient(ellipse 40% 50% at 100% 20%, rgba(99,102,241,0.2) 0%, transparent 50%);
    pointer-events: none;
}

.sv-why-inner::after {
    content: '';
    position: absolute;
    inset: 0;
    background-image: radial-gradient(circle, rgba(255,255,255,0.04) 1px, transparent 1px);
    background-size: 26px 26px;
    pointer-events: none;
}

.sv-why-head {
    position: relative;
    z-index: 1;
    margin-bottom: 44px;
}

.sv-why-head .sv-hero-label {
    background: rgba(255,255,255,0.1);
    color: #93c5fd;
    border: none;
}

.sv-why-head h2 {
    font-family: var(--font-display);
    font-size: clamp(1.5rem, 2.8vw, 2rem);
    font-weight: 700;
    color: #fff;
    letter-spacing: -0.02em;
    margin: 0;
}

.sv-why-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1px;
    background: rgba(255,255,255,0.07);
    border-radius: var(--radius-md);
    overflow: hidden;
    position: relative;
    z-index: 1;
}

.sv-why-item {
    background: rgba(255,255,255,0.03);
    padding: 32px 28px;
    transition: var(--transition);
}

.sv-why-item:hover {
    background: rgba(255,255,255,0.07);
}

.sv-why-icon {
    font-size: 1.6rem;
    margin-bottom: 14px;
    display: block;
}

.sv-why-item h3 {
    font-family: var(--font-display);
    font-size: 1rem;
    font-weight: 700;
    color: #fff;
    margin: 0 0 8px;
}

.sv-why-item p {
    font-size: 0.87rem;
    color: rgba(255,255,255,0.5);
    margin: 0;
    line-height: 1.7;
}

/* ── CTA ── */
.sv-cta {
    background: linear-gradient(135deg, var(--pr-brand) 0%, #4f46e5 100%);
    border-radius: var(--radius-xl);
    padding: 70px 40px;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.sv-cta::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image: radial-gradient(circle, rgba(255,255,255,0.07) 1px, transparent 1px);
    background-size: 24px 24px;
    pointer-events: none;
}

.sv-cta-inner { position: relative; }

.sv-cta h2 {
    font-family: var(--font-display);
    font-size: clamp(1.6rem, 3vw, 2.2rem);
    font-weight: 800;
    color: #fff;
    letter-spacing: -0.02em;
    margin: 0 0 10px;
}

.sv-cta p {
    color: rgba(255,255,255,0.6);
    font-size: 0.97rem;
    margin: 0 0 30px;
}

.sv-btn-cta {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #fff;
    color: var(--pr-brand);
    font-family: var(--font-body);
    font-size: 15px;
    font-weight: 600;
    padding: 14px 30px;
    border-radius: var(--radius-md);
    text-decoration: none;
    transition: var(--transition);
}

.sv-btn-cta:hover {
    background: #f0f4ff;
    transform: translateY(-2px);
    box-shadow: 0 10px 28px rgba(0,0,0,0.2);
    color: var(--pr-brand);
    text-decoration: none;
}

.sv-btn-cta svg { width: 18px; height: 18px; }

/* ── RESPONSIVE ── */
@media (max-width: 768px) {
    .sv-grid { grid-template-columns: 1fr; }
    .sv-why-grid { grid-template-columns: 1fr; }
    .sv-why-inner { padding: 40px 24px; border-radius: var(--radius-lg); }
    .sv-cta { padding: 48px 24px; border-radius: var(--radius-lg); }
    .sv-hero { padding: 48px 16px 40px; }
}
</style>

<div class="sv-page">

{{-- ── HERO ── --}}
<section class="sv-hero">
    <span class="sv-hero-label">Layanan Kami</span>
    <h1>Teknologi untuk Semua<br>Kebutuhan Anda</h1>
    <p>Kami menyediakan berbagai layanan teknologi untuk membantu kebutuhan Anda dengan cepat, terpercaya, dan harga terjangkau.</p>
</section>

{{-- ── SERVICE CARDS ── --}}
<div class="sv-grid">

    {{-- CARD 1 --}}
    <div class="sv-card">
        <div class="sv-card-num">01</div>
        <div class="sv-card-icon">🖨️</div>
        <h2>Print Dokumen</h2>
        <p>Cetak dokumen hitam putih &amp; warna dengan hasil tajam dan cepat.</p>
        <div class="sv-card-price">
            <span class="label">Mulai</span>
            <span class="amount">Rp 500</span>
        </div>
        <a href="/booking" class="sv-btn">
            Pesan Sekarang
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 12h14M12 5l7 7-7 7"/>
            </svg>
        </a>
    </div>

    {{-- CARD 2 --}}
    <div class="sv-card">
        <div class="sv-card-num">02</div>
        <div class="sv-card-icon">💻</div>
        <h2>Service Komputer</h2>
        <p>Perbaikan laptop &amp; komputer oleh teknisi profesional dan berpengalaman.</p>
        <div class="sv-card-price">
            <span class="label">Mulai</span>
            <span class="amount">Rp 50.000</span>
        </div>
        <a href="/booking" class="sv-btn">
            Pesan Sekarang
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 12h14M12 5l7 7-7 7"/>
            </svg>
        </a>
    </div>

    {{-- CARD 3 --}}
    <div class="sv-card">
        <div class="sv-card-num">03</div>
        <div class="sv-card-icon">⚙️</div>
        <h2>Install Windows</h2>
        <p>Install ulang Windows + aplikasi lengkap siap digunakan.</p>
        <div class="sv-card-price">
            <span class="label">Harga</span>
            <span class="amount">Rp 100.000</span>
        </div>
        <a href="/booking" class="sv-btn">
            Pesan Sekarang
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 12h14M12 5l7 7-7 7"/>
            </svg>
        </a>
    </div>

</div>

{{-- ── KENAPA KAMI ── --}}
<section class="sv-why">
    <div class="sv-why-inner">
        <div class="sv-why-head">
            <span class="sv-hero-label">Keunggulan</span>
            <h2>Kenapa Pilih Kami?</h2>
        </div>
        <div class="sv-why-grid">
            <div class="sv-why-item">
                <span class="sv-why-icon">⚡</span>
                <h3>Cepat</h3>
                <p>Proses pengerjaan cepat dan tepat waktu tanpa menunggu lama.</p>
            </div>
            <div class="sv-why-item">
                <span class="sv-why-icon">💰</span>
                <h3>Terjangkau</h3>
                <p>Harga bersahabat untuk semua kalangan, transparan tanpa biaya tersembunyi.</p>
            </div>
            <div class="sv-why-item">
                <span class="sv-why-icon">✅</span>
                <h3>Berkualitas</h3>
                <p>Hasil rapi dan memuaskan pelanggan dengan standar profesional.</p>
            </div>
        </div>
    </div>
</section>

{{-- ── CTA ── --}}
<section class="sv-cta">
    <div class="sv-cta-inner">
        <h2>Butuh Layanan Kami?</h2>
        <p>Booking sekarang dan kami siap membantu Anda.</p>
        <a href="/booking" class="sv-btn-cta">
            Booking Sekarang
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 12h14M12 5l7 7-7 7"/>
            </svg>
        </a>
    </div>
</section>

</div>
@endsection