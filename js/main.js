/* ============================================================
   Gary S. Qualls, Attorney at Law — main.js
   ============================================================ */

(function () {
  'use strict';

  /* ── Nav scroll state ─────────────────────────────────── */
  const nav = document.querySelector('.nav');

  function onScroll() {
    if (window.scrollY > 60) {
      nav.classList.add('scrolled');
    } else {
      nav.classList.remove('scrolled');
    }
  }

  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll(); // run once on load

  /* ── Active nav link via IntersectionObserver ─────────── */
  const navLinks = document.querySelectorAll('.nav__links a, .nav__mobile a');
  const sections = document.querySelectorAll('section[id]');

  const sectionObserver = new IntersectionObserver(
    function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          const id = entry.target.getAttribute('id');
          navLinks.forEach(function (link) {
            link.classList.remove('active');
            if (link.getAttribute('href') === '#' + id) {
              link.classList.add('active');
            }
          });
        }
      });
    },
    { rootMargin: '-40% 0px -55% 0px' }
  );

  sections.forEach(function (section) {
    sectionObserver.observe(section);
  });

  /* ── Mobile hamburger menu ────────────────────────────── */
  const hamburger = document.querySelector('.nav__hamburger');
  const mobileMenu = document.querySelector('.nav__mobile');

  if (hamburger && mobileMenu) {
    hamburger.addEventListener('click', function () {
      const isOpen = mobileMenu.classList.toggle('open');
      hamburger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    // Close menu when a link is clicked
    mobileMenu.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        mobileMenu.classList.remove('open');
        hamburger.setAttribute('aria-expanded', 'false');
      });
    });
  }

  /* ── Scroll animations via IntersectionObserver ──────── */
  const animatedEls = document.querySelectorAll('[data-animate]');

  const animObserver = new IntersectionObserver(
    function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          const el = entry.target;
          const delay = el.getAttribute('data-delay');
          if (delay) {
            el.style.transitionDelay = delay + 'ms';
          }
          el.classList.add('visible');
          animObserver.unobserve(el);
        }
      });
    },
    { threshold: 0.12 }
  );

  animatedEls.forEach(function (el) {
    animObserver.observe(el);
  });

  /* ── Contact form success/error banner ────────────────── */
  const params = new URLSearchParams(window.location.search);

  if (params.has('sent') || params.has('error')) {
    const banner = document.querySelector('.site-banner');
    if (banner) {
      if (params.has('sent')) {
        banner.classList.add('success', 'show');
        banner.textContent = 'Thank you — your message has been received. Mr. Qualls will be in touch shortly.';
      } else {
        banner.classList.add('error', 'show');
        banner.textContent = 'There was a problem sending your message. Please try again or call directly at 919.466.1182.';
      }

      // Scroll to the contact section
      const contactSection = document.querySelector('#contact');
      if (contactSection) {
        setTimeout(function () {
          contactSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }, 200);
      }

      // Clean URL without reloading
      window.history.replaceState({}, '', window.location.pathname);
    }
  }

})();
