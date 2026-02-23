<?php
/*
Plugin Name: ACF Demo
Description: Demonstration of third-party plugin dependency using TGM Plugin Activation.
Version: 1.0
Author: Aminah
License: GPLv2 or later
Text Domain: acf-demo
Domain Path: /languages/
*/

defined( 'ABSPATH' ) || exit;

/**
 * Enable ACF early access Step - 3
 */
define( 'ACF_EARLY_ACCESS', '5' );

/**
 * Include required files Step - 1
 */
require_once plugin_dir_path( __FILE__ ) . 'libs/class-tgm-plugin-activation.php';
require_once plugin_dir_path( __FILE__ ) . 'inc/metabox.php';

/**
 * Load plugin textdomain Step - 1
 */
function acfd_bootstrap() {
	load_plugin_textdomain(
		'acf-demo',
		false,
		dirname( plugin_basename( __FILE__ ) ) . '/languages'
	);
}
add_action( 'plugins_loaded', 'acfd_bootstrap' );

/**
 * Register required plugins via TGMPA (copy it) Step - 2
 */
add_action( 'tgmpa_register', 'acfd_register_required_plugins' );

function acfd_register_required_plugins() {

	$plugins = array(
		array(
			'name'     => 'Advanced Custom Fields',
			'slug'     => 'advanced-custom-fields',
			'required' => true,
		),
	);

	$config = array(
		'id'           => 'acf-demo',
		'default_path' => '',
		'menu'         => 'tgmpa-install-plugins',
		'parent_slug'  => 'plugins.php',
		'capability'   => 'manage_options',
		'has_notices'  => true,
		'dismissable'  => true,
		'dismiss_msg'  => '',
		'is_automatic' => false,
		'message'      => '',
	);

	tgmpa( $plugins, $config );
}

/**
 * Hide ACF admin menu Step - 4
 */
add_filter( 'acf/settings/show_admin', '__return_false' );