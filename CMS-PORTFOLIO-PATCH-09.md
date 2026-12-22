# PADAY.ID V9 — CMS & Portfolio Patch 09

Base: PADAY.ID V9 Media Library Patch 08.

## Updated
- `adm/pages.php`
- `assets/css/admin.css`

## Portfolio management
- Reorganized existing portfolio links into visual cards.
- Displays cover image, title, URL, and display order.
- Search by project title or URL.
- Provides direct links to open projects.
- Keeps existing edit, add, image upload, and delete forms.
- Existing image optimization and validation handlers are retained.

## Blog management
- Summary counts for all posts, published posts, and drafts.
- Search by title and excerpt.
- Filter by published/draft status.
- Sort by newest, oldest, or title.
- Displays cover image, slug, excerpt, and status.
- Direct public preview link for published articles.
- Existing edit, toggle publication, and move-to-trash actions are retained.

## Blog editor
- Improved title and slug editing.
- Automatic slug generation from title until the user edits the slug manually.
- Live slug URL preview.
- Title and excerpt character counters.
- Live word count for article body.
- Writing guidance for paragraph, subheading, and list formatting.
- Clear publication control for draft or published state.
- Existing revision history, image upload, and save handlers remain in use.

## Database
- No schema changes.
- No SQL migration required.
- No new columns, tables, or destructive data operations.

## SEO scope / limitation
- This patch improves slug and excerpt handling but does not add independent SEO title, meta description, Open Graph, or structured-data fields. Those require a coordinated schema, save-handler, and public-page rendering change and should be handled in a separate migration-backed phase.

## Validation
- PHP syntax checks across the package.
- JavaScript syntax checks for the new inline editor/list scripts.
- ZIP integrity check after packaging.
- No live production browser or Hostinger test performed.

## Deployment
1. Back up website files and database.
2. Test on staging first.
3. Upload `adm/pages.php` and `assets/css/admin.css`.
4. No SQL import required.
5. Verify portfolio add/edit/delete and blog draft/publish/edit/search functions.
