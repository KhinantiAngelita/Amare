@extends('layouts.app')

@section('title', 'Masuk — Amare')

@push('head')
<style>
  /* ═══════════════════════════════════════
     AUTH LAYOUT (shared with register)
  ═══════════════════════════════════════ */
  body { background: var(--cream); }

  .auth-page {
    min-height: 100vh;
    display: grid;
    grid-template-columns: 1fr 1fr;
  }

  /* ─── Left Panel ─── */
  .auth-panel {
    position: relative;
    background: var(--charcoal);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 3rem;
    overflow: hidden;
  }

  .auth-panel::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
      radial-gradient(ellipse 60% 50% at 20% 80%, rgba(201,169,110,0.18) 0%, transparent 70%),
      radial-gradient(ellipse 40% 40% at 85% 15%, rgba(201,169,110,0.10) 0%, transparent 60%);
    pointer-events: none;
  }

  .panel-logo {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.9rem;
    font-weight: 600;
    letter-spacing: 0.06em;
    color: var(--cream);
    text-decoration: none;
    position: relative;
    z-index: 1;
  }
  .panel-logo span { color: var(--gold); font-style: italic; }

  .panel-body {
    position: relative;
    z-index: 1;
  }

  .panel-ornament {
    font-family: 'Cormorant Garamond', serif;
    font-size: 9rem;
    font-weight: 300;
    color: rgba(201,169,110,0.12);
    line-height: 1;
    margin-bottom: -1.5rem;
    user-select: none;
  }

  .panel-eyebrow {
    font-size: 0.7rem;
    letter-spacing: 0.25em;
    text-transform: uppercase;
    color: var(--gold);
    font-weight: 500;
    margin-bottom: 1.25rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
  }
  .panel-eyebrow::before {
    content: '';
    display: inline-block;
    width: 2rem;
    height: 1px;
    background: var(--gold);
  }

  .panel-title {
    font-family: 'Cormorant Garamond', serif;
    font-size: 2.8rem;
    font-weight: 300;
    color: var(--cream);
    line-height: 1.2;
    margin-bottom: 1.5rem;
  }
  .panel-title em {
    font-style: italic;
    color: var(--gold);
  }

  .panel-desc {
    font-size: 0.9rem;
    line-height: 1.85;
    color: rgba(250,246,239,0.55);
    max-width: 340px;
    margin-bottom: 2.5rem;
  }

  /* Testimonial mini card on login panel */
  .panel-testi {
    background: rgba(250,246,239,0.06);
    border: 1px solid rgba(201,169,110,0.2);
    border-radius: 4px;
    padding: 1.25rem 1.4rem;
    max-width: 360px;
  }

  .panel-testi-stars {
    color: var(--gold);
    font-size: 0.75rem;
    letter-spacing: 0.1em;
    margin-bottom: 0.75rem;
  }

  .panel-testi-text {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.05rem;
    font-style: italic;
    color: rgba(250,246,239,0.75);
    line-height: 1.65;
    margin-bottom: 1rem;
  }

  .panel-testi-author {
    display: flex;
    align-items: center;
    gap: 0.75rem;
  }

  .panel-testi-avatar {
    width: 32px; height: 32px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--gold-dark), var(--gold));
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.7rem;
    font-weight: 600;
    color: var(--white);
    flex-shrink: 0;
  }

  .panel-testi-name {
    font-size: 0.8rem;
    font-weight: 500;
    color: var(--cream);
  }
  .panel-testi-loc {
    font-size: 0.73rem;
    color: rgba(250,246,239,0.4);
  }

  .panel-footer {
    position: relative;
    z-index: 1;
    font-size: 0.78rem;
    color: rgba(250,246,239,0.35);
    letter-spacing: 0.04em;
  }

  .panel-line {
    position: absolute;
    right: 0; top: 0; bottom: 0;
    width: 1px;
    background: linear-gradient(to bottom, transparent, rgba(201,169,110,0.3) 30%, rgba(201,169,110,0.3) 70%, transparent);
  }

  /* ─── Right / Form ─── */
  .auth-form-wrap {
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 3rem 2rem;
    background: var(--cream);
    position: relative;
  }

  .auth-form-inner {
    width: 100%;
    max-width: 400px;
    animation: fadeUp 0.7s ease both;
  }

  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(24px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  .auth-form-header { margin-bottom: 2.25rem; }

  .auth-form-eyebrow {
    font-size: 0.7rem;
    letter-spacing: 0.22em;
    text-transform: uppercase;
    color: var(--gold);
    font-weight: 500;
    margin-bottom: 0.75rem;
  }

  .auth-form-title {
    font-family: 'Cormorant Garamond', serif;
    font-size: 2.4rem;
    font-weight: 400;
    color: var(--charcoal);
    line-height: 1.2;
    margin-bottom: 0.5rem;
  }
  .auth-form-title em { font-style: italic; color: var(--gold-dark); }

  .auth-form-sub {
    font-size: 0.85rem;
    color: var(--charcoal-light);
    line-height: 1.6;
  }

  /* ─── Fields ─── */
  .form-group {
    margin-bottom: 1.25rem;
    position: relative;
  }

  .form-label-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.5rem;
  }

  .form-label {
    display: block;
    font-size: 0.72rem;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--charcoal-mid);
    font-weight: 500;
  }

  .form-link {
    font-size: 0.75rem;
    color: var(--gold-dark);
    text-decoration: none;
    border-bottom: 1px solid rgba(156,122,60,0.3);
    padding-bottom: 1px;
    transition: color 0.2s;
  }
  .form-link:hover { color: var(--charcoal); }

  .form-control {
    width: 100%;
    padding: 0.85rem 1rem;
    background: var(--white);
    border: 1px solid rgba(74,64,53,0.18);
    border-radius: 2px;
    font-family: 'Jost', sans-serif;
    font-size: 0.9rem;
    color: var(--charcoal);
    transition: border-color 0.25s, box-shadow 0.25s;
    outline: none;
    appearance: none;
  }
  .form-control::placeholder { color: rgba(74,64,53,0.35); }
  .form-control:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 3px rgba(201,169,110,0.12);
  }
  .form-control.is-invalid {
    border-color: var(--rose);
    box-shadow: 0 0 0 3px rgba(196,121,122,0.1);
  }

  .invalid-feedback {
    display: block;
    font-size: 0.75rem;
    color: var(--rose);
    margin-top: 0.35rem;
  }

  .input-wrap { position: relative; }
  .input-wrap .form-control { padding-right: 3rem; }
  .pw-toggle {
    position: absolute;
    right: 0.9rem;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    cursor: pointer;
    color: var(--charcoal-light);
    font-size: 0.8rem;
    letter-spacing: 0.05em;
    padding: 0;
    transition: color 0.2s;
  }
  .pw-toggle:hover { color: var(--gold-dark); }

  /* Remember me */
  .form-check {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    margin-bottom: 1.5rem;
  }

  .form-check-input {
    width: 16px; height: 16px;
    border: 1px solid rgba(74,64,53,0.3);
    border-radius: 2px;
    accent-color: var(--gold-dark);
    cursor: pointer;
    flex-shrink: 0;
  }

  .form-check-label {
    font-size: 0.82rem;
    color: var(--charcoal-light);
    cursor: pointer;
    user-select: none;
  }

  /* ─── Submit ─── */
  .btn-auth {
    width: 100%;
    padding: 1rem;
    background: var(--charcoal);
    color: var(--cream);
    border: none;
    border-radius: 2px;
    font-family: 'Jost', sans-serif;
    font-size: 0.78rem;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.3s, transform 0.2s;
    position: relative;
    overflow: hidden;
  }
  .btn-auth:hover { background: var(--gold-dark); }
  .btn-auth:active { transform: scale(0.99); }

  .btn-auth .btn-loader {
    display: none;
    position: absolute;
    inset: 0;
    background: var(--charcoal);
    align-items: center;
    justify-content: center;
  }
  .btn-auth.loading .btn-loader { display: flex; }

  .loader-dots span {
    display: inline-block;
    width: 6px; height: 6px;
    background: var(--gold);
    border-radius: 50%;
    margin: 0 2px;
    animation: dotBounce 0.8s ease infinite;
  }
  .loader-dots span:nth-child(2) { animation-delay: 0.15s; }
  .loader-dots span:nth-child(3) { animation-delay: 0.3s; }
  @keyframes dotBounce {
    0%, 80%, 100% { transform: translateY(0); opacity: 0.4; }
    40% { transform: translateY(-6px); opacity: 1; }
  }

  /* ─── Alert ─── */
  .auth-alert {
    background: rgba(196,121,122,0.1);
    border: 1px solid rgba(196,121,122,0.3);
    border-left: 3px solid var(--rose);
    border-radius: 2px;
    padding: 0.85rem 1rem;
    margin-bottom: 1.25rem;
    font-size: 0.83rem;
    color: var(--charcoal-mid);
  }

  .auth-alert-success {
    background: rgba(122,140,110,0.1);
    border: 1px solid rgba(122,140,110,0.3);
    border-left: 3px solid var(--sage);
    border-radius: 2px;
    padding: 0.85rem 1rem;
    margin-bottom: 1.25rem;
    font-size: 0.83rem;
    color: var(--charcoal-mid);
  }

  /* ─── Divider ─── */
  .auth-divider {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin: 1.5rem 0;
    font-size: 0.75rem;
    color: var(--charcoal-light);
    letter-spacing: 0.1em;
    text-transform: uppercase;
  }
  .auth-divider::before,
  .auth-divider::after {
    content: '';
    flex: 1;
    height: 1px;
    background: rgba(74,64,53,0.15);
  }

  /* ─── Switch ─── */
  .auth-switch {
    text-align: center;
    margin-top: 1.75rem;
    font-size: 0.85rem;
    color: var(--charcoal-light);
  }
  .auth-switch a {
    color: var(--gold-dark);
    text-decoration: none;
    font-weight: 500;
    border-bottom: 1px solid rgba(156,122,60,0.4);
    padding-bottom: 1px;
    transition: color 0.2s;
  }
  .auth-switch a:hover { color: var(--charcoal); }

  /* ─── Responsive ─── */
  @media (max-width: 900px) {
    .auth-page { grid-template-columns: 1fr; }
    .auth-panel { display: none; }
    .auth-form-wrap { padding: 2.5rem 1.5rem; min-height: 100vh; }
  }
</style>
@endpush

@section('content')
<div class="auth-page">

  <!-- LEFT PANEL -->
  <div class="auth-panel">
    <a href="{{ route('home') }}" class="panel-logo">Ama<span>re</span></a>

    <div class="panel-body">
      <div class="panel-ornament">A</div>
      <p class="panel-eyebrow">Selamat Datang Kembali</p>
      <h2 class="panel-title">Lanjutkan<br><em>Kisah Cinta</em><br>Kalian</h2>
      <p class="panel-desc">
        Masuk ke akun Amare kamu dan kelola undangan digital pernikahan dengan mudah — dari mana saja, kapan saja.
      </p>

      <div class="panel-testi">
        <div class="panel-testi-stars">★ ★ ★ ★ ★</div>
        <div class="panel-testi-text">
          "Dalam 2 jam undangan kami sudah jadi dan langsung bisa disebar ke semua tamu."
        </div>
        <div class="panel-testi-author">
          <div class="panel-testi-avatar">RF</div>
          <div>
            <div class="panel-testi-name">Rania &amp; Farhan</div>
            <div class="panel-testi-loc">Surabaya · Februari 2025</div>
          </div>
        </div>
      </div>
    </div>

    <div class="panel-footer">© {{ date('Y') }} Amare Studio · Jakarta, Indonesia</div>
    <div class="panel-line"></div>
  </div>

  <!-- RIGHT / FORM -->
  <div class="auth-form-wrap">
    <div class="auth-form-inner">

      <div class="auth-form-header">
        <p class="auth-form-eyebrow">Masuk ke Akun</p>
        <h1 class="auth-form-title">Halo, <em>Selamat</em><br><em>Datang</em> Kembali</h1>
        <p class="auth-form-sub">Masukkan email dan kata sandi kamu untuk melanjutkan.</p>
      </div>

      {{-- Status (e.g. password reset sent) --}}
      @if (session('status'))
        <div class="auth-alert-success">{{ session('status') }}</div>
      @endif

      {{-- Errors --}}
      @if ($errors->any())
        <div class="auth-alert">
          @foreach ($errors->all() as $error)
            {{ $error }}
          @endforeach
        </div>
      @endif

      <form method="POST" action="{{ route('login') }}" id="loginForm">
        @csrf

        <!-- Email -->
        <div class="form-group">
          <label class="form-label" for="email">Alamat Email</label>
          <input
            type="email"
            id="email"
            name="email"
            class="form-control @error('email') is-invalid @enderror"
            placeholder="nama@email.com"
            value="{{ old('email') }}"
            autocomplete="email"
            autofocus
            required
          >
          @error('email')
            <span class="invalid-feedback">{{ $message }}</span>
          @enderror
        </div>

        <!-- Password -->
        <div class="form-group">
          <div class="form-label-row">
            <label class="form-label" for="password">Kata Sandi</label>
            @if (Route::has('password.request'))
              <a href="{{ route('password.request') }}" class="form-link">Lupa kata sandi?</a>
            @endif
          </div>
          <div class="input-wrap">
            <input
              type="password"
              id="password"
              name="password"
              class="form-control @error('password') is-invalid @enderror"
              placeholder="Kata sandi kamu"
              autocomplete="current-password"
              required
            >
            <button type="button" class="pw-toggle" onclick="togglePw('password', this)">Lihat</button>
          </div>
          @error('password')
            <span class="invalid-feedback">{{ $message }}</span>
          @enderror
        </div>

        <!-- Remember Me -->
        <div class="form-check">
          <input
            type="checkbox"
            class="form-check-input"
            id="remember_me"
            name="remember"
            {{ old('remember') ? 'checked' : '' }}
          >
          <label class="form-check-label" for="remember_me">
            Ingat saya di perangkat ini
          </label>
        </div>

        <button type="submit" class="btn-auth" id="submitBtn">
          <span class="btn-text">Masuk Sekarang</span>
          <span class="btn-loader">
            <span class="loader-dots">
              <span></span><span></span><span></span>
            </span>
          </span>
        </button>
      </form>

      <div class="auth-switch">
        Belum punya akun?
        <a href="{{ route('register') }}">Daftar gratis</a>
      </div>

    </div>
  </div>

</div>
@endsection

@push('scripts')
<script>
  function togglePw(id, btn) {
    const input = document.getElementById(id);
    const isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    btn.textContent = isHidden ? 'Tutup' : 'Lihat';
  }

  document.getElementById('loginForm').addEventListener('submit', function() {
    const btn = document.getElementById('submitBtn');
    btn.classList.add('loading');
    btn.disabled = true;
  });
</script>
@endpush