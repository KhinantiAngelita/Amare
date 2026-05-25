@extends('layouts.app')

@section('title', 'Daftar — Amare')

@push('head')
<style>
  /* ═══════════════════════════════════════
     AUTH LAYOUT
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

  .panel-features {
    display: flex;
    flex-direction: column;
    gap: 0.9rem;
  }

  .panel-feature {
    display: flex;
    align-items: center;
    gap: 0.85rem;
    font-size: 0.85rem;
    color: rgba(250,246,239,0.7);
  }

  .panel-feature-icon {
    width: 28px;
    height: 28px;
    border: 1px solid rgba(201,169,110,0.4);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.7rem;
    color: var(--gold);
    flex-shrink: 0;
  }

  .panel-footer {
    position: relative;
    z-index: 1;
    font-size: 0.78rem;
    color: rgba(250,246,239,0.35);
    letter-spacing: 0.04em;
  }

  /* Decorative vertical line */
  .panel-line {
    position: absolute;
    right: 0; top: 0; bottom: 0;
    width: 1px;
    background: linear-gradient(to bottom, transparent, rgba(201,169,110,0.3) 30%, rgba(201,169,110,0.3) 70%, transparent);
  }

  /* ─── Right Panel / Form ─── */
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
    max-width: 420px;
    animation: fadeUp 0.7s ease both;
  }

  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(24px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  .auth-form-header {
    margin-bottom: 2.5rem;
  }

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
    font-size: 2.2rem;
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

  /* ─── Form Fields ─── */
  .form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
  }

  .form-group {
    margin-bottom: 1.25rem;
    position: relative;
  }

  .form-label {
    display: block;
    font-size: 0.72rem;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--charcoal-mid);
    font-weight: 500;
    margin-bottom: 0.5rem;
  }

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

  /* Password wrapper with toggle */
  .input-wrap {
    position: relative;
  }

  .input-wrap .form-control {
    padding-right: 3rem;
  }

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

  /* ─── Submit Button ─── */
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
    margin-top: 0.5rem;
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

  /* ─── Terms ─── */
  .form-terms {
    font-size: 0.78rem;
    color: var(--charcoal-light);
    line-height: 1.6;
    margin-bottom: 1.25rem;
  }
  .form-terms a {
    color: var(--gold-dark);
    text-decoration: none;
    border-bottom: 1px solid rgba(156,122,60,0.3);
    transition: color 0.2s;
  }
  .form-terms a:hover { color: var(--charcoal); }

  /* ─── Footer link ─── */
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

  /* ─── Step indicator ─── */
  .form-steps {
    display: flex;
    align-items: center;
    gap: 0;
    margin-bottom: 2rem;
  }
  .form-step {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.72rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: rgba(74,64,53,0.4);
    font-weight: 500;
  }
  .form-step.active { color: var(--charcoal); }
  .form-step.done { color: var(--gold-dark); }
  .step-num {
    width: 22px; height: 22px;
    border: 1px solid currentColor;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.68rem;
    flex-shrink: 0;
  }
  .form-step.done .step-num {
    background: var(--gold-dark);
    border-color: var(--gold-dark);
    color: var(--white);
  }
  .step-line {
    flex: 1;
    height: 1px;
    background: rgba(74,64,53,0.15);
    margin: 0 0.5rem;
    min-width: 1.5rem;
  }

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
      <p class="panel-eyebrow">Bergabung Bersama Kami</p>
      <h2 class="panel-title">Mulai Cerita<br><em>Cinta Kalian</em><br>di Sini</h2>
      <p class="panel-desc">
        Buat akun gratis dan akses ratusan template undangan eksklusif. Siap dalam hitungan menit, berkesan selamanya.
      </p>
      <div class="panel-features">
        <div class="panel-feature">
          <div class="panel-feature-icon">✦</div>
          <span>80+ template eksklusif siap pakai</span>
        </div>
        <div class="panel-feature">
          <div class="panel-feature-icon">✦</div>
          <span>RSVP digital & manajemen tamu</span>
        </div>
        <div class="panel-feature">
          <div class="panel-feature-icon">✦</div>
          <span>Link unik yang bisa langsung disebar</span>
        </div>
        <div class="panel-feature">
          <div class="panel-feature-icon">✦</div>
          <span>Support prioritas 24/7</span>
        </div>
      </div>
    </div>

    <div class="panel-footer">© {{ date('Y') }} Amare Studio · Jakarta, Indonesia</div>
    <div class="panel-line"></div>
  </div>

  <!-- RIGHT / FORM -->
  <div class="auth-form-wrap">
    <div class="auth-form-inner">

      <!-- Steps -->
      <div class="form-steps">
        <div class="form-step active">
          <div class="step-num">1</div>
          <span>Akun</span>
        </div>
        <div class="step-line"></div>
        <div class="form-step">
          <div class="step-num">2</div>
          <span>Detail</span>
        </div>
        <div class="step-line"></div>
        <div class="form-step">
          <div class="step-num">3</div>
          <span>Selesai</span>
        </div>
      </div>

      <div class="auth-form-header">
        <p class="auth-form-eyebrow">Buat Akun Baru</p>
        <h1 class="auth-form-title">Daftar <em>Gratis</em></h1>
        <p class="auth-form-sub">Tidak perlu kartu kredit. Mulai jelajahi template sekarang.</p>
      </div>

      {{-- Validation Errors --}}
      @if ($errors->any())
        <div class="auth-alert">
          <strong>Ups, ada yang perlu diperbaiki:</strong>
          <ul style="margin-top:0.4rem; padding-left:1.1rem">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('register') }}" id="registerForm">
        @csrf

        <!-- Name Row -->
        <div class="form-row">
          <div class="form-group">
            <label class="form-label" for="name">Nama Lengkap</label>
            <input
              type="text"
              id="name"
              name="name"
              class="form-control @error('name') is-invalid @enderror"
              placeholder="Nama kamu"
              value="{{ old('name') }}"
              autocomplete="name"
              required
            >
            @error('name')
              <span class="invalid-feedback">{{ $message }}</span>
            @enderror
          </div>

          <div class="form-group">
            <label class="form-label" for="phone">No. WhatsApp</label>
            <input
              type="tel"
              id="phone"
              name="phone"
              class="form-control @error('phone') is-invalid @enderror"
              placeholder="08xxxxxxxxxx"
              value="{{ old('phone') }}"
            >
            @error('phone')
              <span class="invalid-feedback">{{ $message }}</span>
            @enderror
          </div>
        </div>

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
            required
          >
          @error('email')
            <span class="invalid-feedback">{{ $message }}</span>
          @enderror
        </div>

        <!-- Password -->
        <div class="form-group">
          <label class="form-label" for="password">Kata Sandi</label>
          <div class="input-wrap">
            <input
              type="password"
              id="password"
              name="password"
              class="form-control @error('password') is-invalid @enderror"
              placeholder="Min. 8 karakter"
              autocomplete="new-password"
              required
            >
            <button type="button" class="pw-toggle" onclick="togglePw('password', this)">Lihat</button>
          </div>
          @error('password')
            <span class="invalid-feedback">{{ $message }}</span>
          @enderror
        </div>

        <!-- Confirm Password -->
        <div class="form-group">
          <label class="form-label" for="password_confirmation">Konfirmasi Kata Sandi</label>
          <div class="input-wrap">
            <input
              type="password"
              id="password_confirmation"
              name="password_confirmation"
              class="form-control"
              placeholder="Ulangi kata sandi"
              autocomplete="new-password"
              required
            >
            <button type="button" class="pw-toggle" onclick="togglePw('password_confirmation', this)">Lihat</button>
          </div>
        </div>

        <!-- Terms -->
        <p class="form-terms">
          Dengan mendaftar, kamu menyetujui
          <a href="{{ route('terms') }}" target="_blank">Syarat &amp; Ketentuan</a>
          dan
          <a href="{{ route('privacy') }}" target="_blank">Kebijakan Privasi</a>
          kami.
        </p>

        <button type="submit" class="btn-auth" id="submitBtn">
          <span class="btn-text">Buat Akun Sekarang</span>
          <span class="btn-loader">
            <span class="loader-dots">
              <span></span><span></span><span></span>
            </span>
          </span>
        </button>
      </form>

      <div class="auth-switch">
        Sudah punya akun?
        <a href="{{ route('login') }}">Masuk di sini</a>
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

  document.getElementById('registerForm').addEventListener('submit', function() {
    const btn = document.getElementById('submitBtn');
    btn.classList.add('loading');
    btn.disabled = true;
  });
</script>
@endpush