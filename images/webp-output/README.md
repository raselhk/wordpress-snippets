# WebP output for WordPress uploads

Make WordPress save its generated image sizes as WebP, and serve those files for old JPEG and PNG URLs.

Tutorial: https://swiftwebdev.com/blog/serve-webp-images-wordpress/

## Tested on

WordPress 7.1.4, WooCommerce 11.2.1, PHP 8.2.12 with GD, Apache 2.4.58 (XAMPP on Windows), 11 November 2026. Imagick, Nginx, LiteSpeed and CDNs were not tested.

## Files

- `webp-output.php`: copy to `wp-content/mu-plugins/`. New JPEG and PNG uploads get WebP sizes.
- `uploads.htaccess`: save as `wp-content/uploads/.htaccess` on Apache. A request for `photo-1024x640.jpg` gets `photo-1024x640.webp` when the browser accepts WebP and that file exists.

## What the filter did in the lab

- The uploaded JPEG stayed on disk and is stored as `original_image` in the attachment metadata.
- WordPress also wrote a full-size `.webp`, and the attachment URL pointed to it.
- Every generated size was WebP, saved at quality 86 (JPEG sizes use 82).
- Three 1600px photos: the generated sizes added up to 1,369,802 bytes as JPEG and 1,041,786 bytes as WebP, 24% less.

## Existing images

```bash
wp media regenerate --skip-delete --yes
```

Run it with the mu-plugin active. In the lab, running it without `--skip-delete` deleted the old JPEG sizes, and a post that still pointed to `...-1024x683.jpg` got a 404. With `--skip-delete` both sets of files stay.

## What the rewrite rule did in the lab

| Request | Accept header | Response |
| --- | --- | --- |
| `...-1024x640.jpg`, JPEG and WebP on disk | has `image/webp` | 200, `image/webp`, 74,794 bytes |
| same | no `image/webp` | 200, `image/jpeg`, 99,526 bytes |
| `...-1024x683.jpg`, only WebP on disk | has `image/webp` | 200, `image/webp` |
| same | no `image/webp` | 404 |

Both responses carry `Vary: Accept`. If a CDN or page cache sits in front of the site, check that it respects that header before you rely on the rule.
