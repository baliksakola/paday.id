# Phase 50 — Services & Portfolio Creative Redesign

## Scope
- Redesigned `layanan.php` as an editorial service discovery page.
- Retained the existing categories, visible products, product image lookup, `product_card()` renderer, product IDs, detail URLs, pricing, demo/preview links, and WhatsApp contact flow.
- Redesigned `portfolio.php` using the existing `links` table and admin-managed project records.
- Retained external project URLs and existing project image paths; added safe `noopener noreferrer` behavior.
- Added a dedicated stylesheet, loaded only when the active public page is `layanan` or `portfolio`.
- No database schema, checkout, payment, or admin data model changes.

## Design direction
- Creative digital studio identity with personal, creator-led tone.
- Charcoal, warm paper, orange, and lime palette.
- Editorial typography, project grid, category navigation, process section, and WhatsApp CTAs.
- Responsive layouts and reduced-motion support.

## Validation
- PHP syntax lint for all PHP files.
- JavaScript syntax check for project JS files where Node.js is available.
- ZIP integrity check.
- Runtime database/browser/checkout tests require deployment credentials and were not performed in this environment.

## Deployment
1. Back up the deployed source, database, `uploads/`, and `files/`.
2. Copy the package contents into the existing repository working tree; do not nest the extracted project folder.
3. Review changed files and ensure `.env` and credentials are not committed.
4. Commit and push to a staging branch first.
5. Verify services, product details, portfolio links/images, admin-managed content, mobile layout, and WhatsApp links.
