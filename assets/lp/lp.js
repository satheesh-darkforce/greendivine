/* Stand-alone ad landing pages (lp/<name>/): lead forms + "Get Quote" card buttons.
   Leads are POSTed as JSON (text/plain, no CORS preflight) to the Google Apps
   Script Web App in the form's data-endpoint — the same Sheet and format the
   main site uses. A successful lead also pushes a "generate_lead" event to the
   GTM dataLayer so it can be used as an ads conversion. */
(function () {
  'use strict';

  // "28-Oct-2026 03:45:30 PM" in Indian time, matching the main site's Sheet rows.
  var MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
  function istTimestamp(d) {
    var p = {};
    new Intl.DateTimeFormat('en-GB', {
      timeZone: 'Asia/Kolkata', day: '2-digit', month: 'numeric', year: 'numeric',
      hour: '2-digit', minute: '2-digit', second: '2-digit', hourCycle: 'h23'
    }).formatToParts(d || new Date()).forEach(function (x) { p[x.type] = x.value; });
    var h24 = +p.hour % 24, h12 = String(h24 % 12 || 12).padStart(2, '0');
    return p.day + '-' + MONTHS[+p.month - 1] + '-' + p.year + ' ' + h12 + ':' + p.minute + ':' + p.second + ' ' + (h24 < 12 ? 'AM' : 'PM');
  }

  var phoneRe = /^[+()\d][\d\s\-()]{7,17}$/;

  function setError(field, msg) {
    var box = field.nextElementSibling;
    if (!box || !box.hasAttribute('data-lp-fb')) {
      box = document.createElement('div');
      box.className = 'lp-field-error';
      box.setAttribute('data-lp-fb', '');
      box.id = field.id + '-err';
      field.insertAdjacentElement('afterend', box);
    }
    box.textContent = msg;
    box.hidden = !msg;
    if (msg) { field.setAttribute('aria-invalid', 'true'); field.setAttribute('aria-describedby', box.id); }
    else { field.removeAttribute('aria-invalid'); field.removeAttribute('aria-describedby'); }
  }

  function validate(form) {
    var first = null;
    form.querySelectorAll('input:not([type=hidden]), select').forEach(function (f) {
      var v = (f.value || '').trim(), msg = '';
      if (f.required && !v) msg = f.tagName === 'SELECT' ? 'Please choose one.' : 'Please fill this in.';
      else if (v && f.type === 'tel' && !phoneRe.test(v)) msg = 'Please enter a valid phone number.';
      setError(f, msg);
      if (msg && !first) first = f;
    });
    if (first) first.focus();
    return !first;
  }

  document.querySelectorAll('[data-lp-form]').forEach(function (form) {
    form.querySelectorAll('input, select').forEach(function (f) {
      ['input', 'change'].forEach(function (ev) {
        f.addEventListener(ev, function () { if (f.getAttribute('aria-invalid')) setError(f, ''); });
      });
    });

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (!validate(form)) return;

      var btn = form.querySelector('[type=submit]');
      var err = form.querySelector('[data-lp-error]');
      var thanks = form.nextElementSibling;
      var label = btn.innerHTML;
      err.hidden = true;
      btn.disabled = true;
      btn.textContent = 'Sending…';

      var data = {};
      new FormData(form).forEach(function (v, k) { data[k] = String(v).trim(); });
      data.source = form.dataset.source;
      data.timestamp = istTimestamp();
      data.page_url = location.href;

      var endpoint = form.dataset.endpoint || '';
      var send = endpoint
        ? fetch(endpoint, { method: 'POST', mode: 'cors', headers: { 'Content-Type': 'text/plain;charset=utf-8' }, body: JSON.stringify(data) })
            .then(function (r) { if (!r.ok) throw new Error('HTTP ' + r.status); })
        : Promise.reject(new Error('No endpoint configured'));

      send.then(function () {
        (window.dataLayer = window.dataLayer || []).push({ event: 'generate_lead', lead_source: data.source, lead_interest: data.interest || '' });
        form.reset();
        var note = form.querySelector('[data-lp-picked]');
        if (note) note.hidden = true;
        form.hidden = true;
        if (thanks && thanks.hasAttribute('data-lp-thanks')) thanks.hidden = false;
      }).catch(function (x) {
        console.warn('Lead not sent:', x);
        err.hidden = false;
      }).then(function () {
        btn.disabled = false;
        btn.innerHTML = label;
      });
    });
  });

  // "Get Quote" on a card: remember the card (Sheet column "product"), pick the
  // matching dropdown option when there is one, and jump to the hero form.
  var heroForm = document.getElementById('lp-form');
  var select = document.getElementById('lp-interest');
  document.querySelectorAll('[data-lp-pick]').forEach(function (b) {
    b.addEventListener('click', function () {
      var pick = b.getAttribute('data-lp-pick');
      if (heroForm) {
        var product = heroForm.querySelector('[data-lp-product]');
        var note = heroForm.querySelector('[data-lp-picked]');
        if (product) product.value = pick;
        if (note) { note.textContent = 'Quote for: ' + pick; note.hidden = false; }
      }
      if (select && Array.prototype.some.call(select.options, function (o) { return o.value === pick; })) {
        select.value = pick;
        if (select.getAttribute('aria-invalid')) setError(select, '');
      }
      goToForm();
    });
  });
  document.querySelectorAll('[data-lp-scroll]').forEach(function (a) {
    a.addEventListener('click', function (e) { e.preventDefault(); goToForm(); });
  });
  function goToForm() {
    if (!heroForm) return;
    var target = heroForm.hidden ? heroForm.nextElementSibling : heroForm;
    target.closest('.lp-form-card').scrollIntoView({ behavior: 'smooth', block: 'center' });
    var name = document.getElementById('lp-name');
    if (name && !heroForm.hidden) setTimeout(function () { name.focus({ preventScroll: true }); }, 450);
  }
})();
