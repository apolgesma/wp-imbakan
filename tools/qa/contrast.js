// WCAG 2.x contrast for every text/background pair the theme uses. Usage: node contrast.js
const lum = (hex) => {
	const c = hex.replace('#', '').match(/../g).map((x) => parseInt(x, 16) / 255).map((v) => (v <= 0.03928 ? v / 12.92 : ((v + 0.055) / 1.055) ** 2.4));
	return 0.2126 * c[0] + 0.7152 * c[1] + 0.0722 * c[2];
};
const ratio = (a, b) => { const [x, y] = [lum(a), lum(b)].sort((m, n) => n - m); return (x + 0.05) / (y + 0.05); };
// [text, background, where, large?]
const pairs = [
	['#182033', '#f4eee3', 'body text on caliche'],
	['#182033', '#fbf8f2', 'text on paper'],
	['#182033', '#e7ddcb', 'text on sand'],
	['#5b5f68', '#f4eee3', 'secondary (dust) on caliche'],
	['#5b5f68', '#fbf8f2', 'secondary on paper'],
	['#5b5f68', '#e7ddcb', 'secondary on sand'],
	['#474c59', '#ffffff', 'unit card copy'],
	['#a3432a', '#f4eee3', 'copper eyebrow on caliche'],
	['#a3432a', '#fbf8f2', 'copper on paper'],
	['#a3432a', '#e7ddcb', 'copper on sand (ticket kicker)'],
	['#ffffff', '#a3432a', 'white on copper button'],
	['#ffffff', '#85341f', 'white on copper hover'],
	['#182033', '#f2b13a', 'night on sun (ribbon, sample labels, chips)'],
	['#f2b13a', '#182033', 'sun on night (eyebrows, numbers)'],
	['#f2b13a', '#26324a', 'sun on night-2 (security)'],
	['#e9e4da', '#182033', 'light text on night'],
	['#bdbab3', '#182033', 'calc lede on night'],
	['#a9acb5', '#26324a', 'calc item dims on night-2'],
	['#a9acb5', '#2c3954', 'calc item dims on selected item'],
	['#c9c5bc', '#26324a', 'security copy on night-2'],
	['#a9acb5', '#182033', 'utility bar tz / footer meta'],
	['#d8d3c8', '#182033', 'footer text'],
	['#5e6f52', '#f4eee3', 'sage "left" on caliche'],
	['#5e6f52', '#ffffff', 'sage "left" on white card'],
	['#46553d', '#e7ddcb', 'dark sage on sand (ticket)'],
	['#5e6f52', '#fbf8f2', 'sage stamp on paper'],
	['#9dc3da', '#182033', 'sky value on night (inside thermometer)'],
	['#a3432a', '#fdf3ef', 'error text on error field bg'],
	['#182033', '#fbecc5', 'demo note'],
	['#ffffff', '#182033', 'white on night (buttons, hovered rate cells)'],
	['#5e6f52', '#ffffff', 'sage units-left on rate cell'],
	['#a3432a', '#ffffff', 'copper Reserve on rate cell'],
	['#5b5f68', '#ffffff', 'dust rate type on rate cell'],
	['#f2b13a', '#182033', 'sun on night (hovered rate cell)'],
	['#c9c5bc', '#182033', 'muted text on night (reserve steps)'],
	['#a3432a', '#f4eee3', 'copper hero kicker on caliche'],
	['#5b5f68', '#e7ddcb', 'dust review byline on sand'],
];
let fail = 0;
for (const [fg, bg, where] of pairs) {
	const r = ratio(fg, bg);
	const pass = r >= 4.5;
	if (!pass) fail++;
	console.log(`${pass ? 'PASS' : 'FAIL'} ${r.toFixed(2).padStart(5)}:1  ${fg} on ${bg}  ${where}`);
}
console.log(`\n${pairs.length - fail}/${pairs.length} at AA (4.5:1)`);
process.exit(fail ? 1 : 0);
