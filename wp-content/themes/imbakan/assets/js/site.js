/* Imbakan — every page: menu toggle, live gate/office status, mobile bar. No dependencies. */
(function () {
	'use strict';

	/* ---------- In-page links: render every section before the jump ----------
	 * Off-screen front-page sections skip rendering (content-visibility in front.css) and hold a
	 * placeholder height. Before a jump to an anchor, render them all so it lands exactly.
	 */
	var renderAll = function () {
		document.documentElement.classList.add('ib-cv-off');
	};
	if (location.hash) {
		renderAll();
	}
	document.addEventListener('click', function (e) {
		var link = e.target.closest ? e.target.closest('a[href*="#"]') : null;
		if (link && link.hash && link.pathname === location.pathname) {
			renderAll();
		}
	}, true);

	/* ---------- Menu toggle ---------- */
	var toggle = document.querySelector('[data-ib-nav-toggle]');
	var nav = document.querySelector('[data-ib-nav]');

	function setMenu(open, returnFocus) {
		if (!toggle || !nav) {
			return;
		}
		toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		nav.classList.toggle('is-open', open);
		if (!open && returnFocus) {
			toggle.focus();
		}
	}

	if (toggle && nav) {
		toggle.addEventListener('click', function () {
			setMenu(toggle.getAttribute('aria-expanded') !== 'true');
		});
		nav.addEventListener('click', function (e) {
			if (e.target.closest('a')) {
				setMenu(false);
			}
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
				setMenu(false, true);
			}
		});
		window.matchMedia('(min-width: 1061px)').addEventListener('change', function (mq) {
			if (mq.matches) {
				setMenu(false);
			}
		});
	}

	/* ---------- Gate and office status, in the business time zone ---------- */
	var status = document.querySelector('[data-ib-status]');

	function minutes(hm) {
		var p = hm.split(':');
		return parseInt(p[0], 10) * 60 + parseInt(p[1], 10);
	}

	function fmt(hm) {
		var m = minutes(hm);
		var h = Math.floor(m / 60) % 24;
		var mm = m % 60;
		var suffix = h >= 12 ? 'PM' : 'AM';
		var h12 = h % 12 === 0 ? 12 : h % 12;
		return h12 + (mm ? ':' + (mm < 10 ? '0' : '') + mm : '') + ' ' + suffix;
	}

	function nowIn(tz) {
		var parts = {};
		try {
			new Intl.DateTimeFormat('en-US', {
				timeZone: tz,
				weekday: 'short',
				hour: '2-digit',
				minute: '2-digit',
				hourCycle: 'h23'
			}).formatToParts(new Date()).forEach(function (p) {
				parts[p.type] = p.value;
			});
		} catch (err) {
			return null;
		}
		return {
			day: String(parts.weekday).toLowerCase().slice(0, 3),
			min: parseInt(parts.hour, 10) * 60 + parseInt(parts.minute, 10)
		};
	}

	function updateStatus() {
		var data;
		try {
			data = JSON.parse(status.getAttribute('data-hours'));
		} catch (err) {
			return;
		}
		var now = nowIn(data.tz);
		if (!now || !data.gate) {
			return;
		}
		var text = status.querySelector('.ib-status__text');
		var gateOpen = now.min >= minutes(data.gate[0]) && now.min < minutes(data.gate[1]);
		var office = data.office[now.day];
		var officeOpen = office && now.min >= minutes(office[0]) && now.min < minutes(office[1]);
		var msg;
		if (gateOpen) {
			msg = 'Gate open until ' + fmt(data.gate[1]);
			msg += officeOpen ? ' · Office open until ' + fmt(office[1]) : ' · Office closed now';
		} else {
			msg = 'Gate closed · Opens at ' + fmt(data.gate[0]) + ', Arizona time';
		}
		text.textContent = msg;
		status.classList.toggle('is-open', gateOpen);
		status.classList.toggle('is-closed', !gateOpen);
	}

	if (status) {
		updateStatus();
		setInterval(updateStatus, 60000);
	}

	/* ---------- Mobile bar: hide while a section with its own Reserve button is on screen ---------- */
	var bar = document.querySelector('[data-ib-mobile-bar]');
	var cover = document.querySelectorAll('.ib-hero, #calculator, #reserve, .ib-footer');
	if (bar && cover.length && 'IntersectionObserver' in window) {
		var visible = new Set();
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					visible.add(entry.target);
				} else {
					visible.delete(entry.target);
				}
			});
			bar.classList.toggle('is-hidden', visible.size > 0);
		}, { threshold: 0.12 });
		cover.forEach(function (el) {
			io.observe(el);
		});
	}
})();
