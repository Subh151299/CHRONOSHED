/**
 * TTG System — Landing Page Interactions
 * Developed by Divyank Sharma
 */

document.addEventListener('DOMContentLoaded', () => {
  initNavbar();
  initDynamicDate();
  initScrollReveal();
  initMobileMenu();
  initSmoothScroll();
  initTimetableHighlight();
  initCountUp();
});

/* ---------- STICKY NAVBAR ---------- */
function initNavbar() {
  const navbar = document.querySelector('.ttg-navbar');
  if (!navbar) return;

  const onScroll = () => {
    navbar.classList.toggle('scrolled', window.scrollY > 40);
  };

  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
}

/* ---------- DYNAMIC DATE ---------- */
function initDynamicDate() {
  const dateEl = document.getElementById('ttg-hero-date');
  if (!dateEl) return;

  const now = new Date();
  const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
  dateEl.textContent = now.toLocaleDateString('en-US', options);
}

/* ---------- SCROLL REVEAL ---------- */
function initScrollReveal() {
  const reveals = document.querySelectorAll('.ttg-reveal');
  if (reveals.length === 0) return;

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
  );

  reveals.forEach((el) => observer.observe(el));
}

/* ---------- MOBILE MENU ---------- */
function initMobileMenu() {
  const toggle = document.querySelector('.ttg-navbar__toggle');
  const menu = document.querySelector('.ttg-navbar__links');
  if (!toggle || !menu) return;

  toggle.addEventListener('click', () => {
    toggle.classList.toggle('active');
    menu.classList.toggle('open');
    document.body.style.overflow = menu.classList.contains('open') ? 'hidden' : '';
  });

  // Close on link click
  menu.querySelectorAll('.ttg-navbar__link').forEach((link) => {
    link.addEventListener('click', () => {
      toggle.classList.remove('active');
      menu.classList.remove('open');
      document.body.style.overflow = '';
    });
  });

  // Close on outside click
  document.addEventListener('click', (e) => {
    if (!menu.contains(e.target) && !toggle.contains(e.target) && menu.classList.contains('open')) {
      toggle.classList.remove('active');
      menu.classList.remove('open');
      document.body.style.overflow = '';
    }
  });
}

/* ---------- SMOOTH SCROLL ---------- */
function initSmoothScroll() {
  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener('click', (e) => {
      const target = document.querySelector(anchor.getAttribute('href'));
      if (target) {
        e.preventDefault();
        const offset = 80;
        const pos = target.getBoundingClientRect().top + window.scrollY - offset;
        window.scrollTo({ top: pos, behavior: 'smooth' });
      }
    });
  });
}

/* ---------- TIMETABLE TODAY HIGHLIGHT ---------- */
function initTimetableHighlight() {
  const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
  const today = days[new Date().getDay()];

  // Highlight today column headers
  document.querySelectorAll('.ttg-preview__table th[data-day]').forEach((th) => {
    if (th.dataset.day === today) {
      th.classList.add('is-today');
      th.innerHTML += ' <span style="font-size:0.7em;opacity:0.7;">(Today)</span>';
    }
  });

  // Highlight today column cells
  document.querySelectorAll('.ttg-tt-cell[data-day]').forEach((cell) => {
    if (cell.dataset.day === today) {
      cell.classList.add('is-today-col');
    }
  });
}

/* ---------- COUNT-UP ANIMATION ---------- */
function initCountUp() {
  const stats = document.querySelectorAll('[data-count]');
  if (stats.length === 0) return;

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          const el = entry.target;
          const target = parseInt(el.dataset.count, 10);
          const suffix = el.dataset.suffix || '';
          animateCount(el, 0, target, 1500, suffix);
          observer.unobserve(el);
        }
      });
    },
    { threshold: 0.5 }
  );

  stats.forEach((el) => observer.observe(el));
}

function animateCount(el, start, end, duration, suffix) {
  const startTime = performance.now();

  function update(currentTime) {
    const elapsed = currentTime - startTime;
    const progress = Math.min(elapsed / duration, 1);
    const eased = 1 - Math.pow(1 - progress, 3); // ease-out cubic
    const current = Math.floor(start + (end - start) * eased);
    el.textContent = current + suffix;

    if (progress < 1) {
      requestAnimationFrame(update);
    }
  }

  requestAnimationFrame(update);
}
