<?php
/**
 * Plugin Name:       Velvet Leap Glade Login
 * Plugin URI:        https://github.com/velvetleap/glade-login
 * Description:       A minimalist, customizable WordPress login page with animated butterflies that flutter, rest on the form and flee from your mouse or finger.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Velvet Leap
 * Author URI:        https://github.com/velvetleap
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       velvet-leap-glade-login
 * Domain Path:       /languages
 *
 * Copyright (C) 2026 Mattia Scudellaro
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 2 of the License, or
 * (at your option) any later version.
 *
 * @package VelvetLeapGladeLogin
 */

defined( 'ABSPATH' ) || exit;

define( 'VLGL_VERSION', '1.0.0' );
define( 'VLGL_FILE', __FILE__ );
define( 'VLGL_DIR', plugin_dir_path( __FILE__ ) );
define( 'VLGL_URL', plugin_dir_url( __FILE__ ) );

require_once VLGL_DIR . 'includes/class-vlgl-settings.php';
require_once VLGL_DIR . 'includes/class-vlgl-login.php';
require_once VLGL_DIR . 'includes/class-vlgl-admin.php';

/**
 * Load the bundled translations (Italian is included).
 */
function vlgl_load_textdomain() {
	// phpcs:ignore PluginCheck.CodeAnalysis.DiscouragedFunctions.load_plugin_textdomainFound -- Bundled translations.
	load_plugin_textdomain( 'velvet-leap-glade-login', false, dirname( plugin_basename( VLGL_FILE ) ) . '/languages' );
}
add_action( 'init', 'vlgl_load_textdomain' );

/**
 * Boot the plugin.
 */
function vlgl_boot() {
	( new VLGL_Login() )->register();
	if ( is_admin() ) {
		( new VLGL_Admin() )->register();
	}
}
add_action( 'plugins_loaded', 'vlgl_boot' );

/**
 * Add a "Settings" link on the Plugins screen.
 *
 * @param string[] $links Existing action links.
 * @return string[]
 */
function vlgl_action_links( $links ) {
	$url = admin_url( 'options-general.php?page=velvet-leap-glade-login' );
	array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'velvet-leap-glade-login' ) . '</a>' );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'vlgl_action_links' );
