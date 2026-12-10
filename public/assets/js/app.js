/* Rà 1ray Aina — app.js : menu, lien actif, logo de secours (pages de l'application) */
'use strict';
(function () {
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => [...c.querySelectorAll(s)];

  // Logo manquant : on montre le nom en texte
  $$('[data-logo]').forEach(img => img.addEventListener('error', () => {
    img.hidden = true;
    if (img.nextElementSibling) img.nextElementSibling.hidden = false;
  }));

  // Barre du haut : fond au défilement (sauf si déjà solide)
  const nav = $('#nav');
  if (nav && !nav.classList.contains('nav--solid')) {
    const onScroll = () => nav.classList.toggle('is-stuck', scrollY > 40);
    addEventListener('scroll', onScroll, { passive: true }); onScroll();
  }

  // Menu mobile
  const burger = $('#burger'), links = $('#navLinks');
  if (burger && links) {
    const fermer = () => { links.classList.remove('is-open'); burger.setAttribute('aria-expanded', 'false'); document.body.style.overflow = ''; };
    burger.addEventListener('click', () => {
      const ouvert = links.classList.toggle('is-open');
      burger.setAttribute('aria-expanded', ouvert);
      document.body.style.overflow = ouvert ? 'hidden' : '';
    });
    $$('a', links).forEach(a => a.addEventListener('click', fermer));
    addEventListener('keydown', e => { if (e.key === 'Escape') fermer(); });
  }

  // Lien actif selon l'adresse
  $$('[data-chemin]').forEach(a => {
    const actif = a.dataset.chemin.split(',').some(c => location.pathname === c || location.pathname.startsWith(c + '/'));
    a.classList.toggle('is-active', actif);
    if (actif) a.setAttribute('aria-current', 'page');
  });

  // Année du pied de page
  const an = $('#annee'); if (an) an.textContent = new Date().getFullYear();

  // Apparition au défilement (éléments [data-reveal])
  const cibles = $$('[data-reveal]');
  if (cibles.length && 'IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
    cibles.forEach(el => { el.style.opacity = 0; el.style.transform = 'translateY(40px)'; });
    const io = new IntersectionObserver(es => es.forEach(en => {
      if (!en.isIntersecting) return;
      en.target.animate([{ opacity: 0, transform: 'translateY(40px)' }, { opacity: 1, transform: 'none' }],
        { duration: 900, easing: 'cubic-bezier(.2,.7,.1,1)', fill: 'forwards' });
      io.unobserve(en.target);
    }), { rootMargin: '0px 0px -10% 0px' });
    cibles.forEach(el => io.observe(el));
  }
})();
