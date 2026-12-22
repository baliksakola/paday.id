# PADAY.ID V9 — Database Audit 01

Basis:
- Original source archive: Dayang-Fresh-Creative-Showcase-V9-Full
- Database backup: 2026-11-13
- Application baseline: Security Patch 02

## Findings from the supplied database backup

- `categories`: 3 records.
- `products`: 3 records.
- `orders`: 0 records.
- `faqs`: 5 records; two duplicated question/answer pairs are present (IDs 1/4 and 2/5).
- `posts`: 1 record; it has a non-NULL `deleted_at`, so it is in the soft-deleted/trash state rather than a public article.
- `testimonials`: 0 records.
- `links`: 3 records.
- `admin_logs`: 1 record.
- `admins`: 1 administrator record.

No data was deleted or edited in this patch. Duplicate FAQ rows and the trashed post are intentionally retained pending owner confirmation.

## Index observations

The existing schema already has useful keys for:
- unique product/order identifiers,
- order status, creation date and IP rate-limit lookup,
- product image lookup by product_id,
- visits and clicks grouped by day,
- login attempts by IP and timestamp,
- published posts by published/created_at.

The supplied database schema lacks composite indexes that align more closely with several current application queries. The accompanying `migrate-optimization-01.sql` adds five additive indexes:
1. `products(category_id, visible, sort, id)`
2. `orders(status, created_at)`
3. `orders(status, paid_at)`
4. `posts(published, deleted_at, created_at, id)`
5. `admin_logs(created_at, id)`

The migration is idempotent by checking INFORMATION_SCHEMA before each ALTER TABLE. It does not delete, rewrite, or normalize existing records.

## Important limitations

- The backup contains no order history, so payment/order lifecycle behavior cannot be validated against real historical records.
- An index can improve query plans on larger tables, but the current supplied dataset is small. Benchmark with production-like data before claiming measurable speed gains.
- No foreign keys are added. Existing admin deletion and product cleanup workflows should be reviewed before introducing referential constraints.
- Duplicate FAQ rows should be reviewed in the CMS and deleted manually only after confirmation.
- The trashed article should remain in trash unless the owner explicitly approves permanent deletion.
- No live production database was accessed or changed.
