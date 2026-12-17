/* Imbakan — storage size calculator.
 *
 * Every item has a real footprint (feet). Boxes and bins stack four high in 3×3 ft blocks of 16.
 * For each unit size, smallest first, the items are packed onto the floor with first-fit
 * decreasing-height shelf packing (rotation allowed). Units 10 ft wide and 15 ft deep or more keep
 * a 2 ft walkway clear along one wall. The first size they fit in is the recommendation, and the
 * plan drawn is the packing that proved it.
 */
(function () {
	'use strict';

	var root = document.querySelector('[data-ib-calc]');
	if (!root) {
		return;
	}

	var data;
	try {
		data = JSON.parse(root.getAttribute('data-calc'));
	} catch (err) {
		return;
	}

	var SVGNS = 'http://www.w3.org/2000/svg';
	var BLOCK = 16; // boxes in a full 3×3 ft block (2×2 columns, 4 high)
	var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	var live = root.querySelector('[data-ib-calc-live]');
	var planBox = root.querySelector('[data-ib-plan]');
	var recLabel = root.querySelector('[data-ib-rec-label]');
	var recSize = root.querySelector('[data-ib-rec-size]');
	var recType = root.querySelector('[data-ib-rec-type]');
	var statFloor = root.querySelector('[data-ib-stat-floor]');
	var statPieces = root.querySelector('[data-ib-stat-pieces]');
	var statBoxes = root.querySelector('[data-ib-stat-boxes]');
	var why = root.querySelector('[data-ib-why]');
	var options = root.querySelector('[data-ib-options]');
	var reserve = root.querySelector('[data-ib-calc-reserve]');
	var srStatus = root.querySelector('[data-ib-calc-status]');
	var chips = root.querySelectorAll('[data-ib-preset]');
	var rows = root.querySelectorAll('[data-ib-item]');
	var peek = root.querySelector('[data-ib-peek]');
	var peekText = root.querySelector('[data-ib-peek-text]');

	var counts = {};
	var chosenType = null; // user override of climate / drive-up
	var lastKeys = {};
	var debounce;

	/* ---------- Sizes: unique width×depth from the units, smallest floor first ---------- */
	var sizes = [];
	data.units.forEach(function (u) {
		var found = sizes.filter(function (s) {
			return s.w === u.w && s.d === u.d;
		})[0];
		if (!found) {
			found = { w: u.w, d: u.d, size: u.size, units: {} };
			sizes.push(found);
		}
		found.units[u.type] = u;
	});
	sizes.sort(function (a, b) {
		return a.w * a.d - b.w * b.d || a.w - b.w;
	});

	function shortLabel(label) {
		return label.split(/[,(]/)[0].trim();
	}

	function money(n) {
		return '$' + (Math.round(n) === n ? n.toLocaleString('en-US') : n.toFixed(2));
	}

	/* ---------- Items → pieces ----------
	 * Furniture marked "top" carries boxes two high (one 18 in. column per 1.5×1.5 ft of top).
	 * Boxes go there first, then onto the floor in stacks of four.
	 */
	function pieces(c) {
		c = c || counts;
		var out = [];
		var furniture = [];
		Object.keys(c).forEach(function (id) {
			var item = data.items[id];
			if (!item || item.stack || !c[id]) {
				return;
			}
			for (var i = 0; i < c[id]; i++) {
				var piece = {
					key: id + '-' + i,
					id: id,
					label: shortLabel(item.label),
					long: item.label + ' (' + item.w + ' × ' + item.d + ' ft)',
					w: item.w,
					d: item.d,
					heat: !!item.heat,
					stack: false,
					cap: item.top ? Math.floor(item.w / 1.5) * Math.floor(item.d / 1.5) * 2 : 0,
					onTop: 0
				};
				furniture.push(piece);
				out.push(piece);
			}
		});

		// Two pools: boxes and bins share stacks and ride on furniture first; heat-sensitive
		// keepsakes stay together in their own stacks on the floor.
		var pools = { plain: { n: 0, ids: [] }, heat: { n: 0, ids: [] } };
		Object.keys(c).forEach(function (id) {
			var item = data.items[id];
			if (item && item.stack && c[id]) {
				var pool = pools[item.heat ? 'heat' : 'plain'];
				pool.n += c[id];
				pool.ids.push(id);
			}
		});

		furniture.forEach(function (f) {
			var put = Math.min(f.cap, pools.plain.n);
			if (put > 0) {
				f.onTop = put;
				pools.plain.n -= put;
			}
		});

		['plain', 'heat'].forEach(function (kind) {
			var pool = pools[kind];
			var noun = kind === 'heat' ? 'keepsakes' : (pool.ids.length > 1 ? 'boxes & bins' : (pool.ids[0] === 'totes' ? 'bins' : 'boxes'));
			var left = pool.n;
			var b = 0;
			while (left > 0) {
				var inBlock = Math.min(BLOCK, left);
				out.push({
					key: kind + '-' + b + '-' + inBlock,
					id: pool.ids.join('+'),
					label: inBlock + ' ' + noun,
					long: inBlock + ' ' + noun + ', stacked 4 high',
					w: 3,
					d: inBlock > 8 ? 3 : 1.5,
					heat: kind === 'heat',
					stack: true
				});
				left -= inBlock;
				b++;
			}
		});

		furniture.forEach(function (f) {
			if (f.onTop) {
				f.label += ' +' + f.onTop;
				f.long += ', with ' + f.onTop + ' boxes on top';
				f.key += '-t' + f.onTop;
			}
		});
		return out;
	}

	/* ---------- Packing ---------- */
	/* Skyline bottom-left packing, filling from the back wall (y = 0) toward the door (y = D).
	 * Each piece goes where its front edge ends up closest to the back wall, trying both rotations.
	 * Several piece orders are tried; the first that fits everything wins. Units deeper than 15 ft
	 * keep a 2 ft walkway clear along one wall.
	 */
	var ORDERS = [
		function (a, b) { return Math.max(b.w, b.d) - Math.max(a.w, a.d) || b.w * b.d - a.w * a.d; },
		function (a, b) { return b.w * b.d - a.w * a.d; },
		function (a, b) { return Math.min(b.w, b.d) - Math.min(a.w, a.d) || Math.max(b.w, b.d) - Math.max(a.w, a.d); },
		function (a, b) { return (b.w + b.d) - (a.w + a.d); }
	];

	function skyline(list, W, D, aisle) {
		var uw = W - aisle;
		var sky = [{ x: aisle, y: 0, w: uw }];
		var placed = [];
		var eps = 1e-9;

		function fitAt(i, w) {
			var x = sky[i].x;
			if (x + w > aisle + uw + eps) {
				return -1;
			}
			var y = 0;
			var left = w;
			for (var j = i; j < sky.length && left > eps; j++) {
				y = Math.max(y, sky[j].y);
				left -= sky[j].w;
			}
			return left > eps ? -1 : y;
		}

		function add(x, top, w) {
			var next = [];
			sky.forEach(function (s) {
				var s0 = s.x;
				var s1 = s.x + s.w;
				if (s1 <= x + eps || s0 >= x + w - eps) {
					next.push(s);
					return;
				}
				if (s0 < x - eps) {
					next.push({ x: s0, y: s.y, w: x - s0 });
				}
				if (s1 > x + w + eps) {
					next.push({ x: x + w, y: s.y, w: s1 - (x + w) });
				}
			});
			next.push({ x: x, y: top, w: w });
			next.sort(function (a, b) {
				return a.x - b.x;
			});
			sky = [];
			next.forEach(function (s) {
				var last = sky[sky.length - 1];
				if (last && Math.abs(last.y - s.y) < eps) {
					last.w += s.w;
				} else {
					sky.push({ x: s.x, y: s.y, w: s.w });
				}
			});
		}

		for (var k = 0; k < list.length; k++) {
			var p = list[k];
			var best = null;
			var orients = p.w === p.d ? [[p.w, p.d]] : [[p.w, p.d], [p.d, p.w]];
			for (var o = 0; o < orients.length; o++) {
				var w = orients[o][0];
				var d = orients[o][1];
				for (var i = 0; i < sky.length; i++) {
					var y = fitAt(i, w);
					if (y < 0 || y + d > D + eps) {
						continue;
					}
					if (!best || y + d < best.y + best.d - eps || (Math.abs(y + d - best.y - best.d) < eps && sky[i].x < best.x)) {
						best = { x: sky[i].x, y: y, w: w, d: d };
					}
				}
			}
			if (!best) {
				return null;
			}
			placed.push({ p: p, x: best.x, y: best.y, w: best.w, d: best.d });
			add(best.x, best.y + best.d, best.w);
		}
		return placed;
	}

	function pack(list, W, D) {
		var aisle = W >= 10 && D > 15 ? 2 : 0;
		for (var o = 0; o < ORDERS.length; o++) {
			var placed = skyline(list.slice().sort(ORDERS[o]), W, D, aisle);
			if (placed) {
				return { placed: placed, aisle: aisle, W: W, D: D };
			}
		}
		return null;
	}

	function recommend(list) {
		for (var i = 0; i < sizes.length; i++) {
			var r = pack(list, sizes[i].w, sizes[i].d);
			if (r) {
				r.size = sizes[i];
				return r;
			}
		}
		return null;
	}

	/* ---------- Drawing ---------- */
	function el(name, attrs, parent) {
		var node = document.createElementNS(SVGNS, name);
		Object.keys(attrs || {}).forEach(function (k) {
			node.setAttribute(k, attrs[k]);
		});
		if (parent) {
			parent.appendChild(node);
		}
		return node;
	}

	function draw(result) {
		planBox.textContent = '';
		var W = result.W;
		var D = result.D;
		var pad = 1.2;
		var vbW = W + pad * 2;
		var vbH = D + pad * 2 + 0.6;
		var avail = Math.max(planBox.clientWidth - 24, 200);
		var maxH = window.innerWidth < 720 ? 300 : 360;
		var scale = Math.min(maxH / vbH, avail / vbW, 34);
		var fontFt = 11 / scale;

		var svg = el('svg', {
			viewBox: (-pad) + ' ' + (-pad) + ' ' + vbW + ' ' + vbH,
			width: Math.round(vbW * scale),
			height: Math.round(vbH * scale),
			role: 'img',
			'aria-label': 'Floor plan of a ' + result.size.size + ' ft unit with ' + result.placed.length + ' items packed in.'
		}, planBox);

		var defs = el('defs', {}, svg);
		var pat = el('pattern', { id: 'ib-aisle-hatch', width: 0.6, height: 0.6, patternUnits: 'userSpaceOnUse', patternTransform: 'rotate(45)' }, defs);
		el('rect', { width: 0.6, height: 0.6, fill: '#fbf8f2' }, pat);
		el('line', { x1: 0, y1: 0, x2: 0, y2: 0.6, stroke: '#d9cbb2', 'stroke-width': 0.12 }, pat);

		el('rect', { class: 'ib-plan__floor', x: 0, y: 0, width: W, height: D }, svg);
		var grid = el('g', { class: 'ib-plan__grid' }, svg);
		for (var gx = 1; gx < W; gx++) {
			el('line', { x1: gx, y1: 0, x2: gx, y2: D }, grid);
		}
		for (var gy = 1; gy < D; gy++) {
			el('line', { x1: 0, y1: gy, x2: W, y2: gy }, grid);
		}
		if (result.aisle) {
			el('rect', { class: 'ib-plan__aisle', x: 0.05, y: 0.05, width: result.aisle - 0.1, height: D - 0.1 }, svg);
			var at = el('text', { class: 'ib-plan__dim', x: result.aisle / 2, y: D / 2, 'text-anchor': 'middle', transform: 'rotate(-90 ' + (result.aisle / 2) + ' ' + (D / 2) + ')', 'font-size': fontFt * 0.95 }, svg);
			at.textContent = 'walkway';
		}

		var keysNow = {};
		result.placed.forEach(function (pl) {
			var g = el('g', { class: 'ib-plan__item' + (pl.p.heat ? ' is-heat' : '') + (pl.p.stack ? ' is-stack' : '') + (!lastKeys[pl.p.key] && !reduced ? ' is-new' : '') }, svg);
			keysNow[pl.p.key] = true;
			var t = el('title', {}, g);
			t.textContent = pl.p.long + (pl.p.heat ? ' — heat-sensitive' : '');
			el('rect', { x: pl.x + 0.05, y: pl.y + 0.05, width: pl.w - 0.1, height: pl.d - 0.1 }, g);
			var textW = pl.p.label.length * fontFt * 0.55;
			if (textW < pl.w - 0.2 && fontFt * 1.1 < pl.d) {
				var tx = el('text', { x: pl.x + pl.w / 2, y: pl.y + pl.d / 2, 'text-anchor': 'middle', 'dominant-baseline': 'central', 'font-size': fontFt }, g);
				tx.textContent = pl.p.label;
			} else if (pl.p.label.length * fontFt * 0.55 < pl.d - 0.2 && fontFt * 1.1 < pl.w) {
				var cx = pl.x + pl.w / 2;
				var cy = pl.y + pl.d / 2;
				var tv = el('text', { x: cx, y: cy, 'text-anchor': 'middle', 'dominant-baseline': 'central', 'font-size': fontFt, transform: 'rotate(-90 ' + cx + ' ' + cy + ')' }, g);
				tv.textContent = pl.p.label;
			}
		});
		lastKeys = keysNow;

		// door along the front wall, and dimensions
		el('line', { class: 'ib-plan__door', x1: W * 0.1, y1: D, x2: W * 0.9, y2: D }, svg);
		var dt = el('text', { class: 'ib-plan__dim', x: W / 2, y: D + fontFt * 1.5, 'text-anchor': 'middle', 'font-size': fontFt }, svg);
		dt.textContent = 'Door · ' + W + ' ft';
		var dd = el('text', { class: 'ib-plan__dim', x: W + fontFt * 1.2, y: D / 2, 'text-anchor': 'middle', 'font-size': fontFt, transform: 'rotate(90 ' + (W + fontFt * 1.2) + ' ' + (D / 2) + ')' }, svg);
		dd.textContent = D + ' ft deep';
	}

	/* ---------- State → UI ---------- */
	function render() {
		var list = pieces();
		var heatItems = [];
		var boxes = 0;
		var piecesCount = 0;
		Object.keys(counts).forEach(function (id) {
			var item = data.items[id];
			if (!counts[id] || !item) {
				return;
			}
			if (item.stack) {
				boxes += counts[id];
			} else {
				piecesCount += counts[id];
			}
			if (item.heat) {
				heatItems.push(shortLabel(item.label).toLowerCase());
			}
		});

		rows.forEach(function (row) {
			row.classList.toggle('has-count', !!counts[row.getAttribute('data-ib-item')]);
		});

		statPieces.textContent = piecesCount;
		statBoxes.textContent = boxes;
		options.textContent = '';
		why.textContent = '';

		if (!list.length) {
			recLabel.textContent = 'Add a few things, or start from a home above';
			recSize.textContent = '—';
			recType.textContent = '';
			statFloor.textContent = '0%';
			planBox.innerHTML = '<p class="ib-plan__empty">Your unit appears here, drawn to scale, as you add things.</p>';
			lastKeys = {};
			setReserve(null);
			setPeek('Add a few things');
			announce('No items selected.');
			return;
		}

		var result = recommend(list);
		if (!result) {
			var biggest = sizes[sizes.length - 1];
			recLabel.textContent = 'That is more than our largest unit';
			recSize.textContent = biggest.size + '+';
			recType.textContent = 'Two units, or call us to plan it';
			statFloor.textContent = '>100%';
			planBox.innerHTML = '<p class="ib-plan__empty">Too much for one ' + biggest.size + '. Many customers take two units side by side; we can hold neighbouring doors.</p>';
			lastKeys = {};
			setReserve(null);
			setPeek('More than one ' + biggest.size);
			announce('Too much for one unit. Consider two units.');
			return;
		}

		var size = result.size;
		var area = 0;
		result.placed.forEach(function (pl) {
			area += pl.w * pl.d;
		});
		var pct = Math.round(area / (size.w * size.d) * 100);

		var wantClimate = heatItems.length > 0;
		var type = chosenType && size.units[chosenType] ? chosenType : (wantClimate && size.units.climate ? 'climate' : (size.units.driveup ? 'driveup' : 'climate'));
		var unit = size.units[type];

		recLabel.textContent = 'You need a';
		recSize.textContent = size.size;
		recType.textContent = (type === 'climate' ? 'Climate-controlled' : 'Drive-up') + ' · ' + money(unit.price) + '/month';
		statFloor.textContent = pct + '%';

		var reason = '';
		if (wantClimate) {
			var listText = heatItems.slice(0, 3).join(', ') + (heatItems.length > 3 ? ' and more' : '');
			if (size.units.climate) {
				reason = '<strong>Climate-controlled</strong>, because of your ' + escapeHtml(listText) + '. A closed metal unit in a Mesa July gets far hotter than the air outside; ours stay under 80°F.';
			} else {
				reason = 'You have heat-sensitive things (' + escapeHtml(listText) + '), but we have no climate-controlled ' + size.size + '. Ask us about splitting them into a smaller climate unit.';
			}
		} else if (size.units.climate && size.units.driveup) {
			reason = 'Nothing here minds the heat, so <strong>drive-up</strong> works and saves ' + money(size.units.climate.price - size.units.driveup.price) + ' a month.';
		}
		if (result.aisle) {
			reason += (reason ? ' ' : '') + 'Packed with a 2 ft walkway along one wall so you can reach the back.';
		}
		why.innerHTML = reason;

		['climate', 'driveup'].forEach(function (t) {
			var u = size.units[t];
			if (!u) {
				return;
			}
			var b = document.createElement('button');
			b.type = 'button';
			b.className = 'ib-opt';
			b.setAttribute('aria-pressed', t === type ? 'true' : 'false');
			b.disabled = !u.left;
			b.innerHTML = '<span class="ib-opt__name">' + (t === 'climate' ? 'Climate-controlled' : 'Drive-up') + '</span>' +
				'<span class="ib-opt__price">' + money(u.price) + ' <small>/ month</small></span>' +
				'<span class="ib-opt__left">' + (u.left ? u.left + ' left' : 'Waitlist only') + '</span>';
			b.addEventListener('click', function () {
				chosenType = t;
				render();
			});
			options.appendChild(b);
		});

		draw(result);
		setReserve(unit);
		setPeek('You need a <strong>' + size.size + '</strong> ' + (type === 'climate' ? 'climate' : 'drive-up') + ' · ' + money(unit.price) + '/mo');
		announce('Recommended: ' + size.size + ' ' + (type === 'climate' ? 'climate-controlled' : 'drive-up') + ' unit, ' + money(unit.price) + ' a month. ' + pct + ' percent of the floor used.');
	}

	function escapeHtml(s) {
		return s.replace(/[&<>"']/g, function (c) {
			return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
		});
	}

	function setReserve(unit) {
		if (!unit) {
			reserve.setAttribute('aria-disabled', 'true');
			reserve.setAttribute('href', '#reserve');
			reserve.removeAttribute('data-ib-reserve-unit');
			reserve.textContent = 'Reserve this unit';
			return;
		}
		reserve.removeAttribute('aria-disabled');
		reserve.setAttribute('href', '?unit=' + encodeURIComponent(unit.key) + '#reserve');
		reserve.setAttribute('data-ib-reserve-unit', unit.key);
		reserve.textContent = 'Reserve this ' + unit.size + (unit.left ? ' · ' + unit.left + ' left' : '');
	}

	function setPeek(text) {
		if (peek) {
			peek.hidden = false;
			peekText.innerHTML = text;
		}
	}

	function announce(msg) {
		clearTimeout(debounce);
		debounce = setTimeout(function () {
			srStatus.textContent = msg;
		}, 600);
	}

	/* ---------- Inputs ---------- */
	function setCount(id, n, fromUser) {
		var input = root.querySelector('#ib-item-' + id);
		var max = input ? parseInt(input.max, 10) : 99;
		n = Math.max(0, Math.min(max, parseInt(n, 10) || 0));
		counts[id] = n;
		if (input && String(input.value) !== String(n)) {
			input.value = n;
		}
		if (fromUser) {
			chips.forEach(function (c) {
				c.setAttribute('aria-pressed', 'false');
			});
		}
	}

	rows.forEach(function (row) {
		var id = row.getAttribute('data-ib-item');
		var input = row.querySelector('input');
		row.querySelectorAll('[data-ib-step]').forEach(function (btn) {
			btn.hidden = false;
			btn.addEventListener('click', function () {
				var step = parseInt(btn.getAttribute('data-ib-step'), 10);
				var big = data.items[id] && data.items[id].stack ? 5 : 1;
				setCount(id, (counts[id] || 0) + step * big, true);
				render();
			});
		});
		input.addEventListener('input', function () {
			setCount(id, input.value, true);
			render();
		});
		input.addEventListener('blur', function () {
			input.value = counts[id] || 0;
		});
	});

	chips.forEach(function (chip) {
		chip.addEventListener('click', function () {
			var id = chip.getAttribute('data-ib-preset');
			var preset = data.presets[id] || {};
			Object.keys(data.items).forEach(function (item) {
				setCount(item, preset[item] || 0, false);
			});
			chips.forEach(function (c) {
				c.setAttribute('aria-pressed', c === chip && id !== 'clear' ? 'true' : 'false');
			});
			chosenType = null;
			render();
		});
	});

	reserve.addEventListener('click', function (e) {
		if (reserve.getAttribute('aria-disabled') === 'true') {
			e.preventDefault();
		}
	});

	var resizeTimer;
	window.addEventListener('resize', function () {
		clearTimeout(resizeTimer);
		resizeTimer = setTimeout(function () {
			var keep = lastKeys;
			render();
			lastKeys = keep;
		}, 200);
	});

	/* ---------- Mobile result bar: sticks once the inputs reach the upper part of the screen ---------- */
	if (peek) {
		if ('IntersectionObserver' in window) {
			new IntersectionObserver(function (entries) {
				peek.classList.toggle('is-stuck', entries[entries.length - 1].isIntersecting);
			}, { rootMargin: '0px 0px -60% 0px' }).observe(peek.parentNode);
		} else {
			peek.classList.add('is-stuck');
		}
	}

	/* ---------- Start: one-bedroom apartment ---------- */
	live.hidden = false;
	var start = root.querySelector('[data-ib-preset="one_bed"]');
	if (start) {
		lastKeys = {};
		start.click();
	} else {
		render();
	}

	// For tests and the reservation handoff.
	window.ImbakanCalc = { pieces: pieces, pack: pack, recommend: recommend, sizes: sizes, data: data };
})();
