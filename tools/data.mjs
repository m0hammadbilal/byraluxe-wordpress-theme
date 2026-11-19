// Single source of product facts. Everything here comes from the four client flyers,
// except `price` which is an UNCONFIRMED demo value (see requirements.json > missing_facts).
export const SITE = {
  name: 'Byraluxe',
  year: new Date().getFullYear(),
  currency: 'USD',
  ogImage: 'img/og.jpg',
};

export const products = [
  {
    id: 'sugar-scrub',
    name: 'Sugar Scrub',
    short: 'Whipped sugar scrub',
    tagline: ['Buff', 'Cleanse', 'Glow'],
    price: 28,
    size: '10 oz / 283 g',
    category: 'body',
    img: 'img/sugar-scrub.webp',
    life: 'img/scrub-life.webp',
    flyer: 'img/flyer-sugar-scrub.webp',
    icon: 'i-exfoliate',
    step: { n: '01', verb: 'Exfoliate' },
    badge: 'Whipped',
    alt: 'Byraluxe Sugar Scrub jar with black and gold label beside a white flower and sugar crystals',
    lead: 'A luxurious whipped sugar scrub that gently exfoliates, cleanses and nourishes, for skin that feels smooth, polished and beautifully refreshed.',
    ritual: 'Gentle exfoliation, a creamy lather and a soft finish, in one whipped scrub.',
    benefits: [
      ['i-sparkles', 'Gently exfoliates', 'Sugar crystals help buff away dead surface skin cells, leaving skin feeling smoother and softer.'],
      ['i-bubbles', 'Cleanses while exfoliating', 'The whipped soap base creates a creamy lather that helps wash away dirt, excess oil and everyday buildup.'],
      ['i-drop', 'Leaves skin feeling soft', 'Glycerin and other moisturizing ingredients help reduce the dry, stripped feeling associated with some cleansers.'],
      ['i-sun', 'Helps improve the look of dull skin', 'Removing dead surface cells can reveal skin that looks fresher, smoother and more radiant.'],
      ['i-leaf', 'Smooths rough areas', 'Great for areas prone to roughness, such as elbows, knees, legs, hands and feet.'],
      ['i-swirl', 'Luxurious whipped texture', 'The fluffy, creamy texture turns an everyday shower into a more indulgent self-care experience.'],
    ],
    ingredients: [
      ['i-sugar', 'Sugar crystals', 'Natural exfoliant that gently removes dull, dead skin cells.'],
      ['i-swirl', 'Whipped soap base', 'Creates a rich, creamy lather to cleanse and nourish while you scrub.'],
      ['i-sunmoon', 'Vitamin E', 'Helps condition and protect skin for a soft, healthy feel.'],
      ['i-drop', 'Glycerin', 'A humectant that helps skin retain moisture.'],
      ['i-leaf', 'Plant-derived ingredients', 'Carefully chosen to support smooth, soft, healthy skin.'],
    ],
    use: 'Combines the experience of a body scrub and a foaming cleanser in one. Exfoliation creates a smoother surface before applying body butter, lotion or body oil.',
    useTitle: 'From the product sheet',
    free: [],
  },
  {
    id: 'crushed-pearl-body-butter',
    name: 'Crushed Pearl Body Butter',
    short: 'Whipped body butter',
    tagline: ['Nourish', 'Soften', 'Illuminate'],
    price: 32,
    size: null,
    category: 'body',
    img: 'img/body-butter.webp',
    life: 'img/ritual-hands.webp',
    flyer: 'img/flyer-body-butter.webp',
    icon: 'i-pearl',
    step: { n: '03', verb: 'Nourish' },
    badge: 'Pearl powder',
    alt: 'Byraluxe Crushed Pearl Body Butter jar with gold lid on champagne silk with two pearls',
    lead: 'A rich, luxurious blend of butters, oils and pearl powder for deeply conditioned, radiant-looking skin.',
    ritual: 'Premium intensive moisturizer with a rich, non-greasy finish.',
    benefits: [
      ['i-leaf', 'Nourish', 'Shea, kokum, cupuaçu, safflower and green coffee create the rich emollient base that nourishes and supports the skin’s natural moisture barrier.'],
      ['i-drop', 'Soften', 'The high butter content helps soften rough, dry-feeling skin, while arrowroot helps keep the finish from feeling excessively greasy.'],
      ['i-sun', 'Illuminate', 'Mineral-rich pearl powder helps promote a luminous appearance, for skin that looks radiant, refined and beautifully illuminated.'],
      ['i-swirl', 'Rich, non-greasy finish', 'A soft, smooth, silky feel.'],
      ['i-sparkles', 'Premium intensive moisturizer', 'For dry, dull-looking skin.'],
      ['i-hands', 'Daily luxury self-care', 'For healthy-looking skin.'],
    ],
    ingredients: [
      ['i-nut', 'Shea butter', 'Part of the rich emollient base that nourishes the skin.'],
      ['i-nut', 'Kokum butter', 'Part of the rich emollient base that supports the skin’s natural moisture barrier.'],
      ['i-nut', 'Cupuaçu butter', 'Part of the rich emollient base.'],
      ['i-flower', 'Safflower oil', 'Part of the rich emollient base.'],
      ['i-bean', 'Green coffee', 'Part of the rich emollient base.'],
      ['i-feather', 'Arrowroot', 'Helps keep the finish from feeling excessively greasy.'],
      ['i-pearl', 'Crushed pearl powder', 'Mineral-rich; helps promote a luminous appearance.'],
    ],
    use: 'Whipped into a rich body butter for daily use on dry, dull-looking skin. Pair it after the scrub for a full ritual.',
    useTitle: 'From the product sheet',
    free: [],
  },
  {
    id: 'hyaluronic-aloe-serum',
    name: 'Hyaluronic + Aloe Serum',
    short: 'Lightweight hydrating serum',
    tagline: ['Hydrate', 'Plump', 'Soothe', 'Protect'],
    price: 34,
    size: '30 ml / 1 fl oz',
    category: 'skin',
    img: 'img/serum.webp',
    life: 'img/serum-life.webp',
    flyer: 'img/flyer-serum.webp',
    icon: 'i-dropper',
    step: { n: '02', verb: 'Hydrate' },
    badge: 'Fragrance-free',
    alt: 'Byraluxe Hyaluronic + Aloe Serum dropper bottle with aloe leaf slices and water droplets',
    lead: 'A lightweight, fast-absorbing serum powered by hyaluronic acid, aloe vera and humectants to deeply hydrate, soothe and support softer, smoother-looking skin every day.',
    ritual: 'Lightweight daily hydration, without the heaviness of a cream.',
    benefits: [
      ['i-drop', 'Deep hydration', 'Hyaluronic acid attracts and retains water at the skin’s surface, helping dehydrated skin feel more moisturized.'],
      ['i-sparkle', 'Plumper-looking skin', 'Increased hydration can temporarily make skin appear smoother, fuller and more supple.'],
      ['i-aloe', 'Soothes & comforts', 'Aloe vera provides a cooling, soothing feel, especially for dry or stressed-feeling skin.'],
      ['i-shield', 'Supports the moisture barrier', 'Glycerin and other humectants help maintain moisture and reduce the dry, tight feeling associated with dehydration.'],
      ['i-wave', 'Softens skin texture', 'Regular hydration leaves skin feeling softer, smoother and more comfortable.'],
      ['i-sparkles', 'Improves the appearance of fine lines', 'Hydrating and plumping the skin can help fine lines caused or accentuated by dryness appear less noticeable.'],
    ],
    ingredients: [
      ['i-drop', 'Hyaluronic acid', 'Attracts and retains moisture.'],
      ['i-aloe', 'Aloe vera', 'Soothes and comforts skin.'],
      ['i-wave', 'Glycerin and humectants', 'Help maintain moisture and support the moisture barrier.'],
    ],
    use: 'Apply to slightly damp skin and follow with moisturizer to help seal in hydration. Use before moisturizer, sunscreen or makeup, morning and evening.',
    useTitle: 'How to use',
    free: ['Fragrance-free'],
  },
  {
    id: 'natural-deodorant',
    name: 'Natural Deodorant',
    short: 'Clean, effective deodorant stick',
    tagline: ['Clean', 'Effective', 'Skin-loving'],
    price: 16,
    size: '2.65 oz / 75 g',
    category: 'underarm',
    img: 'img/deodorant.webp',
    life: 'img/deodorant-life.webp',
    flyer: 'img/flyer-deodorant.webp',
    icon: 'i-stick',
    step: { n: '04', verb: 'Refresh' },
    badge: 'Aluminum free',
    alt: 'Byraluxe Natural Deodorant stick with sunflower, shea nut and green leaves',
    lead: 'Clean, natural freshness from a luxurious deodorant crafted to nourish and protect delicate underarm skin, so you can stay confident, naturally.',
    ritual: 'Effortless freshness. Confidently natural.',
    benefits: [
      ['i-shield', 'Effective odor control', 'Magnesium oil and sodium bicarbonate work together to neutralize odor and keep you feeling fresh all day.'],
      ['i-drop', 'Nourishes & softens skin', 'Shea butter, sunflower seed oil and vitamin E moisturize and help keep delicate underarm skin soft, smooth and healthy.'],
      ['i-feather', 'Absorbs moisture naturally', 'Tapioca starch and kaolin clay help absorb moisture for a clean, dry and comfortable feel.'],
      ['i-sparkles', 'Antioxidant care', 'Spirulina extract delivers antioxidant-rich benefits to support and protect the skin.'],
      ['i-hex', 'Smooth glide formula', 'Beeswax creates a silky, easy application and helps maintain the perfect texture and consistency.'],
      ['i-leaf', 'Clean & skin-loving ingredients', 'Thoughtfully chosen, natural ingredients you can feel good about, every day.'],
    ],
    ingredients: [
      ['i-nut', 'Shea butter', 'Deeply nourishes and helps maintain soft, healthy skin.'],
      ['i-flower', 'Sunflower seed oil', 'Lightweight moisture that helps soothe and protect.'],
      ['i-feather', 'Tapioca starch', 'Naturally absorbs moisture for a fresh, clean feel.'],
      ['i-lotus', 'Kaolin clay', 'Helps absorb wetness while allowing skin to breathe.'],
      ['i-leaf', 'Spirulina extract', 'Rich in antioxidants to help support healthy-looking skin.'],
      ['i-sunmoon', 'Vitamin E', 'Helps nourish and protect for healthier, more resilient skin.'],
    ],
    use: 'A smooth glide stick for everyday freshness, made with magnesium oil, sodium bicarbonate, shea butter, sunflower seed oil, vitamin E, tapioca starch, kaolin clay, spirulina extract and beeswax.',
    useTitle: 'From the product sheet',
    free: ['Aluminum free', 'Paraben free', 'Fragrance free', 'Cruelty free'],
  },
];

// ---- Client-provided content (2026-11-12): real prices, sizes, fragrances and product copy ----
const FRAGS = [
  { id: 'safarious', label: 'Safarious', note: 'Male fragrance' },
  { id: 'ifadara', label: 'Ifadara', note: 'Female fragrance' },
];
const CLIENT = {
  'sugar-scrub': {
    price: 12, size: '4 oz', short: 'Whipped sugar scrub', variants: FRAGS,
    hook: 'Dull skin? Time to buff away the buildup.',
    body: 'Meet Byraluxe Sugar Scrub, your self-care essential for smoother, softer, refreshed-looking skin.',
    closing: 'Buff. Cleanse. Glow.',
    circle: 'img/circle-sugar-scrub.webp', life: 'img/pdp-sugar-scrub.webp', noteImg: 'img/note-sugar-scrub.webp', ritualImg: 'img/scrub-life.webp',
  },
  'crushed-pearl-body-butter': {
    price: 30, size: '8 oz', short: 'Whipped body butter', variants: FRAGS,
    hook: 'Dry skin? Wrap it in a little luxury.',
    body: 'Meet Byraluxe Crushed Pearl Body Butter, a rich, nourishing moisturizer that helps soften rough-feeling skin and leave it feeling smooth, silky, and beautifully radiant.',
    closing: 'Your daily reminder to slow down, nourish your skin, and indulge a little. Nourish. Soften. Illuminate.',
    circle: 'img/circle-body-butter.webp', life: 'img/pdp-body-butter.webp', noteImg: 'img/note-body-butter.webp', ritualImg: 'img/ritual-hands.webp',
  },
  'hyaluronic-aloe-serum': {
    price: 25, size: '2 oz', short: 'Hyaluronic acid and aloe facial serum',
    hook: 'Your skin is thirsty. Give it a hydration boost.',
    body: 'Meet Byraluxe Hyaluronic + Aloe Serum, a lightweight daily essential that helps hydrate, plump, and soothe your skin for a softer, smoother, dewy-looking glow.',
    closing: 'A few drops. A fresh glow. A little extra love for your skin.',
    circle: 'img/circle-serum.webp', life: 'img/pdp-serum.webp', noteImg: 'img/note-serum.webp', ritualImg: 'img/serum-life.webp',
  },
  'natural-deodorant': {
    price: 12, size: '2 oz', short: 'Natural deodorant tube',
    hook: 'Freshness that feels good on your skin.',
    body: 'Meet Byraluxe Natural Deodorant, made for your everyday routine with odor control and skin-loving ingredients to help keep you feeling fresh and confident.',
    closing: 'A little care goes a long way. Stay fresh, naturally.',
    circle: 'img/circle-deodorant.webp', life: 'img/pdp-deodorant.webp', noteImg: 'img/note-deodorant.webp', ritualImg: 'img/deodorant-life.webp',
  },
};
for (const p of products) {
  Object.assign(p, CLIENT[p.id]);
  p.lead = `${p.hook} ${p.body}`;
}

export const byId = Object.fromEntries(products.map((p) => [p.id, p]));

export const freeFrom = [
  ['i-noalu', 'Aluminum free', 'Natural Deodorant'],
  ['i-shield', 'Paraben free', 'Natural Deodorant'],
  ['i-leaf', 'Fragrance free', 'Serum and Deodorant'],
  ['i-rabbit', 'Cruelty free', 'Natural Deodorant'],
];

export const faqs = [
  { g: 'The products', q: 'What is in the Crushed Pearl Body Butter?', a: 'A rich blend of butters, oils and pearl powder. Shea, kokum, cupuaçu, safflower and green coffee form the emollient base, arrowroot helps keep the finish from feeling excessively greasy, and crushed pearl powder lends a luminous look.' },
  { g: 'The products', q: 'Will the body butter feel greasy?', a: 'It is rich, but it is made with a non-greasy finish in mind: arrowroot helps keep the feel from being excessively greasy, so skin feels soft, smooth and silky.' },
  { g: 'The products', q: 'Which fragrances are available?', a: 'The Crushed Pearl Body Butter and the Sugar Scrub each come in two fragrances: Safarious (a male fragrance) and Ifadara (a female fragrance). The Hyaluronic + Aloe Serum and the Natural Deodorant are fragrance-free.' },
  { g: 'The products', q: 'Is the serum fragrance-free?', a: 'Yes. The Hyaluronic + Aloe Serum is a simple, fragrance-free formula, free of added fragrance.' },
  { g: 'The products', q: 'When do I use the serum?', a: 'Morning and evening. Apply it to slightly damp skin and follow with moisturizer to help seal in hydration. It works before moisturizer, sunscreen or makeup.' },
  { g: 'The products', q: 'Does the Natural Deodorant contain aluminum?', a: 'No. It is aluminum free, paraben free, fragrance free and cruelty free.' },
  { g: 'The products', q: 'How does the deodorant work?', a: 'Magnesium oil and sodium bicarbonate work together to neutralize odor, while tapioca starch and kaolin clay help absorb moisture for a clean, dry feel.' },
  { g: 'The products', q: 'What does the Sugar Scrub do?', a: 'It gently exfoliates and cleanses in one step. Sugar crystals buff away dead surface skin cells and a whipped soap base creates a creamy lather. It is great for rough areas such as elbows, knees, legs, hands and feet.' },
  { g: 'The products', q: 'What should I use after the scrub?', a: 'Exfoliation creates a smoother surface before applying body butter, lotion or body oil, so the Crushed Pearl Body Butter is a natural next step.' },
  { g: 'This preview', q: 'Can I place an order now?', a: 'Not yet. This preview shows the full shopping experience. Payments, shipping and store policies will be connected before launch, so nothing is charged and no order is sent from this site today.' },
];

export const ritual = [
  { p: 'sugar-scrub', verb: 'Exfoliate', n: '01', line: 'Buff away dull surface skin and cleanse in one whipped step.' },
  { p: 'hyaluronic-aloe-serum', verb: 'Hydrate', n: '02', line: 'Lightweight hyaluronic hydration, morning and evening.' },
  { p: 'crushed-pearl-body-butter', verb: 'Nourish', n: '03', line: 'Rich butters and pearl powder for a soft, luminous finish.' },
  { p: 'natural-deodorant', verb: 'Refresh', n: '04', line: 'Clean, aluminum-free freshness that nourishes delicate skin.' },
];

export const nav = [
  ['Shop', 'shop.html'],
  ['Our Story', 'our-story.html'],
  ['Ingredients', 'ingredients.html'],
  ['Contact', 'contact.html'],
];
