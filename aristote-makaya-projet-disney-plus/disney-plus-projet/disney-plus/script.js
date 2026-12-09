/* =========================================
   DISNEY+ - Script principal
   - FAQ accordéon
   - Scroll reveal
   - Header scroll opacity
   ========================================= */

document.addEventListener('DOMContentLoaded', () => {

  /* ---- Header : opacité au scroll ---- */
  const header = document.querySelector('.header');
  if (header) {
    window.addEventListener('scroll', () => {
      if (window.scrollY > 60) {
        header.style.background = 'rgba(4,11,20,0.97)';
      } else {
        header.style.background = 'linear-gradient(to bottom, rgba(4,11,20,0.95) 0%, transparent 100%)';
      }
    }, { passive: true });
  }

  /* ---- FAQ : rotation icône (géré en CSS via details[open]) ---- */
  // Déjà géré en CSS, mais on peut forcer un seul ouvert à la fois (UX Disney+)
  const faqItems = document.querySelectorAll('.faq__item');
  faqItems.forEach(item => {
    item.addEventListener('toggle', () => {
      if (item.open) {
        faqItems.forEach(other => {
          if (other !== item && other.open) {
            other.removeAttribute('open');
          }
        });
      }
    });
  });

  /* ---- Scroll reveal (Intersection Observer) ---- */
  const revealEls = document.querySelectorAll(
    '.feature, .device, .faq__item, .exclusif__thumb, .plans__table, .devices-showcase__img-wrap'
  );

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = '1';
        entry.target.style.transform = 'translateY(0)';
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12 });

  revealEls.forEach((el, i) => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(32px)';
    el.style.transition = `opacity 0.55s ease ${i * 0.07}s, transform 0.55s ease ${i * 0.07}s`;
    observer.observe(el);
  });

  /* ---- Smooth scroll pour les liens internes ---- */
  document.querySelectorAll('a[href^="#"]').forEach(link => {
    link.addEventListener('click', e => {
      const target = document.querySelector(link.getAttribute('href'));
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth' });
      }
    });
  });

});
