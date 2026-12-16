<?php
/**
 * Framework Name - DevDiggers Framework
 * Framework Description - <code><strong>DevDiggers Framework Plugin</strong></code> is a powerful and flexible framework designed to help developers create WordPress plugins for DevDiggers with ease. It provides a set of tools and features that streamline the development process, allowing for rapid plugin creation and customization.
 * Framework URI - https://devdiggers.com/woocommerce-extensions/
 * Author: DevDiggers
 * Author URI: https://devdiggers.com/
 * Version: 1.3.2
 * DDFW Build: free
 * Text Domain: affiliates-for-woocommerce
 * License: GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-3.0.html
 * Requires at least: 5.0
 * Requires PHP: 7.0
 * Tested up to: 6.x.x
 * Stable tag: 1.3.2
 * Text Domain: affiliates-for-woocommerce
 * Framework Domain Path - /i18n
 *
 * @author  DevDiggers
 * @category Framework
 * @package DevDiggers\Framework
 * @version 1.3.2
 */

defined( 'ABSPATH' ) || exit(); // Exit if accessed directly.

/*
 * Framework version resolver.
 *
 * Every DevDiggers plugin bundles its own copy of the framework and loads it only when no copy is
 * loaded yet, so the plugin that loads first used to win whatever its version. Starting with
 * 1.1.0, the first copy to load looks at the copies of every active plugin and boots the newest.
 *
 * Since 1.3.2 a pro build always boots when any active plugin bundles one. Free builds (the
 * wordpress.org plugins) strip the license, updater, notifications and dependency code that every
 * Pro plugin calls, so a free copy that was merely newer used to take down the Pro plugins with
 * "Class DevDiggers_Notifications not found" or "Call to undefined function
 * ddfw_register_plugin_for_updates()". A newer free copy still adds its newer helpers on top
 * (every helper is function_exists() guarded and the autoloader falls through on a miss).
 *
 * The check also runs when a free copy is booted by an older resolver (one copy of 1.1.0 - 1.3.1
 * loading first), so the fix works as soon as the free plugins ship it, even on sites whose Pro
 * plugins are not updated yet.
 *
 * ponytail: reads the header of each bundled copy once per request (~8 KB each); cache it in a
 * transient if sites ever run dozens of DevDiggers plugins at once.
 */
if ( ! defined( 'DDFW_RESOLVED' ) || ( ! defined( 'DDFW_PRO_CHECKED' ) && 'free' === get_file_data( __FILE__, [ 'build' => 'DDFW Build' ] )['build'] ) ) {
	defined( 'DDFW_RESOLVED' ) || define( 'DDFW_RESOLVED', true );
	defined( 'DDFW_PRO_CHECKED' ) || define( 'DDFW_PRO_CHECKED', true );
	defined( 'DDFW_LOADED' ) || define( 'DDFW_LOADED', true );

	$ddfw_headers   = [
		'version' => 'Version',
		'build'   => 'DDFW Build',
	];
	$ddfw_this_file = wp_normalize_path( __FILE__ );
	$ddfw_copies    = [ $ddfw_this_file => get_file_data( __FILE__, $ddfw_headers ) ];
	$ddfw_active    = (array) get_option( 'active_plugins', [] );

	if ( is_multisite() ) {
		$ddfw_active = array_merge( $ddfw_active, array_keys( (array) get_site_option( 'active_sitewide_plugins', [] ) ) );
	}

	// Folder name read from disk, not written as a string, so a plugin's text domain search and
	// replace over this copy cannot rewrite the path.
	$ddfw_folder = basename( __DIR__ );

	foreach ( array_unique( $ddfw_active ) as $ddfw_plugin ) {
		$ddfw_dir = dirname( $ddfw_plugin );

		if ( '.' === $ddfw_dir ) {
			continue;
		}

		$ddfw_candidate = wp_normalize_path( WP_PLUGIN_DIR . '/' . $ddfw_dir . ( $ddfw_folder === $ddfw_dir ? '' : '/' . $ddfw_folder ) . '/init.php' );

		if ( ! isset( $ddfw_copies[ $ddfw_candidate ] ) && is_readable( $ddfw_candidate ) ) {
			$ddfw_copies[ $ddfw_candidate ] = get_file_data( $ddfw_candidate, $ddfw_headers );
		}
	}

	// Newest copy of each build; the first copy found wins a tie.
	$ddfw_newest = [
		'pro'  => '',
		'free' => '',
	];

	foreach ( $ddfw_copies as $ddfw_candidate => $ddfw_data ) {
		$ddfw_build = 'pro' === $ddfw_data['build'] ? 'pro' : 'free';
		$ddfw_best  = $ddfw_newest[ $ddfw_build ];

		if ( '' === $ddfw_best || version_compare( (string) $ddfw_data['version'], (string) $ddfw_copies[ $ddfw_best ]['version'], '>' ) ) {
			$ddfw_newest[ $ddfw_build ] = $ddfw_candidate;
		}
	}

	$ddfw_resolved_file = $ddfw_newest['pro'] ? $ddfw_newest['pro'] : $ddfw_newest['free'];
	$ddfw_topup_dir     = '';

	if ( $ddfw_newest['pro'] && $ddfw_newest['free'] && version_compare( (string) $ddfw_copies[ $ddfw_newest['free'] ]['version'], (string) $ddfw_copies[ $ddfw_newest['pro'] ]['version'], '>' ) ) {
		$ddfw_topup_dir = trailingslashit( dirname( $ddfw_newest['free'] ) );
	}

	unset( $ddfw_headers, $ddfw_copies, $ddfw_active, $ddfw_folder, $ddfw_plugin, $ddfw_dir, $ddfw_candidate, $ddfw_newest, $ddfw_data, $ddfw_build, $ddfw_best );

	if ( $ddfw_resolved_file !== $ddfw_this_file ) {
		unset( $ddfw_this_file );
		require $ddfw_resolved_file;

		// The booted copy may predate this code, so the top up runs here, not in that copy.
		if ( $ddfw_topup_dir ) {
			require_once $ddfw_topup_dir . 'autoload/autoload.php';
			require_once $ddfw_topup_dir . 'global-functions.php';
		}

		unset( $ddfw_resolved_file, $ddfw_topup_dir );
		return;
	}

	unset( $ddfw_this_file, $ddfw_resolved_file );
}

// Define Constants.
defined( 'DDFW_LOADED' ) || define( 'DDFW_LOADED', true );
defined( 'DDFW_URL' ) || define( 'DDFW_URL', plugin_dir_url( __FILE__ ) );
defined( 'DDFW_FILE' ) || define( 'DDFW_FILE', plugin_dir_path( __FILE__ ) );
defined( 'DDFW_SCRIPT_VERSION' ) || define( 'DDFW_SCRIPT_VERSION', '1.3.2' );
defined( 'DDFW_VERSION' ) || define( 'DDFW_VERSION', '1.3.2' );

// Include the autoloader.
require_once DDFW_FILE . 'autoload/autoload.php';

// Load the framework files.
require_once DDFW_FILE . 'global-functions.php';
require_once DDFW_FILE . 'includes/class-ddfw-plugins-api.php';
// AI & MCP hub: runs on REST and WP-CLI requests too, not only in wp-admin.
require_once DDFW_FILE . 'includes/class-ddfw-mcp.php';

if ( is_admin() ) {
	require_once DDFW_FILE . 'includes/class-ddfw-assets.php';
	require_once DDFW_FILE . 'includes/class-ddfw-admin.php';
	require_once DDFW_FILE . 'includes/class-ddfw-ajax.php';
	require_once DDFW_FILE . 'includes/class-ddfw-review-notice.php';
}

// This pro copy booted over a newer free copy: add the free copy's newer helpers on top.
if ( ! empty( $ddfw_topup_dir ) ) {
	require_once $ddfw_topup_dir . 'autoload/autoload.php';
	require_once $ddfw_topup_dir . 'global-functions.php';
}

load_textdomain( 'affiliates-for-woocommerce', dirname( __FILE__ ) . '/i18n/affiliates-for-woocommerce-' . apply_filters( 'plugin_locale', determine_locale(), 'affiliates-for-woocommerce' ) . '.mo' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Core WordPress hook.
