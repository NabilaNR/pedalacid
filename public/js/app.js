/* PEDALACID store — progressive enhancement for the Laravel views.
   Every action works as a normal form/link; this script adds drawers,
   modals, live search and in-place bag/wishlist updates. */
(() => {
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const csrf = $('meta[name="csrf-token"]')?.content;
  const body = document.body;

  /* ---------- toast ---------- */
  let tt;
  function toast(t) {
    if (!t) return;
    const el = $('#toast');
    el.replaceChildren(document.createTextNode(t.text || ''));
    if (t.link) {
      const a = document.createElement('a');
      a.href = t.link[1];
      a.textContent = t.link[0];
      el.append(a);
    }
    el.classList.add('on');
    clearTimeout(tt);
    tt = setTimeout(() => el.classList.remove('on'), 3200);
  }

  /* ---------- drawers, overlays, modal ---------- */
  function openD(sel) { $(sel).classList.add('open'); body.style.overflow = 'hidden'; }
  function closeModal() { $('#modal').classList.remove('open'); body.style.overflow = ''; }
  function closeAll() {
    $$('.drawer.open,.srch.open,.fl.open,.fsh.open').forEach(e => e.classList.remove('open'));
    closeModal();
    body.style.overflow = '';
  }
  function modal(html) {
    const mb = $('#mbody');
    if (typeof html === 'string') mb.innerHTML = html; else mb.replaceChildren(html);
    $('#modal').classList.add('open');
    body.style.overflow = 'hidden';
    setTimeout(() => $('#modal .x').focus(), 30);
  }

  /* ---------- server calls ---------- */
  async function send(url, data, method = 'POST') {
    const res = await fetch(url, {
      method,
      body: data,
      headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrf },
      credentials: 'same-origin',
    });
    if (res.status === 419) { location.reload(); throw new Error('Session expired'); }
    const json = await res.json().catch(() => ({}));
    if (!res.ok) { const e = new Error(json.message || 'Something went wrong'); e.json = json; e.status = res.status; throw e; }
    return json;
  }
  function applyState(j) {
    if ('bag_body' in j) $('#bagBody').innerHTML = j.bag_body;
    if ('bag_foot' in j) $('#bagFoot').innerHTML = j.bag_foot;
    if ('bag_count' in j) $('#bagCt').textContent = j.bag_count || '';
    if ('wish_count' in j) $('#wishCt').textContent = j.wish_count || '';
  }
  const firstError = e => {
    const errs = e.json?.errors;
    return errs ? Object.values(errs)[0][0] : e.message;
  };

  /* ---------- AJAX forms (bag, rides, newsletter) ---------- */
  document.addEventListener('submit', async e => {
    const f = e.target;
    if (!f.matches('form[data-ajax]')) return;
    e.preventDefault();
    const perr = $('[data-perr]', f);
    if (perr) perr.textContent = '';
    try {
      const j = await send(f.action, new FormData(f, e.submitter));
      applyState(j);
      if (f.matches('[data-ride]')) {
        $$(`form[data-ride][action="${f.action}"] button`).forEach(b => b.textContent = j.joined ? 'You are riding ✓' : 'Join the ride');
      }
      if (f.matches('[data-reset]')) f.reset();
      if (body.hasAttribute('data-reload-on-cart') && f.action.includes('/cart')) { location.reload(); return; }
      toast(j.toast);
      if (j.open_bag) { closeModal(); openD('#bagD'); }
    } catch (err) {
      if (perr) perr.textContent = firstError(err); else toast({ text: firstError(err) });
    }
  });

  /* ---------- clicks ---------- */
  document.addEventListener('click', async e => {
    const t = e.target.closest('button,a,[data-close],[data-mclose]');
    if (!t) return;
    const d = t.dataset;

    if (t.matches('[data-close]')) { closeAll(); return; }
    if (t.matches('[data-mclose]')) { closeModal(); return; }

    if (t.id === 'burger') { openD('#menuD'); return; }
    if (t.id === 'openBag') { e.preventDefault(); openD('#bagD'); return; }
    if (t.id === 'openSearch') { e.preventDefault(); $('#srch').classList.add('open'); setTimeout(() => $('#q').focus(), 200); return; }
    if (t.id === 'closeSearch') { $('#srch').classList.remove('open'); return; }
    if (d.q) { $('#q').value = d.q; search(); return; }

    // wishlist heart
    if (d.w) {
      e.preventDefault();
      try {
        const j = await send(d.url, new FormData());
        applyState({ wish_count: j.wish_count });
        $$(`[data-w="${d.w}"]`).forEach(b => { b.classList.toggle('on', j.saved); b.setAttribute('aria-pressed', j.saved); });
        if (body.hasAttribute('data-reload-on-wish')) { location.reload(); return; }
        toast(j.toast);
      } catch (err) { toast({ text: firstError(err) }); }
      return;
    }

    // quick view / pick a size
    if (d.qv) {
      e.preventDefault();
      try {
        const res = await fetch(d.qv, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
        modal(await res.text());
      } catch { location.href = d.qv.replace(/\/quick.*$/, ''); }
      return;
    }

    // quantity stepper on the product form
    if (d.qd) {
      const inp = $('input[name=quantity]', t.closest('form'));
      inp.value = Math.max(1, Math.min(9, (+inp.value || 1) + Number(d.qd)));
      return;
    }

    if (t.matches('[data-sg]')) { modal($('#sgTpl').content.cloneNode(true)); return; }

    if (t.matches('[data-zoom]')) {
      const w = document.createElement('div');
      w.style.cssText = 'background:var(--o);aspect-ratio:4/5;max-height:88vh;margin:auto';
      w.append(t.querySelector('svg').cloneNode(true));
      modal(w);
      return;
    }

    if (d.sl) { const r = document.getElementById(d.sl); r.scrollBy({ left: r.clientWidth * .8 * Number(d.dir), behavior: 'smooth' }); return; }

    // shop filters drawer (mobile)
    if (t.id === 'fopen') { $('#fl').classList.add('open'); $('#fsh').classList.add('open'); return; }
    if (t.id === 'fclose' || t.id === 'fdone') {
      $('#fl').classList.remove('open'); $('#fsh').classList.remove('open');
      if (filtersDirty) $('#ff').requestSubmit();
      return;
    }
  });
  $('#fsh')?.addEventListener('click', () => { $('#fl')?.classList.remove('open'); $('#fsh').classList.remove('open'); if (filtersDirty) $('#ff').requestSubmit(); });

  /* ---------- changes ---------- */
  let filtersDirty = false;
  const mobile = matchMedia('(max-width:900px)');
  document.addEventListener('change', async e => {
    const t = e.target;

    // shop filters: submit straight away on desktop, on "Show results" on mobile
    if (t.form?.id === 'ff' || t.closest('#ff')) {
      if (mobile.matches && $('#fl').classList.contains('open')) { filtersDirty = true; return; }
      (t.form || $('#ff')).requestSubmit();
      return;
    }

    // colour picker: update label and artwork
    if (t.name === 'color' && t.closest('.pform')) {
      const f = t.closest('.pform');
      $('[data-cn]', f).textContent = t.dataset.name;
      const inModal = !!t.closest('#modal');
      const url = new URL(f.dataset.gallery, location.href);
      url.searchParams.set('color', t.value);
      if (inModal) url.searchParams.set('single', 1);
      const html = await (await fetch(url)).text();
      const target = inModal ? $('#qim') : $('#gal');
      if (target) target.innerHTML = html;
      return;
    }

    // checkout delivery option
    if (t.name === 'ship' && t.form?.id === 'cof') {
      const f = t.form, sub = +f.dataset.sub, cost = t.value === 'exp' ? +f.dataset.exp : +f.dataset.reg;
      const rp = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');
      $('#sumShip').textContent = cost ? rp(cost) : 'Free';
      $('#sumTotal').textContent = rp(sub + cost);
    }
  });

  /* ---------- live search ---------- */
  let st, sc;
  async function search() {
    const q = $('#q').value.trim();
    if (!q) { $('#sres').innerHTML = ''; return; }
    sc?.abort(); sc = new AbortController();
    try {
      const res = await fetch($('#srch form').action + '?q=' + encodeURIComponent(q), { headers: { 'X-Requested-With': 'XMLHttpRequest' }, signal: sc.signal });
      $('#sres').innerHTML = await res.text();
    } catch {}
  }
  $('#q').addEventListener('input', () => { clearTimeout(st); st = setTimeout(search, 160); });

  /* ---------- home: category preview + transparent header ---------- */
  for (const ev of ['mouseover', 'focusin']) document.addEventListener(ev, e => {
    const a = e.target.closest?.('[data-cp]');
    if (!a || a.classList.contains('on')) return;
    $$('[data-cp]').forEach(x => x.classList.toggle('on', x === a));
    $$('[data-cpv]').forEach(x => x.hidden = x.dataset.cpv !== a.dataset.cp);
  });
  if (body.classList.contains('home')) {
    const hdr = () => body.classList.toggle('ovr', scrollY < 40);
    addEventListener('scroll', hdr, { passive: true });
    hdr();
  }

  /* ---------- keyboard ---------- */
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeAll();
    const r = e.target.closest?.('.row');
    if (r && (e.key === 'ArrowRight' || e.key === 'ArrowLeft')) r.scrollBy({ left: (e.key === 'ArrowRight' ? 1 : -1) * r.clientWidth * .8, behavior: 'smooth' });
  });

  /* ---------- flash from a full page load ---------- */
  const tEl = $('#toast');
  if (tEl.dataset.flash) { try { toast(JSON.parse(tEl.dataset.flash)); } catch {} }
  if (tEl.hasAttribute('data-open-bag')) openD('#bagD');
})();
