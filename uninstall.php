<?php
/**
 * Remove the plugin settings when the plugin is deleted.
 *
 * @package VelvetLeapGladeLogin
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'vlgl_settings' );
