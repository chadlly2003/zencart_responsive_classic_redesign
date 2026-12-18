 <?php
/**
 * Custom Product Image Gallery
 * Zen Cart Compatible
 */

// Do not scan for additional images when the product has no assigned image
// and Zen Cart has not enabled additional images without a main image.
if (!empty($products_image) || !empty($enable_additional_images_without_main_image)) {
    require DIR_WS_MODULES . zen_get_module_directory('additional_images.php');
} else {
    $modal_images = [];
}

$gallery_images = [];

// Helper to make paths correct
function clean_image_path($path) {
    if (empty($path)) return '';

    // Remove the configured images-directory prefix if present.
    if (strpos($path, DIR_WS_IMAGES) === 0) {
        $path = substr($path, strlen(DIR_WS_IMAGES));
    }

    return $path;
}

function get_image_path($img) {
    if (!empty($img['base_image'])) return clean_image_path($img['base_image']);
    if (!empty($img['image'])) return clean_image_path($img['image']);
    return '';
}

// Use Zen Cart's configured placeholder, not a hardcoded filename.
$gallery_placeholder = defined('PRODUCTS_IMAGE_NO_IMAGE')
    ? clean_image_path(PRODUCTS_IMAGE_NO_IMAGE)
    : '';

// Resolve every assigned image independently. Missing files retain their
// original thumbnail positions and use Zen Cart's configured placeholder.
$gallery_resolve_image = static function ($path) use ($gallery_placeholder) {
    if ($path !== '' && is_file(DIR_WS_IMAGES . $path) && is_readable(DIR_WS_IMAGES . $path)) {
        return $path;
    }
    return $gallery_placeholder !== '' ? $gallery_placeholder : $path;
};

// Main product image.
$gallery_main = get_image_path(['base_image' => $products_image ?? '']);
if ($gallery_main !== '') {
    $gallery_images[] = [
        'image' => $gallery_resolve_image($gallery_main),
        'alt'   => $products_name
    ];
}

// Keep all assigned additional images, including missing files.
$gallery_has_additional = !empty($modal_images);
if ($gallery_has_additional) {
    foreach ($modal_images as $img) {
        $gallery_path = get_image_path($img);
        $gallery_source = $gallery_resolve_image($gallery_path);
        if ($gallery_source !== '') {
            $gallery_images[] = [
                'image' => $gallery_source,
                'alt'   => $img['products_name'] ?? $products_name
            ];
        }
    }
}

// A lone placeholder without additional images is static. If additional
// thumbnails exist, keep the normal gallery even when every file is missing.
if (empty($gallery_images) || (!$gallery_has_additional
    && count($gallery_images) === 1
    && $gallery_images[0]['image'] === $gallery_placeholder)) {
    if ($gallery_placeholder !== '') {
        ?>
        <div class="gallery-wrap gallery-placeholder">
            <div class="main-image">
                <?php echo zen_image(
                    DIR_WS_IMAGES . $gallery_placeholder,
                    $products_name,
                    '',
                    '',
                    'id="mainImage" class="gallery-no-image"'
                ); ?>
            </div>
        </div>
        <?php
    }
    return;
}
?>

<div class="gallery-wrap">

  <!-- THUMBS -->
  <div class="thumbs-container <?php echo (count($gallery_images) === 1) ? 'hide-thumbs' : ''; ?>">
    <div class="thumb-arrow thumb-arrow-left">&#10094;</div>

    <div class="left-thumbs">
      <?php foreach ($gallery_images as $img) { ?>
        <img
          class="thumb"
          src="<?php echo htmlspecialchars(DIR_WS_IMAGES . $img['image'], ENT_QUOTES, 'UTF-8'); ?>"
          data-large="<?php echo htmlspecialchars(DIR_WS_IMAGES . $img['image'], ENT_QUOTES, 'UTF-8'); ?>"
          alt="<?php echo htmlspecialchars($img['alt']); ?>">
      <?php } ?>
    </div>

    <div class="thumb-arrow thumb-arrow-right">&#10095;</div>
  </div>

  <!-- MAIN IMAGE -->
  <div class="main-image">
    <img
      id="mainImage"
      src="<?php echo htmlspecialchars(DIR_WS_IMAGES . $gallery_images[0]['image'], ENT_QUOTES, 'UTF-8'); ?>"
      data-large="<?php echo htmlspecialchars(DIR_WS_IMAGES . $gallery_images[0]['image'], ENT_QUOTES, 'UTF-8'); ?>"
      alt="<?php echo htmlspecialchars($gallery_images[0]['alt']); ?>">
  </div>

</div>

<!-- MODAL -->
<div class="modal <?php echo (count($gallery_images) === 1) ? 'single-image' : ''; ?>" id="modal">
  <span class="close">&times;</span>
  <span class="arrow arrow-left">&#10094;</span>
  <img id="modalImg" src="data:," alt="">
  <span class="arrow arrow-right">&#10095;</span>
  <div id="modalTitle" class="modal_product_name">
    <?php echo htmlspecialchars($products_name); ?>
  </div>
</div>
