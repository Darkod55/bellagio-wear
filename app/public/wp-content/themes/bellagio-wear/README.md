# Bellagio Wear

Sage theme for the Bellagio Wear clothing shop (WooCommerce). Phase 1 sets the brand layer: fonts, tokens, base styles, a small set of Blade components, and an administrator style guide.

The theme still contains templates, scripts, and docs from an earlier Kogler site. Those leftovers are out of scope for this phase.

## Stack

- Sage 11.2.1, PHP ≥ 8.3, Acorn 6
- Vite 8, Tailwind CSS 4 (`resources/css/app.css` + `resources/css/theme/variables.css`)
- Alpine.js 3
- Blade components in `resources/views/components/`

## Brand

Quiet fashion store. White space, Forum for names and headings, Hanken Grotesk for UI, black on white, hairline rules. No logo: the wordmark is live text, “Bellagio Wear”.

Full tokens, type, and component notes: [`docs/design-tokens.md`](docs/design-tokens.md). Agent orientation: [`docs/agent-context.md`](docs/agent-context.md).

## Fonts

Self-hosted woff2 in `resources/fonts/`:

- Forum 400 — wordmark, headings, product name
- Hanken Grotesk variable, used at 400 — everything else

Latin and latin-ext files, `font-display: swap`, latin files preloaded. No Google Fonts requests.

## Develop

From the theme directory:

```bash
composer install
npm install
npm run dev
npm run build
```

`vite.config.js` base path is `/wp-content/themes/bellagio-wear/public/build/`.

## Style guide

1. Log in as an administrator.
2. Open `/style-guide/`.

The page is created automatically if it is missing. Non-administrators get a 404. The page is noindex.

## Sage

This theme is based on [Sage](https://roots.io/sage/) by Roots.