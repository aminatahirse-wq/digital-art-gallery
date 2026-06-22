/**
 * CanvasArt Gallery — Main JavaScript
 * assets/js/main.js
 */

/* ── Page Loader ─────────────────────────────────────────────── */
window.addEventListener('load', () => {
  const loader = document.getElementById('page-loader');
  if (loader) {
    loader.classList.add('hidden');
    setTimeout(() => loader.remove(), 600);
  }
});

/* ── Sticky Navbar (transparent → solid on scroll) ──────────── */
const navbar = document.querySelector('.navbar');
if (navbar && navbar.classList.contains('transparent')) {
  window.addEventListener('scroll', () => {
    if (window.scrollY > 60) {
      navbar.classList.add('scrolled');
    } else {
      navbar.classList.remove('scrolled');
    }
  });
}

/* ── Mobile Nav Toggle ───────────────────────────────────────── */
const navToggle = document.querySelector('.nav-toggle');
const navLinks  = document.querySelector('.nav-links');
if (navToggle && navLinks) {
  navToggle.addEventListener('click', () => {
    navToggle.classList.toggle('open');
    navLinks.classList.toggle('open');
  });
  // Close menu when a link is clicked
  navLinks.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', () => {
      navToggle.classList.remove('open');
      navLinks.classList.remove('open');
    });
  });
}

/* ── Active Nav Link Highlight ───────────────────────────────── */
const currentPage = window.location.pathname.split('/').pop() || 'index.php';
document.querySelectorAll('.nav-links a').forEach(link => {
  const href = link.getAttribute('href').split('/').pop();
  if (href === currentPage) link.classList.add('active');
});

/* ── Scroll-triggered Fade-In ────────────────────────────────── */
const fadeEls = document.querySelectorAll('.fade-in');
if (fadeEls.length) {
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12 });
  fadeEls.forEach(el => observer.observe(el));
}

/* ── Gallery Search & Filter (client-side debounce) ─────────── */
const searchInput = document.getElementById('gallery-search');
if (searchInput) {
  let debounceTimer;
  searchInput.addEventListener('input', () => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
      const form = searchInput.closest('form');
      if (form) form.submit();
    }, 600);
  });
}

/* ── Category Filter Tabs ────────────────────────────────────── */
document.querySelectorAll('.filter-tab[data-cat]').forEach(tab => {
  tab.addEventListener('click', () => {
    // Update hidden input and submit form
    const form = tab.closest('form') || document.getElementById('gallery-form');
    if (form) {
      const catInput = form.querySelector('[name="category"]');
      if (catInput) catInput.value = tab.dataset.cat;
      const pageInput = form.querySelector('[name="page"]');
      if (pageInput) pageInput.value = 1;
      form.submit();
    }
  });
});

/* ── Contact Form — Client-side validation ───────────────────── */
const contactForm = document.getElementById('contact-form');
if (contactForm) {
  contactForm.addEventListener('submit', function (e) {
    const name    = document.getElementById('contact-name')?.value.trim();
    const email   = document.getElementById('contact-email')?.value.trim();
    const message = document.getElementById('contact-message')?.value.trim();
    const emailRx = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    let errors = [];
    if (!name)           errors.push('Name is required.');
    if (!emailRx.test(email)) errors.push('A valid email address is required.');
    if (!message)        errors.push('Message cannot be empty.');

    if (errors.length) {
      e.preventDefault();
      showFormErrors(errors);
    }
  });
}

function showFormErrors(errors) {
  let existing = document.querySelector('.form-errors');
  if (existing) existing.remove();

  const div = document.createElement('div');
  div.className = 'alert alert-error form-errors';
  div.innerHTML = errors.map(e => `<div>• ${e}</div>`).join('');
  contactForm.prepend(div);
  div.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

/* ── Smooth scroll to anchor ─────────────────────────────────── */
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function(e) {
    const target = document.querySelector(this.getAttribute('href'));
    if (target) {
      e.preventDefault();
      target.scrollIntoView({ behavior: 'smooth' });
    }
  });
});

/* ── Auto-dismiss flash alerts ───────────────────────────────── */
const flash = document.querySelector('.flash-alert');
if (flash) {
  setTimeout(() => {
    flash.style.transition = 'opacity .5s';
    flash.style.opacity = '0';
    setTimeout(() => flash.remove(), 500);
  }, 4500);
}