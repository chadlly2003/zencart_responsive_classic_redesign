# Zen Modern V8.4 – Responsive Zen Cart Template

Zen Modern is a modern, responsive storefront template for Zen Cart, designed to deliver a clean, intuitive, and engaging shopping experience across desktop, tablet, and mobile devices.

Originally developed from the Responsive Classic template, Zen Modern has evolved into an independent template featuring refined typography, enhanced layouts, improved usability, and updated styling while maintaining the familiar functionality of the Zen Cart platform.

Zen Modern installs into its own template directory, preserving the original Zen Cart template and simplifying future upgrades, maintenance, and customization.

## Key Features

- **Fully Responsive Design:** Automatically adapts to different screen sizes, providing a consistent shopping experience across desktop, tablet, and mobile devices.

- **Modern User Interface:** Features a clean, intuitive, and easy-to-navigate layout designed to enhance usability and accessibility.

- **Cross-Browser Compatibility:** Designed to provide a consistent shopping experience across modern web browsers.

- **Enhanced Template Design:** Features refined typography, improved layouts, modern styling, and user interface enhancements.

- **Independent Template:** Installs into its own template directory without replacing the original Zen Cart template.

- **Easy Installation:** Simple upload and activation through the Zen Cart Admin.

- **Upgrade-Friendly Structure:** Designed to minimize conflicts with future Zen Cart updates.

- **Optional Enhancements:** Additional features can be installed individually according to your store's requirements.

**Note:** The template and its optional features can be viewed and tested at [www.zencartdemo.com](https://www.zencartdemo.com/).

## Optional Features

Enhance your store with the following optional features, which can be installed individually based on your store's requirements.

- **Back to Top Button:** Provides a convenient way for customers to quickly return to the top of the page.

- **Floating Cart Scroll:** Displays a floating Add to Cart bar as customers scroll down the product page, keeping purchasing options easily accessible.

- **Image Gallery:** An enhanced product image gallery featuring thumbnail navigation, drag and swipe scrolling, infinite looping, navigation arrows, and a modal lightbox.

- **Mini Cart Popup:** Displays an interactive shopping cart popup when a product is added, allowing customers to adjust quantities, remove items, or proceed to checkout without leaving the current page.

- **Mobile Cart Swipe Delete:** Enhances the mobile shopping experience by allowing customers to remove products from their shopping cart using a simple swipe gesture.

Each optional feature includes its own installation and uninstallation instructions.

## Additional Optional Downloads

- **Optional Demo Images:** Additional image assets used throughout the demonstration website, available as a separate download.

- **One Page Checkout Integration:** Optional template overrides and CSS designed to integrate the One Page Checkout plugin with Zen Modern, providing a consistent appearance throughout the checkout process. The One Page Checkout plugin must be installed separately.

These enhancements are entirely optional and are not required for the standard template to function.

## Compatibility

- **Zen Cart:** Developed for Zen Cart 2.2.x and 2.3.
- **PHP:** 8.2–8.5, subject to the requirements of your installed Zen Cart version.
- **jQuery:** Version 3.7.1, bundled with the template.
- **Zen Cart 3.0:** Compatibility testing is in progress.

Always verify compatibility with your installed Zen Cart version and any third-party plugins before installing on a production website.

## Live Demo, Documentation & Support

- **Live Demo:** Explore Zen Modern and its features in action at [Zen Cart Demo](https://www.zencartdemo.com/).

- **Help & Documentation:** For additional information and customization guidance, visit the [Official Zen Cart Documentation](https://docs.zen-cart.com/).

- **Community Support:** Ask questions, share feedback, and participate in discussions through the [Support Thread](https://www.zen-cart.com/showthread.php?230683-Responsive-Classic-Redesign-Support-thread).

---

## Before You Begin

> **Important:** Before installing or updating Zen Modern, create a complete backup of your website files and database, especially if you have made custom modifications.

Zen Modern is an independent template. There is no need to delete or modify the original Responsive Classic template or its associated files.

## Installation Instructions

Follow the steps below to install the Zen Modern template.

### Step 1 – Download the Template

Download the latest Zen Modern release and extract the files to your local computer.

### Step 2 – Upload the Template Files

Upload the extracted `images` and `includes` folders to the root directory of your Zen Cart installation, maintaining the existing directory structure.

The main template directory is:

`includes/templates/zen_modern/`

Do not delete or replace the original Zen Cart template directories.

### Step 3 – Activate the Template

1. Log in to your Zen Cart Admin.
2. Navigate to **Tools > Template Selection**.
3. Select **Zen Modern**.
4. Activate the template.

### Step 4 – Configure Layout Boxes

To apply the recommended Zen Modern demo sidebox layout:

1. Navigate to **Tools > Layout Boxes Controller** after activating Zen Modern. Make sure the Zen Modern sideboxes are listed before continuing.
2. Back up your database.
3. Navigate to **Tools > Install SQL Patches** and upload `installation/zen_modern_sideboxes.sql` from the extracted package.
4. Return to **Tools > Layout Boxes Controller** to verify and customize the layout.

This optional SQL patch updates only the listed sideboxes already registered for Zen Modern, including their enabled status, position and sort order (including single-column settings). Unregistered sideboxes are skipped, and other templates and unlisted sideboxes are unchanged. Running the patch again resets the listed Zen Modern sideboxes to the recommended values, so do not run it during an upgrade if you want to retain your custom layout.

The patch does not use Template Init. It is designed for Zen Cart 2.x and 3.0 installations that retain the same layout boxes database columns; Zen Cart 3.0 compatibility still needs to be verified on a test installation. If the SQL patch tool is unavailable, use phpMyAdmin and adjust the table name for your database prefix. If the schema differs, configure the layout manually instead.

If you prefer your own sidebox layout, skip the SQL patch and configure it directly through the Layout Boxes Controller.

### Step 5 – Configure the No Image Placeholder (Optional)

Zen Modern includes a custom placeholder image for products that do not have an assigned product image.

To use the custom placeholder:

1. Log in to your Zen Cart Admin.
2. Navigate to **Configuration > Images**.
3. Locate **Product Image - No Image**, if available in your Zen Cart version.
4. Make a note of the existing filename.
5. Change the filename to `rcr_no_picture.gif`.
6. Save your changes.

The custom placeholder image is located at:

`images/rcr_no_picture.gif`

This adjustment is entirely optional. The original Zen Cart placeholder image, `images/no_picture.gif`, remains unchanged.

**Note:** This configuration applies store-wide and is not exclusive to the Zen Modern template. If you prefer to use the original Zen Cart placeholder, simply skip this step.

### Step 6 – Install Optional Features

If desired, install any of the optional features or additional downloads listed above.

Follow the individual installation instructions provided with each optional feature.

These enhancements are entirely optional and are not required for the standard template to function.

### Step 7 – Test Your Website

Clear your browser and website cache, if applicable, and review your storefront across desktop, tablet, and mobile devices.

Verify that product listings, product pages, shopping cart, checkout, navigation, and any installed optional features are displaying and functioning correctly.

**Template installation is now complete!**

---

## Customizing Zen Modern

Zen Modern can be customized to suit your store's individual design and layout requirements.

Where practical, keep your personal CSS customizations in a separate stylesheet to simplify future template updates.

For example:

`includes/templates/zen_modern/css/stylesheet_zz_custom.css`

Additional customization instructions are provided in the included `readme.html` guide, covering:

- Configuring product listing columns.
- Changing the position of navigation items.
- Displaying the navigation sidebar on the right side.
- Managing custom CSS.

Always back up your customizations before updating the template.

---

## Updating Zen Modern

1. Back up your existing website files and database.
2. Download and extract the latest Zen Modern release.
3. Review the release notes for any version-specific instructions. If present from an earlier release, delete `includes/templates/zen_modern/template_init.php`. Do not run the sidebox SQL patch during an upgrade unless you want to restore the recommended layout.
4. Upload the updated template files, maintaining the existing directory structure.
5. Reapply any personal customizations as necessary.
6. Update optional features separately, where applicable.
7. Test your website before making the updated template available to customers.

---

## Uninstallation Instructions

1. Log in to your Zen Cart Admin.
2. Navigate to **Tools > Template Selection**.
3. Activate another installed template, such as Responsive Classic.
4. Uninstall any Zen Modern optional features using their individual uninstallation instructions.
5. If you configured the custom No Image placeholder, navigate to **Configuration > Images > Product Image - No Image** and restore the previous filename, typically `no_picture.gif`.
6. Remove the following Zen Modern-specific directories:

   - `includes/templates/zen_modern/`
   - `includes/modules/zen_modern/`
   - `includes/languages/english/html_includes/zen_modern/`

7. Remove the custom placeholder image, if it is no longer being used:

   - `images/rcr_no_picture.gif`

8. Remove any remaining Zen Modern-specific files supplied with the installation package, provided they are not used by another template or customization.

9. Clear your browser and website cache, if applicable, and verify that your storefront is functioning correctly.

**Important:** Do not remove original Zen Cart files or directories.

No database schema changes are required to install Zen Modern. Template-specific layout settings may remain in the database after removing the template files.

---

## Author & Acknowledgments

- **Template:** Zen Modern
- **Version:** 8.4
- **Author:** Chadlly2003
- **License:** GNU General Public License v2

Zen Modern was originally developed from the Responsive Classic template.

Special thanks to the Zen Cart Development Team, Picaflor Azul, dbltoe, and the Zen Cart community for their contributions, feedback, and continued support.

---

**Zen Modern — A modern, responsive shopping experience for Zen Cart.**
