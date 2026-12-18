/* MelekPidana: interaksi. Tanpa library. Menghormati prefers-reduced-motion. */
(function () {
	'use strict';

	var d = document;
	var root = d.documentElement;
	var reduce = window.matchMedia('(prefers-reduced-motion: reduce)');

	function $(s, c) { return (c || d).querySelector(s); }
	function $$(s, c) { return Array.prototype.slice.call((c || d).querySelectorAll(s)); }
	function store(k, v) {
		try {
			if (v === undefined) { return localStorage.getItem(k); }
			localStorage.setItem(k, v);
		} catch (e) { return null; }
	}

	/* Notifikasi kecil */
	var toastEl = $('#toast');
	var toastTimer;
	function toast(msg) {
		if (!toastEl) { return; }
		toastEl.textContent = msg;
		toastEl.classList.add('show');
		clearTimeout(toastTimer);
		toastTimer = setTimeout(function () { toastEl.classList.remove('show'); }, 2200);
	}

	/* Mode terang dan gelap */
	var themeBtn = $('#theme-toggle');
	function setTheme(t, persist) {
		root.setAttribute('data-theme', t);
		if (themeBtn) {
			themeBtn.setAttribute('aria-pressed', t === 'dark' ? 'true' : 'false');
			themeBtn.setAttribute('aria-label', t === 'dark' ? 'Ganti ke mode terang' : 'Ganti ke mode gelap');
		}
		if (persist) { store('mp-theme', t); }
	}
	setTheme(root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light', false);
	if (themeBtn) {
		themeBtn.addEventListener('click', function () {
			var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
			root.classList.add('theme-anim');
			setTheme(next, true);
			setTimeout(function () { root.classList.remove('theme-anim'); }, 450);
			toast(next === 'dark' ? 'Mode gelap aktif' : 'Mode terang aktif');
		});
	}
	var mq = window.matchMedia('(prefers-color-scheme: dark)');
	if (mq.addEventListener) {
		mq.addEventListener('change', function (e) {
			if (!store('mp-theme')) { setTheme(e.matches ? 'dark' : 'light', false); }
		});
	}

	/* Menu seluler dan panel pencarian */
	var nav = $('#primary-nav');
	var navBtn = $('#nav-toggle');
	var panel = $('#search-panel');
	var searchBtn = $('#search-toggle');

	function toggle(el, btn, open) {
		if (!el || !btn) { return; }
		el.classList.toggle('is-open', open);
		btn.setAttribute('aria-expanded', open ? 'true' : 'false');
	}
	if (navBtn) {
		navBtn.addEventListener('click', function () {
			var open = navBtn.getAttribute('aria-expanded') !== 'true';
			toggle(nav, navBtn, open);
			navBtn.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
		});
	}
	if (searchBtn) {
		searchBtn.addEventListener('click', function () {
			var open = searchBtn.getAttribute('aria-expanded') !== 'true';
			toggle(panel, searchBtn, open);
			searchBtn.setAttribute('aria-label', open ? 'Tutup pencarian' : 'Buka pencarian');
			if (open) {
				var input = $('input[type="search"]', panel);
				if (input) { setTimeout(function () { input.focus(); }, 250); }
			}
		});
	}
	d.addEventListener('keydown', function (e) {
		if (e.key !== 'Escape') { return; }
		if (navBtn && navBtn.getAttribute('aria-expanded') === 'true') { toggle(nav, navBtn, false); navBtn.focus(); }
		if (searchBtn && searchBtn.getAttribute('aria-expanded') === 'true') { toggle(panel, searchBtn, false); searchBtn.focus(); }
	});
	if (nav) {
		nav.addEventListener('click', function (e) {
			if (e.target.closest('a')) { toggle(nav, navBtn, false); }
		});
	}

	/* Mata di hero: pupil mengikuti kursor, berkedip saat diklik */
	var eye = $('.hero .eye');
	if (eye) {
		eye.addEventListener('animationend', function (e) {
			if (e.animationName === 'eye-open') { eye.classList.add('is-open'); }
			if (e.animationName === 'eye-blink') { eye.classList.remove('is-blink'); }
		});
		eye.addEventListener('click', function () {
			if (reduce.matches) { return; }
			eye.classList.add('is-open');
			eye.classList.remove('is-blink');
			void eye.getBoundingClientRect();
			eye.classList.add('is-blink');
		});
		if (!reduce.matches) {
			var raf = 0, px = 0, py = 0;
			window.addEventListener('pointermove', function (e) {
				var r = eye.getBoundingClientRect();
				var cx = r.left + r.width / 2;
				var cy = r.top + r.height / 2;
				var dx = Math.max(-1, Math.min(1, (e.clientX - cx) / (window.innerWidth / 2)));
				var dy = Math.max(-1, Math.min(1, (e.clientY - cy) / (window.innerHeight / 2)));
				px = dx * 24;
				py = dy * 9;
				if (!raf) {
					raf = requestAnimationFrame(function () {
						raf = 0;
						eye.style.setProperty('--ix', px.toFixed(1) + 'px');
						eye.style.setProperty('--iy', py.toFixed(1) + 'px');
					});
				}
			}, { passive: true });
		}
	}

	/* Elemen muncul halus saat digulir */
	var items = $$('[data-reveal]');
	function finishReveal(el) {
		var done = false;
		function cleanup() {
			if (done) { return; }
			done = true;
			el.removeAttribute('data-reveal');
			el.style.removeProperty('--i');
		}
		el.addEventListener('transitionend', cleanup, { once: true });
		setTimeout(cleanup, 1400);
	}
	if (items.length) {
		if (!('IntersectionObserver' in window) || reduce.matches) {
			items.forEach(function (el) { el.classList.add('is-in'); });
		} else {
			var io = new IntersectionObserver(function (entries) {
				entries.forEach(function (en) {
					if (en.isIntersecting) {
						en.target.classList.add('is-in');
						finishReveal(en.target);
						io.unobserve(en.target);
					}
				});
			}, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
			items.forEach(function (el) { io.observe(el); });
		}
	}

	/* Daftar isi otomatis untuk artikel */
	var prose = $('.prose[data-toc]');
	var toc = $('#toc');
	var spy = [];
	if (toc) {
		var heads = prose ? $$('h2, h3', prose) : [];
		if (heads.length < 3) {
			toc.remove();
			var grid = $('.article-grid');
			if (grid) { grid.classList.add('no-toc'); }
		} else {
			var ol = d.createElement('ol');
			heads.forEach(function (h, i) {
				if (!h.id) { h.id = 'bagian-' + (i + 1); }
				var li = d.createElement('li');
				if (h.tagName === 'H3') { li.className = 'sub'; }
				var a = d.createElement('a');
				a.href = '#' + h.id;
				a.textContent = h.textContent;
				li.appendChild(a);
				ol.appendChild(li);
				spy.push({ el: h, link: a });
			});
			toc.appendChild(ol);
		}
	}

	/* Bayangan header, progres baca, dan penanda bagian aktif */
	var header = $('.site-header');
	var bar = $('#read-progress');
	var body = $('.article-body');
	var ticking = false;
	function update() {
		ticking = false;
		var y = window.pageYOffset || root.scrollTop;
		if (header) { header.classList.toggle('is-scrolled', y > 8); }
		if (bar && body) {
			var r = body.getBoundingClientRect();
			var total = r.height - window.innerHeight * 0.5;
			var p = total > 0 ? Math.max(0, Math.min(1, -r.top / total)) : 0;
			bar.style.transform = 'scaleX(' + p.toFixed(3) + ')';
		}
		if (spy.length) {
			var current = null;
			spy.forEach(function (s) { if (s.el.getBoundingClientRect().top < 140) { current = s; } });
			spy.forEach(function (s) { s.link.classList.toggle('is-active', s === current); });
		}
	}
	function onScroll() {
		if (!ticking) { ticking = true; requestAnimationFrame(update); }
	}
	window.addEventListener('scroll', onScroll, { passive: true });
	window.addEventListener('resize', onScroll);
	update();

	/* Salin tautan */
	$$('[data-copy]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var url = btn.getAttribute('data-copy') || window.location.href;
			function done() {
				btn.classList.add('is-done');
				toast('Tautan disalin');
				setTimeout(function () { btn.classList.remove('is-done'); }, 1800);
			}
			function fallback() {
				var t = d.createElement('textarea');
				t.value = url;
				t.setAttribute('readonly', '');
				t.style.cssText = 'position:fixed;opacity:0;top:0;left:0';
				d.body.appendChild(t);
				t.select();
				try { d.execCommand('copy'); done(); } catch (e) { toast('Gagal menyalin. Salin dari address bar.'); }
				d.body.removeChild(t);
			}
			if (navigator.clipboard && window.isSecureContext) {
				navigator.clipboard.writeText(url).then(done, fallback);
			} else {
				fallback();
			}
		});
	});
})();
