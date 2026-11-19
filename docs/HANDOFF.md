# Byraluxe WordPress theme: handoff

**Deliverable:** `clients/byraluxe/byraluxe-theme.zip` (theme folder `byraluxe`, 108 files, 5.5 MB).
Source: `clients/byraluxe/wp-theme/` (`byraluxe/` is the theme, `tools/gen.mjs` regenerates the content manifest from the approved static site, `tools/docs.mjs` the field inventory, `tools/pack.py` the ZIP).

## Install
1. Appearance > Themes > Add New > Upload Theme > `byraluxe-theme.zip` > Activate.
2. On **Appearance > Byraluxe Setup**: Install now + Activate for WooCommerce, Secure Custom Fields, Contact Form 7.
3. Click **Install Byraluxe Demo** once. It imports 56 images, creates the four products (Sugar Scrub and Body Butter with Safarious / Ifadara variations, Serum and Deodorant simple), product categories, 9 FAQs, 10 pages, 6 menus, the contact and newsletter Contact Form 7 forms (recipient = WordPress admin email), fills every SCF field, assigns Shop / Cart / Checkout / My Account to WooCommerce and sets the front page.
4. Running it again is safe (records are found by a stable source id first; a record that has been seeded once is never rewritten, so edits and cleared fields stay).

## Where the client edits
See `byraluxe/README.md` (table) and `byraluxe/FIELD-INVENTORY.md` (every field). In short: Pages > page > tabs; **Byraluxe Settings** for logo/footer/contact details/labels/404; Products > Edit Product for price, stock, variations and the "Byraluxe: product page content" box; FAQs; Appearance > Menus; Contact > Contact Forms.

## Matches the static site
Same CSS, fonts, vendored GSAP/ScrollTrigger/Lenis and the same markup, so the hero intro, product hover and quick view, galleries (thumbnails, zoom, lightbox), carousels, ritual image swap, marquees and FAQ accordion are the same code that was browser-tested on the static build. The bag drawer, quick view, add to bag, quantity, remove and Buy now run on the WooCommerce session cart (wc-ajax endpoints `bx_cart`, `bx_add`, `bx_set`, `bx_search`).

## Changes from the static demo (all listed, nothing invented)
- Removed demo-only copy that would be false on a live store: "Preview store" footer line, "No payment is taken in this preview", the Contact "Preview notice", the checkout "rehearsal" screen, the FAQ group "This preview" and its "Can I place an order now?" entry.
- Cart, Checkout, My Account, Order Tracking now use the classic WooCommerce shortcodes (styled in `assets/css/woocommerce.css`), not the demo localStorage screens.
- Wishlist hearts still save in the visitor's browser only (not synced to accounts).
- Sizes: client text (4 oz, 8 oz, 2 oz, 2 oz) is used; the flyer images still show the older label sizes (open client question).
- Not set up, by design: currency/tax/shipping/payment gateways (WooCommerce > Settings), policy pages, contact email and hours (empty fields in Byraluxe Settings that appear once filled).

## Verification results (run 2026-11-18)
Environment: WordPress Playground (PHP 8.3.36, latest WordPress) with WooCommerce 11.3.0, Secure Custom Fields 6.9.9, Contact Form 7 6.2.5, installed from wordpress.org. This is a WebAssembly test site, not a real host or staging server.

| Check | Result |
|---|---|
| PHP parse of all 31 theme PHP files | **passed**, 0 errors |
| JS syntax (`app.js`, `store.js`) | passed |
| Upload, activate theme, setup screen opens by itself | **passed** |
| Install and activate the 3 plugins from the setup screen, return to it after each | **passed** (found and fixed a fatal first: the theme declared `get_field`, which crashed Secure Custom Fields on activation) |
| Click "Install Byraluxe Demo": images, categories, 9 FAQs, 4 products + 2 fragrance variations each on scrub and butter, 2 CF7 forms, 10 pages, 66 Home fields, shared settings, 6 menus, WooCommerce page links, front page | **passed**, no errors; reused WooCommerce's default Shop/Cart/Checkout/My Account pages |
| Run setup a second time | **passed**: nothing duplicated (4 products, 9 FAQs, 6 menus, same media), and a client edit made in between was kept |
| SCF editing: Home page edit screen shows 16 tabs named like the sections, fields populated | **passed** |
| Edit a heading in the block editor and save; clear an optional field | **passed**: front page showed the new text, cleared field stayed empty |
| All 16 pages (home, shop, category, story, ingredients, FAQs, contact, cart, my account, tracking, 4 products, 404) | **passed**: HTTP 200 (404 for unknown), correct titles, no PHP errors/warnings in the HTML |
| Hero, header menus, product page (gallery, fragrance chooser, price and size, tabs, related) | **passed by screenshot** at 1440 wide |
| Cart: Safarious and Ifadara as separate lines, simple product, missing-fragrance error, subtotal, badge | **passed** (WooCommerce session cart) |
| Checkout and test order (Cash on delivery, test data): order #120 received with fragrance names, total $60 | **passed** |
| Contact form: renders, validates, submits through Contact Form 7 | **partly**: submits and shows CF7's honest failure message; **email delivery could not be tested** (the test site has no mail transport) |
| Order tracking form, My Account logged-in screens, order email text, orders list in admin | **not checked individually** (pages load without errors) |
| Tablet and mobile visual comparison, hover/focus ritual image swap, touch controls, bag drawer pixel check, Lighthouse | **NOT RUN** |

## Still needs a real staging/host (and your credentials where noted)
1. Send a real contact and newsletter message and confirm the email arrives (needs the host mail setup or an SMTP plugin).
2. Compare tablet (820) and mobile (390) screenshots with the static site; check hover/focus states and the bag drawer on a phone.
3. A test order with a real test payment gateway (Stripe test mode / PayPal sandbox), after you enable one.
4. WooCommerce shows a "Coming soon" banner on a new store until you launch it (WooCommerce > Settings > Site visibility).
