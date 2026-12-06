(function () {
	var root = document.documentElement, $ = function (s, c) { return (c || document).querySelector(s); }, $$ = function (s, c) { return [].slice.call((c || document).querySelectorAll(s)); };
	var fa = function (n) { return Number(n).toLocaleString('fa-IR'); };
	function on(id, fn) { var el = document.getElementById(id); if (el) el.addEventListener('click', fn); }
	try { if (localStorage.dfDark === '1') root.classList.add('dark'); } catch (e) {}
	on('theme', function () { var d = root.classList.toggle('dark'); try { localStorage.dfDark = d ? '1' : '0'; } catch (e) {} });
	on('menu', function () { $('#drawer').classList.toggle('open'); });
	on('up', function (e) { e.preventDefault(); window.scrollTo({ top: 0, behavior: 'smooth' }); });
	on('seoMore', function () { var s = $('.seo'); s.classList.toggle('open'); this.textContent = s.classList.contains('open') ? '⌃ بستن' : '⌄ مشاهده بیشتر'; });

	/* tabs */
	$$('[data-tab]').forEach(function (b) {
		b.addEventListener('click', function () {
			var g = b.dataset.grp;
			$$('[data-tab][data-grp="' + g + '"]').forEach(function (x) { x.classList.toggle('on', x === b); });
			$$('.pane[data-grp="' + g + '"]').forEach(function (p) { p.hidden = p.id !== b.dataset.tab; });
		});
	});

	/* countdown */
	var t = $('.timer');
	if (t) {
		var tick = function () {
			var s = Math.max(0, t.dataset.end - Math.floor(Date.now() / 1000)), v = { h: Math.floor(s / 3600), m: Math.floor(s / 60) % 60, s: s % 60 };
			$$('b', t).forEach(function (b) { b.textContent = fa(v[b.dataset.u]); });
		};
		tick(); setInterval(tick, 1000);
	}

	/* sliders with dots + autoplay */
	$$('.dots').forEach(function (d) {
		var row = document.getElementById(d.dataset['for']); if (!row) return;
		var kids = [].slice.call(row.children);
		if (kids.length < 2) return;
		kids.forEach(function () { d.appendChild(document.createElement('i')); });
		var mark = function () {
			var best = 0, bd = 1e9;
			kids.forEach(function (k, i) { var dist = Math.abs(k.getBoundingClientRect().left + k.offsetWidth / 2 - (row.getBoundingClientRect().left + row.offsetWidth / 2)); if (dist < bd) { bd = dist; best = i; } });
			[].forEach.call(d.children, function (x, i) { x.classList.toggle('on', i === best); });
			row._i = best;
		};
		row.addEventListener('scroll', function () { clearTimeout(row._t); row._t = setTimeout(mark, 60); }, { passive: true });
		mark();
		if (row.id === 'hero') setInterval(function () {
			var n = ((row._i || 0) + 1) % kids.length;
			row.scrollTo({ left: kids[n].offsetLeft - kids[0].offsetLeft, behavior: 'smooth' });
		}, 5000);
	});

	/* stacked deck */
	var deck = $('#deck');
	if (deck) {
		var items = $$('.deckItem', deck), cur = 0, n = items.length;
		var draw = function () {
			items.forEach(function (it, i) {
				var d = (i - cur + n) % n, e = Math.min(d, 2);
				it.style.transform = 'translate(' + (-e * 14) + 'px,' + (e * -8) + 'px) rotate(' + (-e * 3) + 'deg) scale(' + (1 - e * .04) + ')';
				it.style.zIndex = n - d; it.style.opacity = d > 2 ? 0 : 1 - d * .25; it.style.pointerEvents = d ? 'none' : 'auto';
			});
			$('#dCount').textContent = fa(cur + 1) + ' / ' + fa(n);
		};
		var go = function (k) { cur = (cur + k + n) % n; draw(); };
		on('dNext', function () { go(1); }); on('dPrev', function () { go(-1); });
		var x0 = null;
		deck.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
		deck.addEventListener('touchend', function (e) { if (x0 === null) return; var dx = e.changedTouches[0].clientX - x0; if (Math.abs(dx) > 40) go(dx < 0 ? 1 : -1); x0 = null; });
		draw();
	}

	/* orbit */
	var orb = $('#orbit');
	if (orb) {
		var sats = $$('.sat', orb), core = $('.core', orb), sel = 0, m = sats.length;
		var show = function () {
			var s = sats[sel], img = $('img', s);
			core.style.backgroundImage = 'url(' + (img ? img.currentSrc || img.src : '') + ')';
			core.href = s.dataset.link; $('#oName').textContent = s.dataset.name; $('#oLink').href = s.dataset.link; $('#oPrice').textContent = s.dataset.price;
			var k = 0;
			sats.forEach(function (x, i) {
				if (i === sel) { x.style.display = 'none'; return; }
				x.style.display = '';
				var a = (-90 + k * 360 / (m - 1)) * Math.PI / 180; k++;
				x.style.left = (50 + 38 * Math.cos(a)) + '%'; x.style.top = (50 + 38 * Math.sin(a)) + '%';
			});
		};
		sats.forEach(function (s, i) { s.addEventListener('click', function () { sel = i; show(); }); });
		setInterval(function () { sel = (sel + 1) % m; show(); }, 6000);
		show();
	}

	/* faq search */
	var q = document.getElementById('faqQ');
	if (q) q.addEventListener('input', function () {
		var v = q.value.trim();
		$$('.qa').forEach(function (d) { d.style.display = !v || d.textContent.indexOf(v) > -1 ? '' : 'none'; });
	});

	/* bottom nav active */
	$$('.bottom a').forEach(function (a) { if (a.href === location.href || (a.getAttribute('data-home') && location.pathname === '/')) a.classList.add('on'); });
})();
