# Update Card page content follow-up

The source inventory is the install.sql page and page_details schema, the page controller and the existing storefront branch. This follow-up has not queried the production database. Live custom pages beyond this inventory remain unverified.

## Page coverage

| Route | Content and presentation | Editing source |
| --- | --- | --- |
| / | Hero, category navigation, card rail, games, offers, help links | Pages, Manage Content, products and campaigns |
| /services | Category directory and linked order/support guidance | Pages and uc_catalog / uc_help |
| /offers | Eligible packages, deadline, inactive state and support links | Campaigns and uc_help |
| /about | Brand introduction, original Update Card illustration and help cards | Page content and uc_help |
| /how-to-order | Ordering steps, pre-order checklist, retail illustration and related links | Page content and uc_help |
| /faq | Region, order tracking, offers, wholesale, support and service questions with illustration | Page content and uc_help |
| /contact | WhatsApp, phone, contact form, contact image and support links | Page content, contact and uc_help |
| /cards, /top-ups | Existing product-driven listings and detail links | Catalog |
| /blog and article routes | Existing database articles | Blog manager |
| /developer | Existing executable API documentation | Existing developer component |
| /buy | Product-driven account listings with empty state | Account listings |
| /privacy-and-policy, /terms-and-conditions, /cookie-policy | Existing documents retained for owner policy review | Page editor |

## Content management

The new uc_help section has editable Arabic and English fields under Manage Content for both storefront themes. It links to the order guide, FAQ and contact page. Its position is managed with Insert Section and the page editor arrows.

Page illustrations are in editable page HTML and original copies are under assets/brand/update-card. The contact and about components receive uploaded-image references so they can be changed in Manage Content.

This extends the existing pre-publication storefront migration. Deploying the branch will back up the database before it changes the page and content records. Do not manually re-run the seeder after an editor has customized those records, because it intentionally writes the prepared page content and menus.

## Validation

PHP syntax parsing, Blade section reference checks, referenced image existence, and git diff whitespace checks are used for this follow-up. Browser and live MySQL verification are pending. The earlier 96-case browser run covers the preceding commit, not these additional content changes.
