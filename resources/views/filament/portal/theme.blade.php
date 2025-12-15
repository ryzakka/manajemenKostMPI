<!-- LOAD FONTS -->
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Outfit:wght@400;500;700&display=swap" rel="stylesheet">

<style>
    /* 1. CONFIG */
    :root {
        --font-body: 'Plus Jakarta Sans', sans-serif;
        --font-heading: 'Outfit', sans-serif;
        --c-bg-dark: #0f172a;
        --c-panel: #1e293b;
        --c-primary: #06b6d4;
    }

    /* 2. PAKSA BACKGROUND GELAP (HTML & BODY) */
    /* Ini untuk membasmi background putih yang muncul di celah-celah */
    html, body {
        background-color: var(--c-bg-dark) !important;
        background-image: linear-gradient(to bottom, #0f172a, #111827) !important;
        background-attachment: fixed !important;
        min-height: 100vh;
        color: #e2e8f0 !important;
        font-family: var(--font-body) !important;
    }

    h1, h2, h3, .fi-header-heading { font-family: var(--font-heading) !important; }

    /* 3. MENU & PANEL SOLID */
    .fi-sidebar, .fi-topbar, .fi-sidebar-header {
        background-color: var(--c-panel) !important;
        border-color: rgba(255,255,255,0.05) !important;
        backdrop-filter: none !important;
    }

    /* 4. BERSIHKAN CONTAINER */
    .fi-ta-content, .fi-section, .fi-card {
        background: transparent !important;
        box-shadow: none !important;
        border: none !important;
        padding: 0 !important;
        margin: 0 !important;
    }

    .fi-ta-header-cell, .fi-ta-header-checkbox, .fi-ta-actions { display: none !important; }
</style>
