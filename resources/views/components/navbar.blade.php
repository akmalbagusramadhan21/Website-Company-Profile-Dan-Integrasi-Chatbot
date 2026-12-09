<style>
@import url('https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap');

:root {
    --pr-brand: #1a56e8;
    --pr-brand-dark: #1241c4;
    --pr-dark: #0d0f1a;
    --pr-border-dark: rgba(255,255,255,0.08);
    --font-display: 'Syne', sans-serif;
    --font-body: 'DM Sans', sans-serif;
    --radius-sm: 8px;
    --radius-md: 14px;
    --transition: all 0.22s cubic-bezier(0.4,0,0.2,1);
}

.nav-wrap {
    background: rgba(13, 15, 26, 0.55); /* transparan elegan */
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
    border-bottom: 1px solid rgba(255,255,255,0.08);
    position: sticky;
    top: 0;
    z-index: 100;
    font-family: var(--font-body);
    box-shadow: 0 8px 32px rgba(0,0,0,0.18);
    transition: all 0.3s ease;
}


.nav-wrap.scrolled {
    background: rgba(13, 15, 26, 0.82);
    box-shadow: 0 10px 35px rgba(0,0,0,0.28);
}

.nav-inner {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 28px;
    height: 68px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
}

/* ── BRAND ── */
.nav-brand {
    display: flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
    flex-shrink: 0;
}

.nav-brand-icon {
    width: 38px;
    height: 38px;
    background: linear-gradient(135deg, #1a56e8, #60a5fa);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
    box-shadow: 0 4px 14px rgba(26,86,232,0.35);
}

.nav-brand-text {
    font-family: var(--font-display);
    font-size: 1rem;
    font-weight: 800;
    color: #fff;
    letter-spacing: -0.02em;
    line-height: 1;
}

.nav-brand-text span { color: #60a5fa; }

/* ── LINKS ── */
.nav-links {
    display: flex;
    align-items: center;
    gap: 2px;
    flex: 1;
    justify-content: center;
}

.nav-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 14px;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 500;
    color: rgba(255,255,255,0.68);
    text-decoration: none;
    transition: var(--transition);
    white-space: nowrap;
}

.nav-link:hover {
    color: #fff;
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(10px);
}

.nav-link.active {
    color: #fff;
    background: rgba(255,255,255,0.12);
    box-shadow: inset 0 0 0 1px rgba(255,255,255,0.08);
}

.nav-link-icon { font-size: 13px; opacity: 0.8; }

/* Admin link special */
.nav-link.admin {
    color: #fbbf24;
}

.nav-link.admin:hover {
    color: #fbbf24;
    background: rgba(251,191,36,0.1);
}

/* ── RIGHT SIDE ── */
.nav-right {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-shrink: 0;
}

/* User chip */
.nav-user-chip {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255,255,255,0.06);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 100px;
    padding: 5px 14px 5px 8px;
}

.nav-user-avatar {
    width: 26px; height: 26px;
    background: var(--pr-brand);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 12px;
    font-weight: 700;
    color: #fff;
    font-family: var(--font-display);
    flex-shrink: 0;
    text-transform: uppercase;
}

.nav-user-name {
    font-size: 13px;
    font-weight: 500;
    color: rgba(255,255,255,0.85);
    max-width: 120px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* Buttons */
.nav-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-family: var(--font-body);
    font-size: 13px;
    font-weight: 500;
    padding: 7px 14px;
    border-radius: var(--radius-sm);
    text-decoration: none;
    transition: var(--transition);
    border: none;
    cursor: pointer;
    white-space: nowrap;
}

.nav-btn.profile {
    background: rgba(255,255,255,0.06);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,0.08);
}

.nav-btn.profile:hover {
    background: rgba(255,255,255,0.12);
    color: #fff;
}

.nav-btn.logout {
    background: rgba(239,68,68,0.12);
    color: #fca5a5;
    border: 1px solid rgba(239,68,68,0.2);
}

.nav-btn.logout:hover {
    background: rgba(239,68,68,0.22);
    color: #fff;
}

.nav-btn.login {
    background: var(--pr-brand);
    color: #fff;
}

.nav-btn.login:hover {
    background: var(--pr-brand-dark);
    transform: translateY(-1px);
    box-shadow: 0 4px 14px rgba(26,86,232,0.35);
    color: #fff;
    text-decoration: none;
}

.nav-btn.register {
    background: rgba(255,255,255,0.06);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,0.08);
}

.nav-btn.register:hover {
    background: rgba(255,255,255,0.12);
    color: #fff;
}

/* ── MOBILE TOGGLE ── */
.nav-mobile-toggle {
    display: none;
    background: none;
    border: 1px solid rgba(255,255,255,0.15);
    border-radius: var(--radius-sm);
    width: 36px; height: 36px;
    align-items: center; justify-content: center;
    cursor: pointer;
    flex-direction: column;
    gap: 4px;
    padding: 8px;
}

.nav-mobile-toggle span {
    display: block;
    width: 18px; height: 2px;
    background: rgba(255,255,255,0.7);
    border-radius: 2px;
    transition: var(--transition);
}

/* ── MOBILE MENU ── */
.nav-mobile {
    display: none;
    background: rgba(17, 24, 39, 0.88);
    backdrop-filter: blur(18px);
    border-top: 1px solid rgba(255,255,255,0.06);
    padding: 12px 16px 16px;
}

.nav-mobile.open { display: block; }

.nav-mobile-link {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 11px 14px;
    border-radius: var(--radius-sm);
    font-size: 14px;
    font-weight: 500;
    color: rgba(255,255,255,0.65);
    text-decoration: none;
    transition: var(--transition);
    margin-bottom: 2px;
}

.nav-mobile-link:hover {
    background: rgba(255,255,255,0.07);
    color: #fff;
    text-decoration: none;
}

.nav-mobile-divider {
    height: 1px;
    background: rgba(255,255,255,0.07);
    margin: 10px 0;
}

.nav-mobile-user {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 14px;
    margin-bottom: 8px;
}

.nav-mobile-user-avatar {
    width: 32px; height: 32px;
    background: var(--pr-brand);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 13px;
    font-weight: 700;
    color: #fff;
    font-family: var(--font-display);
    text-transform: uppercase;
}

.nav-mobile-user-name {
    font-size: 14px;
    font-weight: 600;
    color: #fff;
}

/* ── RESPONSIVE ── */
@media (max-width: 900px) {
    .nav-links { display: none; }
    .nav-right  { display: none; }
    .nav-mobile-toggle { display: flex; }
}

.nav-logo {
    width: 60px;
    height: 60px;
    object-fit: contain;
    margin-right: 12px;
}

</style>

<nav class="nav-wrap">
    <div class="nav-inner">

        {{-- BRAND --}}
        <a href="/" class="nav-brand">
            <img src="{{ asset('images/logo_rental.png') }}" alt="Palaka Rental" class="nav-logo">
            <div class="nav-brand-text">Palaka <span>Rental</span></div>
        </a>

        {{-- DESKTOP LINKS --}}
        <div class="nav-links">
            <a href="/" class="nav-link">
                <span class="nav-link-icon">🏠</span> Home
            </a>
            <a href="/services" class="nav-link">
                <span class="nav-link-icon">🛠️</span> Layanan
            </a>
            <a href="/booking" class="nav-link">
                <span class="nav-link-icon">📋</span> Booking
            </a>
            <a href="/user" class="nav-link">
                <span class="nav-link-icon">👤</span> Dashboard Saya
            </a>
            @auth
    @if(auth()->user()->role == 'admin')
        <a href="/admin" class="nav-link admin">
            <span class="nav-link-icon">⚡</span> Admin
        </a>
    @endif
@endauth
        </div>

        {{-- DESKTOP RIGHT --}}
        <div class="nav-right">
            @auth
                {{-- User chip --}}
                <div class="nav-user-chip">
                    <div class="nav-user-avatar">{{ substr(auth()->user()->name, 0, 1) }}</div>
                    <span class="nav-user-name">{{ auth()->user()->name }}</span>
                </div>

                <a href="{{ route('profile.edit') }}" class="nav-btn profile">
                    Profile
                </a>

                <form method="POST" action="{{ route('logout') }}" class="inline" style="display:inline;">
                    @csrf
                    <button type="submit" class="nav-btn logout">Logout</button>
                </form>
            @else
                <a href="/login" class="nav-btn login">Login</a>
                <a href="/register" class="nav-btn register">Register</a>
            @endauth
        </div>

        {{-- MOBILE HAMBURGER --}}
        <button class="nav-mobile-toggle" id="navToggle" onclick="toggleMobileNav()" aria-label="Menu">
            <span></span>
            <span></span>
            <span></span>
        </button>

    </div>

    {{-- MOBILE MENU --}}
    <div class="nav-mobile" id="navMobile">

        @auth
            <div class="nav-mobile-user">
                <div class="nav-mobile-user-avatar">{{ substr(auth()->user()->name, 0, 1) }}</div>
                <div class="nav-mobile-user-name">{{ auth()->user()->name }}</div>
            </div>
        @endauth

        <a href="/" class="nav-mobile-link">🏠 Home</a>
        <a href="/services" class="nav-mobile-link">🛠️ Layanan</a>
        <a href="/booking" class="nav-mobile-link">📋 Booking</a>
        <a href="/user" class="nav-mobile-link">👤 Dashboard Saya</a>

        @auth
    @if(auth()->user()->role == 'admin')
        <a href="/admin" class="nav-mobile-link" style="color:#fbbf24;">⚡ Dashboard Admin</a>
    @endif
@endauth

        <div class="nav-mobile-divider"></div>

        @auth
            <a href="{{ route('profile.edit') }}" class="nav-mobile-link">⚙️ Profile</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-mobile-link" style="width:100%; background:none; border:none; cursor:pointer; text-align:left; color:rgba(252,165,165,0.9);">
                    🚪 Logout
                </button>
            </form>
        @else
            <a href="/login" class="nav-mobile-link">🔑 Login</a>
            <a href="/register" class="nav-mobile-link">📝 Register</a>
        @endauth

    </div>
</nav>

<script>
function toggleMobileNav() {
    const menu = document.getElementById('navMobile');
    menu.classList.toggle('open');
}

// Tutup menu kalau klik di luar
document.addEventListener('click', function(e) {
    const nav = document.querySelector('.nav-wrap');
    if (!nav.contains(e.target)) {
        document.getElementById('navMobile').classList.remove('open');
    }
});

window.addEventListener('scroll', function() {
    const nav = document.querySelector('.nav-wrap');
    if (window.scrollY > 20) {
        nav.classList.add('scrolled');
    } else {
        nav.classList.remove('scrolled');
    }
});
</script>