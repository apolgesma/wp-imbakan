/* Imbakan — front page: the year chart and the reservation form.
 * The reservation form is a demo: it validates and confirms, and makes no network request and
 * writes no storage of any kind.
 */
(function () {
	'use strict';

	var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	/* ---------- Year chart: detail panel follows hover/focus/click ---------- */
	var year = document.querySelector('[data-ib-year]');
	if (year) {
		var detail = year.querySelector('[data-ib-year-detail]');
		var hits = year.querySelectorAll('[data-ib-month]');
		var nowMonth = year.querySelector('.is-now [data-ib-month]');
		var showMonth = function (btn) {
			hits.forEach(function (h) {
				h.classList.toggle('is-active', h === btn);
			});
			detail.querySelector('[data-ib-d-name]').textContent = btn.getAttribute('data-name');
			detail.querySelector('[data-ib-d-high]').textContent = btn.getAttribute('data-high');
			detail.querySelector('[data-ib-d-move]').textContent = btn.getAttribute('data-move');
			detail.querySelector('[data-ib-d-note]').textContent = btn.getAttribute('data-note');
			detail.querySelector('[data-ib-d-now]').hidden = btn !== nowMonth;
		};
		hits.forEach(function (btn) {
			btn.addEventListener('mouseenter', function () {
				showMonth(btn);
			});
			btn.addEventListener('focus', function () {
				showMonth(btn);
			});
			btn.addEventListener('click', function () {
				showMonth(btn);
			});
		});
		year.addEventListener('mouseleave', function () {
			if (nowMonth && !year.contains(document.activeElement)) {
				showMonth(nowMonth);
			}
		});
		if (nowMonth) {
			nowMonth.classList.add('is-active');
		}
	}

	/* ---------- Year chart: bars grow once, when the chart is in view ---------- */
	if (year && !reduced && 'IntersectionObserver' in window) {
		var yio = new IntersectionObserver(function (entries) {
			if (entries[0].isIntersecting) {
				year.classList.add('is-in');
				yio.disconnect();
			}
		}, { threshold: 0.3 });
		yio.observe(year);
	} else if (year) {
		year.classList.add('is-in');
	}

	/* ---------- Reservation ---------- */
	var wrap = document.querySelector('[data-ib-reserve]');
	if (!wrap) {
		return;
	}

	var config;
	try {
		config = JSON.parse(wrap.getAttribute('data-config'));
	} catch (err) {
		return;
	}

	var form = wrap.querySelector('[data-ib-reserve-form]');
	var ticket = wrap.querySelector('[data-ib-ticket]');
	var done = wrap.querySelector('[data-ib-done]');
	var errorsBox = form.querySelector('[data-ib-errors]');
	var submit = form.querySelector('[data-ib-submit]');
	var unitSel = form.querySelector('#ib-unit');
	var dateIn = form.querySelector('#ib-date');
	var military = form.querySelector('[data-ib-military]');

	submit.disabled = false;

	function money(n) {
		var r = Math.round(n * 100) / 100;
		return '$' + (r % 1 === 0 ? r.toLocaleString('en-US') : r.toFixed(2));
	}

	function updateTicket() {
		var u = config.units[unitSel.value];
		if (!u) {
			return;
		}
		var rate = u.price;
		var off = military.checked ? Math.round(rate * config.military) / 100 : 0;
		var monthly = rate - off;
		var first = config.promo ? 1 : monthly;
		ticket.querySelector('[data-ib-t-unit]').textContent = u.name;
		ticket.querySelector('[data-ib-t-left]').textContent = u.left === 1 ? 'Last one at this price' : u.left + ' left at this price';
		ticket.querySelector('[data-ib-t-rate]').textContent = money(rate);
		ticket.querySelector('[data-ib-t-mil-row]').hidden = !off;
		ticket.querySelector('[data-ib-t-mil]').textContent = '−' + money(off);
		ticket.querySelector('[data-ib-t-first]').textContent = money(first);
		ticket.querySelector('[data-ib-t-due]').textContent = money(first + config.fee);
		ticket.querySelector('[data-ib-t-then]').textContent = 'Then ' + money(monthly) + ' a month. Cancel any time before your next billing date.';
	}

	unitSel.addEventListener('change', updateTicket);
	military.addEventListener('change', updateTicket);
	updateTicket();

	// Default move-in date: tomorrow (within the allowed range).
	if (!dateIn.value) {
		var parts = dateIn.min.split('-').map(Number);
		var t = new Date(Date.UTC(parts[0], parts[1] - 1, parts[2] + 1));
		var iso = t.toISOString().slice(0, 10);
		dateIn.value = iso <= dateIn.max ? iso : dateIn.min;
	}

	/* Hand-off from unit cards and the calculator: pick the unit, then go to the form. */
	document.addEventListener('click', function (e) {
		var link = e.target.closest('[data-ib-reserve-unit]');
		if (!link || link.getAttribute('aria-disabled') === 'true') {
			return;
		}
		var key = link.getAttribute('data-ib-reserve-unit');
		if (!config.units[key]) {
			return;
		}
		e.preventDefault();
		unitSel.value = key;
		updateTicket();
		if (!done.hidden) {
			showForm();
		}
		document.getElementById('reserve').scrollIntoView({ behavior: reduced ? 'auto' : 'smooth', block: 'start' });
		history.replaceState(null, '', '?unit=' + encodeURIComponent(key) + '#reserve');
		setTimeout(function () {
			(form.querySelector('#ib-name').value ? dateIn : form.querySelector('#ib-name')).focus({ preventScroll: true });
		}, reduced ? 0 : 500);
	});

	/* Validation */
	var rules = [
		{ id: 'ib-unit', test: function (v) { return !!config.units[v]; }, msg: 'Choose a unit.' },
		{ id: 'ib-date', test: function (v) { return !!v && v >= dateIn.min && v <= dateIn.max; }, msg: 'Choose a move-in date within the next ' + config.hold + ' days.' },
		{ id: 'ib-name', test: function (v) { return v.trim().length >= 2; }, msg: 'Enter your full name.' },
		{ id: 'ib-phone', test: function (v) { var d = v.replace(/\D/g, ''); return d.length === 10 || (d.length === 11 && d.charAt(0) === '1'); }, msg: 'Enter a 10-digit US mobile number, like 480 555 0142.' },
		{ id: 'ib-email', test: function (v) { return !v.trim() || /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v.trim()); }, msg: 'Check the email address, or leave it empty.' }
	];

	function clearError(input) {
		var field = input.closest('.ib-field');
		var err = field && field.querySelector('.ib-field__error');
		if (err) {
			err.remove();
		}
		if (field) {
			field.classList.remove('has-error');
		}
		input.removeAttribute('aria-invalid');
		var desc = (input.getAttribute('aria-describedby') || '').split(' ').filter(function (x) {
			return x && x !== input.id + '-error';
		});
		if (desc.length) {
			input.setAttribute('aria-describedby', desc.join(' '));
		} else {
			input.removeAttribute('aria-describedby');
		}
	}

	function setError(input, msg) {
		clearError(input);
		var field = input.closest('.ib-field');
		var p = document.createElement('p');
		p.className = 'ib-field__error';
		p.id = input.id + '-error';
		p.textContent = msg;
		field.appendChild(p);
		field.classList.add('has-error');
		input.setAttribute('aria-invalid', 'true');
		input.setAttribute('aria-describedby', ((input.getAttribute('aria-describedby') || '') + ' ' + p.id).trim());
	}

	function validate() {
		var failed = [];
		rules.forEach(function (r) {
			var input = form.querySelector('#' + r.id);
			if (r.test(input.value)) {
				clearError(input);
			} else {
				setError(input, r.msg);
				failed.push(r);
			}
		});
		return failed;
	}

	// Clear an error as soon as the value becomes valid while typing. Not on blur: blur fires on
	// mousedown of the submit button, and removing the message there would shift the button away
	// from under the pointer so the click misses.
	rules.forEach(function (r) {
		var input = form.querySelector('#' + r.id);
		input.addEventListener(input.tagName === 'SELECT' || input.type === 'date' ? 'change' : 'input', function () {
			if (input.getAttribute('aria-invalid') === 'true' && r.test(input.value)) {
				clearError(input);
			}
		});
	});

	function showForm() {
		done.hidden = true;
		form.hidden = false;
	}

	form.addEventListener('submit', function (e) {
		e.preventDefault();
		var failed = validate();
		var list = errorsBox.querySelector('ul');
		list.textContent = '';
		if (failed.length) {
			failed.forEach(function (r) {
				var li = document.createElement('li');
				var a = document.createElement('a');
				a.href = '#' + r.id;
				a.textContent = r.msg;
				a.addEventListener('click', function (ev) {
					ev.preventDefault();
					form.querySelector('#' + r.id).focus();
				});
				li.appendChild(a);
				list.appendChild(li);
			});
			errorsBox.hidden = false;
			errorsBox.focus();
			return;
		}
		errorsBox.hidden = true;

		var u = config.units[unitSel.value];
		var d = dateIn.value.split('-').map(Number);
		var when = new Date(Date.UTC(d[0], d[1] - 1, d[2])).toLocaleDateString('en-US', { weekday: 'long', month: 'long', day: 'numeric', timeZone: 'UTC' });
		var name = form.querySelector('#ib-name').value.trim().split(/\s+/)[0];
		done.querySelector('[data-ib-done-title]').textContent = name + ', your ' + u.name + ' is held for ' + when + '.';
		done.querySelector('[data-ib-done-text]').textContent = 'Nothing to pay today. The lease link and your gate code would be texted to ' + form.querySelector('#ib-phone').value.trim() + '. Bring a disc lock, or buy one at the office.';
		form.hidden = true;
		done.hidden = false;
		done.focus();
	});

	done.querySelector('[data-ib-edit]').addEventListener('click', function () {
		showForm();
		form.querySelector('#ib-name').focus();
	});
})();
