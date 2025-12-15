<!-- LOAD FONTS -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
    /* =========================================
       1. VARIABLES & CONFIGURATION
       ========================================= */
    :root {
        /* Palette Emas */
        --gold-primary: #D4AF37;
        --gold-hover: #B08D1E;
        --gold-light: #F9E79F;
        
        /* Fonts */
        --font-serif: 'Playfair Display', serif;
        --font-sans: 'Plus Jakarta Sans', sans-serif;
    }

    /* TYPOGRAPHY GLOBAL */
    h1, h2, h3, h4, .fi-header-heading, .fi-logo {
        font-family: var(--font-serif) !important;
        letter-spacing: 0.5px;
    }
    
    body { font-family: var(--font-sans) !important; }

    /* LOGO STYLING */
    .fi-logo { 
        font-size: 1.5rem !important; 
        font-weight: 700;
        text-transform: uppercase;
        background: linear-gradient(to right, #D4AF37, #F1C40F, #D4AF37);
        -webkit-background-clip: text;
        color: transparent !important;
        text-shadow: 0px 1px 2px rgba(0,0,0,0.1);
    }

    /* =========================================
       2. LIGHT MODE (DEFAULT / SIANG)
       Nuansa: Marble White, Clean, Corporate Luxury
       ========================================= */
    
    /* Background Light */
    body {
        background-color: #f8fafc !important;
        background-image: url('https://www.transparenttextures.com/patterns/cream-paper.png');
        color: #334155 !important;
    }

    /* Sidebar Light */
    .fi-sidebar {
        background-color: #ffffff !important;
        border-right: 1px solid #e2e8f0 !important;
        box-shadow: 4px 0 24px rgba(0,0,0,0.02);
    }
    .fi-sidebar-item-button:hover {
        background-color: #f1f5f9 !important;
    }
    .fi-sidebar-item-active .fi-sidebar-item-button {
        background-color: #FFFBEB !important; /* Cream Gold */
        color: var(--gold-primary) !important;
        border-left: 3px solid var(--gold-primary);
    }

    /* Topbar Light */
    .fi-topbar {
        background-color: rgba(255, 255, 255, 0.9) !important;
        backdrop-filter: blur(10px);
        border-bottom: 1px solid #e2e8f0 !important;
    }

    /* Cards Light */
    .fi-section, .fi-widget, .fi-card, .fi-ta-ctn {
        background-color: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05) !important;
        border-radius: 12px;
    }

    /* Table Header Light (Elegant Gray) */
    .fi-ta-header-cell {
        background-color: #f8fafc !important;
        color: #475569 !important;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 1px;
        border-bottom: 2px solid #e2e8f0 !important;
    }
    .fi-ta-row:hover {
        background-color: #fefce8 !important; /* Very pale yellow hover */
    }

    /* Inputs Light */
    .fi-input, .fi-select-input {
        background-color: #ffffff !important;
        border: 1px solid #cbd5e1 !important;
        color: #334155 !important;
    }

    /* =========================================
       3. DARK MODE (MALAM)
       Nuansa: Deep Navy, Glowing Gold, Glassmorphism
       ========================================= */
    
    .dark body {
        background-color: #0f172a !important;
        background-image: 
            linear-gradient(to bottom, rgba(15, 23, 42, 0.95), rgba(15, 23, 42, 0.98)),
            url('https://www.transparenttextures.com/patterns/cube-coat.png') !important;
        color: #e2e8f0 !important;
    }

    /* Sidebar Dark */
    .dark .fi-sidebar {
        background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%) !important;
        border-right: 1px solid rgba(255,255,255,0.05) !important;
    }
    .dark .fi-sidebar-item-button:hover {
        background: rgba(255,255,255,0.05) !important;
    }
    .dark .fi-sidebar-item-active .fi-sidebar-item-button {
        background: linear-gradient(90deg, rgba(212, 175, 55, 0.15), transparent) !important;
        color: var(--gold-primary) !important;
        border-left: 3px solid var(--gold-primary);
        box-shadow: 0 0 15px rgba(212, 175, 55, 0.1);
    }

    /* Topbar Dark */
    .dark .fi-topbar {
        background-color: rgba(15, 23, 42, 0.8) !important;
        border-bottom: 1px solid rgba(255,255,255,0.05) !important;
    }

    /* Cards Dark (Glass effect) */
    .dark .fi-section, .dark .fi-widget, .dark .fi-card, .dark .fi-ta-ctn {
        background-color: rgba(30, 41, 59, 0.6) !important;
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
        backdrop-filter: blur(10px);
        box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.5) !important;
    }

    /* Table Header Dark */
    .dark .fi-ta-header-cell {
        background-color: rgba(30, 41, 59, 0.8) !important;
        color: var(--gold-primary) !important;
        border-bottom: 1px solid rgba(212, 175, 55, 0.2) !important;
    }
    .dark .fi-ta-row:hover {
        background-color: rgba(212, 175, 55, 0.05) !important;
    }
    .dark .fi-ta-cell { color: #cbd5e1 !important; }

    /* Inputs Dark */
    .dark .fi-input, .dark .fi-select-input {
        background-color: rgba(15, 23, 42, 0.6) !important;
        border-color: rgba(255,255,255,0.1) !important;
        color: white !important;
    }
    .dark input:focus, .dark select:focus {
        border-color: var(--gold-primary) !important;
        box-shadow: 0 0 0 2px rgba(212, 175, 55, 0.2) !important;
    }

    /* =========================================
       4. SHARED COMPONENTS (TOMBOL & BADGE)
       Elemen ini tampil sama mewahnya di kedua mode
       ========================================= */

    /* Primary Button (Gradient Gold) */
    .fi-btn-primary {
        background: linear-gradient(135deg, #D4AF37 0%, #B08D1E 100%) !important;
        border: none !important;
        color: #0F172A !important;
        font-weight: 800 !important;
        text-transform: uppercase;
        letter-spacing: 1px;
        box-shadow: 0 4px 10px rgba(212, 175, 55, 0.3) !important;
        border-radius: 6px !important;
        transition: transform 0.2s;
    }
    .fi-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(212, 175, 55, 0.5) !important;
    }

    /* Badges (Status Pill) */
    .fi-badge {
        border-radius: 50px !important;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 0.5px;
        padding: 4px 10px;
    }
    /* Dark Mode Badges need to glow */
    .dark .fi-badge {
        background-color: rgba(255,255,255,0.05);
        backdrop-filter: blur(5px);
        border: 1px solid currentColor;
    }

    /* Login Page Specific */
    .fi-simple-main {
        border: 1px solid var(--gold-primary);
    }
    .dark .fi-simple-main {
        background: rgba(15, 23, 42, 0.85) !important;
        box-shadow: 0 0 50px rgba(0,0,0,0.8);
    }
</style>