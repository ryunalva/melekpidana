/* Gerak dan interaksi: header cerdas, penanda menu, menu besar, hero bergeser, muncul saat digulir. */
(function () {
	'use strict';
	var root = document.documentElement;
	var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
	var header = document.getElementById('site-header');
	var hero = document.querySelector('.hero');
	var toTop = document.querySelector('.to-top');
	var lastY = window.scrollY;
	var ticking = false;

	function menuBusy() {
		return !!(header && (header.querySelector('.mega.is-open, .search-panel.is-open, .primary-nav.is-open') || header.matches(':focus-within')));
	}
	function update() {
		ticking = false;
		var y = window.scrollY;
		var max = root.scrollHeight - window.innerHeight;
		if (header) {
			header.style.setProperty('--p', max > 0 ? Math.min(1, y / max).toFixed(4) : 0);
			header.classList.toggle('is-compact', y > 40);
			if (!reduce) {
				var dy = y - lastY;
				if (y > 260 && dy > 6 && !menuBusy()) { header.classList.add('is-hidden'); }
				else if (dy < -6 || y <= 260) { header.classList.remove('is-hidden'); }
			}
		}
		if (hero && !reduce && y < window.innerHeight * 1.3) { hero.style.setProperty('--sy', y.toFixed(0)); }
		if (toTop) { toTop.classList.toggle('is-on', y > 700); }
		lastY = y;
	}
	window.addEventListener('scroll', function () {
		if (!ticking) { ticking = true; requestAnimationFrame(update); }
	}, { passive: true });
	update();

	document.addEventListener('click', function (e) {
		var b = e.target.closest ? e.target.closest('[data-to-top]') : null;
		if (!b) { return; }
		window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
	});

	/* Muncul saat digulir */
	if ('IntersectionObserver' in window && !reduce) {
		var sel = '.section-title, .section-lead, .section .eyebrow, .path-note, .paths-note, .paths-cta, .quote, .post-row, .faq details, .band-inner > *, .mp-peta, .footer-col, .footer-brand';
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) {
				if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
			});
		}, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
		document.querySelectorAll(sel).forEach(function (el, i) {
			if (el.hasAttribute('data-reveal')) { return; }
			el.classList.add('rv');
			el.style.setProperty('--rd', String(i % 4));
			io.observe(el);
		});
	}

	/* Penanda menu yang meluncur */
	var nav = document.getElementById('primary-nav');
	var ind = nav && nav.querySelector('.nav-ind');
	if (nav && ind) {
		var links = [].slice.call(nav.querySelectorAll('.menu > li > a'));
		var desktop = function () { return window.innerWidth > 860; };
		var moveTo = function (a) {
			if (!a || !desktop()) { ind.classList.remove('on'); return; }
			var n = nav.getBoundingClientRect();
			var r = a.getBoundingClientRect();
			ind.style.setProperty('--x', (r.left - n.left + 15).toFixed(1) + 'px');
			ind.style.setProperty('--w', Math.max(0, r.width - 30).toFixed(1) + 'px');
			ind.classList.add('on');
		};
		var home = function () {
			moveTo(links.filter(function (a) { return a.parentNode.classList.contains('current-menu-item'); })[0] || null);
		};
		links.forEach(function (a) {
			a.addEventListener('mouseenter', function () { moveTo(a); });
			a.addEventListener('focus', function () { moveTo(a); });
		});
		nav.addEventListener('mouseleave', home);
		window.addEventListener('resize', home);
		home();
		if (document.fonts && document.fonts.ready) { document.fonts.ready.then(home); }
	}

	/* Menu besar Topik */
	var mega = document.getElementById('mega');
	var topikLink = nav && nav.querySelector('a[href$="#topik"]');
	if (mega && topikLink) {
		var li = topikLink.parentNode;
		var toggle = document.createElement('button');
		toggle.type = 'button';
		toggle.className = 'mega-toggle';
		toggle.setAttribute('aria-expanded', 'false');
		toggle.setAttribute('aria-controls', 'mega');
		toggle.setAttribute('aria-label', 'Tampilkan daftar topik');
		toggle.innerHTML = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg>';
		li.appendChild(toggle);
		var timer = null;
		var setOpen = function (on) {
			clearTimeout(timer);
			mega.classList.toggle('is-open', on);
			toggle.setAttribute('aria-expanded', on ? 'true' : 'false');
		};
		var later = function () { timer = setTimeout(function () { setOpen(false); }, 160); };
		[li, mega].forEach(function (el) {
			el.addEventListener('mouseenter', function () { if (window.innerWidth > 860) { setOpen(true); } });
			el.addEventListener('mouseleave', later);
		});
		toggle.addEventListener('click', function () { setOpen(!mega.classList.contains('is-open')); });
		document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && mega.classList.contains('is-open')) { setOpen(false); toggle.focus(); } });
		document.addEventListener('click', function (e) { if (!mega.contains(e.target) && !li.contains(e.target)) { setOpen(false); } });
	}

	/* Hero bergeser */
	var box = document.querySelector('[data-hero]');
	if (box) {
		var slides = [].slice.call(box.querySelectorAll('[data-slide]'));
		var cur = box.querySelector('[data-cur]');
		var bar = box.querySelector('.hero-bar');
		var pauseBtn = box.querySelector('[data-pause]');
		var idx = 0;
		var DUR = 8000;
		var userPaused = reduce;
		var timerH = null;
		var pad = function (n) { return (n < 10 ? '0' : '') + n; };
		var show = function (i) {
			idx = (i + slides.length) % slides.length;
			slides.forEach(function (s, k) {
				var on = k === idx;
				s.classList.toggle('is-active', on);
				s.setAttribute('aria-hidden', on ? 'false' : 'true');
				s.querySelectorAll('a').forEach(function (a) { a.tabIndex = on ? 0 : -1; });
			});
			if (cur) { cur.textContent = pad(idx + 1); }
		};
		var stop = function () { clearTimeout(timerH); if (bar) { bar.classList.remove('run'); } };
		var play = function () {
			stop();
			if (userPaused) { return; }
			if (bar) { void bar.offsetWidth; bar.style.setProperty('--dur', DUR + 'ms'); bar.classList.add('run'); }
			timerH = setTimeout(function () { show(idx + 1); play(); }, DUR);
		};
		box.querySelector('[data-next]').addEventListener('click', function () { show(idx + 1); play(); });
		box.querySelector('[data-prev]').addEventListener('click', function () { show(idx - 1); play(); });
		if (pauseBtn) {
			pauseBtn.setAttribute('aria-pressed', userPaused ? 'true' : 'false');
			pauseBtn.addEventListener('click', function () {
				userPaused = !userPaused;
				pauseBtn.setAttribute('aria-pressed', userPaused ? 'true' : 'false');
				pauseBtn.setAttribute('aria-label', userPaused ? 'Lanjutkan pergantian sorotan' : 'Jeda pergantian sorotan');
				if (userPaused) { stop(); } else { play(); }
			});
		}
		var ask = box.querySelector('.ask');
		if (ask) {
			ask.addEventListener('focusin', stop);
			ask.addEventListener('focusout', function () { play(); });
		}
		play();
	}
})();
