# Byraluxe: WooCommerce theme for WordPress

A custom WordPress + WooCommerce theme for **Byraluxe**, a black-and-gold luxury body-care brand. It is a faithful port of the [static Byraluxe storefront](https://github.com/m0hammadbilal/byraluxe-website) (live at https://byraluxe.vercel.app): same design, hero animation, galleries and cart drawer, but with real products, a real cart and checkout, and every heading, text, image and button editable from wp-admin.

**Live demo: https://byraluxe-wp-demo.vercel.app** (opens a throwaway WordPress site in your browser, installs the theme and runs the demo import; the first load takes several minutes). Direct link: [open in WordPress Playground](https://playground.wordpress.net/?blueprint-url=https://byraluxe-wp-demo.vercel.app/blueprint.json).

**Download:** [byraluxe-theme.zip](https://github.com/m0hammadbilal/byraluxe-wordpress-theme/releases/latest) from the Releases page.

## What you get

- **WooCommerce** for products, prices, stock, fragrance variations (Safarious / Ifadara on the Sugar Scrub and Body Butter), cart, checkout, accounts and orders.
- **Secure Custom Fields** for all content. Tabs under each page title are named like the visible sections; shared content (logo, footer, contact details, labels, 404) lives under **Byraluxe Settings**; product copy, benefits, ingredients and editorial images sit in a box on **Products > Edit Product**. Field definitions are code (stable keys, no imports, no manual setup).
- **Contact Form 7** for the contact and newsletter forms, styled to match.
- **One-click demo import** (Appearance > Byraluxe Setup): images, categories, four products with variations, FAQs, pages, menus, forms and every field value. It is resumable and idempotent: re-running never duplicates content and never overwrites what an editor changed or cleared.
- Same front end as the static build: GSAP + Lenis (vendored, no CDN), self-hosted fonts, reduced-motion support, keyboard-operable bag drawer, quick view and search.

## Install

1. **Appearance > Themes > Add New > Upload Theme**: upload `byraluxe-theme.zip`, then **Activate**.
2. On **Appearance > Byraluxe Setup**, install and activate **WooCommerce**, **Secure Custom Fields** and **Contact Form 7** (standard WordPress installer; if your host blocks plugin installs the screen says so).
3. Click **Install Byraluxe Demo** once.

Requirements: WordPress 6.5+, PHP 8.1+. Currency, shipping zones, taxes, payment gateways and policy pages are deliberately not set up; configure them in WooCommerce > Settings. Contact email address and business hours are empty fields in Byraluxe Settings (they appear once filled in).

## Where to edit what

See [byraluxe/README.md](byraluxe/README.md) for the table and [byraluxe/FIELD-INVENTORY.md](byraluxe/FIELD-INVENTORY.md) for every field.

## Repository layout

```
byraluxe/   the theme (upload this folder, or the zip)
tools/      gen.mjs builds inc/data/schema.json (fields + defaults) and the product/FAQ manifests from tools/data.mjs;
            docs.mjs writes FIELD-INVENTORY.md; pack.py builds dist/byraluxe-theme.zip
demo/       Vercel-hosted live demo: landing page, WordPress Playground blueprint, theme zip
docs/       handoff notes and test results
```

Rebuild after changing content defaults or product data:

```bash
node tools/gen.mjs && node tools/docs.mjs && python tools/pack.py
```

## Testing status (2026-11-18)

Tested on WordPress Playground (PHP 8.3, WordPress latest, WooCommerce 11.3.0, Secure Custom Fields 6.9.9, Contact Form 7 6.2.5): PHP parse of all theme files, plugin activation from the setup screen, full demo import, a second import run (no duplicates, edit kept), SCF editing and clearing a field, all 16 page types, cart with both fragrances as separate lines, and a Cash-on-delivery test order. **Not yet verified:** real email delivery (the test site has no mail transport), tablet and mobile visual comparison, and a test order through a real payment gateway. Details in [docs/HANDOFF.md](docs/HANDOFF.md).

The Playground demo switches Cash on delivery on and hides WooCommerce's "coming soon" banner so a test order can be placed; a normal install does neither.

Brand assets, product imagery and copy belong to Byraluxe. All rights reserved.
