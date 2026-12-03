// Floor area each preset needs, for tuning. Usage: node calc-area.js <url>
const { chromium } = require('playwright-core');
(async () => {
	const browser = await chromium.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe' });
	const page = await browser.newPage();
	await page.goto(process.argv[2], { waitUntil: 'networkidle' });
	console.log(await page.evaluate(() => {
		const C = window.ImbakanCalc;
		return Object.entries(C.data.presets).map(([id, c]) => {
			const list = C.pieces(c);
			const area = list.reduce((s, p) => s + p.w * p.d, 0);
			const floorBlocks = list.filter((p) => p.stack).map((p) => p.label).join(', ');
			return `${id}: ${area} sq ft, ${list.length} pieces; floor stacks: ${floorBlocks || 'none'}`;
		}).join('\n');
	}));
	await browser.close();
})();
