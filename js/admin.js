(function () {
  'use strict';

  const $ = (id) => document.getElementById(id);
  const esc = (s) => String(s == null ? '' : s)
    .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;').replace(/'/g, '&#39;');

  const CATEGORIES = { business: 'Бизнес и стартапы', product: 'Продукт', study: 'Учёба и защита' };
  const ALLOWED = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
  const MAX_SIZE = 15 * 1024 * 1024;
  const IS_FILE = location.protocol === 'file:';

  let works = Array.isArray(window.PORTFOLIO_WORKS) ? window.PORTFOLIO_WORKS.slice() : [];
  const cfg = window.PORTFOLIO_CONFIG || {};

  if (IS_FILE) $('serverWarning').hidden = false;

  /* ---------- Вкладки ---------- */
  function showTab(name) {
    document.querySelectorAll('.tab').forEach(t => t.classList.toggle('active', t.dataset.tab === name));
    $('panel-add').hidden = name !== 'add';
    $('panel-works').hidden = name !== 'works';
    $('panel-profile').hidden = name !== 'profile';
  }
  document.querySelectorAll('.tab').forEach(t => t.addEventListener('click', () => showTab(t.dataset.tab)));

  /* ---------- API ---------- */
  async function apiPost(formData) {
    if (IS_FILE) throw new Error('Страница открыта как файл. Запустите сайт через PHP-сервер.');
    const res = await fetch('api.php', { method: 'POST', body: formData });
    let json;
    try { json = await res.json(); } catch (e) { throw new Error('Сервер вернул некорректный ответ. Проверьте, что PHP запущен.'); }
    if (!json.ok) throw new Error(json.error || 'Неизвестная ошибка');
    return json.data;
  }

  /* ---------- Добавление работы ---------- */
  let files = []; // { file, url, caption }

  const input = $('slideInput');
  const dropzone = $('dropzone');

  function addFiles(fileList) {
    Array.from(fileList).forEach(f => {
      if (!ALLOWED.includes(f.type)) { setStatus('addStatus', 'Пропущен файл «' + f.name + '»: поддерживаются только JPG, PNG, WebP и GIF.', 'err'); return; }
      if (f.size > MAX_SIZE) { setStatus('addStatus', 'Пропущен файл «' + f.name + '»: больше 15 МБ.', 'err'); return; }
      files.push({ file: f, url: URL.createObjectURL(f), caption: '' });
    });
    renderPreviews();
  }

  input.addEventListener('change', () => { addFiles(input.files); input.value = ''; });

  ['dragenter', 'dragover'].forEach(ev => dropzone.addEventListener(ev, (e) => { e.preventDefault(); dropzone.classList.add('drag'); }));
  ['dragleave', 'drop'].forEach(ev => dropzone.addEventListener(ev, (e) => { e.preventDefault(); dropzone.classList.remove('drag'); }));
  dropzone.addEventListener('drop', (e) => { if (e.dataTransfer && e.dataTransfer.files) addFiles(e.dataTransfer.files); });

  function renderPreviews() {
    const box = $('slidePreviews');
    box.innerHTML = files.map((f, i) =>
      '<div class="slide-item">' +
        '<img src="' + f.url + '" alt="Слайд ' + (i + 1) + '">' +
        '<div class="slide-ctrl">' +
          '<span class="num">Слайд ' + (i + 1) + (i === 0 ? ' · обложка' : '') + '</span>' +
          '<input type="text" maxlength="80" placeholder="Подпись (необязательно)" data-cap="' + i + '" value="' + esc(f.caption) + '">' +
          '<div>' +
            '<button type="button" class="rm" data-up="' + i + '"' + (i === 0 ? ' hidden' : '') + '>← Раньше</button> ' +
            '<button type="button" class="rm" data-down="' + i + '"' + (i === files.length - 1 ? ' hidden' : '') + '>Позже →</button> ' +
            '<button type="button" class="rm" data-rm="' + i + '">Удалить</button>' +
          '</div>' +
        '</div>' +
      '</div>'
    ).join('');

    box.querySelectorAll('[data-cap]').forEach(inp => inp.addEventListener('input', () => { files[Number(inp.dataset.cap)].caption = inp.value; }));
    box.querySelectorAll('[data-rm]').forEach(btn => btn.addEventListener('click', () => { const i = Number(btn.dataset.rm); URL.revokeObjectURL(files[i].url); files.splice(i, 1); renderPreviews(); }));
    box.querySelectorAll('[data-up]').forEach(btn => btn.addEventListener('click', () => { const i = Number(btn.dataset.up); if (i > 0) { [files[i - 1], files[i]] = [files[i], files[i - 1]]; renderPreviews(); } }));
    box.querySelectorAll('[data-down]').forEach(btn => btn.addEventListener('click', () => { const i = Number(btn.dataset.down); if (i < files.length - 1) { [files[i + 1], files[i]] = [files[i], files[i + 1]]; renderPreviews(); } }));
  }

  function setStatus(id, text, type) {
    const el = $(id);
    el.textContent = text;
    el.className = 'status' + (type ? ' ' + type : '');
  }

  $('addForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const title = $('fTitle').value.trim();
    if (!title) { setStatus('addStatus', 'Укажите название работы.', 'err'); $('fTitle').focus(); return; }
    if (!files.length) { setStatus('addStatus', 'Добавьте хотя бы одно изображение слайда.', 'err'); return; }

    const fd = new FormData();
    fd.append('action', 'add_work');
    fd.append('title', title);
    fd.append('category', $('fCategory').value);
    fd.append('year', $('fYear').value.trim());
    fd.append('tags', $('fTags').value.trim());
    fd.append('description', $('fDesc').value.trim());
    fd.append('task', $('fTask').value.trim());
    fd.append('solution', $('fSolution').value.trim());
    fd.append('result', $('fResult').value.trim());
    files.forEach((f, i) => {
      fd.append('slides[]', f.file, f.file.name);
      fd.append('captions[' + i + ']', f.caption || '');
    });

    const btn = $('publishBtn');
    btn.disabled = true;
    setStatus('addStatus', 'Загружаю…', '');
    try {
      const work = await apiPost(fd);
      works.unshift(work);
      renderWorks();
      files.forEach(f => URL.revokeObjectURL(f.url));
      files = [];
      renderPreviews();
      $('addForm').reset();
      $('fYear').value = String(new Date().getFullYear());
      setStatus('addStatus', 'Готово! Работа опубликована — она уже видна на главной странице.', 'ok');
    } catch (err) {
      setStatus('addStatus', 'Ошибка: ' + err.message, 'err');
    } finally {
      btn.disabled = false;
    }
  });

  /* ---------- Список работ ---------- */
  function renderWorks() {
    $('worksCount').textContent = String(works.length);
    const list = $('worksList');
    $('worksEmptyNote').hidden = works.length > 0;
    list.innerHTML = works.map(w => {
      const cover = (w.slides && w.slides[0]) ? w.slides[0].src : '';
      const n = (w.slides || []).length;
      return '<div class="work-row">' +
        '<img src="' + esc(cover) + '" alt="">' +
        '<div>' +
          '<h3>' + esc(w.title) + '</h3>' +
          '<div class="meta">' +
            '<span>' + esc(CATEGORIES[w.category] || w.category || '') + '</span> · <span>' + esc(w.year || '') + '</span> · <span>' + n + ' сл.</span>' +
            (w.demo ? ' <span class="badge">демо-пример</span>' : '') +
          '</div>' +
        '</div>' +
        '<div class="row-actions">' +
          '<button type="button" class="btn btn-small btn-danger" data-del="' + esc(w.id) + '">Удалить</button>' +
        '</div>' +
      '</div>';
    }).join('');

    list.querySelectorAll('[data-del]').forEach(btn => btn.addEventListener('click', async () => {
      const id = btn.dataset.del;
      const w = works.find(x => x.id === id);
      if (!w) return;
      if (!confirm('Удалить работу «' + w.title + '» с сайта? Это действие нельзя отменить.')) return;
      btn.disabled = true;
      try {
        const fd = new FormData();
        fd.append('action', 'delete_work');
        fd.append('id', id);
        await apiPost(fd);
        works = works.filter(x => x.id !== id);
        renderWorks();
      } catch (err) {
        alert('Не удалось удалить: ' + err.message);
        btn.disabled = false;
      }
    }));
  }

  /* ---------- Профиль ---------- */
  function fillProfile() {
    $('pName').value = cfg.name || '';
    $('pRole').value = cfg.role || '';
    $('pTelegram').value = cfg.telegram || '';
    $('pEmail').value = cfg.email || '';
    $('pLocation').value = cfg.location || '';
    $('pBadge').value = cfg.badge || '';
    $('pTagline').value = cfg.tagline || '';
    $('pAbout').value = cfg.about || '';

    const stats = (cfg.stats || []).slice(0, 4);
    while (stats.length < 4) stats.push({ value: '', label: '' });
    $('statsEdit').innerHTML = stats.map((s, i) =>
      '<input type="text" maxlength="20" placeholder="Значение" data-sv="' + i + '" value="' + esc(s.value) + '">' +
      '<input type="text" maxlength="40" placeholder="Подпись" data-sl="' + i + '" value="' + esc(s.label) + '">'
    ).join('');
  }

  $('profileForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const stats = [];
    for (let i = 0; i < 4; i++) {
      stats.push({
        value: document.querySelector('[data-sv="' + i + '"]').value.trim(),
        label: document.querySelector('[data-sl="' + i + '"]').value.trim()
      });
    }
    const payload = {
      name: $('pName').value.trim(),
      role: $('pRole').value.trim(),
      telegram: $('pTelegram').value.trim(),
      email: $('pEmail').value.trim(),
      location: $('pLocation').value.trim(),
      tagline: $('pTagline').value.trim(),
      about: $('pAbout').value.trim(),
      stats: stats
    };
    const btn = $('saveProfileBtn');
    btn.disabled = true;
    setStatus('profileStatus', 'Сохраняю…', '');
    try {
      const res = await fetch('api.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(Object.assign({ action: 'save_profile' }, payload))
      });
      const json = await res.json();
      if (!json.ok) throw new Error(json.error || 'Ошибка');
      Object.assign(cfg, json.data);
      setStatus('profileStatus', 'Профиль сохранён — обновите главную страницу, чтобы увидеть изменения.', 'ok');
    } catch (err) {
      setStatus('profileStatus', 'Ошибка: ' + err.message, 'err');
    } finally {
      btn.disabled = false;
    }
  });

  /* ---------- Старт ---------- */
  $('fYear').value = String(new Date().getFullYear());
  renderWorks();
  fillProfile();
})();
