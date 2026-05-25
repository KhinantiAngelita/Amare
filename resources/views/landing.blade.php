@extends('layouts.app')

@section('title', 'Amare — Template Undangan Digital Pernikahan')

{{-- Tandai body sebagai landing-page agar CSS cursor & JS hanya aktif di sini --}}
@push('head')
<script>document.body.classList.add('landing-page');</script>
@endpush

@section('content')

<!-- PAGE LOADER -->
<!-- <div id="page-loader">
    <div class="loader-logo">Ama<span>re</span></div>
    <div class="loader-bar-wrap"><div class="loader-bar"></div></div>
    <div class="loader-text">Memuat Keindahan...</div>
</div> -->

<!-- CUSTOM CURSOR -->
<div id="cursor-dot"></div>
<div id="cursor-ring"></div>

<!-- SCROLL PROGRESS -->
<div id="scroll-progress"></div>

<!-- PARTICLES CANVAS -->
<canvas id="particles-canvas"></canvas>

<!-- NAVBAR -->
@include('components.landingpage.navbar')

<!-- HERO -->
<section class="hero">
    <div class="hero-left">
        <p class="hero-eyebrow">Undangan Digital Premium</p>
        <h1 class="hero-title">
            Setiap Kisah
            <br>Cinta, Layak</br>
            <em>Layak Dirayakan</em>
            dengan Indah
        </h1>
        <p class="hero-desc">
            Template undangan pernikahan digital yang dirancang dengan cita rasa tinggi — elegan, personal, dan tak terlupakan. Bagikan momen terbahagia hidupmu dengan cara yang benar-benar berkesan.
        </p>
        <div class="hero-actions">
            <a href="#templates" class="btn-primary">Jelajahi Template</a>
            <a href="#how" class="btn-ghost">Cara Kerja ↓</a>
        </div>
        <div class="hero-stats">
            <div>
                <div class="stat-num">2.4K+</div>
                <div class="stat-label">Pasangan Bahagia</div>
            </div>
            <div>
                <div class="stat-num">80+</div>
                <div class="stat-label">Template Eksklusif</div>
            </div>
            <div>
                <div class="stat-num">4.9★</div>
                <div class="stat-label">Rating Pelanggan</div>
            </div>
        </div>
    </div>
    <div class="hero-right">
        <div class="hero-bg-ornament">A</div>
        <div class="hero-mockup-grid">
            <div class="mockup-card">
                <div class="mockup-header floral">
                    <span class="mockup-tag">Best Seller</span>
                    <div class="mockup-couple">
                        <div class="m-names">Rania<br><em class="m-and">&amp;</em>Farhan</div>
                    </div>
                </div>
                <div class="mockup-body">
                    <div class="mock-line gold short"></div>
                    <div style="height:4px"></div>
                    <div class="mock-line short"></div>
                    <div class="mock-line"></div>
                </div>
            </div>
            <div class="mockup-card">
                <div class="mockup-header elegant">
                    <span class="mockup-tag">Premium</span>
                    <div class="mockup-couple">
                        <div class="m-names" style="color:#E8D5A8">Dinda<br><em class="m-and" style="color:#C9A96E">&amp;</em>Aryan</div>
                    </div>
                </div>
                <div class="mockup-body">
                    <div class="mock-line gold short"></div>
                    <div style="height:4px"></div>
                    <div class="mock-line short"></div>
                    <div class="mock-line"></div>
                </div>
            </div>
            <div class="mockup-card">
                <div class="mockup-header garden">
                    <span class="mockup-tag new">Baru</span>
                    <div class="mockup-couple">
                        <div class="m-names">Lestari<br><em class="m-and" style="color:#7A9E5C">&amp;</em>Bagas</div>
                    </div>
                </div>
                <div class="mockup-body">
                    <div class="mock-line gold short"></div>
                    <div style="height:4px"></div>
                    <div class="mock-line short"></div>
                    <div class="mock-line"></div>
                </div>
            </div>
            <div class="mockup-card">
                <div class="mockup-header modern">
                    <span class="mockup-tag hot">Hot</span>
                    <div class="mockup-couple">
                        <div class="m-names">Sekar<br><em class="m-and" style="color:#C9A96E">&amp;</em>Rizal</div>
                    </div>
                </div>
                <div class="mockup-body">
                    <div class="mock-line gold short"></div>
                    <div style="height:4px"></div>
                    <div class="mock-line short"></div>
                    <div class="mock-line"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ABOUT -->
<section class="about" id="about">
    <div class="about-left">
        <div class="about-img-block">
            <div class="about-img-main">
                <div class="about-img-inner">A</div>
            </div>
            <div class="about-img-accent">
                <div class="accent-num">2021</div>
                <div class="accent-label">Berdiri Sejak</div>
            </div>
        </div>
    </div>
    <div class="about-right">
        <p class="section-eyebrow">Tentang Amare</p>
        <h2 class="section-title" style="color:var(--cream)">Kami Percaya Setiap<br><em>Pernikahan adalah Karya Seni</em></h2>
        <div class="about-divider"></div>
        <p class="section-sub">
            Amare lahir dari keyakinan sederhana: momen terbesar dalam hidup deserves presentasi yang tak kalah besar. Kami adalah studio desain digital yang berfokus pada template undangan pernikahan — menghadirkan keindahan yang fungsional, elegan yang mudah digunakan.
        </p>
        <p class="section-sub" style="margin-top:1rem">
            Berawal dari garasi kecil di Jakarta, kini kami telah membantu lebih dari 2.400 pasangan di seluruh Indonesia merayakan cinta mereka dengan cara yang istimewa.
        </p>
        <div class="about-values">
            <div class="value-item">
                <div class="value-title">Desain Artistik</div>
                <div class="value-desc">Setiap template lahir dari proses kreatif yang mendalam dan penuh perhatian pada detail.</div>
            </div>
            <div class="value-item">
                <div class="value-title">Teknologi Modern</div>
                <div class="value-desc">Dibangun dengan teknologi terkini agar berjalan sempurna di semua perangkat.</div>
            </div>
            <div class="value-item">
                <div class="value-title">Personal Touch</div>
                <div class="value-desc">Kustomisasi penuh sesuai cerita dan karakter unik setiap pasangan.</div>
            </div>
            <div class="value-item">
                <div class="value-title">Dukungan Penuh</div>
                <div class="value-desc">Tim kami siap membantu dari awal hingga hari pernikahan tiba.</div>
            </div>
        </div>
    </div>
</section>

<!-- KEY FEATURES -->
<section id="features">
    <div class="features-header">
        <div class="features-header-left">
            <p class="section-eyebrow">Fitur Unggulan</p>
            <h2 class="section-title">Semua yang Kamu<br><em>Butuhkan</em> Ada di Sini</h2>
        </div>
        <p class="section-sub" style="max-width:320px; text-align:right">
            Dirancang bukan hanya untuk indah dilihat, tapi juga fungsional dan mudah digunakan oleh siapapun.
        </p>
    </div>
    <div class="features-grid">
        <div class="feature-item">
            <div class="feature-num">01</div>
            <div class="feature-name">Kustomisasi Tanpa Batas</div>
            <div class="feature-desc">Ubah nama, tanggal, warna, foto, dan konten lainnya langsung dari dashboard yang intuitif — tanpa perlu skill coding sama sekali.</div>
            <div class="feature-bg-letter">K</div>
        </div>
        <div class="feature-item featured">
            <div class="feature-num">02</div>
            <div class="feature-name">RSVP Otomatis &amp; Realtime</div>
            <div class="feature-desc">Tamu bisa konfirmasi kehadiran langsung dari undangan. Data masuk real-time ke dashboard kamu — tahu siapa yang hadir, kapan saja.</div>
            <div class="feature-bg-letter">R</div>
        </div>
        <div class="feature-item">
            <div class="feature-num">03</div>
            <div class="feature-name">Galeri Foto &amp; Video</div>
            <div class="feature-desc">Unggah foto pre-wedding dan video romantis langsung dalam undangan. Tampilkan cerita cinta kalian dengan cara yang paling memukau.</div>
            <div class="feature-bg-letter">G</div>
        </div>
        <div class="feature-item wide">
            <div class="feature-num">04</div>
            <div class="feature-name">Google Maps &amp; Kalender Terintegrasi</div>
            <div class="feature-desc">Tamu bisa langsung membuka navigasi ke venue dengan satu klik. Tombol "Tambah ke Kalender" memastikan tidak ada yang melewatkan hari istimewa kalian.</div>
            <div class="feature-bg-letter">M</div>
        </div>
        <div class="feature-item">
            <div class="feature-num">05</div>
            <div class="feature-name">Amplop Digital &amp; Rekening</div>
            <div class="feature-desc">Tampilkan nomor rekening atau dompet digital secara elegan. Kelola hadiah dari tamu dengan mudah dan aman melalui satu halaman.</div>
            <div class="feature-bg-letter">A</div>
        </div>
        <div class="feature-item">
            <div class="feature-num">06</div>
            <div class="feature-name">Countdown Timer</div>
            <div class="feature-desc">Hitung mundur menuju hari bahagia yang ditampilkan secara elegan. Buat tamu semakin antusias menantikan momen pernikahan kalian.</div>
            <div class="feature-bg-letter">C</div>
        </div>
        <div class="feature-item">
            <div class="feature-num">07</div>
            <div class="feature-name">Musik Latar Personal</div>
            <div class="feature-desc">Pilih lagu favorit kalian sebagai background music. Ciptakan atmosfer romantis yang membuat tamu merasa benar-benar hadir dalam momen itu.</div>
            <div class="feature-bg-letter">♪</div>
        </div>
    </div>
</section>

<!-- WHY US -->
<section class="why-us" id="why">
    <div class="why-us-header">
        <p class="section-eyebrow">Mengapa Amare?</p>
        <h2 class="section-title">Bukan Sekadar Template —<br><em>Pengalaman</em> yang Berbeda</h2>
    </div>
    <div class="why-grid">
        <div class="why-item">
            <div class="why-icon-wrap">
                <div class="why-num">1</div>
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="1.5">
                    <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/>
                </svg>
            </div>
            <div class="why-title">Desain Kelas Dunia</div>
            <div class="why-desc">Template kami dirancang oleh desainer berpengalaman dengan referensi dari tren wedding international terkini.</div>
        </div>
        <div class="why-item">
            <div class="why-icon-wrap">
                <div class="why-num">2</div>
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="1.5">
                    <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
                </svg>
            </div>
            <div class="why-title">Siap dalam 24 Jam</div>
            <div class="why-desc">Pesan hari ini, undangan digital siap dikirim besok. Proses cepat tanpa mengorbankan kualitas.</div>
        </div>
        <div class="why-item">
            <div class="why-icon-wrap">
                <div class="why-num">3</div>
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="1.5">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </div>
            <div class="why-title">Support Manusiawi</div>
            <div class="why-desc">Bukan bot, tapi tim nyata yang paham dunia pernikahan. Kami ada dari memilih template hingga hari H.</div>
        </div>
        <div class="why-item">
            <div class="why-icon-wrap">
                <div class="why-num">4</div>
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="1.5">
                    <rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/>
                </svg>
            </div>
            <div class="why-title">Tampil di Semua Layar</div>
            <div class="why-desc">Dioptimasi sempurna untuk smartphone, tablet, dan desktop. Semua tamu bisa membuka dengan nyaman.</div>
        </div>
    </div>
    <div class="why-bottom">
        <div class="why-bottom-text">
            Lebih dari 2.400 pasangan telah<br>mempercayakan <em>momen terpenting</em> mereka kepada kami
        </div>
        <a href="#templates" class="btn-primary" style="white-space:nowrap">Mulai Sekarang</a>
    </div>
</section>

<!-- BESTSELLER CAROUSEL -->
<section class="bestseller" id="templates">
    <div class="bestseller-header">
        <div>
            <p class="section-eyebrow">Koleksi Terpopuler</p>
            <h2 class="section-title">Template <em>Best Seller</em></h2>
        </div>
        <div class="carousel-nav">
            <button class="carousel-btn" id="prevBtn">&#8592;</button>
            <button class="carousel-btn" id="nextBtn">&#8594;</button>
        </div>
    </div>
    <div class="carousel-track-wrap">
        <div class="carousel-track" id="carouselTrack">
            @foreach($templates as $template)
            <div class="template-card">
                <div class="template-preview tp-{{ $template['theme'] }}">
                    @if(isset($template['ornament']))
                        <div class="tp-ornament">{{ $template['ornament'] }}</div>
                    @endif
                    @if(isset($template['badge']))
                        <div class="tp-badge {{ $template['badge_class'] ?? '' }}">{{ $template['badge'] }}</div>
                    @endif
                    <div class="tp-content">
                        <div class="tp-deco">{{ $template['deco'] }}</div>
                        <div class="tp-names">{{ $template['groom'] }}<em class="tp-and">&amp;</em>{{ $template['bride'] }}</div>
                        <div class="tp-date">{{ $template['date'] }}</div>
                    </div>
                </div>
                <div class="template-info">
                    <div class="template-name">{{ $template['name'] }}</div>
                    <div class="template-style">{{ $template['style'] }}</div>
                    <div class="template-footer">
                        <div class="template-price"><sub>Rp </sub>{{ $template['price'] }}</div>
                        <a href="{{ route('template.preview', $template['slug']) }}" class="template-preview-btn">Preview →</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    <div class="carousel-dots">
        <div class="dot active" onclick="goToSlide(0)"></div>
        <div class="dot" onclick="goToSlide(1)"></div>
        <div class="dot" onclick="goToSlide(2)"></div>
    </div>
</section>

<!-- TESTIMONIALS -->
<section class="testimonials">
    <p class="section-eyebrow">Kata Mereka</p>
    <h2 class="section-title" style="color:var(--cream)">Ribuan Pasangan Telah<br><em>Merasakan Perbedaannya</em></h2>
    <div class="testi-grid">
        @foreach($testimonials as $testi)
        <div class="testi-card">
            <div class="testi-stars">★★★★★</div>
            <div class="testi-text">"{{ $testi['text'] }}"</div>
            <div class="testi-author">
                <div class="testi-avatar">{{ $testi['initials'] }}</div>
                <div>
                    <div class="testi-name">{{ $testi['name'] }}</div>
                    <div class="testi-role">{{ $testi['location'] }} · {{ $testi['date'] }}</div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>

<!-- HOW IT WORKS -->
<section class="how-it-works" id="how">
    <div class="hiw-header">
        <p class="section-eyebrow">Cara Kerja</p>
        <h2 class="section-title">Mudah Seperti<br><em>Jatuh Cinta</em></h2>
        <p class="section-sub" style="margin-top:1rem; text-align:center; max-width:400px; margin-left:auto; margin-right:auto">
            Dari pilih template hingga undangan siap disebarkan — selesai dalam hitungan jam, bukan hari.
        </p>
    </div>
    <div class="hiw-steps">
        <div class="hiw-step">
            <div class="hiw-step-num">I</div>
            <div class="hiw-step-title">Pilih Template</div>
            <div class="hiw-step-desc">Jelajahi koleksi kami dan temukan template yang paling mencerminkan kepribadian dan gaya kalian sebagai pasangan.</div>
        </div>
        <div class="hiw-step">
            <div class="hiw-step-num">II</div>
            <div class="hiw-step-title">Isi Data &amp; Kustom</div>
            <div class="hiw-step-desc">Masukkan nama, tanggal, venue, foto, dan detail lainnya. Edit tampilan sesuai selera melalui dashboard yang intuitif.</div>
        </div>
        <div class="hiw-step">
            <div class="hiw-step-num">III</div>
            <div class="hiw-step-title">Review &amp; Konfirmasi</div>
            <div class="hiw-step-desc">Cek preview undangan dari berbagai perangkat. Lakukan revisi jika perlu — unlimited revisi selama masa aktif.</div>
        </div>
        <div class="hiw-step">
            <div class="hiw-step-num">IV</div>
            <div class="hiw-step-title">Sebarkan dengan Bangga</div>
            <div class="hiw-step-desc">Salin link unik undangan kalian dan kirimkan ke semua tamu via WhatsApp, Instagram, email, atau media sosial manapun.</div>
        </div>
    </div>
</section>

<!-- PRICING -->
<section class="pricing" id="pricing">
    <div class="pricing-header">
        <p class="section-eyebrow">Paket Harga</p>
        <h2 class="section-title">Investasi untuk<br><em>Momen Seumur Hidup</em></h2>
        <p class="section-sub" style="text-align:center; margin:1rem auto 0; max-width:440px">Semua paket sudah termasuk hosting selama 1 tahun dan dukungan teknis penuh.</p>
    </div>
    <div class="pricing-grid">
        @foreach($packages as $pkg)
        <div class="pricing-card {{ $pkg['popular'] ? 'popular' : '' }}">
            @if($pkg['popular'])
                <div class="popular-badge">Paling Populer</div>
            @endif
            <div class="pricing-body">
                <div class="pricing-plan">{{ $pkg['name'] }}</div>
                <div class="pricing-price"><sub>Rp </sub>{{ $pkg['price'] }}</div>
                <div class="pricing-note">/ undangan · bayar sekali</div>
                <div class="pricing-divider"></div>
                <ul class="pricing-features">
                    @foreach($pkg['features'] as $feature)
                        <li>{{ $feature }}</li>
                    @endforeach
                </ul>
                <a href="{{ route('order.create', ['package' => $pkg['slug']]) }}" class="pricing-cta">Pilih {{ $pkg['name'] }}</a>
            </div>
        </div>
        @endforeach
    </div>
</section>

<!-- CTA BANNER -->
<div class="cta-banner">
    <div class="cta-left">
        <div class="cta-eyebrow">Mulai Perjalananmu</div>
        <h2 class="cta-title">Undangan yang Cantik<br>dimulai dari <em>Satu Klik</em></h2>
        <p class="cta-desc">Jangan tunda lagi. Buat undangan digital impian kalian sekarang dan buat tamu semakin tidak sabar menantikan hari istimewa itu.</p>
    </div>
    <div class="cta-right">
        <a href="#templates" class="btn-cta-primary">Pilih Template Sekarang</a>
        <a href="https://wa.me/{{ config('app.whatsapp_number') }}" class="btn-cta-ghost">Konsultasi via WhatsApp</a>
    </div>
</div>

<!-- FOOTER -->
<footer>
    <div class="footer-top">
        <div class="footer-brand">
            <span class="footer-logo">Ama<span>re</span></span>
            <p class="footer-tagline">Studio template undangan digital pernikahan yang menghadirkan keindahan dan keeleganan untuk momen terpenting dalam hidupmu.</p>
            <div class="footer-social">
                <a href="{{ config('app.instagram_url', '#') }}" class="social-link">ig</a>
                <a href="{{ config('app.facebook_url', '#') }}" class="social-link">fb</a>
                <a href="{{ config('app.tiktok_url', '#') }}" class="social-link">tt</a>
                <a href="{{ config('app.youtube_url', '#') }}" class="social-link">yt</a>
            </div>
        </div>
        <div>
            <div class="footer-col-title">Produk</div>
            <ul class="footer-links">
                <li><a href="{{ route('templates.index') }}">Semua Template</a></li>
                <li><a href="{{ route('templates.index', ['filter' => 'new']) }}">Template Baru</a></li>
                <li><a href="{{ route('templates.index', ['filter' => 'bestseller']) }}">Best Seller</a></li>
                <li><a href="#pricing">Paket Harga</a></li>
                <li><a href="#how">Cara Kerja</a></li>
            </ul>
        </div>
        <div>
            <div class="footer-col-title">Perusahaan</div>
            <ul class="footer-links">
                <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                <li><a href="{{ route('blog.index') }}">Blog &amp; Inspirasi</a></li>
                <li><a href="{{ route('portfolio') }}">Portofolio</a></li>
                <li><a href="{{ route('career') }}">Karir</a></li>
                <li><a href="#">Press Kit</a></li>
            </ul>
        </div>
        <div>
            <div class="footer-col-title">Bantuan</div>
            <ul class="footer-links">
                <li><a href="{{ route('faq') }}">FAQ</a></li>
                <li><a href="{{ route('contact') }}">Hubungi Kami</a></li>
                <li><a href="https://wa.me/{{ config('app.whatsapp_number') }}">WhatsApp Support</a></li>
                <li><a href="#">Status Layanan</a></li>
                <li><a href="{{ route('reseller') }}">Mitra Reseller</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="footer-copy">© {{ date('Y') }} Amare Studio. Dibuat dengan ♥ di Jakarta, Indonesia.</div>
        <div class="footer-legal">
            <a href="{{ route('privacy') }}">Kebijakan Privasi</a>
            <a href="{{ route('terms') }}">Syarat &amp; Ketentuan</a>
            <a href="{{ route('refund') }}">Kebijakan Refund</a>
        </div>
    </div>
</footer>

@push('styles')
<style>
/* ═══════════════════════════════════════
   NAVBAR — Landing Page
═══════════════════════════════════════ */
.navbar {
    position: fixed;
    top: 0; left: 0; right: 0;
    z-index: 1000;
    background: transparent;
    transition: background 0.35s, box-shadow 0.35s, backdrop-filter 0.35s;
}

.navbar.scrolled {
    background: rgba(255, 252, 248, 0.92);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    box-shadow: 0 1px 0 rgba(201,169,110,0.18), 0 4px 24px rgba(44,40,33,0.07);
}

.nav-container {
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 2rem;
    height: 68px;
    display: flex;
    align-items: center;
    gap: 2rem;
}

.nav-logo {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.6rem;
    font-weight: 700;
    color: var(--charcoal);
    text-decoration: none;
    letter-spacing: 0.04em;
    flex-shrink: 0;
}
.nav-logo span { color: var(--gold); }

.nav-links {
    list-style: none;
    display: flex;
    align-items: center;
    gap: 0.25rem;
    margin: 0;
    padding: 0;
    flex: 1;
}

.nav-link {
    font-size: 0.75rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    font-weight: 500;
    color: var(--charcoal-mid);
    text-decoration: none;
    padding: 0.5rem 0.75rem;
    border-radius: 4px;
    transition: color 0.2s, background 0.2s;
    white-space: nowrap;
}
.nav-link:hover,
.nav-link.active {
    color: var(--gold-dark);
    background: rgba(201,169,110,0.08);
}

.nav-auth {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    position: relative;
    flex-shrink: 0;
}

.nav-login {
    font-size: 0.75rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    font-weight: 500;
    color: var(--charcoal-mid);
    text-decoration: none;
    padding: 0.5rem 0.9rem;
    border-radius: 4px;
    transition: color 0.2s, background 0.2s;
    white-space: nowrap;
}
.nav-login:hover { color: var(--gold-dark); background: rgba(201,169,110,0.08); }

.nav-cta {
    font-size: 0.75rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    font-weight: 600;
    color: var(--white);
    text-decoration: none;
    padding: 0.55rem 1.1rem;
    border-radius: 4px;
    background: var(--gold);
    transition: background 0.2s, transform 0.15s;
    white-space: nowrap;
}
.nav-cta:hover { background: var(--gold-dark); transform: translateY(-1px); }

.nav-user {
    display: flex;
    align-items: center;
    gap: 0.45rem;
    cursor: pointer;
    padding: 0.35rem 0.7rem 0.35rem 0.35rem;
    border-radius: 2rem;
    border: 1px solid rgba(201,169,110,0.3);
    background: transparent;
    transition: background 0.2s, border-color 0.2s;
    user-select: none;
}
.nav-user:hover,
.nav-user.open {
    background: rgba(201,169,110,0.08);
    border-color: var(--gold);
}

.nav-avatar {
    width: 28px; height: 28px;
    border-radius: 50%;
    background: var(--gold);
    color: var(--white);
    font-size: 0.7rem;
    font-weight: 700;
    display: flex; align-items: center; justify-content: center;
    font-family: 'Cormorant Garamond', serif;
    flex-shrink: 0;
}

.nav-username {
    font-size: 0.8rem;
    font-weight: 500;
    color: var(--charcoal);
    letter-spacing: 0.04em;
}

.nav-caret {
    color: var(--charcoal-light);
    transition: transform 0.2s;
    flex-shrink: 0;
}
.nav-user.open .nav-caret { transform: rotate(180deg); }

.nav-dropdown {
    position: absolute;
    top: calc(100% + 0.6rem);
    right: 0;
    min-width: 190px;
    background: var(--white);
    border: 1px solid rgba(201,169,110,0.25);
    border-radius: 8px;
    box-shadow: 0 8px 32px rgba(44,40,33,0.12);
    padding: 0.4rem 0;
    opacity: 0;
    pointer-events: none;
    transform: translateY(-6px);
    transition: opacity 0.2s, transform 0.2s;
    z-index: 200;
}
.nav-dropdown.open {
    opacity: 1;
    pointer-events: auto;
    transform: translateY(0);
}

.nav-drop-item {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    padding: 0.65rem 1rem;
    font-size: 0.82rem;
    color: var(--charcoal-mid);
    text-decoration: none;
    background: none;
    border: none;
    width: 100%;
    text-align: left;
    cursor: pointer;
    letter-spacing: 0.03em;
    transition: background 0.15s, color 0.15s;
    font-family: inherit;
}
.nav-drop-item:hover { background: rgba(201,169,110,0.08); color: var(--charcoal); }
.nav-drop-logout { color: #c0392b; }
.nav-drop-logout:hover { background: #fff5f5; color: #c0392b; }

.nav-drop-divider {
    height: 1px;
    background: rgba(201,169,110,0.2);
    margin: 0.3rem 0;
}

.nav-hamburger {
    display: none;
    flex-direction: column;
    justify-content: center;
    gap: 5px;
    background: none;
    border: none;
    cursor: pointer;
    padding: 0.4rem;
    margin-left: auto;
    flex-shrink: 0;
}
.nav-hamburger span {
    display: block;
    width: 22px;
    height: 2px;
    background: var(--charcoal);
    border-radius: 2px;
    transition: transform 0.3s, opacity 0.3s, width 0.3s;
    transform-origin: center;
}
.nav-hamburger.open span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
.nav-hamburger.open span:nth-child(2) { opacity: 0; width: 0; }
.nav-hamburger.open span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }

@media (max-width: 900px) {
    .nav-hamburger { display: flex; }

    .nav-links {
        display: none;
        position: fixed;
        top: 68px; left: 0; right: 0;
        background: rgba(255,252,248,0.97);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        flex-direction: column;
        align-items: flex-start;
        gap: 0;
        padding: 1rem 0 1.5rem;
        border-bottom: 1px solid rgba(201,169,110,0.2);
        box-shadow: 0 8px 24px rgba(44,40,33,0.08);
    }
    .nav-links.open { display: flex; }

    .nav-links li { width: 100%; }
    .nav-link {
        display: block;
        width: 100%;
        padding: 0.85rem 2rem;
        border-radius: 0;
        font-size: 0.8rem;
    }

    .nav-auth { display: none; }
    .nav-auth.mobile-open {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        width: 100%;
        padding: 0.75rem 2rem 0;
        gap: 0.6rem;
        border-top: 1px solid rgba(201,169,110,0.15);
        margin-top: 0.5rem;
    }

    .nav-container { padding: 0 1.25rem; }
}

@media (min-width: 901px) {
    .nav-auth { display: flex !important; }
}
</style>
@endpush

@push('scripts')
<script>
(function () {
    /* ── Navbar scroll ── */
    const navbar = document.getElementById('mainNavbar');
    const onScroll = () => navbar.classList.toggle('scrolled', window.scrollY > 20);
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    /* ── User dropdown ── */
    const navUserBtn  = document.getElementById('navUserBtn');
    const navDropdown = document.getElementById('navDropdown');

    if (navUserBtn && navDropdown) {
        navUserBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            const open = navDropdown.classList.toggle('open');
            navUserBtn.classList.toggle('open', open);
            navUserBtn.setAttribute('aria-expanded', String(open));
        });

        document.addEventListener('click', () => {
            navDropdown.classList.remove('open');
            navUserBtn.classList.remove('open');
            navUserBtn.setAttribute('aria-expanded', 'false');
        });
    }

    /* ── Hamburger ── */
    const hamburger = document.getElementById('navHamburger');
    const navLinks  = document.getElementById('navLinks');
    const navAuth   = document.querySelector('.nav-auth');

    if (hamburger && navLinks) {
        hamburger.addEventListener('click', () => {
            const open = navLinks.classList.toggle('open');
            hamburger.classList.toggle('open', open);
            hamburger.setAttribute('aria-expanded', String(open));
            if (navAuth) navAuth.classList.toggle('mobile-open', open);
        });
    }

    /* ── Active link highlight ── */
    const currentPath = window.location.pathname;
    document.querySelectorAll('.nav-link').forEach(link => {
        const href = link.getAttribute('href');
        if (href && !href.startsWith('#') && currentPath.startsWith(href) && href !== '/') {
            link.classList.add('active');
        }
    });
})();
</script>
@endpush

@endsection
