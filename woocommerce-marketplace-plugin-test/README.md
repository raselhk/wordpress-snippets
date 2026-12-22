# Dokan vs WCFM vs WC Vendors: Test data

Same WooCommerce store, three marketplace plugins, same orders. This folder has the results and the scripts we used, so you can repeat the test.

Full write-up: https://swiftwebdev.com/blog/woocommerce-multi-vendor-marketplace-setup-guide/

## Setup

- Tested December 23, 2026 on a local computer: WordPress 7.2, WooCommerce 11.4.1, PHP 8.2.12, MariaDB 10.4, no object cache, HPOS on
- Dokan Lite 5.3.11, WCFM Marketplace 3.8.4 with WCFM Frontend Manager 6.8.2, WC Vendors 2.7.4.1 (free versions)
- 50 vendors, 1,000 products, 10% marketplace commission
- 120 orders per plugin (two runs of 60), each with products from three vendors, cash on delivery

## Results

See [results.csv](results.csv). Database queries per three-vendor checkout: WooCommerce alone 266, WCFM 460, WC Vendors 927, Dokan about 1,780. Dokan and WC Vendors create a parent order plus one order per vendor. WCFM keeps one order.

## Run it yourself

Use a throwaway local site only. The scripts create users, products and orders, and change store settings. Block outgoing email first.

```bash
wp eval-file scripts/1-users.php
for s in 0 1 2 3 4; do wp eval-file scripts/2-products.php $s; done
# clone the site once per plugin, activate the plugin, open wp-admin once so its installer finishes
wp eval-file scripts/3-vendors.php dokan     # or wcfm, wcv
wp eval-file scripts/4-orders.php 60 7
wp eval-file scripts/4-orders.php 60 11
wp eval-file scripts/5-inspect.php
```

## Limits

- Query counts are not page speed. Speed depends on your server and caching.
- Orders ran through the classic checkout code in WP-CLI, not through a browser or the block checkout.
- Paid versions, live payments and shipping modules were not tested.
- Page counts cover the first page load only, not data loaded later by JavaScript.
