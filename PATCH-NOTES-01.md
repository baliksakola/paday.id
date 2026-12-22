# PADAY.ID — Patch 01 (Security & Stability)

Basis: Dayang-Fresh-Creative-Showcase-V9-Full source archive and database backup dated 2026-11-13.

## Changes
1. Canonical URL generation now uses https://paday.id rather than the untrusted HTTP Host header.
2. Added baseline HTTP security headers in the shared bootstrap (nosniff, frame protection, referrer policy, permissions policy, and HSTS on HTTPS requests).
3. Digital product uploads now enforce a 50 MiB limit, extension allowlist, MIME validation, random storage names, and a non-public `files/` directory.
4. Download quota is reserved with one conditional SQL UPDATE to prevent concurrent requests from exceeding the allowed count.
5. Coupon usage increment and order insertion now run in one database transaction; failed order creation rolls back coupon usage.
6. Root `.htaccess` blocks common environment/config/backup/archive file extensions.
7. Upload directory blocks script execution extensions and CGI execution.

## Validation
- PHP syntax check: 29 PHP files, 0 syntax errors.

## Deployment notes
- This patch has not been deployed to production.
- Test on a staging copy first, especially digital file upload MIME compatibility on the Hostinger PHP environment.
- Existing database schema is unchanged; no SQL migration is required for this patch.
- Do not overwrite the live site before creating a fresh file + database backup.
