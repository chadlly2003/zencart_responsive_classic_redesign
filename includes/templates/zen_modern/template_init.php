<?php
/**
 * Zen Modern V8.4 - first-activation sidebox defaults.
 * Runs through Zen Cart's admin Template Init feature (2.x).
 */
if (!defined('IS_ADMIN_FLAG') || IS_ADMIN_FLAG !== true) {
    die('Illegal Access');
}

(static function ($db) {
    // Existing rows mean this template has already been initialized or customized.
    $existing = $db->Execute("SELECT layout_id FROM " . TABLE_LAYOUT_BOXES .
        " WHERE layout_template = 'zen_modern' LIMIT 1");
    if (!$existing->EOF) {
        return;
    }

    // status, location, sort order, single sort order, single status.
    $defaults = [
        'banner_box.php' => [1, 0, 160, 1, 127],
        'banner_box2.php' => [1, 1, 300, 1, 15],
        'banner_box_all.php' => [1, 1, 260, 0, 0],
        'best_sellers.php' => [1, 1, 340, 70, 1],
        'categories.php' => [1, 0, 20, 10, 1],
        'currencies.php' => [1, 1, 480, 60, 0],
        'document_categories.php' => [1, 0, 0, 0, 0],
        'ezpages.php' => [1, 1, 180, 2, 1],
        'featured.php' => [1, 0, 100, 0, 0],
        'information.php' => [1, 0, 120, 40, 1],
        'languages.php' => [1, 1, 500, 50, 0],
        'manufacturers.php' => [1, 0, 60, 20, 1],
        'manufacturer_info.php' => [1, 1, 360, 95, 1],
        'more_information.php' => [1, 0, 140, 200, 1],
        'music_genres.php' => [1, 1, 200, 0, 0],
        'order_history.php' => [1, 1, 220, 0, 0],
        'product_notifications.php' => [1, 1, 400, 85, 1],
        'record_companies.php' => [1, 1, 240, 0, 0],
        'reviews.php' => [1, 0, 80, 0, 0],
        'search.php' => [1, 1, 280, 0, 0],
        'search_header.php' => [0, 0, 0, 0, 1],
        'shopping_cart.php' => [1, 1, 320, 30, 1],
        'specials.php' => [1, 1, 380, 0, 0],
        'whats_new.php' => [1, 0, 40, 0, 0],
        'whos_online.php' => [1, 1, 440, 200, 1],
        'brands.php' => [1, 1, 460, 3000, 0],
        'featured_categories.php' => [1, 1, 420, 3000, 0],
    ];
    $values = [];
    foreach ($defaults as $name => $settings) {
        // Do not register demo-only or optional modules absent from this store.
        if (!is_file(DIR_FS_CATALOG . 'includes/modules/sideboxes/' . $name) &&
            !is_file(DIR_FS_CATALOG . 'includes/modules/sideboxes/zen_modern/' . $name)) {
            continue;
        }
        $values[] = "('zen_modern', '" . $db->prepare_input($name) . "', " .
            implode(', ', $settings) . ", '')";
    }
    if ($values !== []) {
        $db->Execute("INSERT INTO " . TABLE_LAYOUT_BOXES .
            " (layout_template, layout_box_name, layout_box_status, layout_box_location, " .
            "layout_box_sort_order, layout_box_sort_order_single, layout_box_status_single, plugin_details) VALUES " .
            implode(', ', $values));
    }
})($db);
