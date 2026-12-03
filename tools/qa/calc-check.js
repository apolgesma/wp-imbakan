// Calculator correctness: each preset's recommendation, and that every packing is geometrically valid
// (no overlaps, nothing outside the floor or in the walkway, every piece placed) for all presets in
// every size, plus random item mixes. Usage: node calc-check.js <url>
const { chromium } = require('playwright-core');
const [URL] = process.argv.slice(2);
(async () => {
	const browser = await chromium.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe' });
	const page = await browser.newPage();
	await page.goto(URL, { waitUntil: 'networkidle' });
	const result = await page.evaluate(() => {
		const C = window.ImbakanCalc;
		const eps = 1e-9;
		function valid(r, list) {
			if (r.placed.length !== list.length) return 'not all placed';
			for (const a of r.placed) {
				if (a.x < r.aisle - eps || a.y < -eps || a.x + a.w > r.W + eps || a.y + a.d > r.D + eps) return 'outside floor: ' + a.p.key;
			}
			for (let i = 0; i < r.placed.length; i++) {
				for (let j = i + 1; j < r.placed.length; j++) {
					const a = r.placed[i], b = r.placed[j];
					if (a.x < b.x + b.w - eps && b.x < a.x + a.w - eps && a.y < b.y + b.d - eps && b.y < a.y + a.d - eps) return 'overlap: ' + a.p.key + ' / ' + b.p.key;
				}
			}
			return null;
		}
		const out = { presets: {}, invalid: [], randomChecked: 0 };
		for (const [id, counts] of Object.entries(C.data.presets)) {
			const list = C.pieces(counts);
			const r = C.recommend(list);
			const area = r ? r.placed.reduce((s, p) => s + p.w * p.d, 0) : 0;
			out.presets[id] = r ? r.size.size + ' (' + Math.round(area / (r.W * r.D) * 100) + '% floor)' : 'too big';
			for (const s of C.sizes) {
				const pr = C.pack(list, s.w, s.d);
				if (pr) {
					const e = valid(pr, list);
					if (e) out.invalid.push(id + ' in ' + s.size + ': ' + e);
				}
			}
		}
		// Random mixes: deterministic pseudo-random.
		let seed = 42;
		const rnd = () => (seed = (seed * 16807) % 2147483647) / 2147483647;
		const ids = Object.keys(C.data.items);
		for (let k = 0; k < 400; k++) {
			const counts = {};
			ids.forEach((id) => {
				if (rnd() < 0.35) counts[id] = C.data.items[id].stack ? Math.floor(rnd() * 40) : 1 + Math.floor(rnd() * 3);
			});
			const list = C.pieces(counts);
			for (const s of C.sizes) {
				const pr = C.pack(list, s.w, s.d);
				if (pr) {
					const e = valid(pr, list);
					if (e) out.invalid.push('random#' + k + ' in ' + s.size + ': ' + e);
				}
			}
			out.randomChecked++;
		}
		return out;
	});
	console.log(JSON.stringify(result, null, 1));
	await browser.close();
	process.exit(result.invalid.length ? 1 : 0);
})();
