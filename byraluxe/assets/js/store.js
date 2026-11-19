/* Byraluxe store client: the cart lives in WooCommerce (session cart via wc-ajax); the wishlist is stored in this browser. */
(function () {
  var C = window.BX || {};
  var P = C.products || {};
  var state = { lines: [], count: 0, subtotal: '' };
  var mem = {};
  function read(k, d) { try { var v = localStorage.getItem(k); return v ? JSON.parse(v) : d; } catch (e) { return mem[k] || d; } }
  function write(k, v) { try { localStorage.setItem(k, JSON.stringify(v)); } catch (e) { mem[k] = v; } }
  function url(ep) { return (C.wc || '').replace('%%endpoint%%', ep); }
  function post(ep, data) {
    var body = new URLSearchParams();
    Object.keys(data).forEach(function (k) { body.append(k, data[k]); });
    body.append('nonce', C.nonce || '');
    return fetch(url(ep), { method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, body: body.toString() })
      .then(function (r) { return r.json(); })
      .then(apply)
      .catch(function () { return { ok: false, message: 'Could not reach the store. Please try again.' }; });
  }
  function apply(j) {
    if (j && j.lines) { state.lines = j.lines; state.count = j.count; state.subtotal = j.subtotal; Store.emit(); }
    return j;
  }
  var Store = {
    products: P,
    url: url,
    cart: function () { return state.lines; },
    count: function () { return state.count; },
    subtotal: function () { return state.subtotal; },
    refresh: function () {
      if (!C.wc) return Promise.resolve();
      return fetch(url('bx_cart'), { credentials: 'same-origin' }).then(function (r) { return r.json(); }).then(apply).catch(function () {});
    },
    // slug of the product, quantity, fragrance id (slug of the fragrance label) for products with variants
    add: function (slug, qty, frag) {
      var p = P[slug], vid = 0;
      if (!p) return Promise.resolve({ ok: false, message: 'This product is not available.' });
      if (p.variants) { var v = p.variants.filter(function (x) { return x.id === frag; })[0]; vid = v ? v.vid : 0; }
      return post('bx_add', { product_id: p.pid, variation_id: vid, qty: qty || 1 });
    },
    set: function (key, qty) { return post('bx_set', { key: key, qty: qty }); },
    remove: function (key) { return Store.set(key, 0); },
    wish: function () { return read('bx-wish', []); },
    toggleWish: function (id) { var w = Store.wish(), i = w.indexOf(id); if (i >= 0) w.splice(i, 1); else w.push(id); write('bx-wish', w); Store.emit(); return i < 0; },
    emit: function () { document.dispatchEvent(new CustomEvent('bx:change')); },
  };
  window.Store = Store;
})();
