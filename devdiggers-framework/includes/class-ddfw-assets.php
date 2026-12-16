<?php
/**
 * File for handling assets in the DevDiggers Framework Plugin.
 *
 * @author DevDiggers
 * @version 1.0.0
 * @package DevDiggers\Framework
 */

namespace DevDiggers\Framework\Includes;

defined( 'ABSPATH' ) || exit();

if ( ! class_exists( 'DDFW_Assets' ) ) {
	/**
	 * Class for handling assets related to form fields.
	 */
	class DDFW_Assets {
		/**
		 * The single instance of the class.
		 *
		 * @var DDFW_Assets
		 */
		private static $instance;

		/**
		 * Handle for the framework CSS.
		 *
		 * @var string
		 */
		public static $framework_css_handle = 'ddfw-framework-style';

		/**
		 * Handle for the framework JS.
		 *
		 * @var string
		 */
		public static $framework_js_handle = 'ddfw-framework-script';

		/**
		 * Singleton implementation.
		 *
		 * @return DDFW_Assets
		 */
		public static function instance() {
			return ! is_null( self::$instance ) ? self::$instance : self::$instance = new self();
		}

		/**
		 * Constructor to initialize hooks.
		 */
		public function __construct() {
			add_action( 'admin_enqueue_scripts', [ $this, 'register_styles_and_scripts' ] );

			// WordPress silently skips a script or style whose dependency is not registered. Themes and plugins
			// that replace a shared handle ( select2, wp-color-picker ) would therefore switch the whole
			// framework off, so drop dependencies that are gone right before the queue is printed.
			add_action( 'admin_print_styles', [ $this, 'drop_missing_dependencies' ], 1 );
			add_action( 'admin_print_scripts', [ $this, 'drop_missing_dependencies' ], 1 );
			add_action( 'admin_print_footer_scripts', [ $this, 'drop_missing_dependencies' ], 1 );
		}

		/**
		 * Remove dependencies that are no longer registered from the framework handles.
		 *
		 * The framework scripts guard every call to an optional library ( Select2, the color picker ), so a
		 * missing dependency costs one field type instead of the whole screen.
		 *
		 * @return void
		 */
		public function drop_missing_dependencies() {
			$groups = [
				[ wp_scripts(), [ self::$framework_js_handle, 'ddfw-dashboard-analytics-script' ] ],
				[ wp_styles(), [ self::$framework_css_handle, 'ddfw-dashboard-analytics-style' ] ],
			];

			foreach ( $groups as $group ) {
				list( $assets, $handles ) = $group;

				foreach ( $handles as $handle ) {
					if ( empty( $assets->registered[ $handle ] ) ) {
						continue;
					}

					$dependencies = array_filter(
						(array) $assets->registered[ $handle ]->deps,
						function ( $dependency ) use ( $assets ) {
							return isset( $assets->registered[ $dependency ] );
						}
					);

					$assets->registered[ $handle ]->deps = array_values( $dependencies );
				}
			}
		}

		/**
		 * Register styles and scripts for the fields.
		 * 
		 * @return void
		 */
		public function register_styles_and_scripts() {
			// The framework depends on its own handle: themes and plugins ( MyListing, WooCommerce ) register or
			// replace the generic 'select2' one, and a script depending on a missing handle never loads.
			wp_register_style( 'ddfw-select2', DDFW_URL . 'assets/css/select2.css', [], filemtime( DDFW_FILE . 'assets/css/select2.css' ) );
			wp_register_script( 'ddfw-select2', DDFW_URL . 'assets/js/select2.js', [], filemtime( DDFW_FILE . 'assets/js/select2.js' ) , true );

			// Plugins without WooCommerce ( FluentCart, WCFM ) still depend on the generic handle: provide it
			// only when no one else has.
			if ( ! wp_style_is( 'select2', 'registered' ) ) {
				wp_register_style( 'select2', DDFW_URL . 'assets/css/select2.css', [], filemtime( DDFW_FILE . 'assets/css/select2.css' ) );
			}

			if ( ! wp_script_is( 'select2', 'registered' ) ) {
				wp_register_script( 'select2', DDFW_URL . 'assets/js/select2.js', [], filemtime( DDFW_FILE . 'assets/js/select2.js' ) , true );
			}

			wp_register_style( self::$framework_css_handle, DDFW_URL . 'assets/css/framework.css', [ 'ddfw-select2' ], filemtime( DDFW_FILE . 'assets/css/framework.css' ) );
			wp_register_script( self::$framework_js_handle, DDFW_URL . 'assets/js/framework.js', [ 'jquery', 'ddfw-select2', 'wp-color-picker', 'wp-mediaelement' ], filemtime( DDFW_FILE . 'assets/js/framework.js' ) , true );

			// Shared analytics dashboard assets (enqueued on demand by DDFW_Dashboard).
			wp_register_script( 'ddfw-chart-js', DDFW_URL . 'assets/js/chart.js', [], self::asset_version( 'assets/js/chart.js' ), true );
			wp_register_style( 'ddfw-dashboard-analytics-style', DDFW_URL . 'assets/css/dashboard-analytics.css', [ self::$framework_css_handle ], self::asset_version( 'assets/css/dashboard-analytics.css' ) );
			wp_register_script( 'ddfw-dashboard-analytics-script', DDFW_URL . 'assets/js/dashboard-analytics.js', [ 'jquery', 'ddfw-chart-js', self::$framework_js_handle ], self::asset_version( 'assets/js/dashboard-analytics.js' ), true );

			// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only admin page routing parameter.
			if ( ! empty( $_GET['page'] ) && in_array( sanitize_text_field( wp_unslash( $_GET['page'] ) ), [ 'devdiggers-plugins', 'devdiggers-extensions', 'devdiggers-mcp' ], true ) ) {
				wp_enqueue_style( 'ddfw-dashboard-style', DDFW_URL . 'assets/css/dashboard.css', [], filemtime( DDFW_FILE . 'assets/css/dashboard.css' ) );
				wp_enqueue_script( 'ddfw-dashboard-script', DDFW_URL . 'assets/js/dashboard.js', [], filemtime( DDFW_FILE . 'assets/js/dashboard.js' ) , true );

				wp_localize_script(
					'ddfw-dashboard-script',
					'ddfwDashboardObject',
					[
						'ajax' => [
							'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
							'ajaxNonce' => wp_create_nonce( 'ddfw-nonce' ),
						],
						'i18n' => [
							'subscribing'         => esc_html__( 'Subscribing...', 'affiliates-for-woocommerce' ),
							'subscribe'           => esc_html__( 'Subscribe', 'affiliates-for-woocommerce' ),
							'subscriptionSuccess' => esc_html__( 'Thank you for subscribing!', 'affiliates-for-woocommerce' ),
							'subscriptionError'   => esc_html__( 'An error occurred. Please try again.', 'affiliates-for-woocommerce' ),
						],
					]
				);
			}

			// Get current DevDiggers plugin dynamically
			$devdiggers_plugin = $this->get_current_devdiggers_plugin();

			wp_localize_script(
				self::$framework_js_handle,
				'ddfwFrameworkObject',
				[
					'ajax' => [
						'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
						'ajaxNonce' => wp_create_nonce( 'ddfw-nonce' ),
					],
					'i18n' => [
						'selectImage'         => esc_html__( 'Select Image', 'affiliates-for-woocommerce' ),
						'useImage'            => esc_html__( 'Use Image', 'affiliates-for-woocommerce' ),
						'pleaseEnter'         => esc_html__( 'Please enter', 'affiliates-for-woocommerce' ),
						'moreCharacter'       => esc_html__( 'or more character', 'affiliates-for-woocommerce' ),
						'noResult'            => esc_html__( 'No result Found', 'affiliates-for-woocommerce' ),
						'deleteConfirm'       => esc_html__( 'Are you sure you want to delete?', 'affiliates-for-woocommerce' ),
						'dismiss'             => esc_html__( 'Dismiss', 'affiliates-for-woocommerce' ),
						'selectDate'          => esc_html__( 'Select date', 'affiliates-for-woocommerce' ),
						'selectDateTime'      => esc_html__( 'Select date and time', 'affiliates-for-woocommerce' ),
						'now'                 => esc_html__( 'Now', 'affiliates-for-woocommerce' ),
						'done'                => esc_html__( 'Done', 'affiliates-for-woocommerce' ),
						'time'                => esc_html__( 'Time', 'affiliates-for-woocommerce' ),
						'hour'                => esc_html__( 'Hour', 'affiliates-for-woocommerce' ),
						'minute'              => esc_html__( 'Minute', 'affiliates-for-woocommerce' ),
						'today'               => esc_html__( 'Today', 'affiliates-for-woocommerce' ),
						'clear'               => esc_html__( 'Clear', 'affiliates-for-woocommerce' ),
						'previousMonth'       => esc_html__( 'Previous month', 'affiliates-for-woocommerce' ),
						'nextMonth'           => esc_html__( 'Next month', 'affiliates-for-woocommerce' ),
						'replaceImage'        => esc_html__( 'Replace', 'affiliates-for-woocommerce' ),
						'uploadImage'         => esc_html__( 'Upload image', 'affiliates-for-woocommerce' ),
					],
					'startOfWeek'       => (int) get_option( 'start_of_week', 1 ),
					'site_url'          => site_url(),
					'devdiggers_plugin' => $devdiggers_plugin,
				]
			);
		}

		/**
		 * Resolve an asset version, falling back to the framework version if the file is absent.
		 *
		 * @param string $relative_path Path relative to the framework root.
		 * @return string|int Version string.
		 */
		private static function asset_version( $relative_path ) {
			$path = DDFW_FILE . $relative_path;

			return file_exists( $path ) ? filemtime( $path ) : DDFW_VERSION;
		}

		/**
		 * Get current DevDiggers plugin dynamically
		 *
		 * @return array
		 */
		private function get_current_devdiggers_plugin() {
			$plugin = [];
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only admin page routing parameter.
			$current_page = ! empty( $_GET['page'] ) ? sanitize_text_field( wp_unslash( $_GET['page'] ) ) : '';

			if ( strpos( $current_page, 'dd' ) !== false ) {
				$prefix = str_replace( '-dashboard', '', $current_page );

				// Only Pro plugins register for updates with a license key. A free DevDiggers plugin
				// served by this (pro) framework copy has none, so it must not be sent to a License
				// tab it does not have.
				// The free build strips the updater, and this helper with it.
				$updater     = function_exists( 'ddfw_get_plugin_updater' ) ? ddfw_get_plugin_updater() : null;
				$license_key = '_' . $prefix . '_purchase_code';

				if ( ! $updater || ! in_array( $license_key, array_column( $updater->get_registered_plugins(), 'license_option_key' ), true ) ) {
					return $plugin;
				}

				$plugin = [
					'page_slug'          => $current_page,
					'configuration_menu' => 'configuration',
					'plugin_prefix'      => $prefix,
				];
			}

			return $plugin;
		}
	}
}

DDFW_Assets::instance();
