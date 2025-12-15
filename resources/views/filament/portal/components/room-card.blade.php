<style>
    /* KONTAINER KARTU (Layout Dasar) */
    .master-card {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border: 1px solid #334155;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.5), 0 0 0 1px rgba(6, 182, 212, 0.1);
        margin-bottom: 24px;
        display: flex;
        flex-direction: column;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
    }

    /* Efek Glow Halus */
    .master-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 2px;
        background: linear-gradient(90deg, transparent, #06b6d4, transparent);
        opacity: 0;
        transition: opacity 0.4s ease;
    }

    .master-card:hover {
        transform: translateY(-6px);
        border-color: #06b6d4;
        box-shadow: 0 15px 40px -12px rgba(6, 182, 212, 0.4),
                    0 0 0 1px rgba(6, 182, 212, 0.3),
                    0 0 40px rgba(6, 182, 212, 0.1);
    }

    .master-card:hover::before {
        opacity: 1;
    }

    /* AREA GAMBAR */
    .mc-img-box {
        position: relative;
        width: 100%;
        height: 220px;
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        overflow: hidden;
    }

    /* Gradient Overlay pada Gambar */
    .mc-img-box::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, transparent 0%, rgba(15, 23, 42, 0.3) 100%);
        pointer-events: none;
        z-index: 1;
    }

    .mc-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        filter: brightness(0.9);
    }

    .master-card:hover .mc-img {
        transform: scale(1.1);
        filter: brightness(1);
    }

    /* AREA KONTEN */
    .mc-content {
        padding: 24px;
        display: flex;
        flex-direction: column;
        flex: 1;
        background: linear-gradient(to bottom, rgba(30, 41, 59, 0.8), rgba(15, 23, 42, 0.9));
        backdrop-filter: blur(10px);
        border-top: 1px solid rgba(51, 65, 85, 0.5);
        position: relative;
    }

    /* Decorative Corner Element */
    .mc-content::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 100px;
        height: 100px;
        background: radial-gradient(circle at top right, rgba(6, 182, 212, 0.08), transparent 70%);
        pointer-events: none;
    }

    /* --- LAYOUT LAPTOP (RESPONSIVE) --- */
    @media (min-width: 1024px) {
        .master-card {
            flex-direction: row;
            min-height: 280px;
        }

        .mc-img-box {
            width: 35%;
            height: auto;
            min-height: 100%;
            border-right: 1px solid rgba(51, 65, 85, 0.5);
        }

        .mc-content {
            width: 65%;
            border-top: none;
        }
    }

    /* TYPOGRAPHY & ELEMEN */
    .mc-title {
        font-family: 'Outfit', sans-serif;
        font-size: 1.6rem;
        font-weight: 700;
        background: linear-gradient(135deg, #fff 0%, #94a3b8 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        line-height: 1.2;
        margin: 0 0 12px 0;
        transition: all 0.3s ease;
    }

    .master-card:hover .mc-title {
        background: linear-gradient(135deg, #06b6d4 0%, #22d3ee 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .mc-desc {
        color: #cbd5e1;
        font-size: 0.9rem;
        line-height: 1.7;
        margin-bottom: 20px;
        opacity: 0.9;
    }

    /* Label Status dengan Animasi */
    .status-badge {
        position: absolute;
        top: 12px;
        left: 12px;
        background: linear-gradient(135deg, rgba(6, 182, 212, 0.2), rgba(34, 211, 238, 0.1));
        backdrop-filter: blur(8px);
        color: #22d3ee;
        padding: 6px 14px;
        border-radius: 6px;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 1px;
        border: 1px solid rgba(34, 211, 238, 0.3);
        z-index: 10;
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.2);
        animation: pulse-glow 2s ease-in-out infinite;
    }

    @keyframes pulse-glow {
        0%, 100% {
            box-shadow: 0 4px 12px rgba(6, 182, 212, 0.2);
            border-color: rgba(34, 211, 238, 0.3);
        }
        50% {
            box-shadow: 0 4px 20px rgba(6, 182, 212, 0.4);
            border-color: rgba(34, 211, 238, 0.5);
        }
    }

    /* Fitur Grid dengan Hover Effect */
    .feature-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        font-size: 0.75rem;
        color: #cbd5e1;
        font-weight: 600;
        margin-top: 16px;
    }

    .feature-item {
        padding: 8px 12px;
        background: rgba(6, 182, 212, 0.05);
        border: 1px solid rgba(6, 182, 212, 0.1);
        border-radius: 6px;
        transition: all 0.3s ease;
    }

    .feature-item:hover {
        background: rgba(6, 182, 212, 0.1);
        border-color: rgba(6, 182, 212, 0.3);
        transform: translateX(4px);
    }

    .feature-item span {
        color: #06b6d4;
        margin-right: 6px;
        font-size: 0.6rem;
    }

    /* TOMBOL MODERN dengan Glassmorphism */
    .mc-btn {
        background: linear-gradient(135deg, rgba(6, 182, 212, 0.1), rgba(6, 182, 212, 0.05));
        backdrop-filter: blur(10px);
        border: 1px solid #06b6d4;
        color: #06b6d4;
        padding: 10px 28px;
        font-weight: 700;
        font-size: 0.75rem;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }

    .mc-btn::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, #06b6d4, #22d3ee);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .mc-btn span {
        position: relative;
        z-index: 1;
    }

    .mc-btn:hover {
        background: #06b6d4;
        color: #0f172a;
        box-shadow: 0 0 20px rgba(6, 182, 212, 0.5),
                    0 0 40px rgba(6, 182, 212, 0.2);
        transform: translateY(-2px);
        border-color: #22d3ee;
    }

    .mc-btn:hover::before {
        opacity: 1;
    }

    .mc-btn:active {
        transform: translateY(0);
    }

    /* Price Tag dengan Efek Shimmer */
    .price-container {
        text-align: right;
        position: relative;
    }

    .price-label {
        font-size: 0.65rem;
        color: #64748b;
        letter-spacing: 1.5px;
        font-weight: 600;
    }

    .price-amount {
        font-size: 1.4rem;
        font-weight: 800;
        background: linear-gradient(135deg, #fff 0%, #06b6d4 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        line-height: 1.2;
        margin-top: 4px;
    }

    .price-currency {
        font-size: 0.8rem;
        color: #94a3b8;
        font-weight: 400;
    }

    /* Footer dengan Separador Animado */
    .card-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: auto;
        padding-top: 24px;
        border-top: 1px solid rgba(255, 255, 255, 0.08);
        position: relative;
    }

    .card-footer::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 0;
        height: 1px;
        background: linear-gradient(90deg, #06b6d4, transparent);
        transition: width 0.6s ease;
    }

    .master-card:hover .card-footer::before {
        width: 100%;
    }
</style>

<div class="master-card group">

    <!-- 1. GAMBAR (KIRI) -->
    <div class="mc-img-box">
        <!-- Label Status dengan Animasi -->
        <div class="status-badge">
            AVAILABLE
        </div>

        <img src="{{ $getRecord()->image ? asset('storage/' . $getRecord()->image) : 'https://placehold.co/600x400/0f172a/22d3ee?text=Room+Preview' }}"
             class="mc-img"
             alt="Kamar">
    </div>

    <!-- 2. KONTEN (KANAN) -->
    <div class="mc-content">

        <!-- Bagian Atas: Judul & Deskripsi -->
        <div>
            <div style="display: flex; justify-content: space-between; align-items: start;">
                <h3 class="mc-title">
                    {{ $getRecord()->type }} <span style="color: #06b6d4;">// {{ $getRecord()->room_number }}</span>
                </h3>
            </div>

            <p class="mc-desc">
                {{ Str::limit($getRecord()->description ?? 'Hunian nyaman dengan fasilitas lengkap untuk gaya hidup modern Anda.', 120) }}
            </p>

            <!-- Fitur Grid dengan Hover -->
            <div class="feature-grid">
                <div class="feature-item">
                    <span>●</span> Lantai {{ $getRecord()->floor }}
                </div>
                <div class="feature-item">
                    <span>●</span> Wi-Fi Ready
                </div>
                <div class="feature-item">
                    <span>●</span> Furnished
                </div>
                <div class="feature-item">
                    <span>●</span> AC & Water Heater
                </div>
            </div>
        </div>

        <!-- Bagian Bawah: Footer -->
        <div class="card-footer">
            <button wire:click="mountAction('view', {{ $getRecord()->id }})" class="mc-btn">
                <span>LIHAT DETAIL</span>
            </button>

            <div class="price-container">
                <div class="price-label">MULAI DARI</div>
                <div class="price-amount">
                    <span class="price-currency">IDR</span> {{ number_format($getRecord()->price, 0, ',', '.') }}
                </div>
            </div>
        </div>

    </div>
</div>
