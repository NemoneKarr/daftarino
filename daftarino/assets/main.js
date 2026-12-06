(function () {
	var root = document.documentElement;
	function on(id, fn) { var el = document.getElementById(id); if (el) el.addEventListener('click', fn); }
	try { if (localStorage.dfDark === '1') root.classList.add('dark'); } catch (e) {}
	on('theme', function () { var d = root.classList.toggle('dark'); try { localStorage.dfDark = d ? '1' : '0'; } catch (e) {} });
	on('menu', function () { document.getElementById('drawer').classList.toggle('open'); });
	on('up', function (e) { e.preventDefault(); window.scrollTo({ top: 0, behavior: 'smooth' }); });
	document.querySelectorAll('[data-tab]').forEach(function (b) {
		b.addEventListener('click', function () {
			document.querySelectorAll('[data-tab]').forEach(function (x) { x.classList.toggle('on', x === b); });
			document.querySelectorAll('.pane').forEach(function (p) { p.hidden = p.id !== b.dataset.tab; });
		});
	});
	var t = document.querySelector('.timer');
	if (t) {
		var tick = function () {
			var s = Math.max(0, t.dataset.end - Math.floor(Date.now() / 1000));
			[Math.floor(s / 3600), Math.floor(s / 60) % 60, s % 60].forEach(function (v, i) { t.querySelectorAll('b')[i].textContent = v.toLocaleString('fa-IR'); });
		};
		tick(); setInterval(tick, 1000);
	}
	var hero = document.getElementById('hero'), n = 0;
	if (hero && hero.children.length > 1) setInterval(function () {
		n = (n + 1) % hero.children.length;
		hero.scrollTo({ left: hero.children[n].offsetLeft - hero.children[0].offsetLeft, behavior: 'smooth' });
	}, 5000);
})();
