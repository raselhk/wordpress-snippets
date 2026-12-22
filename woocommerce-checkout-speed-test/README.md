# WooCommerce checkout speed: Six fixes tested one at a time

Lab test data, not a client store. Full write-up: https://swiftwebdev.com/services/fix-woocommerce-checkout-slow-loading/

## Setup

December 23, 2026. WordPress 7.2, WooCommerce 11.4.1, PHP 8.3 (Apache), MariaDB 11 and Redis 7 in Docker on one computer. Classic checkout, cash on delivery, 200 products and 50,000 past orders for the HPOS, Redis, autoload and OPcache tests.

A script acts as a buyer: add to cart, open checkout, change the ZIP code, refresh, place the order. Settings were switched back and forth during each test so background load hits both sides.

## Results

See [results.csv](results.csv). Values are medians in milliseconds. Compare the two values in a row, not one row with another, because the tests ran at different times.

## Also found

- On a clean WooCommerce 11.4.1 store, the cart fragments script does not load on the checkout page.
- WooCommerce keeps the shipping rate for the same address and cart, so the carrier is asked once per address.

## Limits

- The email and carrier delays were set on purpose. They show which step slows down, not what your store will gain.
- One computer, no real payment gateway, no browser rendering time.
- `lab-mu-plugin.php` and the passwords in `compose.yml` are for a throwaway local container. Never use them on a real site.
