/**
 * AC Service Experts Setup: runs the content import in small steps
 * (images → pages → posts → menus/settings) and shows progress.
 */
(function () {
  'use strict';

  var cfg = window.acseImport;
  var form = document.getElementById('acse-import-form');
  if (!cfg || !form) return;

  var box = document.getElementById('acse-import-progress');
  var bar = document.getElementById('acse-import-bar');
  var msg = document.getElementById('acse-import-message');
  var log = document.getElementById('acse-import-log');

  var IMAGE_BATCH = 2; // Generating image sizes is the slow part.
  var POST_BATCH = 8;

  function line(text) {
    var li = document.createElement('li');
    li.textContent = text;
    if (text.charAt(0) === '!') li.style.color = '#b32d2e';
    log.appendChild(li);
    log.scrollTop = log.scrollHeight;
  }

  function call(params) {
    var body = new FormData();
    body.append('action', 'acse_import_step');
    body.append('nonce', cfg.nonce);
    Object.keys(params).forEach(function (k) { body.append(k, params[k]); });
    return fetch(cfg.ajaxUrl, { method: 'POST', body: body, credentials: 'same-origin' })
      .then(function (r) {
        return r.json().catch(function () {
          throw new Error('The server returned an unexpected response (HTTP ' + r.status + '). It may have run out of time or memory.');
        });
      })
      .then(function (res) {
        if (!res || !res.success) throw new Error((res && res.data && res.data.message) || 'Request failed.');
        (res.data.log || []).forEach(line);
      });
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    var opt = {};
    Array.prototype.forEach.call(form.querySelectorAll('input[type=checkbox]'), function (input) {
      opt[input.name] = input.checked ? '1' : '';
    });

    // Build the list of requests.
    var tasks = [];
    var i;
    if (opt.images) {
      for (i = 0; i < cfg.images; i += IMAGE_BATCH) tasks.push({ label: cfg.i18n.images, step: 'images', offset: i, limit: IMAGE_BATCH });
    }
    if (opt.pages) tasks.push({ label: cfg.i18n.pages, step: 'pages' });
    if (opt.posts) {
      for (i = 0; i < cfg.posts; i += POST_BATCH) tasks.push({ label: cfg.i18n.posts, step: 'posts', offset: i, limit: POST_BATCH });
    }
    tasks.push({ label: cfg.i18n.settings, step: 'settings' });

    form.querySelector('button[type=submit]').disabled = true;
    box.hidden = false;
    log.innerHTML = '';
    bar.value = 0;

    var done = 0;
    function next() {
      if (done >= tasks.length) {
        bar.value = 100;
        msg.innerHTML = '<strong>' + cfg.i18n.done + '</strong>';
        form.querySelector('button[type=submit]').disabled = false;
        return;
      }
      var t = tasks[done];
      msg.textContent = cfg.i18n.running + ' (' + t.label + ')';
      var params = { step: t.step, offset: t.offset || 0, limit: t.limit || 1, overwrite: opt.overwrite,
        menus: opt.menus, reading: opt.reading, permalinks: opt.permalinks, samples: opt.samples };
      call(params)
        .then(function () {
          done += 1;
          bar.value = Math.round((done / tasks.length) * 100);
          next();
        })
        .catch(function (err) {
          line('! ' + err.message);
          msg.innerHTML = '<strong style="color:#b32d2e">' + cfg.i18n.failed + '</strong>';
          form.querySelector('button[type=submit]').disabled = false;
        });
    }
    next();
  });
})();
