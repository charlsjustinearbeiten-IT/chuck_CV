/* ═══════════════════════════════════════════════
   CHARLS JUSTINE ANCHETA — PORTFOLIO MAIN JS
   Dino interactions, haptics, animations
   ═══════════════════════════════════════════════ */

(function () {
  'use strict';

  /* ──────────────── ROAR OVERLAY ──────────────── */
  const overlay   = document.getElementById('roar-overlay');
  const audio     = document.getElementById('roar-audio');
  const body      = document.body;

  function dismissOverlay() {
    // Try to play roar audio
    if (audio) {
      audio.volume = 0.75;
      audio.currentTime = 0;
      audio.play().catch(() => { /* autoplay blocked — that's fine */ });
    }

    // Haptic feedback on supported devices
    triggerHaptic('heavy');

    // Fade out overlay
    overlay.classList.add('hidden');

    // Lock/unlock scroll
    body.style.overflow = '';

    // Kick off entry animations for hero
    document.querySelectorAll('.name-chunk').forEach((el, i) => {
      el.style.animationDelay = (0.05 * i) + 's';
    });
  }

  if (overlay) {
    // Block scroll while overlay is up
    body.style.overflow = 'hidden';

    overlay.addEventListener('click',    dismissOverlay, { once: true });
    overlay.addEventListener('touchend', dismissOverlay, { once: true });

    // Also dismiss on keypress (accessibility)
    window.addEventListener('keydown', function handler(e) {
      if (e.key === 'Enter' || e.key === ' ' || e.key === 'Escape') {
        dismissOverlay();
        window.removeEventListener('keydown', handler);
      }
    });
  }

  /* ──────────────── HAPTIC HELPER ──────────────── */
  function triggerHaptic(style) {
    if (!navigator.vibrate) return;
    const patterns = {
      light:  [10],
      medium: [20],
      heavy:  [30],
      dino:   [20, 30, 20, 30, 60],  // T-rex stomp pattern
      success:[15, 10, 40],
    };
    navigator.vibrate(patterns[style] || patterns.medium);
  }

  /* ──────────────── HAPTIC BUTTONS ──────────────── */
  document.querySelectorAll('[data-haptic]').forEach(el => {
    el.addEventListener('pointerdown', () => {
      triggerHaptic('medium');
      el.classList.add('rippling');
      setTimeout(() => el.classList.remove('rippling'), 600);
    });
  });

  /* ──────────────── NAVBAR ──────────────── */
  const navbar    = document.getElementById('navbar');
  const burger    = document.getElementById('navBurger');
  const navLinks  = document.getElementById('navLinks');
  const allLinks  = document.querySelectorAll('.nav-link');

  // Scroll class
  let lastScroll = 0;
  window.addEventListener('scroll', () => {
    const y = window.scrollY;
    if (y > 40) {
      navbar.classList.add('scrolled');
    } else {
      navbar.classList.remove('scrolled');
    }
    lastScroll = y;
  }, { passive: true });

  // Burger toggle
  if (burger) {
    burger.addEventListener('click', () => {
      const open = burger.classList.toggle('open');
      navLinks.classList.toggle('open', open);
      triggerHaptic('light');
      burger.setAttribute('aria-expanded', open);
    });
  }

  // Close mobile menu on link click
  allLinks.forEach(link => {
    link.addEventListener('click', () => {
      burger.classList.remove('open');
      navLinks.classList.remove('open');
    });
  });

  // Active link on scroll
  const sections = document.querySelectorAll('section[id]');
  const navObserver = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        allLinks.forEach(a => {
          a.classList.toggle('active', a.getAttribute('href') === '#' + entry.target.id);
        });
      }
    });
  }, { threshold: 0.35 });

  sections.forEach(s => navObserver.observe(s));

  /* ──────────────── REVEAL ON SCROLL ──────────────── */
  const revealObserver = new IntersectionObserver(entries => {
    entries.forEach((entry, i) => {
      if (entry.isIntersecting) {
        // Stagger siblings
        const siblings = entry.target.parentElement
          ? [...entry.target.parentElement.children].filter(c => c.classList.contains('reveal'))
          : [];
        const idx = siblings.indexOf(entry.target);
        entry.target.style.transitionDelay = (idx * 0.08) + 's';
        entry.target.classList.add('visible');
        revealObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

  document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

  /* ──────────────── SKILL BAR ANIMATION ──────────────── */
  const skillObserver = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.querySelectorAll('.skill-bar-fill').forEach((bar, i) => {
          const level = bar.dataset.level || 0;
          setTimeout(() => {
            bar.style.width = level + '%';
          }, i * 120);
        });
        skillObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.2 });

  document.querySelectorAll('.skill-card').forEach(card => skillObserver.observe(card));

  /* ──────────────── SPRITE INTERACTION ──────────────── */
  const sprite = document.getElementById('heroSprite');
  if (sprite) {
    sprite.addEventListener('click', () => {
      triggerHaptic('dino');
      sprite.style.transition = 'transform 0.15s ease, filter 0.3s ease';
      sprite.style.transform  = 'scale(1.12) rotate(8deg)';
      sprite.style.filter     = 'drop-shadow(0 0 30px rgba(232,184,75,0.9)) brightness(1.1)';

      // Play roar again on click
      if (audio) {
        audio.currentTime = 0;
        audio.volume = 0.4;
        audio.play().catch(() => {});
      }

      showPopRoar(sprite);

      setTimeout(() => {
        sprite.style.transform = '';
        sprite.style.filter    = '';
      }, 500);
    });

    // Subtle tilt on mouse move (desktop)
    sprite.closest('.hero-sprite-wrap')?.addEventListener('mousemove', e => {
      const rect = sprite.getBoundingClientRect();
      const cx   = rect.left + rect.width / 2;
      const cy   = rect.top  + rect.height / 2;
      const rx   = ((e.clientY - cy) / rect.height) * 10;
      const ry   = ((e.clientX - cx) / rect.width)  * -10;
      sprite.style.transform = `perspective(600px) rotateX(${rx}deg) rotateY(${ry}deg) translateY(-8px)`;
    });
    sprite.closest('.hero-sprite-wrap')?.addEventListener('mouseleave', () => {
      sprite.style.transform = '';
    });
  }

  /* ──────────────── POP "RAWR!" ON SPRITE CLICK ──────────────── */
  function showPopRoar(anchor) {
    const pop = document.createElement('div');
    pop.textContent = 'RAWR! 🦕';
    pop.style.cssText = `
      position:fixed;
      pointer-events:none;
      z-index:9000;
      font-family:'Bebas Neue',cursive;
      font-size:clamp(2rem,6vw,3.5rem);
      color:#E8B84B;
      text-shadow:3px 3px 0 #1A0A00, 0 0 20px rgba(232,184,75,0.8);
      opacity:1;
      transform:scale(0.5) translateY(0);
      transition:transform 0.35s cubic-bezier(0.34,1.56,0.64,1), opacity 0.4s ease;
      will-change:transform,opacity;
    `;

    const rect = anchor.getBoundingClientRect();
    pop.style.left = (rect.left + rect.width / 2 - 60) + 'px';
    pop.style.top  = (rect.top - 20) + 'px';
    document.body.appendChild(pop);

    requestAnimationFrame(() => {
      pop.style.transform = 'scale(1) translateY(-30px)';
    });

    setTimeout(() => {
      pop.style.opacity   = '0';
      pop.style.transform = 'scale(0.8) translateY(-60px)';
    }, 700);

    setTimeout(() => pop.remove(), 1200);
  }

  /* ──────────────── FOOTER / CERT CARD HAPTICS ──────────────── */
  document.querySelectorAll('.cert-card, .work-card, .project-card, .stat-chip').forEach(card => {
    card.addEventListener('pointerenter', () => triggerHaptic('light'));
  });

  /* ──────────────── PARALLAX BG DINOS ──────────────── */
  window.addEventListener('scroll', () => {
    const y = window.scrollY;
    document.querySelectorAll('.bg-dino').forEach((el, i) => {
      const speed = 0.05 + (i % 4) * 0.02;
      el.style.transform = `translateY(${y * speed}px)`;
    });
  }, { passive: true });

  /* ──────────────── TIMELINE DOT CLICK ──────────────── */
  document.querySelectorAll('.timeline-dot').forEach(dot => {
    dot.addEventListener('click', () => {
      triggerHaptic('dino');
    });
  });

  /* ──────────────── DINO EASTER EGG: Konami code ──────────────── */
  const KONAMI = ['ArrowUp','ArrowUp','ArrowDown','ArrowDown',
                  'ArrowLeft','ArrowRight','ArrowLeft','ArrowRight','b','a'];
  let konamiIdx = 0;
  window.addEventListener('keydown', e => {
    if (e.key === KONAMI[konamiIdx]) {
      konamiIdx++;
      if (konamiIdx === KONAMI.length) {
        konamiIdx = 0;
        triggerHaptic('dino');
        activateDinoRain();
      }
    } else {
      konamiIdx = 0;
    }
  });

  function activateDinoRain() {
    const emojis = ['🦕','🦖','🦴','🌿','🥚','🦶'];
    for (let i = 0; i < 30; i++) {
      const el = document.createElement('span');
      el.textContent = emojis[Math.floor(Math.random() * emojis.length)];
      el.style.cssText = `
        position:fixed;
        top:-40px;
        left:${Math.random() * 100}vw;
        font-size:${1 + Math.random() * 2}rem;
        z-index:9500;
        pointer-events:none;
        animation:dinoFall ${1.5 + Math.random() * 2}s ${Math.random() * 1.5}s linear forwards;
      `;
      document.body.appendChild(el);
      el.addEventListener('animationend', () => el.remove());
    }

    // Inject keyframe if not already present
    if (!document.getElementById('dinoFallKF')) {
      const s = document.createElement('style');
      s.id = 'dinoFallKF';
      s.textContent = `
        @keyframes dinoFall {
          to { transform: translateY(110vh) rotate(360deg); opacity: 0; }
        }
      `;
      document.head.appendChild(s);
    }
  }

  /* ──────────────── SMOOTH ANCHOR LINKS ──────────────── */
  document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
      const target = document.querySelector(a.getAttribute('href'));
      if (!target) return;
      e.preventDefault();
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });

  /* ──────────────── CONTACT CARD COPY ──────────────── */
  document.querySelectorAll('.contact-card').forEach(card => {
    const val = card.querySelector('.contact-value');
    if (!val) return;
    card.setAttribute('title', 'Click to copy: ' + val.textContent);
    card.addEventListener('click', e => {
      // Only copy if it's not an <a> tag (phone/email are handled by href)
      if (card.tagName === 'A') return;
      navigator.clipboard?.writeText(val.textContent).then(() => {
        const orig = val.textContent;
        val.textContent = '✓ Copied!';
        triggerHaptic('success');
        setTimeout(() => (val.textContent = orig), 1500);
      });
    });
  });

})();

/* ══════════════════════════════════════════════════
   ENQUIRY FORM — validation, haptics & AJAX submit
══════════════════════════════════════════════════ */
(function () {
  const form      = document.getElementById('contactForm');
  if (!form) return;

  const submitBtn  = document.getElementById('submitBtn');
  const csIdle     = submitBtn?.querySelector('.cs-idle');
  const csBusy     = submitBtn?.querySelector('.cs-busy');
  const feedback   = document.getElementById('formFeedback');
  const formBody   = document.getElementById('formBody');
  const fbIcon     = document.getElementById('fbIcon');
  const fbMsg      = document.getElementById('fbMsg');
  const fbReset    = document.getElementById('fbReset');
  const textarea   = document.getElementById('cf-message');
  const charCount  = document.getElementById('charCount');

  const FIELDS = ['cf-name', 'cf-email', 'cf-subject', 'cf-message'];

  /* ── helpers: state on field wrapper ─────────────── */
  function fieldEl(inputId) {
    return document.getElementById(inputId)?.closest('.cf-field');
  }
  function markErr(inputId, msg) {
    const wrap = fieldEl(inputId);
    const err  = document.getElementById('err-' + inputId.replace('cf-', ''));
    if (!wrap || !err) return;
    wrap.classList.add('is-err');
    wrap.classList.remove('is-ok');
    err.textContent = msg;
    triggerHaptic('light');
  }
  function markOk(inputId) {
    const wrap = fieldEl(inputId);
    const err  = document.getElementById('err-' + inputId.replace('cf-', ''));
    if (!wrap) return;
    wrap.classList.remove('is-err');
    wrap.classList.add('is-ok');
    if (err) err.textContent = '';
  }
  function clearField(inputId) {
    const wrap = fieldEl(inputId);
    wrap?.classList.remove('is-err', 'is-ok');
  }

  /* ── single-field validation ─────────────────────── */
  function validate(id) {
    const el = document.getElementById(id);
    if (!el) return true;
    const v = el.value.trim();
    if (id === 'cf-name')    { if (v.length < 2)  { markErr(id, 'Name is required.'); return false; } }
    if (id === 'cf-email')   { if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) { markErr(id, 'Enter a valid email.'); return false; } }
    if (id === 'cf-subject') { if (v.length < 3)  { markErr(id, 'Subject is too short.'); return false; } }
    if (id === 'cf-message') { if (v.length < 10) { markErr(id, 'Too short — say a bit more.'); return false; } }
    markOk(id);
    return true;
  }

  /* ── char counter ────────────────────────────────── */
  textarea?.addEventListener('input', () => {
    const len = textarea.value.length;
    charCount.textContent = len + ' / 2000';
    charCount.classList.toggle('near',  len > 1600 && len <= 1900);
    charCount.classList.toggle('limit', len > 1900);
    if (fieldEl('cf-message')?.classList.contains('is-err')) validate('cf-message');
  });

  /* ── live validation on blur / re-type after error ── */
  FIELDS.forEach(id => {
    const el = document.getElementById(id);
    if (!el) return;
    el.addEventListener('blur',  () => validate(id));
    el.addEventListener('input', () => {
      if (fieldEl(id)?.classList.contains('is-err')) validate(id);
    });
  });

  /* ── qc-card positional ripple haptic ─────────────── */
  document.querySelectorAll('.qc-card[data-haptic]').forEach(card => {
    card.addEventListener('pointerdown', e => {
      const r    = card.getBoundingClientRect();
      const rx   = ((e.clientX - r.left) / r.width  * 100).toFixed(1) + '%';
      const ry   = ((e.clientY - r.top)  / r.height * 100).toFixed(1) + '%';
      card.style.setProperty('--rx', rx);
      card.style.setProperty('--ry', ry);
      card.classList.add('rippling');
      triggerHaptic('medium');
      setTimeout(() => card.classList.remove('rippling'), 500);
    });
  });

  /* ── submit ──────────────────────────────────────── */
  form.addEventListener('submit', async e => {
    e.preventDefault();

    const allOk = FIELDS.map(validate).every(Boolean);
    if (!allOk) {
      triggerHaptic('medium');
      form.querySelector('.cf-field.is-err .cf-input')
        ?.scrollIntoView({ behavior: 'smooth', block: 'center' });
      return;
    }

    // Loading
    submitBtn.disabled = true;
    if (csIdle) csIdle.hidden = true;
    if (csBusy) csBusy.hidden = false;
    triggerHaptic('medium');

    try {
      const res  = await fetch('mailer/send.php', { method: 'POST', body: new FormData(form) });
      const json = await res.json();
      showFeedback(json.success, json.message || (json.success
        ? "Message sent! I'll roar back soon. 🦕"
        : 'Something went wrong. Try emailing directly.'));
    } catch {
      showFeedback(false, 'Network error. Check your connection.');
    } finally {
      submitBtn.disabled = false;
      if (csIdle) csIdle.hidden = false;
      if (csBusy) csBusy.hidden = true;
    }
  });

  /* ── feedback screen ─────────────────────────────── */
  function showFeedback(ok, msg) {
    fbIcon.textContent = ok ? '🦕' : '😵';
    fbMsg.textContent  = msg;
    if (fbReset) fbReset.hidden = !ok;
    formBody.hidden  = true;
    feedback.hidden  = false;
    triggerHaptic(ok ? 'success' : 'heavy');
    feedback.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }

  fbReset?.addEventListener('click', () => {
    form.reset();
    FIELDS.forEach(clearField);
    if (charCount) charCount.textContent = '0 / 2000';
    charCount?.classList.remove('near', 'limit');
    feedback.hidden = true;
    formBody.hidden = false;
    triggerHaptic('light');
    document.getElementById('cf-name')?.focus();
  });

})();