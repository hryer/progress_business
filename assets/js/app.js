/* Progress Business — small progressive enhancements (no dependencies). */
(function () {
  'use strict';

  function ready(fn) {
    if (document.readyState !== 'loading') fn();
    else document.addEventListener('DOMContentLoaded', fn);
  }

  ready(function () {
    /* Mobile navigation toggle (public header and admin sidebar). */
    document.querySelectorAll('[aria-controls].nav-toggle').forEach(function (btn) {
      var host = btn.closest('[data-nav-host]') || document.body;
      btn.addEventListener('click', function () {
        var open = btn.getAttribute('aria-expanded') !== 'true';
        btn.setAttribute('aria-expanded', String(open));
        host.classList.toggle('nav-open', open);
      });
      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && host.classList.contains('nav-open')) {
          host.classList.remove('nav-open');
          btn.setAttribute('aria-expanded', 'false');
          btn.focus();
        }
      });
    });

    /* "Fill" buttons on the demo login boxes: data-fill='{"#id":"value"}'. */
    document.querySelectorAll('[data-fill]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var map = JSON.parse(btn.getAttribute('data-fill'));
        Object.keys(map).forEach(function (sel) {
          var el = document.querySelector(sel);
          if (el) el.value = map[sel];
        });
        var form = document.querySelector(Object.keys(map)[0]);
        if (form && form.form) form.form.querySelector('[type=submit]').focus();
      });
    });

    /* Image preview next to file inputs. */
    document.querySelectorAll('.file-drop input[type=file]').forEach(function (input) {
      var preview = input.closest('.file-drop').querySelector('.preview');
      if (!preview) return;
      input.addEventListener('change', function () {
        var file = input.files && input.files[0];
        if (!file || !/^image\//.test(file.type)) return;
        var img = preview.querySelector('img') || document.createElement('img');
        img.alt = 'Preview of the selected image';
        img.src = URL.createObjectURL(file);
        preview.textContent = '';
        preview.appendChild(img);
      });
    });

    /* Confirm dialog for destructive forms: <form data-confirm="Message">. */
    var confirmDialog = document.getElementById('confirm-dialog');
    if (confirmDialog && typeof confirmDialog.showModal === 'function') {
      var pending = null;
      document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
          if (form.dataset.confirmed === '1') return;
          e.preventDefault();
          pending = form;
          confirmDialog.querySelector('[data-confirm-text]').textContent = form.getAttribute('data-confirm');
          confirmDialog.showModal();
        });
      });
      confirmDialog.addEventListener('close', function () {
        if (confirmDialog.returnValue === 'confirm' && pending) {
          pending.dataset.confirmed = '1';
          pending.submit();
        }
        pending = null;
      });
    }

    /* Lightbox for <a data-lightbox="group" data-title="…" href="large.jpg">. */
    var links = Array.prototype.slice.call(document.querySelectorAll('a[data-lightbox]'));
    if (links.length && typeof HTMLDialogElement === 'function') {
      var dlg = document.createElement('dialog');
      dlg.className = 'lightbox';
      dlg.setAttribute('aria-label', 'Image viewer');
      dlg.innerHTML =
        '<figure><figcaption><span data-lb-title></span><span class="lb-count" data-lb-count></span></figcaption></figure>' +
        '<div class="lb-bar">' +
        '<button type="button" class="btn btn-sm" data-lb="prev">&larr; Previous</button>' +
        '<button type="button" class="btn btn-sm" data-lb="close">Close</button>' +
        '<button type="button" class="btn btn-sm" data-lb="next">Next &rarr;</button></div>';
      document.body.appendChild(dlg);
      // The <img> is added on first open so the page never holds an image without a src.
      var img = document.createElement('img');
      var group = [];
      var index = 0;

      function show(i) {
        index = (i + group.length) % group.length;
        var a = group[index];
        if (!img.parentNode) dlg.querySelector('figure').prepend(img);
        img.src = a.getAttribute('href');
        img.alt = a.getAttribute('data-title') || '';
        dlg.querySelector('[data-lb-title]').textContent = a.getAttribute('data-title') || '';
        dlg.querySelector('[data-lb-count]').textContent = group.length > 1 ? (index + 1) + ' / ' + group.length : '';
        dlg.querySelectorAll('[data-lb=prev],[data-lb=next]').forEach(function (b) { b.hidden = group.length < 2; });
      }

      links.forEach(function (a) {
        a.addEventListener('click', function (e) {
          e.preventDefault();
          var name = a.getAttribute('data-lightbox');
          group = links.filter(function (l) { return l.getAttribute('data-lightbox') === name; });
          show(group.indexOf(a));
          dlg.showModal();
          dlg.querySelector('[data-lb=close]').focus();
        });
      });
      dlg.addEventListener('click', function (e) {
        var action = e.target.closest('[data-lb]');
        if (action) {
          var what = action.getAttribute('data-lb');
          if (what === 'close') dlg.close();
          else show(index + (what === 'next' ? 1 : -1));
        } else if (e.target === dlg) {
          dlg.close();
        }
      });
      dlg.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowRight') show(index + 1);
        if (e.key === 'ArrowLeft') show(index - 1);
      });
    }
  });
})();
