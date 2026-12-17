<?php
/**
 * Zen Modern V8.4 - automatic initial sidebox layout and default no-image picture.
 * Install in YOUR_ADMIN/includes/classes/observers/.
 * Intended for Zen Cart 2.2.x and 3.0.
 *
 * Activate Zen Modern using Admin > Tools > Template Selection.
 * The first visit to Template Selection with Zen Modern active seeds
 * its layout if no sidebox rows exist. Existing layouts are NEVER updated.
 * No core edits, manual SQL patch, new configuration keys or new tables required.
 */

use Zencart\FileSystem\FileSystem;
use Zencart\ResourceLoaders\SideboxFinder;

if (!defined('IS_ADMIN_FLAG') || IS_ADMIN_FLAG !== true) {
    die('Illegal Access');
}

class zcObserverZenModernSideboxes extends base
{
    private const TEMPLATE = 'zen_modern';

    public function __construct()
    {
        $this->attach($this, ['NOTIFY_ADMIN_FOOTER_END']);
    }

    public function update(&$class, $eventID, $p1 = null, &$p2 = null, &$p3 = null, &$p4 = null)
    {
        global $db, $installedPlugins, $PHP_SELF;

        // Run only on the authorized Template Selection page, after activation
        // has redirected back to the page. Never run on the storefront.
        if ($eventID !== 'NOTIFY_ADMIN_FOOTER_END'
            || empty($_SESSION['admin_id'])
            || !defined('FILENAME_TEMPLATE_SELECT')
            || basename($PHP_SELF ?? '') !== FILENAME_TEMPLATE_SELECT . '.php'
            || ($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET'
        ) {
            return;
        }

        $template = self::TEMPLATE;
        $active = $db->Execute(
            "SELECT template_id FROM " . TABLE_TEMPLATE_SELECT .
            " WHERE template_dir = 'zen_modern' AND template_language <> '-1' LIMIT 1"
        );
        if ($active->EOF) {
            return;
        }

        // Always complete the original sidebox setup first.
        $this->seedSideboxes($db, $installedPlugins, $template);

        // The image setup must also run when sidebox rows already exist.
        $this->setupNoImage($db);
    }

    private function seedSideboxes($db, $installedPlugins, $template)
    {
        $existing = $db->Execute(
            "SELECT layout_id FROM " . TABLE_LAYOUT_BOXES .
            " WHERE layout_template = 'zen_modern' LIMIT 1"
        );
        if (!$existing->EOF) {
            return;
        }

        // The same filesystem discovery mechanism used by the Layout Boxes
        // Controller. Includes installed plugins and template overrides.
        $finder = new SideboxFinder(new FileSystem());
        $sideboxes = $finder->findFromFilesystem($installedPlugins, $template);
        if ($sideboxes === []) {
            return;
        }

        // status, location, sort order, single sort order, single status.
        // Values carried over exactly from zen_modern_sideboxes.sql.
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

        $selects = [];
        foreach ($sideboxes as $box => $plugin) {
            if (!is_string($box) || !str_ends_with($box, '.php')) {
                continue;
            }

            // Unlisted boxes use the core controller's inactive defaults.
            [$status, $location, $sort, $singleSort, $singleStatus] =
                $defaults[$box] ?? [0, 0, 3000, 3000, 0];

            $select = "SELECT 'zen_modern' AS layout_template, "
                . ":box: AS layout_box_name, "
                . (int)$status . " AS layout_box_status, "
                . (int)$location . " AS layout_box_location, "
                . (int)$sort . " AS layout_box_sort_order, "
                . (int)$singleSort . " AS layout_box_sort_order_single, "
                . (int)$singleStatus . " AS layout_box_status_single, "
                . ":plugin: AS plugin_details";

            $select = $db->bindVars($select, ':box:', $box, 'stringIgnoreNull');
            $select = $db->bindVars($select, ':plugin:', (string)$plugin, 'stringIgnoreNull');
            $selects[] = $select;
        }

        if ($selects === []) {
            return;
        }

        // Insert the initial layout in a single statement, with a second
        // existence check to avoid modifying an already-created layout.
        // TABLE_* constants handle custom database prefixes automatically.
        $db->Execute(
            "INSERT INTO " . TABLE_LAYOUT_BOXES .
            " (layout_template, layout_box_name, layout_box_status,
               layout_box_location, layout_box_sort_order,
               layout_box_sort_order_single, layout_box_status_single,
               plugin_details)
              SELECT seed.layout_template, seed.layout_box_name,
                     seed.layout_box_status, seed.layout_box_location,
                     seed.layout_box_sort_order, seed.layout_box_sort_order_single,
                     seed.layout_box_status_single, seed.plugin_details
                FROM (" . implode(" UNION ALL ", $selects) . ") AS seed
               WHERE NOT EXISTS (
                     SELECT 1 FROM " . TABLE_LAYOUT_BOXES .
                     " WHERE layout_template = 'zen_modern'
               )
                 AND EXISTS (
                     SELECT 1 FROM " . TABLE_TEMPLATE_SELECT .
                     " WHERE template_dir = 'zen_modern' AND template_language <> '-1'
               )"
        );
    }

    private function setupNoImage($db)
    {
        // Only replace the core default, never a custom placeholder.
        // The bundled image must be present and readable before changing it.
        if (!defined('DIR_FS_CATALOG')) {
            return;
        }

        $imageDir = defined('DIR_FS_CATALOG_IMAGES')
            ? DIR_FS_CATALOG_IMAGES
            : rtrim(DIR_FS_CATALOG, '/\\') . '/images/';
        $imagePath = rtrim($imageDir, '/\\') . '/no_image.jpg';
        if (!is_file($imagePath) || !is_readable($imagePath)) {
            return;
        }

        $db->Execute(
            "UPDATE " . TABLE_CONFIGURATION .
            " SET configuration_value = 'no_image.jpg'" .
            " WHERE configuration_key = 'PRODUCTS_IMAGE_NO_IMAGE'" .
            " AND configuration_value = 'no_picture.gif'"
        );
    }

}
