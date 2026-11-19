// Generates the field inventory markdown from schema.json.   node clients/byraluxe/wp-theme/tools/docs.mjs
import { readFileSync, writeFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import { join, dirname } from 'node:path';

const here = dirname(fileURLToPath(import.meta.url));
const theme = join(here, '..', 'byraluxe');
const s = JSON.parse(readFileSync(join(theme, 'inc/data/schema.json'), 'utf8'));
const where = { text: 'Text', textarea: 'Paragraph', image: 'Image', link: 'Button / link (label, URL, new tab)', select: 'Icon picker', repeater: 'Repeating list (add, remove, drag to reorder)', relationship: 'Ordered product / FAQ picker', post_object: 'Single product picker', number: 'Number' };
const rows = [];
const dump = (title, edit, sections, flat) => {
  rows.push(`\n## ${title}\n\n**Edit at:** ${edit}\n`);
  for (const sec of sections) {
    rows.push(`\n### Tab: ${sec.label}\n\n| Field | Type | Shows as |\n|---|---|---|`);
    for (const f of sec.fields) {
      const sub = f.type === 'repeater' ? ` (rows have: ${f.sub.map((x) => x.label).join(', ')})` : '';
      rows.push(`| ${f.label} | ${where[f.type] || f.type} | ${(f.instructions || '').replace(/\|/g, '/').replace(/\n/g, ' ')}${sub} |`);
    }
  }
};
const pageEdit = { home: 'Pages > Home', shop: 'Pages > Shop', story: 'Pages > Our Story', ingredients: 'Pages > Ingredients & Philosophy', faqs: 'Pages > FAQs', contact: 'Pages > Contact', cart: 'Pages > Cart', checkout: 'Pages > Checkout', account: 'Pages > My Account', tracking: 'Pages > Order Tracking' };
for (const [k, p] of Object.entries(s.pages)) dump(`${p.title} page`, `${pageEdit[k]} > Edit (the Byraluxe tabs sit under the title)`, p.sections);
dump('Shared content (every page)', 'Byraluxe Settings (admin menu)', s.global.sections);
dump('Product content', 'Products > Edit Product > "Byraluxe: product page content" box. Price, stock, variations, categories, name, slug and the main photo/gallery stay in the normal WooCommerce boxes.', s.product.sections);
rows.push('\n## FAQs\n\n**Edit at:** FAQs (admin menu). Title = question, "Answer" box = answer, FAQ group = which heading it sits under, Order = position. The Home page FAQ list and the FAQs page read from here.\n');
rows.push('\n## Navigation\n\n**Edit at:** Appearance > Menus. Locations: Primary left, Primary right, Mobile menu, Footer: Shop, Footer: Explore, Footer: Customer care.\n');
writeFileSync(join(theme, 'FIELD-INVENTORY.md'), '# Byraluxe field inventory\n\nEvery client-facing heading, text, image, gallery and button, where to edit it, and its field type. Generated from the field definitions in `inc/data/schema.json`.\n' + rows.join('\n') + '\n');
console.log('field inventory written');
