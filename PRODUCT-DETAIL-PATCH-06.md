# PADAY.ID V9 — Product Detail Patch 06

Base: PADAY.ID V9 Catalog Patch 05.

## Changes
- Reworked `produk.php` into a clearer product detail layout.
- Added breadcrumb navigation.
- Improved product identity, category and badge presentation.
- Grouped price, format, and primary purchase actions in a purchase panel.
- Kept the existing order flow at `pesan.php?id=...`.
- WhatsApp inquiry now includes the product name and canonical product URL, and is shown only when a WhatsApp number is configured.
- Added native share support with clipboard-copy fallback.
- Improved gallery image loading and thumbnail accessibility.
- Improved related-product cards with thumbnail, description, and price.
- Fixed related-product selection for products with NULL category IDs.
- Added responsive, scoped product-detail styles.
- Preserved existing database schema and admin CMS.

## Validation
- 29 PHP files passed `php -l`.
- Inline JavaScript in `produk.php` passed `node --check`.
- ZIP integrity checked after packaging.

## Not yet verified
- Live browser rendering on Hostinger.
- Real payment flow and order submission.
- WhatsApp deep-link behavior across mobile devices.
- Share API and clipboard behavior in browsers with differing permissions.
- Gallery and related product behavior against production records.

## Deployment
- Back up current files and database first.
- Test on staging before production deployment.
- This patch contains the complete source based on Patch 05.
- No SQL migration is required.
- Do not import `schema.sql` or overwrite the live database.
