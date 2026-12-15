Zen Modern V8.4 - One Page Checkout (Optional)
Author: Chadlly2003

PURPOSE
Optional storefront styling and template overrides for the One Page Checkout (OPC) plugin. These files are intended to improve layout and accessibility; full WCAG compliance has not been verified.

REQUIREMENTS
- Zen Modern V8.4 installed and active.
- A compatible One Page Checkout plugin already installed and configured.
- Verify compatibility with your installed Zen Cart and OPC versions before production use.

INSTALLATION
1. Back up any existing files at the paths listed below.
2. Upload the included includes directory to your store root, preserving the folder structure.
3. Leave template_default and the original OPC plugin files untouched.
4. Test guest and registered checkout, address editing, cart updates, comments, payment and shipping selection, and checkout success. Confirm that OPC loads the Zen Modern overrides.

UNINSTALLATION
Remove only the files listed below that were added by this package. Restore any pre-existing files from your backup instead of deleting them. Do not delete the zen_modern directory or the original OPC plugin files. Test checkout again after removal.

FILES
includes/templates/zen_modern/css/stylesheet_zcustom_opc.css
includes/templates/zen_modern/templates/tpl_checkout_success_guest.php
includes/templates/zen_modern/templates/tpl_login_guest.php
includes/templates/zen_modern/templates/tpl_modules_opc_address_block.php
includes/templates/zen_modern/templates/tpl_modules_opc_billing_address.php
includes/templates/zen_modern/templates/tpl_modules_opc_comments.php
includes/templates/zen_modern/templates/tpl_modules_opc_shopping_cart.php

No database changes are required by these template overrides.
