# Byraluxe WordPress theme

Luxury body-care WooCommerce theme (black, gold, cream). Requires WordPress 6.5+, PHP 8.1+.

## Install (about five minutes)

1. **Appearance > Themes > Add New > Upload Theme**, choose `byraluxe-theme.zip`, install and **Activate**.
2. You land on **Appearance > Byraluxe Setup**. Click **Install now** then **Activate** for each of:
   WooCommerce, Secure Custom Fields, Contact Form 7. (This uses the normal WordPress installer. If your host blocks plugin installs, ask the host to install those three, then return to this screen.)
3. Click **Install Byraluxe Demo** once. It imports the images, creates the four products with their fragrance variations, the FAQs, the pages, the menus and the contact and newsletter forms, fills every editable field, and connects the Shop, Cart, Checkout and My Account pages to WooCommerce.
4. Running it again is safe: nothing is duplicated and anything you edited is left alone.

The contact and newsletter forms email the WordPress admin address (Settings > General) until you change the recipient in **Contact > Contact Forms**.

## Where the client edits content

| What | Where |
|---|---|
| Headings, text, images and buttons of a page | **Pages > the page > Edit**: tabs under the title are named like the sections on the page |
| Logo, announcement bar, footer, phone, address, social links, bag/search labels, 404 page | **Byraluxe Settings** (admin menu) |
| Price, stock, fragrance variations, name, categories, main photo and gallery | **Products > Edit Product** (normal WooCommerce boxes) |
| Product copy, benefits, ingredients, how to use, product sheet, round thumbnail and other editorial images | **Products > Edit Product > "Byraluxe: product page content"** |
| Questions and answers | **FAQs** |
| Menus | **Appearance > Menus** |
| Contact and newsletter forms and where mail goes | **Contact > Contact Forms** |

Headlines: wrap the gold italic words in asterisks, for example `Indulge in the art of *self-care.*`.
See `FIELD-INVENTORY.md` for every field.

## What is still the owner's to set (nothing is invented)

WooCommerce > Settings: currency, shipping zones and rates, taxes, payment gateway. Policy pages (shipping, returns, privacy, terms) are not created.
Contact email address and business hours are empty in Byraluxe Settings (they show once filled in).

## Development

- Field definitions and default content: `inc/data/schema.json` (generated from the approved static site by `tools/gen.mjs` in the project repository).
- Shopping behaviour: `inc/woo.php` (wc-ajax endpoints), `assets/js/store.js` and `assets/js/app.js`.
- Importer: `inc/setup.php`. Records carry a `_bx_source` id; once a record has been seeded (`_bx_seeded`) it is never rewritten.
