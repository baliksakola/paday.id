# PADAY.ID V9 — Catalog & Shopping UX Patch 05

## Scope
Built on top of Frontend Patch 04. No database schema changes and no payment/admin logic changes.

## Changes
- Added category filter buttons (all categories, including uncategorized products).
- Added sort options: default/recommended order, name A–Z, lowest price, highest price.
- Search, category filter, sort and result count work together.
- Product cards expose safe data attributes for client-side filtering/sorting.
- Added keyboard focus states and responsive controls.
- Fixed a visibility issue where CSS `display:flex` on `.prob` could override the browser's default `[hidden]` behavior. Catalog-hidden cards and categories now use explicit `display:none!important`.

## Testing
- PHP syntax lint performed on all PHP files.
- JavaScript syntax checked with Node.js when available.
- ZIP integrity checked.
- No live database or production files modified.

## Notes
- Sorting/filtering happens in the browser for the products already loaded by the existing PHP catalog query.
- For very large catalogs, server-side pagination and query-based filtering should be considered later.
