/* bLEGAL — progressive enhancements (the site works fully without JavaScript). */
(function () {
  'use strict';

  var header = document.querySelector('[data-header]');
  var toggle = document.querySelector('[data-nav-toggle]');
  var nav = document.querySelector('[data-nav]');

  /* Header shadow once the page scrolls */
  if (header) {
    var onScroll = function () { header.classList.toggle('is-scrolled', window.scrollY > 8); };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  /* Mobile navigation */
  if (toggle && nav) {
    var setOpen = function (open) {
      if (open && header) {
        document.documentElement.style.setProperty('--header-bottom', header.getBoundingClientRect().bottom + 'px');
      }
      toggle.setAttribute('aria-expanded', String(open));
      nav.classList.toggle('is-open', open);
      document.body.classList.toggle('nav-open', open);
    };
    toggle.addEventListener('click', function () {
      setOpen(toggle.getAttribute('aria-expanded') !== 'true');
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
        setOpen(false);
        toggle.focus();
      }
    });
    window.matchMedia('(min-width: 1101px)').addEventListener('change', function (mq) {
      if (mq.matches) setOpen(false);
    });
  }

  /* Map facade: load Google Maps only on request */
  var facade = document.querySelector('.map-facade');
  var mapBtn = document.querySelector('[data-map-load]');
  if (facade && mapBtn) {
    mapBtn.addEventListener('click', function () {
      var iframe = document.createElement('iframe');
      iframe.src = facade.getAttribute('data-map-src');
      iframe.title = 'Map: bLEGAL offices, Adlieh Street, Jounieh';
      iframe.loading = 'lazy';
      iframe.referrerPolicy = 'no-referrer-when-downgrade';
      iframe.setAttribute('allowfullscreen', '');
      facade.innerHTML = '';
      facade.appendChild(iframe);
      iframe.focus();
    });
  }

  /* Homepage slideshow (the original blegal.me slider): autoplay with pause,
     arrows and dots. Without JavaScript the first slide simply stays visible. */
  var slider = document.querySelector('[data-slider]');
  if (slider) {
    var media = slider.querySelectorAll('[data-slide]');
    var captions = slider.querySelectorAll('[data-caption]');
    var dots = slider.querySelectorAll('[data-goto]');
    var pauseBtn = slider.querySelector('[data-pause]');
    var pauseIcon = slider.querySelector('[data-pause-icon]');
    var current = 0, timer = null, DELAY = 6000;
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var playing = !reduceMotion, hovered = false;

    var show = function (i) {
      current = (i + media.length) % media.length;
      media.forEach(function (m, k) { m.classList.toggle('is-active', k === current); });
      captions.forEach(function (c, k) {
        c.classList.toggle('is-active', k === current);
        if (k === current) c.removeAttribute('aria-hidden'); else c.setAttribute('aria-hidden', 'true');
      });
      dots.forEach(function (d, k) { if (k === current) d.setAttribute('aria-current', 'true'); else d.removeAttribute('aria-current'); });
    };
    var schedule = function () {
      clearInterval(timer);
      if (playing && !hovered) timer = setInterval(function () { show(current + 1); }, DELAY);
    };
    var setPlaying = function (p) {
      playing = p;
      pauseBtn.setAttribute('aria-label', p ? 'Pause slideshow' : 'Play slideshow');
      pauseIcon.textContent = p ? '❚❚' : '►';
      schedule();
    };

    slider.querySelector('[data-controls]').hidden = false;
    slider.querySelector('[data-prev]').addEventListener('click', function () { show(current - 1); schedule(); });
    slider.querySelector('[data-next]').addEventListener('click', function () { show(current + 1); schedule(); });
    dots.forEach(function (d) { d.addEventListener('click', function () { show(+d.getAttribute('data-goto')); schedule(); }); });
    pauseBtn.addEventListener('click', function () { setPlaying(!playing); });
    // Pause while the pointer or keyboard focus is inside (WCAG 2.2.2)
    slider.addEventListener('mouseenter', function () { hovered = true; schedule(); });
    slider.addEventListener('mouseleave', function () { hovered = false; schedule(); });
    slider.addEventListener('focusin', function () { hovered = true; schedule(); });
    slider.addEventListener('focusout', function (e) { if (!slider.contains(e.relatedTarget)) { hovered = false; schedule(); } });
    document.addEventListener('visibilitychange', function () { if (document.hidden) clearInterval(timer); else schedule(); });
    setPlaying(playing);
  }

  /* Current year in the footer */
  document.querySelectorAll('[data-year]').forEach(function (el) { el.textContent = new Date().getFullYear(); });

  /* ------------------------------------------------------------------
   * Contact form (contact.html) — pre-fill, validation, status messages.
   * The form posts to send.php, which re-validates everything server-side.
   * ------------------------------------------------------------------ */
  var form = document.querySelector('form[action="send.php"]');
  if (form) {
    var AREAS = {
      'business-corporate-law': 'Business and Corporate Law', 'intellectual-property-law': 'Intellectual Property Law',
      'bankruptcy-liquidation': 'Bankruptcy & Liquidation', 'real-estate-law': 'Real Estate Law',
      'inheritance-law': 'Inheritance Law', 'leasing-law': 'Leasing Law', 'civil-contract-law': 'Civil Contract Law',
      'liability-torts': 'Liability Law & Torts', 'labor-law': 'Labor Law', 'educational-institutions': 'Educational Institutions',
      'wakf': 'Wakf', 'non-governmental-organizations': 'Non-Governmental Organizations'
    };
    var params = new URLSearchParams(window.location.search);
    var statusBox = document.querySelector('[data-form-status]');
    var phone = '+961-9-938 638';

    var showStatus = function (type, html) {
      statusBox.innerHTML = '<div class="notice notice--' + type + '" role="' + (type === 'error' ? 'alert' : 'status') + '" tabindex="-1">' + html + '</div>';
      statusBox.firstChild.focus();
    };

    // Anti-bot timestamp (send.php rejects forms submitted in under 3 seconds)
    var ts = form.querySelector('[data-ts]');
    if (ts) ts.value = String(Math.floor(Date.now() / 1000));

    // Pre-select from links such as contact.html?topic=consultation&lawyer=anna-fahd&area=wakf
    ['topic', 'lawyer'].forEach(function (key) {
      var v = params.get(key), sel = form.elements[key];
      if (v && sel && sel.querySelector('option[value="' + CSS.escape(v) + '"]')) sel.value = v;
    });
    var area = params.get('area');
    if (area && AREAS[area]) {
      form.elements.area.value = area;
      var hint = form.querySelector('[data-area-hint]');
      hint.textContent = 'Regarding: ' + AREAS[area];
      hint.hidden = false;
    }

    // Result coming back from send.php
    var st = params.get('status');
    if (st === 'sent') {
      var wrap = form.closest('.contact-form-wrap');
      wrap.innerHTML = '<div class="notice notice--success" role="status" tabindex="-1"><h2 class="h3">Thank you — your message has been sent.</h2>' +
        '<p>A member of the bLEGAL team will get back to you shortly. For urgent matters, please call <a href="tel:+9619938638">' + phone + '</a>.</p></div>';
      wrap.firstChild.focus();
    } else if (st === 'invalid') {
      showStatus('error', '<p><strong>Some fields were missing or invalid.</strong> Please check the form and try again.</p>');
    } else if (st === 'error') {
      showStatus('error', '<p>We could not send your message right now. Please call us on <a href="tel:+9619938638">' + phone + '</a> or email <a href="mailto:info@blegal.me">info@blegal.me</a>.</p>');
    }

    // Client-side validation (same rules as send.php)
    var rules = {
      name: function (f) { return f.value.trim().length >= 2 || 'Please enter your full name.'; },
      email: function (f) { return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(f.value.trim()) || 'Please enter a valid email address, e.g. name@company.com.'; },
      phone: function (f) { return f.value.trim() === '' || /^[0-9+()\-.\s]{6,40}$/.test(f.value.trim()) || 'Please enter a valid phone number, or leave this field empty.'; },
      message: function (f) { return f.value.trim().length >= 10 || 'Please briefly describe your matter (at least 10 characters).'; },
      consent: function (f) { return f.checked || 'Please confirm you have read the privacy notice.'; }
    };
    var setError = function (field, msg) {
      var id = field.id + '-error', old = document.getElementById(id);
      if (old) old.remove();
      if (msg === true) {
        field.removeAttribute('aria-invalid');
        var describedBy = field.id === 'message' && !form.querySelector('[data-area-hint]').hidden ? 'message-hint' : null;
        if (describedBy) field.setAttribute('aria-describedby', describedBy); else field.removeAttribute('aria-describedby');
        return true;
      }
      var p = document.createElement('p');
      p.className = 'field__error';
      p.id = id;
      p.textContent = msg;
      field.setAttribute('aria-invalid', 'true');
      field.setAttribute('aria-describedby', id);
      field.closest('.field').appendChild(p);
      return false;
    };
    form.addEventListener('submit', function (e) {
      var errors = 0;
      Object.keys(rules).forEach(function (name) {
        var field = form.elements[name];
        if (!setError(field, rules[name](field))) errors++;
      });
      if (errors) {
        e.preventDefault();
        showStatus('error', '<p><strong>Please correct the ' + errors + ' field' + (errors > 1 ? 's' : '') + ' below.</strong></p>');
      }
    });
  }

  /* Expertise page: highlight current section in the table of contents */
  var tocLinks = document.querySelectorAll('.xp-toc a[href^="#"]');
  if (tocLinks.length && 'IntersectionObserver' in window) {
    var map = {};
    tocLinks.forEach(function (a) { map[a.getAttribute('href').slice(1)] = a; });
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          tocLinks.forEach(function (a) { a.classList.remove('is-active'); });
          var link = map[entry.target.id];
          if (link) link.classList.add('is-active');
        }
      });
    }, { rootMargin: '-30% 0px -60% 0px' });
    Object.keys(map).forEach(function (id) {
      var el = document.getElementById(id);
      if (el) io.observe(el);
    });
  }
})();
