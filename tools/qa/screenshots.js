// README screenshots and the theme's screenshot.png.
// Usage: node screenshots.js <url> <screenshots-dir> <theme-dir>
const { chromium } = require('playwright-core');
const path = require('path');
const [URL, OUT, THEME] = process.argv.slice(2);
(async () => {
	const browser = await chromium.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe' });
	const shoot = async (opts, url, file, full, setup) => {
		const ctx = await browser.newContext(opts);
		const page = await ctx.newPage();
		await page.goto(url, { waitUntil: 'networkidle' });
		await page.evaluate(() => document.fonts.ready);
		if (setup) await setup(page);
		await page.waitForTimeout(2400); // let the door roll up and the thermometers land
		await page.screenshot({ path: path.join(OUT, file), fullPage: !!full });
		await ctx.close();
	};
	const d = { viewport: { width: 1440, height: 900 } };
	const t = { viewport: { width: 834, height: 1112 }, isMobile: true, hasTouch: true };
	const m = { viewport: { width: 390, height: 844 }, isMobile: true, hasTouch: true, deviceScaleFactor: 2 };
	await shoot(d, URL, 'desktop-1440-top.png');
	await shoot(t, URL, 'tablet-834-top.png');
	await shoot(m, URL, 'mobile-390-top.png');
	// Full pages in reduced motion, so scroll reveals don't leave sections blank.
	await shoot({ ...d, reducedMotion: 'reduce' }, URL, 'desktop-1440-full.png', true);
	await shoot({ ...m, deviceScaleFactor: 1, reducedMotion: 'reduce' }, URL, 'mobile-390-full.png', true);
	await shoot({ ...d, reducedMotion: 'reduce' }, URL, 'calculator-desktop.png', false, async (p) => {
		await p.click('[data-ib-preset="two_bed"]');
		await p.locator('#calculator .ib-calc__layout').scrollIntoViewIfNeeded();
		await p.evaluate(() => window.scrollBy(0, -110));
	});
	await shoot({ ...m, reducedMotion: 'reduce' }, URL, 'calculator-mobile-plan.png', false, async (p) => {
		await p.click('[data-ib-preset="snowbird"]');
		await p.locator('#ib-calc-result-title').scrollIntoViewIfNeeded();
		await p.evaluate(() => window.scrollBy(0, -80));
	});
	await shoot({ ...d, reducedMotion: 'reduce' }, URL + 'nope-404/', 'inner-404-desktop.png');
	await shoot({ ...d, reducedMotion: 'reduce' }, URL + 'sample-page/', 'inner-page-desktop.png');
	// Theme screenshot: 1200x900, top of the front page.
	const ctx = await browser.newContext({ viewport: { width: 1200, height: 900 } });
	const page = await ctx.newPage();
	await page.goto(URL, { waitUntil: 'networkidle' });
	await page.waitForTimeout(2400);
	await page.screenshot({ path: path.join(THEME, 'screenshot.png') });
	await browser.close();
})();
