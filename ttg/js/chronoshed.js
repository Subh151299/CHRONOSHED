/**
 * CHRONOSHED — Premium Interaction Layer
 * Handling intersection observers, scroll physics, and SVG drawing.
 */

document.addEventListener('DOMContentLoaded', () => {
  initNavbar();
  initReveal();
  initHowSVG();
  initMobileMenu();
});

/* ==========================================================================
   NAVBAR PHYSICS (Glass frosting on scroll)
   ========================================================================== */
function initNavbar() {
  const nav = document.getElementById('c-nav');
  if (!nav) return;

  const onScroll = () => {
    // If scrolled down more than 20px, compact and frost the navbar
    if (window.scrollY > 20) {
      nav.classList.add('is-scrolled');
    } else {
      nav.classList.remove('is-scrolled');
    }
  };

  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll(); // Fire on load
}

/* ==========================================================================
   STAGGERED REVEALS (Intersection Observer)
   ========================================================================== */
function initReveal() {
  const reveals = document.querySelectorAll('.reveal-up');
  if (!reveals.length) return;

  const revealOptions = {
    root: null,
    rootMargin: '0px 0px -100px 0px', // Trigger slightly before it enters
    threshold: 0.1
  };

  const revealObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target); // Only animate once
      }
    });
  }, revealOptions);

  reveals.forEach(el => revealObserver.observe(el));
}

/* ==========================================================================
   HOW IT WORKS — SVG DRAWING ON SCROLL
   ========================================================================== */
function initHowSVG() {
  const svgLine = document.querySelector('.how-svg line');
  const howSection = document.getElementById('how-section');
  const steps = document.querySelectorAll('.how-step');
  
  if (!svgLine || !howSection || !steps.length) return;

  // Calculate actual length of the SVG line to properly set dasharray
  const pathLength = svgLine.getTotalLength();
  
  // Set initial stroke states
  svgLine.style.strokeDasharray = pathLength + ' ' + pathLength;
  svgLine.style.strokeDashoffset = pathLength;
  svgLine.getBoundingClientRect(); // Trigger layout to apply styles

  const onScroll = () => {
    // Calculate scroll percentage specifically through the 'how' section
    const rect = howSection.getBoundingClientRect();
    
    // We want the line to start drawing when the top of the section hits the middle of the viewport
    const startTrigger = window.innerHeight * 0.5;
    const endTrigger = window.innerHeight * 0.2;
    
    // Total scrollable distance for the line effect
    const totalDist = rect.height;
    
    // How far we have scrolled into the section (relative to middle of screen)
    let scrolledInto = (startTrigger - rect.top);
    
    if (scrolledInto < 0) scrolledInto = 0;
    if (scrolledInto > totalDist) scrolledInto = totalDist;

    // Calculate percentage (0 to 1)
    let percentage = scrolledInto / totalDist;
    
    // Ensure smooth bound limits
    if (percentage < 0) percentage = 0;
    if (percentage > 1) percentage = 1;

    // Draw line
    const drawLength = pathLength * percentage;
    svgLine.style.strokeDashoffset = Math.max(0, pathLength - drawLength);

    // Activate individual step nodes as line crosses them
    steps.forEach((step, index) => {
      const stepRect = step.getBoundingClientRect();
      // If the node (center) passes above the midway point of viewport, activate it
      if (stepRect.top < window.innerHeight * 0.6) {
        step.classList.add('is-active');
      } else {
        step.classList.remove('is-active');
      }
    });
  };

  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll(); // Init
}

/* ==========================================================================
   MOBILE MENU TOGGLE
   ========================================================================== */
function initMobileMenu() {
  const toggle = document.getElementById('nav-toggle');
  const links = document.getElementById('nav-links');

  if (!toggle || !links) return;

  toggle.addEventListener('click', () => {
    toggle.classList.toggle('is-active');
    links.classList.toggle('is-open');
  });

  // Close on click outside
  document.addEventListener('click', (e) => {
    if (!toggle.contains(e.target) && !links.contains(e.target)) {
      toggle.classList.remove('is-active');
      links.classList.remove('is-open');
    }
  });
}
