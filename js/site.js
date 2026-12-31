/* The Jaiye Concierge: menu, homepage film, choosers, photo pile, cookie choice. */
(function () {
	'use strict';
	var $ = function (s, el) { return (el || document).querySelector(s); };
	var $$ = function (s, el) { return Array.prototype.slice.call((el || document).querySelectorAll(s)); };
	var calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	/* Runs once when something scrolls into view. */
	function whenSeen(el, share, go) {
		if (!window.IntersectionObserver) { go(); return; }
		var eye = new IntersectionObserver(function (seen) {
			if (seen.some(function (x) { return x.isIntersecting; })) { eye.disconnect(); go(); }
		}, { threshold: share });
		eye.observe(el);
	}

	/* Menu on phones */
	var toggle = $('.top__toggle'), drawer = $('#menu');
	if (toggle && drawer) {
		var setMenu = function (open) {
			drawer.classList.toggle('is-open', open);
			toggle.setAttribute('aria-expanded', String(open));
			toggle.textContent = open ? 'Close' : 'Menu';
		};
		toggle.addEventListener('click', function () { setMenu(!drawer.classList.contains('is-open')); });
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && drawer.classList.contains('is-open')) { setMenu(false); toggle.focus(); }
		});
	}

	/* Homepage film: plays by itself unless someone has asked for less movement or is saving data */
	var film = $('.js-film');
	if (film) {
		var play = $('.js-play'), where = $('.js-where'), clips = JSON.parse(film.dataset.clips);
		film.muted = true;
		var word = function () { play.textContent = film.paused ? 'Play' : 'Pause'; };
		var start = function () { var p = film.play(); if (p) { p.catch(word); } };
		film.addEventListener('play', word);
		film.addEventListener('pause', word);
		film.addEventListener('timeupdate', function () {
			var name = clips[0][1];
			clips.forEach(function (c) { if (film.currentTime >= parseFloat(c[0])) { name = c[1]; } });
			if (where.textContent !== name) { where.textContent = name; }
		});
		play.addEventListener('click', function () { if (film.paused) { start(); } else { film.pause(); } });
		if (!calm && !(navigator.connection && navigator.connection.saveData)) { start(); }
	}

	/* "Tell me what you need" */
	var needs = $('.js-needs');
	if (needs) {
		var chips = $$('button', needs), panels = $$('.needs__panels > .band');
		var pick = function (n) {
			chips.forEach(function (c, i) { c.setAttribute('aria-pressed', String(i === n)); });
			panels.forEach(function (p, i) { p.hidden = i !== n; });
		};
		chips.forEach(function (c, i) { c.addEventListener('click', function () { pick(i); }); });
		needs.hidden = false;
		pick(0);
	}

	/* Kind words */
	var quotes = $('.js-quotes');
	if (quotes) {
		var each = $$('.quote', quotes), at = 0, row = $('.quotes__buttons', quotes);
		var show = function (n) {
			at = (n + each.length) % each.length;
			each.forEach(function (q, i) { q.classList.toggle('is-on', i === at); });
		};
		quotes.classList.add('is-live');
		row.hidden = false;
		row.children[0].addEventListener('click', function () { show(at - 1); });
		row.children[1].addEventListener('click', function () { show(at + 1); });
		show(0);
	}

	/* The Enjoyment Club: life areas, matched to the tick boxes in the form */
	var areas = $('.js-areas');
	if (areas) {
		var rows = $$('button', areas);
		var tally = ['What would you hand over first?', 'One thing off your plate', 'Two things off your plate', 'Three things off your plate', 'Four things off your plate', 'Five things off your plate', 'All six. Go and enjoy yourself.'];
		var advice = ['Your choices will point you to a level.', 'Foundation covers two areas, so you can add one more.', 'That’s Foundation: two life areas, plus a trip a quarter.', 'Signature covers four areas, so you can add one more.', 'That’s Signature: four life areas, plus a trip a month.', 'Bespoke covers all six, so you can add the last one.', 'That’s Bespoke: all six life areas, plus up to two trips a month.'];
		var box = function (name) { return $$('#join input[name="areas[]"]').filter(function (i) { return i.value === name; })[0]; };
		var set = function (b, on) {
			b.setAttribute('aria-pressed', String(on));
			var n = rows.filter(function (r) { return r.getAttribute('aria-pressed') === 'true'; }).length;
			$('.js-tally').textContent = tally[n];
			$('.js-advice').textContent = advice[n];
		};
		rows.forEach(function (b, k) {
			b.addEventListener('click', function () {
				var on = b.getAttribute('aria-pressed') !== 'true', tick = box(b.dataset.area);
				set(b, on);
				if (tick) { tick.checked = on; }
			});
			var tick = box(b.dataset.area);
			if (tick) {
				tick.checked = false;
				tick.addEventListener('change', function () { set(b, tick.checked); });
			}
			b.style.transitionDelay = '0s, 0s, ' + k * 0.09 + 's, ' + k * 0.09 + 's';
		});
		if (!calm) {
			areas.classList.add('is-waiting');
			whenSeen(areas, 0.12, function () { areas.classList.remove('is-waiting'); });
		}
	}

	/* About: numbers that count up */
	var numbers = $('.js-numbers');
	if (numbers && !calm) {
		var nums = $$('.numbers__n', numbers).map(function (el) {
			var live = document.createElement('span'), read = document.createElement('span'), to = el.dataset.to;
			read.className = 'sr';
			read.textContent = to;
			live.setAttribute('aria-hidden', 'true');
			live.textContent = '0';
			el.textContent = '';
			el.append(read, live);
			return { el: live, to: to, n: parseInt(to, 10) };
		});
		whenSeen(numbers, 0.35, function () {
			var began = performance.now();
			var step = function (now) {
				var t = Math.min(1, (now - began) / 2200), p = 1 - Math.pow(1 - t, 3);
				nums.forEach(function (x) { x.el.textContent = t < 1 ? Math.round(x.n * p) : x.to; });
				if (t < 1) { requestAnimationFrame(step); }
			};
			requestAnimationFrame(step);
		});
	}

	/* About: the pile of Polaroids */
	var pile = $('.js-pile');
	if (pile) {
		var cards = $$('figure', pile), order = cards.map(function (c, i) { return i; });
		var tilt = [-5, 4, -3, 6, -6, 3, -4, 5, -2], xs = [0, 22, -26, 34, -14], ys = [0, 10, 16, 4, 20];
		var from = null, busy = false, said = $('.js-photo');
		var place = function (el, x, y, r) { el.style.transform = 'translate(calc(-50% + ' + x + 'px), ' + y + 'px) rotate(' + r + 'deg)'; };
		var draw = function () {
			order.forEach(function (k, i) {
				var c = cards[k], n = Math.min(i, 4);
				place(c, xs[n], ys[n], tilt[k % 9]);
				c.style.zIndex = 20 - i;
				c.style.opacity = i > 4 ? 0 : 1;
				c.style.pointerEvents = i ? 'none' : 'auto';
				c.style.cursor = i ? '' : 'grab';
				c.style.transition = '';
				if (i) { c.setAttribute('aria-hidden', 'true'); } else { c.removeAttribute('aria-hidden'); }
				/* Photos near the top load before they are needed */
				if (i < 6) { $('img', c).loading = 'eager'; }
			});
		};
		var name = function () { said.textContent = $('figcaption', cards[order[0]]).textContent; };
		var toss = function (way, y) {
			if (busy) { return; }
			var send = function () { order.push(order.shift()); busy = false; draw(); name(); };
			if (calm) { send(); return; }
			busy = true;
			var c = cards[order[0]];
			c.style.transition = '';
			place(c, way * 520, (y || 0) - 30, tilt[order[0] % 9] + way * 22);
			c.style.opacity = 0;
			setTimeout(send, 320);
		};
		cards.forEach(function (c, k) {
			c.addEventListener('pointerdown', function (e) {
				if (k !== order[0] || busy) { return; }
				from = [e.clientX, e.clientY];
				try { c.setPointerCapture(e.pointerId); } catch (x) { /* old browsers */ }
				c.style.transition = 'none';
			});
			c.addEventListener('pointermove', function (e) {
				if (!from || k !== order[0]) { return; }
				var x = e.clientX - from[0];
				place(c, x, (e.clientY - from[1]) / 2, tilt[k % 9] + x / 18);
			});
			var drop = function (e) {
				if (!from) { return; }
				var x = e.clientX - from[0], y = (e.clientY - from[1]) / 2;
				from = null;
				if (e.type === 'pointerup' && Math.abs(x) > 70) { toss(x > 0 ? 1 : -1, y); } else { draw(); }
			};
			c.addEventListener('pointerup', drop);
			c.addEventListener('pointercancel', drop);
		});
		$('.js-next').addEventListener('click', function () { toss(1); });
		$('.js-back').addEventListener('click', function () { if (!busy) { order.unshift(order.pop()); draw(); name(); } });
		pile.classList.add('is-live');
		draw();
	}

	/* Cookie choice. Analytics only loads after a yes. */
	var bar = $('#cookies');
	if (bar) {
		var read = function () { try { return localStorage.getItem('tjc-cookies'); } catch (e) { return null; } };
		var load = function () {
			if (window.dataLayer) { return; }
			window.dataLayer = [];
			window.gtag = function () { window.dataLayer.push(arguments); };
			window.gtag('js', new Date());
			window.gtag('config', bar.dataset.ga);
			var s = document.createElement('script');
			s.async = true;
			s.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(bar.dataset.ga);
			document.head.appendChild(s);
		};
		$$('[data-choice]', bar).forEach(function (b) {
			b.addEventListener('click', function () {
				var before = read();
				try { localStorage.setItem('tjc-cookies', b.dataset.choice); } catch (e) { /* asks again next time */ }
				bar.hidden = true;
				if (b.dataset.choice === 'yes') { load(); return; }
				if (before === 'yes') {
					document.cookie.split(';').forEach(function (c) {
						var n = c.split('=')[0].trim();
						if (/^_ga/.test(n)) {
							[location.hostname, '.' + location.hostname.replace(/^www\./, '')].forEach(function (d) {
								document.cookie = n + '=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/; domain=' + d;
							});
						}
					});
					location.reload();
				}
			});
		});
		$$('.js-cookies').forEach(function (b) { b.addEventListener('click', function () { bar.hidden = false; $('button', bar).focus(); }); });
		if (read() === 'yes') { load(); } else if (read() !== 'no') { bar.hidden = false; }
	}
}());
