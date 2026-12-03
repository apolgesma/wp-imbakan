// Section-by-section screenshots for review. Usage: node shots.js <url> <outdir> [width] [prefix]
const { chromium } = require('playwright-core');
const path = require('path');
const [URL, OUT, W = '1440', PREFIX = 'd'] = process.argv.slice(2);
(async () => {
	const browser = await chromium.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe' });
	const width = parseInt(W, 10);
	const mobile = width < 800;
	const ctx = await browser.newContext({ viewport: { width, height: mobile ? 844 : 900 }, isMobile: mobile, hasTouch: mobile, reducedMotion: 'reduce' });
	const page = await ctx.newPage();
	const errors = [];
	page.on('console', (m) => m.type() === 'error' && errors.push(m.text()));
	page.on('pageerror', (e) => errors.push(String(e)));
	await page.goto(URL, { waitUntil: 'networkidle' });
	await page.evaluate(() => document.fonts.ready);
	await page.waitForTimeout(300);
	await page.screenshot({ path: path.join(OUT, `${PREFIX}-00-top.png`) });
	await page.addStyleTag({ content: '.ib-header{position:static!important}' });
	const sections = await page.$$eval('main > section', (els) => els.map((e) => e.id || e.className.split(' ')[1]));
	const handles = await page.$$('main > section');
	for (let i = 0; i < handles.length; i++) {
		await handles[i].screenshot({ path: path.join(OUT, `${PREFIX}-${String(i + 1).padStart(2, '0')}-${sections[i]}.png`) });
	}
	await page.locator('footer.ib-footer').screenshot({ path: path.join(OUT, `${PREFIX}-99-footer.png`) });
	const overflow = await page.evaluate(() => document.documentElement.scrollWidth - window.innerWidth);
	console.log(JSON.stringify({ width, sections, overflow, errors }));
	await browser.close();
})();
