-- Zen Modern V8.4 - recommended sidebox layout
-- Activate Zen Modern and open Tools > Layout Boxes Controller first.
-- Back up your database before running this optional SQL patch.
-- Run via Tools > Install SQL Patches (handles database prefixes).
-- For phpMyAdmin, replace layout_boxes with your actual prefixed table name.
-- Only registered Zen Modern sideboxes listed below are updated.
-- Running again resets their settings to the demo defaults.
-- No rows are inserted or deleted; other templates and unlisted boxes are untouched.
-- Requires the existing layout_boxes columns used below.

UPDATE layout_boxes SET layout_box_status = 1, layout_box_location = 0, layout_box_sort_order = 160, layout_box_sort_order_single = 1, layout_box_status_single = 127 WHERE layout_template = 'zen_modern' AND layout_box_name = 'banner_box.php';
UPDATE layout_boxes SET layout_box_status = 1, layout_box_location = 1, layout_box_sort_order = 300, layout_box_sort_order_single = 1, layout_box_status_single = 15 WHERE layout_template = 'zen_modern' AND layout_box_name = 'banner_box2.php';
UPDATE layout_boxes SET layout_box_status = 1, layout_box_location = 1, layout_box_sort_order = 260, layout_box_sort_order_single = 0, layout_box_status_single = 0 WHERE layout_template = 'zen_modern' AND layout_box_name = 'banner_box_all.php';
UPDATE layout_boxes SET layout_box_status = 1, layout_box_location = 1, layout_box_sort_order = 340, layout_box_sort_order_single = 70, layout_box_status_single = 1 WHERE layout_template = 'zen_modern' AND layout_box_name = 'best_sellers.php';
UPDATE layout_boxes SET layout_box_status = 1, layout_box_location = 0, layout_box_sort_order = 20, layout_box_sort_order_single = 10, layout_box_status_single = 1 WHERE layout_template = 'zen_modern' AND layout_box_name = 'categories.php';
UPDATE layout_boxes SET layout_box_status = 1, layout_box_location = 1, layout_box_sort_order = 480, layout_box_sort_order_single = 60, layout_box_status_single = 0 WHERE layout_template = 'zen_modern' AND layout_box_name = 'currencies.php';
UPDATE layout_boxes SET layout_box_status = 1, layout_box_location = 0, layout_box_sort_order = 0, layout_box_sort_order_single = 0, layout_box_status_single = 0 WHERE layout_template = 'zen_modern' AND layout_box_name = 'document_categories.php';
UPDATE layout_boxes SET layout_box_status = 1, layout_box_location = 1, layout_box_sort_order = 180, layout_box_sort_order_single = 2, layout_box_status_single = 1 WHERE layout_template = 'zen_modern' AND layout_box_name = 'ezpages.php';
UPDATE layout_boxes SET layout_box_status = 1, layout_box_location = 0, layout_box_sort_order = 100, layout_box_sort_order_single = 0, layout_box_status_single = 0 WHERE layout_template = 'zen_modern' AND layout_box_name = 'featured.php';
UPDATE layout_boxes SET layout_box_status = 1, layout_box_location = 0, layout_box_sort_order = 120, layout_box_sort_order_single = 40, layout_box_status_single = 1 WHERE layout_template = 'zen_modern' AND layout_box_name = 'information.php';
UPDATE layout_boxes SET layout_box_status = 1, layout_box_location = 1, layout_box_sort_order = 500, layout_box_sort_order_single = 50, layout_box_status_single = 0 WHERE layout_template = 'zen_modern' AND layout_box_name = 'languages.php';
UPDATE layout_boxes SET layout_box_status = 1, layout_box_location = 0, layout_box_sort_order = 60, layout_box_sort_order_single = 20, layout_box_status_single = 1 WHERE layout_template = 'zen_modern' AND layout_box_name = 'manufacturers.php';
UPDATE layout_boxes SET layout_box_status = 1, layout_box_location = 1, layout_box_sort_order = 360, layout_box_sort_order_single = 95, layout_box_status_single = 1 WHERE layout_template = 'zen_modern' AND layout_box_name = 'manufacturer_info.php';
UPDATE layout_boxes SET layout_box_status = 1, layout_box_location = 0, layout_box_sort_order = 140, layout_box_sort_order_single = 200, layout_box_status_single = 1 WHERE layout_template = 'zen_modern' AND layout_box_name = 'more_information.php';
UPDATE layout_boxes SET layout_box_status = 1, layout_box_location = 1, layout_box_sort_order = 200, layout_box_sort_order_single = 0, layout_box_status_single = 0 WHERE layout_template = 'zen_modern' AND layout_box_name = 'music_genres.php';
UPDATE layout_boxes SET layout_box_status = 1, layout_box_location = 1, layout_box_sort_order = 220, layout_box_sort_order_single = 0, layout_box_status_single = 0 WHERE layout_template = 'zen_modern' AND layout_box_name = 'order_history.php';
UPDATE layout_boxes SET layout_box_status = 1, layout_box_location = 1, layout_box_sort_order = 400, layout_box_sort_order_single = 85, layout_box_status_single = 1 WHERE layout_template = 'zen_modern' AND layout_box_name = 'product_notifications.php';
UPDATE layout_boxes SET layout_box_status = 1, layout_box_location = 1, layout_box_sort_order = 240, layout_box_sort_order_single = 0, layout_box_status_single = 0 WHERE layout_template = 'zen_modern' AND layout_box_name = 'record_companies.php';
UPDATE layout_boxes SET layout_box_status = 1, layout_box_location = 0, layout_box_sort_order = 80, layout_box_sort_order_single = 0, layout_box_status_single = 0 WHERE layout_template = 'zen_modern' AND layout_box_name = 'reviews.php';
UPDATE layout_boxes SET layout_box_status = 1, layout_box_location = 1, layout_box_sort_order = 280, layout_box_sort_order_single = 0, layout_box_status_single = 0 WHERE layout_template = 'zen_modern' AND layout_box_name = 'search.php';
UPDATE layout_boxes SET layout_box_status = 0, layout_box_location = 0, layout_box_sort_order = 0, layout_box_sort_order_single = 0, layout_box_status_single = 1 WHERE layout_template = 'zen_modern' AND layout_box_name = 'search_header.php';
UPDATE layout_boxes SET layout_box_status = 1, layout_box_location = 1, layout_box_sort_order = 320, layout_box_sort_order_single = 30, layout_box_status_single = 1 WHERE layout_template = 'zen_modern' AND layout_box_name = 'shopping_cart.php';
UPDATE layout_boxes SET layout_box_status = 1, layout_box_location = 1, layout_box_sort_order = 380, layout_box_sort_order_single = 0, layout_box_status_single = 0 WHERE layout_template = 'zen_modern' AND layout_box_name = 'specials.php';
UPDATE layout_boxes SET layout_box_status = 1, layout_box_location = 0, layout_box_sort_order = 40, layout_box_sort_order_single = 0, layout_box_status_single = 0 WHERE layout_template = 'zen_modern' AND layout_box_name = 'whats_new.php';
UPDATE layout_boxes SET layout_box_status = 1, layout_box_location = 1, layout_box_sort_order = 440, layout_box_sort_order_single = 200, layout_box_status_single = 1 WHERE layout_template = 'zen_modern' AND layout_box_name = 'whos_online.php';
UPDATE layout_boxes SET layout_box_status = 1, layout_box_location = 1, layout_box_sort_order = 460, layout_box_sort_order_single = 3000, layout_box_status_single = 0 WHERE layout_template = 'zen_modern' AND layout_box_name = 'brands.php';
UPDATE layout_boxes SET layout_box_status = 1, layout_box_location = 1, layout_box_sort_order = 420, layout_box_sort_order_single = 3000, layout_box_status_single = 0 WHERE layout_template = 'zen_modern' AND layout_box_name = 'featured_categories.php';
