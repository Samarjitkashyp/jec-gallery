<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * @package JEC_Gallery
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'jec_gallery_settings' );
