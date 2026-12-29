# Design tokens — Bellagio Wear

Phase 1 brand foundations. Runtime CSS lives in `resources/css/theme/variables.css` (`@theme static`). Font faces live in `resources/css/theme/fonts.css`. Base type lives in `resources/css/theme/typography.css`. Components live in `resources/css/theme/brand.css` and `resources/views/components/`.

The block editor reads colours, fonts, and sizes from the generated `public/build/assets/theme.json`. Do not edit that built file by hand. Run `npm run build` after token changes.

This file replaces the inherited Kogler rebrand playbook. Leftover Kogler CSS, Blockstudio recipes, and layout tokens are still in the theme and are out of scope until a later phase.

---

## Brand direction

Quiet, high-end fashion store. Photography sells; the interface stays out of the way.

- Square corners. No shadows, gradients, badges, or decorative icons.
- No accent colour. Product photos carry colour.
- Sentence case. No all caps, no letter-spaced labels.
- Headings are Forum, weight 400. Do not bold them or emphasise single words.
- No logo, symbol, monogram, or favicon. The brand name is live text: **Bellagio Wear**.

---

## Fonts

Self-hosted woff2. No Google Fonts requests.

| Role | Family | Files |
| --- | --- | --- |
| Wordmark, headings, product name | Forum, 400 only | `forum-latin-400-normal.woff2`, `forum-latin-ext-400-normal.woff2` |
| Everything else, weight 400 | Hanken Grotesk, variable | `hanken-grotesk-latin-wght-normal.woff2`, `hanken-grotesk-latin-ext-wght-normal.woff2` |

Sources: `@fontsource/forum` and `@fontsource-variable/hanken-grotesk`. `font-display: swap`. Latin files are preloaded. Each face has a `unicode-range` for latin or latin-ext. Forum does not synthesize bold (`font-synthesis: none`).

Tokens:

```text
--font-display: "Forum", "Times New Roman", serif;
--font-sans: "Hanken Grotesk", "Helvetica Neue", Arial, sans-serif;
```

---

## Colour

| Token | Hex | Use |
| --- | --- | --- |
| `white` | `#ffffff` | Page background, text on ink |
| `ink` | `#161514` | Text, primary buttons |
| `ink-soft` | `#3a3835` | Primary button hover |
| `muted` | `#65625d` | Secondary text, field labels |
| `disabled` | `#757169` | Sold-out text, on white only |
| `field` | `#8c8882` | Input and size-button borders |
| `line` | `#dad9d6` | Decorative hairlines only |
| `stone` | `#ecedee` | Background behind product photos |
| `error` | `#9b2c1f` | Field errors |
| `focus` | `#4a6e9c` | Focus ring |

`--color-*: initial` removes the default Tailwind palette. Utilities: `text-ink`, `bg-stone`, `border-field`, and the other names above.

---

## Type

| Token | Size | Line height | Use |
| --- | --- | --- | --- |
| `text-sm` | 14px | 1.55 | Default UI, nav, product cards, body |
| `text-button` | 15px | 1.4 | Buttons |
| `text-base` | 16px | 1.55 | Descriptions, form inputs |
| `text-h3` | 28px | 1.1 | Small headings |
| `text-h2` | 30–40px | 1.1 | Section headings |
| `text-product` | 36–46px | 1.05 | Product name on the product page |
| `text-h1` | 40–64px | 1 | Page titles |
| `text-wordmark` | 23–32px | 1.375 | Brand name |
| `text-wordmark-footer` | 26px | 1.2 | Footer wordmark |
| `text-menu-phone` | 38px | 1.15 | Phone menu links |

`--text-*: initial` removes default Tailwind sizes other than the tokens above.

---

## Layout and motion

| Token | Value |
| --- | --- |
| `--breakpoint-nav` | `51.25rem` (820px). Phone layout below this. |
| `--spacing-gutter` | `clamp(1rem, 1.67vw, 1.5rem)` |
| `--spacing-section` | `clamp(5rem, 8.33vw, 7.5rem)` |
| `--ease-brand` | `cubic-bezier(0.2, 0.7, 0.2, 1)` |
| `--spacing-header` | `4.5rem` (72px) |
| `--spacing-nav-gap` | `1.75rem` (28px) |
| `--spacing-card` | `0.875rem` (14px). Gap under the card image. |
| `--spacing-grid-min` | `18.75rem` (300px) |
| `--spacing-grid-x` | `0.5rem` (8px) |
| `--spacing-grid-y` | `2.5rem` (40px) |
| `--spacing-grid-y-shop` | `3.5rem` (56px) |
| `--spacing-grid-x-phone` | `0.25rem` (4px) |
| `--spacing-grid-y-phone` | `2rem` (32px) |
| `--spacing-footer-before` | `7.5rem` (120px) |
| `--spacing-footer-inside` | `3rem` (48px) |
| `--width-shell` | `80rem` (1280px). Shared container for header contents, footer contents, homepage, shop, and other pages. |

`--radius-*: initial` and `--shadow-*: initial` keep corners square and surfaces flat.

---

## Base styles

- Body: white background, ink text, `font-sans`, `text-sm`.
- Headings: `font-display`, weight 400, no letter-spacing changes.
- Focus: 2px solid `focus`, 3px offset, on `:focus-visible`. White on dark photos (`.focus-on-dark`).
- Text links: underline 1px thick, 5px offset. Nav links (`.nav-link`) underline on hover only.
- Interactive targets: at least 44px high.
- `prefers-reduced-motion` turns off non-essential animation.

---

## Blade components

Anonymous Blade components in `resources/views/components/`. Extra attributes pass through. Native `<a>`, `<button>`, `<label>`, and `<input>` / `<select>` / `<textarea>`.

| Component | Role |
| --- | --- |
| `x-wordmark` | “Bellagio Wear” in Forum at `text-wordmark`, linked home, inherits colour. `size="footer"` uses `text-wordmark-footer`. |
| `x-heading` | `level` h1–h3 and visual `size` h1, h2, h3, or product |
| `x-button` | `<a>` or `<button>`. Ink fill, white `text-button`, 56px high, ink-soft hover, optional full width, disabled and loading |
| `x-text-link` | Underlined text link |
| `x-field` | Muted 14px label, 44px control, bottom border only. Input, select, textarea, help, error with `aria-describedby` |
| `x-size-option` | 48px, 1px field border. Selected: ink fill, white text. Sold out: disabled, hairline border, disabled text, line-through |
| `x-disclosure` | Native `<details>`, 52px summary, hairline on top, plus that rotates 45° when open |
| `x-product-image` | 4:5, stone background, `object-fit: cover`, required alt, explicit width and height. Hover scale 1.025 over 900ms with `ease-brand`. Accepts an attachment ID, registered size, `sizes`, loading and fetch priority. |
| `x-product-card` | Whole card is one link: 4:5 image, name, WooCommerce price, muted colour names or “Sold out”. |
| `x-product-grid` | Homepage rows use 4 columns inside the container. Phone: 2 columns. `shop` uses the 56px shop row gap. Shop and category grids use 3 columns beside the sidebar at desktop widths. |

Alpine is not required for these components.

---

## Header and homepage

The header is ink on a solid white background on every page, including Home. It stays in normal flow and uses `position: sticky; top: 0`, with a hairline `line` bottom border. When the WordPress admin bar is present, the sticky top is offset by the admin bar height. At 600px and below the admin bar scrolls away, so the sticky top returns to 0.

Header and footer backgrounds and hairlines span the full width. Their contents, the homepage, shop, product, cart, checkout, and account pages sit in the centred `--width-shell` container, with `--spacing-gutter` on smaller screens.

Homepage photos keep their native portrait ratio, no wider than about 560px, and use `object-fit: contain` so the product is not cropped. Light text is never placed over those photos.

- Hero: contained split layout. One `h1`, a short line, and shop links beside two or three product photos.
- New in and Accessories: heading row and the shared product cards.
- Feature product: one or two portrait photos beside the name, short text, WooCommerce price, and link.
- Category: heading column beside equal product cards.

## Style guide

Template: `tpl-style-guide.blade.php`. Page slug: `/style-guide/`.

Only logged-in administrators can open it. Everyone else gets a 404. The page is `noindex, nofollow`. The theme creates the page on `admin_init` if it is missing.

The style guide uses `layouts/style-guide.blade.php` so phase 1 can be reviewed without the inherited Kogler header and footer.

---

## Inherited tokens still in CSS

These Kogler layout hooks remain so leftover templates do not lose spacing:

- `--spacing-clamp-inline`, `--spacing-clamp-block`, `--spacing-clamp-block-xl`
- `--width-container` now matches `--width-shell`
- `--width-content`
- `--color-primary`, `--color-dark-blue`, and `--color-black` map to ink so existing WooCommerce buttons and fields stay visible
- `--padding-surface`, `--padding-surface-lg`
- `--padding-btn-*`, `--font-size-*`

They are not Bellagio brand tokens.
