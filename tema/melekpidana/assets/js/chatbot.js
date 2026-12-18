(function () {
	'use strict';
	var cfg = window.mpChat;
	var fab = document.getElementById('mp-chat-fab');
	var panel = document.getElementById('mp-chat-panel');
	if (!cfg || !fab || !panel) { return; }
	var scroller = panel.querySelector('.mpc-scroll');
	var log = panel.querySelector('.mpc-log');
	var form = panel.querySelector('.mpc-form');
	var input = form.querySelector('textarea');
	var send = form.querySelector('.mpc-send');
	var logoSvg = (panel.querySelector('.mpc-empty .logo-mark') || {}).outerHTML || '';
	var busy = false;
	var ctrl = null;

	/* ---- Riwayat: tersimpan di browser ini (localStorage), tanpa server ---- */
	var HKEY = 'melekpidana_chat_history_v3';
	var H_MAX_SESSIONS = 30;
	var H_MAX_ITEMS = 80;
	var hWrap = document.getElementById('mp-hist');
	var hBtn = document.getElementById('mp-hist-toggle');
	var hBox = document.getElementById('mp-hist-box');
	var hList = hBox ? hBox.querySelector('.mpc-hist-list') : null;
	var hEmpty = hBox ? hBox.querySelector('.mpc-hist-empty') : null;
	var hClear = hBox ? hBox.querySelector('.mpc-hist-clear') : null;
	var hCount = hBtn ? hBtn.querySelector('.mpc-hist-count') : null;
	var histOk = !!(hWrap && hBtn && hBox && hList && hEmpty && hClear && hCount);
	var hData = loadHist();
	var currentId = null; /* sesi aktif; baru dibuat saat pertanyaan pertama dikirim */
	var clearTimer = null;

	function loadHist() {
		try {
			var d = JSON.parse(localStorage.getItem(HKEY) || 'null');
			if (d && Array.isArray(d.sessions)) { return d; }
		} catch (e) {}
		return { sessions: [] };
	}
	function saveHist() {
		hData.sessions = hData.sessions.slice(0, H_MAX_SESSIONS);
		for (var i = 0; i < 2; i++) {
			try { localStorage.setItem(HKEY, JSON.stringify(hData)); return; } catch (e) {
				hData.sessions = hData.sessions.slice(0, Math.max(1, Math.floor(hData.sessions.length / 2)));
			}
		}
	}
	function findSession(id) {
		for (var i = 0; i < hData.sessions.length; i++) {
			if (hData.sessions[i].id === id) { return hData.sessions[i]; }
		}
		return null;
	}
	function startSession(firstQuestion) {
		var s = {
			id: 'ses_' + Date.now() + '_' + Math.floor(Math.random() * 1000),
			title: firstQuestion.length > 60 ? firstQuestion.slice(0, 57) + '...' : firstQuestion,
			updated: Date.now(),
			items: []
		};
		hData.sessions.unshift(s);
		currentId = s.id;
		return s;
	}
	function record(role, text, sources) {
		var s = findSession(currentId);
		if (!s) { return; }
		var item = { role: role, text: String(text).slice(0, 8000) };
		if (sources && sources.length) {
			item.sources = sources.map(function (x) { return { label: String((x && x.label) || '') }; });
		}
		s.items.push(item);
		if (s.items.length > H_MAX_ITEMS) { s.items = s.items.slice(-H_MAX_ITEMS); }
		s.updated = Date.now();
		hData.sessions = [s].concat(hData.sessions.filter(function (x) { return x !== s; }));
		saveHist();
		renderHist();
	}
	function nQuestions(s) {
		return s.items.filter(function (m) { return m.role === 'user'; }).length;
	}
	function fmtTime(ts) {
		try {
			return new Date(ts).toLocaleString('id-ID', { day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit' });
		} catch (e) { return ''; }
	}
	function renderHist() {
		if (!histOk) { return; }
		hList.textContent = '';
		hData.sessions.forEach(function (s) {
			var li = document.createElement('li');
			var open = document.createElement('button');
			open.type = 'button';
			open.className = 'mpc-hist-item';
			open.setAttribute('data-id', s.id);
			if (s.id === currentId) { open.setAttribute('aria-current', 'true'); }
			var t = document.createElement('span');
			t.className = 'mpc-hist-title';
			t.textContent = s.title;
			var m = document.createElement('span');
			m.className = 'mpc-hist-meta';
			m.textContent = fmtTime(s.updated) + ' \u00b7 ' + nQuestions(s) + ' pertanyaan';
			open.appendChild(t);
			open.appendChild(m);
			var del = document.createElement('button');
			del.type = 'button';
			del.className = 'mpc-hist-del';
			del.setAttribute('data-del', s.id);
			del.setAttribute('aria-label', 'Hapus percakapan: ' + s.title);
			del.textContent = '\u00d7';
			li.appendChild(open);
			li.appendChild(del);
			hList.appendChild(li);
		});
		var n = hData.sessions.length;
		hEmpty.hidden = n > 0;
		hClear.hidden = n === 0;
		hCount.hidden = n === 0;
		hCount.textContent = n ? String(n) : '';
	}
	function setHist(open) {
		if (!histOk) { return; }
		hBox.hidden = !open;
		hBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
	}
	function disarmClear() {
		clearTimeout(clearTimer);
		if (!histOk) { return; }
		hClear.removeAttribute('data-arm');
		hClear.textContent = 'Hapus semua';
	}
	function clearView() {
		if (ctrl) { ctrl.abort(); }
		log.textContent = '';
		panel.classList.remove('has-chat');
		busy = false;
		sync();
	}
	function loadSession(id) {
		var s = findSession(id);
		if (!s) { return; }
		clearView();
		currentId = s.id;
		s.items.forEach(function (m) {
			if (m.role === 'user') { userRow(m.text); return; }
			var body = botRow();
			render(body, m.text);
			addSources(body, m.sources);
		});
		panel.classList.add('has-chat');
		setHist(false);
		openPanel();
		renderHist();
		toEnd();
	}
	function deleteSession(id) {
		hData.sessions = hData.sessions.filter(function (x) { return x.id !== id; });
		if (currentId === id) { currentId = null; clearView(); }
		saveHist();
		renderHist();
	}

	function openPanel() {
		panel.hidden = false;
		fab.setAttribute('aria-expanded', 'true');
		if (hWrap) { hWrap.hidden = true; }
		setHist(false);
		setTimeout(function () { input.focus(); }, 30);
	}
	function closePanel() {
		panel.hidden = true;
		fab.setAttribute('aria-expanded', 'false');
		if (hWrap) { hWrap.hidden = false; }
		fab.focus();
	}
	function toEnd() { scroller.scrollTop = scroller.scrollHeight; }
	function sync() { send.disabled = busy || input.value.trim().length < 3; }

	function inline(parent, text) {
		text.split(/(\*\*[^*]+\*\*)/g).forEach(function (part) {
			if (!part) { return; }
			if (part.slice(0, 2) === '**' && part.slice(-2) === '**' && part.length > 4) {
				var b = document.createElement('strong');
				b.textContent = part.slice(2, -2);
				parent.appendChild(b);
			} else {
				parent.appendChild(document.createTextNode(part));
			}
		});
	}
	/* Penyaji teks sederhana: paragraf, daftar, dan tebal. Memakai DOM, bukan innerHTML. */
	function render(box, text) {
		var list = null;
		var listTag = '';
		text.replace(/\r/g, '').split('\n').forEach(function (line) {
			var t = line.trim();
			var m = t.match(/^([-*•]|\d+[.)])\s+(.*)$/);
			if (!t) { list = null; return; }
			if (m) {
				var tag = /^\d/.test(m[1]) ? 'ol' : 'ul';
				if (!list || listTag !== tag) {
					list = document.createElement(tag);
					listTag = tag;
					box.appendChild(list);
				}
				var li = document.createElement('li');
				inline(li, m[2]);
				list.appendChild(li);
			} else {
				list = null;
				var p = document.createElement('p');
				inline(p, t.replace(/^#{1,4}\s+/, ''));
				box.appendChild(p);
			}
		});
	}

	function userRow(text) {
		var row = document.createElement('div');
		row.className = 'mpc-row mpc-row--user';
		var b = document.createElement('div');
		b.className = 'mpc-bubble';
		b.textContent = text;
		row.appendChild(b);
		log.appendChild(row);
		toEnd();
	}
	function botRow() {
		var row = document.createElement('div');
		row.className = 'mpc-row';
		var av = document.createElement('div');
		av.className = 'mpc-avatar';
		av.setAttribute('aria-hidden', 'true');
		av.innerHTML = logoSvg;
		var body = document.createElement('div');
		body.className = 'mpc-body';
		row.appendChild(av);
		row.appendChild(body);
		log.appendChild(row);
		toEnd();
		return body;
	}
	function addSources(body, sources) {
		if (!sources || !sources.length) { return; }
		var wrap = document.createElement('div');
		wrap.className = 'mpc-src';
		var t = document.createElement('span');
		t.textContent = 'Sumber';
		wrap.appendChild(t);
		sources.forEach(function (s, i) {
			var e = document.createElement('em');
			e.textContent = '[' + (i + 1) + '] ' + (s.label || '');
			wrap.appendChild(e);
		});
		body.appendChild(wrap);
	}

	function ask(q) {
		q = (q || '').trim();
		if (busy || q.length < 3) { return; }
		busy = true;
		panel.classList.add('has-chat');
		if (!findSession(currentId)) { startSession(q); }
		record('user', q);
		userRow(q);
		input.value = '';
		input.style.height = '';
		sync();
		var body = botRow();
		body.innerHTML = '<span class="mpc-dots" role="status" aria-label="Sedang menjawab"><i></i><i></i><i></i></span>';
		ctrl = new AbortController();
		var timer = setTimeout(function () { ctrl.abort(); }, 420000);
		fetch(cfg.url, {
			method: 'POST',
			headers: { 'Content-Type': 'application/json' },
			body: JSON.stringify({ question: q, lang: document.documentElement.lang || 'id' }),
			signal: ctrl.signal
		}).then(function (r) {
			return r.json().catch(function () { return {}; }).then(function (j) { return { ok: r.ok, j: j }; });
		}).then(function (res) {
			body.textContent = '';
			if (!res.ok || !res.j.answer) {
				body.classList.add('mpc-body--err');
				body.textContent = (res.j && (res.j.error || res.j.message)) || 'Asisten sedang bermasalah. Coba lagi sebentar.';
				return;
			}
			render(body, res.j.answer);
			addSources(body, res.j.sources);
			record('bot', res.j.answer, res.j.sources);
		}).catch(function (err) {
			body.textContent = '';
			body.classList.add('mpc-body--err');
			body.textContent = err && err.name === 'AbortError' ? 'Jawabannya terlalu lama. Komputer tanpa GPU memang lambat; coba pertanyaan yang lebih pendek.' : 'Tidak bisa terhubung. Pastikan situs dan backend asisten menyala.';
		}).then(function () {
			clearTimeout(timer);
			busy = false;
			sync();
			toEnd();
			input.focus();
		});
	}
	function reset() {
		clearView();
		currentId = null;
		renderHist();
		input.focus();
	}

	fab.addEventListener('click', openPanel);
	panel.querySelector('.mpc-close').addEventListener('click', closePanel);
	panel.querySelector('.mpc-new').addEventListener('click', reset);
	panel.addEventListener('keydown', function (e) { if (e.key === 'Escape') { closePanel(); } });
	form.addEventListener('submit', function (e) { e.preventDefault(); ask(input.value); });
	input.addEventListener('keydown', function (e) {
		if (e.key === 'Enter' && !e.shiftKey && !e.isComposing) { e.preventDefault(); ask(input.value); }
	});
	input.addEventListener('input', function () {
		input.style.height = 'auto';
		input.style.height = Math.min(input.scrollHeight, 128) + 'px';
		sync();
	});
	panel.querySelector('.mpc-chips').addEventListener('click', function (e) {
		var b = e.target.closest ? e.target.closest('button') : null;
		if (b) { ask(b.textContent); }
	});
	if (histOk) {
		hBtn.addEventListener('click', function (e) { e.stopPropagation(); setHist(hBox.hidden); });
		hBox.addEventListener('click', function (e) {
			var t = e.target;
			var del = t.closest ? t.closest('[data-del]') : null;
			if (del) { deleteSession(del.getAttribute('data-del')); return; }
			var it = t.closest ? t.closest('[data-id]') : null;
			if (it) { loadSession(it.getAttribute('data-id')); }
		});
		hClear.addEventListener('click', function () {
			if (hClear.getAttribute('data-arm') !== '1') {
				hClear.setAttribute('data-arm', '1');
				hClear.textContent = 'Yakin hapus semua?';
				clearTimer = setTimeout(disarmClear, 3500);
				return;
			}
			disarmClear();
			hData.sessions = [];
			currentId = null;
			clearView();
			saveHist();
			renderHist();
		});
		document.addEventListener('click', function (e) {
			if (!hBox.hidden && !hWrap.contains(e.target)) { setHist(false); }
		});
		hWrap.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && !hBox.hidden) { setHist(false); hBtn.focus(); }
		});
	}
	sync();
	renderHist();

	window.mpChatApi = {
		open: openPanel,
		openAndAsk: function (q) { openPanel(); ask(q); }
	};
})();
