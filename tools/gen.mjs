// Generates the theme's content manifest from the approved static site data.
//   node clients/byraluxe/wp-theme/tools/gen.mjs
// Writes inc/data/schema.json (SCF field definitions + default values), inc/data/products.json,
// inc/data/faqs.json, inc/data/icons.php. Product and FAQ copy comes from build/data.mjs (never retyped).
import { writeFileSync, readFileSync, readdirSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import { join, dirname } from 'node:path';
import { products, faqs, ritual, freeFrom } from './data.mjs';

const here = dirname(fileURLToPath(import.meta.url));
const theme = join(here, '..', 'byraluxe');
const out = (f, s) => writeFileSync(join(theme, 'inc/data', f), s);

const sprite = readFileSync(join(theme, 'assets/icons.svg'), 'utf8');
const ICONS = [...sprite.matchAll(/id="(i-[a-z0-9-]+)"/g)].map((m) => m[1]);
const byId = Object.fromEntries(products.map((p) => [p.id, p]));
const strip = (s) => String(s).replace(/&amp;/g, '&');

// ---- field constructors -------------------------------------------------
const T = (name, label, def = '', o = {}) => ({ name, label, type: 'text', default: def, ...o });
const A = (name, label, def = '', o = {}) => ({ name, label, type: 'textarea', default: def, rows: 4, ...o });
const H = (name, label, def, o = {}) => ({ name, label, type: 'text', default: def, instructions: 'Wrap the gold italic words in asterisks, e.g. Indulge in the art of *self-care.*', ...o });
const I = (name, label, file, ratio, o = {}) => ({ name, label, type: 'image', default: file, instructions: `Suggested ratio ${ratio}. Alt text is edited in the Media Library.`, ...o });
const L = (name, label, title, url, o = {}) => ({ name, label, type: 'link', default: { title, url, target: '' }, ...o });
const IC = (name, label, def) => ({ name, label, type: 'select', choices: ICONS, default: def, instructions: 'Pick an icon from the Byraluxe icon set.' });
const R = (name, label, sub, rows, o = {}) => ({ name, label, type: 'repeater', sub, default: rows, ...o });
const P = (name, label, slugs, o = {}) => ({ name, label, type: 'relationship', post_type: 'product', default: slugs, instructions: 'Choose products and drag to reorder. Name, price and images come from the product itself.', ...o });
const PO = (name, label, slug, o = {}) => ({ name, label, type: 'post_object', post_type: 'product', default: slug, ...o });
const FQ = (name, label, slugs, o = {}) => ({ name, label, type: 'relationship', post_type: 'bx_faq', default: slugs, instructions: 'Choose FAQs and drag to reorder. Questions and answers are edited under FAQs in the admin menu.', ...o });
const S = (key, label, fields) => ({ key, label, fields });
const seo = (title, desc) => S('seo', 'SEO', [T('title', 'Browser title', title), A('description', 'Meta description', desc, { rows: 3 })]);

const hero = (eyebrow, heading, lead) => [T('eyebrow', 'Eyebrow', eyebrow), H('heading', 'Heading', heading), ...(lead !== undefined ? [A('lead', 'Intro text', lead)] : [])];
const help = (img, def) => [I('image', 'Image', img, '1:1'), T('heading', 'Heading', def.h || 'Still need help?'), A('text', 'Text', def.t || 'Send us a note and we will get back to you.', { rows: 2 }), L('button', 'Button', def.b || 'Contact us', def.u || '{contact}')];
const iconRows = (arr) => arr.map(([icon, title, text]) => ({ icon, title, text }));
const itt = (name, label, rows, o = {}) => R(name, label, [IC('icon', 'Icon', 'i-sparkles'), T('title', 'Title'), A('text', 'Text', '', { rows: 3 })], iconRows(rows), { title_from: 'title', ...o });
const mq = (name, label, rows) => R(name, label, [T('text', 'Text'), IC('icon', 'Icon', 'i-sparkles')], rows.map(([text, icon]) => ({ text, icon })), { title_from: 'text', instructions: 'Scrolling strip. Add, remove or reorder items.' });

const allSlugs = products.map((p) => p.id);
const ritualRows = ritual.map((r) => ({ product: r.p, number: r.n, verb: r.verb, line: r.line }));
const faqsHome = faqs.filter((f) => f.g === 'The products').slice(0, 5).map((_, i) => `faq-${i + 1}`);
const faqIdx = faqs.map((f, i) => ({ ...f, slug: `faq-${i + 1}` })).filter((f) => f.g === 'The products');

// ---- pages ----------------------------------------------------------------
const pages = {};

pages.home = {
  title: 'Home', slug: 'home', template: 'page-templates/home.php', front: true,
  sections: [
    S('hero', 'Hero', [
      T('eyebrow', 'Eyebrow', 'The art of body care'), H('heading', 'Headline', 'Indulge in the art of *self-care.*'),
      L('cta1', 'Primary button', 'Explore the collection', '{shop}'), L('cta2', 'Secondary button', 'Discover Byraluxe', '{story}'),
      I('img_left', 'Left photo', 'hero-left.webp', '4:5 portrait (1122 x 1402)'), I('img_right', 'Right photo', 'hero-right.webp', '4:5 portrait (1122 x 1402)'),
    ]),
    S('circles', 'Product circles', [T('sr_heading', 'Screen-reader heading', 'Shop by product', { instructions: 'Not shown visually.' }), P('products', 'Products', allSlugs)]),
    S('marquee1', 'Dark marquee', [mq('items', 'Items', [['Nourish your skin', 'i-drop'], ['Elevate your ritual', 'i-sun'], ['Indulge in luxury', 'i-pearl'], ['Discover Byraluxe', 'i-sparkles']])]),
    S('about', 'About', [
      T('eyebrow', 'Eyebrow', 'About Byraluxe'), H('heading', 'Heading', 'Where everyday rituals become *quietly luxurious.*'),
      I('img_a', 'Large photo', 'about-a.webp', '4:5 portrait'), I('img_b', 'Wide photo', 'about-b.webp', '4:3 landscape'),
      T('badge', 'Rotating badge text', 'Byraluxe ✦ Luxury body care ✦ Four essentials ✦'), IC('badge_icon', 'Badge icon', 'i-drop'),
      A('text', 'Paragraph', 'Byraluxe is body care in four essentials: a whipped sugar scrub, a crushed pearl body butter, a hyaluronic and aloe serum and a natural deodorant. Each arrives in black-and-gold packaging, and each product sheet says exactly what is inside and what it does.'),
      L('button', 'Button', 'Explore more', '{story}'),
      T('band', 'Image-filled band text', 'Radiant. Refined.', { instructions: 'Large decorative line under the About section.' }),
    ]),
    S('featured', 'Featured products', [
      T('eyebrow', 'Eyebrow', 'The collection'), H('heading', 'Heading', 'Your ritual, *beautifully refined.*'), L('link', 'Link', 'Shop all', '{shop}'), P('products', 'Products in carousel', allSlugs),
    ]),
    S('spotlight', 'Product spotlight', [
      T('eyebrow', 'Eyebrow', 'Product star'), H('heading', 'Heading', 'Softness, *elevated.*'), PO('product', 'Spotlight product', 'crushed-pearl-body-butter'),
      A('lead', 'Lead text', byId['crushed-pearl-body-butter'].hook + ' ' + byId['crushed-pearl-body-butter'].body),
      I('image', 'Photo', 'spotlight.webp', '4:3 landscape'),
      itt('benefits', 'Mini benefits', [['i-leaf', 'Nourish', 'A rich emollient base of shea, kokum, cupuaçu, safflower and green coffee.'], ['i-drop', 'Soften', 'High butter content for rough, dry-feeling skin.'], ['i-sun', 'Illuminate', 'Pearl powder for a luminous, radiant look.'], ['i-swirl', 'Non-greasy', 'Arrowroot helps keep the finish from feeling heavy.']]),
      T('button_label', 'Button label', 'Crushed Pearl Body Butter'),
    ]),
    S('statement', 'Statement line', [
      T('part1', 'Words 1', 'Make every day feel'), I('pill1', 'Pill image 1', 'pill-pearl.webp', '16:9 wide'),
      T('part2', 'Words 2 (gold)', '*soft,*'), I('pill2', 'Pill image 2', 'pill-sugar.webp', '16:9 wide'),
      T('part3', 'Words 3', 'radiant'), I('pill3', 'Pill image 3', 'pill-gel.webp', '16:9 wide'), T('part4', 'Words 4 (gold)', '*and refined.*'),
    ]),
    S('ritual', 'Ritual', [
      T('eyebrow', 'Eyebrow', 'Your daily moment of luxury'), H('heading', 'Heading', 'One ritual. *Four steps.*'),
      R('steps', 'Steps', [PO('product', 'Product', ''), T('number', 'Number', '01'), T('verb', 'Verb', 'Exfoliate'), A('line', 'Line', '', { rows: 2 })], ritualRows, { title_from: 'verb', instructions: 'Each step shows the chosen product, its name, price link and its Ritual image.' }),
      T('note', 'Footnote', 'A suggested order, not a prescribed one. Use what your skin is asking for.'),
    ]),
    S('panels', 'Ingredient panels', [
      R('items', 'Panels', [I('image', 'Photo', '', '2:3 portrait'), IC('icon', 'Icon', 'i-nut'), T('title', 'Title'), T('accent', 'Gold italic words'), L('button', 'Button', 'Explore ingredients', '{ingredients}')],
        [{ image: 'panel-shea.webp', icon: 'i-nut', title: 'Shea & kokum', accent: 'the rich base', button: { title: 'Explore ingredients', url: '{ingredients}', target: '' } },
          { image: 'panel-pearl.webp', icon: 'i-pearl', title: 'Crushed pearl', accent: 'the glow', button: { title: 'Explore ingredients', url: '{ingredients}', target: '' } },
          { image: 'panel-aloe.webp', icon: 'i-aloe', title: 'Aloe & hyaluronic', accent: 'the drink of water', button: { title: 'Explore ingredients', url: '{ingredients}', target: '' } }], { title_from: 'title' }),
    ]),
    S('why', 'Why Byraluxe', [
      T('eyebrow', 'Eyebrow', 'The Byraluxe difference'), H('heading', 'Heading', 'Care in *every detail.*'),
      itt('items', 'Benefits', [['i-swirl', 'A rich, non-greasy finish', 'Arrowroot helps keep the Crushed Pearl Body Butter from feeling excessively greasy.'], ['i-leaf', 'Fragrance-free where it counts', 'The Hyaluronic + Aloe Serum and the Natural Deodorant are both fragrance-free.'], ['i-noalu', 'Aluminum and paraben free', 'The Natural Deodorant is aluminum free, paraben free and cruelty free.'], ['i-drop', 'Hydration, kept simple', 'Hyaluronic acid and glycerin help skin attract and hold on to moisture.'], ['i-sheet', 'Ingredients, explained', 'Every product sheet names the key ingredients and what each one does.'], ['i-sparkles', 'Luxury, every day', 'Whipped textures and a four-step ritual that turn routine into a moment.']]),
    ]),
    S('marquee2', 'Champagne marquee', [mq('items', 'Items', [['Sugar Scrub', 'i-exfoliate'], ['Body Butter', 'i-jar'], ['Hyaluronic Serum', 'i-dropper'], ['Natural Deodorant', 'i-stick']])]),
    S('notes', 'Product notes carousel', [
      T('eyebrow', 'Eyebrow', 'From the product sheets'), H('heading', 'Heading', 'Beautiful rituals, *in a line.*'),
      R('items', 'Notes', [IC('icon', 'Source icon', 'i-sheet'), T('quote', 'Quote', '', { instructions: 'Wrap emphasised words in asterisks.' }), T('source', 'Source label'), PO('product', 'Product', '')],
        [['Gently *exfoliates*, cleanses and leaves skin feeling soft.', 'sugar-scrub', 'Sugar Scrub sheet'], ['A rich, *non-greasy* finish with a soft, smooth, silky feel.', 'crushed-pearl-body-butter', 'Body Butter sheet'], ['Lightweight hydration, *without the heaviness* of a cream.', 'hyaluronic-aloe-serum', 'Serum sheet'], ['Effortless freshness. *Confidently natural.*', 'natural-deodorant', 'Deodorant sheet']].map(([quote, product, source]) => ({ icon: 'i-sheet', quote, source, product })), { title_from: 'source' }),
    ]),
    S('faq', 'FAQ', [T('eyebrow', 'Eyebrow', 'Questions'), H('heading', 'Heading', 'Discover more *in our FAQs.*'), FQ('faqs', 'Questions shown', faqsHome), L('link', 'Link', 'All FAQs', '{faqs}'), ...help('help-home.webp', {}).map((f) => ({ ...f, name: 'help_' + f.name, label: 'Help card: ' + f.label }))]),
    S('mosaic', 'Image mosaic', [
      R('images', 'Images', [I('image', 'Photo', '', '1:1 square')], Array.from({ length: 8 }, (_, i) => ({ image: `mosaic-${i + 1}.webp` })), { instructions: 'Eight square photos: the first four sit above and the last four below the centre card.', min: 8, max: 8, title_from: null }),
      IC('icon', 'Centre icon', 'i-sparkles'), T('heading', 'Centre heading', 'Inside the world of Byraluxe'), A('text', 'Centre text', 'Textures, ingredients and rituals, in black and gold.', { rows: 2 }), L('button', 'Button', 'Shop the collection', '{shop}'),
    ]),
    S('closing', 'Closing call to action', [H('heading', 'Heading', 'Your skin, treated *like a pearl.*'), L('cta1', 'Primary button', 'Shop the collection', '{shop}'), L('cta2', 'Secondary button', 'Read the ingredients', '{ingredients}')]),
    seo('Byraluxe | Luxury body care in black and gold', 'Byraluxe is luxury body care in four essentials: a whipped sugar scrub, crushed pearl body butter, hyaluronic and aloe serum and a natural deodorant.'),
  ],
};

pages.shop = {
  title: 'Shop', slug: 'shop', template: 'page-templates/shop.php', woo: 'shop',
  sections: [
    S('hero', 'Page hero', hero('The collection', 'Your ritual, *beautifully refined.*', 'Four essentials in black-and-gold packaging. Choose the one your skin is asking for, or bring them all home.')),
    S('band', 'Full ritual banner', [I('image', 'Photo', 'group-dark.webp', '16:9 landscape'), T('eyebrow', 'Eyebrow', 'The full ritual'), H('heading', 'Heading', 'All four, *in order.*'), A('text', 'Text', 'Exfoliate, hydrate, nourish, refresh. See how the four work together, then choose your fragrance on the body butter and the scrub.'), L('button', 'Button', 'See the ritual', '{home}#ritual')]),
    seo('Shop all | Byraluxe', 'Shop the four Byraluxe essentials: Sugar Scrub, Crushed Pearl Body Butter, Hyaluronic + Aloe Serum and Natural Deodorant.'),
  ],
};

pages.story = {
  title: 'Our Story', slug: 'our-story', template: 'page-templates/story.php',
  sections: [
    S('hero', 'Page hero', [I('image', 'Background photo', 'group-light.webp', '3:2 landscape'), ...hero('Our story', 'Luxury, made for *every day.*', 'Byraluxe is built on one idea: the moments you give yourself every day deserve to feel like a small luxury.')]),
    S('why', 'Why I started', [I('image', 'Photo', 'story-a.webp', '4:5 portrait'), T('eyebrow', 'Eyebrow', 'Why I started'), H('heading', 'Heading', 'I wanted to make more *informed choices.*'), A('text', 'Founder story, part 1', 'I started making my own body care because I was tired of wondering how my skin would react every time I tried something new. When products I’d bought to care for my skin left it feeling irritated, I started paying closer attention to the ingredient lists. I also had questions about how some of the ingredients I used daily might affect my hormone balance. I wanted to make more informed choices about what I put on my body.', { rows: 8 })]),
    S('words', 'Founder story, part 2', [
      A('p1', 'Paragraph', 'As I began sharing what I made, I heard familiar stories from people who were dealing with skin irritation and asking their own questions about ingredients. Those conversations made me realize how many of us wanted the same thing. We wanted body care that felt good to use and made it easy to see what we were putting on our skin.', { rows: 6 }),
      H('big', 'Big statement', '*That’s why I created Byraluxe.*'),
      A('p2', 'Closing paragraph', 'I make body care with carefully chosen, naturally derived ingredients and share what goes into each product so you can decide what feels right for you. I want the few minutes you spend caring for your skin each day to be something you look forward to.', { rows: 6 }),
      L('cta1', 'Primary button', 'See every ingredient', '{ingredients}'), L('cta2', 'Secondary button', 'Shop the collection', '{shop}'),
    ]),
    S('care', 'What we care about', [T('eyebrow', 'Eyebrow', 'What we care about'), H('heading', 'Heading', 'Thoughtful, *beautifully made.*'),
      itt('items', 'Pillars', [['i-hands', 'Thoughtful care', 'Ingredients are named and explained, so you know what is in each jar and why it is there.'], ['i-swirl', 'Beautiful textures', 'Whipped scrub, silky body butter and a lightweight serum, made to be a pleasure to use.'], ['i-sparkles', 'Everyday indulgence', 'Not a special occasion: a few unhurried minutes, every day.']])]),
    S('signature', 'The signature', [I('image', 'Photo', 'story-b.webp', '3:2 landscape'), T('eyebrow', 'Eyebrow', 'The signature'), H('heading', 'Heading', 'Black, gold *and cream.*'), A('text', 'Text', 'The packaging says it before the product does: a black label, gold foil lettering and a gold droplet that holds the letter B. Inside, the textures are rich, pale and soft.'), L('link', 'Link', 'Explore the ingredients', '{ingredients}')]),
    S('four', 'Meet the four', [H('heading', 'Heading', 'Meet the *four.*'), P('products', 'Products', allSlugs)]),
    seo('Our Story | Byraluxe', 'Why Byraluxe exists: body care made with carefully chosen, naturally derived ingredients, with what goes into each product shared openly.'),
  ],
};

pages.ingredients = {
  title: 'Ingredients & Philosophy', slug: 'ingredients', template: 'page-templates/ingredients.php',
  sections: [
    S('hero', 'Page hero', hero('Ingredients & philosophy', 'Thoughtfully chosen. *Beautifully experienced.*', 'We name every key ingredient and say what it does. Here is the full list, product by product, taken from the Byraluxe product sheets.')),
    S('sheets', 'Product sheets', [T('eyebrow', 'Eyebrow', 'Full product sheets'), H('heading', 'Heading', 'Every ingredient, *and what it does.*'), T('note', 'Hint', 'Drag or scroll. Tap a sheet to enlarge.')]),
    S('free', 'Free from', [T('eyebrow', 'Eyebrow', 'Free from'), H('heading', 'Heading', 'What is *left out.*'),
      R('items', 'Items', [IC('icon', 'Icon', 'i-leaf'), T('title', 'Title'), T('sub', 'Applies to')], freeFrom.map(([icon, title, sub]) => ({ icon, title, sub })), { title_from: 'title' })]),
    S('philosophy', 'Philosophy', [I('image', 'Photo', 'ingredients.webp', '4:5 portrait'), T('eyebrow', 'Eyebrow', 'Philosophy'), H('heading', 'Heading', 'Because every ritual *deserves luxury.*'), A('text', 'Text', 'Rich butters, plant-derived oils, hyaluronic acid, aloe and pearl powder: each chosen for a reason you can read on the product sheet. Luxury here means clarity as much as texture.'), L('button', 'Button', 'Shop the collection', '{shop}')]),
    seo('Ingredients & Philosophy | Byraluxe', 'Every Byraluxe ingredient and what it does: shea, kokum, pearl powder, hyaluronic acid, aloe vera, sugar crystals, magnesium and more.'),
  ],
};

pages.faqs = {
  title: 'FAQs', slug: 'faqs', template: 'page-templates/faqs.php',
  sections: [
    S('hero', 'Page hero', hero('Questions', 'Discover more in our *FAQs.*', 'Straight answers, taken from the product sheets.')),
    S('help', 'Help card', help('help-faq.webp', {})),
    seo('FAQs | Byraluxe', 'Answers about Byraluxe products: ingredients, how to use them and fragrances.'),
  ],
};

pages.contact = {
  title: 'Contact', slug: 'contact', template: 'page-templates/contact.php',
  sections: [
    S('hero', 'Page hero', hero('Contact', 'We would love to *hear from you.*', 'Questions about a product, an order or a ritual? Send a note.')),
    S('form', 'Contact form', [{ name: 'form_id', label: 'Contact Form 7 form ID', type: 'number', default: '{cf7:contact}', instructions: 'Filled in automatically by setup. Edit the form itself under Contact > Contact Forms.' }]),
    S('side', 'Side column', [...help('help-contact.webp', { h: 'Ritual questions?', t: 'The FAQs answer most product questions.', b: 'Read the FAQs', u: '{faqs}' }).map((f) => ({ ...f, name: 'help_' + f.name, label: 'Help card: ' + f.label }))]),
    seo('Contact | Byraluxe', 'Get in touch with Byraluxe.'),
  ],
};

const commerce = (key, title, slug, eyebrow, heading, lead, desc, woo) => ({
  title, slug, template: 'page-templates/commerce.php', woo, content: woo === 'cart' ? '[woocommerce_cart]' : woo === 'checkout' ? '[woocommerce_checkout]' : woo === 'myaccount' ? '[woocommerce_my_account]' : '[woocommerce_order_tracking]',
  sections: [S('hero', 'Page hero', hero(eyebrow, heading, lead)), seo(title + ' | Byraluxe', desc)],
});
pages.cart = commerce('cart', 'Cart', 'cart', 'Your bag', 'Almost *yours.*', 'Review your selection.', 'Review the items in your Byraluxe bag.', 'cart');
pages.checkout = commerce('checkout', 'Checkout', 'checkout', 'Checkout', 'A moment *to finish.*', 'Review your details and place your order.', 'Checkout for your Byraluxe order.', 'checkout');
pages.account = commerce('account', 'My Account', 'my-account', 'My account', 'Your *Byraluxe.*', 'Sign in or create an account to see your orders and saved details.', 'Your Byraluxe account.', 'myaccount');
pages.tracking = commerce('tracking', 'Order Tracking', 'order-tracking', 'Order tracking', 'Where is *my order?*', 'Enter your order number and billing email to see where your order is.', 'Track a Byraluxe order.', null);

// ---- global settings -------------------------------------------------------
const global = {
  sections: [
    S('brand', 'Branding', [
      I('logo_word', 'Wordmark logo', 'logo-word.webp', '1351 x 353 (transparent)'), I('logo_mark', 'Droplet mark', 'logo-mark.webp', '706 x 1138 (transparent)'),
      I('og_image', 'Social share image', 'og.jpg', '1200 x 630', { instructions: 'Used when a page is shared. Suggested 1200 x 630.' }), T('site_name', 'Brand name', 'Byraluxe'),
    ]),
    S('header', 'Header & menus', [T('announce', 'Announcement bar text', 'Discover the art of everyday self-care'), T('mobile_foot', 'Mobile menu footer text', 'The art of everyday self-care'), A('menu_help', 'Menus', 'Navigation is edited under Appearance > Menus (Primary left, Primary right, Mobile, Footer menus).', { rows: 2, readonly: 1 })]),
    S('footer', 'Footer', [
      R('perks', 'Benefit icons row', [IC('icon', 'Icon', 'i-jar'), T('title', 'Title'), T('text', 'Text')], [['i-jar', 'Four essentials', 'One ritual, from scrub to deodorant'], ['i-leaf', 'Fragrance-free where it counts', 'The serum and the deodorant'], ['i-shield', 'Aluminum and paraben free', 'The natural deodorant'], ['i-sheet', 'Ingredients, explained', 'Every product sheet says what and why']].map(([icon, title, text]) => ({ icon, title, text })), { title_from: 'title' }),
      T('col_shop', 'Shop column heading', 'Shop'), T('col_explore', 'Explore column heading', 'Explore'), T('col_care', 'Customer care column heading', 'Customer care'),
      T('news_heading', 'Newsletter heading', 'A little luxury in your inbox.'), A('news_text', 'Newsletter text', 'Discover new arrivals, product stories and moments of inspiration.', { rows: 2 }), T('news_button', 'Newsletter button', 'Join the list'),
      T('copyright', 'Copyright line', '© {year} Byraluxe. All rights reserved.', { instructions: '{year} becomes the current year.' }), T('footer_note', 'Footer note (right side)', ''),
    ]),
    S('contact', 'Contact details', [
      T('phone', 'Phone (as shown)', '720-724-6771'), T('phone_tel', 'Phone (dial link)', '+17207246771'), A('address', 'Mailing address', '18121 E. Hampden Ave, unit C-572\nAurora, CO 80013', { rows: 3 }),
      T('email', 'Email', '', { instructions: 'Not supplied yet. Leave empty to hide it.' }), T('hours', 'Business hours', '', { instructions: 'Not supplied yet. Leave empty to hide it.' }),
    ]),
    S('social', 'Social links', [L('instagram', 'Instagram', '', '', { default: { title: '', url: '', target: '' } }), L('facebook', 'Facebook', '', '', { default: { title: '', url: '', target: '' } })]),
    S('labels', 'Shared labels (bag, search, quick view)', [
      T('bag_title', 'Bag drawer title', 'Your bag'), T('bag_empty_title', 'Empty bag title', 'Your bag is empty'), A('bag_empty_text', 'Empty bag text', 'Four essentials are waiting. Start with the one your skin is asking for.', { rows: 2 }), T('bag_empty_button', 'Empty bag button', 'Shop the collection'),
      T('bag_checkout', 'Checkout button', 'Checkout'), T('bag_view', 'View bag link', 'View full bag'), A('bag_note', 'Bag note', 'Shipping and taxes are calculated at checkout.', { rows: 2 }),
      T('search_placeholder', 'Search placeholder', 'Search products and pages'), T('qv_more', 'Quick view link', 'Full details'), T('add_label', 'Add to bag label', 'Add to bag'), T('choose_label', 'Choose fragrance label', 'Choose fragrance'),
    ]),
    S('e404', '404 page', [I('image', 'Image', 'logo-mark.webp', '706 x 1138'), T('eyebrow', 'Eyebrow', '404'), H('heading', 'Heading', 'This page has *slipped away.*'), T('text', 'Text', 'Let us take you back to the collection.'), L('button', 'Button', 'Shop the collection', '{shop}')]),
  ],
};

// ---- product editorial fields (Products > Edit Product) ---------------------
const productSections = [
  S('card', 'Card & summary', [
    R('tagline', 'Tagline words', [T('word', 'Word')], [], { title_from: 'word', instructions: 'Short words shown with ✦ between them, e.g. Buff, Cleanse, Glow.' }),
    T('badge', 'Badge on the product card', ''), T('size_label', 'Size shown next to the price', '', { instructions: 'e.g. 4 oz' }), T('short_line', 'Short descriptor', '', { instructions: 'Shown when there is no size, and in the bag.' }),
    T('step_number', 'Ritual step number', ''), T('step_verb', 'Ritual step verb', ''),
  ]),
  S('copy', 'Product copy', [A('hook', 'One-line hook', '', { rows: 2 }), A('body', 'Description', '', { rows: 4 }), A('closing', 'Closing line', '', { rows: 2 }), R('free_from', 'Free-from badges', [T('label', 'Label')], [], { title_from: 'label' })]),
  S('benefits', 'Benefits', [itt('benefits', 'Benefits', [])]),
  S('ingredients', 'Key ingredients', [itt('ingredients', 'Ingredients', [])]),
  S('use', 'How to use', [T('use_title', 'Section title', ''), A('use_text', 'Text', '', { rows: 4 })]),
  S('images', 'Editorial images', [
    I('img_life', 'Styled photo', '', '1:1 square', { instructions: 'Second image in the product gallery. The main photo and extra gallery images are set in the standard WooCommerce boxes.' }),
    I('img_flyer', 'Full product sheet', '', '9:13 portrait', { instructions: 'Shown in the lightbox and on the Ingredients page.' }),
    I('img_circle', 'Round thumbnail (home page)', '', '1:1 square'), I('img_note', 'Product note photo', '', '1:1 square'), I('img_ritual', 'Ritual image', '', '4:5 portrait'),
  ]),
];
const lite = (rows) => rows.map(([icon, title, text]) => ({ icon, title, text }));
const prodJson = products.map((p, i) => ({
  slug: p.id, name: p.name, price: p.price, category: p.category, menu_order: i + 1, size: p.size,
  attribute: p.variants ? { name: 'Fragrance', options: p.variants.map((v) => v.label), notes: p.variants.map((v) => v.note) } : null,
  img: p.img.replace('img/', ''), alt: p.alt,
  gallery: [p.life, p.flyer].map((x) => x.replace('img/', '')),
  scf: {
    tagline: p.tagline.map((word) => ({ word })), badge: p.badge, size_label: p.size || '', short_line: p.short, step_number: p.step.n, step_verb: p.step.verb,
    hook: p.hook, body: p.body, closing: p.closing, free_from: p.free.map((label) => ({ label })),
    benefits: lite(p.benefits), ingredients: lite(p.ingredients), use_title: p.useTitle, use_text: p.use,
    img_life: p.life.replace('img/', ''), img_flyer: p.flyer.replace('img/', ''), img_circle: p.circle.replace('img/', ''), img_note: p.noteImg.replace('img/', ''), img_ritual: p.ritualImg.replace('img/', ''),
  },
}));

// ---- alt text for imported media ----------------------------------------------
const alts = {
  'hero-left.webp': 'The Byraluxe Hyaluronic + Aloe Serum bottle on black marble with a golden droplet falling into a pool of liquid gold',
  'hero-right.webp': 'The Byraluxe Crushed Pearl Body Butter jar on a travertine column with a strand of pearls and champagne silk',
  'about-a.webp': 'A woman in a soft white robe smoothing whipped body butter onto her shoulder at a marble vanity beside the open Byraluxe jar',
  'about-b.webp': 'Top-down flat-lay of the four Byraluxe products on cream linen with pampas grass, a pearl shell and white ranunculus',
  'spotlight.webp': 'Byraluxe Crushed Pearl Body Butter on a black marble pedestal with pearls and a pearl shell',
  'pill-pearl.webp': 'Whipped pearl butter', 'pill-sugar.webp': 'Sugar crystals', 'pill-gel.webp': 'Aloe and water droplets',
  'group-dark.webp': 'All four Byraluxe products on black stone with gold reflections', 'story-a.webp': 'Cupped hands holding whipped shea butter dotted with pearls',
  'story-b.webp': 'Close-up of the black and gold Byraluxe label on the Crushed Pearl Body Butter jar with pearls',
  'ingredients.webp': 'Spirulina powder, tapioca starch, kaolin clay and vitamin E capsules on pale marble',
  'account.webp': 'An ivory silk robe on a gold hook beside a sunlit window and white orchids',
  'mosaic-1.webp': 'Open pearl shell with three luminous pearls', 'mosaic-2.webp': 'Polished gold jar lid rim in soft golden light', 'mosaic-3.webp': 'Clear glycerin droplets on glass',
  'mosaic-4.webp': 'White frangipani flower beside sugar crystals', 'mosaic-5.webp': 'Champagne silk with a strand of pearls', 'mosaic-6.webp': 'Lit ivory candle beside rolled spa towels',
  'mosaic-7.webp': 'Blush rose petals in a brushed-gold dish', 'mosaic-8.webp': 'Four gold-rimmed dishes of sugar, pearl powder, aloe gel and shea butter',
  'logo-word.webp': 'Byraluxe', 'logo-mark.webp': '', 'og.jpg': 'Byraluxe luxury body care',
};
for (const p of products) {
  alts[p.img.replace('img/', '')] = p.alt;
  alts[p.life.replace('img/', '')] = `${p.name} styled shot`;
  alts[p.flyer.replace('img/', '')] = `${p.name} product information sheet`;
  alts[p.noteImg.replace('img/', '')] = `${p.name} close-up`;
  alts[p.ritualImg.replace('img/', '')] = `${p.name} lifestyle`;
}

const faqJson = faqIdx.map((f, i) => ({ slug: f.slug, q: f.q, a: f.a, group: f.g, menu_order: i + 1 }));
const imgFiles = readdirSync(join(theme, 'assets/img')).filter((f) => !['fill-texture.webp', 'favicon.png'].includes(f)).sort();

const schema = { version: '1.0.0', pages, global, product: { sections: productSections }, alts, media: imgFiles, icons: ICONS };
out('schema.json', JSON.stringify(schema, null, 1));
out('products.json', JSON.stringify(prodJson, null, 1));
out('faqs.json', JSON.stringify(faqJson, null, 1));
out('icons.php', `<?php\n// Generated by tools/gen.mjs\nreturn ${JSON.stringify(Object.fromEntries(ICONS.map((i) => [i, i.replace('i-', '')])))};\n`.replace(/[{}]/g, (c) => (c === '{' ? '[' : ']')).replace(/":"/g, '" => "').replace(/",/g, '", '));
console.log('schema pages:', Object.keys(pages).join(','), '| products', prodJson.length, '| faqs', faqJson.length, '| media', imgFiles.length);
