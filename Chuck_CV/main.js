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
   ENQUIRY FORM — client-side validation & AJAX submit
══════════════════════════════════════════════════ */
(function () {
  const form      = document.getElementById('contactForm');
  const submitBtn = document.getElementById('submitBtn');
  const submitTxt = submitBtn?.querySelector('.submit-text');
  const submitLdr = submitBtn?.querySelector('.submit-loading');
  const feedback  = document.getElementById('formFeedback');
  const formBody  = document.getElementById('formBody');
  const fbIcon    = document.getElementById('fbIcon');
  const fbMsg     = document.getElementById('fbMsg');
  const fbReset   = document.getElementById('fbReset');
  const textarea  = document.getElementById('cf-message');
  const charCount = document.getElementById('charCount');
  const charWrap  = charCount?.closest('.char-counter');

  if (!form) return;

  /* ── CHAR COUNTER ──────────────────────────────── */
  textarea?.addEventListener('input', () => {
    const len = textarea.value.length;
    charCount.textContent = len;
    charWrap.classList.toggle('near',  len > 1600 && len <= 1900);
    charWrap.classList.toggle('limit', len > 1900);
  });

  /* ── LIVE VALIDATION HELPERS ───────────────────── */
  function setError(inputId, errId, message) {
    const inp = document.getElementById(inputId);
    const err = document.getElementById(errId);
    if (!inp || !err) return;
    inp.classList.add('error');
    inp.classList.remove('valid');
    err.textContent = message;
    err.classList.add('show');
    triggerHaptic('light');
  }

  function setValid(inputId, errId) {
    const inp = document.getElementById(inputId);
    const err = document.getElementById(errId);
    if (!inp || !err) return;
    inp.classList.remove('error');
    inp.classList.add('valid');
    err.textContent = '';
    err.classList.remove('show');
  }

  function clearState(inputId, errId) {
    const inp = document.getElementById(inputId);
    const err = document.getElementById(errId);
    inp?.classList.remove('error', 'valid');
    if (err) { err.textContent = ''; err.classList.remove('show'); }
  }

  /* Validate a single field, return bool */
  function validateField(id) {
    const el = document.getElementById(id);
    if (!el) return true;
    const v = el.value.trim();

    if (id === 'cf-name') {
      if (v.length < 2) { setError(id, 'err-name', 'Please enter your name.'); return false; }
      setValid(id, 'err-name'); return true;
    }
    if (id === 'cf-email') {
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) { setError(id, 'err-email', 'Enter a valid email address.'); return false; }
      setValid(id, 'err-email'); return true;
    }
    if (id === 'cf-subject') {
      if (v.length < 3) { setError(id, 'err-subject', 'Subject is too short.'); return false; }
      setValid(id, 'err-subject'); return true;
    }
    if (id === 'cf-message') {
      if (v.length < 10) { setError(id, 'err-message', 'Please write a bit more (min 10 characters).'); return false; }
      setValid(id, 'err-message'); return true;
    }
    return true;
  }

  /* Blur-time validation */
  ['cf-name','cf-email','cf-subject','cf-message'].forEach(id => {
    document.getElementById(id)?.addEventListener('blur', () => validateField(id));
    document.getElementById(id)?.addEventListener('input', () => {
      const el = document.getElementById(id);
      if (el.classList.contains('error')) validateField(id);
    });
  });

  /* ── SUBMIT ─────────────────────────────────────── */
  form.addEventListener('submit', async (e) => {
    e.preventDefault();

    // Validate all
    const fields = ['cf-name','cf-email','cf-subject','cf-message'];
    const allOk  = fields.map(id => validateField(id)).every(Boolean);
    if (!allOk) {
      triggerHaptic('medium');
      // Scroll to first error
      const firstErr = form.querySelector('.form-input.error');
      firstErr?.scrollIntoView({ behavior: 'smooth', block: 'center' });
      return;
    }

    // Loading state
    submitBtn.disabled = true;
    submitTxt.hidden   = true;
    submitLdr.hidden   = false;
    triggerHaptic('medium');

    try {
      const data = new FormData(form);
      const res  = await fetch('mailer/send.php', {
        method: 'POST',
        body:   data,
      });
      const json = await res.json();

      showFeedback(json.success, json.message || (json.success
        ? "Message sent! I'll roar back at you soon. 🦕"
        : 'Something went wrong. Please try again.'));

    } catch (err) {
      showFeedback(false, 'Network error. Check your connection and try again.');
    } finally {
      submitBtn.disabled = false;
      submitTxt.hidden   = false;
      submitLdr.hidden   = true;
    }
  });

  /* ── FEEDBACK UI ────────────────────────────────── */
  function showFeedback(success, message) {
    fbIcon.textContent = success ? '🦕' : '😵';
    fbMsg.textContent  = message;
    fbReset.hidden     = !success; // Only show "send another" on success

    // Swap visibility
    formBody.hidden  = true;
    feedback.hidden  = false;

    triggerHaptic(success ? 'success' : 'heavy');

    // Scroll form into view
    feedback.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }

  /* Reset back to the form */
  fbReset?.addEventListener('click', () => {
    form.reset();
    ['cf-name','cf-email','cf-subject','cf-message'].forEach(id => {
      clearState(id, 'err-' + id.replace('cf-', ''));
    });
    if (charCount) charCount.textContent = '0';
    charWrap?.classList.remove('near','limit');
    formBody.hidden = false;
    feedback.hidden = true;
    triggerHaptic('light');
    form.querySelector('.form-input')?.focus();
  });

})();