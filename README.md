# Imbakan: self storage homepage (custom WordPress theme)

A custom classic WordPress theme for **Imbakan Self Storage**, a fictional storage facility in Mesa,
Arizona. The primary action is **Reserve now**; the signature feature is a **storage size calculator**
that packs your things onto a floor plan and picks the smallest unit they actually fit in.

> **Everything about the business is fictional.** The address, phone number, people, reviews, prices,
> availability, ratings and statistics are invented or samples, and the images are illustrations. The site
> says so in a ribbon at the top, in "sample" labels and in the footer. The reservation form is a demo
> that sends and stores nothing.

![Front page, desktop](screenshots/desktop-1440-top.png)

---

## Design direction: "Out of the sun"

In Arizona the most valuable thing a storage building gives you is shade and a steady temperature, so
the page is built around that: a storage facade at golden hour under the Superstition Mountains, with
two thermometers (112°F outside, 76°F inside unit B-114), stencilled unit numbers like paint on a
roll-up door, and copper as the one strong colour (Arizona is the Copper State).

- **Palette:** caliche `#F4EEE3`, sand `#E7DDCB`, night `#182033`, copper `#A3432A`, sun `#F2B13A`, sage `#5E6F52`.
- **Type:** Instrument Sans (variable width and weight: condensed headlines, normal body) and Big Shoulders
  Stencil for unit sizes and prices. Both self-hosted.
- **Local, specific copy:** America/Phoenix time (no daylight saving), the 5 AM gate for moving before the
  heat, monsoon season (June 15 – Sept 30), bark scorpions, snowbirds, ASU move-out, Luke AFB, US-60 and Loop 202.

## Features

**Scrolling the front page** (`assets/js/scroll.js`)

- **Always on:** the header gains a shadow once you scroll, a copper line along its bottom edge shows how far down the page you are, and the menu underlines the section in view (`aria-current`).
- **Hero:** as it scrolls away, the sun sinks behind the Superstitions, dusk falls and the building's shadow lengthens; the open unit's light stays on.
- **Rate board:** rows are posted one after another; each footprint grows to scale, then its two prices slide in.
- **Arizona:** the 80°F ceiling line draws across after the bars grow; the four notes arrive in turn.
- **Security:** the dashed route draws from the gate to your door as you scroll (down the left edge on phones), and each stop lights up as the line reaches it.
- **Reviews:** the rating counts up from 0. **Reservation:** the three step rules draw in order. **Map:** the pin drops onto east Mesa.
- Everything moves by transform, opacity or clip-path, and arrives once. Hidden states only exist under `html.ib-motion`, which the script adds itself, so without JavaScript or with *reduce motion* set, everything is simply shown.

**Front page, in order**

1. Demo ribbon; utility bar with the **live gate and office status computed in Arizona time**.
2. Header: wordmark (or custom logo), menu, phone, *Reserve now*. On small screens: menu toggle plus a fixed *Call / Reserve* bar, hidden while the hero, calculator, reservation form or footer is on screen.
3. **Hero:** a large condensed headline, *Reserve now* and *What size do I need?*, one line of facts ($0 to reserve, price from, the offer, rating), and the facade illustration: low sun, the Superstitions with Weaver's Needle, ribbed roll-up doors casting long shadows, unit B-114 rolling open on load with cool light spilling onto the pavement.
4. **Posted rates:** one board, like the rate sign at a facility gate. Each size is a row with its to-scale footprint and what fits, then the climate and drive-up price side by side (units left, copper when two or fewer, or *Not offered*); vehicle spaces sit underneath. Each price cell carries its unit into the form.
5. **Size calculator** (see below).
6. **Built for Arizona:** a 12-month chart of Phoenix normal highs against the 80°F ceiling of the climate buildings (copper caps mark the months above it), a detail panel per month (best moving time, what happens at the facility), a table view, and four ruled notes on the local problems: heat, monsoon and dust, scorpions, sun on vehicles.
7. **Security and access:** a numbered route, gate → aisles → office → your door.
8. **Reviews** (samples): one quote set large, the rating, and three more as a plain list.
9. **Reserve now:** the three steps (tonight, before you come, move-in day) above unit, move-in date (within the hold period), name, mobile, optional email, military discount; a claim-ticket summary that updates live (rate, discount, $1 first month, admin fee, due at move-in, **$0 due today**); validation with an error summary; a "Held" confirmation that says plainly nothing was sent.
10. **Location:** drawn map of the East Valley, address, hours table with today highlighted, gate hours.
11. **FAQ** (`<details>`) and footer with the disclaimer.

### The size calculator

- Five starting points (dorm or studio, 1-bed, 2-bed, 3-bed, snowbird summer) or any mix of 23 items, each with a real stored footprint: sofas on end, mattresses on edge, table legs off.
- **Boxes ride on furniture first** (two high on dressers, nightstands, desks and the washer), then stand four high on the floor in 3×3 ft stacks of 16. Heat-sensitive keepsakes get their own stacks.
- For each unit size, smallest first, the pieces are packed with **skyline bottom-left packing** (both rotations, four piece orders). Units deeper than 15 ft keep a 2 ft walkway along one wall. The first size that fits is the recommendation, and **the plan you see is the packing that proved it**.
- Any heat-sensitive item (sun mark) switches the recommendation to climate-controlled and says why; with none, it shows what drive-up saves. You can switch between the two.
- *Reserve this unit* carries the size and type into the form. On small screens a sticky bar shows the result while you change items.
- Results for the presets match common industry sizing: dorm → 5×10, 1-bed → 10×10, 2-bed → 10×20, 3-bed → 10×30, snowbird → 10×15.

**Theme**

- Supports: title tag, custom logo, two menus, featured images, HTML5, responsive embeds, editor colour palette.
- **Customizer** (Appearance → Customize → *Imbakan business*, 6 sections): business details, time zone, gate and office hours per day, hero copy, offer and figures (promo, admin fee, hold days, military %, rating), reservation mode (demo form or a booking-plugin shortcode) and **demo mode**.
- **Units post type** (`/units/`), with a *Unit details* box: width, depth, type, price, units left, what fits. While none is published, the front page uses the samples in `inc/demo-content.php`; the calculator and the reservation form read the same data.
- Inner templates: page, post, blog index, archive, search, 404 ("Unit B-404 is empty"), comments, unit single and unit archive.
- **One asset manifest** (`assets.json`) with contexts: front-page CSS and JS load only on the front page.
- Demo mode (on by default): ribbon, sample labels and disclaimer, and **no** structured data. With demo mode off, the front page prints `SelfStorage` JSON-LD from the Customizer values and the map gets an "Open in Maps" link.
- *Hide from search engines* (same Customizer section, off by default): `noindex, nofollow` on every page and `robots.txt` disallows everything. Tick it on any public copy of the demo you don't want indexed.
- Prefixes: functions `imbakan_`, CSS classes `ib-`. No styles target WordPress body classes.

## Structure

```
wp-content/themes/imbakan/
  style.css  functions.php  assets.json  readme.txt  screenshot.png
  inc/
    defaults.php        default for every setting
    demo-content.php    sample units, calculator items and presets, reviews, FAQ, Phoenix months
    business.php        hours, unit shape and names, money, reservation prefill
    setup.php           supports, menus, search visibility, meta description, favicon
    assets.php          enqueue and preload from assets.json
    customizer.php      panel, settings, sanitizers
    cpt.php             Units post type, meta, details box
    data.php            imbakan_get_units() (posts, else samples), reviews, FAQ, calculator JSON
    template-tags.php   sample label, icons, stars, menu fallback, wordmark
    schema.php          SelfStorage JSON-LD (demo mode off only)
  template-parts/
    site/     header, footer, mobile-bar
    front/    hero, units, calculator, arizona, security, reviews, reserve, location, faq
    content/  card, none
  front-page.php index.php page.php single.php archive.php search.php 404.php
  single-imbakan_unit.php archive-imbakan_unit.php comments.php searchform.php
  assets/
    css/    base.css (all) · front.css (front) · templates.css (inner)
    js/     site.js (all) · calculator.js, front.js, scroll.js (front)
    fonts/  instrument-sans/, big-shoulders-stencil/ (woff2 + OFL.txt)
tools/qa/      Playwright checks (see QA)
screenshots/   README screenshots
phpcs.xml.dist WordPress coding standards ruleset
PLAN.md        the brief and the build plan
```

## Install

Requirements: WordPress 6.5+ (built and tested on 7.1.5), PHP 8.0+ (tested on 8.3).

1. Upload `imbakan.zip` under Appearance → Themes → Add New → Upload Theme, or copy `wp-content/themes/imbakan` into `wp-content/themes/`. To build the zip from the repository: `git archive --format=zip --prefix=imbakan/ -o imbakan.zip HEAD:wp-content/themes/imbakan` (committed files only, with the `imbakan/` folder WordPress expects).
2. Activate **Imbakan**. Activation flushes the rewrite rules, so `/units/` works at once.
3. Appearance → Customize → *Imbakan business*: set the real name, phone, address, hours and offer.
4. Optionally add *Units* and assign menus.
5. Only when **every** name, price, review and figure on the site is real, untick *Demo mode*.

Local setup used here: Laragon on Windows, `https://imbakan.test`.

### Local HTTPS (Laragon)

Laragon's Apache already listens on port 443 with `mod_ssl` loaded; it only needs a certificate and a
virtual host. Nothing below touches Laragon's generated `auto.*.conf` files or the other sites.

1. **A local certificate authority, limited to `.test`.** In `C:\laragon\etc\ssl\imbakan\`, `ca.crt` and
   `ca.key` (`ca.cnf`) are a CA named *Laragon local CA (imbakan, .test only)*. Its name constraints
   allow only `.test` names, so even trusted it cannot vouch for a real website. Valid 10 years.
2. **The site certificate.** `imbakan.test.crt` and `imbakan.test.key` (`leaf.cnf`), for `imbakan.test`
   and `*.imbakan.test`, signed by that CA, valid 825 days (to March 2029). To renew:

   ```sh
   cd /c/laragon/etc/ssl/imbakan
   openssl req -newkey rsa:2048 -nodes -keyout imbakan.test.key -out imbakan.test.csr -config leaf.cnf
   openssl x509 -req -in imbakan.test.csr -CA ca.crt -CAkey ca.key -CAcreateserial -out imbakan.test.crt -days 825 -extfile leaf.cnf -extensions ext
   ```

3. **Trust.** The CA is in the Windows user's *Trusted Root Certification Authorities*
   (`certutil -user -addstore Root ca.crt`, confirmed in a Windows dialog). Chrome and Edge use that
   store; Firefox has its own and shows a warning.
4. **The HTTPS virtual host.** `C:\laragon\etc\apache2\sites-enabled\imbakan.test-ssl.conf`: a `*:443` host
   for the same document root with `SSLEngine on` and the two files above. It is a separate file because
   Laragon rewrites `auto.imbakan.test.conf`. Reload Laragon after changing it.
5. **HTTP → HTTPS.** At the top of the site's `.htaccess`, above the WordPress block (which WordPress
   rewrites), a `RewriteCond %{HTTPS} off` rule sends every `http://` request to the same path and query
   on `https://` with a 301. `.htaccess` is not in the repository.

`wp-config.php` builds `WP_HOME` and `WP_SITEURL` from the request scheme, so WordPress links follow
whichever protocol was used, with no database change.

To undo: delete `imbakan.test-ssl.conf`, the `etc\ssl\imbakan` folder and the redirect block in
`.htaccess`, run `certutil -user -delstore Root "Laragon local CA (imbakan, .test only)"`, and reload Laragon.

On a real host, use its certificate (most offer Let's Encrypt) and its own HTTPS redirect, or the same
`.htaccess` block.

## GitHub

Repository: https://github.com/apolgesma/wp-imbakan

The repository root is the WordPress folder. `.gitignore` is a whitelist: only the theme, `tools/`,
`screenshots/` and the docs are tracked; WordPress core, uploads, other themes and plugins, and
`wp-config.php` (database password) never are.

To use it, clone into an empty folder, add WordPress core around it (or copy
`wp-content/themes/imbakan` into an existing site) and activate the theme.

## What needs a plugin or a backend

| Feature | Status | What a live site needs |
|---|---|---|
| Reservations | Demo form: validates, shows a "Held" confirmation, makes no request and stores nothing. Without JS its submit stays disabled and it points to the phone; the unit still pre-selects from `?unit=`. | A storage management system (e.g. the facility's own software) or a booking/forms plugin. Paste its shortcode in Customize → Reservations and choose *Booking plugin shortcode*. The theme never processes submissions. |
| Prices and availability | Units posts, edited by hand. | Live rates and vacancy need the facility software's API. |
| Reviews, rating | Samples (filter `imbakan_reviews`), Customizer figures. | Only reviews you may use; live Google reviews need an API or a plugin. |
| Open/closed status | Computed in the browser in the Customizer time zone. | Holiday closures aren't modelled. |
| Maps | Drawn illustration; "Open in Maps" link with demo mode off. No embed, so no third-party requests. | An embed would need consent handling. |
| Structured data | `SelfStorage` JSON-LD, demo mode off only. | Real figures in the Customizer. |
| Post type | Registered in the theme (`inc/cpt.php`). | Move it to a must-use plugin if the client might change theme. |

## Design review and redesign (2026-12-03)

A second pass, reviewing the built page as a sceptical creative director. The five biggest visual problems, and what changed:

1. **Every section started the same way** (a dashed eyebrow, a title, a grey paragraph split to the right), about ten times. Now each section opens on its own terms: the rate board's stencil title, a chart headline, a route, a quote. Only the calculator and the reservation keep a small label.
2. **Cards everywhere.** Unit cards behind tabs, review cards, icon-in-a-circle features, boxed security stops and a separate three-steps section. Replaced with a single posted-rate board (every price visible at once, no tabs), a featured quote with a plain list, ruled notes, a numbered route, and the steps folded into the reservation header (one section fewer).
3. **A timid hero with clip-art.** The headline is now about a third larger and tightly condensed; the four-cell stats strip became one line of facts; the illustration was redrawn with ribbed doors, a low sun, long cast shadows and light spilling from the open unit; the thermometers are flat painted plates instead of floating cards.
4. **Decoration noise.** Removed the radial glows (hero, reservation, inner page heads), the grid texture behind the calculator, and the fade-up reveal on every block. What motion is left has a job: the door rolls up in 1.1 s, the inside reading lands as it opens (at 1 s, not 1.5 s), and the year chart grows once.
5. **Band rhythm and mobile.** Ten alternating backgrounds became runs of the same ground separated by hairline rules, with dark reserved for the two tools (calculator, reservation). On phones the board keeps both prices side by side, the facts wrap as a line instead of a cramped 2×2 grid, and there are no tabs to squeeze.

## QA results

Run on 2026-12-03 against the local site, with the installed Chrome driven by Playwright (`tools/qa/`).

| Check | Result |
|---|---|
| PHP syntax (`php -l`, every theme file) | Pass |
| WordPress coding standards (PHPCS 3 + WPCS 3.1, `phpcs.xml.dist`) | **0 errors, 0 warnings.** Excluded: the file-name sniffs for `single-imbakan_unit.php` / `archive-imbakan_unit.php`, whose names the template hierarchy sets. |
| PHP notices on every template (front, `?unit=` valid and invalid, units archive and single, 404, search, post, page, robots.txt, feed), logged with `E_ALL` | **0**. Re-run after the redesign on the front page (both `?unit=` cases), units archive, 404, search, page, robots.txt and feed. |
| Functional checks (`checks.js`), desktop 1440 and mobile 390 | **73/73 pass** (re-run after the scroll motion was added): scroll checks (menu marks the section in view, the route lights its stops, every block has arrived after a full scroll, rating ends at its real value; with reduced motion and without JS nothing is hidden); one `h1`, every `#anchor` has a target, no horizontal overflow, gate status; menu toggle, Escape and focus return; rate board shows two price cells per size and the vehicle spaces; board cell → form and calculator → form hand-offs (URL updated); calculator presets, empty state, typed counts, climate/drive-up logic, mobile sticky result; error summary, `aria-invalid`/`aria-describedby`, military discount line, confirmation, "Change the details"; **0 network requests after load, no third-party requests, localStorage and cookies empty**, 0 console errors; no-JS: prefill, disabled submit with phone fallback, calculator note, rate board and menu visible. |
| Calculator geometry (`calc-check.js`) | Pass: every packing of every preset in every size, plus 400 random item mixes in every size, has no overlaps, nothing outside the floor or in the walkway, and every piece placed. |
| Units post vs. samples | Pass: a test unit replaced the samples on the front page, its single page and `/units/` returned 200; deleted again, the samples returned. |
| Contrast (`contrast.js`), 37 text/background pairs (7 added for the rate board, hero and reserve steps) | **37/37 at AA** after one fix: sage text on the sand ticket (4.03:1) was darkened to `#46553d`. |
| Lighthouse 13.9, front page (2026-12-18) | **100 in every category on mobile and desktop** (3 runs each), agentic browsing (AI) 2/2. Mobile: FCP/LCP 0.8 s, TBT about 65 ms, CLS 0. Measured on `http://localhost` (a secure origin) with gzip on and Chrome's headless shell; see the note under *Not verified*. On `https://imbakan.test` (see *Local HTTPS*): Best Practices, Accessibility, SEO 100, `http://` redirects with a 301. |
| Weight, front page | HTML 22 KB gzipped (118 KB raw); theme CSS 11 KB and JS 10 KB gzipped; fonts 95 KB; no libraries, no third-party requests. |

**Bugs found and fixed during QA:** first-pass sizes were too large (a 1-bed came out as a 10×20, now
10×10, after realistic footprints, boxes on furniture and better packing); a `hidden` summary line still
showed because a flex rule overrode it; the "Inside" thermometer covered a door; on mobile, pressing
*Reserve* right after correcting a field missed the button, because clearing the error on blur shifted
the layout under the pointer (errors now clear while typing).

To rerun:

```sh
cd tools/qa
npm install            # playwright-core only; uses the installed Chrome
mkdir out
node checks.js http://imbakan.test/ out
node calc-check.js http://imbakan.test/
node contrast.js
node screenshots.js http://imbakan.test/ ../../screenshots ../../wp-content/themes/imbakan
```

The scripts expect Chrome at `C:/Program Files/Google/Chrome/Application/chrome.exe`.

## Not verified

- **Phoenix temperatures:** the monthly highs are NOAA 1991–2020 normals for Sky Harbor as I recall them, rounded; they were **not checked against NOAA's published table**. Check them before relying on the chart.
- **Browsers:** only Chrome on Windows. Safari (macOS, iOS), Firefox and real phones are untested.
- **Screen readers:** no manual pass with NVDA, JAWS or VoiceOver; semantics were checked in code and by script.
- **Customizer and block editor UI:** settings and the Units details box were exercised through code (theme mods, post meta), not by clicking through wp-admin.
- **Booking plugin mode:** not tried with a real plugin's shortcode.
- **Lighthouse on a real host:** not measured. Locally, antivirus strips gzip from the installed Chrome's traffic (it sees 173 KB of HTML instead of 33 KB, and mobile Performance drops to about 98), so the runs above used Google's standalone headless shell with PHP output compression switched on for the test. Laragon's PHP has no opcache, so the server takes about 300 ms per page; a host with opcache is faster. Best Practices needs HTTPS and an HTTP→HTTPS redirect on the real host too (both set up locally, see *Local HTTPS*). Lighthouse started on an `http://` address always flags that first request as insecure; test the `https://` address.
- **Other:** no W3C validator or Theme Check plugin run; no translation `.pot` generated (no WP-CLI here); strings built in JavaScript are English only.

## Screenshots

| | |
|---|---|
| Top of page | `screenshots/desktop-1440-top.png`, `tablet-834-top.png`, `mobile-390-top.png` |
| Full page (reduced motion) | `screenshots/desktop-1440-full.png`, `mobile-390-full.png` |
| Calculator | `screenshots/calculator-desktop.png` (2-bed), `calculator-mobile-plan.png` (snowbird) |
| Inner pages | `screenshots/inner-404-desktop.png`, `inner-page-desktop.png` |

## Licences

- **Theme code and illustrations:** GPL v2 or later. All SVG illustrations were drawn for this theme.
- **Instrument Sans:** © 2022 The Instrument Sans Project Authors, SIL Open Font License 1.1.
- **Big Shoulders Stencil:** © 2019 The Big Shoulders Project Authors, SIL Open Font License 1.1.
- **Playwright** (dev tooling only, not shipped): Apache 2.0.
