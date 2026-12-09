@extends('layouts.app')

@section('content')

{{-- FONTS --}}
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
    --shadow-hover: 0 8px 32px 0 rgba(26,86,232,0.13), 0 2px 8px rgba(0,0,0,0.06);
    --transition: all 0.25s cubic-bezier(0.4,0,0.2,1);
}


* { box-sizing: border-box; }

.pr-page {
    font-family: var(--font-body);
    color: var(--pr-text);
    background: var(--pr-surface);
    padding: 0;
    margin: 0;
}

/* ── HERO ── */
.pr-hero {
    position: relative;
    background: var(--pr-dark);
    border-radius: var(--radius-xl);
    padding: 90px 40px 80px;
    text-align: center;
    overflow: hidden;
    margin-bottom: 80px;
}

.pr-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
        radial-gradient(ellipse 70% 60% at 20% 10%, rgba(26,86,232,0.45) 0%, transparent 60%),
        radial-gradient(ellipse 50% 50% at 80% 90%, rgba(249,115,22,0.22) 0%, transparent 55%);
    pointer-events: none;
}

.pr-hero::after {
    content: '';
    position: absolute;
    inset: 0;
    background-image:
        radial-gradient(circle, rgba(255,255,255,0.06) 1px, transparent 1px);
    background-size: 28px 28px;
    pointer-events: none;
}

.pr-hero-inner { position: relative; z-index: 1; }

.pr-hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.15);
    border-radius: 100px;
    padding: 6px 16px;
    font-family: var(--font-body);
    font-size: 13px;
    font-weight: 500;
    color: rgba(255,255,255,0.75);
    letter-spacing: 0.02em;
    margin-bottom: 28px;
}

.pr-hero-badge span {
    width: 6px; height: 6px;
    background: #4ade80;
    border-radius: 50%;
    display: inline-block;
    box-shadow: 0 0 0 3px rgba(74,222,128,0.25);
}

.pr-hero h1 {
    font-family: var(--font-display);
    font-size: clamp(2.2rem, 5vw, 3.5rem);
    font-weight: 800;
    color: #ffffff;
    line-height: 1.1;
    letter-spacing: -0.02em;
    margin: 0 0 20px;
    max-width: 680px;
    margin-left: auto;
    margin-right: auto;
}

.pr-hero h1 em {
    font-style: normal;
    color: transparent;
    -webkit-background-clip: text;
    background-clip: text;
    background-image: linear-gradient(90deg, #60a5fa, #a78bfa);
}

.pr-hero p {
    font-size: 1.05rem;
    color: rgba(255,255,255,0.6);
    margin: 0 0 36px;
    font-weight: 300;
    max-width: 440px;
    margin-left: auto;
    margin-right: auto;
    line-height: 1.7;
}

.pr-btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--pr-brand);
    color: #fff;
    font-family: var(--font-body);
    font-size: 15px;
    font-weight: 500;
    padding: 13px 28px;
    border-radius: var(--radius-md);
    text-decoration: none;
    transition: var(--transition);
    letter-spacing: 0.01em;
}

.pr-btn-primary:hover {
    background: var(--pr-brand-dark);
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(26,86,232,0.35);
    color: #fff;
    text-decoration: none;
}

.pr-btn-primary svg { width: 18px; height: 18px; stroke: currentColor; }

/* ── ABOUT ── */
.pr-about {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 48px;
    align-items: center;
    margin-bottom: 80px;
    padding: 0 8px;
}

.pr-about-label {
    font-family: var(--font-display);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--pr-brand);
    margin-bottom: 14px;
}

.pr-about h2 {
    font-family: var(--font-display);
    font-size: clamp(1.6rem, 3vw, 2.1rem);
    font-weight: 700;
    line-height: 1.2;
    letter-spacing: -0.02em;
    margin: 0 0 18px;
    color: var(--pr-text);
}

.pr-about p {
    font-size: 0.97rem;
    color: var(--pr-muted);
    line-height: 1.8;
    margin: 0;
}

.pr-about-visual {
    background: var(--pr-white);
    border: 1px solid var(--pr-border);
    border-radius: var(--radius-lg);
    padding: 36px;
    display: flex;
    flex-direction: column;
    gap: 20px;
    box-shadow: var(--shadow-card);
}

.pr-stat {
    display: flex;
    align-items: center;
    gap: 18px;
}

.pr-stat-icon {
    width: 48px; height: 48px;
    border-radius: var(--radius-sm);
    background: var(--pr-brand-light);
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    font-size: 22px;
}

.pr-stat-text strong {
    display: block;
    font-family: var(--font-display);
    font-size: 1.35rem;
    font-weight: 700;
    color: var(--pr-text);
    line-height: 1;
    margin-bottom: 3px;
}

.pr-stat-text span {
    font-size: 0.82rem;
    color: var(--pr-muted);
}

.pr-divider {
    height: 1px;
    background: var(--pr-border);
    margin: 4px 0;
}

/* ── SERVICES ── */
.pr-section-head {
    text-align: center;
    margin-bottom: 48px;
}

.pr-section-label {
    font-family: var(--font-display);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--pr-brand);
    display: block;
    margin-bottom: 12px;
}

.pr-section-head h2 {
    font-family: var(--font-display);
    font-size: clamp(1.6rem, 3vw, 2.2rem);
    font-weight: 700;
    letter-spacing: -0.02em;
    margin: 0;
    color: var(--pr-text);
}

.pr-services {
    margin-bottom: 80px;
}

.pr-services-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.pr-service-card {
    background: var(--pr-white);
    border: 1px solid var(--pr-border);
    border-radius: var(--radius-lg);
    padding: 36px 28px;
    transition: var(--transition);
    position: relative;
    overflow: hidden;
}

.pr-service-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--pr-brand), #818cf8);
    opacity: 0;
    transition: var(--transition);
}

.pr-service-card:hover {
    box-shadow: var(--shadow-hover);
    transform: translateY(-5px);
    border-color: rgba(26,86,232,0.2);
}

.pr-service-card:hover::before { opacity: 1; }

.pr-service-icon {
    width: 56px; height: 56px;
    border-radius: var(--radius-sm);
    background: var(--pr-brand-light);
    display: flex; align-items: center; justify-content: center;
    font-size: 26px;
    margin-bottom: 22px;
}

.pr-service-card h3 {
    font-family: var(--font-display);
    font-size: 1.1rem;
    font-weight: 700;
    margin: 0 0 10px;
    color: var(--pr-text);
}

.pr-service-card p {
    font-size: 0.9rem;
    color: var(--pr-muted);
    margin: 0;
    line-height: 1.7;
}

/* ── WHY US ── */
.pr-why {
    margin-bottom: 80px;
}

.pr-why-box {
    background: var(--pr-dark);
    border-radius: var(--radius-xl);
    padding: 64px 48px;
    position: relative;
    overflow: hidden;
}

.pr-why-box::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(ellipse 60% 80% at 100% 50%, rgba(26,86,232,0.3) 0%, transparent 60%);
    pointer-events: none;
}

.pr-why-box .pr-section-label { color: #93c5fd; }

.pr-why-box h2 {
    font-family: var(--font-display);
    font-size: clamp(1.5rem, 3vw, 2.1rem);
    font-weight: 700;
    letter-spacing: -0.02em;
    color: #fff;
    margin: 0 0 48px;
}

.pr-why-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 28px;
    position: relative;
}

.pr-why-item {
    position: relative;
}

.pr-why-number {
    font-family: var(--font-display);
    font-size: 3rem;
    font-weight: 800;
    color: rgba(255,255,255,0.06);
    line-height: 1;
    margin-bottom: 12px;
    letter-spacing: -0.03em;
}

.pr-why-item h3 {
    font-family: var(--font-display);
    font-size: 1.05rem;
    font-weight: 700;
    color: #fff;
    margin: 0 0 8px;
}

.pr-why-item p {
    font-size: 0.88rem;
    color: rgba(255,255,255,0.5);
    margin: 0;
    line-height: 1.7;
}

.pr-why-sep {
    position: absolute;
    top: 0; bottom: 0;
    width: 1px;
    background: rgba(255,255,255,0.08);
    left: calc(33.33% - 14px);
}

/* ── MAP ── */
.pr-location {
    margin-bottom: 80px;
}

.pr-map-wrapper {
    background: var(--pr-white);
    border: 1px solid var(--pr-border);
    border-radius: var(--radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow-card);
}

.pr-map-header {
    padding: 20px 28px;
    border-bottom: 1px solid var(--pr-border);
    display: flex;
    align-items: center;
    gap: 10px;
}

.pr-map-dot {
    width: 10px; height: 10px;
    background: var(--pr-accent);
    border-radius: 50%;
    box-shadow: 0 0 0 3px rgba(249,115,22,0.2);
}

.pr-map-header span {
    font-family: var(--font-display);
    font-size: 0.92rem;
    font-weight: 600;
    color: var(--pr-text);
}

.pr-map-wrapper iframe {
    display: block;
    width: 100%;
    height: 340px;
    border: none;
}

/* ── CTA ── */
.pr-cta {
    background: linear-gradient(135deg, var(--pr-brand) 0%, #4f46e5 100%);
    border-radius: var(--radius-xl);
    padding: 72px 40px;
    text-align: center;
    position: relative;
    overflow: hidden;
    margin-bottom: 16px;
}

.pr-cta::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image: radial-gradient(circle, rgba(255,255,255,0.07) 1px, transparent 1px);
    background-size: 24px 24px;
    pointer-events: none;
}

.pr-cta-inner { position: relative; }

.pr-cta h2 {
    font-family: var(--font-display);
    font-size: clamp(1.6rem, 3vw, 2.3rem);
    font-weight: 800;
    color: #fff;
    letter-spacing: -0.02em;
    margin: 0 0 10px;
}

.pr-cta p {
    color: rgba(255,255,255,0.65);
    font-size: 0.97rem;
    margin: 0 0 32px;
}

.pr-btn-cta {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #ffffff;
    color: var(--pr-brand);
    font-family: var(--font-body);
    font-size: 15px;
    font-weight: 600;
    padding: 14px 30px;
    border-radius: var(--radius-md);
    text-decoration: none;
    transition: var(--transition);
}

.pr-btn-cta:hover {
    background: #f0f4ff;
    transform: translateY(-2px);
    box-shadow: 0 10px 28px rgba(0,0,0,0.2);
    color: var(--pr-brand);
    text-decoration: none;
}

/* ── RESPONSIVE ── */
@media (max-width: 768px) {
    .pr-hero { padding: 60px 24px; border-radius: var(--radius-lg); }
    .pr-about { grid-template-columns: 1fr; gap: 32px; }
    .pr-services-grid { grid-template-columns: 1fr; }
    .pr-why-grid { grid-template-columns: 1fr; gap: 20px; }
    .pr-why-sep { display: none; }
    .pr-why-box { padding: 40px 24px; border-radius: var(--radius-lg); }
    .pr-cta { padding: 48px 24px; border-radius: var(--radius-lg); }
}
</style>

<div class="pr-page">

{{-- ── HERO ── --}}
<section class="pr-hero">
    <div class="pr-hero-inner">
        <div class="pr-hero-badge">
            <span></span>
            Layanan Aktif &amp; Terpercaya
        </div>
        <h1>Palaka Rental &mdash; <em>Print, Service &amp; Rental</em> Komputer</h1>
        <p>Jasa print dokumen, service komputer, dan rental komputer yang cepat, terjangkau, dan berkualitas.</p>
        <a href="/services" class="pr-btn-primary">
            Lihat Layanan
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 12h14M12 5l7 7-7 7"/>
            </svg>
        </a>
    </div>
</section>

{{-- ── TENTANG ── --}}
<section class="pr-about">
    <div>
        <div class="pr-about-label">Tentang Kami</div>
        <h2>Solusi Teknologi untuk Semua Kebutuhan Anda</h2>
        <p>
            Palaka Rental adalah penyedia layanan teknologi yang melayani jasa print dokumen, service komputer dan laptop, serta penyewaan komputer untuk berbagai kebutuhan. Kami hadir untuk memberikan solusi yang cepat, praktis, dan terpercaya bagi pelajar, mahasiswa, karyawan, maupun pelaku usaha.

            Dengan mengutamakan kualitas layanan, harga yang terjangkau, dan kepuasan pelanggan, Palaka Rental berkomitmen menjadi mitra terbaik dalam memenuhi kebutuhan teknologi Anda. Didukung oleh tim yang profesional dan berpengalaman, kami siap membantu Anda mendapatkan layanan yang aman, nyaman, dan berkualitas.
        </p>
    </div>
    <div class="pr-about-visual">
        <div class="pr-stat">
            <div class="pr-stat-icon">🖨️</div>
            <div class="pr-stat-text">
                <strong>Print Cepat</strong>
                <span>Hitam putih &amp; berwarna</span>
            </div>
        </div>
        <div class="pr-divider"></div>
        <div class="pr-stat">
            <div class="pr-stat-icon">💻</div>
            <div class="pr-stat-text">
                <strong>Service Profesional</strong>
                <span>Laptop &amp; komputer semua merk</span>
            </div>
        </div>
        <div class="pr-divider"></div>
        <div class="pr-stat">
            <div class="pr-stat-icon">🖥️</div>
            <div class="pr-stat-text">
                <strong>Rental Fleksibel</strong>
                <span>Bisa Booking sebelum datang ke Toko</span>
            </div>
        </div>
    </div>
</section>

{{-- ── LAYANAN ── --}}
<section class="pr-services">
    <div class="pr-section-head">
        <span class="pr-section-label">Layanan Kami</span>
        <h2>Apa yang Kami Tawarkan</h2>
    </div>
    <div class="pr-services-grid">
        <div class="pr-service-card">
            <div class="pr-service-icon">🖨️</div>
            <h3>Print Dokumen</h3>
            <p>Cetak dokumen cepat dan berkualitas dengan harga terjangkau dari yang Hitam-putih hingga berwarna.</p>
        </div>
        <div class="pr-service-card">
            <div class="pr-service-icon">💻</div>
            <h3>Service Komputer</h3>
            <p>Perbaikan laptop dan komputer oleh teknisi berpengalaman.</p>
        </div>
        <div class="pr-service-card">
            <div class="pr-service-icon">🖥️</div>
            <h3>Rental Komputer</h3>
            <p>Sewa komputer untuk kebutuhan kantor, event, atau pribadi.</p>
        </div>
    </div>
</section>

{{-- ── KENAPA KAMI ── --}}
<section class="pr-why">
    <div class="pr-why-box">
        <span class="pr-section-label">Keunggulan</span>
        <h2>Kenapa Pilih Kami?</h2>
        <div class="pr-why-grid">
            <div class="pr-why-item">
                <div class="pr-why-number">01</div>
                <h3>⚡ Cepat</h3>
                <p>Proses pengerjaan cepat dan tepat waktu, tanpa menunggu lama.</p>
            </div>
            <div class="pr-why-item">
                <div class="pr-why-number">02</div>
                <h3>💰 Terjangkau</h3>
                <p>Harga bersahabat untuk semua kalangan, transparan tanpa biaya tersembunyi.</p>
            </div>
            <div class="pr-why-item">
                <div class="pr-why-number">03</div>
                <h3>✅ Berkualitas</h3>
                <p>Hasil kerja rapi dan profesional yang bisa Anda andalkan.</p>
            </div>
        </div>
    </div>
</section>

{{-- ── LOKASI ── --}}
<section class="pr-location">
    <div class="pr-section-head">
        <span class="pr-section-label">Lokasi</span>
        <h2>Temukan Kami di Sini</h2>
    </div>
    <div class="pr-map-wrapper">
        <div class="pr-map-header">
            <div class="pr-map-dot"></div>
            <span>Palaka Rental &mdash; Buka Setiap Hari</span>
        </div>
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.2037952128694!2d106.81688987499153!3d-6.367666793622454!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69ec1dbd2d874f%3A0x55e5460b278bf0e!2sPalaka%20Rental!5e0!3m2!1sid!2sid!4v1777565656249!5m2!1sid!2sid"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>
</section>

{{-- ── CTA ── --}}
<section class="pr-cta">
    <div class="pr-cta-inner">
        <h2>Butuh Layanan Kami?</h2>
        <p>Booking sekarang dan dapatkan pelayanan terbaik dari tim kami.</p>
        <a href="/booking" class="pr-btn-cta">
            Booking Sekarang
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 12h14M12 5l7 7-7 7"/>
            </svg>
        </a>
    </div>
</section>

</div>
@endsection