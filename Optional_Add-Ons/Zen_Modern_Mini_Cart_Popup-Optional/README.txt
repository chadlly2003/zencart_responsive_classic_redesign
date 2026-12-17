# Zen Modern – Mini Cart Popup (Optional)

Target template: Zen Modern V8.4
Author: Chadlly2003

A responsive AJAX-powered Mini Cart for Zen Cart that allows customers to add products, update quantities, and remove items without refreshing the page.

Designed to improve the shopping experience on desktop and mobile while maintaining compatibility with Zen Cart's existing shopping cart system.

## Features

### AJAX Add to Cart
- Add products without refreshing the page.
- Supports homepage, category listings, and product information pages.
- Supports Featured Products, New Products, Specials, and product recommendations.
- Preserves the customer's current scroll position.
- Prevents homepage products from reordering after adding an item.
- Automatically displays the Mini Cart after a successful addition.

### Mini Cart Popup
- Displays product images and names.
- Clickable product images and names link to the product information page.
- Displays selected product attributes.
- Displays product quantities and prices.
- Shows the current cart subtotal.
- Includes Continue Shopping and Checkout buttons.
- Automatically closes after 15 seconds of inactivity.
- Pauses the inactivity timer while the customer interacts with the Mini Cart.
- Supports manual closing, Escape key, and mobile swipe-to-dismiss.

### AJAX Quantity Controls
- Increase product quantity using the + button.
- Decrease product quantity using the − button.
- Remove products using the trash-can button.
- Updates product totals and cart subtotal without refreshing.
- Supports Zen Cart minimum, maximum, and quantity increment settings.
- Retrieves updated cart information from the server.
- Keeps selected product attributes associated with their cart items.

### Product Attributes
- Supports radio-button and dropdown attributes.
- Validates required selections before adding products.
- Displays a message when an attribute has not been selected.
- Automatically scrolls to the missing attribute.
- Displays selected attributes in an HTML unordered list.
- Supports attribute information stored in the Zen Cart shopping cart session.

### Additional Features
- Product image fallback when an image is missing.
- Hides duplicate Add to Cart success messages.
- Preserves other Zen Cart warnings and error messages.
- Responsive layout for desktop, tablet, and mobile.
- Works with regular product, document product, and music product pages.

## Installation

Back up your existing files. Install and activate Zen Modern first.
Copy the contents of this add-on folder into your Zen Cart store root,
keeping the supplied directory structure. The two endpoint files belong
alongside index.php, not inside includes/.

Files installed:
- includes/templates/zen_modern/css/stylesheet_rcrmc_mini_cart.css
- includes/templates/zen_modern/jscript/jscript_rcrmc_mini_cart.php
- rcrmc_cart_quantity.php
- rcrmc_cart_state.php

In Admin > Configuration > My Store, set Display Cart After Adding Product
to false. Record the previous setting before changing it.

## Upgrading from an older Mini Cart

Replace the add-on files with the supplied versions. The retired
rcrmc_cart_add.php endpoint is no longer included; remove the old copy
from the store root after confirming no other customization uses it.
Native Zen Cart add-to-cart actions are used instead.
If upgrading from a previous template, remove old add-on files from that
custom template only if they are no longer needed.

## Uninstallation

Remove the four add-on files listed above (or restore their backups if
previously present). Remove any remaining retired rcrmc_cart_add.php
belonging to this add-on. Restore your previous Display Cart After Adding
Product setting. No database schema changes are required.

## Notes and testing

Missing product images use the filename configured in Admin > Configuration >
Images > Product And Category Image - No Image picture (PRODUCTS_IMAGE_NO_IMAGE).
The configured image must exist in the store's images folder. If it is blank,
undefined or missing, the Mini Cart falls back to the standard no_picture.gif.
Error logging for failed quantity updates is retained for troubleshooting.
Test add-to-cart, attributes, quantity limits, removal, subtotal, checkout
and mobile behavior on your installed Zen Cart version before going live.
