/* Byraluxe: interactions. Progressive: the page is complete without JS except cart/forms. */
(function () {
  'use strict';
  var doc = document, root = doc.documentElement;
  var $ = function (s, c) { return (c || doc).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || doc).querySelectorAll(s)); };
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var S = window.Store;
  var ICON = function (id, cls) { return '<svg class="i ' + (cls || '') + '" aria-hidden="true"><use href="#' + id + '"/></svg>'; };
  var esc = function (s) { return String(s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); };

  /* ---------- smooth scroll + GSAP ---------- */
  var lenis = null, hasGsap = !!(window.gsap && window.ScrollTrigger);
  if (hasGsap) gsap.registerPlugin(ScrollTrigger);
  if (!reduce && window.Lenis && hasGsap) {
    lenis = new Lenis({ lerp: 0.09, wheelMultiplier: 0.95, smoothWheel: true });
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add(function (t) { lenis.raf(t * 1000); });
    gsap.ticker.lagSmoothing(0);
  }
  function lockScroll(on) { if (lenis) { on ? lenis.stop() : lenis.start(); } root.style.overflow = on ? 'hidden' : ''; }
  // in-page anchors with Lenis
  $$('a[href^="#"]').forEach(function (a) {
    a.addEventListener('click', function (e) {
      var id = a.getAttribute('href'); if (id.length < 2) return; var t = $(id); if (!t) return;
      e.preventDefault(); if (lenis) lenis.scrollTo(t, { offset: -80 }); else t.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth' });
      t.setAttribute('tabindex', '-1'); t.focus({ preventScroll: true });
    });
  });

  $$('a[href*="#"]:not([href^="#"])').forEach(function (a) {
    a.addEventListener('click', function (e) {
      if (a.pathname.replace(/\/index\.html$/, '/') !== location.pathname.replace(/\/index\.html$/, '/') || !a.hash) return;
      var t = $(a.hash); if (!t) return; e.preventDefault();
      if (lenis) lenis.scrollTo(t, { offset: -(parseInt(getComputedStyle(root).getPropertyValue('--hh'), 10) || 78) }); else t.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth' });
      history.replaceState(null, '', a.hash); menu(false);
    });
  });

  /* ---------- header ---------- */
  var header = $('.site-header');
  var hasHero = doc.body.classList.contains('has-hero');
  function headerState() {
    var y = window.scrollY || root.scrollTop;
    if (header && hasHero) header.classList.toggle('is-over', y < 60);
  }
  headerState(); window.addEventListener('scroll', headerState, { passive: true });

  /* ---------- mobile menu ---------- */
  var mm = $('#mobile-menu'), mmBtn = $('[data-menu]'), lastFocus = null;
  function menu(open) {
    if (!mm) return;
    mm.classList.toggle('is-open', open); mm.setAttribute('aria-hidden', open ? 'false' : 'true');
    if (mmBtn) mmBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    lockScroll(open);
    if (open) { lastFocus = mmBtn || doc.activeElement; var f = $('a, button', mm); setTimeout(function () { var c = $('[data-menu-close]', mm); c && c.focus(); }, 50); mm.removeAttribute('inert'); }
    else { mm.setAttribute('inert', ''); if (lastFocus) lastFocus.focus(); }
  }
  if (mm) { mm.setAttribute('inert', ''); }
  if (mmBtn) mmBtn.addEventListener('click', function () { menu(true); });
  $$('[data-menu-close]').forEach(function (b) { b.addEventListener('click', function () { menu(false); }); });
  $$('#mobile-menu a').forEach(function (a) { a.addEventListener('click', function () { menu(false); }); });

  /* ---------- reveals ---------- */
  function split(el) {
    var i = 0;
    (function walk(node) {
      Array.prototype.slice.call(node.childNodes).forEach(function (n) {
        if (n.nodeType === 3) {
          var frag = doc.createDocumentFragment();
          n.textContent.split(/(\s+)/).forEach(function (t) {
            if (!t) return;
            if (/^\s+$/.test(t)) frag.appendChild(doc.createTextNode(' '));
            else { var w = doc.createElement('span'); w.className = 'w'; var s = doc.createElement('span'); s.textContent = t; s.style.setProperty('--i', i++); w.appendChild(s); frag.appendChild(w); }
          });
          node.replaceChild(frag, n);
        } else if (n.nodeType === 1) walk(n);
      });
    })(el);
  }
  $$('[data-split]').forEach(function (el) { if (!el.querySelector('.w')) split(el); });
  var io = 'IntersectionObserver' in window ? new IntersectionObserver(function (es) {
    es.forEach(function (e) { if (e.isIntersecting) { (e.target._rev || e.target).classList.add('is-in'); io.unobserve(e.target); } });
  }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 }) : null;
  $$('[data-reveal],[data-split],.draw,.eyebrow').forEach(function (el) { io ? io.observe(el) : el.classList.add('is-in'); });
  // image frames start clipped to nothing, so watch their (visible) parent instead of the frame itself
  $$('[data-img]').forEach(function (el) { var host = el.parentElement || el; host._rev = el; io ? io.observe(host) : el.classList.add('is-in'); });
  // safety: never leave content hidden
  setTimeout(function () { $$('[data-reveal]:not(.is-in),[data-split]:not(.is-in),[data-img]:not(.is-in)').forEach(function (el) { var r = (el.hasAttribute('data-img') && el.parentElement ? el.parentElement : el).getBoundingClientRect(); if (r.top < innerHeight * 1.1) el.classList.add('is-in'); }); }, 2500);

  /* ---------- hero: images stay oversized inside their halves and drift together (never leaving a gap) ---------- */
  var hero = $('.hero');
  if (!(hero && hasGsap && !reduce)) root.classList.remove('hero-intro');
  if (hero && hasGsap && !reduce) {
    /* intro: images settle, logo mark rises, wordmark is revealed left to right, headline words and buttons follow */
    var mobileIntro = window.matchMedia('(max-width: 760px)').matches;
    var introDone = function () { root.classList.remove('hero-intro'); gsap.set('.hero__logo .word', { clearProps: 'clipPath' }); startHeroPointer(); };
    var intro = gsap.timeline({ defaults: { ease: 'expo.out' }, onComplete: introDone });
    intro.fromTo('.hero__half img', { scale: 1.22 }, { scale: 1, duration: 2.6, ease: 'power3.out' }, 0)
      .fromTo('.hero__seam', mobileIntro ? { opacity: 1, scaleX: 0 } : { opacity: 1, scaleY: 0 }, mobileIntro ? { scaleX: 1, duration: 1.8, ease: 'power3.inOut' } : { scaleY: 1, duration: 1.8, ease: 'power3.inOut' }, 0.15)
      .fromTo('.site-header .nav a, .header-icons > *', { autoAlpha: 0, y: -14 }, { autoAlpha: 1, y: 0, duration: 1, stagger: 0.06 }, 0.5)
      .fromTo('.hero__logo .mark', { autoAlpha: 0, y: 40, scale: 0.84 }, { autoAlpha: 1, y: 0, scale: 1, duration: 1.5 }, 0.35)
      .fromTo('.hero__logo .word', { autoAlpha: 0, clipPath: 'inset(0 100% 0 0)', scale: 1.06 }, { autoAlpha: 1, clipPath: 'inset(0 0% 0 0)', scale: 1, duration: 1.7, ease: 'power4.out' }, 0.6)
      .fromTo('.hero__copy .eyebrow', { autoAlpha: 0, y: 14 }, { autoAlpha: 1, y: 0, duration: 1 }, 1.15)
      .fromTo('.hero__copy h1 .w > span', { yPercent: 115, autoAlpha: 0 }, { yPercent: 0, autoAlpha: 1, duration: 1.25, stagger: 0.07 }, 1.25)
      .fromTo('.hero__cta .btn', { autoAlpha: 0, y: 28 }, { autoAlpha: 1, y: 0, duration: 1.05, stagger: 0.12 }, 1.7);
    // gentle pointer parallax once the intro has finished (fine pointers only)
    var startHeroPointer = function () {
      if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;
      var lx = gsap.quickTo('.hero__logo', 'x', { duration: 1.4, ease: 'power3.out' }), ly = gsap.quickTo('.hero__logo', 'y', { duration: 1.4, ease: 'power3.out' });
      var imgs = $$('.hero__half img').map(function (im) { return gsap.quickTo(im, 'x', { duration: 1.8, ease: 'power3.out' }); });
      hero.addEventListener('pointermove', function (e) {
        var nx = e.clientX / innerWidth - 0.5, ny = e.clientY / innerHeight - 0.5;
        lx(-nx * 26); ly(-ny * 16); imgs.forEach(function (q) { q(nx * 22); });
      });
      hero.addEventListener('pointerleave', function () { lx(0); ly(0); imgs.forEach(function (q) { q(0); }); });
    };
  }
  if (hero && hasGsap && !reduce) {
    gsap.to('.hero__half img', { yPercent: 6, ease: 'none', scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: true } });
    gsap.to('.hero__logo', { yPercent: -8, opacity: 0, ease: 'none', scrollTrigger: { trigger: hero, start: '8% top', end: '78% top', scrub: true } });
    gsap.to('.hero__copy', { yPercent: -10, opacity: 0, ease: 'none', scrollTrigger: { trigger: hero, start: '20% top', end: '82% top', scrub: true } });
  }
  // gentle parallax on marked images
  if (hasGsap && !reduce) {
    $$('[data-parallax]').forEach(function (el) {
      var amt = parseFloat(el.getAttribute('data-parallax')) || 8;
      gsap.fromTo(el, { yPercent: -amt }, { yPercent: amt, ease: 'none', scrollTrigger: { trigger: el.parentElement, start: 'top bottom', end: 'bottom top', scrub: true } });
    });
    var fb = $('.fillband__txt');
    if (fb) gsap.fromTo(fb, { backgroundPosition: '40% 70%' }, { backgroundPosition: '60% 92%', ease: 'none', scrollTrigger: { trigger: fb, start: 'top bottom', end: 'bottom top', scrub: true } });
  }

  /* ---------- carousels ---------- */
  $$('[data-carousel]').forEach(function (c) {
    var tr = $('.track', c), prev = $('[data-prev]', c.closest('section') || c), next = $('[data-next]', c.closest('section') || c), cnt = $('[data-count]', c.closest('section') || c);
    if (!tr) return;
    function step() { var a = tr.children[0]; return a ? a.getBoundingClientRect().width + 16 : 300; }
    function upd() {
      if (prev) prev.disabled = tr.scrollLeft < 8;
      if (next) next.disabled = tr.scrollLeft + tr.clientWidth >= tr.scrollWidth - 8;
      if (cnt) { var i = Math.round(tr.scrollLeft / step()) + 1; cnt.textContent = Math.min(i, tr.children.length) + ' / ' + tr.children.length; }
    }
    if (prev) prev.addEventListener('click', function () { tr.scrollBy({ left: -step(), behavior: reduce ? 'auto' : 'smooth' }); });
    if (next) next.addEventListener('click', function () { tr.scrollBy({ left: step(), behavior: reduce ? 'auto' : 'smooth' }); });
    tr.addEventListener('scroll', upd, { passive: true }); window.addEventListener('resize', upd); upd();
    tr.addEventListener('keydown', function (e) { if (e.key === 'ArrowRight') { e.preventDefault(); tr.scrollBy({ left: step(), behavior: 'smooth' }); } if (e.key === 'ArrowLeft') { e.preventDefault(); tr.scrollBy({ left: -step(), behavior: 'smooth' }); } });
    // drag to scroll with a mouse
    var down = false, sx = 0, sl = 0, moved = false;
    tr.addEventListener('pointerdown', function (e) { if (e.pointerType !== 'mouse') return; down = true; moved = false; sx = e.clientX; sl = tr.scrollLeft; });
    window.addEventListener('pointermove', function (e) { if (!down) return; var dx = e.clientX - sx; if (Math.abs(dx) > 4) { moved = true; tr.style.scrollSnapType = 'none'; tr.scrollLeft = sl - dx; } });
    window.addEventListener('pointerup', function () { if (down) { down = false; tr.style.scrollSnapType = ''; } });
    tr.addEventListener('click', function (e) { if (moved) { e.preventDefault(); e.stopPropagation(); moved = false; } }, true);
  });

  /* ---------- ritual list ---------- */
  var rl = $('[data-ritual]');
  if (rl) {
    var items = $$('.ritem', rl), imgs = $$('.rimg', rl.closest('section')), chip = $('.rchip b', rl.closest('section')), chipImg = $('.rchip img', rl.closest('section'));
    var cur = -1, timer = null, paused = false, DUR = 6500;
    function show(i) {
      if (i === cur) return; cur = i;
      items.forEach(function (it, k) { it.classList.toggle('is-active', k === i); $('.ritem__btn', it).setAttribute('aria-expanded', k === i ? 'true' : 'false'); it.style.setProperty('--rule', DUR + 'ms'); });
      imgs.forEach(function (im, k) { im.classList.toggle('is-active', k === i); });
      var it = items[i]; if (chip) chip.textContent = it.getAttribute('data-name'); if (chipImg) { chipImg.src = it.getAttribute('data-thumb'); }
    }
    function loop() { clearInterval(timer); if (reduce) return; timer = setInterval(function () { if (!paused) { var n = (cur + 1) % items.length; restartRule(n); } }, DUR); }
    function restartRule(n) { var it = items[n]; cur = -1; items.forEach(function (x) { x.classList.remove('is-active'); }); void it.offsetWidth; show(n); }
    items.forEach(function (it, k) {
      it.addEventListener('mouseenter', function () { paused = true; if (cur !== k) { cur = -1; show(k); } });
      it.addEventListener('mouseleave', function () { paused = false; });
      it.addEventListener('focusin', function () { paused = true; show(k); });
      it.addEventListener('focusout', function () { paused = false; });
      it.addEventListener('click', function () { show(k); });
    });
    show(0); loop();
  }


  /* ---------- toast ---------- */
  var toastEl = $('#toast'), toastT;
  function toast(msg) {
    if (!toastEl) return; toastEl.querySelector('span').textContent = msg; toastEl.classList.add('is-on');
    clearTimeout(toastT); toastT = setTimeout(function () { toastEl.classList.remove('is-on'); }, 2800);
  }

  /* ---------- cart UI (WooCommerce session cart) ---------- */
  var BXC = window.BX || {}, L = BXC.labels || {};
  var drawer = $('#drawer'), scrim = $('#scrim'), drawerOpener = null;
  function lineHTML(l) {
    return '<li class="line" data-key="' + esc(l.key) + '"><a href="' + esc(l.url) + '"><img src="' + esc(l.img) + '" alt="' + esc(l.alt) + '" width="84" height="84"></a>' +
      '<div><h3><a href="' + esc(l.url) + '">' + esc(l.name) + '</a></h3><div class="line__meta">' + esc(l.meta) + (l.variant ? ' &middot; Fragrance: ' + esc(l.variant) : '') + '</div>' +
      '<div class="qty" role="group" aria-label="Quantity for ' + esc(l.name) + '"><button type="button" data-dec aria-label="Decrease quantity">' + ICON('i-minus') + '</button><output aria-live="polite">' + l.qty + '</output><button type="button" data-inc aria-label="Increase quantity">' + ICON('i-plus') + '</button></div>' +
      '<button type="button" class="line__rm" data-rm>Remove</button></div>' +
      '<div class="line__price">' + esc(l.total) + '</div></li>';
  }
  function bindLines(scope) {
    $$('.line', scope).forEach(function (li) {
      var key = li.getAttribute('data-key');
      var q = function () { var l = S.cart().filter(function (x) { return x.key === key; })[0]; return l ? l.qty : 0; };
      li.querySelector('[data-inc]').addEventListener('click', function () { S.set(key, q() + 1); });
      li.querySelector('[data-dec]').addEventListener('click', function () { S.set(key, q() - 1); });
      li.querySelector('[data-rm]').addEventListener('click', function () { S.remove(key); });
    });
  }
  function renderDrawer() {
    var body = $('#drawer-body'), foot = $('#drawer-foot'); if (!body) return;
    var c = S.cart();
    if (!c.length) {
      body.innerHTML = '<div class="empty">' + ICON('i-bag', 'i--lg') + '<h2>' + esc(L.bagEmptyTitle || 'Your bag is empty') + '</h2><p>' + esc(L.bagEmptyText || '') + '</p><a class="btn btn--dark" href="' + esc(BXC.shop || '/') + '">' + esc(L.bagEmptyButton || 'Shop') + '</a></div>';
      foot.hidden = true; return;
    }
    body.innerHTML = '<ul>' + c.map(lineHTML).join('') + '</ul>'; bindLines(body);
    foot.hidden = false; $('#drawer-sub').textContent = S.subtotal();
  }
  function openDrawer(el) {
    if (!drawer) return; drawerOpener = el || doc.activeElement; renderDrawer();
    drawer.classList.add('is-open'); scrim.classList.add('is-on'); drawer.removeAttribute('inert'); drawer.setAttribute('aria-hidden', 'false'); lockScroll(true);
    setTimeout(function () { var c = $('[data-drawer-close]', drawer); c && c.focus(); }, 60);
  }
  function closeDrawer() {
    if (!drawer || !drawer.classList.contains('is-open')) return;
    drawer.classList.remove('is-open'); scrim.classList.remove('is-on'); drawer.setAttribute('inert', ''); drawer.setAttribute('aria-hidden', 'true'); lockScroll(false);
    if (drawerOpener) drawerOpener.focus();
  }
  if (drawer) { drawer.setAttribute('inert', ''); }
  $$('[data-open-cart]').forEach(function (b) { b.addEventListener('click', function (e) { if (doc.body.classList.contains('woocommerce-cart')) return; e.preventDefault(); openDrawer(b); }); });
  $$('[data-drawer-close]').forEach(function (b) { b.addEventListener('click', closeDrawer); });
  if (scrim) scrim.addEventListener('click', function () { closeDrawer(); });
  doc.addEventListener('keydown', function (e) { if (e.key === 'Escape') { closeDrawer(); menu(false); closeLb(); } });
  // trap focus inside drawer
  doc.addEventListener('keydown', function (e) {
    if (e.key !== 'Tab' || !drawer || !drawer.classList.contains('is-open')) return;
    var f = $$('a[href],button:not([disabled])', drawer).filter(function (x) { return x.offsetParent !== null; }); if (!f.length) return;
    var a = f[0], z = f[f.length - 1];
    if (e.shiftKey && doc.activeElement === a) { e.preventDefault(); z.focus(); } else if (!e.shiftKey && doc.activeElement === z) { e.preventDefault(); a.focus(); }
  });

  function refreshBag() {
    var n = S.count();
    $$('.bag-count').forEach(function (b) { b.textContent = n; b.classList.toggle('has', n > 0); });
    $$('[data-open-cart]').forEach(function (b) { b.setAttribute('aria-label', 'Open bag, ' + n + ' item' + (n === 1 ? '' : 's')); });
    $$('[data-wish]').forEach(function (b) { var on = S.wish().indexOf(b.getAttribute('data-wish')) >= 0; b.setAttribute('aria-pressed', on ? 'true' : 'false'); });
    if (drawer && drawer.classList.contains('is-open')) renderDrawer();
  }
  doc.addEventListener('bx:change', refreshBag);
  // keep the badge right when WooCommerce updates its own cart page
  if (window.jQuery) { window.jQuery(doc.body).on('updated_cart_totals removed_from_cart wc_cart_emptied added_to_cart', function () { S.refresh(); }); }

  // returns the chosen fragrance id, '' when the product has none, or null (and shows an error) when one is required
  function chosenFrag(b) {
    var sel = b.getAttribute('data-frag-from'); if (!sel) return '';
    var fs = $(sel); if (!fs) return '';
    var r = $('input:checked', fs);
    if (r) { var er = $('.err', fs); if (er) er.textContent = ''; return r.value; }
    var er2 = $('.err', fs); if (er2) er2.textContent = 'Please choose a fragrance first.';
    if (b.hasAttribute('data-frag-scroll')) { if (lenis) lenis.scrollTo(fs, { offset: -120 }); else fs.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'center' }); }
    var f = $('input', fs); if (f) f.focus({ preventScroll: !b.hasAttribute('data-frag-scroll') ? false : true });
    return null;
  }
  $$('[data-frag] input').forEach(function (i) { i.addEventListener('change', function () { var er = $('.err', i.closest('fieldset')); if (er) er.textContent = ''; }); });
  function fragLabel(p, v) { var x = p && p.variants && p.variants.filter(function (y) { return y.id === v; })[0]; return x ? ' (' + x.label + ')' : ''; }
  $$('[data-add]').forEach(function (b) {
    b.addEventListener('click', function () {
      var id = b.getAttribute('data-add'), q = 1, qe = b.getAttribute('data-qty-from') && $(b.getAttribute('data-qty-from'));
      if (qe) q = parseInt(qe.textContent, 10) || 1;
      var v = chosenFrag(b); if (v === null) return;
      b.disabled = true;
      S.add(id, q, v || undefined).then(function (j) {
        b.disabled = false;
        var p = S.products[id];
        if (!j || !j.ok) { toast((j && j.message) || 'This could not be added to your bag.'); return; }
        toast((p ? p.name : 'Item') + fragLabel(p, v) + ' added to bag');
        if (b.hasAttribute('data-open')) openDrawer(b);
      });
    });
  });
  $$('[data-wish]').forEach(function (b) {
    b.addEventListener('click', function () { var on = S.toggleWish(b.getAttribute('data-wish')); toast(on ? 'Saved to your wishlist (this browser only)' : 'Removed from wishlist'); });
  });

  /* ---------- quick view ---------- */
  var qv = $('#qv');
  $$('[data-qv]').forEach(function (b) {
    b.addEventListener('click', function () {
      var p = S.products[b.getAttribute('data-qv')];
      if (!p) return;
      if (!qv || !qv.showModal) { location.href = p.url; return; }
      $('.qv__img img', qv).src = p.img; $('.qv__img img', qv).alt = p.alt;
      $('#qv-title', qv).textContent = p.name; $('#qv-lead', qv).textContent = p.lead; $('#qv-price', qv).textContent = p.money + (p.size ? '  ·  ' + p.size : '');
      $('#qv-tags', qv).textContent = (p.tagline || []).join('  ✦  ');
      var add = $('#qv-add', qv); add.setAttribute('data-id', p.id); add.disabled = p.stock === false; $('#qv-more', qv).href = p.url;
      var fz = $('#qv-frag', qv); fz.hidden = !p.variants; $('#qv-err', qv).textContent = '';
      $('#qv-frag-opts', qv).innerHTML = p.variants ? p.variants.map(function (v) { return '<label class="frag__opt"><input type="radio" name="qvfrag" value="' + esc(v.id) + '"' + (v.stock === false ? ' disabled' : '') + '><span><b>' + esc(v.label) + '</b><small>' + esc(v.note) + '</small></span></label>'; }).join('') : '';
      qv.showModal(); lockScroll(true);
    });
  });
  if (qv) {
    $('#qv-add', qv).addEventListener('click', function () {
      var btn = this, id = btn.getAttribute('data-id'), p = S.products[id], v = '';
      if (p.variants) { var r = $('input:checked', qv); if (!r) { $('#qv-err', qv).textContent = 'Please choose a fragrance first.'; var f = $('#qv-frag-opts input', qv); if (f) f.focus(); return; } v = r.value; }
      btn.disabled = true;
      S.add(id, 1, v || undefined).then(function (j) {
        btn.disabled = false;
        if (!j || !j.ok) { $('#qv-err', qv).textContent = (j && j.message) || 'This could not be added to your bag.'; return; }
        qv.close(); toast(p.name + fragLabel(p, v) + ' added to bag');
      });
    });
    $('[data-qv-close]', qv).addEventListener('click', function () { qv.close(); });
    qv.addEventListener('close', function () { lockScroll(false); });
    qv.addEventListener('click', function (e) { if (e.target === qv) qv.close(); });
  }

  /* ---------- lightbox ---------- */
  var lb = $('#lb'), lbOpener = null;
  function openLb(src, alt, el) { if (!lb) return; lbOpener = el; $('img', lb).src = src; $('img', lb).alt = alt || ''; lb.classList.add('is-on'); lb.removeAttribute('inert'); lockScroll(true); setTimeout(function () { $('button', lb).focus(); }, 40); }
  function closeLb() { if (!lb || !lb.classList.contains('is-on')) return; lb.classList.remove('is-on'); lb.setAttribute('inert', ''); lockScroll(false); if (lbOpener) lbOpener.focus(); }
  if (lb) { lb.setAttribute('inert', ''); $('button', lb).addEventListener('click', closeLb); lb.addEventListener('click', function (e) { if (e.target === lb) closeLb(); }); }
  $$('[data-lightbox]').forEach(function (b) { b.addEventListener('click', function () { openLb(b.getAttribute('data-lightbox'), b.getAttribute('data-alt'), b); }); });

  /* ---------- product page ---------- */
  var stage = $('.stage');
  if (stage) {
    var main = $('img', stage), thumbs = $$('.thumb');
    thumbs.forEach(function (t) {
      t.addEventListener('click', function () {
        thumbs.forEach(function (x) { x.setAttribute('aria-current', 'false'); }); t.setAttribute('aria-current', 'true');
        main.classList.add('is-out'); var src = t.getAttribute('data-src'), alt = t.getAttribute('data-alt');
        setTimeout(function () { main.removeAttribute('srcset'); main.src = src; main.alt = alt; main.classList.remove('is-out'); }, 280);
      });
    });
    stage.addEventListener('click', function () { stage.classList.toggle('is-zoom'); });
    stage.addEventListener('pointermove', function (e) { var r = stage.getBoundingClientRect(); stage.style.setProperty('--zx', ((e.clientX - r.left) / r.width * 100) + '%'); stage.style.setProperty('--zy', ((e.clientY - r.top) / r.height * 100) + '%'); });
    stage.addEventListener('pointerleave', function () { stage.classList.remove('is-zoom'); });
  }
  $$('[data-qty]').forEach(function (q) {
    var out = $('output', q), v = 1, max = BXC.max || 20;
    $('[data-dec]', q).addEventListener('click', function () { v = Math.max(1, v - 1); out.textContent = v; });
    $('[data-inc]', q).addEventListener('click', function () { v = Math.min(max, v + 1); out.textContent = v; });
  });
  var buyNow = $('[data-buy-now]');
  if (buyNow) buyNow.addEventListener('click', function () {
    var id = buyNow.getAttribute('data-buy-now'); var qe = $('#pqty'); var v = chosenFrag(buyNow); if (v === null) return;
    buyNow.disabled = true;
    S.add(id, qe ? parseInt(qe.textContent, 10) || 1 : 1, v || undefined).then(function (j) {
      buyNow.disabled = false;
      if (j && j.ok) location.href = BXC.checkout || BXC.cart; else toast((j && j.message) || 'This could not be added to your bag.');
    });
  });
  var sticky = $('.stickybuy'), anchor = $('[data-buy-anchor]');
  if (sticky && anchor && 'IntersectionObserver' in window) {
    doc.body.classList.add('has-sticky');
    new IntersectionObserver(function (es) { sticky.classList.toggle('is-on', !es[0].isIntersecting && es[0].boundingClientRect.top < 0); }).observe(anchor);
  }

  /* ---------- shop filters + ingredient tabs (links still work without JS) ---------- */
  $$('[data-filter-group]').forEach(function (g) {
    var chips = $$('.chip', g), targets = $$(g.getAttribute('data-filter-group'));
    chips.forEach(function (c) {
      c.addEventListener('click', function (e) {
        e.preventDefault();
        chips.forEach(function (x) { x.setAttribute('aria-pressed', x === c ? 'true' : 'false'); });
        var v = c.getAttribute('data-v');
        targets.forEach(function (t) { var m = v === 'all' || (t.getAttribute('data-cat') || '').split(' ').indexOf(v) >= 0; t.hidden = !m; });
        var live = $('[data-live]'); if (live) live.textContent = targets.filter(function (t) { return !t.hidden; }).length + ' products shown';
      });
    });
  });

  /* ---------- FAQ accordion: opening one closes the others ---------- */
  var faqs = $$('.acc details');
  faqs.forEach(function (d) {
    d.addEventListener('toggle', function () { if (d.open) faqs.forEach(function (o) { if (o !== d) o.open = false; }); });
  });

  /* ---------- search (products and pages, live from WordPress) ---------- */
  var sd = $('#search'), sq = $('#search-q'), sr = $('#search-res'), stimer = null;
  function renderSearch(hits, q) {
    if (!sr) return;
    sr.innerHTML = hits.length ? hits.map(function (x) { return '<li><a href="' + esc(x.u) + '"><span>' + esc(x.t) + '</span><small>' + esc(x.g) + '</small>' + ICON('i-arrow', 'i--sm') + '</a></li>'; }).join('') : '<li class="srch__none">No matches for “' + esc(q) + '”. Try “serum”, “shea” or “faq”.</li>';
  }
  function runSearch(q) {
    q = (q || '').trim();
    if (!S.url) return;
    fetch(S.url('bx_search') + '&q=' + encodeURIComponent(q), { credentials: 'same-origin' }).then(function (r) { return r.json(); }).then(function (j) { renderSearch(j || [], q); }).catch(function () { renderSearch([], q); });
  }
  $$('[data-open-search]').forEach(function (b) {
    b.addEventListener('click', function () {
      if (!sd || !sd.showModal) { location.href = BXC.shop || '/'; return; }
      sq.value = ''; runSearch(''); sd.showModal(); lockScroll(true); setTimeout(function () { sq.focus(); }, 30);
    });
  });
  if (sd) {
    sq.addEventListener('input', function () { clearTimeout(stimer); stimer = setTimeout(function () { runSearch(sq.value); }, 180); });
    sq.addEventListener('keydown', function (e) { if (e.key === 'Enter') { var a = $('a', sr); if (a) { e.preventDefault(); location.href = a.href; } } });
    sd.addEventListener('close', function () { lockScroll(false); });
    sd.addEventListener('click', function (e) { if (e.target === sd) sd.close(); });
  }

  /* ---------- tabs ---------- */
  $$('[role="tablist"]').forEach(function (tl) {
    var tabs = $$('[role="tab"]', tl);
    tabs.forEach(function (t) {
      t.addEventListener('click', function () {
        tabs.forEach(function (x) { var on = x === t; x.setAttribute('aria-selected', on ? 'true' : 'false'); var p = $('#' + x.getAttribute('aria-controls')); if (p) p.hidden = !on; });
      });
    });
  });

  S.refresh(); refreshBag();
  window.addEventListener('load', function () { if (hasGsap) ScrollTrigger.refresh(); });
})();
