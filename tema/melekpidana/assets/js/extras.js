(function () {
	'use strict';
	document.addEventListener('click', function (e) {
		var btn = e.target.closest ? e.target.closest('.mp-peta__tabs button') : null;
		if (!btn) { return; }
		var box = btn.closest('.mp-peta');
		if (!box) { return; }
		box.querySelectorAll('.mp-peta__tabs button').forEach(function (b) { b.setAttribute('aria-pressed', 'false'); });
		btn.setAttribute('aria-pressed', 'true');
		var frame = box.querySelector('.mp-peta__frame');
		var link = box.querySelector('.mp-peta__open');
		if (frame && btn.dataset.src) { frame.src = btn.dataset.src; }
		if (link && btn.dataset.link) { link.href = btn.dataset.link; }
	});
})();

/* Pemilih bahasa: memanggil mesin GTranslate (doGTranslate) atau, bila tak ada, cookie googtrans */
(function () {
	'use strict';
	var box = document.querySelector('[data-lang-switch]');
	if (!box) { return; }
	var btn = box.querySelector('.lang-btn');
	var menu = box.querySelector('.lang-menu');
	var cur = box.querySelector('.lang-cur');
	var items = [].slice.call(menu.querySelectorAll('[data-lang]'));

	function readLang() {
		var m = document.cookie.match(/(?:^|;\s*)googtrans=\/[^/]*\/([^;]+)/);
		return m ? decodeURIComponent(m[1]) : 'id';
	}
	var now = readLang();
	function mark() {
		items.forEach(function (li) { li.setAttribute('aria-selected', li.dataset.lang === now ? 'true' : 'false'); });
		cur.textContent = now.split('-')[0].toUpperCase();
	}
	function setCookie(value) {
		var base = 'googtrans=' + value + '; path=/';
		if (value === '') { base = 'googtrans=; path=/; expires=Thu, 01 Jan 1970 00:00:00 GMT'; }
		document.cookie = base;
		if (location.hostname.indexOf('.') > -1) { document.cookie = base + '; domain=' + location.hostname; }
	}
	function openMenu() {
		menu.hidden = false;
		btn.setAttribute('aria-expanded', 'true');
		var sel = items.filter(function (li) { return li.dataset.lang === now; })[0] || items[0];
		sel.focus();
	}
	function closeMenu(back) {
		menu.hidden = true;
		btn.setAttribute('aria-expanded', 'false');
		if (back) { btn.focus(); }
	}
	function choose(code) {
		if (code === now) { closeMenu(true); return; }
		now = code;
		mark();
		closeMenu(false);
		if (typeof window.doGTranslate === 'function') {
			window.doGTranslate('id|' + code);
		} else {
			setCookie(code === 'id' ? '' : '/id/' + code);
			location.reload();
		}
	}
	mark();
	btn.addEventListener('click', function () { if (menu.hidden) { openMenu(); } else { closeMenu(false); } });
	items.forEach(function (li) { li.addEventListener('click', function () { choose(li.dataset.lang); }); });
	menu.addEventListener('keydown', function (e) {
		var i = items.indexOf(document.activeElement);
		if (e.key === 'ArrowDown') { e.preventDefault(); items[Math.min(i + 1, items.length - 1)].focus(); }
		else if (e.key === 'ArrowUp') { e.preventDefault(); items[Math.max(i - 1, 0)].focus(); }
		else if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); if (i > -1) { choose(items[i].dataset.lang); } }
		else if (e.key === 'Escape') { e.preventDefault(); closeMenu(true); }
		else if (e.key === 'Tab') { closeMenu(false); }
	});
	document.addEventListener('click', function (e) { if (!box.contains(e.target)) { closeMenu(false); } });
})();

/* Kolom tanya di beranda: kirim ke asisten bila aktif (lokal), selain itu jadi pencarian biasa */
(function () {
	'use strict';
	var form = document.querySelector('.ask');
	if (form) {
		var ta = form.querySelector('textarea');
		var grow = function () { ta.style.height = 'auto'; ta.style.height = Math.min(ta.scrollHeight, 144) + 'px'; };
		ta.addEventListener('input', grow);
		ta.addEventListener('keydown', function (e) {
			if (e.key === 'Enter' && !e.shiftKey && !e.isComposing) {
				e.preventDefault();
				if (typeof form.requestSubmit === 'function') { form.requestSubmit(); } else { form.submit(); }
			}
		});
		form.addEventListener('submit', function (e) {
			var q = ta.value.trim();
			if (q.length < 3) { e.preventDefault(); ta.focus(); return; }
			if (window.mpChatApi) {
				e.preventDefault();
				window.mpChatApi.openAndAsk(q);
				ta.value = '';
				grow();
			}
		});
	}
	document.addEventListener('click', function (e) {
		var el = e.target.closest ? e.target.closest('[data-ask], [data-open-chat]') : null;
		if (!el || !window.mpChatApi) { return; }
		e.preventDefault();
		if (el.hasAttribute('data-ask')) { window.mpChatApi.openAndAsk(el.getAttribute('data-ask')); } else { window.mpChatApi.open(); }
	});
})();
