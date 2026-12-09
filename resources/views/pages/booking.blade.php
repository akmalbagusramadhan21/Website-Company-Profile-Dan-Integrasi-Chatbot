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

.bk-page {
    font-family: var(--font-body);
    color: var(--pr-text);
    max-width: 900px;
    margin: 0 auto;
    padding-bottom: 40px;
}

/* ── HERO ── */
.bk-hero {
    text-align: center;
    padding: 48px 24px 40px;
    position: relative;
    margin-bottom: 32px;
}

.bk-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(ellipse 70% 80% at 50% 0%, rgba(26,86,232,0.07) 0%, transparent 70%);
    pointer-events: none;
    border-radius: var(--radius-xl);
}

.bk-hero-label {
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
    margin-bottom: 16px;
    position: relative;
}

.bk-hero h1 {
    font-family: var(--font-display);
    font-size: clamp(1.8rem, 4vw, 2.5rem);
    font-weight: 800;
    letter-spacing: -0.025em;
    color: var(--pr-dark);
    margin: 0 0 10px;
    line-height: 1.1;
    position: relative;
}

.bk-hero p {
    font-size: 0.95rem;
    color: var(--pr-muted);
    margin: 0;
    position: relative;
}

/* â”€â”€ SUCCESS ALERT â”€â”€ */
.bk-alert-success {
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    color: #15803d;
    padding: 14px 20px;
    border-radius: var(--radius-md);
    font-size: 0.9rem;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 24px;
}

.bk-alert-error {
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #b91c1c;
    padding: 14px 18px;
    border-radius: var(--radius-md);
    font-size: 0.88rem;
    line-height: 1.6;
    margin-bottom: 20px;
}

.bk-alert-error ul { margin: 8px 0 0; padding-left: 18px; }

/* â”€â”€ FORM CARD â”€â”€ */
.bk-card {
    background: var(--pr-white);
    border: 1px solid var(--pr-border);
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-card);
    overflow: hidden;
}

.bk-section {
    padding: 28px 32px;
    border-bottom: 1px solid var(--pr-border);
}

.bk-section:last-child { border-bottom: none; }

.bk-section-title {
    font-family: var(--font-display);
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--pr-brand);
    margin: 0 0 22px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.bk-section-title span {
    width: 24px; height: 24px;
    background: var(--pr-brand-light);
    border-radius: 6px;
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 13px;
}

/* â”€â”€ GRID â”€â”€ */
.bk-grid-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
}

.bk-grid-3 {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 18px;
}

/* â”€â”€ FIELD â”€â”€ */
.bk-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.bk-field.span-2 { grid-column: span 2; }
.bk-field.span-3 { grid-column: span 3; }

.bk-label {
    font-size: 13px;
    font-weight: 600;
    color: var(--pr-text);
    letter-spacing: 0.01em;
}

.bk-label .req {
    color: #ef4444;
    margin-left: 2px;
}

.bk-input,
.bk-select,
.bk-textarea {
    width: 100%;
    border: 1.5px solid var(--pr-border);
    border-radius: var(--radius-sm);
    padding: 11px 14px;
    font-family: var(--font-body);
    font-size: 0.9rem;
    color: var(--pr-text);
    background: var(--pr-white);
    transition: var(--transition);
    outline: none;
    appearance: none;
}

.bk-input:focus,
.bk-select:focus,
.bk-textarea:focus {
    border-color: var(--pr-brand);
    box-shadow: 0 0 0 3px rgba(26,86,232,0.1);
}

.bk-input:read-only {
    background: var(--pr-surface);
    color: var(--pr-muted);
    cursor: default;
}

.bk-textarea { resize: vertical; min-height: 88px; }

.bk-select {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='none' viewBox='0 0 24 24'%3E%3Cpath stroke='%236b7280' stroke-width='2' stroke-linecap='round' d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
    padding-right: 36px;
}

/* â”€â”€ QUANTITY ROW â”€â”€ */
.bk-qty-row {
    display: grid;
    grid-template-columns: 1fr auto 1fr;
    gap: 12px;
    align-items: end;
}

.bk-qty-sep {
    font-size: 1.2rem;
    color: var(--pr-muted);
    padding-bottom: 10px;
    text-align: center;
    line-height: 1;
}

/* â”€â”€ PRICE DISPLAY â”€â”€ */
.bk-price-box {
    background: linear-gradient(135deg, #f0f5ff 0%, #e8effe 100%);
    border: 1.5px solid rgba(26,86,232,0.15);
    border-radius: var(--radius-md);
    padding: 16px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-top: 4px;
}

.bk-price-label {
    font-size: 13px;
    font-weight: 600;
    color: var(--pr-muted);
}

.bk-price-value {
    font-family: var(--font-display);
    font-size: 1.4rem;
    font-weight: 800;
    color: var(--pr-brand);
    letter-spacing: -0.02em;
}

.bk-price-calc {
    font-size: 12px;
    color: var(--pr-muted);
    margin-top: 4px;
    display: none;
}

/* â”€â”€ PAYMENT INFO â”€â”€ */
.bk-pay-info {
    border-radius: var(--radius-md);
    padding: 16px 18px;
    font-size: 0.88rem;
    line-height: 1.7;
    margin-top: 4px;
    display: none;
}

.bk-pay-info.bank  { background: #eff6ff; border: 1px solid #bfdbfe; color: #1e40af; }
.bk-pay-info.cash  { background: #fefce8; border: 1px solid #fde68a; color: #92400e; }
.bk-pay-info.qris  { background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; }

.bk-pay-info strong { display: block; font-weight: 700; margin-bottom: 4px; }

.bk-pay-info img {
    margin: 15px auto 0;
    width: 350px;          /* Ukuran QRIS */
    max-width: 100%;       /* Responsive */
    height: auto;
    border-radius: 12px;
    border: 2px solid #ddd;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    display: block;
}

/* â”€â”€ FILE UPLOAD â”€â”€ */
.bk-upload-area {
    border: 2px dashed var(--pr-border);
    border-radius: var(--radius-md);
    padding: 24px;
    text-align: center;
    cursor: pointer;
    transition: var(--transition);
    position: relative;
    overflow: hidden;
}

.bk-upload-area:hover {
    border-color: var(--pr-brand);
    background: var(--pr-brand-light);
}

.bk-upload-area input[type="file"] {
    position: absolute;
    inset: 0;
    opacity: 0;
    cursor: pointer;
    width: 100%;
    height: 100%;
}

.bk-upload-icon { font-size: 1.8rem; margin-bottom: 8px; display: block; }

.bk-upload-text {
    font-size: 0.88rem;
    color: var(--pr-muted);
    line-height: 1.5;
}

.bk-upload-text strong {
    color: var(--pr-brand);
    font-weight: 600;
}

.bk-preview-img {
    margin-top: 14px;
    width: 96px;
    height: 96px;
    object-fit: cover;
    border-radius: var(--radius-sm);
    border: 2px solid var(--pr-border);
    display: none;
    margin-left: auto;
    margin-right: auto;
}

/* â”€â”€ SUBMIT â”€â”€ */
.bk-submit-section {
    padding: 24px 32px 28px;
    background: var(--pr-surface);
}

.bk-submit-btn {
    width: 100%;
    background: var(--pr-brand);
    color: #fff;
    font-family: var(--font-display);
    font-size: 1rem;
    font-weight: 700;
    padding: 16px 24px;
    border-radius: var(--radius-md);
    border: none;
    cursor: pointer;
    transition: var(--transition);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    letter-spacing: 0.01em;
}

.bk-submit-btn:hover:not(:disabled) {
    background: var(--pr-brand-dark);
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(26,86,232,0.3);
}

.bk-submit-btn:disabled {
    opacity: 0.7;
    cursor: not-allowed;
    transform: none;
}

.bk-submit-btn svg { width: 20px; height: 20px; flex-shrink: 0; }

.bk-spin {
    animation: spin 1s linear infinite;
    display: none;
}

@keyframes spin { to { transform: rotate(360deg); } }

/* â”€â”€ RESPONSIVE â”€â”€ */
@media (max-width: 640px) {
    .bk-section { padding: 22px 20px; }
    .bk-grid-2, .bk-grid-3 { grid-template-columns: 1fr; }
    .bk-field.span-2, .bk-field.span-3 { grid-column: span 1; }
    .bk-qty-row { grid-template-columns: 1fr auto 1fr; }
    .bk-submit-section { padding: 20px; }
}
</style>

<div class="bk-page">

    {{-- HERO --}}
    <div class="bk-hero">
        <span class="bk-hero-label">Palaka Rental</span>
        <h1>Form Booking Layanan</h1>
        <p>Isi data dengan lengkap dan kami akan segera memproses pesanan Anda.</p>
    </div>

    {{-- SUCCESS --}}
    @if(session('success'))
        <div class="bk-alert-success">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bk-alert-error">
            <strong>Periksa kembali data Anda:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/booking" enctype="multipart/form-data" class="bk-card">
        @csrf

        {{-- â”€â”€ SEKSI 1: DATA DIRI â”€â”€ --}}
        <div class="bk-section">
            <div class="bk-section-title">
                <span>ðŸ‘¤</span> Data Diri
            </div>
            <div class="bk-grid-2">
                <div class="bk-field">
                    <label class="bk-label">Nama <span class="req">*</span></label>
                    <input type="text" name="name" class="bk-input" placeholder="Nama lengkap Anda" value="{{ old('name', auth()->user()->name) }}" required>
                </div>
                <div class="bk-field">
                    <label class="bk-label">Email <span class="req">*</span></label>
                    <input type="email" name="email" class="bk-input" placeholder="contoh@email.com" value="{{ old('email', auth()->user()->email) }}" required>
                </div>
                <div class="bk-field">
                    <label class="bk-label">No HP <span class="req">*</span></label>
                    <input type="text" name="phone" class="bk-input" placeholder="08xxxxxxxxxx" value="{{ old('phone') }}" required>
                </div>
                <div class="bk-field">
                    <label class="bk-label">Alamat <span class="req">*</span></label>
                    <textarea name="address" class="bk-textarea" placeholder="Alamat lengkap Anda" required style="min-height:46px;"></textarea>
                </div>
            </div>
        </div>

        {{-- â”€â”€ SEKSI 2: DETAIL LAYANAN â”€â”€ --}}
        <div class="bk-section">
            <div class="bk-section-title">
                <span>ðŸ› ï¸</span> Detail Layanan
            </div>

            <div class="bk-grid-2" style="margin-bottom:18px;">
                <div class="bk-field">
                    <label class="bk-label">Kategori Layanan <span class="req">*</span></label>
                    <select name="service_category" id="service_category" class="bk-select" required onchange="onCategoryChange()">
                        <option value="">-- Pilih Kategori --</option>
                        <option value="print">ðŸ–¨ï¸ Print Dokumen</option>
                        <option value="service">ðŸ’» Service Komputer / Laptop</option>
                        <option value="install">âš™ï¸ Install Windows</option>
                    </select>
                </div>
                <div class="bk-field" id="field_service_detail" style="display:none;">
                    <label class="bk-label">Jenis Layanan <span class="req">*</span></label>
                    <select name="service" id="service_detail" class="bk-select" onchange="onDetailChange()">
                        <option value="">-- Pilih --</option>
                    </select>
                </div>
            </div>

            {{-- Qty row (hanya muncul untuk Print) --}}
            <div id="row_qty" style="display:none; margin-bottom:18px;">
                <div class="bk-qty-row">
                    <div class="bk-field">
                        <label class="bk-label">Jenis Cetak <span class="req">*</span></label>
                        <select name="print_type" id="print_type" class="bk-select" onchange="recalcPrice()">
                            <option value="bw" data-price="500">Hitam Putih â€” Rp 500/lembar</option>
                            <option value="color" data-price="1500">Warna â€” Rp 1.500/lembar</option>
                            <option value="photo" data-price="2500">Foto / Glossy â€” Rp 2.500/lembar</option>
                        </select>
                    </div>
                    <div class="bk-qty-sep">Ã—</div>
                    <div class="bk-field">
                        <label class="bk-label">Jumlah Lembar <span class="req">*</span></label>
                        <input type="number" name="qty" id="qty" class="bk-input" value="1" min="1" max="9999"
                               oninput="recalcPrice()" placeholder="1">
                    </div>
                </div>
            </div>

            {{-- Price box --}}
            <div class="bk-price-box" id="price_box" style="display:none;">
                <div>
                    <div class="bk-price-label">Total Harga</div>
                    <div class="bk-price-calc" id="price_calc"></div>
                </div>
                <div class="bk-price-value" id="price_display">Rp 0</div>
            </div>

            {{-- Harga dihitung ulang di server (App\Support\ServicePrices).
                 Input tersembunyi tetap ada karena JS booking memakainya. --}}
            <input type="hidden" name="price" id="price">
        </div>

        {{-- â”€â”€ SEKSI 3: PEMBAYARAN â”€â”€ --}}
        <div class="bk-section">
            <div class="bk-section-title">
                <span>ðŸ’³</span> Pembayaran
            </div>

            <div class="bk-field" style="margin-bottom:16px;">
                <label class="bk-label">Metode Pembayaran <span class="req">*</span></label>
                <select name="payment_method" class="bk-select" required onchange="updatePaymentInfo()">
                    <!-- <option>Transfer Bank</option> -->
                    <option>Cash</option>
                    <option>QRIS</option>
                </select>
            </div>

            <div id="info_bank" class="bk-pay-info bank">
                <strong>ðŸ’³ Transfer Bank BCA</strong>
                No. Rekening: <b>1234567890</b><br>
                a.n <b>Palaka Rental</b>
            </div>
            <div id="info_cash" class="bk-pay-info cash" style="display:none;">
                <strong>ðŸ’µ Bayar di Tempat (Cash)</strong>
                Siapkan uang pas saat pengambilan/kunjungan teknisi.
            </div>
            <div id="info_qris" class="bk-pay-info qris" style="display:none;">
                <strong>ðŸ“± Scan QRIS</strong>
                <img src="/images/qris.jpeg" alt="QRIS Palaka Rental">
            </div>

            <div class="bk-field" style="margin-top:20px;">
                <label class="bk-label">Bukti Pembayaran</label>
                <div class="bk-upload-area">
                    <input type="file" name="payment_proof" accept="image/*" onchange="previewImage(event)">
                    <span class="bk-upload-icon">ðŸ“Ž</span>
                    <div class="bk-upload-text">
                        <strong>Klik untuk upload</strong> atau seret file ke sini<br>
                        <span>PNG, JPG, JPEG â€” maks. 2MB</span>
                    </div>
                </div>
                <img id="preview" class="bk-preview-img" alt="Preview bukti bayar">
            </div>
        </div>

        {{-- â”€â”€ SEKSI 4: KETERANGAN â”€â”€ --}}
        <div class="bk-section">
            <div class="bk-section-title">
                <span>ðŸ“</span> Keterangan Tambahan
            </div>
            <div class="bk-field">
                <label class="bk-label">Catatan</label>
                <textarea name="notes" class="bk-textarea" placeholder="Tuliskan detail tambahan jika ada (opsional)...">{{ old('notes') }}</textarea>
            </div>
        </div>

        {{-- â”€â”€ SUBMIT â”€â”€ --}}
        <div class="bk-submit-section">
            <button type="submit" id="submitBtn" class="bk-submit-btn">
                <svg id="loadingIcon" class="bk-spin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                    <path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/>
                </svg>
                <span id="btnText">Kirim Booking</span>
                <svg id="arrowIcon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </button>
        </div>

    </form>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {

    // â”€â”€ DATA LAYANAN â”€â”€
    const serviceData = {
        print: [
            // Print dihandle khusus lewat qty Ã— harga
            { value: "Print", label: "Print Dokumen", price: 0 }
        ],
        service: [
            { value: "Service LCD",       label: "Ganti LCD / Layar",      price: 350000 },
            { value: "Service Baterai",   label: "Ganti Baterai",           price: 120000 },
            { value: "Service Keyboard",  label: "Ganti Keyboard",          price: 150000 },
            { value: "Service Hardisk",   label: "Ganti / Upgrade Hardisk", price: 200000 },
            { value: "Service RAM",       label: "Ganti / Upgrade RAM",     price: 100000 },
            { value: "Service Charger",   label: "Perbaikan Port Charger",  price: 80000  },
            { value: "Service Motherboard", label: "Servis Motherboard",    price: 300000 },
            { value: "Service Overheating", label: "Bersih Pasta & Kipas",  price: 75000  },
            { value: "Service Umum",      label: "Diagnosa & Servis Umum",  price: 50000  },
        ],
        install: [
            { value: "Install Windows",   label: "Install Windows",         price: 100000 },
        ]
    };

    // â”€â”€ FORMAT RUPIAH â”€â”€
    function formatRupiah(n) {
        return "Rp " + new Intl.NumberFormat('id-ID').format(n);
    }

    // â”€â”€ KATEGORI BERUBAH â”€â”€
    window.onCategoryChange = function () {
        const cat = document.getElementById('service_category').value;
        const detailField = document.getElementById('field_service_detail');
        const detailSelect = document.getElementById('service_detail');
        const rowQty = document.getElementById('row_qty');
        const priceBox = document.getElementById('price_box');

        // reset
        detailSelect.innerHTML = '<option value="">-- Pilih --</option>';
        document.getElementById('price').value = '';
        document.getElementById('price_display').textContent = 'Rp 0';
        document.getElementById('price_calc').style.display = 'none';
        priceBox.style.display = 'none';
        rowQty.style.display = 'none';

        if (!cat) {
            detailField.style.display = 'none';
            return;
        }

        if (cat === 'print') {
            // Print: tampilkan qty row, sembunyikan detail select
            detailField.style.display = 'none';
            rowQty.style.display = 'block';
            // Set hidden service name
            detailSelect.innerHTML = '<option value="Print" selected>Print</option>';
            recalcPrice();
            priceBox.style.display = 'flex';
        } else {
            rowQty.style.display = 'none';
            detailField.style.display = 'block';

            const items = serviceData[cat] || [];
            items.forEach(function (item) {
                const opt = document.createElement('option');
                opt.value = item.value;
                opt.textContent = item.label + ' â€” ' + formatRupiah(item.price);
                opt.setAttribute('data-price', item.price);
                detailSelect.appendChild(opt);
            });

            // Untuk install yang cuma 1 pilihan, langsung pilih
            if (cat === 'install') {
                detailSelect.selectedIndex = 1;
                onDetailChange();
            }
        }
    };

    // â”€â”€ DETAIL LAYANAN BERUBAH â”€â”€
    window.onDetailChange = function () {
        const sel = document.getElementById('service_detail');
        const opt = sel.options[sel.selectedIndex];
        const price = parseInt(opt.getAttribute('data-price')) || 0;
        const priceBox = document.getElementById('price_box');

        if (price > 0) {
            document.getElementById('price_display').textContent = formatRupiah(price);
            document.getElementById('price').value = price;
            document.getElementById('price_calc').style.display = 'none';
            priceBox.style.display = 'flex';
        } else {
            document.getElementById('price').value = '';
            priceBox.style.display = 'none';
        }
    };

    // â”€â”€ HITUNG HARGA PRINT â”€â”€
    window.recalcPrice = function () {
    const printTypeSel = document.getElementById('print_type');
    const unitPrice = parseInt(printTypeSel.options[printTypeSel.selectedIndex].getAttribute('data-price')) || 500;
    const qty = parseInt(document.getElementById('qty').value) || 1;
    const total = unitPrice * qty;

    const typeName = printTypeSel.options[printTypeSel.selectedIndex].text.split('â€”')[0].trim();
    const calcEl = document.getElementById('price_calc');
    calcEl.textContent = qty + ' lembar Ã— ' + formatRupiah(unitPrice) + ' (' + typeName + ')';
    calcEl.style.display = 'block';

    document.getElementById('price_display').textContent = formatRupiah(total);
    document.getElementById('price').value = total;

    // âœ… update service name dengan detail lengkap
    const detailSel = document.getElementById('service_detail');
    detailSel.innerHTML = '<option value="Print ' + typeName + ' ' + qty + ' lembar" selected>Print ' + typeName + '</option>';
};

    // â”€â”€ PAYMENT INFO â”€â”€
    window.updatePaymentInfo = function () {
        const method = document.querySelector('[name="payment_method"]').value;
        document.getElementById('info_bank').style.display = method === 'Transfer Bank' ? 'block' : 'none';
        document.getElementById('info_cash').style.display = method === 'Cash' ? 'block' : 'none';
        document.getElementById('info_qris').style.display = method === 'QRIS' ? 'block' : 'none';
    };

    // â”€â”€ PREVIEW GAMBAR â”€â”€
    window.previewImage = function (event) {
        const file = event.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function () {
            const img = document.getElementById('preview');
            img.src = reader.result;
            img.style.display = 'block';
        };
        reader.readAsDataURL(file);
    };

    // â”€â”€ LOADING BUTTON â”€â”€
    const form = document.querySelector("form");
    if (form) {
        form.addEventListener("submit", function () {
            const btn = document.getElementById("submitBtn");
            const text = document.getElementById("btnText");
            const loading = document.getElementById("loadingIcon");
            const arrow = document.getElementById("arrowIcon");

            btn.disabled = true;
            text.innerText = "Mengirim...";
            loading.style.display = 'block';
            arrow.style.display = 'none';
        });
    }

    // Init
    updatePaymentInfo();
});
</script>

@endsection