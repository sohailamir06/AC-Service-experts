/**
 * AC Service Experts — site behaviour
 * Vanilla JS, no dependencies. Each feature is an isolated init function.
 */
(function () {
  'use strict';

  document.documentElement.classList.add('js');

  /** Adds a shadow to the sticky header once the page is scrolled. */
  function initStickyHeader() {
    var header = document.querySelector('[data-header]');
    if (!header) return;
    var update = function () { header.classList.toggle('is-scrolled', window.scrollY > 8); };
    update();
    window.addEventListener('scroll', update, { passive: true });
  }

  /** Mobile navigation drawer (hamburger). */
  function initMobileNav() {
    var toggle = document.querySelector('[data-nav-toggle]');
    var nav = document.querySelector('[data-nav]');
    if (!toggle || !nav) return;

    var setOpen = function (open) {
      nav.classList.toggle('is-open', open);
      document.body.classList.toggle('nav-open', open);
      toggle.setAttribute('aria-expanded', String(open));
      toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    };

    toggle.addEventListener('click', function () {
      setOpen(toggle.getAttribute('aria-expanded') !== 'true');
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && nav.classList.contains('is-open')) { setOpen(false); toggle.focus(); }
    });

    window.matchMedia('(min-width: 961px)').addEventListener('change', function (mq) {
      if (mq.matches) setOpen(false);
    });
  }

  /** Dropdown sub-menus: click/tap + keyboard support (hover handled in CSS on desktop). */
  function initDropdowns() {
    var items = document.querySelectorAll('[data-dropdown]');
    items.forEach(function (item) {
      var button = item.querySelector('button');
      if (!button) return;
      button.addEventListener('click', function (e) {
        e.stopPropagation();
        var open = !item.classList.contains('is-open');
        items.forEach(function (other) {
          other.classList.remove('is-open');
          var b = other.querySelector('button');
          if (b) b.setAttribute('aria-expanded', 'false');
        });
        item.classList.toggle('is-open', open);
        button.setAttribute('aria-expanded', String(open));
      });
    });
    document.addEventListener('click', function () {
      items.forEach(function (item) {
        item.classList.remove('is-open');
        var b = item.querySelector('button');
        if (b) b.setAttribute('aria-expanded', 'false');
      });
    });
  }

  /** Fades sections in as they enter the viewport. */
  function initReveal() {
    var els = document.querySelectorAll('[data-reveal]');
    if (!('IntersectionObserver' in window)) {
      els.forEach(function (el) { el.classList.add('is-visible'); });
      return;
    }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) { entry.target.classList.add('is-visible'); io.unobserve(entry.target); }
      });
    }, { rootMargin: '0px 0px -10% 0px' });
    els.forEach(function (el) { io.observe(el); });
  }


  /**
   * Quote form: inline validation with accessible messages.
   * If the form has data-ajax, it is sent with fetch() and the result shown in place (static site);
   * otherwise the browser submits normally (WordPress).
   */
  function initQuoteForm() {
    var form = document.querySelector('[data-quote-form]');
    if (!form) return;
    var status = document.querySelector('[data-form-status]');
    var button = form.querySelector('[data-submit]');
    var buttonLabel = button ? button.textContent : '';
    var ts = form.querySelector('[data-form-ts]');
    if (ts && !ts.value) ts.value = Math.floor(Date.now() / 1000);

    function errorFor(field) {
      var id = field.getAttribute('aria-describedby');
      return id ? document.getElementById(id) : null;
    }
    function check(field) {
      var value = field.type === 'checkbox' ? field.checked : field.value.trim();
      var ok = true;
      if (field.required && !value) ok = false;
      if (ok && field.value && field.pattern && !new RegExp('^(?:' + field.pattern + ')$').test(field.value.trim())) ok = false;
      if (ok && field.type === 'email' && field.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value.trim())) ok = false;
      if (ok && field.type === 'tel' && field.value.replace(/\D/g, '').length < 10) ok = false;
      var err = errorFor(field);
      if (err) err.hidden = ok;
      if (ok) field.removeAttribute('aria-invalid'); else field.setAttribute('aria-invalid', 'true');
      return ok;
    }
    function showStatus(type, text) {
      if (!status) return;
      status.innerHTML = '';
      var p = document.createElement('p');
      p.className = 'form-status__msg form-status__msg--' + type;
      p.textContent = text;
      status.appendChild(p);
      status.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    // Result passed back in the URL after a normal (non-JavaScript) submit on the static site.
    var result = new URLSearchParams(window.location.search).get('quote');
    if (status && !status.textContent.trim() && result === 'sent') showStatus('success', 'Thank you! Your request has been sent. We will contact you shortly.');
    if (status && !status.textContent.trim() && result === 'error') showStatus('error', 'Sorry, your request could not be sent. Please call us at (786) 284-5955.');

    var fields = form.querySelectorAll('input[aria-describedby], select[aria-describedby]');
    fields.forEach(function (field) {
      field.addEventListener('blur', function () { if (field.value || field.getAttribute('aria-invalid')) check(field); });
      field.addEventListener('change', function () { if (field.getAttribute('aria-invalid')) check(field); });
    });

    form.addEventListener('submit', function (e) {
      var firstInvalid = null;
      fields.forEach(function (field) { if (!check(field) && !firstInvalid) firstInvalid = field; });
      if (firstInvalid) { e.preventDefault(); firstInvalid.focus(); return; }
      if (!form.hasAttribute('data-ajax') || !window.fetch) return; // Normal submit.

      e.preventDefault();
      if (button) { button.disabled = true; button.textContent = 'Sending…'; }
      // getAttribute: the WordPress form has an input named "action", which hides form.action.
      fetch(form.getAttribute('action'), { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } })
        .then(function (r) { return r.json().catch(function () { return { ok: false }; }); })
        .then(function (data) {
          if (data && data.ok) {
            form.reset();
            showStatus('success', 'Thank you! Your request has been sent. We will contact you shortly.');
          } else {
            showStatus('error', (data && data.message) || 'Sorry, your request could not be sent. Please call us at (786) 284-5955.');
          }
        })
        .catch(function () { showStatus('error', 'Sorry, your request could not be sent. Please call us at (786) 284-5955.'); })
        .then(function () { if (button) { button.disabled = false; button.textContent = buttonLabel; } });
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    initStickyHeader();
    initMobileNav();
    initDropdowns();
    initReveal();
    initQuoteForm();
  });
})();
