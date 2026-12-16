(function () {
  'use strict';

  const CATEGORIES = {
    business: 'Бизнес и стартапы',
    product: 'Продукт',
    study: 'Учёба и защита'
  };

  const cfg = window.PORTFOLIO_CONFIG || {};
  const works = Array.isArray(window.PORTFOLIO_WORKS) ? window.PORTFOLIO_WORKS : [];

  const $ = (id) => document.getElementById(id);
  const esc = (s) => String(s == null ? '' : s)
    .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;').replace(/'/g, '&#39;');

  function telegramUrl(handle) {
    const h = String(handle || '').trim().replace(/^@/, '');
    return h ? 'https://t.me/' + encodeURIComponent(h) : '#';
  }
  function telegramLabel(handle) {
    const h = String(handle || '').trim();
    if (!h) return 'Telegram не указан';
    return h.startsWith('@') ? h : '@' + h;
  }

  /* ---------- Профиль ---------- */
  function applyConfig() {
    const name = cfg.name || 'Ваше имя';
    const role = cfg.role || 'дизайнер презентаций';

    document.title = name + ' — ' + role;
    const initials = name.trim().split(/\s+/).slice(0, 2).map(w => w[0]).join('').toUpperCase() || 'П';
    $('logoMark').textContent = initials;
    $('logoName').textContent = name;
    $('heroName').textContent = name;
    $('heroRole').textContent = role;
    $('heroBadge').textContent = cfg.badge || 'Портфолио · дизайн презентаций';
    $('heroTagline').textContent = cfg.tagline || '';
    $('footerName').textContent = '© ' + new Date().getFullYear() + ' ' + name;

    $('stats').innerHTML = (cfg.stats || []).map(s =>
      '<div><dt>' + esc(s.label) + '</dt><dd>' + esc(s.value) + '</dd></div>'
    ).join('');

    $('aboutText').textContent = String(cfg.about || '').replace(/\{name\}/g, name);
    $('aboutLocation').textContent = cfg.location || '';

    const tgUrl = telegramUrl(cfg.telegram);
    $('heroTelegram').href = tgUrl;
    $('heroTelegram').hidden = tgUrl === '#';
    $('contactTelegramBtn').href = tgUrl;
    $('contactTelegramText').href = tgUrl;
    $('contactTelegramText').textContent = telegramLabel(cfg.telegram);

    const mail = String(cfg.email || '').trim();
    $('contactEmailBtn').href = 'mailto:' + mail;
    $('contactEmailBtn').hidden = !mail;
    $('contactEmailText').href = 'mailto:' + mail;
    $('contactEmailText').textContent = mail || 'не указан';

    $('servicesGrid').innerHTML = (cfg.services || []).map((s, i) => {
      const num = String(i + 1).padStart(2, '0');
      const items = (s.items || []).map(it => '<li>' + esc(it) + '</li>').join('');
      return '<article class="service-card reveal">' +
        '<span class="service-num">' + num + '</span>' +
        '<h3>' + esc(s.title) + '</h3>' +
        '<p>' + esc(s.text) + '</p>' +
        '<ul>' + items + '</ul>' +
      '</article>';
    }).join('');

    $('process').innerHTML = (cfg.process || []).map(p =>
      '<div class="step"><span class="step-num">' + esc(p.step) + '</span>' +
      '<div><h4>' + esc(p.title) + '</h4><p>' + esc(p.text) + '</p></div></div>'
    ).join('');
  }

  /* ---------- Работы ---------- */
  let activeFilter = 'all';

  function applyHeroArt() {
    document.querySelectorAll('.hero-art [data-art]').forEach(img => {
      const w = works[Number(img.dataset.art)];
      const cover = w && w.slides && w.slides[0] ? w.slides[0].src : '';
      const card = img.closest('.art-card');
      if (cover) { img.src = cover; } else { card.hidden = true; }
    });
  }

  function renderFilters() {
    const used = new Set(works.map(w => w.category).filter(c => CATEGORIES[c]));
    const chips = ['<button class="chip' + (activeFilter === 'all' ? ' active' : '') + '" data-filter="all">Все работы <span>(' + works.length + ')</span></button>'];
    Object.keys(CATEGORIES).forEach(key => {
      if (!used.has(key)) return;
      const count = works.filter(w => w.category === key).length;
      chips.push('<button class="chip' + (activeFilter === key ? ' active' : '') + '" data-filter="' + key + '">' +
        esc(CATEGORIES[key]) + ' <span>(' + count + ')</span></button>');
    });
    $('filters').innerHTML = chips.join('');
    $('filters').querySelectorAll('.chip').forEach(btn => {
      btn.addEventListener('click', () => {
        activeFilter = btn.dataset.filter;
        renderFilters();
        renderWorks();
      });
    });
  }

  function renderWorks() {
    const list = activeFilter === 'all' ? works : works.filter(w => w.category === activeFilter);
    const grid = $('worksGrid');
    $('worksEmpty').hidden = list.length > 0;
    grid.innerHTML = list.map(w => {
      const cover = (w.slides && w.slides[0]) ? w.slides[0].src : '';
      const slidesCount = (w.slides || []).length;
      const tags = (w.tags || []).map(t => '<span class="tag">' + esc(t) + '</span>').join('');
      return '<article class="work-card reveal in" tabindex="0" role="button" data-id="' + esc(w.id) + '" aria-label="Открыть работу: ' + esc(w.title) + '">' +
        '<div class="work-cover">' +
          '<img src="' + esc(cover) + '" alt="' + esc(w.title) + '" loading="lazy">' +
          '<div class="work-badges">' +
            (w.demo ? '<span class="badge badge-demo">Демо-пример</span>' : '') +
            '<span class="badge">' + slidesCount + ' ' + plural(slidesCount, ['слайд', 'слайда', 'слайдов']) + '</span>' +
          '</div>' +
        '</div>' +
        '<div class="work-body">' +
          '<div class="work-meta"><span>' + esc(CATEGORIES[w.category] || w.category || 'Работа') + '</span>' +
            '<span class="sep"></span><span>' + esc(w.year || '') + '</span></div>' +
          '<h3 class="work-title">' + esc(w.title) + '</h3>' +
          (w.description ? '<p class="work-excerpt">' + esc(w.description) + '</p>' : '') +
          (tags ? '<div class="work-tags">' + tags + '</div>' : '') +
        '</div>' +
      '</article>';
    }).join('');

    grid.querySelectorAll('.work-card').forEach(card => {
      const open = () => openModal(card.dataset.id);
      card.addEventListener('click', open);
      card.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); open(); }
      });
    });
  }

  function plural(n, forms) {
    const n10 = n % 10, n100 = n % 100;
    if (n10 === 1 && n100 !== 11) return forms[0];
    if (n10 >= 2 && n10 <= 4 && (n100 < 12 || n100 > 14)) return forms[1];
    return forms[2];
  }

  /* ---------- Модальное окно ---------- */
  const modal = $('modal');
  let modalWork = null;
  let slideIndex = 0;

  function openModal(id, startIndex) {
    const w = works.find(x => x.id === id);
    if (!w) return;
    modalWork = w;
    slideIndex = startIndex || 0;
    $('modalTitle').textContent = w.title || '';
    $('modalCategory').textContent = CATEGORIES[w.category] || w.category || '';
    $('modalYear').textContent = w.year || '';
    $('modalDesc').textContent = w.description || '';
    $('modalDesc').hidden = !w.description;
    const caseItems = [['Задача', w.task], ['Решение', w.solution], ['Результат', w.result]]
      .filter(it => it[1]);
    $('modalCase').innerHTML = caseItems.map(it =>
      '<div class="case-item"><small>' + it[0] + '</small><p>' + esc(it[1]) + '</p></div>'
    ).join('');
    $('modalCase').hidden = caseItems.length === 0;
    renderModal();
    modal.hidden = false;
    document.body.style.overflow = 'hidden';
    $('modalNext').focus();
    if (history.replaceState) history.replaceState(null, '', '#work=' + encodeURIComponent(id));
  }

  function closeModal() {
    modal.hidden = true;
    document.body.style.overflow = '';
    modalWork = null;
    if (history.replaceState) history.replaceState(null, '', location.pathname + location.search);
  }

  function renderModal() {
    if (!modalWork) return;
    const slides = modalWork.slides || [];
    if (!slides.length) return;
    slideIndex = (slideIndex + slides.length) % slides.length;
    const s = slides[slideIndex];
    $('modalImage').src = s.src;
    $('modalImage').alt = (s.caption || modalWork.title || '') + ' — слайд ' + (slideIndex + 1);
    $('modalCount').textContent = (slideIndex + 1) + ' / ' + slides.length + (s.caption ? ' · ' + s.caption : '');
    const many = slides.length > 1;
    $('modalPrev').hidden = !many;
    $('modalNext').hidden = !many;
    $('modalThumbs').innerHTML = many ? slides.map((sl, i) =>
      '<button class="thumb' + (i === slideIndex ? ' active' : '') + '" data-i="' + i + '" aria-label="Слайд ' + (i + 1) + '">' +
      '<img src="' + esc(sl.src) + '" alt=""></button>'
    ).join('') : '';
    $('modalThumbs').querySelectorAll('.thumb').forEach(t => {
      t.addEventListener('click', () => { slideIndex = Number(t.dataset.i); renderModal(); });
    });
  }

  $('modalPrev').addEventListener('click', () => { slideIndex--; renderModal(); });
  $('modalNext').addEventListener('click', () => { slideIndex++; renderModal(); });
  modal.querySelectorAll('[data-close]').forEach(el => el.addEventListener('click', closeModal));
  document.addEventListener('keydown', (e) => {
    if (modal.hidden) return;
    if (e.key === 'Escape') closeModal();
    if (e.key === 'ArrowLeft') { slideIndex--; renderModal(); }
    if (e.key === 'ArrowRight') { slideIndex++; renderModal(); }
  });

  /* ---------- Копирование контактов ---------- */
  function copyText(text, btn) {
    const done = () => {
      const old = btn.textContent;
      btn.textContent = 'Скопировано';
      setTimeout(() => { btn.textContent = old; }, 1500);
    };
    if (navigator.clipboard && window.isSecureContext) {
      navigator.clipboard.writeText(text).then(done).catch(() => fallbackCopy(text, done));
    } else {
      fallbackCopy(text, done);
    }
  }
  function fallbackCopy(text, done) {
    const ta = document.createElement('textarea');
    ta.value = text;
    ta.style.position = 'fixed';
    ta.style.opacity = '0';
    document.body.appendChild(ta);
    ta.select();
    try { document.execCommand('copy'); done(); } catch (e) { /* ignore */ }
    document.body.removeChild(ta);
  }
  document.querySelectorAll('.copy-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const val = btn.dataset.copy === 'telegram' ? telegramLabel(cfg.telegram) : (cfg.email || '');
      copyText(val, btn);
    });
  });

  /* ---------- Меню, скролл, анимации ---------- */
  const header = $('siteHeader');
  window.addEventListener('scroll', () => {
    header.classList.toggle('scrolled', window.scrollY > 10);
  }, { passive: true });

  const nav = $('nav');
  $('menuBtn').addEventListener('click', () => nav.classList.toggle('open'));
  nav.querySelectorAll('a').forEach(a => a.addEventListener('click', () => nav.classList.remove('open')));

  const io = ('IntersectionObserver' in window) ? new IntersectionObserver((entries) => {
    entries.forEach(en => { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } });
  }, { threshold: 0.12 }) : null;
  function observeReveals() {
    document.querySelectorAll('.reveal:not(.in)').forEach(el => {
      if (io) io.observe(el); else el.classList.add('in');
    });
  }

  /* ---------- Старт ---------- */
  applyConfig();
  applyHeroArt();
  renderFilters();
  renderWorks();
  observeReveals();

  const hashMatch = /^#work=([^/]+?)(?:\/(\d+))?$/.exec(location.hash || '');
  if (hashMatch) {
    openModal(decodeURIComponent(hashMatch[1]), hashMatch[2] ? Number(hashMatch[2]) - 1 : 0);
  }
})();
