/**
 * Floating Add to Cart
 *
 * Product image + name + price + Add to Cart
 *
 * Supports:
 * - Regular products
 * - Document products
 * - Music products
 * - Product reviews
 * - Product reviews info
 *
 * - Appears after scrolling
 * - Disappears when scrolling back
 * - Hides when .footer enters the viewport
 * - Reappears when scrolling above the footer
 * - Uses original Zen Cart Add to Cart button
 * - Keeps selected quantity and product attributes
 * - Updates price when product price changes
 * - Supports desktop and mobile
 * - Works with Back to Top button
 */

(function () {
    'use strict';

    function initFloatingCart() {

        // =====================================
        // SUPPORTED ZEN CART PRODUCT PAGES
        // =====================================

        if (!document.body) return;

        const supportedPages = [
            'productinfoBody',
            'documentproductinfoBody',
            'productmusicinfoBody',
            'productreviewsBody',
            'productreviewsinfoBody'
        ];

        const page = new URLSearchParams(
            window.location.search
        ).get('main_page');

        const supportedProductPages = [
            'product_info',
            'document_product_info',
            'product_music_info',
            'product_reviews',
            'product_reviews_info'
        ];

        if (
            !supportedPages.includes(document.body.id) &&
            !supportedProductPages.includes(page)
        ) {
            return;
        }

        // Detect product review pages.
        const isReviewPage = (
            page === 'product_reviews' ||
            page === 'product_reviews_info' ||
            document.body.id === 'productreviewsBody' ||
            document.body.id === 'productreviewsinfoBody'
        );

        // Prevent duplicate initialization.
        if (document.getElementById('floatingCartBar')) {
            console.warn(
                'Floating Cart: Bar already exists.'
            );
            return;
        }

      // =====================================
// ORIGINAL ZEN CART ELEMENTS
// =====================================

const form =
    document.getElementById('addToCartForm') ||
    document.querySelector('form[name="cart_quantity"]');

// Review pages use an Add to Cart link.
const reviewCartLink = isReviewPage
    ? [...document.querySelectorAll('a[href]')].find(link => {
        const url = new URL(link.href, location.href);
        const current = new URLSearchParams(location.search);

        return url.origin === location.origin &&
            url.searchParams.get('action') === 'buy_now' &&
            url.searchParams.get('products_id') ===
                current.get('products_id') &&
            !!link.querySelector('.button_in_cart');
    })
    : null;

const originalButton =
    document.getElementById('addToCartButton') ||
    reviewCartLink;

const originalPrice =
    document.getElementById('productPrices') ||
    document.getElementById('productReviewsDefaultPrice') ||
    document.getElementById('reviewsInfoDefaultPrice');

const originalName =
    document.getElementById('productName') ||
    document.getElementById('productReviewsDefaultHeading') ||
    document.getElementById('reviewsInfoDefaultHeading');

const originalImage =
    document.getElementById('mainImage');

const footer = document.querySelector(
    '.footer, #footerWrapper, #footer, footer'
);

// =====================================
// VALIDATE REQUIRED ELEMENTS
// =====================================

if (
    !originalButton ||
    !originalPrice ||
    (!reviewCartLink && (!form || originalButton.form !== form))
) {
    console.warn(
        'Floating Cart: Missing Add to Cart elements.',
        {
            page: page,
            form: !!form,
            reviewCartLink: !!reviewCartLink,
            button: !!originalButton,
            price: !!originalPrice,
            name: !!originalName,
            image: !!originalImage
        }
    );

    return;
}

        // =====================================
// CREATE FLOATING BAR
// =====================================

const bar = document.createElement('div');

bar.id = 'floatingCartBar';

bar.setAttribute('role', 'region');

bar.setAttribute(
    'aria-label',
    'Product purchase bar'
);

// =====================================
// PRODUCT IMAGE
// =====================================

const imageBox = document.createElement('img');

imageBox.className = 'floating-cart-image';

if (originalImage) {

    const imageElement =
        originalImage.tagName === 'IMG'
            ? originalImage
            : originalImage.querySelector('img');

    if (imageElement) {

        const imageSource =
            imageElement.getAttribute('src') ||
            imageElement.currentSrc ||
            imageElement.src;

        if (imageSource) {

            imageBox.src = imageSource;

            imageBox.alt =
                imageElement.alt || 'Product image';

            imageBox.loading = 'eager';
            imageBox.decoding = 'async';
        }
    }
}
        // =====================================
        // PRODUCT INFORMATION CONTAINER
        // =====================================

        const infoBox = document.createElement('div');

        infoBox.className = 'floating-cart-info';

        // PRODUCT NAME

        const nameBox = document.createElement('div');

        nameBox.className = 'floating-cart-name';

        if (originalName) {

            nameBox.textContent =
                originalName.textContent.trim();
        }

        // PRODUCT PRICE

        const priceBox = document.createElement('div');

        priceBox.className = 'floating-cart-price';

        function updatePrice() {

            priceBox.innerHTML =
                originalPrice.innerHTML;
        }

        updatePrice();

        // Keep floating price synchronized.

        const priceObserver = new MutationObserver(
            function () {
                updatePrice();
            }
        );

        priceObserver.observe(originalPrice, {
            childList: true,
            subtree: true,
            characterData: true
        });

        // Combine name and price.

        infoBox.appendChild(nameBox);
        infoBox.appendChild(priceBox);

        // =====================================
        // FLOATING ADD TO CART BUTTON
        // =====================================

        const floatingButton =
            document.createElement('button');

        floatingButton.type = 'button';

        floatingButton.className =
            'floating-cart-button';

        // Detect actual selectable product attributes,
        // not just hidden inputs.

        const attributes =
            document.getElementById('productAttributes');

        const hasOptions = !!(
            attributes &&
            attributes.querySelector(
                'select, ' +
                'input[type="radio"], ' +
                'input[type="checkbox"], ' +
                'input[type="text"], ' +
                'textarea'
            )
        );

        floatingButton.textContent =
            hasOptions
                ? 'Select options'
                : 'Add to Cart';

        if (hasOptions) {

            floatingButton.classList.add(
                'has-options'
            );
        }

        // Add image only if a valid source exists.

        if (imageBox.getAttribute('src')) {

            bar.appendChild(imageBox);
        }

        bar.appendChild(infoBox);
        bar.appendChild(floatingButton);

        // Add bar directly to body.

        document.body.appendChild(bar);

        // =====================================
        // ADD TO CART CLICK
        // =====================================

        floatingButton.addEventListener(
            'click',
            function (event) {

                event.preventDefault();
                event.stopImmediatePropagation();

                // Products with options:
                // Scroll to original product attributes.

                if (hasOptions) {

                    attributes.scrollIntoView({

                        behavior: window.matchMedia(
                            '(prefers-reduced-motion: reduce)'
                        ).matches
                            ? 'auto'
                            : 'smooth',

                        block: 'start'
                    });

                    return;
                }

                // Products without options:
                // Preserve original Add to Cart action.

        if (originalButton.disabled) return;

// Review pages use the original Zen Cart buy_now link.
if (reviewCartLink) {
    reviewCartLink.click();
    return;
}

// Regular product pages use the original form.
if (!form || !form.reportValidity()) return;

originalButton.click();
            }
        );

        // =====================================
        // FOOTER VISIBILITY
        // =====================================

        function isFooterVisible() {

            if (!footer) {

                return false;
            }

            const footerRect =
                footer.getBoundingClientRect();

            return (
                footerRect.top < window.innerHeight &&
                footerRect.bottom > 0
            );
        }

        // =====================================
        // SHOW / HIDE FLOATING BAR
        // =====================================

        function updateVisibility() {

            if (!document.body.contains(originalButton)) {

                bar.classList.remove('is-visible');

                document.body.classList.remove(
                    'has-floating-cart'
                );

                return;
            }

            // =====================================
            // FLOATING CART SCROLL SETTINGS
            // MOBILE / TABLET / DESKTOP
            // =====================================

            // Regular product pages.

            const mobileScroll = 1200;
            const tabletScroll = 400;
            const desktopScroll = 700;

            // Product review pages.

            const reviewMobileScroll = 200;
            const reviewTabletScroll = 200;
            const reviewDesktopScroll = 200;

            // Detect screen width.

            const screenWidth = window.innerWidth;

            let scrollDistance;

            // =====================================
            // REVIEW PAGE SCROLL SETTINGS
            // =====================================

            if (isReviewPage) {

                if (screenWidth <= 575) {

                    scrollDistance = reviewMobileScroll;

                } else if (screenWidth <= 991) {

                    scrollDistance = reviewTabletScroll;

                } else {

                    scrollDistance = reviewDesktopScroll;
                }

            } else {

                // =====================================
                // REGULAR PRODUCT PAGE SCROLL SETTINGS
                // =====================================

                if (screenWidth <= 575) {

                    scrollDistance = mobileScroll;

                } else if (screenWidth <= 991) {

                    scrollDistance = tabletScroll;

                } else {

                    scrollDistance = desktopScroll;
                }
            }

            // Show floating cart after scrolling.

            const passedButton =
                window.scrollY > scrollDistance;

            // Hide when footer becomes visible.

            const footerVisible =
                isFooterVisible();

            const show =
                passedButton &&
                !originalButton.disabled &&
                !footerVisible;

            bar.classList.toggle(
                'is-visible',
                show
            );

            // Used by Back to Top positioning.

            document.body.classList.toggle(
                'has-floating-cart',
                show
            );
        }

        // =====================================
        // OPTIMIZED SCROLL HANDLING
        // =====================================

        let scrollScheduled = false;

        function onScroll() {

            if (scrollScheduled) return;

            scrollScheduled = true;

            window.requestAnimationFrame(
                function () {

                    updateVisibility();

                    scrollScheduled = false;
                }
            );
        }

        window.addEventListener(
            'scroll',
            onScroll,
            {
                passive: true
            }
        );

        window.addEventListener(
            'resize',
            onScroll
        );

        // Check initial position.

        updateVisibility();

        // =====================================
        // DEBUG INFORMATION
        // =====================================

        console.log(
            'Floating Cart Ready',
            {
                page: page,
                bodyID: document.body.id,
                reviewPage: isReviewPage,
                form: !!form,
                button: !!originalButton,
                image: !!imageBox.getAttribute('src'),
                name: nameBox.textContent,
                price: priceBox.textContent.trim(),
                footerDetected: !!footer,
                maxScroll:
                    document.documentElement.scrollHeight -
                    window.innerHeight
            }
        );
    }

    // =====================================
    // INITIALIZATION
    // =====================================

    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            initFloatingCart
        );

    } else {

        initFloatingCart();
    }

})();
