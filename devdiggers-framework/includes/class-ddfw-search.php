<?php
/**
 * Header search for DevDiggers plugin dashboards.
 *
 * One box in every plugin's header, opened by its button, Ctrl/Cmd + K or "/". It finds:
 * - the plugin's screens and settings tabs (always, from the dashboard's menus);
 * - anything the plugin lists in its search index (settings fields, sub-screens, actions), matched in the browser;
 * - live records from the plugin's search callback and the framework's WooCommerce sources (products, orders, customers).
 *
 * A plugin configures it with the dashboard's `search` argument:
 *
 *     'search' => [
 *         'placeholder' => __( 'Search orders, settings…', 'text-domain' ),
 *         'index'       => callable(): array   Items: [ 'title', 'url', 'group', 'meta', 'keywords' ].
 *         'callback'    => callable( string $term ): array   Groups: [ 'label', 'items' => [ [ 'title', 'url', 'meta' ] ] ].
 *         'sources'     => [ 'products', 'orders', 'customers' ],
 *     ]
 *
 * Every settings field a plugin draws with DDFW_Layout::get_form_section_layout() in a menu tab is found
 * with no code: the framework runs each tab once with drawing off and reads its sections ('settings' => false
 * turns that off). `'search' => false` removes the box. DDFW_Search::from_sections() turns framework settings
 * sections into index items, for settings drawn some other way.
 *
 * @author  DevDiggers
 * @category Framework
 * @package DevDiggers\Framework
 */

namespace DevDiggers\Framework\Includes;

defined( 'ABSPATH' ) || exit();

if ( ! class_exists( 'DDFW_Search' ) ) {
	/**
	 * Header search.
	 */
	class DDFW_Search {
		/**
		 * Live results per group.
		 */
		const LIMIT = 6;

		/**
		 * Dashboards with search, by page slug.
		 *
		 * @var array
		 */
		protected static $dashboards = [];

		/**
		 * Sections read from a settings tab while it runs with drawing off; null when not reading.
		 *
		 * @var array|null
		 */
		protected static $reading = null;

		/**
		 * Register a dashboard.
		 *
		 * @param string $slug Dashboard page slug.
		 * @param array  $args Dashboard arguments.
		 * @return void
		 */
		public static function register( $slug, $args ) {
			if ( isset( $args['search'] ) && false === $args['search'] ) {
				return;
			}

			if ( ! static::$dashboards ) {
				add_action( 'wp_ajax_ddfw_search', [ __CLASS__, 'ajax' ] );
				add_action( 'admin_enqueue_scripts', [ __CLASS__, 'localize' ], 21 );
			}

			static::$dashboards[ $slug ] = $args;
		}

		/**
		 * Whether a dashboard has search.
		 *
		 * @param string $slug Dashboard page slug.
		 * @return bool
		 */
		public static function enabled( $slug ) {
			return isset( static::$dashboards[ $slug ] );
		}

		/**
		 * The search settings of a dashboard.
		 *
		 * @param string $slug Dashboard page slug.
		 * @return array
		 */
		protected static function settings( $slug ) {
			$search = static::$dashboards[ $slug ]['search'] ?? [];

			return wp_parse_args(
				is_array( $search ) ? $search : [],
				[
					'placeholder' => '',
					'index'       => null,
					'callback'    => null,
					'sources'     => [],
					'settings'    => true,
				]
			);
		}

		/**
		 * Whether a dashboard looks anything up on the server as you type.
		 *
		 * @param string $slug Dashboard page slug.
		 * @return bool
		 */
		protected static function live( $slug ) {
			$settings = static::settings( $slug );

			return is_callable( $settings['callback'] ) || array_intersect( (array) $settings['sources'], array_keys( static::sources() ) ) || has_filter( 'ddfw_search_results' );
		}

		/**
		 * Settings for the script, on the dashboard's own pages.
		 *
		 * @return void
		 */
		public static function localize() {
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only routing parameter.
			$slug = isset( $_GET['page'] ) ? sanitize_title( wp_unslash( $_GET['page'] ) ) : '';

			if ( ! static::enabled( $slug ) ) {
				return;
			}

			$settings = static::settings( $slug );
			$name     = wp_strip_all_tags( static::$dashboards[ $slug ]['menu_title'] ?? '' );
			$data     = [
				'page'        => $slug,
				'ajaxUrl'     => admin_url( 'admin-ajax.php' ),
				'nonce'       => wp_create_nonce( 'ddfw_search' ),
				'live'        => (bool) static::live( $slug ),
				'placeholder' => $settings['placeholder'] ? wp_strip_all_tags( $settings['placeholder'] ) : static::placeholder( $name ),
				'i18n'        => [
					'recent'     => __( 'Recent', 'affiliates-for-woocommerce' ),
					'clear'      => __( 'Clear', 'affiliates-for-woocommerce' ),
					'goTo'       => __( 'Go to', 'affiliates-for-woocommerce' ),
					'onThisPage' => __( 'On this page', 'affiliates-for-woocommerce' ),
					'searching'  => __( 'Searching…', 'affiliates-for-woocommerce' ),
					'loading'    => __( 'Loading…', 'affiliates-for-woocommerce' ),
					'failed'     => __( 'Search is not available right now. Reload the page and try again.', 'affiliates-for-woocommerce' ),
					/* translators: %s: what was typed */
					'none'       => __( 'Nothing matches “%s”.', 'affiliates-for-woocommerce' ),
					/* translators: %d: number of results */
					'count'      => __( 'Results: %d', 'affiliates-for-woocommerce' ),
				],
			];

			wp_add_inline_script( DDFW_Assets::$framework_js_handle, 'window.ddfwSearch = ' . wp_json_encode( $data, JSON_HEX_TAG | JSON_HEX_AMP ) . ';', 'before' );
		}

		/**
		 * The default box text: what a plugin search finds without being told.
		 *
		 * @param string $name Plugin menu title.
		 * @return string
		 */
		protected static function placeholder( $name ) {
			/* translators: %s: plugin name */
			return $name ? sprintf( __( 'Search %s screens and settings', 'affiliates-for-woocommerce' ), $name ) : __( 'Search screens and settings', 'affiliates-for-woocommerce' );
		}

		/**
		 * AJAX: `mode=index` returns what the browser matches itself, `mode=find` the live results for a term.
		 *
		 * @return void
		 */
		public static function ajax() {
			check_ajax_referer( 'ddfw_search', 'nonce' );

			$slug = isset( $_GET['page'] ) ? sanitize_title( wp_unslash( $_GET['page'] ) ) : '';

			if ( ! static::enabled( $slug ) ) {
				wp_send_json_error( null, 404 );
			}

			$capability = static::$dashboards[ $slug ]['capability'] ?? ddfw_get_menu_capability();

			if ( ! current_user_can( $capability ) && ! current_user_can( 'manage_options' ) ) {
				wp_send_json_error( null, 403 );
			}

			if ( isset( $_GET['mode'] ) && 'index' === $_GET['mode'] ) {
				wp_send_json_success( static::index( $slug ) );
			}

			$term = isset( $_GET['term'] ) ? sanitize_text_field( wp_unslash( $_GET['term'] ) ) : '';

			wp_send_json_success( static::find( $slug, $term ) );
		}

		/**
		 * Everything the browser matches as you type: screens, settings tabs and the plugin's own index.
		 *
		 * @param string $slug Dashboard page slug.
		 * @return array Items.
		 */
		public static function index( $slug ) {
			$args     = static::$dashboards[ $slug ];
			$settings = static::settings( $slug );
			$screens  = __( 'Screens', 'affiliates-for-woocommerce' );
			$items    = [];

			foreach ( (array) ( $args['menus'] ?? [] ) as $menu => $data ) {
				if ( ! is_array( $data ) || empty( $data['label'] ) ) {
					continue;
				}

				$url     = admin_url( 'admin.php?page=' . $slug . '&menu=' . $menu );
				$items[] = [
					'title' => $data['label'],
					'url'   => $url,
					'group' => $screens,
					'kind'  => 'screen',
				];

				foreach ( (array) ( $data['tabs'] ?? [] ) as $tab => $tab_data ) {
					if ( is_array( $tab_data ) && ! empty( $tab_data['label'] ) ) {
						$items[] = [
							'title' => $tab_data['label'],
							'url'   => $url . '&tab=' . $tab,
							'group' => $screens,
							'meta'  => $data['label'],
							'kind'  => 'screen',
						];
					}
				}
			}

			if ( $settings['settings'] ) {
				$items = array_merge( $items, static::tab_settings( $slug ) );
			}

			if ( is_callable( $settings['index'] ) ) {
				$items = array_merge( $items, (array) call_user_func( $settings['index'] ) );
			}

			/**
			 * Filters what a dashboard's search matches in the browser.
			 *
			 * @since 1.3.0
			 *
			 * @param array  $items Items: title, url, group, meta, keywords.
			 * @param string $slug  Dashboard page slug.
			 */
			$items = apply_filters( 'ddfw_search_index', $items, $slug );
			$out   = [];
			$seen  = [];

			foreach ( $items as $item ) {
				$item = static::clean( $item );

				// The same place reached twice (a menu and its first tab) is listed once.
				if ( $item && ! isset( $seen[ $item['url'] . '|' . $item['title'] ] ) ) {
					$seen[ $item['url'] . '|' . $item['title'] ] = true;
					$out[] = $item;
				}
			}

			return $out;
		}

		/**
		 * Live results for a term.
		 *
		 * @param string $slug Dashboard page slug.
		 * @param string $term What was typed.
		 * @return array Groups.
		 */
		public static function find( $slug, $term ) {
			$term = trim( (string) $term );

			if ( mb_strlen( $term ) < 2 ) {
				return [];
			}

			$settings = static::settings( $slug );
			$groups   = [];
			$sources  = static::sources();

			if ( is_callable( $settings['callback'] ) ) {
				$groups = (array) call_user_func( $settings['callback'], $term );
			}

			foreach ( (array) $settings['sources'] as $source ) {
				if ( isset( $sources[ $source ] ) && ( empty( $sources[ $source ]['capability'] ) || current_user_can( $sources[ $source ]['capability'] ) ) ) {
					$groups[] = [
						'label' => $sources[ $source ]['label'],
						'items' => call_user_func( $sources[ $source ]['callback'], $term ),
					];
				}
			}

			/**
			 * Filters a dashboard's live search results.
			 *
			 * @since 1.3.0
			 *
			 * @param array  $groups Groups: label, items (title, url, meta).
			 * @param string $term   What was typed.
			 * @param string $slug   Dashboard page slug.
			 */
			$groups = apply_filters( 'ddfw_search_results', $groups, $term, $slug );
			$out    = [];

			foreach ( $groups as $group ) {
				$items = array_values( array_filter( array_map( [ __CLASS__, 'clean' ], (array) ( $group['items'] ?? [] ) ) ) );

				if ( $items && ! empty( $group['label'] ) ) {
					$out[] = [
						'label' => wp_strip_all_tags( $group['label'] ),
						'items' => $items,
					];
				}
			}

			return $out;
		}

		/**
		 * Called by DDFW_Layout before it draws a settings form: while a tab is being read, keep its sections
		 * and draw nothing.
		 *
		 * @param array $sections Sections.
		 * @return bool Whether the form was read instead of drawn.
		 */
		public static function reading( $sections ) {
			if ( null === static::$reading ) {
				return false;
			}

			static::$reading = array_merge( static::$reading, array_values( (array) $sections ) );

			return true;
		}

		/**
		 * The settings fields of every menu tab, read by running each tab with drawing off. A tab that fails
		 * or draws its settings some other way adds nothing.
		 *
		 * @param string $slug Dashboard page slug.
		 * @return array Items.
		 */
		protected static function tab_settings( $slug ) {
			$items = [];
			$group = __( 'Settings', 'affiliates-for-woocommerce' );
			// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Tabs read their own menu and tab from the request; set for the read, then put back.
			$saved = $_GET;

			foreach ( (array) ( static::$dashboards[ $slug ]['menus'] ?? [] ) as $menu => $data ) {
				foreach ( (array) ( $data['tabs'] ?? [] ) as $tab => $tab_data ) {
					if ( ! is_array( $tab_data ) || empty( $tab_data['callback'] ) || ! is_callable( $tab_data['callback'] ) ) {
						continue;
					}

					$_GET            = array_merge( $saved, [ 'page' => $slug, 'menu' => $menu, 'tab' => $tab ] );
					static::$reading = [];
					ob_start();

					try {
						call_user_func( $tab_data['callback'] );
					} catch ( \Throwable $e ) {
						static::$reading = [];
					}

					ob_end_clean();

					$items = array_merge(
						$items,
						static::from_sections(
							static::$reading,
							admin_url( 'admin.php?page=' . $slug . '&menu=' . $menu . '&tab=' . $tab ),
							$group,
							wp_strip_all_tags( $tab_data['label'] ?? '' )
						)
					);
				}
			}

			static::$reading = null;
			$_GET            = $saved;
			// phpcs:enable WordPress.Security.NonceVerification.Recommended

			return $items;
		}

		/**
		 * Index items for framework settings sections: one per section heading and one per field.
		 * A field result opens its tab and points at the field.
		 *
		 * @param array  $sections Sections as passed to the framework's field-section template.
		 * @param string $url      The tab the sections are on.
		 * @param string $group    Group label, e.g. "Settings".
		 * @param string $context  Shown beside each result, e.g. the tab name.
		 * @return array Items.
		 */
		public static function from_sections( $sections, $url, $group = '', $context = '' ) {
			$group = $group ? $group : __( 'Settings', 'affiliates-for-woocommerce' );
			$items = [];

			foreach ( (array) $sections as $section ) {
				$heading = wp_strip_all_tags( $section['header']['heading'] ?? '' );

				if ( $heading ) {
					$items[] = [
						'title'    => $heading,
						// Sections without an id are found by their heading.
						'url'      => $url . '#ddfw-search=' . rawurlencode( ! empty( $section['id'] ) ? $section['id'] : 'section:' . $heading ),
						'group'    => $group,
						'meta'     => $context,
						'keywords' => wp_strip_all_tags( $section['header']['description'] ?? '' ),
						'kind'     => 'setting',
					];
				}

				foreach ( (array) ( $section['fields'] ?? [] ) as $field ) {
					$label = wp_strip_all_tags( (string) ( $field['label'] ?? '' ) );

					if ( '' === $label || in_array( $field['type'] ?? '', [ 'hidden', 'html' ], true ) ) {
						continue;
					}

					$spot    = static::field_id( $field ) ?: ( $heading ? 'section:' . $heading : '' );
					$items[] = [
						'title'    => $label,
						// A field without an id (an information row) points at its section, or just its tab.
						'url'      => $url . ( $spot ? '#ddfw-search=' . rawurlencode( $spot ) : '' ),
						'group'    => $group,
						'meta'     => implode( ' › ', array_filter( [ $context, $heading ] ) ),
						'keywords' => wp_strip_all_tags( (string) ( $field['description'] ?? '' ) ),
						'kind'     => 'setting',
					];
				}
			}

			return $items;
		}

		/**
		 * The id DDFW_Form_Field gives a field.
		 *
		 * @param array $field Field arguments.
		 * @return string
		 */
		protected static function field_id( $field ) {
			if ( ! empty( $field['id'] ) ) {
				return $field['id'];
			}

			return trim( str_replace( [ '[', ']', '_' ], [ '-', '', '-' ], (string) ( $field['name'] ?? '' ) ), '-' );
		}

		/**
		 * A result with only the keys the script reads, as plain text and a safe admin URL.
		 *
		 * @param mixed $item Item.
		 * @return array|null
		 */
		protected static function clean( $item ) {
			if ( ! is_array( $item ) || empty( $item['title'] ) || empty( $item['url'] ) ) {
				return null;
			}

			$url = esc_url_raw( $item['url'] );

			if ( ! $url ) {
				return null;
			}

			$out = [
				'title' => html_entity_decode( wp_strip_all_tags( (string) $item['title'] ), ENT_QUOTES, 'UTF-8' ),
				'url'   => $url,
			];

			foreach ( [ 'group', 'meta', 'keywords', 'kind' ] as $key ) {
				if ( ! empty( $item[ $key ] ) ) {
					$out[ $key ] = html_entity_decode( wp_strip_all_tags( (string) $item[ $key ] ), ENT_QUOTES, 'UTF-8' );
				}
			}

			return $out;
		}

		/**
		 * Live sources the framework can search for any WooCommerce plugin.
		 *
		 * @return array
		 */
		protected static function sources() {
			if ( ! function_exists( 'WC' ) ) {
				return [];
			}

			return [
				'products'  => [
					'label'      => __( 'Products', 'affiliates-for-woocommerce' ),
					'capability' => 'edit_products',
					'callback'   => [ __CLASS__, 'find_products' ],
				],
				'orders'    => [
					'label'      => __( 'Orders', 'affiliates-for-woocommerce' ),
					'capability' => 'edit_shop_orders',
					'callback'   => [ __CLASS__, 'find_orders' ],
				],
				'customers' => [
					'label'      => __( 'Customers', 'affiliates-for-woocommerce' ),
					'capability' => 'list_users',
					'callback'   => [ __CLASS__, 'find_customers' ],
				],
			];
		}

		/**
		 * Products and variations by name or SKU.
		 *
		 * @param string $term What was typed.
		 * @return array Items.
		 */
		public static function find_products( $term ) {
			$ids   = \WC_Data_Store::load( 'product' )->search_products( $term, '', true, true, self::LIMIT );
			$items = [];

			foreach ( array_filter( array_map( 'wc_get_product', array_filter( $ids ) ) ) as $product ) {
				/* translators: %s: stock quantity */
				$stock   = $product->managing_stock() ? sprintf( __( '%s in stock', 'affiliates-for-woocommerce' ), wc_stock_amount( $product->get_stock_quantity() ) ) : ( wc_get_product_stock_status_options()[ $product->get_stock_status() ] ?? '' );
				$items[] = [
					'title' => wp_strip_all_tags( $product->get_formatted_name() ),
					'url'   => get_edit_post_link( $product->get_parent_id() ? $product->get_parent_id() : $product->get_id(), 'raw' ),
					'meta'  => $stock,
				];
			}

			return $items;
		}

		/**
		 * Orders by number, customer name or email.
		 *
		 * @param string $term What was typed.
		 * @return array Items.
		 */
		public static function find_orders( $term ) {
			$number = absint( ltrim( $term, '#' ) );
			$ids    = $number ? [ $number ] : [];
			// Names, emails and products need three characters. Newest first: the order tables (HPOS) search and
			// sort in the query; the posts store returns every match, newest has the highest id.
			if ( mb_strlen( $term ) >= 3 ) {
				$hpos  = class_exists( '\Automattic\WooCommerce\Utilities\OrderUtil' ) && \Automattic\WooCommerce\Utilities\OrderUtil::custom_orders_table_usage_is_enabled();
				$found = $hpos
					? wc_get_orders( [ 's' => $term, 'type' => 'shop_order', 'limit' => self::LIMIT * 2, 'orderby' => 'date', 'order' => 'DESC', 'return' => 'ids' ] )
					: (array) \WC_Data_Store::load( 'order' )->search_orders( $term );

				rsort( $found );
				$ids = array_merge( $ids, array_slice( $found, 0, self::LIMIT * 2 ) );
			}
			$items  = [];

			foreach ( array_unique( $ids ) as $id ) {
				$order = wc_get_order( $id );

				if ( ! $order || ! is_a( $order, 'WC_Order' ) || 'shop_order_refund' === $order->get_type() ) {
					continue;
				}

				$items[] = [
					/* translators: 1: order number, 2: customer name */
					'title' => trim( sprintf( __( '#%1$s %2$s', 'affiliates-for-woocommerce' ), $order->get_order_number(), $order->get_formatted_billing_full_name() ) ),
					'url'   => $order->get_edit_order_url(),
					'meta'  => implode( ' · ', array_filter( [ wc_get_order_status_name( $order->get_status() ), wp_strip_all_tags( wc_price( $order->get_total(), [ 'currency' => $order->get_currency() ] ) ), $order->get_date_created() ? $order->get_date_created()->date_i18n( get_option( 'date_format' ) ) : '' ] ) ),
				];

				if ( count( $items ) >= self::LIMIT ) {
					break;
				}
			}

			return $items;
		}

		/**
		 * Customers by name or email.
		 *
		 * @param string $term What was typed.
		 * @return array Items.
		 */
		public static function find_customers( $term ) {
			$items = [];

			foreach ( \WC_Data_Store::load( 'customer' )->search_customers( $term, self::LIMIT ) as $id ) {
				$user = get_userdata( $id );

				if ( $user ) {
					$items[] = [
						'title' => $user->display_name,
						'url'   => get_edit_user_link( $user->ID ),
						'meta'  => $user->user_email,
					];
				}
			}

			return $items;
		}
	}
}
