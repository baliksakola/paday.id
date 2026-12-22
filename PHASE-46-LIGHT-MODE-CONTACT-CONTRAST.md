# Phase 46 – Light Mode Contact Contrast Fix

## Problem
The homepage contact panel used white text and white secondary-button styling on a pale panel in light mode. This caused insufficient contrast for the heading, supporting copy, and secondary action.

## Changes
- Added `assets/css/paday-light-contact-fix.css` scoped to `html[data-theme="light"]` and the homepage contact section.
- Changed the panel to white with a subtle cool-gray border and restrained shadow.
- Changed the primary heading to dark ink and its emphasized phrase to the site's blue accent.
- Darkened supporting copy and the kicker for readability.
- Changed the secondary action to a blue outlined button.
- Changed the primary WhatsApp action to a solid blue button with white text.
- Left dark mode and other pages unchanged.
- Loaded the stylesheet after the existing homepage and phase styles so the scoped overrides take precedence.

## Validation
- PHP syntax check: `layout.php`.
- Static CSS checks: balanced braces and light-mode scoping.
- This source change has not been deployed to hosting or browser-tested against the live site. Verify desktop and mobile in both light and dark modes before production deployment.

## Deployment
Upload the new stylesheet and updated `layout.php`. Keep all existing environment configuration, uploads, files, and database content. No database migration is required.
