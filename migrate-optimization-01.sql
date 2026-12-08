-- PADAY.ID V9 — Database Optimization Migration 01
-- Safe, additive, idempotent: creates indexes only when they do not exist.
-- Run manually in phpMyAdmin against the PADAY.ID database after a fresh backup.
-- This migration does NOT delete, update, or rewrite existing business data.

SET @db_name := DATABASE();

-- Product catalogue: supports category + visibility filters and display ordering.
SET @sql := IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS
   WHERE TABLE_SCHEMA=@db_name AND TABLE_NAME='products'
     AND INDEX_NAME='idx_products_category_visible_sort') = 0,
  'ALTER TABLE `products` ADD INDEX `idx_products_category_visible_sort` (`category_id`, `visible`, `sort`, `id`)',
  'SELECT ''idx_products_category_visible_sort already exists'' AS migration_status'
);
PREPARE paday_stmt FROM @sql; EXECUTE paday_stmt; DEALLOCATE PREPARE paday_stmt;

-- Orders: dashboard filters and monthly revenue summaries.
SET @sql := IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS
   WHERE TABLE_SCHEMA=@db_name AND TABLE_NAME='orders'
     AND INDEX_NAME='idx_orders_status_created') = 0,
  'ALTER TABLE `orders` ADD INDEX `idx_orders_status_created` (`status`, `created_at`)',
  'SELECT ''idx_orders_status_created already exists'' AS migration_status'
);
PREPARE paday_stmt FROM @sql; EXECUTE paday_stmt; DEALLOCATE PREPARE paday_stmt;

SET @sql := IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS
   WHERE TABLE_SCHEMA=@db_name AND TABLE_NAME='orders'
     AND INDEX_NAME='idx_orders_status_paid_at') = 0,
  'ALTER TABLE `orders` ADD INDEX `idx_orders_status_paid_at` (`status`, `paid_at`)',
  'SELECT ''idx_orders_status_paid_at already exists'' AS migration_status'
);
PREPARE paday_stmt FROM @sql; EXECUTE paday_stmt; DEALLOCATE PREPARE paday_stmt;

-- Blog: published public listing excludes soft-deleted posts.
SET @sql := IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS
   WHERE TABLE_SCHEMA=@db_name AND TABLE_NAME='posts'
     AND INDEX_NAME='idx_posts_public_listing') = 0,
  'ALTER TABLE `posts` ADD INDEX `idx_posts_public_listing` (`published`, `deleted_at`, `created_at`, `id`)',
  'SELECT ''idx_posts_public_listing already exists'' AS migration_status'
);
PREPARE paday_stmt FROM @sql; EXECUTE paday_stmt; DEALLOCATE PREPARE paday_stmt;

-- Admin activity: stable newest-first listing.
SET @sql := IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS
   WHERE TABLE_SCHEMA=@db_name AND TABLE_NAME='admin_logs'
     AND INDEX_NAME='idx_admin_logs_created_id') = 0,
  'ALTER TABLE `admin_logs` ADD INDEX `idx_admin_logs_created_id` (`created_at`, `id`)',
  'SELECT ''idx_admin_logs_created_id already exists'' AS migration_status'
);
PREPARE paday_stmt FROM @sql; EXECUTE paday_stmt; DEALLOCATE PREPARE paday_stmt;
