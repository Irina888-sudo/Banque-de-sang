
/* Rà 1ray Aina — accueil.js
   Animations de la page d'accueil. Les données viennent de la base :
   le contrôleur les envoie dans la variable Twig "donnees" (lue ici dans #donnees). */
'use strict';
(function () {
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => [...c.querySelectorAll(s)];
  const reduit = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const fmt = n => new Intl.NumberFormat('fr-FR').format(Math.round(n));
  const GROUPES = ['O-', 'O+', 'A-', 'A+', 'B-', 'B+', 'AB-', 'AB+'];

  // ---- Données (venues de la base) ----
  let D = {};
  try { D = JSON.parse($('#donnees').dataset.json || '{}') || {}; } catch (e) { D = {}; }
  const mensuel = Array.isArray(D.mensuel) ? D.mensuel : [];
  const besoins = Array.isArray(D.besoins) ? D.besoins : [];

  // ---- Graphique : dons par mois ----
  function graphique() {
    if (!mensuel.length) return;
    $('#impactFigure').hidden = false;
    const svg = $('#impactChart'), max = Math.max(...mensuel.map(m => +m[1]), 1), w = 1000 / mensuel.length;
    svg.innerHTML = mensuel.map(([m, v], i) => {
      const h = (v / max) * 200, pic = v == max ? ' is-peak' : '';
      return `<g data-i="${i}"><rect class="bar${pic}" x="${i * w + 10}" y="${230 - h}" width="${w - 20}" height="${h}" data-h="${h}"><title>${v}</title></rect>
        <text class="chart__label" x="${i * w + w / 2}" y="252">${m}</text></g>`;
    }).join('');
  }

  // ---- Besoins : niveau = dons validés / demandes ----
  function niveau(b) {
    const demande = +b.demande_ml || 0, stock = +b.stock_ml || 0;
    if (!demande) return null;
    const pct = Math.min(100, Math.round(stock / demande * 100));
    return { groupe: b.groupe, pct, demande, stock, urg: pct < 25 ? 'critical' : pct < 50 ? 'low' : 'ok' };
  }

  const lignes = besoins.map(niveau).filter(Boolean);
  const etiquette = { critical: 'Critique', low: 'Bas', ok: 'Stable' };

  function dessinerBesoins() {
    const g = $('#filtreGroupe').value, u = $('#needsList').dataset.urg || 'all';
    const liste = lignes.filter(n => (g === 'all' || n.groupe === g) && (u === 'all' || n.urg === u)).sort((a, b) => a.pct - b.pct);

    $('#needsList').innerHTML = liste.length ? liste.map(n => `
      <li class="need need--${n.urg}">
        <span class="need__group">${n.groupe}</span>
        <div><div class="need__meta">${fmt(n.stock)} ml donnés pour ${fmt(n.demande)} ml demandés · ${n.pct} %</div>
        <div class="need__bar"><i data-w="${n.pct}"></i></div></div>
        <span class="need__tag">${etiquette[n.urg]}</span>
      </li>`).join('') : '<li class="need__empty">Aucune demande en cours pour ces filtres.</li>';

    requestAnimationFrame(() => $$('#needsList .need__bar i').forEach(b => b.style.width = b.dataset.w + '%'));
  }

  function besoinsInit() {
    [...new Set(lignes.map(n => n.groupe))].sort((a, b) => GROUPES.indexOf(a) - GROUPES.indexOf(b))
      .forEach(x => $('#filtreGroupe').insertAdjacentHTML('beforeend', `<option>${x}</option>`));

    $('#filtreGroupe').addEventListener('change', dessinerBesoins);

    $$('[data-urg]').forEach(b => b.addEventListener('click', () => {
      $$('[data-urg]').forEach(x => x.classList.toggle('is-on', x === b));
      $('#needsList').dataset.urg = b.dataset.urg;
      dessinerBesoins();
    }));

    dessinerBesoins();
  }

  // ---- Science : qui peut donner à qui ----
  const COMPAT = {
    'O-': ['O-', 'O+', 'A-', 'A+', 'B-', 'B+', 'AB-', 'AB+'],
    'O+': ['O+', 'A+', 'B+', 'AB+'],
    'A-': ['A-', 'A+', 'AB-', 'AB+'],
    'A+': ['A+', 'AB+'],
    'B-': ['B-', 'B+', 'AB-', 'AB+'],
    'B+': ['B+', 'AB+'],
    'AB-': ['AB-', 'AB+'],
    'AB+': ['AB+']
  };

  function science() {
    const picker = $('#compatPicker'), svg = $('#compatViz'), cx = 300, cy = 180, R = 135;
    const pos = GROUPES.map((g, i) => {
      const a = (i / 8) * Math.PI * 2 - Math.PI / 2;
      return [g, cx + R * Math.cos(a), cy + R * Math.sin(a)];
    });

    svg.innerHTML = '<g id="links"></g>' + pos.map(([g, x, y]) =>
      `<g class="node" data-g="${g}"><circle cx="${x}" cy="${y}" r="30"/><text x="${x}" y="${y}">${g}</text></g>`
    ).join('');

    picker.innerHTML = GROUPES.map(g => `<button type="button" aria-pressed="false">${g}</button>`).join('');

    const choisir = g => {
      const liste = COMPAT[g], src = pos.find(p => p[0] === g);

      $$('button', picker).forEach(b => {
        const on = b.textContent === g;
        b.classList.toggle('is-on', on);
        b.setAttribute('aria-pressed', on);
      });

      $$('.node', svg).forEach(n => {
        n.classList.toggle('is-match', liste.includes(n.dataset.g));
        n.classList.toggle('is-source', n.dataset.g === g);
      });

      $('#links', svg).innerHTML = liste.filter(t => t !== g).map(t => {
        const d = pos.find(p => p[0] === t);
        return `<line class="link" x1="${src[1]}" y1="${src[2]}" x2="${d[1]}" y2="${d[2]}"/>`;
      }).join('');

      $('#compatText').textContent = `Les globules rouges ${g} peuvent aller vers : ${liste.join(', ')}.`;

      if (window.gsap && !reduit) {
        gsap.from($$('.link', svg), { opacity: 0, duration: .6, stagger: .05 });
      }
    };

    picker.addEventListener('click', e => {
      if (e.target.tagName === 'BUTTON') choisir(e.target.textContent);
    });

    choisir('O-');
  }

  // ---- Barre du haut : repère de la section visible ----
  function espion() {
    const liens = $$('[data-spy]');
    const io = new IntersectionObserver(es => es.forEach(en => {
      if (en.isIntersecting) {
        liens.forEach(a => a.classList.toggle('is-active', a.getAttribute('href') === '#' + en.target.id));
      }
    }), { rootMargin: '-45% 0px -50% 0px' });

    liens.forEach(a => {
      const t = $(a.getAttribute('href'));
      if (t) io.observe(t);
    });
  }

  // ---- Animation du tracé SVG (conservée pour l'appel final) ----
  function trait(path, declencheur, scrub) {
    if (!path) return;

    const len = path.getTotalLength();
    path.style.strokeDasharray = len;
    path.style.strokeDashoffset = len;

    if (scrub) {
      gsap.to(path, {
        strokeDashoffset: 0,
        ease: 'none',
        scrollTrigger: {
          trigger: declencheur,
          start: 'top 80%',
          end: 'bottom 40%',
          scrub: .6
        }
      });
    } else {
      gsap.to(path, {
        strokeDashoffset: 0,
        duration: 2.2,
        ease: 'power3.inOut',
        delay: .6
      });
    }
  }

  // ---- Animations ----
  function animer() {
    const compteurs = anime => $$('[data-count]').forEach(el => {
      const to = +el.dataset.count;

      if (!anime) {
        el.textContent = fmt(to);
        return;
      }

      const o = { v: 0 };
      el.textContent = '0';

      gsap.to(o, {
        v: to,
        duration: 2.4,
        ease: 'power2.out',
        onUpdate: () => el.textContent = fmt(o.v),
        scrollTrigger: {
          trigger: el,
          start: 'top 85%',
          once: true
        }
      });
    });

    if (!window.gsap || !window.ScrollTrigger || reduit) {
      compteurs(false);
      $$('[data-reveal-words]').forEach(el => el.innerHTML = el.textContent);
      return;
    }

    gsap.registerPlugin(ScrollTrigger);
    compteurs(true);

    // Hero : les lettres montent
    $$('.hero__title .split').forEach(el => {
      el.innerHTML = [...el.textContent].map(c => `<span class="ch">${c}</span>`).join('');
    });

    gsap.from('.hero__title .ch', {
      yPercent: 110,
      duration: 1.4,
      ease: 'power4.out',
      stagger: .05,
      delay: .2
    });

    gsap.from('.hero__eyebrow,.hero__bottom', {
      opacity: 0,
      y: 20,
      duration: 1,
      delay: 1,
      stagger: .15
    });

    // Titre : léger déplacement au défilement (conservé)
    gsap.to('.hero__title', {
      yPercent: -12,
      ease: 'none',
      scrollTrigger: {
        trigger: '.hero',
        start: 'top top',
        end: 'bottom top',
        scrub: true
      }
    });

    // Manifeste : les mots s'allument au défilement
    $$('[data-reveal-words]').forEach(el => {
      el.innerHTML = el.textContent.trim().split(/\s+/).map(w => `<span class="w">${w}</span>`).join(' ');

      gsap.to($$('.w', el), {
        opacity: 1,
        stagger: .1,
        ease: 'none',
        scrollTrigger: {
          trigger: el,
          start: 'top 80%',
          end: 'bottom 45%',
          scrub: true
        }
      });
    });

    // Graphique : les barres poussent
    $$('.bar').forEach((b, i) => {
      const h = +b.dataset.h;
      b.setAttribute('y', 230);
      b.setAttribute('height', 0);

      gsap.to(b, {
        attr: { y: 230 - h, height: h },
        duration: 1.2,
        ease: 'power3.out',
        delay: i * .05,
        scrollTrigger: {
          trigger: '#impactChart',
          start: 'top 80%',
          once: true
        }
      });
    });

    // Titres et chiffres
    $$('.h-xl,.h-lg').forEach(h => {
      gsap.from(h, {
        opacity: 0,
        y: 60,
        duration: 1.2,
        ease: 'power3.out',
        scrollTrigger: {
          trigger: h,
          start: 'top 85%',
          once: true
        }
      });
    });

    $$('.stat').forEach((s, i) => {
      gsap.from(s, {
        opacity: 0,
        y: 40,
        duration: .9,
        delay: i * .08,
        scrollTrigger: {
          trigger: '#impactGrid',
          start: 'top 85%',
          once: true
        }
      });
    });

    // Appel final
    const fs = $$('.final__title .split');

    gsap.from(fs, {
      yPercent: 100,
      opacity: 0,
      duration: 1.3,
      ease: 'power4.out',
      stagger: .15,
      scrollTrigger: {
        trigger: '.final',
        start: 'top 60%',
        once: true
      }
    });

    // Le tracé de l'appel final est conservé
    trait($('#finalPath'), '.final', true);
  }

  function demarrer() {
    graphique();
    besoinsInit();
    science();
    espion();
    animer();
  }

  if (document.readyState === 'complete') {
    demarrer();
  } else {
    addEventListener('load', demarrer);
  }
})();
