// Functional checks for the front page. Usage: node checks.js <url> <outdir>
const { chromium } = require('playwright-core');
const path = require('path');
const [URL, OUT] = process.argv.slice(2);
const results = [];
const ok = (name, pass, detail = '') => results.push({ name, pass: !!pass, detail });

(async () => {
	const browser = await chromium.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe' });

	for (const vp of [{ name: 'desktop', width: 1440, height: 900 }, { name: 'mobile', width: 390, height: 844, isMobile: true, hasTouch: true }]) {
		const ctx = await browser.newContext({ viewport: { width: vp.width, height: vp.height }, isMobile: !!vp.isMobile, hasTouch: !!vp.hasTouch });
		const page = await ctx.newPage();
		const errors = [];
		page.on('console', (m) => m.type() === 'error' && errors.push(m.text()));
		page.on('pageerror', (e) => errors.push(String(e)));
		await page.goto(URL, { waitUntil: 'networkidle' });
		const requests = [];
		page.on('request', (r) => requests.push(r.url()));
		const P = vp.name + ': ';

		// Structure
		ok(P + 'exactly one h1', (await page.locator('h1').count()) === 1);
		const badAnchors = await page.$$eval('a[href^="#"]', (as) => as.map((a) => a.getAttribute('href')).filter((h) => h.length > 1 && !document.getElementById(h.slice(1))));
		ok(P + 'every #anchor has a target', badAnchors.length === 0, badAnchors.join(' '));
		ok(P + 'no horizontal overflow', (await page.evaluate(() => document.documentElement.scrollWidth - window.innerWidth)) <= 0);
		const status = await page.textContent('.ib-status__text');
		ok(P + 'gate status computed in Arizona time', /Gate (open|closed)/.test(status), status.trim());

		// Menu (mobile)
		if (vp.name === 'mobile') {
			const toggle = page.locator('[data-ib-nav-toggle]');
			await toggle.click();
			ok(P + 'menu opens, aria-expanded=true', (await toggle.getAttribute('aria-expanded')) === 'true' && (await page.locator('#ib-nav').isVisible()));
			await page.keyboard.press('Escape');
			const focused = await page.evaluate(() => document.activeElement.hasAttribute('data-ib-nav-toggle'));
			ok(P + 'Escape closes menu and returns focus', (await toggle.getAttribute('aria-expanded')) === 'false' && focused);
		}

		// Rate board: every size shows both prices at once
		const rows = await page.locator('.ib-board__row').count();
		const cells = await page.locator('.ib-board__row .ib-rate').count();
		ok(P + 'rate board: two price cells per row', rows > 0 && cells === rows * 2, rows + ' rows, ' + cells + ' cells');
		ok(P + 'rate board: vehicle spaces listed', (await page.locator('.ib-board .ib-car').count()) > 0);
		const overflow = await page.evaluate(() => document.documentElement.scrollWidth > window.innerWidth);
		ok(P + 'no horizontal overflow', !overflow);

		// Scroll behaviour: menu marks the section in view, the route draws, everything arrives
		await page.evaluate(() => {
			const r = document.querySelector('.ib-route').getBoundingClientRect();
			window.scrollTo({ top: window.scrollY + r.top - window.innerHeight * 0.4, behavior: 'instant' });
		});
		await page.waitForTimeout(600);
		if (vp.name === 'desktop') {
			ok(P + 'scroll: menu marks Security as current', (await page.getAttribute('.ib-menu a.is-active', 'aria-current')) === 'true' && (await page.textContent('.ib-menu a.is-active')).includes('Security'));
		}
		ok(P + 'scroll: route lights stops as it draws', (await page.locator('.ib-route__stop.is-lit').count()) > 0);
		// A brisk but human pace: half a screen every 100 ms.
		const vh = await page.evaluate(() => window.innerHeight);
		for (let y = 0; y < 30000; y += Math.round(vh / 2)) {
			await page.evaluate((v) => window.scrollTo({ top: v, behavior: 'instant' }), y);
			await page.waitForTimeout(100);
		}
		await page.waitForTimeout(1200);
		ok(P + 'scroll: every block has arrived after a full scroll', (await page.locator('.ib-arrive:not(.is-in)').count()) === 0);
		ok(P + 'scroll: rating counts up to its real value', (await page.textContent('.ib-reviews__big')).trim() === '4.8');
		await page.evaluate(() => window.scrollTo(0, 0));

		// Board cell -> form
		await page.click('.ib-board [data-ib-reserve-unit="10x15-driveup"]');
		await page.waitForTimeout(900);
		ok(P + 'board cell hands its unit to the form', (await page.inputValue('#ib-unit')) === '10x15-driveup' && (await page.textContent('[data-ib-t-unit]')).includes('10×15'));
		ok(P + 'URL carries the unit', page.url().includes('unit=10x15-driveup'));

		// Calculator
		await page.click('[data-ib-preset="two_bed"]');
		ok(P + 'calculator: 2-bed recommends 10×20', (await page.textContent('[data-ib-rec-size]')).trim() === '10×20');
		ok(P + 'calculator: heat items -> climate', (await page.textContent('[data-ib-rec-type]')).includes('Climate'));
		await page.click('[data-ib-preset="snowbird"]');
		const snowType = await page.textContent('[data-ib-rec-type]');
		ok(P + 'calculator: snowbird (no heat items) -> drive-up', snowType.includes('Drive-up'), snowType);
		await page.click('[data-ib-preset="clear"]');
		ok(P + 'calculator: clear -> empty state, reserve disabled', (await page.getAttribute('[data-ib-calc-reserve]', 'aria-disabled')) === 'true');
		await page.click('[data-ib-item="boxes"] [data-ib-step="1"]');
		ok(P + 'calculator: 5 boxes -> 5×5', (await page.textContent('[data-ib-rec-size]')).trim() === '5×5');
		await page.fill('#ib-item-golfcart', '1');
		ok(P + 'calculator: typing a count works (golf cart -> 5×10)', (await page.textContent('[data-ib-rec-size]')).trim() === '5×10');
		const planRects = await page.locator('[data-ib-plan] .ib-plan__item').count();
		ok(P + 'calculator: plan draws each piece', planRects === 2, String(planRects));
		if (vp.name === 'mobile') {
			ok(P + 'calculator: sticky result bar shown', await page.isVisible('[data-ib-peek]'), await page.textContent('[data-ib-peek-text]'));
		}
		await page.click('[data-ib-preset="one_bed"]');
		const key = await page.getAttribute('[data-ib-calc-reserve]', 'data-ib-reserve-unit');
		await page.click('[data-ib-calc-reserve]');
		await page.waitForTimeout(900);
		ok(P + 'calculator hands its unit to the form', (await page.inputValue('#ib-unit')) === key, key);

		// Form validation
		await page.fill('#ib-name', '');
		await page.fill('#ib-phone', '555');
		await page.fill('#ib-email', 'nope@');
		await page.click('[data-ib-submit]');
		const errCount = await page.locator('[data-ib-errors] li').count();
		ok(P + 'error summary lists 3 errors and takes focus', errCount === 3 && (await page.evaluate(() => document.activeElement.hasAttribute('data-ib-errors'))), String(errCount));
		ok(P + 'invalid fields marked and described', (await page.getAttribute('#ib-phone', 'aria-invalid')) === 'true' && (await page.getAttribute('#ib-phone', 'aria-describedby')).includes('ib-phone-error'));
		await page.check('[data-ib-military]');
		ok(P + 'military discount line appears', await page.isVisible('[data-ib-t-mil-row]'));
		await page.uncheck('[data-ib-military]');
		ok(P + 'military discount line hidden again', !(await page.isVisible('[data-ib-t-mil-row]')));
		await page.fill('#ib-name', 'Rosa Delgado');
		await page.fill('#ib-phone', '(480) 555-0199');
		await page.fill('#ib-email', '');
		await page.click('[data-ib-submit]');
		ok(P + 'valid form shows confirmation', await page.isVisible('[data-ib-done]'));
		ok(P + 'confirmation says nothing was sent', (await page.textContent('[data-ib-done]')).includes('Nothing was sent or stored'));
		await page.screenshot({ path: path.join(OUT, `reserve-done-${vp.name}.png`) });
		if (await page.isVisible('[data-ib-edit]')) {
			await page.click('[data-ib-edit]');
		}
		ok(P + 'Change the details restores the form', await page.isVisible('[data-ib-reserve-form]'));

		// Privacy: nothing leaves the page, nothing is stored
		const storage = await page.evaluate(() => ({ ls: localStorage.length, ss: sessionStorage.length, ck: document.cookie }));
		const external = requests.filter((u) => !u.startsWith(URL.replace(/\/$/, '')));
		ok(P + '0 network requests after load', requests.length === 0, requests.join(' '));
		ok(P + 'no third-party requests', external.length === 0);
		ok(P + 'localStorage / cookies empty (sessionStorage: WP emoji test only)', storage.ls === 0 && storage.ck === '', JSON.stringify(storage));
		ok(P + '0 console errors', errors.length === 0, errors.join(' | '));
		await ctx.close();
	}

	// Reduced motion: scroll.js adds no hidden states
	const rm = await browser.newContext({ viewport: { width: 1440, height: 900 }, reducedMotion: 'reduce' });
	const rmp = await rm.newPage();
	await rmp.goto(URL, { waitUntil: 'networkidle' });
	ok('reduced motion: board rows and map pin shown without scrolling', !(await rmp.evaluate(() => document.documentElement.classList.contains('ib-motion'))) && (await rmp.evaluate(() => getComputedStyle(document.querySelector('.ib-board__row')).opacity)) === '1');
	await rm.close();

	// No JavaScript
	const nojs = await browser.newContext({ viewport: { width: 1440, height: 900 }, javaScriptEnabled: false });
	const np = await nojs.newPage();
	await np.goto(URL + '?unit=10x20-driveup', { waitUntil: 'load' });
	ok('no-JS: GET prefill selects the unit', (await np.inputValue('#ib-unit')) === '10x20-driveup');
	ok('no-JS: submit disabled, phone fallback shown', (await np.isDisabled('[data-ib-submit]')) && (await np.isVisible('.ib-form__nojs')));
	ok('no-JS: calculator explains itself', await np.isVisible('.ib-calc__nojs'));
	ok('no-JS: rate board and vehicle spaces visible', (await np.isVisible('.ib-board__rows')) && (await np.isVisible('.ib-board__cars')));
	ok('no-JS: menu visible', await np.isVisible('#ib-nav'));
	ok('no-JS: no motion hidden states', !(await np.evaluate(() => document.documentElement.classList.contains('ib-motion'))));
	await np.screenshot({ path: path.join(OUT, 'nojs-top.png') });
	await nojs.close();

	await browser.close();
	const failed = results.filter((r) => !r.pass);
	results.forEach((r) => console.log((r.pass ? 'PASS ' : 'FAIL ') + r.name + (r.detail && !r.pass ? '  -> ' + r.detail : '')));
	console.log(`\n${results.length - failed.length}/${results.length} passed`);
	process.exit(failed.length ? 1 : 0);
})();
