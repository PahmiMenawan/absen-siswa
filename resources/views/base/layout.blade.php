<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#1B2A4A">
    <title>@yield('title', 'Presensi Sekolah')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        /* ── Reset & Base ─────────────────────────────────── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --navy:        #1B2A4A;
            --navy-light:  #243659;
            --teal:        #2DD4BF;
            --teal-dark:   #0FA892;
            --bg:          #F7F9FC;
            --surface:     #FFFFFF;
            --border:      #E2E8F0;
            --text:        #1E293B;
            --text-muted:  #64748B;
            --danger:      #EF4444;
            --success:     #22C55E;
            --warning:     #F59E0B;
            --radius:      14px;
            --radius-sm:   8px;
            --shadow:      0 2px 12px rgba(0,0,0,.08);
            --shadow-md:   0 4px 24px rgba(0,0,0,.12);
            --top-bar-h:   60px;
            --bottom-nav-h:68px;
        }

        html, body {
            height: 100%;
            font-family: 'Nunito', sans-serif;
            background: var(--bg);
            color: var(--text);
            -webkit-font-smoothing: antialiased;
        }

        a { color: inherit; text-decoration: none; }
        img { max-width: 100%; display: block; }
        button { font-family: inherit; cursor: pointer; }

        /* ── Typography ───────────────────────────────────── */
        h1 { font-size: 1.5rem;  font-weight: 800; line-height: 1.2; }
        h2 { font-size: 1.25rem; font-weight: 700; line-height: 1.3; }
        h3 { font-size: 1rem;    font-weight: 700; }
        p  { font-size: .9375rem; line-height: 1.6; color: var(--text-muted); }

        /* ── Alerts / Flash ───────────────────────────────── */
        .alert {
            padding: .75rem 1rem;
            border-radius: var(--radius-sm);
            font-size: .875rem;
            font-weight: 600;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: .5rem;
        }
        .alert-success { background: #DCFCE7; color: #166534; border-left: 4px solid var(--success); }
        .alert-error   { background: #FEE2E2; color: #991B1B; border-left: 4px solid var(--danger);  }

        /* ── Card ─────────────────────────────────────────── */
        .card {
            background: var(--surface);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 1.25rem;
        }

        /* ── Button ───────────────────────────────────────── */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .4rem;
            padding: .75rem 1.5rem;
            border-radius: var(--radius-sm);
            font-weight: 700;
            font-size: .9375rem;
            border: none;
            transition: background .15s, transform .1s, opacity .15s;
            white-space: nowrap;
        }
        .btn:active { transform: scale(.97); }
        .btn-primary  { background: var(--teal);  color: #fff; }
        .btn-primary:hover  { background: var(--teal-dark); }
        .btn-outline  { background: transparent; color: var(--navy); border: 2px solid var(--border); }
        .btn-outline:hover  { border-color: var(--teal); color: var(--teal); }
        .btn-danger   { background: var(--danger); color: #fff; }
        .btn-full     { width: 100%; }
        .btn:disabled { opacity: .45; pointer-events: none; }

        /* ══════════════════════════════════════════════════════
           MOBILE / STUDENT LAYOUT
           top bar + scrollable content + sticky bottom nav
        ══════════════════════════════════════════════════════ */
        .mobile-shell {
            display: flex;
            flex-direction: column;
            min-height: 100dvh;
        }

        /* Top Bar */
        .top-bar {
            position: sticky;
            top: 0;
            z-index: 100;
            height: var(--top-bar-h);
            background: var(--navy);
            display: flex;
            align-items: center;
            padding: 0 1.125rem;
            gap: .75rem;
            box-shadow: 0 2px 8px rgba(0,0,0,.25);
        }
        .top-bar__logo {
            width: 32px; height: 32px;
            background: var(--teal);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .top-bar__logo svg { width: 18px; height: 18px; fill: #fff; }
        .top-bar__title {
            flex: 1;
            font-size: 1.0625rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: -.01em;
        }
        .top-bar__avatar {
            width: 34px; height: 34px;
            border-radius: 50%;
            background: var(--navy-light);
            border: 2px solid var(--teal);
            display: flex; align-items: center; justify-content: center;
            font-weight: 800;
            font-size: .8125rem;
            color: var(--teal);
            flex-shrink: 0;
        }

        /* Page Content */
        .page-content {
            flex: 1;
            padding: 1.125rem 1rem calc(var(--bottom-nav-h) + 1rem);
            overflow-y: auto;
        }

        .page-header {
            margin-bottom: 1.25rem;
        }
        .page-header h1 { color: var(--navy); }
        .page-header p  { margin-top: .25rem; font-size: .875rem; }

        /* Bottom Nav */
        .bottom-nav {
            position: fixed;
            bottom: 0; left: 0; right: 0;
            height: var(--bottom-nav-h);
            background: var(--surface);
            border-top: 1px solid var(--border);
            display: flex;
            z-index: 100;
            box-shadow: 0 -4px 16px rgba(0,0,0,.08);
        }
        .bottom-nav__item {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            font-size: .6875rem;
            font-weight: 700;
            color: var(--text-muted);
            border: none;
            background: transparent;
            padding-bottom: env(safe-area-inset-bottom, 0);
            transition: color .15s;
        }
        .bottom-nav__item svg { width: 22px; height: 22px; }
        .bottom-nav__item.active { color: var(--teal); }
        .bottom-nav__item:hover  { color: var(--teal); }

        /* ══════════════════════════════════════════════════════
           ADMIN LAYOUT
           fixed sidebar + scrollable main
        ══════════════════════════════════════════════════════ */
        .admin-shell {
            display: grid;
            grid-template-columns: 240px 1fr;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            background: var(--navy);
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }
        .sidebar__brand {
            padding: 1.5rem 1.25rem 1rem;
            display: flex;
            align-items: center;
            gap: .625rem;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }
        .sidebar__brand-icon {
            width: 36px; height: 36px;
            background: var(--teal);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .sidebar__brand-icon svg { width: 20px; height: 20px; fill: #fff; }
        .sidebar__brand-name {
            font-size: 1rem;
            font-weight: 800;
            color: #fff;
            line-height: 1.2;
        }
        .sidebar__brand-sub {
            font-size: .6875rem;
            color: rgba(255,255,255,.4);
            font-weight: 500;
        }

        .sidebar__nav {
            flex: 1;
            padding: 1rem .75rem;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        .sidebar__label {
            font-size: .6875rem;
            font-weight: 700;
            color: rgba(255,255,255,.3);
            text-transform: uppercase;
            letter-spacing: .07em;
            padding: .75rem .5rem .25rem;
        }
        .sidebar__link {
            display: flex;
            align-items: center;
            gap: .625rem;
            padding: .625rem .75rem;
            border-radius: var(--radius-sm);
            font-size: .9rem;
            font-weight: 600;
            color: rgba(255,255,255,.65);
            transition: background .15s, color .15s;
        }
        .sidebar__link svg { width: 18px; height: 18px; flex-shrink: 0; }
        .sidebar__link:hover { background: rgba(255,255,255,.07); color: #fff; }
        .sidebar__link.active { background: var(--teal); color: #fff; }

        .sidebar__footer {
            padding: .75rem;
            border-top: 1px solid rgba(255,255,255,.08);
        }
        .sidebar__user {
            display: flex;
            align-items: center;
            gap: .625rem;
            padding: .625rem .75rem;
            border-radius: var(--radius-sm);
        }
        .sidebar__user-avatar {
            width: 32px; height: 32px;
            border-radius: 50%;
            background: var(--navy-light);
            border: 2px solid var(--teal);
            display: flex; align-items: center; justify-content: center;
            font-weight: 800;
            font-size: .75rem;
            color: var(--teal);
            flex-shrink: 0;
        }
        .sidebar__user-name  { font-size: .875rem; font-weight: 700; color: #fff; }
        .sidebar__user-role  { font-size: .75rem; color: rgba(255,255,255,.4); }

        /* Admin Main */
        .admin-main {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .admin-topbar {
            height: 60px;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            padding: 0 1.75rem;
            gap: 1rem;
            position: sticky;
            top: 0;
            z-index: 50;
        }
        .admin-topbar__title {
            flex: 1;
            font-size: 1.0625rem;
            font-weight: 700;
            color: var(--navy);
        }
        .admin-topbar__actions { display: flex; gap: .5rem; align-items: center; }

        .admin-content {
            flex: 1;
            padding: 1.75rem;
        }

        /* Admin mobile hamburger */
        .hamburger {
            display: none;
            background: none;
            border: none;
            padding: .25rem;
            color: var(--navy);
        }
        .hamburger svg { width: 24px; height: 24px; }

        /* Admin table */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-family: 'Inter', sans-serif;
            font-size: .875rem;
        }
        .data-table th {
            text-align: left;
            padding: .75rem 1rem;
            font-size: .75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: var(--text-muted);
            background: var(--bg);
            border-bottom: 1px solid var(--border);
        }
        .data-table td {
            padding: .875rem 1rem;
            border-bottom: 1px solid var(--border);
            color: var(--text);
        }
        .data-table tbody tr:hover { background: var(--bg); }
        .data-table tbody tr:last-child td { border-bottom: none; }

        /* Badge */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: .2rem .6rem;
            border-radius: 99px;
            font-size: .75rem;
            font-weight: 700;
        }
        .badge-success { background: #DCFCE7; color: #166534; }
        .badge-warning { background: #FEF3C7; color: #92400E; }
        .badge-neutral { background: var(--border); color: var(--text-muted); }

        /* ── Auth layout ──────────────────────────────────── */
        .auth-shell {
            min-height: 100dvh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1.5rem 1rem;
            background: linear-gradient(160deg, var(--navy) 0%, #0F1E35 100%);
        }
        .auth-card {
            width: 100%;
            max-width: 400px;
            background: var(--surface);
            border-radius: 20px;
            padding: 2rem 1.5rem;
            box-shadow: var(--shadow-md);
        }
        .auth-brand {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: .5rem;
            margin-bottom: 1.75rem;
        }
        .auth-brand__icon {
            width: 56px; height: 56px;
            background: var(--navy);
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
        }
        .auth-brand__icon svg { width: 30px; height: 30px; fill: var(--teal); }
        .auth-brand__title  { font-size: 1.25rem; font-weight: 800; color: var(--navy); }
        .auth-brand__sub    { font-size: .875rem; color: var(--text-muted); }

        /* ── Form controls ────────────────────────────────── */
        .form-group   { display: flex; flex-direction: column; gap: .375rem; margin-bottom: 1rem; }
        .form-label   { font-size: .875rem; font-weight: 700; color: var(--navy); }
        .form-input {
            width: 100%;
            padding: .75rem 1rem;
            border: 1.5px solid var(--border);
            border-radius: var(--radius-sm);
            font-size: 1rem;
            font-family: inherit;
            color: var(--text);
            background: var(--surface);
            transition: border-color .15s, box-shadow .15s;
            outline: none;
        }
        .form-input:focus {
            border-color: var(--teal);
            box-shadow: 0 0 0 3px rgba(45,212,191,.15);
        }

        /* ── Responsive ───────────────────────────────────── */
        @media (max-width: 768px) {
            .admin-shell {
                grid-template-columns: 1fr;
            }
            .sidebar {
                position: fixed;
                top: 0; left: -260px;
                width: 240px;
                z-index: 200;
                transition: left .25s ease;
                box-shadow: var(--shadow-md);
            }
            .sidebar.open { left: 0; }
            .sidebar-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,.4);
                z-index: 199;
            }
            .sidebar-overlay.open { display: block; }
            .hamburger { display: block; }
            .admin-content { padding: 1rem; }
            .admin-topbar { padding: 0 1rem; }
            .data-table { font-size: .8125rem; }
            .data-table th, .data-table td { padding: .625rem .75rem; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition: none !important; animation: none !important; }
        }
    </style>

    @vite(['resources/js/app.js'])
    @stack('styles')
</head>
<body>

{{-- ══════════════════════════════════════════════════════
     STUDENT / MOBILE LAYOUT
     Usage: @extends('base.layout') + @section('layout', 'mobile')
══════════════════════════════════════════════════════ --}}
@if(View::hasSection('layout') && View::getSection('layout') === 'mobile')

<div class="mobile-shell">

    {{-- Top Bar --}}
    <header class="top-bar">
        <div class="top-bar__logo">
            <svg viewBox="0 0 24 24"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/></svg>
        </div>
        <span class="top-bar__title">@yield('page-title', 'Presensi')</span>
        @auth
        <div class="top-bar__avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
        @endauth
    </header>

    {{-- Flash Messages --}}
    <div style="padding: .75rem 1rem 0;">
        @if(session('success'))
            <div class="alert alert-success">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                {{ session('error') }}
            </div>
        @endif
    </div>

    {{-- Content --}}
    <main class="page-content">
        @yield('content')
    </main>

    {{-- Bottom Nav --}}
    @auth
    <nav class="bottom-nav">
        <a href="/dashboard" class="bottom-nav__item {{ request()->is('dashboard') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>
            </svg>
            Beranda
        </a>
        <a href="/absen" class="bottom-nav__item {{ request()->is('absen*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
            Absen
        </a>
        <a href="/riwayat" class="bottom-nav__item {{ request()->is('riwayat*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
            </svg>
            Riwayat
        </a>
        <a href="/profil" class="bottom-nav__item {{ request()->is('profil*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
            </svg>
            Profil
        </a>
    </nav>
    @endauth

</div>

{{-- ══════════════════════════════════════════════════════
     AUTH LAYOUT
     Usage: @section('layout', 'auth')
══════════════════════════════════════════════════════ --}}
@elseif(View::hasSection('layout') && View::getSection('layout') === 'auth')

<div class="auth-shell">
    <div class="auth-card">
        <div class="auth-brand">
            <div class="auth-brand__icon">
                <svg viewBox="0 0 24 24"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/></svg>
            </div>
            <div class="auth-brand__title">Presensi Sekolah</div>
            <div class="auth-brand__sub">@yield('auth-subtitle', 'Masuk ke akun Anda')</div>
        </div>

        @if(session('error'))
            <div class="alert alert-error">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </div>
</div>

{{-- ══════════════════════════════════════════════════════
     ADMIN LAYOUT (default)
     Usage: @extends('base.layout') — no layout section needed
══════════════════════════════════════════════════════ --}}
@else

<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<div class="admin-shell">

    {{-- Sidebar --}}
    <aside class="sidebar" id="sidebar">
        <div class="sidebar__brand">
            <div class="sidebar__brand-icon">
                <svg viewBox="0 0 24 24"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/></svg>
            </div>
            <div>
                <div class="sidebar__brand-name">Presensi</div>
                <div class="sidebar__brand-sub">Admin Panel</div>
            </div>
        </div>

        <nav class="sidebar__nav">
            <div class="sidebar__label">Utama</div>
            <a href="/admin/dashboard" class="sidebar__link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                Dashboard
            </a>
            <a href="/admin/presensi" class="sidebar__link {{ request()->is('admin/presensi*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                Data Presensi
            </a>

            <div class="sidebar__label" style="margin-top:.5rem">Manajemen</div>
            <a href="/admin/siswa" class="sidebar__link {{ request()->is('admin/siswa*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                Data Siswa
            </a>
            <a href="/admin/laporan" class="sidebar__link {{ request()->is('admin/laporan*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                Laporan
            </a>
        </nav>

        <div class="sidebar__footer">
            <div class="sidebar__user">
                @auth
                <div class="sidebar__user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                <div>
                    <div class="sidebar__user-name">{{ auth()->user()->name }}</div>
                    <div class="sidebar__user-role">Administrator</div>
                </div>
                @endauth
            </div>
            <form method="POST" action="/logout" style="margin-top:.5rem">
                @csrfp
                <button type="submit" class="sidebar__link" style="width:100%;border:none;background:none;cursor:pointer;color:rgba(255,255,255,.5);">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="18" height="18"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- Main content --}}
    <div class="admin-main">
        <header class="admin-topbar">
            <button class="hamburger" onclick="toggleSidebar()" aria-label="Toggle menu">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>
            <h1 class="admin-topbar__title">@yield('page-title', 'Dashboard')</h1>
            <div class="admin-topbar__actions">
                @if(session('success'))
                    <div class="alert alert-success" style="margin:0">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-error" style="margin:0">{{ session('error') }}</div>
                @endif
                @yield('topbar-actions')
            </div>
        </header>

        <main class="admin-content">
            @yield('content')
        </main>
    </div>

</div>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('sidebarOverlay').classList.toggle('open');
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('sidebarOverlay').classList.remove('open');
    }
</script>

@endif

@stack('scripts')
</body>
</html>