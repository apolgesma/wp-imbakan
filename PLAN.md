# Industry WordPress website demo

Act as an award-winning creative director, senior WordPress developer, UI/UX designer,
conversion-focused web designer and frontend engineer.

## Project
- INDUSTRY: Storage Units
- BUSINESS NAME: Imbakan
- LOCATION / TARGET MARKET: Arizona, United States
- PRIMARY CONVERSION: Reserve now
- CALCULATOR IDEA: storage size

Goal: a realistic, polished homepage that shows what I can build for businesses in this
industry. It must look like a real business's website, never a generic AI-generated
WordPress theme or a portfolio template.

---

# Build plan (added 2026-12-03)

Status (2026-12-03): **built, then redesigned after a creative-director review** (rate board, redrawn hero, no cards, tabs, glows or scroll reveals); see README.md for what was built, the QA results and what was not verified.
Changes from this plan: the 12-month strip became a bar chart of Phoenix highs against the 80°F line; the
calculator uses skyline packing (shelf packing wasted too much floor) and puts boxes on furniture first.

Environment found: Laragon on Windows, WordPress **7.1.5** installed at `http://imbakan.test` (DB `imbakan`,
default themes only), PHP 8.3, Node 24 and Chrome for local QA. No WP-CLI: setup runs through small PHP
scripts that load `wp-load.php`. Same conventions as the Talyer (`autorepair`) demo: custom classic theme,
everything fictional labelled, no third-party requests, honest QA record in README.

## 1. The business (fictional, labelled as such)

| Item | Value |
|---|---|
| Name | **Imbakan** Self Storage ("imbakan" is Tagalog for a storehouse) |
| Location | Mesa, AZ (real city, **invented street**: 2250 E. Ironwood Wash Rd, 85204); serves Mesa, Gilbert, Tempe, Chandler, Apache Junction, Queen Creek |
| Phone | (480) 555-0142 (555-01xx is reserved for fiction) |
| Hours | Gate 5:00 AM–10:00 PM daily · Office Mon–Sat 8:30–6:00, Sun 10–4 |
| Time zone | America/Phoenix: Arizona does not use daylight saving, so the open/closed logic uses it explicitly |
| Units | 5×5, 5×10, 10×10, 10×15, 10×20, 10×30 (drive-up and climate-controlled) + covered RV/boat spaces |
| Offers (sample) | Reserve free with no card, held 7 days; month-to-month; first month $1 online; military and snowbird plans |

**Arizona-specific truths that make the copy real instead of generic:**

- **Heat.** A closed metal unit in a Phoenix summer gets much hotter than the air. Climate-controlled
  buildings are held between 55°F and 80°F. The calculator flags heat-sensitive items (electronics, photos,
  wood, mattresses, vinyl) and recommends climate control when you pick them.
- **Move early.** The gate opens at 5 AM so people can load before the heat; the site says when the best
  moving window is for the current month.
- **Monsoon and dust (Jun 15–Sep 30).** Sealed doors, raised floors in the drive-up rows.
- **Scorpions and pests.** Monthly pest service, a real Arizona question.
- **Snowbirds** (Oct–Apr residents) storing patio sets, golf carts and cars over summer; **students**
  (ASU) storing over summer; **RVs and boats** (Saguaro, Canyon and Roosevelt lakes) under shade canopies.
- **Military** (Luke AFB, Davis-Monthan AFB) discount.

## 2. Design direction: "Out of the sun"

Concept: **shade.** In Arizona the most valuable thing a storage building gives you is shade and a steady
temperature. The visual language is a storage facade at golden hour: stencilled unit numbers on roll-up
doors, a long shadow line, and two thermometers (outside vs. inside), with the Superstition Mountains
behind Mesa as the horizon. Restrained, specific, local; no stock "smiling family with boxes".

**Palette** (contrast-checked, AA minimum):

| Token | Hex | Use |
|---|---|---|
| `--ib-caliche` | `#F4EEE3` | page background (the pale desert soil) |
| `--ib-sand` | `#E7DDCB` | cards, fields |
| `--ib-night` | `#182033` | text, dark sections (desert night / deep shade) |
| `--ib-copper` | `#A3432A` | primary buttons, accents (Arizona is the Copper State) |
| `--ib-sun` | `#F2B13A` | sun, highlights, "sample" stamps (never text on caliche) |
| `--ib-sage` | `#5E6F52` | palo-verde / saguaro accents |
| `--ib-dust` | `#5B5F68` | secondary text |

**Type** (self-hosted, OFL): **Instrument Sans** variable (width + weight: condensed heavy headlines,
normal body) and **Big Shoulders Stencil** for unit numbers, sizes and prices, like paint on a roll-up door.

**Imagery:** custom SVG illustrations only (facade, unit floor plans, Mesa map), captioned "Illustration".

**Motion:** vanilla JS + CSS, no libraries. Hero door rolls up on load; the calculator's floor plan
animates as items are packed; section reveals. All content visible without JS; reduced motion turns it off.

**Copy rules:** no "trusted partner", "one-stop shop", "state-of-the-art", "peace of mind", "look no further";
no exclamation marks in headings. Every claim is specific; invented numbers are marked "sample".

## 3. Signature: the storage size calculator ("What fits?")

- Pick a starting point (Dorm/studio, 1-bed apartment, 2-bed, 3-bed house, Snowbird summer) or start empty,
  then adjust item counts (sofa, beds, dresser, boxes, bikes, patio set, fridge, TV…).
- Each item has a real-world footprint and height. Boxes and totes stack 4 high (8-ft ceilings).
- The calculator **packs the items onto a top-down floor plan** (first-fit shelf packing, rotation allowed,
  a 2-ft aisle kept clear in units 10 ft wide and deeper) and recommends the **smallest unit they actually fit
  in**. What you see on the plan is how the size was chosen.
- Heat-sensitive items light up with a sun mark; any of them switches the recommendation to climate-controlled
  and says why, in one sentence.
- Output: unit size, floor used %, sample monthly price, units left, and **"Reserve this unit"**, which carries
  the size and climate choice into the reservation form (and works without JS through GET parameters).

## 4. Homepage structure

1. Demo ribbon: "Demo website for a fictional business. Prices, availability and reviews are samples."
2. Utility bar: live gate status in Arizona time, office hours, phone.
3. Header: wordmark, menu (Units, Size calculator, Built for Arizona, Security, Location, FAQ), phone, **Reserve now**.
   Mobile: menu toggle + fixed bottom bar *Call | Reserve*.
4. Hero: facade illustration with outside/inside thermometers; headline; *Reserve now* + *Find my size*;
   four facts (no deposit, month-to-month, gate 5 AM–10 PM, cameras on every aisle).
5. Units and prices: drive-up / climate / vehicle tabs, cards with what fits, price, units left, *Reserve*.
6. **Size calculator** (signature).
7. Built for Arizona: a 12-month strip (student move-out, monsoon, snowbird season, best moving hours) +
   heat, dust, pests, UV.
8. Security and access: from gate keypad to your door, in order.
9. How reserving works: 3 steps, no card needed.
10. Reviews (sample).
11. **Reserve now** (primary conversion): unit, climate, move-in date, contact; live summary with price,
    promo and fees; demo mode says plainly nothing is sent or stored.
12. Location: drawn map of the Mesa area, hours table (today highlighted), directions from US-60 and Loop 202.
13. FAQ (`<details>`), footer with disclaimer and credits.

## 5. Theme architecture

Classic theme `wp-content/themes/imbakan`, text domain `imbakan`, prefix `imbakan_`, CSS prefix `ib-`.

- `inc/`: setup, assets (from `assets.json`), defaults, customizer (business, hours, hero, reservation mode,
  demo mode), cpt (**Units** post type: size, width, depth, type, price, units left), demo-content
  (units, calculator items, reviews, FAQ), data (`imbakan_get_units()`: posts, else samples), template tags, schema
  (`SelfStorage` JSON-LD, only with demo mode off).
- `template-parts/site/` and `template-parts/front/` one file per section; inner templates: index, page,
  single, archive, search, 404, single and archive for Units.
- Assets: `base.css` (all), `front.css` (front page), `templates.css` (inner); `site.js` (all),
  `front.js` + `calculator.js` (front page). Fonts in `assets/fonts` with licences.
- Reservation in WordPress: demo form by default; a plugin shortcode can replace it from the Customizer.
  The theme never processes or stores submissions.

## 6. QA (results go in README, failures included)

`php -l` on every file; front page and inner templates load with 0 PHP notices and 0 console errors; the
calculator (presets, counts, packing correctness, climate switch, handoff to the form); reservation form
validation and **zero network requests / storage**; menu and mobile bar; anchors; no horizontal overflow at
1440, 834 and 390; reduced motion and no-JS; contrast of every text pair; screenshots at three widths.

**Defaults chosen without asking** (say if you want them changed): Mesa as the city; illustrations rather
than stock photos; no static/Netlify preview (dropped in the Talyer project).
