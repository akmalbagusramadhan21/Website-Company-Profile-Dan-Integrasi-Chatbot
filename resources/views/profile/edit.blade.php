<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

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
        --shadow-card: 0 2px 16px 0 rgba(26,86,232,0.07), 0 1px 3px rgba(0,0,0,0.04);
        --transition: all 0.25s cubic-bezier(0.4,0,0.2,1);
    }

    * { box-sizing: border-box; }

    .pf-page {
        font-family: var(--font-body);
        color: var(--pr-text);
        max-width: 780px;
        margin: 0 auto;
        padding: 40px 20px 60px;
    }

    /* ── PAGE HEADER ───────────────────────────── */
    .pf-header {
        margin-bottom: 32px;
    }

    .pf-header-label {
        font-family: var(--font-display);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: var(--pr-brand);
        display: block;
        margin-bottom: 8px;
    }

    .pf-header h1 {
        font-family: var(--font-display);
        font-size: clamp(1.6rem, 3vw, 2rem);
        font-weight: 800;
        letter-spacing: -0.025em;
        color: var(--pr-dark);
        margin: 0 0 6px;
        line-height: 1.1;
    }

    .pf-header p {
        font-size: 0.9rem;
        color: var(--pr-muted);
        margin: 0;
    }

    /* ── AVATAR BANNER ─────────────────────────── */
    .pf-banner {
        background: var(--pr-dark);
        border-radius: var(--radius-lg);
        padding: 28px 32px;
        display: flex;
        align-items: center;
        gap: 22px;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }

    .pf-banner::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse 60% 80% at 100% 50%, rgba(26,86,232,0.3) 0%, transparent 60%);
        pointer-events: none;
    }

    .pf-banner::after {
        content: '';
        position: absolute;
        inset: 0;
        background-image: radial-gradient(circle, rgba(255,255,255,0.04) 1px, transparent 1px);
        background-size: 24px 24px;
        pointer-events: none;
    }

    .pf-avatar {
        width: 60px; height: 60px;
        background: var(--pr-brand);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-family: var(--font-display);
        font-size: 1.5rem;
        font-weight: 800;
        color: #fff;
        flex-shrink: 0;
        position: relative;
        z-index: 1;
        text-transform: uppercase;
        border: 2px solid rgba(255,255,255,0.15);
    }

    .pf-banner-info {
        position: relative;
        z-index: 1;
    }

    .pf-banner-name {
        font-family: var(--font-display);
        font-size: 1.1rem;
        font-weight: 700;
        color: #fff;
        margin: 0 0 3px;
    }

    .pf-banner-email {
        font-size: 13px;
        color: rgba(255,255,255,0.5);
        margin: 0;
    }

    .pf-banner-role {
        margin-left: auto;
        position: relative;
        z-index: 1;
        background: rgba(255,255,255,0.1);
        border: 1px solid rgba(255,255,255,0.15);
        border-radius: 100px;
        padding: 5px 14px;
        font-size: 12px;
        font-weight: 600;
        color: rgba(255,255,255,0.7);
        text-transform: capitalize;
        letter-spacing: 0.05em;
    }

    /* ── SECTION CARD ──────────────────────────── */
    .pf-card {
        background: var(--pr-white);
        border: 1px solid var(--pr-border);
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow-card);
        margin-bottom: 20px;
    }

    .pf-card-header {
        padding: 20px 28px 0;
        display: flex;
        align-items: center;
        gap: 12px;
        border-bottom: 1px solid var(--pr-border);
        padding-bottom: 18px;
        margin-bottom: 0;
    }

    .pf-card-icon {
        width: 38px; height: 38px;
        border-radius: var(--radius-sm);
        background: var(--pr-brand-light);
        display: flex; align-items: center; justify-content: center;
        font-size: 17px;
        flex-shrink: 0;
    }

    .pf-card-icon.red { background: #fee2e2; }

    .pf-card-title {
        font-family: var(--font-display);
        font-size: 0.95rem;
        font-weight: 700;
        color: var(--pr-dark);
        margin: 0 0 2px;
    }

    .pf-card-desc {
        font-size: 12px;
        color: var(--pr-muted);
        margin: 0;
    }

    .pf-card-body {
        padding: 24px 28px 28px;
    }

    /* ── DANGER CARD ───────────────────────────── */
    .pf-card.danger {
        border-color: #fecaca;
    }

    .pf-card.danger .pf-card-header {
        background: #fff5f5;
        border-bottom-color: #fecaca;
    }

    .pf-card.danger .pf-card-title { color: #dc2626; }
    </style>

    <div class="pf-page">

        {{-- ── PAGE HEADER ──────────────────────────── --}}
        <div class="pf-header">
            <span class="pf-header-label">Akun Saya</span>
            <h1>Pengaturan Profil</h1>
            <p>Kelola informasi akun, keamanan, dan preferensi Anda.</p>
        </div>

        {{-- ── AVATAR BANNER ────────────────────────── --}}
        <div class="pf-banner">
            <div class="pf-avatar">{{ substr(auth()->user()->name, 0, 1) }}</div>
            <div class="pf-banner-info">
                <p class="pf-banner-name">{{ auth()->user()->name }}</p>
                <p class="pf-banner-email">{{ auth()->user()->email }}</p>
            </div>
            <div class="pf-banner-role">{{ auth()->user()->role ?? 'user' }}</div>
        </div>

        {{-- ── UPDATE PROFILE ───────────────────────── --}}
        <div class="pf-card">
            <div class="pf-card-header">
                <div class="pf-card-icon">👤</div>
                <div>
                    <p class="pf-card-title">Informasi Profil</p>
                    <p class="pf-card-desc">Perbarui nama dan alamat email akun Anda.</p>
                </div>
            </div>
            <div class="pf-card-body">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        {{-- ── UPDATE PASSWORD ──────────────────────── --}}
        <div class="pf-card">
            <div class="pf-card-header">
                <div class="pf-card-icon">🔐</div>
                <div>
                    <p class="pf-card-title">Ubah Password</p>
                    <p class="pf-card-desc">Gunakan password yang kuat dan unik untuk keamanan akun.</p>
                </div>
            </div>
            <div class="pf-card-body">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        {{-- ── DELETE ACCOUNT ───────────────────────── --}}
        <div class="pf-card danger">
            <div class="pf-card-header">
                <div class="pf-card-icon red">⚠️</div>
                <div>
                    <p class="pf-card-title">Hapus Akun</p>
                    <p class="pf-card-desc">Tindakan ini permanen dan tidak dapat dibatalkan.</p>
                </div>
            </div>
            <div class="pf-card-body">
                @include('profile.partials.delete-user-form')
            </div>
        </div>

    </div>

</x-app-layout>