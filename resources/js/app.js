/* ══════════════════════════════════════════════
   LANDING PAGE ONLY — guard everything
══════════════════════════════════════════════ */
const isLanding = document.body.classList.contains('landing-page');

if (isLanding) {

/* ══════════════════════════════════════════════
   0. PAGE LOADER  ← dipindah ke DALAM block
══════════════════════════════════════════════ */
window.addEventListener('load', () => {
  setTimeout(() => {
    const loader = document.getElementById('page-loader');
    if (loader) loader.classList.add('hidden');
    try {
      startAnimations();
    } catch (e) {
      console.error('Animation error:', e);
    }
  }, 2000);
});

/* ══════════════════════════════════════════════
   1. CUSTOM CURSOR
══════════════════════════════════════════════ */
const dot  = document.getElementById('cursor-dot');
const ring = document.getElementById('cursor-ring');
let mouseX = 0, mouseY = 0, ringX = 0, ringY = 0;

if (dot && ring) {
  document.addEventListener('mousemove', e => {
    mouseX = e.clientX; mouseY = e.clientY;
    dot.style.left = mouseX + 'px';
    dot.style.top  = mouseY + 'px';
  });

  function animateRing() {
    ringX += (mouseX - ringX) * 0.12;
    ringY += (mouseY - ringY) * 0.12;
    ring.style.left = ringX + 'px';
    ring.style.top  = ringY + 'px';
    requestAnimationFrame(animateRing);
  }
  animateRing();

  document.querySelectorAll('a, button, .template-card, .pricing-card, .why-item, .testi-card').forEach(el => {
    el.addEventListener('mouseenter', () => document.body.classList.add('cursor-hover'));
    el.addEventListener('mouseleave', () => document.body.classList.remove('cursor-hover'));
  });
}

/* ══════════════════════════════════════════════
   2. FLOATING PARTICLES
══════════════════════════════════════════════ */
function initParticles() {
  const canvas = document.getElementById('particles-canvas');
  if (!canvas) return;
  const ctx = canvas.getContext('2d');
  canvas.width  = window.innerWidth;
  canvas.height = window.innerHeight;

  const particles = Array.from({ length: 55 }, () => ({
    x: Math.random() * canvas.width,
    y: Math.random() * canvas.height,
    r: Math.random() * 1.5 + 0.3,
    dx: (Math.random() - 0.5) * 0.4,
    dy: (Math.random() - 0.5) * 0.4,
    alpha: Math.random() * 0.4 + 0.1,
    color: Math.random() > 0.5 ? '201,169,110' : '122,140,110'
  }));

  function drawParticles() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    particles.forEach(p => {
      ctx.beginPath();
      ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
      ctx.fillStyle = `rgba(${p.color},${p.alpha})`;
      ctx.fill();
      p.x += p.dx; p.y += p.dy;
      if (p.x < 0 || p.x > canvas.width)  p.dx *= -1;
      if (p.y < 0 || p.y > canvas.height) p.dy *= -1;
    });

    for (let i = 0; i < particles.length; i++) {
      for (let j = i + 1; j < particles.length; j++) {
        const dist = Math.hypot(particles[i].x - particles[j].x, particles[i].y - particles[j].y);
        if (dist < 110) {
          ctx.beginPath();
          ctx.moveTo(particles[i].x, particles[i].y);
          ctx.lineTo(particles[j].x, particles[j].y);
          ctx.strokeStyle = `rgba(201,169,110,${0.06 * (1 - dist / 110)})`;
          ctx.lineWidth = 0.5;
          ctx.stroke();
        }
      }
    }
    requestAnimationFrame(drawParticles);
  }
  drawParticles();

  window.addEventListener('resize', () => {
    canvas.width  = window.innerWidth;
    canvas.height = window.innerHeight;
  });
}

/* ══════════════════════════════════════════════
   3. SCROLL PROGRESS + NAV + PARALLAX
══════════════════════════════════════════════ */
window.addEventListener('scroll', () => {
  const scrolled    = window.scrollY / (document.body.scrollHeight - window.innerHeight);
  const progressEl  = document.getElementById('scroll-progress');
  if (progressEl) progressEl.style.height = (scrolled * 100) + '%';

  const nav = document.querySelector('nav');
  if (nav) nav.style.boxShadow = window.scrollY > 50 ? '0 4px 30px rgba(44,40,33,0.08)' : 'none';

  const heroLeft  = document.querySelector('.hero-left');
  const heroRight = document.querySelector('.hero-right');
  if (heroLeft && window.scrollY < window.innerHeight) {
    heroLeft.style.transform  = `translateY(${window.scrollY * 0.12}px)`;
    if (heroRight) heroRight.style.transform = `translateY(${window.scrollY * 0.06}px)`;
  }
}, { passive: true });

/* ══════════════════════════════════════════════
   4. SCROLL REVEAL
══════════════════════════════════════════════ */
function initScrollReveal() {
  const opts = { threshold: 0.12, rootMargin: '0px 0px -40px 0px' };
  const obs  = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        const delay = e.target.dataset.delay || 0;
        setTimeout(() => e.target.classList.add('revealed'), Number(delay));
        obs.unobserve(e.target);
      }
    });
  }, opts);

  document.querySelectorAll('.why-item').forEach((el, i)      => { el.classList.add('reveal');        el.dataset.delay = i * 120; });
  document.querySelectorAll('.testi-card').forEach((el, i)     => { el.classList.add('reveal');        el.dataset.delay = i * 150; });
  document.querySelectorAll('.hiw-step').forEach((el, i)       => { el.classList.add('reveal');        el.dataset.delay = i * 130; });
  document.querySelectorAll('.pricing-card').forEach((el, i)   => { el.classList.add('reveal');        el.dataset.delay = i * 150; });
  document.querySelectorAll('.feature-item').forEach((el, i)   => { el.classList.add('reveal');        el.dataset.delay = i * 100; });
  document.querySelectorAll('.template-card').forEach((el, i)  => { el.classList.add('reveal-scale'); el.dataset.delay = i * 80;  });
  document.querySelectorAll('.value-item').forEach((el, i)     => {
    el.classList.add('reveal-left', 'border-trace');
    el.dataset.delay = i * 120;
  });
  document.querySelectorAll('.about-img-block').forEach(el => el.classList.add('reveal-left'));
  document.querySelectorAll('.about-right').forEach(el        => el.classList.add('reveal-right'));
  document.querySelectorAll('.section-title, .section-eyebrow, .section-sub').forEach((el, i) => {
    if (!el.closest('.hero')) { el.classList.add('reveal'); el.dataset.delay = i * 60; }
  });
  document.querySelectorAll('.cta-left').forEach(el  => el.classList.add('reveal-left'));
  document.querySelectorAll('.cta-right').forEach(el => el.classList.add('reveal-right'));

  document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale, .border-trace')
    .forEach(el => obs.observe(el));
}

/* ══════════════════════════════════════════════
   5. SPLIT TEXT ANIMATION
══════════════════════════════════════════════ */
function splitHeroTitle() {
  const title = document.querySelector('.hero-title');
  if (!title) return;

  function wrapTextNode(node, offsetRef) {
    const text = node.textContent;
    const frag = document.createDocumentFragment();
    for (let i = 0; i < text.length; i++) {
      const ch = text[i];
      if (ch === ' ' || ch === '\n') {
        frag.appendChild(document.createTextNode(ch));
      } else {
        const span = document.createElement('span');
        span.className = 'char';
        span.style.transitionDelay = (offsetRef.count * 0.03) + 's';
        span.textContent = ch;
        frag.appendChild(span);
        offsetRef.count++;
      }
    }
    node.parentNode.replaceChild(frag, node);
  }

  const textNodes = [];
  const walker = document.createTreeWalker(title, NodeFilter.SHOW_TEXT);
  let n;
  while ((n = walker.nextNode())) textNodes.push(n);
  const offsetRef = { count: 0 };
  textNodes.forEach(tn => wrapTextNode(tn, offsetRef));

  title.classList.add('split-text');
  setTimeout(() => title.classList.add('revealed'), 400);
}

/* ══════════════════════════════════════════════
   6. STAT COUNTERS
══════════════════════════════════════════════ */
function animateCounters() {
  const counters = [
    { el: document.querySelectorAll('.stat-num')[0], target: 2400, suffix: '+'  },
    { el: document.querySelectorAll('.stat-num')[1], target: 80,   suffix: '+'  },
    { el: document.querySelectorAll('.stat-num')[2], target: 4.9,  suffix: '★', decimals: 1 }
  ];
  counters.forEach(c => {
    if (!c.el) return;
    const duration  = 2000;
    const startTime = performance.now();
    function step(now) {
      const progress = Math.min((now - startTime) / duration, 1);
      const eased    = 1 - Math.pow(1 - progress, 3);
      const val      = c.target * eased;
      c.el.textContent = (c.decimals ? val.toFixed(c.decimals) : Math.floor(val).toLocaleString()) + (c.suffix || '');
      if (progress < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  });
}

/* ══════════════════════════════════════════════
   7. HERO WORD CYCLING
══════════════════════════════════════════════ */
function initWordCycle() {
  const words = ['Dirayakan', 'Dikenang', 'Diabadikan', 'Dicintai'];
  let idx = 0;
  const em = document.querySelector('.hero-title em');
  if (!em) return;
  em.style.transition = 'all 0.4s ease';
  setInterval(() => {
    em.style.opacity   = '0';
    em.style.transform = 'translateY(-10px)';
    setTimeout(() => {
      idx = (idx + 1) % words.length;
      em.textContent     = words[idx];
      em.style.opacity   = '1';
      em.style.transform = 'translateY(0)';
    }, 400);
  }, 3000);
}

/* ══════════════════════════════════════════════
   8. 3D TILT ON TEMPLATE CARDS
══════════════════════════════════════════════ */
function initTiltCards() {
  document.querySelectorAll('.template-card').forEach(card => {
    card.addEventListener('mousemove', e => {
      const rect = card.getBoundingClientRect();
      const x = (e.clientX - rect.left) / rect.width  - 0.5;
      const y = (e.clientY - rect.top)  / rect.height - 0.5;
      card.style.transform  = `perspective(600px) rotateY(${x * 10}deg) rotateX(${-y * 10}deg) translateY(-8px)`;
      card.style.boxShadow  = `${-x * 20}px ${-y * 20}px 40px rgba(44,40,33,0.15)`;
    });
    card.addEventListener('mouseleave', () => {
      card.style.transform = '';
      card.style.boxShadow = '';
    });
  });
}

/* ══════════════════════════════════════════════
   9. MAGNETIC BUTTONS
══════════════════════════════════════════════ */
function initMagnetic() {
  document.querySelectorAll('.btn-primary, .btn-cta-primary, .nav-cta, .carousel-btn').forEach(btn => {
    btn.addEventListener('mousemove', e => {
      const rect = btn.getBoundingClientRect();
      const x = (e.clientX - rect.left - rect.width  / 2) * 0.35;
      const y = (e.clientY - rect.top  - rect.height / 2) * 0.35;
      btn.style.transform = `translate(${x}px, ${y}px)`;
    });
    btn.addEventListener('mouseleave', () => {
      btn.style.transform  = '';
      btn.style.transition = 'transform 0.5s cubic-bezier(0.16,1,0.3,1)';
      setTimeout(() => btn.style.transition = '', 500);
    });
  });
}

/* ══════════════════════════════════════════════
   10. RIPPLE EFFECT
══════════════════════════════════════════════ */
function initRipple() {
  document.querySelectorAll('.btn-primary, .btn-cta-primary, .nav-cta, .pricing-cta, .btn-cta-ghost').forEach(btn => {
    btn.classList.add('ripple-btn');
    btn.addEventListener('click', e => {
      const rect   = btn.getBoundingClientRect();
      const size   = Math.max(rect.width, rect.height) * 2;
      const ripple = document.createElement('span');
      ripple.className  = 'ripple-effect';
      ripple.style.cssText = `width:${size}px;height:${size}px;left:${e.clientX - rect.left - size/2}px;top:${e.clientY - rect.top - size/2}px`;
      btn.appendChild(ripple);
      setTimeout(() => ripple.remove(), 600);
    });
  });
}

/* ══════════════════════════════════════════════
   11. FLOATING PETALS
══════════════════════════════════════════════ */
function initPetals() {
  const chars = ['✦', '❧', '✿', '◆', '✾'];
  for (let i = 0; i < 8; i++) {
    const petal = document.createElement('div');
    petal.className  = 'petal';
    petal.textContent = chars[Math.floor(Math.random() * chars.length)];
    petal.style.cssText = `
      left: ${Math.random() * 100}%;
      color: rgba(201,169,110,${Math.random() * 0.3 + 0.1});
      font-size: ${Math.random() * 0.7 + 0.5}rem;
      animation-duration: ${Math.random() * 10 + 12}s;
      animation-delay: ${Math.random() * 8}s;
    `;
    document.body.appendChild(petal);
  }
}

/* ══════════════════════════════════════════════
   12. CAROUSEL
══════════════════════════════════════════════ */
function initCarousel() {
  const track = document.getElementById('carouselTrack');
  if (!track) return;
  const cards = track.querySelectorAll('.template-card');
  if (!cards.length) return;
  const dots = document.querySelectorAll('.dot');
  let currentSlide  = 0;
  const slidesPerView = window.innerWidth < 900 ? 2 : 4;
  const maxSlide    = Math.ceil(cards.length / slidesPerView) - 1;
  let autoTimer;

  function updateCarousel(animate = true) {
    const cardWidth = cards[0].offsetWidth + 24;
    track.style.transition = animate ? 'transform 0.6s cubic-bezier(0.25,0.46,0.45,0.94)' : 'none';
    track.style.transform  = `translateX(-${currentSlide * slidesPerView * cardWidth}px)`;
    dots.forEach((d, i) => d.classList.toggle('active', i === currentSlide));
  }

  window.goToSlide = idx => { currentSlide = idx; updateCarousel(); resetAuto(); };

  const nextBtn = document.getElementById('nextBtn');
  const prevBtn = document.getElementById('prevBtn');
  if (nextBtn) nextBtn.onclick = () => { currentSlide = currentSlide >= maxSlide ? 0 : currentSlide + 1; updateCarousel(); resetAuto(); };
  if (prevBtn) prevBtn.onclick = () => { currentSlide = currentSlide <= 0 ? maxSlide : currentSlide - 1; updateCarousel(); resetAuto(); };

  function resetAuto() { clearInterval(autoTimer); autoTimer = setInterval(auto, 4000); }
  function auto()      { currentSlide = currentSlide >= maxSlide ? 0 : currentSlide + 1; updateCarousel(); }
  autoTimer = setInterval(auto, 4000);

  let startX;
  track.addEventListener('touchstart', e => { startX = e.touches[0].clientX; }, { passive: true });
  track.addEventListener('touchend', e => {
    const diff = startX - e.changedTouches[0].clientX;
    if (Math.abs(diff) > 50) {
      currentSlide = diff > 0 ? Math.min(currentSlide + 1, maxSlide) : Math.max(currentSlide - 1, 0);
      updateCarousel(); resetAuto();
    }
  });
}

/* ══════════════════════════════════════════════
   13. PRICING CARD HOVER GLOW
══════════════════════════════════════════════ */
function initPricingGlow() {
  document.querySelectorAll('.pricing-card').forEach(card => {
    card.addEventListener('mousemove', e => {
      const rect = card.getBoundingClientRect();
      const x = ((e.clientX - rect.left) / rect.width  * 100).toFixed(1);
      const y = ((e.clientY - rect.top)  / rect.height * 100).toFixed(1);
      card.style.background = `radial-gradient(circle at ${x}% ${y}%, rgba(201,169,110,0.06) 0%, white 60%)`;
    });
    card.addEventListener('mouseleave', () => card.style.background = '');
  });
}

/* ══════════════════════════════════════════════
   14. NAV LINK UNDERLINE
══════════════════════════════════════════════ */
function initNavLinks() {
  document.querySelectorAll('.nav-links a').forEach(a => {
    a.style.position    = 'relative';
    a.style.paddingBottom = '2px';
    const line = document.createElement('span');
    line.style.cssText = 'position:absolute;bottom:0;left:0;width:0;height:1px;background:var(--gold);transition:width 0.3s ease';
    a.appendChild(line);
    a.addEventListener('mouseenter', () => line.style.width = '100%');
    a.addEventListener('mouseleave', () => line.style.width = '0');
  });
}

/* ══════════════════════════════════════════════
   15. SECTION EYEBROW REVEAL
══════════════════════════════════════════════ */
function initLineDraws() {
  document.querySelectorAll('.section-eyebrow').forEach(el => {
    if (!el.classList.contains('hero-eyebrow')) el.classList.add('reveal');
  });
}

/* ══════════════════════════════════════════════
   INIT ALL  ← dipanggil dari window.load di atas
══════════════════════════════════════════════ */
function startAnimations() {
  initParticles();
  splitHeroTitle();
  initScrollReveal();
  initTiltCards();
  initMagnetic();
  initRipple();
  initPetals();
  initCarousel();
  initPricingGlow();
  initNavLinks();
  initLineDraws();
  initWordCycle();
  setTimeout(animateCounters, 500);
}

} // end isLanding guard