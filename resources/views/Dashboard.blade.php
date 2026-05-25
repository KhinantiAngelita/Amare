@extends('layouts.app')

@section('title', 'Dashboard — Amare')

@push('styles')
<style>
  /* ═══════════════════════════════════════
     CSS VARIABLES
  ═══════════════════════════════════════ */
  :root {
    --gold:          #C9A96E;
    --gold-dark:     #A8813A;
    --gold-light:    #E8D5A8;
    --charcoal:      #1E1B16;
    --charcoal-mid:  #3A3530;
    --charcoal-soft: #6B6560;
    --cream:         #FAF6EF;
    --cream-dim:     rgba(250,246,239,0.6);
    --cream-faint:   rgba(250,246,239,0.35);
    --gold-glow:     rgba(201,169,110,0.12);
    --gold-line:     rgba(201,169,110,0.18);
    --surface:       #FFFFFF;
    --bg:            #F5F0E8;
  }

  /* ═══════════════════════════════════════
     BASE — reset cursor untuk dashboard
  ═══════════════════════════════════════ */
  body {
    background: var(--bg);
    cursor: auto !important;
  }
  * { cursor: inherit; }
  a, button, [role="button"], label, select,
  input[type="checkbox"], input[type="radio"] {
    cursor: pointer;
  }
  input, textarea { cursor: text; }

  /* ═══════════════════════════════════════
     LAYOUT
  ═══════════════════════════════════════ */
  .dash-wrap {
    display: grid;
    grid-template-columns: 220px 1fr;
    min-height: 100vh;
  }

  /* ═══════════════════════════════════════
     SIDEBAR
  ═══════════════════════════════════════ */
  .dash-sidebar {
    background: var(--charcoal);
    display: flex;
    flex-direction: column;
    position: sticky;
    top: 0;
    height: 100vh;
    overflow-y: auto;
    border-right: 1px solid var(--gold-line);
  }

  .sidebar-logo {
    font-family: 'Cormorant Garamond', Georgia, serif;
    font-size: 1.5rem;
    font-weight: 600;
    letter-spacing: 0.05em;
    color: var(--cream);
    text-decoration: none;
    padding: 1.5rem 1.4rem 1.2rem;
    border-bottom: 1px solid var(--gold-line);
    display: block;
    transition: opacity 0.2s;
  }
  .sidebar-logo:hover { opacity: 0.85; }
  .sidebar-logo span  { color: var(--gold); font-style: italic; }

  .sidebar-nav { padding: 0.75rem 0; flex: 1; }

  .sidebar-section-label {
    font-size: 0.6rem;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: rgba(201,169,110,0.4);
    padding: 0.7rem 1.4rem 0.3rem;
    font-weight: 500;
  }

  .sidebar-link {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    padding: 0.6rem 1.4rem;
    font-size: 0.8rem;
    letter-spacing: 0.02em;
    color: var(--cream-dim);
    text-decoration: none;
    border-left: 2px solid transparent;
    transition: all 0.15s;
  }
  .sidebar-link:hover {
    color: var(--cream);
    background: var(--gold-glow);
    border-left-color: rgba(201,169,110,0.4);
  }
  .sidebar-link.active {
    color: var(--gold-light);
    background: rgba(201,169,110,0.1);
    border-left-color: var(--gold);
  }
  .sidebar-link svg { opacity: 0.7; flex-shrink: 0; }
  .sidebar-link.active svg,
  .sidebar-link:hover svg { opacity: 1; }

  .sidebar-badge {
    margin-left: auto;
    background: rgba(201,169,110,0.15);
    color: var(--gold);
    font-size: 0.55rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    padding: 2px 7px;
    border-radius: 20px;
  }

  .sidebar-divider {
    height: 1px;
    background: var(--gold-line);
    margin: 0.5rem 1.4rem;
  }

  .sidebar-footer {
    border-top: 1px solid var(--gold-line);
    padding: 1rem 1.2rem;
  }

  .sidebar-user {
    display: flex;
    align-items: center;
    gap: 0.7rem;
    margin-bottom: 0.85rem;
  }

  .sidebar-avatar {
    width: 32px; height: 32px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--gold) 0%, var(--gold-dark) 100%);
    color: #fff;
    font-size: 0.75rem;
    font-weight: 700;
    display: flex; align-items: center; justify-content: center;
    font-family: 'Cormorant Garamond', Georgia, serif;
    flex-shrink: 0;
  }

  .sidebar-user-name {
    font-size: 0.78rem;
    color: var(--cream);
    font-weight: 500;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .sidebar-user-email {
    font-size: 0.68rem;
    color: var(--cream-faint);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    margin-top: 1px;
  }

  .sidebar-logout {
    display: flex;
    align-items: center;
    gap: 0.45rem;
    font-size: 0.68rem;
    color: rgba(250,246,239,0.35);
    background: none;
    border: none;
    cursor: pointer;
    padding: 0;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    transition: color 0.2s;
    font-family: inherit;
  }
  .sidebar-logout:hover { color: #e07070; }

  /* ═══════════════════════════════════════
     MAIN
  ═══════════════════════════════════════ */
  .dash-main {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
  }

  /* ── Topbar ── */
  .dash-topbar {
    background: var(--surface);
    border-bottom: 1px solid rgba(0,0,0,0.06);
    padding: 0.85rem 1.75rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: sticky;
    top: 0;
    z-index: 50;
  }

  .topbar-title {
    font-family: 'Cormorant Garamond', Georgia, serif;
    font-size: 1.1rem;
    font-weight: 600;
    color: #1a1a1a;
    letter-spacing: 0.03em;
  }

  .topbar-actions { display: flex; gap: 0.6rem; align-items: center; }

  .btn-ghost {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    background: transparent;
    color: #555;
    padding: 0.48rem 0.9rem;
    border-radius: 3px;
    font-size: 0.72rem;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    border: 1px solid rgba(0,0,0,0.12);
    cursor: pointer;
    transition: all 0.15s;
    font-family: inherit;
    text-decoration: none;
  }
  .btn-ghost:hover {
    background: rgba(0,0,0,0.04);
    border-color: rgba(0,0,0,0.2);
    color: #333;
  }

  .btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    background: var(--gold);
    color: #fff;
    padding: 0.5rem 1.1rem;
    border-radius: 3px;
    font-size: 0.72rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    font-weight: 500;
    cursor: pointer;
    border: none;
    transition: background 0.2s;
    font-family: inherit;
    text-decoration: none;
  }
  .btn-primary:hover { background: var(--gold-dark); color: #fff; }

  /* ── Content ── */
  .dash-content { padding: 1.75rem; flex: 1; }

  /* ── Flash messages ── */
  .flash {
    display: flex;
    align-items: center;
    gap: 0.7rem;
    padding: 0.85rem 1.1rem;
    border-radius: 4px;
    font-size: 0.82rem;
    margin-bottom: 1.5rem;
    border-left: 3px solid;
  }
  .flash-success { background: #f0faf4; color: #2d6a4f; border-color: #52b788; }
  .flash-status  { background: #fdf9f0; color: #7a5c1e; border-color: var(--gold); }

  /* ── Welcome banner ── */
  .welcome-banner {
    background: var(--charcoal);
    border-radius: 8px;
    padding: 1.6rem 2rem;
    margin-bottom: 1.25rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: relative;
    overflow: hidden;
  }
  .welcome-banner::before {
    content: '';
    position: absolute; inset: 0;
    background: radial-gradient(ellipse 60% 100% at 100% 50%, rgba(201,169,110,0.15) 0%, transparent 65%);
    pointer-events: none;
  }
  .welcome-eyebrow {
    font-size: 0.62rem;
    letter-spacing: 0.22em;
    text-transform: uppercase;
    color: var(--gold);
    margin-bottom: 0.35rem;
    font-weight: 500;
  }
  .welcome-title {
    font-family: 'Cormorant Garamond', Georgia, serif;
    font-size: 1.5rem;
    color: var(--cream);
    font-weight: 600;
    line-height: 1.2;
  }
  .welcome-title em { color: var(--gold-light); font-style: italic; }
  .welcome-sub {
    font-size: 0.78rem;
    color: rgba(250,246,239,0.5);
    margin-top: 0.4rem;
    max-width: 360px;
    line-height: 1.65;
  }
  .welcome-ornament {
    font-family: 'Cormorant Garamond', Georgia, serif;
    font-size: 6.5rem;
    color: rgba(201,169,110,0.1);
    line-height: 1;
    position: absolute;
    right: 2rem;
    top: 50%;
    transform: translateY(-50%);
    font-style: italic;
    pointer-events: none;
    user-select: none;
  }

  /* ── Stats row ── */
  .stats-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1rem;
    margin-bottom: 1.25rem;
  }

  .stat-card {
    background: var(--surface);
    border: 1px solid rgba(0,0,0,0.06);
    border-radius: 6px;
    padding: 1.1rem 1.25rem;
    transition: border-color 0.2s, box-shadow 0.2s;
  }
  .stat-card:hover {
    border-color: rgba(201,169,110,0.35);
    box-shadow: 0 3px 12px rgba(44,40,33,0.05);
  }
  .stat-card-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 0.65rem;
  }
  .stat-card-label {
    font-size: 0.65rem;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: #888;
    font-weight: 500;
  }
  .stat-card-icon {
    width: 28px; height: 28px;
    border-radius: 6px;
    background: rgba(201,169,110,0.1);
    display: flex; align-items: center; justify-content: center;
    color: var(--gold);
  }
  .stat-card-value {
    font-family: 'Cormorant Garamond', Georgia, serif;
    font-size: 2rem;
    font-weight: 600;
    color: #1a1a1a;
    line-height: 1;
    margin-bottom: 0.3rem;
  }
  .stat-card-note       { font-size: 0.68rem; color: #aaa; font-style: italic; }
  .stat-card-note.up    { color: #2d6a4f; font-style: normal; }

  /* ── Two-col grid ── */
  .dash-grid {
    display: grid;
    grid-template-columns: 1fr 280px;
    gap: 1.1rem;
  }

  /* ── Panel ── */
  .dash-panel {
    background: var(--surface);
    border: 1px solid rgba(0,0,0,0.06);
    border-radius: 6px;
    overflow: hidden;
  }
  .panel-header {
    padding: 1rem 1.2rem;
    border-bottom: 1px solid rgba(0,0,0,0.06);
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .panel-title {
    font-family: 'Cormorant Garamond', Georgia, serif;
    font-size: 1rem;
    font-weight: 600;
    color: #1a1a1a;
    letter-spacing: 0.03em;
  }
  .panel-link {
    font-size: 0.68rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--gold);
    text-decoration: none;
    transition: color 0.2s;
  }
  .panel-link:hover { color: var(--gold-dark); }

  /* ── Empty state ── */
  .empty-state {
    padding: 3rem 1.5rem;
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.75rem;
  }
  .empty-icon {
    width: 48px; height: 48px;
    border-radius: 50%;
    background: rgba(201,169,110,0.08);
    border: 1px solid rgba(201,169,110,0.2);
    display: flex; align-items: center; justify-content: center;
    color: var(--gold);
    margin-bottom: 0.25rem;
  }
  .empty-title { font-size: 0.88rem; font-weight: 500; color: #333; }
  .empty-desc  { font-size: 0.76rem; color: #999; max-width: 220px; line-height: 1.7; }
  .btn-empty {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    background: var(--gold);
    color: #fff;
    padding: 0.55rem 1.2rem;
    border-radius: 3px;
    font-size: 0.72rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    font-weight: 500;
    text-decoration: none;
    transition: background 0.2s;
    margin-top: 0.2rem;
  }
  .btn-empty:hover { background: var(--gold-dark); color: #fff; }

  /* ── Quick actions ── */
  .quick-actions { padding: 0.75rem; display: flex; flex-direction: column; gap: 0.5rem; }
  .quick-action-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 0.9rem;
    border: 1px solid rgba(0,0,0,0.06);
    border-radius: 5px;
    text-decoration: none;
    color: var(--charcoal-mid);
    transition: all 0.15s;
    background: var(--surface);
  }
  .quick-action-item:hover {
    border-color: rgba(201,169,110,0.35);
    background: rgba(201,169,110,0.04);
  }
  .qa-icon {
    width: 32px; height: 32px;
    border-radius: 6px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    background: rgba(201,169,110,0.1);
    color: var(--gold);
  }
  .qa-label { font-size: 0.78rem; font-weight: 500; color: #222; }
  .qa-desc  { font-size: 0.68rem; color: #999; margin-top: 1px; }
  .qa-arrow {
    margin-left: auto;
    color: #ccc;
    flex-shrink: 0;
    transition: transform 0.15s, color 0.15s;
  }
  .quick-action-item:hover .qa-arrow { transform: translateX(2px); color: var(--gold); }

  /* ── Tips ── */
  .tips-list { padding: 0.9rem 1.1rem; display: flex; flex-direction: column; gap: 0.9rem; }
  .tip-item {
    display: flex;
    gap: 0.7rem;
    align-items: flex-start;
    padding-bottom: 0.9rem;
    border-bottom: 1px solid rgba(0,0,0,0.05);
  }
  .tip-item:last-child { border-bottom: none; padding-bottom: 0; }
  .tip-num {
    width: 20px; height: 20px;
    border-radius: 50%;
    background: var(--gold);
    color: #fff;
    font-size: 0.6rem;
    font-weight: 700;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    margin-top: 1px;
  }
  .tip-text { font-size: 0.75rem; color: #555; line-height: 1.65; }
  .tip-text strong { color: #222; font-weight: 500; }

  /* ═══════════════════════════════════════
     RESPONSIVE
  ═══════════════════════════════════════ */
  @media (max-width: 1100px) {
    .stats-row { grid-template-columns: repeat(2, 1fr); }
    .dash-grid  { grid-template-columns: 1fr; }
  }
  @media (max-width: 768px) {
    .dash-wrap    { grid-template-columns: 1fr; }
    .dash-sidebar { display: none; }
    .dash-topbar  { padding: 0.85rem 1.1rem; }
    .dash-content { padding: 1.1rem; }
    .welcome-banner   { padding: 1.25rem 1.4rem; }
    .welcome-ornament { display: none; }
    .stats-row { grid-template-columns: repeat(2, 1fr); gap: 0.7rem; }
  }
  @media (max-width: 480px) {
    .stats-row { grid-template-columns: 1fr 1fr; }
    .topbar-actions .btn-ghost { display: none; }
  }
</style>
@endpush

@section('content')
<div class="dash-wrap">

    {{-- SIDEBAR --}}
    @include('components.dashboard.sidebar')

    {{-- MAIN --}}
    <div class="dash-main">

        {{-- NAVBAR --}}
        @include('components.dashboard.navbar')

        <div class="dash-content">

            {{-- Flash messages --}}
            @if(session('success'))
                <div class="flash flash-success">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                        <polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif
            @if(session('status'))
                <div class="flash flash-status">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    {{ session('status') }}
                </div>
            @endif

            {{-- Welcome --}}
            <div class="welcome-banner">
                <div>
                    <div class="welcome-eyebrow">Selamat Datang Kembali</div>
                    <div class="welcome-title">
                        Halo, <em>{{ explode(' ', auth()->user()->name)[0] }}</em> 👋
                    </div>
                    <div class="welcome-sub">
                        Mulai buat undangan digitalmu yang pertama, atau kelola undangan yang sudah ada.
                    </div>
                </div>
                <div class="welcome-ornament">A</div>
            </div>

            {{-- Stats --}}
            <div class="stats-row">

                <div class="stat-card">
                    <div class="stat-card-top">
                        <div class="stat-card-label">Undangan Aktif</div>
                        <div class="stat-card-icon">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                <polyline points="14 2 14 8 20 8"/>
                            </svg>
                        </div>
                    </div>
                    <div class="stat-card-value">0</div>
                    <div class="stat-card-note">Belum ada undangan</div>
                </div>

                <div class="stat-card">
                    <div class="stat-card-top">
                        <div class="stat-card-label">Total RSVP</div>
                        <div class="stat-card-icon">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                <circle cx="9" cy="7" r="4"/>
                            </svg>
                        </div>
                    </div>
                    <div class="stat-card-value">0</div>
                    <div class="stat-card-note">Belum ada tamu</div>
                </div>

                <div class="stat-card">
                    <div class="stat-card-top">
                        <div class="stat-card-label">Total Dibuka</div>
                        <div class="stat-card-icon">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </div>
                    </div>
                    <div class="stat-card-value">0</div>
                    <div class="stat-card-note">Belum ada view</div>
                </div>

                <div class="stat-card">
                    <div class="stat-card-top">
                        <div class="stat-card-label">Pesanan</div>
                        <div class="stat-card-icon">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="1" y="4" width="22" height="16" rx="2"/>
                                <line x1="1" y1="10" x2="23" y2="10"/>
                            </svg>
                        </div>
                    </div>
                    <div class="stat-card-value">0</div>
                    <div class="stat-card-note">Belum ada pesanan</div>
                </div>

            </div>

            {{-- Main grid --}}
            <div class="dash-grid">

                {{-- Panel: Undangan --}}
                <div class="dash-panel">
                    <div class="panel-header">
                        <div class="panel-title">Undangan Saya</div>
                        <a href="{{ route('templates.index') }}" class="panel-link">Lihat Template →</a>
                    </div>
                    <div class="empty-state">
                        <div class="empty-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                            </svg>
                        </div>
                        <div class="empty-title">Belum ada undangan</div>
                        <div class="empty-desc">
                            Pilih template favorit kamu dan mulai buat undangan digital yang berkesan.
                        </div>
                        <a href="{{ route('templates.index') }}" class="btn-empty">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <line x1="12" y1="5" x2="12" y2="19"/>
                                <line x1="5" y1="12" x2="19" y2="12"/>
                            </svg>
                            Pilih Template
                        </a>
                    </div>
                </div>

                {{-- Kolom kanan --}}
                <div style="display:flex; flex-direction:column; gap:1.1rem;">

                    {{-- Quick Actions --}}
                    <div class="dash-panel">
                        <div class="panel-header">
                            <div class="panel-title">Aksi Cepat</div>
                        </div>
                        <div class="quick-actions">

                            <a href="{{ route('templates.index') }}" class="quick-action-item">
                                <div class="qa-icon">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="3" width="18" height="18" rx="2"/>
                                        <path d="M3 9h18M9 21V9"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="qa-label">Jelajahi Template</div>
                                    <div class="qa-desc">80+ template eksklusif tersedia</div>
                                </div>
                                <svg class="qa-arrow" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="9 18 15 12 9 6"/>
                                </svg>
                            </a>

                            <a href="{{ route('order.create') }}" class="quick-action-item">
                                <div class="qa-icon">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="9" cy="21" r="1"/>
                                        <circle cx="20" cy="21" r="1"/>
                                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="qa-label">Buat Pesanan Baru</div>
                                    <div class="qa-desc">Mulai dari Rp 129.000</div>
                                </div>
                                <svg class="qa-arrow" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="9 18 15 12 9 6"/>
                                </svg>
                            </a>

                            <a href="{{ route('faq') }}" class="quick-action-item">
                                <div class="qa-icon">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"/>
                                        <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/>
                                        <line x1="12" y1="17" x2="12.01" y2="17"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="qa-label">Pusat Bantuan</div>
                                    <div class="qa-desc">FAQ &amp; panduan penggunaan</div>
                                </div>
                                <svg class="qa-arrow" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="9 18 15 12 9 6"/>
                                </svg>
                            </a>

                            <a href="https://wa.me/{{ config('app.whatsapp_number', '6281234567890') }}" target="_blank" class="quick-action-item">
                                <div class="qa-icon">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="qa-label">Hubungi Support</div>
                                    <div class="qa-desc">Chat langsung via WhatsApp</div>
                                </div>
                                <svg class="qa-arrow" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="9 18 15 12 9 6"/>
                                </svg>
                            </a>

                        </div>
                    </div>

                    {{-- Tips --}}
                    <div class="dash-panel">
                        <div class="panel-header">
                            <div class="panel-title">Tips untuk Kamu</div>
                        </div>
                        <div class="tips-list">
                            <div class="tip-item">
                                <div class="tip-num">1</div>
                                <div class="tip-text">
                                    <strong>Pilih template dulu</strong> — preview tampilan sebelum memesan.
                                </div>
                            </div>
                            <div class="tip-item">
                                <div class="tip-num">2</div>
                                <div class="tip-text">
                                    <strong>Siapkan data pernikahan</strong> — nama, tanggal, venue, dan foto.
                                </div>
                            </div>
                            <div class="tip-item">
                                <div class="tip-num">3</div>
                                <div class="tip-text">
                                    <strong>Aktifkan RSVP digital</strong> — pantau konfirmasi tamu real-time.
                                </div>
                            </div>
                            <div class="tip-item">
                                <div class="tip-num">4</div>
                                <div class="tip-text">
                                    <strong>Bagikan via WhatsApp</strong> — kirim link personal ke tiap tamu.
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

</div>
@endsection