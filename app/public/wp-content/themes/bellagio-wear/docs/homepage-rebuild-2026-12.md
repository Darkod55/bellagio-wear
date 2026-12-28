# Homepage rebuild, 23 Dec 2026: change record

Everything done in the homepage rebuild session, so it can be checked and
re-applied after the local site is replaced by a pull of the live database
and uploads. Theme code lives in git and is not touched by a DB / uploads
pull. What a pull DOES change: attachment IDs and the front page's saved ACF
values. Both are listed below.

## 1. Database changes (lost on pull; re-apply)

Local front page = post ID **15**. Check the live ID first (Settings > Reading,
or `select option_value from wp_options where option_name = 'page_on_front'`).

Saved on the front page (`wp_postmeta`, `post_id = <front page>`), plus the
matching `_name` rows holding the ACF field key:

| meta_key | value | ACF field key (`_meta_key` value) |
| --- | --- | --- |
| `hero_title_line_1` | Built for the Road. | `field_hero_title_line_1` |
| `hero_title_line_2` | Priced for the Business. | `field_hero_title_line_2` |
| `hero_text` | Kogler sleeper mattresses and Goliath Steel parts, made and stocked in the USA and sold through distributors who keep trucks moving. | `field_hero_text` |
| `hero_button_primary` | link: Find a Distributor, `<home>/find-a-distributor/`, no target | `field_hero_button_primary` |
| `hero_button_secondary` | link: Become a Distributor, `<home>/become-a-distributor/`, no target | `field_hero_button_secondary` |

The link values are PHP-serialised arrays (`title`, `url`, `target`). Easiest
re-apply: edit the front page in WP admin once the new ACF "Homepage Hero"
fields show, or run `update_field()` via a one-off snippet.

Old hero field `hero_intro` is no longer read. No `hero_intro`, `capabilities`,
`brands`, `audiences` or `services` values existed locally, so nothing to clean.

Temporary test rows (`partner_logos*`, `partner_quotes*`) were added and
deleted again. Nothing left.

If the live front page already has values for `hero_*`, `capabilities`,
`brands`, `audiences`, `services`, `inside_*`, `benefits_*`, check them. The
new sections read only the fields in section 3 and otherwise use their
template defaults.

## 2. Attachment IDs hard-coded in the theme (re-map after pull)

Local IDs and the file each one points to. After the pull, look each file up
by name in the live Media Library and replace the number in the listed file.
If a file is not on live, re-upload it (brand images: `kogler-brand-page-images.zip`,
`.webp` versions) and use the new ID.

| Local ID | File (uploads/) | Used in |
| --- | --- | --- |
| 367 | 2026/11/kogler-new-video-homepage.mp4 | `partials/home/hero.blade.php` `$videoIds` (pre-existing) |
| 439 | 2026/11/kogler-usa-video-drone-footage.mp4 | `hero.blade.php` `$videoIds` (pre-existing) |
| 369 | 2026/11/kogler-new-video-homepage-cover.webp | `hero.blade.php` `$posterIds` (pre-existing) |
| 395 | 2026/11/kogler-sleep-white.svg | `product-tiles.blade.php` brand map (sleep logo) |
| 397 | 2026/11/goliath-steel-full-colour.svg | `product-tiles.blade.php` brand map (goliath logo) |
| 396 | 2026/11/kogler-outdoor-white.svg | `product-tiles.blade.php` brand map (outdoor logo) |
| 401 | 2026/11/kogler-sleep-innerspring-mattress.webp | `product-tiles.blade.php` tile 1 |
| 405 | 2026/11/goliath-3in1-full-assembly.webp | `product-tiles.blade.php` tile 2 |
| 407 | 2026/11/goliath-7way-cable.webp | `product-tiles.blade.php` tile 3 |
| 414 | 2026/11/goliath-gloves-wrench.webp | `product-tiles.blade.php` tile 4 |
| 190 | 2026/08/kogler-product-rv-plush-comfort-7-foam-mattress-img-4-1.webp | `product-tiles.blade.php` tile 5 (placeholder, same as Outdoor page) |
| 398 | 2026/11/kogler-sleep-truck-night.webp | `safety.blade.php` point 1; also the `$positions` key (`398 => object-[center_60%]`) |
| 399 | 2026/11/kogler-sleep-gel-foam-cloth-cover.webp | `safety.blade.php` point 2 |
| 406 | 2026/11/goliath-3in1-standard-box.webp | `safety.blade.php` point 3 |
| 413 | 2026/11/goliath-gloves-diamond-grip.webp | `safety.blade.php` point 4 |
| 339 | 2026/08/kogler-who-we-are-why-kogler.webp | `made-in-usa.blade.php` `$imageId` |
| 111 | 2026/08/kogler-video-mattress.mp4 | `made-in-usa.blade.php` `$videoId` |

Notes:
- 339 has curved transparent edges, so the img is scaled `scale-[1.2]` in
  `made-in-usa.blade.php`. Remove the scale if the client supplies a flat photo.
- Logos in `product-tiles.blade.php` have `logo_w` / `logo_h` taken from each
  SVG's viewBox (1292x599, 756x296, 1292x599). Update if the files differ.
- The IDs in 2026/11 (367 to 439) were uploaded locally in November. They may
  not exist on live yet.

## 3. Theme changes (git, uncommitted at the time of writing)

Not part of this session (already modified before it started; leave alone):
`app/Goliath/AbsCatalog.php`, `partials/brand-page/goliath/intro.blade.php`,
`partials/who-we-are/{quality-price,we-are,we-serve}.blade.php`,
`sections/footer.blade.php`, untracked `mu-plugins/`.

Front page order (`resources/views/front-page.blade.php`):
hero, proof-strip, product-tiles, buy-sell, safety, made-in-usa,
partner-proof, contact.

| Section | Partial | ACF (all on the front page) |
| --- | --- | --- |
| Hero | `home/hero.blade.php` (edited) | `hero_title_line_1`, `hero_title_line_2`, `hero_text` (was `hero_intro`), `hero_button_primary`, `hero_button_secondary` (link fields) |
| Proof strip (new) | `home/proof-strip.blade.php` | `proof_strip` repeater, exactly 5: `big`, `unit`, `small` |
| Product tiles (new) | `home/product-tiles.blade.php`, `home/product-tile.blade.php` | `product_tiles` repeater, exactly 5: `title`, `brand`, `copy`, `link`, `image`, `tall` |
| How to Get Kogler (new) | `home/buy-sell.blade.php` | `buy_sell` group: `buy` and `sell`, each `heading`, `audience`, `body`, `button` |
| Built for Safety (new) | `home/safety.blade.php` | `safety_points` repeater, exactly 4: `title`, `body`, `image`, `image_fit`; `safety_button` |
| Made in the USA (new) | `home/made-in-usa.blade.php` | `usa_title_line_1`, `usa_title_line_2`, `usa_text`, `usa_link`, `usa_image`, `usa_video` |
| Partner proof (new) | `home/partner-proof.blade.php` | `partner_logos` (max 12: `logo`, `name`, `url`), `partner_quotes` (max 2: `quote`, `name`, `title`, `company`). Hidden until 4+ logos |

Deleted (partials): `home/capabilities`, `home/icons/capability-*` (4 files),
`home/brands`, `home/audiences`, `home/services`.

Kept, off the front page (to move later): `home/inside`, `home/benefits`,
`home/testimonials`, plus their ACF groups and the `testimonials` Alpine
component. Comment in `testimonials.blade.php` updated.

`app/filters.php`: ACF groups added (`group_kogler_home_proof_strip`,
`_product_tiles`, `_buy_sell`, `_safety`, `_usa`, `_partner_proof`); hero group
changed (`hero_intro` replaced by `hero_text`, two link fields added); groups
removed (`capabilities`, `brands`, `audiences`, `services`).

`resources/js/app.js`: removed the `audienceTabs` Alpine component (unused).

`resources/css/theme/sections.css`: added `.lane-v.lane-rule`,
`.lane-h.lane-rule.lane-primary-soft`, `.lane-h.lane-rule.lane-secondary-soft`.

Build output (`public/build`, gitignored) was rebuilt with `npm run build`.

## 4. Re-apply checklist after the pull

1. Run `composer install` / `npm install` only if the pull replaced theme files; then `npm run build`.
2. Find the live front page ID. Re-save the hero values from section 1.
3. For each row in section 2, confirm the file exists on live. Re-upload any that are missing.
4. Update the IDs in `hero.blade.php`, `product-tiles.blade.php`, `safety.blade.php`, `made-in-usa.blade.php`.
5. Check the live front page for old values in `hero_intro`, `capabilities`, `brands`, `audiences`, `services` (now unused, safe to leave or delete).
6. Reload the homepage and click through the checks in the original prompts (1440, 1024, 768, 390, 360).

## 5. Find a Distributor: category and stocking filters (added after the pull)

Theme: `app/Classes/DistributorLocations.php` (reads `sleep_status` and
`goliath_status`, adds `stock` per branch and `hasStock` to the finder payload),
`app/filters.php` (two ACF selects on the Distributor Location group),
`resources/js/distributor-finder.js` (`matchesStock`, `category`, `stockingOnly`),
`resources/views/partials/find-a-distributor/results.blade.php` (Category select,
"Stocking Distributors Only" switch, brand logos for stocked categories on cards and map popups; sleep logo 395 is drawn as a mask in the brand colour, goliath logo 397 is an img).

Database (local only, PLACEHOLDER demo data): `docs/distributor-stock-placeholders.sql`
writes `sleep_status` / `goliath_status` on all 339 branches by post ID modulo 6.
Re-run it after any future pull of the live database, or run just its DELETE to
remove the demo values. Never run it on live. The CSV importer is unchanged and
does not touch these two fields.
