/* Imbakan — front page scroll behaviour.
 *
 * Always on: the header's scroll state and progress line, and the menu marking the section in view.
 * Motion (skipped under prefers-reduced-motion, or without IntersectionObserver):
 *   - hero: the sun sinks behind the Superstitions, dusk falls, the building's shadow lengthens;
 *     the open unit's light stays on.
 *   - rate board: each row is posted in turn, its footprint growing to scale.
 *   - security: the route draws from the gate to your door, each stop lighting as the line reaches it.
 *   - Arizona notes, vehicle spaces, reservation steps and the map pin arrive once, when reached.
 *   - reviews: the rating counts up.
 * Every hidden state is scoped to html.ib-motion, which only this script adds, so without
 * JavaScript (or with reduced motion) everything is simply there.
 */
(function () {
	'use strict';

	var root = document.documentElement;
	var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var motion = !reduced && 'IntersectionObserver' in window;
	var header = document.querySelector('.ib-header');
	var hero = document.querySelector('.ib-hero');
	var facade = hero && hero.querySelector('.ib-facade');
	var route = document.querySelector('.ib-route');
	var stops = route ? route.querySelectorAll('.ib-route__stop') : [];

	var clamp = function (n) {
		return n < 0 ? 0 : n > 1 ? 1 : n;
	};

	/* ---------- Scroll-linked values, one rAF per frame ---------- */
	var ticking = false;
	var update = function () {
		ticking = false;
		var y = window.pageYOffset;
		var vh = window.innerHeight;
		var max = root.scrollHeight - vh;

		if (header) {
			header.classList.toggle('is-scrolled', y > 8);
			header.style.setProperty('--ib-progress', max > 0 ? (y / max).toFixed(4) : 0);
		}

		if (!motion) {
			return;
		}

		if (facade) {
			var h = hero.getBoundingClientRect();
			if (h.bottom > 0) {
				facade.style.setProperty('--ib-p', clamp(-h.top / h.height).toFixed(3));
			}
		}

		if (route) {
			var r = route.getBoundingClientRect();
			if (r.top < vh && r.bottom > 0) {
				// From the route's top at 80% of the viewport down to 45%, or its full height when stacked.
				var span = Math.max(r.height, vh * 0.35);
				var p = clamp((vh * 0.8 - r.top) / span);
				route.style.setProperty('--ib-route', p.toFixed(3));
				for (var i = 0; i < stops.length; i++) {
					stops[i].classList.toggle('is-lit', p > i / stops.length);
				}
			}
		}
	};
	var onScroll = function () {
		if (!ticking) {
			ticking = true;
			window.requestAnimationFrame(update);
		}
	};
	window.addEventListener('scroll', onScroll, { passive: true });
	window.addEventListener('resize', onScroll, { passive: true });

	/* ---------- Menu marks the section in view ---------- */
	if ('IntersectionObserver' in window) {
		var links = {};
		document.querySelectorAll('.ib-menu a[href*="#"]').forEach(function (a) {
			var id = a.getAttribute('href').split('#')[1];
			if (id) {
				links[id] = a;
			}
		});
		var setActive = function (id) {
			Object.keys(links).forEach(function (key) {
				var on = key === id;
				links[key].classList.toggle('is-active', on);
				if (on) {
					links[key].setAttribute('aria-current', 'true');
				} else {
					links[key].removeAttribute('aria-current');
				}
			});
		};
		var spy = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					setActive(entry.target.id);
				}
			});
		}, { rootMargin: '-45% 0px -54% 0px' });
		document.querySelectorAll('main > section').forEach(function (section) {
			spy.observe(section);
		});
	}

	if (!motion) {
		update();
		return;
	}

	root.classList.add('ib-motion');
	if (route) {
		route.classList.add('is-live');
	}

	/* ---------- Arrive once, when reached ---------- */
	var staggered = [
		['.ib-board__row', 45],
		['.ib-board__car-list > li', 70],
		['.ib-az__note', 80]
	];
	staggered.forEach(function (group) {
		document.querySelectorAll(group[0]).forEach(function (el, i) {
			el.classList.add('ib-arrive');
			// Stagger within what enters together, never more than ~4 deep.
			el.style.setProperty('--ib-d', (i % 4) * group[1] + 'ms');
		});
	});
	document.querySelectorAll('.ib-reserve__steps, .ib-map, .ib-reviews__lead').forEach(function (el) {
		el.classList.add('ib-arrive');
	});

	var big = document.querySelector('.ib-reviews__big');
	var countUp = function (el) {
		var target = parseFloat(el.textContent);
		if (!target) {
			return;
		}
		var decimals = (el.textContent.split('.')[1] || '').length;
		var start = null;
		var step = function (t) {
			if (start === null) {
				start = t;
			}
			var k = clamp((t - start) / 900);
			var eased = 1 - Math.pow(1 - k, 3);
			el.textContent = (target * eased).toFixed(decimals);
			if (k < 1) {
				window.requestAnimationFrame(step);
			}
		};
		el.textContent = (0).toFixed(decimals);
		window.requestAnimationFrame(step);
	};

	var io = new IntersectionObserver(function (entries) {
		entries.forEach(function (entry) {
			if (!entry.isIntersecting) {
				return;
			}
			entry.target.classList.add('is-in');
			if (entry.target === big) {
				countUp(big);
			}
			io.unobserve(entry.target);
		});
	}, { rootMargin: '0px 0px -12% 0px' });

	document.querySelectorAll('.ib-arrive').forEach(function (el) {
		io.observe(el);
	});
	if (big) {
		io.observe(big);
	}

	update();
})();
