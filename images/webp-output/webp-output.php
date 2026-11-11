<?php
/**
 * Plugin Name: SWD WebP output
 * Description: Saves the image sizes WordPress generates from JPEG and PNG uploads as WebP.
 * Author: Rasel Hakkani, Swift Web Dev
 * License: GPL-2.0-or-later
 *
 * Tutorial: https://swiftwebdev.com/blog/serve-webp-images-wordpress/
 * Tested on WordPress 7.1.4, PHP 8.2.12 (GD), 11 November 2026.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter(
	'image_editor_output_format',
	function ( $formats ) {
		// Do nothing if the server cannot write WebP.
		if ( ! wp_image_editor_supports( array( 'mime_type' => 'image/webp' ) ) ) {
			return $formats;
		}
		$formats['image/jpeg'] = 'image/webp';
		$formats['image/png']  = 'image/webp';
		return $formats;
	}
);
