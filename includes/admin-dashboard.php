<?php
/**
 * admin-dashboard.php
 * 
 * @author DevDiggers
 * @version 1.0.0
 * This file handles all admin end dashboard management.
 */

namespace DDWCAffiliates\Includes;

use DevDiggers\Framework\Includes\DDFW_Plugin_Dashboard;
use DevDiggers\Framework\Includes\DDFW_SVG;
use DDWCAffiliates\Templates\Admin;
use DDWCAffiliates\Helper\Affiliate\DDWCAF_Affiliate_Helper;
use DDWCAffiliates\Helper\Error\DDWCAF_Error_Helper;

defined( 'ABSPATH' ) || exit();

if ( ! class_exists( 'DDWCAF_Admin_Dashboard' ) ) {
    /**
     * Admin Dashboard Class
     */
    class DDWCAF_Admin_Dashboard {
        /**
         * Error Helper Trait
         */
        use DDWCAF_Error_Helper;
        /**
         * Configuration Variable
         *
         * @var array
         */
        protected $ddwcaf_configuration;

        /**
         * Affiliate Variable
         *
         * @var object
         */
        protected $affiliate_helper;

        /**
         * Dashboard Variable
         *
         * @var DDFW_Plugin_Dashboard
         */
        protected $dashboard;

        /**
         * Construct
         * 
         * @param array $ddwcaf_configuration
         */
        public function __construct( $ddwcaf_configuration ) {
            $this->ddwcaf_configuration = $ddwcaf_configuration;
            $this->affiliate_helper     = new DDWCAF_Affiliate_Helper( $ddwcaf_configuration );
            $this->ddwcaf_add_dashboard_menu();
            add_action( 'admin_enqueue_scripts', [ $this, 'ddwcaf_enqueue_admin_scripts' ] );
			add_filter( 'admin_footer_text', [ $this, 'ddwcaf_set_admin_footer_text' ], 99 );
        }

        /**
         * The plugin logo, shared by the dashboard header and the DevDiggers AI & MCP hub.
         *
         * @return string SVG markup.
         */
        public static function ddwcaf_get_logo() {
            ob_start();
            ?>
            <svg width="30" height="30" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="16" cy="16" r="15" fill="#eef2ff"/>
                <circle cx="16" cy="11" r="3.5" fill="#0256ff"/>
                <path d="M9 22C9 19.7909 10.7909 18 13 18H19C21.2091 18 23 19.7909 23 22V24H9V22Z" fill="#0256ff"/>
                <path d="M16 18V14M13 18L11 16M19 18L21 16" stroke="#0256ff" stroke-width="1.5" stroke-linecap="round"/>
                <circle cx="10" cy="15" r="2.5" fill="#0256ff" fill-opacity="0.5"/>
                <circle cx="22" cy="15" r="2.5" fill="#0256ff" fill-opacity="0.5"/>
            </svg>
            <?php
            return ob_get_clean();
        }

        /**
         * Add Admin menu function
         *
         * @return void
         */
        public function ddwcaf_add_dashboard_menu() {
            $plugin_name = self::ddwcaf_get_logo() . ' ' . esc_html__( 'Affiliates', 'affiliates-for-woocommerce' );

            $args = [
                'page_title'              => esc_html__( 'Affiliates for WooCommerce', 'affiliates-for-woocommerce' ),
                'menu_title'              => esc_html__( 'Affiliates', 'affiliates-for-woocommerce' ),
                'slug'                    => 'ddwcaf-dashboard',
                'plugin_name'             => $plugin_name,
                'screen_options_callback' => [ $this, 'add_screen_options' ],
                'search'                  => [
                    'placeholder' => esc_html__( 'Search affiliates, commissions, payouts and settings', 'affiliates-for-woocommerce' ),
                    'index'       => [ $this, 'ddwcaf_search_index' ],
                    'callback'    => [ $this, 'ddwcaf_search_find' ],
                    'sources'     => [ 'orders' ],
                ],
                'upgrade_url'             => 'https://devdiggers.com/product/woocommerce-affiliates/?utm_source=plugin-dashboard&utm_medium=upgrade-link&utm_campaign=affiliates-for-woocommerce',
                'menus'                   => [
                    'dashboard'      => [
                        'label'    => esc_html__( 'Dashboard', 'affiliates-for-woocommerce' ),
                        'callback' => [ $this, 'ddwcaf_get_dashboard' ],
                        'layout'   => 'full-width',
                    ],
                    'affiliates'     => [
                        'label'    => esc_html__( 'Affiliates', 'affiliates-for-woocommerce' ),
                        'callback' => [ $this, 'ddwcaf_get_affiliates_list' ],
                        'layout'   => 'full-width',
                    ],
                    'commissions'    => [
                        'label'    => esc_html__( 'Commissions', 'affiliates-for-woocommerce' ),
                        'callback' => [ $this, 'ddwcaf_get_commissions_list' ],
                        'layout'   => 'full-width',
                    ],
                    'payouts'        => [
                        'label'    => esc_html__( 'Payouts', 'affiliates-for-woocommerce' ),
                        'callback' => [ $this, 'ddwcaf_get_payouts_list' ],
                        'layout'   => 'full-width',
                    ],
                    'top-products'   => [
                        'label'    => esc_html__( 'Top Products', 'affiliates-for-woocommerce' ),
                        'callback' => [ $this, 'ddwcaf_get_top_products_list' ],
                        'layout'   => 'full-width',
                    ],
                    'visits'         => [
                        'label'    => esc_html__( 'Visits', 'affiliates-for-woocommerce' ),
                        'callback' => [ $this, 'ddwcaf_get_visits_list' ],
                        'layout'   => 'full-width',
                    ],
                    'fraud'          => [
                        'label'    => esc_html__( 'Fraud', 'affiliates-for-woocommerce' ),
                        'callback' => [ $this, 'ddwcaf_get_fraud_report' ],
                        'layout'   => 'full-width',
                    ],
                    'reports'         => [
                        'label'    => esc_html__( 'Reports', 'affiliates-for-woocommerce' ),
                        'callback' => [ $this, 'ddwcaf_get_reports' ],
                        'layout'   => 'full-width',
                    ],
                    'rules'          => [
                        'label'    => esc_html__( 'Rules', 'affiliates-for-woocommerce' ),
                        'callback' => [ $this, 'ddwcaf_get_rules_template' ],
                        'layout'   => 'full-width',
                    ],
                    'registration-fields' => [
                        'label'    => esc_html__( 'Registration Fields', 'affiliates-for-woocommerce' ),
                        'callback' => [ $this, 'ddwcaf_get_affiliate_registration_fields_list' ],
                        'layout'   => 'full-width',
                    ],
                    'creatives'      => [
                        'label'    => esc_html__( 'Creatives', 'affiliates-for-woocommerce' ),
                        'callback' => [ $this, 'ddwcaf_get_creatives_list' ],
                        'layout'   => 'full-width',
                    ],
                    'configuration'  => [
                        'label'    => esc_html__( 'Configuration', 'affiliates-for-woocommerce' ),
                        'layout'   => 'sidebar',
                        'tabs'     => [
                            'general'     => [
                                'label'    => esc_html__( 'General', 'affiliates-for-woocommerce' ),
                                'icon'     => DDFW_SVG::get_svg_icon(
                                    'general',
                                    true,
                                    [ 'size' => 18 ]
                                ),
                                'callback' => [ $this, 'ddwcaf_get_general_configuration_template' ],
                            ],
                            'referrals'   => [
                                'label'    => esc_html__( 'Referrals', 'affiliates-for-woocommerce' ),
                                'icon'     => DDFW_SVG::get_svg_icon(
                                    'referrals',
                                    true,
                                    [ 'size' => 18 ]
                                ),
                                'callback' => [ $this, 'ddwcaf_get_referrals_configuration_template' ],
                            ],
                            'fraud'       => [
                                'label'    => esc_html__( 'Fraud Prevention', 'affiliates-for-woocommerce' ),
                                'icon'     => DDFW_SVG::get_svg_icon(
                                    'fraud',
                                    true,
                                    [ 'size' => 18 ]
                                ),
                                'callback' => [ $this, 'ddwcaf_get_fraud_configuration_template' ],
                            ],
                            'commissions' => [
                                'label'    => esc_html__( 'Commissions', 'affiliates-for-woocommerce' ),
                                'icon'     => DDFW_SVG::get_svg_icon(
                                    'commissions',
                                    true,
                                    [ 'size' => 18 ]
                                ),
                                'callback' => [ $this, 'ddwcaf_get_commissions_configuration_template' ],
                            ],
                            'payouts'     => [
                                'label'    => esc_html__( 'Payouts', 'affiliates-for-woocommerce' ),
                                'icon'     => DDFW_SVG::get_svg_icon(
                                    'payouts',
                                    true,
                                    [ 'size' => 18 ]
                                ),
                                'callback' => [ $this, 'ddwcaf_get_payouts_configuration_template' ],
                            ],
                            'shortcodes'  => [
                                'label'    => esc_html__( 'Shortcodes', 'affiliates-for-woocommerce' ),
                                'icon'     => DDFW_SVG::get_svg_icon(
                                    'shortcodes',
                                    true,
                                    [ 'size' => 18 ]
                                ),
                                'callback' => [ $this, 'ddwcaf_get_shortcodes_configuration_template' ],
                            ],
                            'social-promotion' => [
                                'label'    => esc_html__( 'Social Promotion', 'affiliates-for-woocommerce' ),
                                'icon'     => DDFW_SVG::get_svg_icon(
                                    'social',
                                    true,
                                    [ 'size' => 18 ]
                                ),
                                'callback' => [ $this, 'ddwcaf_get_social_promotion_configuration_template' ],
                            ],
                            'emails'      => [
                                'label'    => esc_html__( 'Emails', 'affiliates-for-woocommerce' ),
                                'icon'     => DDFW_SVG::get_svg_icon(
                                    'emails',
                                    true,
                                    [ 'size' => 18 ]
                                ),
                                'callback' => [ $this, 'ddwcaf_get_emails_configuration_template' ],
                            ],
                            'endpoints'   => [
                                'label'    => esc_html__( 'Endpoints', 'affiliates-for-woocommerce' ),
                                'icon'     => DDFW_SVG::get_svg_icon(
                                    'endpoints',
                                    true,
                                    [ 'size' => 18 ]
                                ),
                                'callback' => [ $this, 'ddwcaf_get_endpoints_configuration_template' ],
                            ],
                            'layout'      => [
                                'label'    => esc_html__( 'Layout', 'affiliates-for-woocommerce' ),
                                'icon'     => DDFW_SVG::get_svg_icon(
                                    'layout',
                                    true,
                                    [ 'size' => 18 ]
                                ),
                                'callback' => [ $this, 'ddwcaf_get_layout_configuration_template' ],
                            ],
                        ],
                    ],
                ],
            ];
            $this->dashboard = new DDFW_Plugin_Dashboard( $args );

            do_action( 'ddwcaf_admin_menu_action' );
        }

		/**
		 * What the header search matches in the browser: the actions that start something.
		 *
		 * @return array Items for the framework search.
		 */
		public function ddwcaf_search_index() {
			if ( ! current_user_can( 'create_users' ) ) {
				return [];
			}

			return [
				[
					'title'    => __( 'Add an affiliate', 'affiliates-for-woocommerce' ),
					'url'      => admin_url( 'user-new.php?ddwcaf-add-affiliate=1' ),
					'group'    => __( 'Actions', 'affiliates-for-woocommerce' ),
					'keywords' => __( 'new create add partner referrer user', 'affiliates-for-woocommerce' ),
				],
			];
		}

		/**
		 * Live records for the header search: affiliates by name, email or ID; commissions by ID or order; payouts by
		 * ID, transaction ID or affiliate.
		 *
		 * @param string $term What was typed.
		 * @return array Groups.
		 */
		public function ddwcaf_search_find( $term ) {
			global $wpdb;

			if ( ! current_user_can( ddfw_get_menu_capability() ) && ! current_user_can( 'manage_options' ) ) {
				return [];
			}

			$limit  = \DevDiggers\Framework\Includes\DDFW_Search::LIMIT;
			$number = absint( ltrim( $term, '#' ) );
			$like   = '%' . $wpdb->esc_like( $term ) . '%';
			$base   = 'admin.php?page=ddwcaf-dashboard&menu=';
			$format = get_option( 'date_format' );
			$groups = [];

			// Affiliates.
			$ids   = $number ? [ $number ] : [];
			$ids   = array_merge( $ids, get_users( [ 'role' => 'ddwcaf_affiliate', 'number' => $limit, 'fields' => 'ID', 'orderby' => 'ID', 'order' => 'DESC', 'search' => '*' . $term . '*', 'search_columns' => [ 'user_login', 'user_email', 'user_nicename', 'display_name' ] ] ) );
			$items = [];

			foreach ( array_unique( array_map( 'absint', $ids ) ) as $id ) {
				$user = get_userdata( $id );

				if ( ! $user || ! in_array( 'ddwcaf_affiliate', (array) $user->roles, true ) ) {
					continue;
				}

				$items[] = [
					'title' => $user->display_name,
					'url'   => admin_url( $base . 'affiliates&action=view&id=' . $id ),
					'meta'  => implode( ' · ', [ $user->user_email, $this->affiliate_helper->ddwcaf_get_translation( $this->affiliate_helper->ddwcaf_get_affiliate_status( $id ) ) ] ),
				];

				if ( count( $items ) >= $limit ) {
					break;
				}
			}

			$groups[] = [
				'label' => __( 'Affiliates', 'affiliates-for-woocommerce' ),
				'items' => $items,
			];

			// Commissions, by their own ID or their order's.
			if ( $number ) {
				$helper = new \DDWCAffiliates\Helper\Commission\DDWCAF_Commission_Helper( $this->ddwcaf_configuration );
				$items  = [];
				$rows   = $wpdb->get_results( $wpdb->prepare( "SELECT id, affiliate_id, order_id, commission, status, created_at FROM {$wpdb->prefix}ddwcaf_commissions WHERE id = %d OR order_id = %d ORDER BY id DESC LIMIT %d", $number, $number, $limit ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- Plugin table, read only.

				foreach ( $rows as $row ) {
					$user    = get_userdata( $row->affiliate_id );
					$items[] = [
						/* translators: 1: commission ID, 2: order number */
						'title' => sprintf( __( 'Commission #%1$s, order #%2$s', 'affiliates-for-woocommerce' ), $row->id, $row->order_id ),
						'url'   => admin_url( $base . 'commissions&s=' . $row->id ),
						'meta'  => implode( ' · ', array_filter( [ $user ? $user->display_name : '', $helper->ddwcaf_get_translation( $row->status ), wp_strip_all_tags( wc_price( $row->commission ) ), mysql2date( $format, $row->created_at ) ] ) ),
					];
				}

				$groups[] = [
					'label' => __( 'Commissions', 'affiliates-for-woocommerce' ),
					'items' => $items,
				];
			}

			// Payouts.
			$helper = new \DDWCAffiliates\Helper\Payout\DDWCAF_Payout_Helper( $this->ddwcaf_configuration );
			$items  = [];
			$rows   = $wpdb->get_results( $wpdb->prepare( "SELECT payouts.id, payouts.amount, payouts.status, payouts.created_at, users.display_name FROM {$wpdb->prefix}ddwcaf_payouts AS payouts LEFT JOIN {$wpdb->users} AS users ON users.ID = payouts.affiliate_id WHERE payouts.id = %d OR payouts.transaction_id = %s OR users.display_name LIKE %s OR users.user_email LIKE %s ORDER BY payouts.id DESC LIMIT %d", $number, $term, $like, $like, $limit ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- Plugin table, read only.

			foreach ( $rows as $row ) {
				$items[] = [
					/* translators: %s: payout ID */
					'title' => sprintf( __( 'Payout #%s', 'affiliates-for-woocommerce' ), $row->id ),
					'url'   => admin_url( $base . 'payouts&tab=manage&id=' . $row->id ),
					'meta'  => implode( ' · ', array_filter( [ $row->display_name, $helper->ddwcaf_get_translation( $row->status ), wp_strip_all_tags( wc_price( $row->amount ) ), mysql2date( $format, $row->created_at ) ] ) ),
				];
			}

			$groups[] = [
				'label' => __( 'Payouts', 'affiliates-for-woocommerce' ),
				'items' => $items,
			];

			return $groups;
		}

        /**
         * Add screen options function
         *
         * @return void
         */
        public function add_screen_options() {
            global $myListTable;

            $current_menu = ! empty( $_GET['menu'] ) ? sanitize_title( wp_unslash( $_GET['menu'] ) ) : 'dashboard';

            $args = [
                'default'  => 20,
                'hidden'   => 'id',
                'sanitize' => 'intval',
            ];

            switch ( $current_menu ) {
                case 'affiliates':
                    $args['label']  = esc_html__( 'Affiliates Per Page', 'affiliates-for-woocommerce' );
                    $args['option'] = 'ddwcaf_affiliates_per_page';
                    $myListTable    = new Admin\Affiliates\DDWCAF_Affiliates_List_Template( $this->ddwcaf_configuration );
                    break;
                case 'commissions':
                    $args['label']  = esc_html__( 'Commissions Per Page', 'affiliates-for-woocommerce' );
                    $args['option'] = 'ddwcaf_commissions_per_page';
                    $myListTable    = new Admin\Commissions\DDWCAF_Commissions_List_Template( $this->ddwcaf_configuration );
                    break;
                case 'payouts':
                    $args['label']  = esc_html__( 'Payouts Per Page', 'affiliates-for-woocommerce' );
                    $args['option'] = 'ddwcaf_payouts_per_page';
                    $myListTable    = new Admin\Payouts\DDWCAF_Payouts_List_Template( $this->ddwcaf_configuration );
                    break;
                case 'top-products':
                    $args['label']  = esc_html__( 'Top Products Per Page', 'affiliates-for-woocommerce' );
                    $args['option'] = 'ddwcaf_top_products_per_page';
                    $myListTable    = new Admin\Top_Products\DDWCAF_Top_Products_List_Template( $this->ddwcaf_configuration );
                    break;
                case 'visits':
                    $args['label']  = esc_html__( 'Visits Per Page', 'affiliates-for-woocommerce' );
                    $args['option'] = 'ddwcaf_visits_per_page';
                    $myListTable    = new Admin\Visits\DDWCAF_Visits_List_Template( $this->ddwcaf_configuration );
                    break;
                case 'registration-fields':
                    $args['label']  = esc_html__( 'Registration Fields Per Page', 'affiliates-for-woocommerce' );
                    $args['option'] = 'ddwcaf_affiliates_registration_fields_per_page';
                    $myListTable    = new Admin\Registration\DDWCAF_Affiliate_Registration_Fields_Template( $this->ddwcaf_configuration );
                    break;
            }

            if ( ! empty( $args['option'] ) ) {
                add_screen_option( 'per_page', $args );
            }
        }

        /**
		 * Dashboard Submenu
		 *
		 * @return void
		 */
        public function ddwcaf_get_dashboard() {
            new Admin\Dashboard\DDWCAF_Dashboard_Template( $this->ddwcaf_configuration );
        }

        /**
		 * Reports Submenu
		 *
		 * @return void
		 */
        public function ddwcaf_get_reports() {
            ddfw_upgrade_to_pro_section(
                [
                    'image_url'     => DDWCAF_PLUGIN_URL . 'assets/images/pro-pages/reports.webp',
                    'heading'       => esc_html__( 'Affiliate Reports in One Place', 'affiliates-for-woocommerce' ),
                    'description'   => esc_html__( 'The Dashboard shows your program at a glance. Upgrade to Pro for one Reports page with every affiliate figure, compared with an earlier period and exportable to CSV.', 'affiliates-for-woocommerce' ),
                    'list_features' => [
                        esc_html__( 'Referral sales, commission, orders, visits and conversion rate against the previous period or last year', 'affiliates-for-woocommerce' ),
                        esc_html__( 'Top affiliates, products, traffic sources and landing pages', 'affiliates-for-woocommerce' ),
                        esc_html__( 'Commission by status and paid out by payout method', 'affiliates-for-woocommerce' ),
                        esc_html__( 'Busiest weekday and hour for referral visits', 'affiliates-for-woocommerce' ),
                        esc_html__( 'Unpaid and flagged commission that needs your attention', 'affiliates-for-woocommerce' ),
                        esc_html__( 'Filter by date range and affiliate, with CSV exports', 'affiliates-for-woocommerce' ),
                    ],
                    'upgrade_url'   => 'https://devdiggers.com/product/woocommerce-affiliates/?utm_source=Affiliates for WooCommerce Plugin&utm_medium=Plugin Reports Page&utm_campaign=Affiliates for WooCommerce Pro',
                ]
            );
        }

        /**
		 * Fraud Report Submenu
		 *
		 * @return void
		 */
        public function ddwcaf_get_fraud_report() {
            ddfw_upgrade_to_pro_section(
                [
                    'image_url'     => DDWCAF_PLUGIN_URL . 'assets/images/pro-pages/fraud-report.webp',
                    'heading'       => esc_html__( 'See Every Referral the Fraud Checks Caught', 'affiliates-for-woocommerce' ),
                    'description'   => esc_html__( 'Upgrade to Pro for a Fraud report that shows which affiliates trip the self referral checks most and which orders were refused, so you can act before a payout goes out.', 'affiliates-for-woocommerce' ),
                    'list_features' => [
                        esc_html__( 'Flagged, rejected and refused referrals counted per affiliate', 'affiliates-for-woocommerce' ),
                        esc_html__( 'The latest refused orders with the reason for each', 'affiliates-for-woocommerce' ),
                        esc_html__( 'One click to review the flagged commissions', 'affiliates-for-woocommerce' ),
                    ],
                    'upgrade_url'   => 'https://devdiggers.com/product/woocommerce-affiliates/?utm_source=Affiliates for WooCommerce Plugin&utm_medium=Plugin Fraud Page&utm_campaign=Affiliates for WooCommerce Pro',
                ]
            );
        }

        /**
		 * Status tabs above a list, each with the number of rows it holds under the current search
		 * and filters, as the other DevDiggers plugins show them. A tab keeps those filters, so
		 * opening it lists the rows it counted.
		 *
		 * @param array    $shows Status => label; '' is All.
		 * @param callable $count The list helper's count function, given the list's args.
		 * @return void
		 */
        protected function ddwcaf_print_status_views( $shows, $count ) {
            // phpcs:disable WordPress.Security.NonceVerification.Recommended -- Read-only list filters.
            $query   = [];
            $args    = [];
            $current = ! empty( $_GET[ 'show' ] ) ? sanitize_text_field( wp_unslash( $_GET[ 'show' ] ) ) : '';
            $filters = [
                's'            => 'search',
                'affiliate-id' => 'affiliate_id',
                'payout-id'    => 'payout_id',
                'product-id'   => 'product_id',
                'from-date'    => 'from_date',
                'end-date'     => 'end_date',
            ];

            foreach ( $filters as $param => $arg ) {
                if ( ! empty( $_GET[ $param ] ) && is_string( $_GET[ $param ] ) ) {
                    $query[ $param ] = sanitize_text_field( wp_unslash( $_GET[ $param ] ) );
                    $args[ $arg ]    = $query[ $param ];
                }
            }
            // phpcs:enable

            $base = add_query_arg(
                [
                    'page' => 'ddwcaf-dashboard',
                    'menu' => isset( $_GET[ 'menu' ] ) ? sanitize_key( wp_unslash( $_GET[ 'menu' ] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification.Recommended
                ] + $query,
                admin_url( 'admin.php' )
            );
            ?>
            <ul class="subsubsub">
                <?php foreach ( $shows as $key => $label ) : ?>
                    <li class="<?php echo esc_attr( $key ); ?>">
                        <a href="<?php echo esc_url( add_query_arg( 'show', $key, $base ) ); ?>"<?php echo $current === $key ? ' class="current" aria-current="page"' : ''; ?>><?php echo esc_html( $label ); ?> <span class="count">(<?php echo esc_html( number_format_i18n( (int) call_user_func( $count, [ 'show' => $key ] + $args ) ) ); ?>)</span></a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <?php
        }

        /**
		 * Affiliates List Submenu
		 *
		 * @return void
		 */
        public function ddwcaf_get_affiliates_list() {
            if ( ! empty( $_GET[ 'action' ] ) && 'view' === sanitize_text_field( wp_unslash( $_GET[ 'action' ] ) ) ) {
                new Admin\Affiliates\DDWCAF_Manage_Affiliate_Template( $this->ddwcaf_configuration );
            } else {
                if ( ! empty( $_GET[ 'status' ] ) && 'saved' === sanitize_text_field( wp_unslash( $_GET[ 'status' ] ) ) ) {
                    $this->ddwcaf_print_notification( esc_html__( 'Affiliate saved successfully.', 'affiliates-for-woocommerce' ) );
                }

                $obj = new Admin\Affiliates\DDWCAF_Affiliates_List_Template( $this->ddwcaf_configuration );
                ?>
                <h1 class="wp-heading-inline"><?php esc_html_e( 'Affiliates', 'affiliates-for-woocommerce' ); ?></h1>
                <a href="<?php echo esc_url( admin_url( 'user-new.php?ddwcaf-add-affiliate=1' ) ); ?>" class="page-title-action button button-primary">
                    <?php
                        DDFW_SVG::get_svg_icon(
                            'plus',
                            false,
                            [ 'size' => 15 ]
                        );
                        esc_html_e( 'Add New', 'affiliates-for-woocommerce' );
                    ?>
                </a>

                <div class="ddwcaf-affiliates-list-wrap">
                    <form method="get">
                        <input type="hidden" name="page" value="<?php echo isset( $_GET[ 'page' ] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET[ 'page' ] ) ) ) : ''; // WPCS: CSRF ok. // WPCS: input var ok. ?>" />
                        <input type="hidden" name="paged" value="<?php echo isset( $_GET[ 'paged' ] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET[ 'paged' ] ) ) ) : ''; // WPCS: CSRF ok. // WPCS: input var ok. ?>" />
                        <input type="hidden" name="menu" value="<?php echo isset( $_GET[ 'menu' ] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET[ 'menu' ] ) ) ) : ''; ?>" />
                        <?php
                        wp_nonce_field( 'ddwcaf_nonce_action', 'ddwcaf_nonce' );
                        $obj->prepare_items();
                        $obj->search_box( esc_html__( 'Search', 'affiliates-for-woocommerce' ), 'search-id' );
                        $obj->display();
                        ?>
                    </form>
                </div>
                <?php
            }
        }

        /**
		 * Commissions List Submenu
		 *
		 * @return void
		 */
        public function ddwcaf_get_commissions_list() {
            $obj = new Admin\Commissions\DDWCAF_Commissions_List_Template( $this->ddwcaf_configuration );

            $shows = [
                ''                => esc_html__( 'All', 'affiliates-for-woocommerce' ),
                'pending'         => esc_html__( 'Pending', 'affiliates-for-woocommerce' ),
                'pending_payment' => esc_html__( 'Pending Payment', 'affiliates-for-woocommerce' ),
                'paid'            => esc_html__( 'Paid', 'affiliates-for-woocommerce' ),
                'not_confirmed'   => esc_html__( 'Not Confirmed', 'affiliates-for-woocommerce' ),
                'cancelled'       => esc_html__( 'Cancelled', 'affiliates-for-woocommerce' ),
                'refunded'        => esc_html__( 'Refunded', 'affiliates-for-woocommerce' ),
            ];

            ?>
                <h1 class="wp-heading-inline"><?php esc_html_e( 'Commissions', 'affiliates-for-woocommerce' ); ?></h1>
                <?php $this->ddwcaf_print_status_views( $shows, [ new \DDWCAffiliates\Helper\Commission\DDWCAF_Commission_Helper( $this->ddwcaf_configuration ), 'ddwcaf_get_commissions_count' ] ); ?>
                <form method="get">
                    <input type="hidden" name="page" value="<?php echo isset( $_GET[ 'page' ] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET[ 'page' ] ) ) ) : ''; // WPCS: CSRF ok. // WPCS: input var ok. ?>" />
                    <input type="hidden" name="menu" value="<?php echo isset( $_GET[ 'menu' ] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET[ 'menu' ] ) ) ) : ''; ?>" />
                    <input type="hidden" name="paged" value="<?php echo isset( $_GET[ 'paged' ] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET[ 'paged' ] ) ) ) : ''; // WPCS: CSRF ok. // WPCS: input var ok. ?>" />
                    <input type="hidden" name="payout-id" value="<?php echo isset( $_GET[ 'payout-id' ] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET[ 'payout-id' ] ) ) ) : ''; // WPCS: CSRF ok. // WPCS: input var ok. ?>" />
                    <input type="hidden" name="affiliate-id" value="<?php echo isset( $_GET[ 'affiliate-id' ] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET[ 'affiliate-id' ] ) ) ) : ''; // WPCS: CSRF ok. // WPCS: input var ok. ?>" />
                    <input type="hidden" name="from-date" value="<?php echo isset( $_GET[ 'from-date' ] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET[ 'from-date' ] ) ) ) : ''; // WPCS: CSRF ok. // WPCS: input var ok. ?>" />
                    <input type="hidden" name="end-date" value="<?php echo isset( $_GET[ 'end-date' ] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET[ 'end-date' ] ) ) ) : ''; // WPCS: CSRF ok. // WPCS: input var ok. ?>" />
                    <input type="hidden" name="show" value="<?php echo isset( $_GET[ 'show' ] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET[ 'show' ] ) ) ) : ''; // WPCS: CSRF ok. // WPCS: input var ok. ?>" />
                    <?php
                    wp_nonce_field( 'ddwcaf_nonce_action', 'ddwcaf_nonce' );
                    $obj->prepare_items();
                    $obj->search_box( esc_html__( 'Search by ID', 'affiliates-for-woocommerce' ), 'search-id' );
                    $obj->display();
                    ?>
                </form>
            <?php
        }

        /**
		 * Payouts List Submenu
		 *
		 * @return void
		 */
        public function ddwcaf_get_payouts_list() {
            if ( ! empty( $_GET[ 'tab' ] ) ) {
                if ( 'manage' === sanitize_text_field( wp_unslash( $_GET[ 'tab' ] ) ) ) {
                    new Admin\Payouts\DDWCAF_Manage_Payout_Template( $this->ddwcaf_configuration );
                } elseif ( 'create' === sanitize_text_field( wp_unslash( $_GET[ 'tab' ] ) ) ) {
                    ddfw_upgrade_to_pro_section(
                        [
                            'image_url'     => DDWCAF_PLUGIN_URL . 'assets/images/pro-pages/payout-wizard.webp',
                            'heading'       => esc_html__( 'Advanced Payout Wizard', 'affiliates-for-woocommerce' ),
                            'description'   => esc_html__( 'Streamline your payout process with a powerful, step-by-step wizard designed for efficiency and accuracy.', 'affiliates-for-woocommerce' ),
                            'list_features' => [
                                esc_html__( 'Fast and Efficient Bulk Payout Creation', 'affiliates-for-woocommerce' ),
                                esc_html__( 'Filter Commissions by Custom Date Ranges', 'affiliates-for-woocommerce' ),
                                esc_html__( 'Support for Multiple Payment References', 'affiliates-for-woocommerce' ),
                                esc_html__( 'Real-time Payout Processing with Progress Bar', 'affiliates-for-woocommerce' ),
                                esc_html__( 'Automated Affiliate Selection for Pending Commissions', 'affiliates-for-woocommerce' ),
                                esc_html__( 'Detailed Payout Success and Error Reports', 'affiliates-for-woocommerce' ),
                            ],
                            'upgrade_url'   => 'https://devdiggers.com/product/woocommerce-affiliates/?utm_source=Affiliates for WooCommerce Plugin&utm_medium=Plugin Payout Wizard Page&utm_campaign=Affiliates for WooCommerce Pro',
                        ]
                    );
                }
            } else {
                $obj = new Admin\Payouts\DDWCAF_Payouts_List_Template( $this->ddwcaf_configuration );

                $shows = [
                    ''          => esc_html__( 'All', 'affiliates-for-woocommerce' ),
                    'pending'   => esc_html__( 'Pending', 'affiliates-for-woocommerce' ),
                    'completed' => esc_html__( 'Completed', 'affiliates-for-woocommerce' ),
                    'cancelled' => esc_html__( 'Cancelled', 'affiliates-for-woocommerce' ),
                ];

                ?>
                <h1 class="wp-heading-inline"><?php esc_html_e( 'Payouts', 'affiliates-for-woocommerce' ); ?></h1>

                <a href="<?php echo esc_url( admin_url( 'admin.php?page=' . sanitize_text_field( wp_unslash( $_GET[ 'page' ] ) ) . '&menu=' . sanitize_text_field( wp_unslash( $_GET[ 'menu' ] ) ) . '&tab=create' ) ); ?>" class="page-title-action button button-primary">
                    <?php
                        DDFW_SVG::get_svg_icon(
                            'plus',
                            false,
                            [ 'size' => 15 ]
                        );
                        esc_html_e( 'Create', 'affiliates-for-woocommerce' );
                    ?>
                </a>
                <?php $this->ddwcaf_print_status_views( $shows, [ new \DDWCAffiliates\Helper\Payout\DDWCAF_Payout_Helper( $this->ddwcaf_configuration ), 'ddwcaf_get_payouts_count' ] ); ?>
                <form method="get">
                    <input type="hidden" name="page" value="<?php echo isset( $_GET[ 'page' ] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET[ 'page' ] ) ) ) : ''; // WPCS: CSRF ok. // WPCS: input var ok. ?>" />
                    <input type="hidden" name="menu" value="<?php echo isset( $_GET[ 'menu' ] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET[ 'menu' ] ) ) ) : ''; ?>" />
                    <input type="hidden" name="paged" value="<?php echo isset( $_GET[ 'paged' ] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET[ 'paged' ] ) ) ) : ''; // WPCS: CSRF ok. // WPCS: input var ok. ?>" />
                    <input type="hidden" name="payout-id" value="<?php echo isset( $_GET[ 'payout-id' ] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET[ 'payout-id' ] ) ) ) : ''; // WPCS: CSRF ok. // WPCS: input var ok. ?>" />
                    <input type="hidden" name="affiliate-id" value="<?php echo isset( $_GET[ 'affiliate-id' ] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET[ 'affiliate-id' ] ) ) ) : ''; // WPCS: CSRF ok. // WPCS: input var ok. ?>" />
                    <input type="hidden" name="from-date" value="<?php echo isset( $_GET[ 'from-date' ] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET[ 'from-date' ] ) ) ) : ''; // WPCS: CSRF ok. // WPCS: input var ok. ?>" />
                    <input type="hidden" name="end-date" value="<?php echo isset( $_GET[ 'end-date' ] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET[ 'end-date' ] ) ) ) : ''; // WPCS: CSRF ok. // WPCS: input var ok. ?>" />
                    <input type="hidden" name="show" value="<?php echo isset( $_GET[ 'show' ] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET[ 'show' ] ) ) ) : ''; // WPCS: CSRF ok. // WPCS: input var ok. ?>" />
                    <?php
                    wp_nonce_field( 'ddwcaf_nonce_action', 'ddwcaf_nonce' );
                    $obj->prepare_items();
                    $obj->search_box( esc_html__( 'Search by ID', 'affiliates-for-woocommerce' ), 'search-id' );
                    $obj->display();
                    ?>
                </form>
                <?php
            }
        }

        /**
		 * Top Products List Submenu
		 *
		 * @return void
		 */
        public function ddwcaf_get_top_products_list() {
            $obj = new Admin\Top_Products\DDWCAF_Top_Products_List_Template( $this->ddwcaf_configuration );
            ?>
                <h1 class="wp-heading-inline"><?php esc_html_e( 'Top Products', 'affiliates-for-woocommerce' ); ?></h1>
                <form method="get">
                    <input type="hidden" name="page" value="<?php echo isset( $_GET[ 'page' ] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET[ 'page' ] ) ) ) : ''; ?>" />
                    <input type="hidden" name="menu" value="<?php echo isset( $_GET[ 'menu' ] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET[ 'menu' ] ) ) ) : ''; ?>" />
                    <input type="hidden" name="order" value="<?php echo isset( $_GET[ 'order' ] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET[ 'order' ] ) ) ) : ''; ?>" />
                    <input type="hidden" name="orderby" value="<?php echo isset( $_GET[ 'orderby' ] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET[ 'orderby' ] ) ) ) : ''; ?>" />
                    <input type="hidden" name="paged" value="<?php echo isset( $_GET[ 'paged' ] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET[ 'paged' ] ) ) ) : ''; ?>" />
                    <input type="hidden" name="affiliate-id" value="<?php echo isset( $_GET[ 'affiliate-id' ] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET[ 'affiliate-id' ] ) ) ) : ''; ?>" />
                    <?php
                    wp_nonce_field( 'ddwcaf_nonce_action', 'ddwcaf_nonce' );
                    $obj->prepare_items();
                    $obj->display();
                    ?>
                </form>
            <?php
        }

        /**
		 * Visits List Submenu
		 *
		 * @return void
		 */
        public function ddwcaf_get_visits_list() {
            $obj = new Admin\Visits\DDWCAF_Visits_List_Template( $this->ddwcaf_configuration );

            $shows = [
                ''              => esc_html__( 'All', 'affiliates-for-woocommerce' ),
                'converted'     => esc_html__( 'Converted', 'affiliates-for-woocommerce' ),
                'not_converted' => esc_html__( 'Not Converted', 'affiliates-for-woocommerce' ),
            ];

            ?>
                <h1 class="wp-heading-inline"><?php esc_html_e( 'Visits', 'affiliates-for-woocommerce' ); ?></h1>
                <?php $this->ddwcaf_print_status_views( $shows, [ new \DDWCAffiliates\Helper\Visit\DDWCAF_Visit_Helper( $this->ddwcaf_configuration ), 'ddwcaf_get_visits_count' ] ); ?>
                <form method="get">
                    <input type="hidden" name="page" value="<?php echo isset( $_GET[ 'page' ] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET[ 'page' ] ) ) ) : ''; ?>" />
                    <input type="hidden" name="menu" value="<?php echo isset( $_GET[ 'menu' ] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET[ 'menu' ] ) ) ) : ''; ?>" />
                    <input type="hidden" name="paged" value="<?php echo isset( $_GET[ 'paged' ] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET[ 'paged' ] ) ) ) : ''; ?>" />
                    <input type="hidden" name="payout-id" value="<?php echo isset( $_GET[ 'payout-id' ] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET[ 'payout-id' ] ) ) ) : ''; ?>" />
                    <input type="hidden" name="affiliate-id" value="<?php echo isset( $_GET[ 'affiliate-id' ] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET[ 'affiliate-id' ] ) ) ) : ''; ?>" />
                    <input type="hidden" name="from-date" value="<?php echo isset( $_GET[ 'from-date' ] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET[ 'from-date' ] ) ) ) : ''; ?>" />
                    <input type="hidden" name="end-date" value="<?php echo isset( $_GET[ 'end-date' ] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET[ 'end-date' ] ) ) ) : ''; ?>" />
                    <input type="hidden" name="show" value="<?php echo isset( $_GET[ 'show' ] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET[ 'show' ] ) ) ) : ''; ?>" />
                    <?php
                    wp_nonce_field( 'ddwcaf_nonce_action', 'ddwcaf_nonce' );
                    $obj->prepare_items();
                    $obj->search_box( esc_html__( 'Search by ID', 'affiliates-for-woocommerce' ), 'search-id' );
                    $obj->display();
                    ?>
                </form>
            <?php
        }

        /**
		 * Rules Template Submenu function
		 *
		 * @return void
		 */
		public function ddwcaf_get_rules_template() {
            ddfw_upgrade_to_pro_section(
                [
                    'image_url'     => DDWCAF_PLUGIN_URL . 'assets/images/pro-pages/rules.webp',
                    'heading'       => esc_html__( 'Smart Commission Rules', 'affiliates-for-woocommerce' ),
                    'description'   => esc_html__( 'Automate your commission structures with advanced rules based on products, categories, or user roles.', 'affiliates-for-woocommerce' ),
                    'list_features' => [
                        esc_html__( 'Product-Specific Commission Rates', 'affiliates-for-woocommerce' ),
                        esc_html__( 'Category-Based Commission Logic', 'affiliates-for-woocommerce' ),
                        esc_html__( 'User Role Based Commission Overrides', 'affiliates-for-woocommerce' ),
                        esc_html__( 'Tiered & Multi-Level Commission Support', 'affiliates-for-woocommerce' ),
                    ],
                    'upgrade_url'   => 'https://devdiggers.com/product/woocommerce-affiliates/?utm_source=Affiliates for WooCommerce Plugin&utm_medium=Plugin Rules Page&utm_campaign=Affiliates for WooCommerce Pro',
                ]
            );
		}

        /**
         * Get affiliate registration fields list function
         *
         * @return void
         */
        public function ddwcaf_get_affiliate_registration_fields_list() {
            if ( ! empty( $_GET[ 'action' ] ) && ( 'add' === sanitize_text_field( wp_unslash( $_GET[ 'action' ] ) ) || 'edit' === sanitize_text_field( wp_unslash( $_GET[ 'action' ] ) ) ) ) {
                ddfw_upgrade_to_pro_section(
                    [
                        'image_url'     => DDWCAF_PLUGIN_URL . 'assets/images/pro-pages/registration-fields.webp',
                        'heading'       => esc_html__( 'Custom Registration Fields', 'affiliates-for-woocommerce' ),
                        'description'   => esc_html__( 'Gather specific data from your affiliates with a fully customizable registration form.', 'affiliates-for-woocommerce' ),
                        'list_features' => [
                            esc_html__( 'Multiple Field Types (Text, Select, Checkbox, etc.)', 'affiliates-for-woocommerce' ),
                            esc_html__( 'Mandatory & Optional Field Controls', 'affiliates-for-woocommerce' ),
                            esc_html__( 'User Meta Integration', 'affiliates-for-woocommerce' ),
                            esc_html__( 'Custom Labeling and Tooltips', 'affiliates-for-woocommerce' ),
                        ],
                        'upgrade_url'   => 'https://devdiggers.com/product/woocommerce-affiliates/?utm_source=Affiliates for WooCommerce Plugin&utm_medium=Plugin Add/Edit Registration Field Page&utm_campaign=Affiliates for WooCommerce Pro',
                    ]
                );
            } else {
                if ( ! empty( $_GET[ 'status' ] ) && 'saved' === sanitize_text_field( wp_unslash( $_GET[ 'status' ] ) ) ) {
                    $this->ddwcaf_print_notification( esc_html__( 'Field saved successfully.', 'affiliates-for-woocommerce' ) );
                }
                if ( ! empty( $_POST[ 'ddwcaf_reset_affiliate_registration_fields' ] ) && ! empty( $_POST[ 'ddwcaf_nonce' ] ) && wp_verify_nonce( $_POST[ 'ddwcaf_nonce' ], 'ddwcaf_nonce_action' ) ) {
                    $this->affiliate_helper->ddwcaf_delete_affiliate_registration_fields();
                    $this->ddwcaf_print_notification( esc_html__( 'Registration fields are reset to default now.', 'affiliates-for-woocommerce' ) );
                }


                $obj = new Admin\Registration\DDWCAF_Affiliate_Registration_Fields_Template( $this->ddwcaf_configuration );
                ?>
                <h1 class="wp-heading-inline"><?php esc_html_e( 'Affiliates Registration Fields', 'affiliates-for-woocommerce' ); ?></h1>
                <a href="<?php echo esc_url( admin_url( 'admin.php?page=' . sanitize_text_field( wp_unslash( $_GET[ 'page' ] ) ) . '&menu=' . sanitize_text_field( wp_unslash( $_GET[ 'menu' ] ) ) . '&action=add' ) ); ?>" class="page-title-action button button-primary">
                    <?php
						DDFW_SVG::get_svg_icon(
							'plus',
							false,
							[ 'size' => 15 ]
						);
						esc_html_e( 'Add New', 'affiliates-for-woocommerce' );
					?>
                </a>

                <form method="post" class="ddwcaf-inline-block">
                    <?php wp_nonce_field( 'ddwcaf_nonce_action', 'ddwcaf_nonce' ); ?>
                    <input type="submit" class="page-title-action button button-secondary" name="ddwcaf_reset_affiliate_registration_fields" value="<?php esc_attr_e( 'Restore Defaults', 'affiliates-for-woocommerce' ); ?>" />
                </form>
                <hr class="wp-header-end" />
                <div class="ddwcaf-info-notice">
                    <div class="ddwcaf-info-notice-icon">
                        <?php echo DDFW_SVG::get_svg_icon( 'info', true, [ 'size' => 20 ] ); ?>
                    </div>
                    <div class="ddwcaf-info-notice-content">
                        <p>
                            <strong><?php esc_html_e( 'How to Show the Form?', 'affiliates-for-woocommerce' ); ?></strong><br>
                            <?php echo sprintf( wp_kses_post( __( 'To show this form anywhere on the front end, use this shortcode %s. Also, registration form will get displayed on the affiliate dashboard page as well.', 'affiliates-for-woocommerce' ) ), '<strong>' . esc_html( $this->ddwcaf_configuration[ 'affiliate_registration_form_shortcode' ] ) . '</strong>' ); ?>
                        </p>
                    </div>
                </div>

                <form method="get">
                    <input type="hidden" name="page" value="<?php echo isset( $_GET[ 'page' ] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET[ 'page' ] ) ) ) : ''; // WPCS: CSRF ok. // WPCS: input var ok. ?>" />
                    <input type="hidden" name="menu" value="<?php echo isset( $_GET[ 'menu' ] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET[ 'menu' ] ) ) ) : ''; ?>" />
                    <input type="hidden" name="paged" value="<?php echo isset( $_GET[ 'paged' ] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET[ 'paged' ] ) ) ) : ''; // WPCS: CSRF ok. // WPCS: input var ok. ?>" />
                    <?php
                    wp_nonce_field( 'ddwcaf_nonce_action', 'ddwcaf_nonce' );
                    $obj->prepare_items();
                    $obj->search_box( esc_html__( 'Search', 'affiliates-for-woocommerce' ), 'search-id' );
                    $obj->display();
                    ?>
                </form>
                <?php
            }
        }

		/**
		 * Get creatives list function
		 */
		public function ddwcaf_get_creatives_list() {
            ddfw_upgrade_to_pro_section(
                [
                    'image_url'     => DDWCAF_PLUGIN_URL . 'assets/images/pro-pages/creatives.webp',
                    'heading'       => esc_html__( 'Marketing Assets for Affiliates', 'affiliates-for-woocommerce' ),
                    'description'   => esc_html__( 'Provide your affiliates with professional banners and text links to improve their marketing efforts.', 'affiliates-for-woocommerce' ),
                    'list_features' => [
                        esc_html__( 'Visual Banner Ads Management', 'affiliates-for-woocommerce' ),
                        esc_html__( 'Custom Text Link Distribution', 'affiliates-for-woocommerce' ),
                        esc_html__( 'Easy Copy-to-Clipboard Links', 'affiliates-for-woocommerce' ),
                        esc_html__( 'Organized Asset Categories', 'affiliates-for-woocommerce' ),
                    ],
                    'upgrade_url'   => 'https://devdiggers.com/product/woocommerce-affiliates/?utm_source=Affiliates for WooCommerce Plugin&utm_medium=Plugin Creatives Page&utm_campaign=Affiliates for WooCommerce Pro',
                ]
            );
		}

		/**
		 * Get General Configuration Template
		 *
		 * @return void
		 */
		public function ddwcaf_get_general_configuration_template() {
			new Admin\Configuration\DDWCAF_General_Configuration_Template( $this->ddwcaf_configuration );
		}

		/**
		 * Get Referrals Configuration Template
		 *
		 * @return void
		 */
		public function ddwcaf_get_referrals_configuration_template() {
			new Admin\Configuration\DDWCAF_Referrals_Configuration_Template( $this->ddwcaf_configuration );
		}

		/**
		 * Get Fraud Prevention Configuration Template
		 *
		 * @return void
		 */
		public function ddwcaf_get_fraud_configuration_template() {
            ddfw_upgrade_to_pro_section(
                [
                    'image_url'     => DDWCAF_PLUGIN_URL . 'assets/images/pro-pages/fraud-prevention.webp',
                    'heading'       => esc_html__( 'Stop Paying Commission on Self Referrals', 'affiliates-for-woocommerce' ),
                    'description'   => esc_html__( 'Self referral is the most common way an affiliate program leaks money. Pro checks every referral before a commission is created and holds the doubtful ones for your review.', 'affiliates-for-woocommerce' ),
                    'list_features' => [
                        esc_html__( 'Matching email, IP address, browser and billing details', 'affiliates-for-woocommerce' ),
                        esc_html__( 'Flag for review or refuse outright, and refuse when the affiliate used their own coupon', 'affiliates-for-woocommerce' ),
                        esc_html__( 'New customers only, no commission on free orders and a minimum order total', 'affiliates-for-woocommerce' ),
                        esc_html__( 'Refund and chargeback clawback against the next payout', 'affiliates-for-woocommerce' ),
                        esc_html__( 'Blocked emails, domains and IP addresses', 'affiliates-for-woocommerce' ),
                        esc_html__( 'Admin email when a commission is flagged', 'affiliates-for-woocommerce' ),
                    ],
                    'upgrade_url'   => 'https://devdiggers.com/product/woocommerce-affiliates/?utm_source=Affiliates for WooCommerce Plugin&utm_medium=Plugin Fraud Prevention Tab&utm_campaign=Affiliates for WooCommerce Pro',
                ]
            );
		}

		/**
		 * Get Social Promotion Configuration Template
		 *
		 * @return void
		 */
		public function ddwcaf_get_social_promotion_configuration_template() {
            ddfw_upgrade_to_pro_section(
                [
                    'image_url'     => DDWCAF_PLUGIN_URL . 'assets/images/pro-pages/social-promotion.webp',
                    'heading'       => esc_html__( 'Social Media Sharing', 'affiliates-for-woocommerce' ),
                    'description'   => esc_html__( 'Enable affiliates to share their referral links across major social networks with a single click.', 'affiliates-for-woocommerce' ),
                    'list_features' => [
                        esc_html__( 'Facebook, Twitter/X, WhatsApp and Various Social Networks Support', 'affiliates-for-woocommerce' ),
                        esc_html__( 'Custom Share Titles and Content', 'affiliates-for-woocommerce' ),
                        esc_html__( 'Social Media Preview Optimization', 'affiliates-for-woocommerce' ),
                        esc_html__( 'Pinterest Image Integration', 'affiliates-for-woocommerce' ),
                    ],
                    'upgrade_url'   => 'https://devdiggers.com/product/woocommerce-affiliates/?utm_source=Affiliates for WooCommerce Plugin&utm_medium=Plugin Social Promotion Page&utm_campaign=Affiliates for WooCommerce Pro',
                ]
            );
		}

		/**
		 * Get Commissions Configuration Template
		 *
		 * @return void
		 */
		public function ddwcaf_get_commissions_configuration_template() {
			new Admin\Configuration\DDWCAF_Commissions_Configuration_Template( $this->ddwcaf_configuration );
		}

		/**
		 * Get Payouts Configuration Template
		 *
		 * @return void
		 */
		public function ddwcaf_get_payouts_configuration_template() {
			new Admin\Configuration\DDWCAF_Payouts_Configuration_Template( $this->ddwcaf_configuration );
		}

		/**
		 * Get Shortcodes Configuration Template
		 *
		 * @return void
		 */
		public function ddwcaf_get_shortcodes_configuration_template() {
			new Admin\Configuration\DDWCAF_Shortcodes_Configuration_Template( $this->ddwcaf_configuration );
		}

		/**
		 * Get Emails Configuration Template
		 *
		 * @return void
		 */
		public function ddwcaf_get_emails_configuration_template() {
            ddfw_upgrade_to_pro_section(
                [
                    'image_url'     => DDWCAF_PLUGIN_URL . 'assets/images/pro-pages/emails.webp',
                    'heading'       => esc_html__( 'Affiliate Email Notifications', 'affiliates-for-woocommerce' ),
                    'description'   => esc_html__( 'Keep your affiliates informed with automated emails for registration, approvals, and commission updates.', 'affiliates-for-woocommerce' ),
                    'list_features' => [
                        esc_html__( 'Fully Customizable Email Templates', 'affiliates-for-woocommerce' ),
                        esc_html__( 'Support for Multiple Event Triggers', 'affiliates-for-woocommerce' ),
                        esc_html__( 'Dynamic Placeholders for Personalization', 'affiliates-for-woocommerce' ),
                        esc_html__( 'Admin and Affiliate Specific Notifications', 'affiliates-for-woocommerce' ),
                    ],
                    'upgrade_url'   => 'https://devdiggers.com/product/woocommerce-affiliates/?utm_source=Affiliates for WooCommerce Plugin&utm_medium=Plugin Emails Page&utm_campaign=Affiliates for WooCommerce Pro',
                ]
            );
		}

		/**
		 * Get Endpoints Configuration Template
		 *
		 * @return void
		 */
		public function ddwcaf_get_endpoints_configuration_template() {
            ddfw_upgrade_to_pro_section(
                [
                    'image_url'     => DDWCAF_PLUGIN_URL . 'assets/images/pro-pages/endpoints.webp',
                    'heading'       => esc_html__( 'Customizable Affiliate Dashboard Endpoints', 'affiliates-for-woocommerce' ),
                    'description'   => esc_html__( 'Customize your affiliate dashboard structure by defining unique URL endpoints for each section.', 'affiliates-for-woocommerce' ),
                    'list_features' => [
                        esc_html__( 'Custom Slug Names for All Dashboard Tabs', 'affiliates-for-woocommerce' ),
                        esc_html__( 'Enable/Disable Specific Dashboard Sections', 'affiliates-for-woocommerce' ),
                        esc_html__( 'Unique Page Title Customization', 'affiliates-for-woocommerce' ),
                        esc_html__( 'Seamless Integration with WooCommerce Endpoints', 'affiliates-for-woocommerce' ),
                        esc_html__( 'SEO-Friendly Affiliate Link Structure', 'affiliates-for-woocommerce' ),
                    ],
                    'upgrade_url'   => 'https://devdiggers.com/product/woocommerce-affiliates/?utm_source=Affiliates for WooCommerce Plugin&utm_medium=Plugin Endpoints Page&utm_campaign=Affiliates for WooCommerce Pro',
                ]
            );
		}

		/**
		 * Get License Configuration Template
		 *
		 * @return void
		 */
		public function ddwcaf_get_license_configuration_template() {
			new Admin\Configuration\DDWCAF_License_Configuration_Template( $this->ddwcaf_configuration );
		}

		/**
		 * Get Layout Configuration Template
		 *
		 * @return void
		 */
		public function ddwcaf_get_layout_configuration_template() {
			new Admin\Configuration\DDWCAF_Layout_Configuration_Template( $this->ddwcaf_configuration );
		}

        /**
         * Enqueue admin scripts function
         *
         * @return scripts
         */
        public function ddwcaf_enqueue_admin_scripts() {
            global $post_type;

            if ( $this->dashboard->is_a_plugin_page() ) {
                $menu   = ! empty( $_GET['menu'] ) ? sanitize_text_field( wp_unslash( $_GET['menu'] ) ) : '';
                $action = ! empty( $_GET['action'] ) ? sanitize_text_field( wp_unslash( $_GET['action'] ) ) : '';

                if ( 'affiliates' === $menu && 'view' === $action ) {
                    // Enqueue Manage Affiliate assets
                    wp_enqueue_style( 'ddwcaf-manage-affiliate-style', DDWCAF_PLUGIN_URL . 'assets/css/manage-affiliate.css', [ \DevDiggers\Framework\Includes\DDFW_Assets::$framework_css_handle ], filemtime( DDWCAF_PLUGIN_FILE . 'assets/css/manage-affiliate.css' ) );

                    wp_enqueue_script( 'chart-js', DDWCAF_PLUGIN_URL . 'assets/js/chart.js', [ 'jquery' ], filemtime( DDWCAF_PLUGIN_FILE . 'assets/js/chart.js' ) );
                    
                    wp_enqueue_script( 'ddwcaf-admin-script', DDWCAF_PLUGIN_URL . 'assets/js/admin.js', [ 'wp-util', \DevDiggers\Framework\Includes\DDFW_Assets::$framework_js_handle ], filemtime( DDWCAF_PLUGIN_FILE . 'assets/js/admin.js' ) );

                    wp_register_script( 'ddwcaf-manage-affiliate-script', DDWCAF_PLUGIN_URL . 'assets/js/manage-affiliate.js', [ \DevDiggers\Framework\Includes\DDFW_Assets::$framework_js_handle, 'chart-js' ], filemtime( DDWCAF_PLUGIN_FILE . 'assets/js/manage-affiliate.js' ) );
                } elseif ( 'payouts' === $menu && ! empty( $_GET['tab'] ) && 'manage' === sanitize_text_field( wp_unslash( $_GET['tab'] ) ) ) {
                    // Enqueue Manage Payout assets (reuses manage-affiliate styles)
                    wp_enqueue_style( 'ddwcaf-manage-affiliate-style', DDWCAF_PLUGIN_URL . 'assets/css/manage-affiliate.css', [], filemtime( DDWCAF_PLUGIN_FILE . 'assets/css/manage-affiliate.css' ) );

                    wp_enqueue_style( 'ddwcaf-admin-style', DDWCAF_PLUGIN_URL . 'assets/css/admin.css', [ \DevDiggers\Framework\Includes\DDFW_Assets::$framework_css_handle ], filemtime( DDWCAF_PLUGIN_FILE . 'assets/css/admin.css' ) );

                    wp_enqueue_script( 'ddwcaf-admin-script', DDWCAF_PLUGIN_URL . 'assets/js/admin.js', [ 'wp-util', \DevDiggers\Framework\Includes\DDFW_Assets::$framework_js_handle ], filemtime( DDWCAF_PLUGIN_FILE . 'assets/js/admin.js' ) );

                    wp_localize_script(
                        'ddwcaf-admin-script',
                        'ddwcafAdminObject',
                        [
                            'ajax' => [
                                'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
                                'ajaxNonce' => wp_create_nonce( 'ddwcaf-nonce' ),
                            ],
                            'i18n' => [
                                'createPayoutError' => esc_html__( 'You need to select affiliates first!!', 'affiliates-for-woocommerce' ),
                                'removeRow'         => esc_html__( 'Are you sure you want to remove this row?', 'affiliates-for-woocommerce' ),
                            ],
                            'ddwcaf_configuration' => $this->ddwcaf_configuration,
                            'site_url'             => site_url(),
                        ]
                    );
                } else {
                    wp_enqueue_style( 'ddwcaf-admin-style', DDWCAF_PLUGIN_URL . 'assets/css/admin.css', [ \DevDiggers\Framework\Includes\DDFW_Assets::$framework_css_handle ], filemtime( DDWCAF_PLUGIN_FILE . 'assets/css/admin.css' ) );

                    wp_enqueue_script( 'ddwcaf-admin-script', DDWCAF_PLUGIN_URL . 'assets/js/admin.js', [ 'wp-util', \DevDiggers\Framework\Includes\DDFW_Assets::$framework_js_handle ], filemtime( DDWCAF_PLUGIN_FILE . 'assets/js/admin.js' ) );

                    wp_localize_script(
                        'ddwcaf-admin-script',
                        'ddwcafAdminObject',
                        [
                            'ajax' => [
                                'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
                                'ajaxNonce' => wp_create_nonce( 'ddwcaf-nonce' ),
                            ],
                            'i18n' => [
                                'createPayoutError' => esc_html__( 'You need to select affiliates first!!', 'affiliates-for-woocommerce' ),
                                'removeRow'         => esc_html__( 'Are you sure you want to remove this row?', 'affiliates-for-woocommerce' ),
                            ],
                            'ddwcaf_configuration' => $this->ddwcaf_configuration,
                            'site_url'             => site_url(),
                        ]
                    );
                }
            }
        }

        /**
		 * Change the admin footer text function.
		 *
		 * @param  string $footer_text text to be rendered in the footer.
		 * @return string
		 */
		public function ddwcaf_set_admin_footer_text( $footer_text ) {
			if ( ! current_user_can( 'manage_woocommerce' ) || ! function_exists( 'wc_get_screen_ids' ) ) {
				return $footer_text;
			}
			$current_screen = get_current_screen();
			$wc_pages       = wc_get_screen_ids();

			// Set only WC pages.
			$wc_pages = array_diff( $wc_pages, [ 'profile', 'user-edit' ] );

			/**
			 * Check to make sure we're on a plugin page.
			 * 
			 * @since 1.0.0
			 */
			if ( isset( $current_screen->base ) && 'devdiggers-plugins_page_ddwcaf-dashboard' === $current_screen->base ) {
				// Change the footer text.
				$footer_text = sprintf(
					/* translators: %s for a tag */
					esc_html__( 'If you really like our plugin, please leave us a %s rating, we\'ll really appreciate it.', 'affiliates-for-woocommerce' ), '<a href="//wordpress.org/support/plugin/affiliates-for-woocommerce/reviews/#new-post" target="_blank" title="' . esc_attr__( 'Review', 'affiliates-for-woocommerce' ) . '" aria-label="' . esc_attr__( 'Review', 'affiliates-for-woocommerce' ) . '"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 192 32" height="10"><path d="M16 26.534L6.111 32 8 20.422l-8-8.2 11.056-1.688L16 0l4.944 10.534L32 12.223l-8 8.2L25.889 32zm40 0L46.111 32 48 20.422l-8-8.2 11.056-1.688L56 0l4.944 10.534L72 12.223l-8 8.2L65.889 32zm40 0L86.111 32 88 20.422l-8-8.2 11.056-1.688L96 0l4.944 10.534L112 12.223l-8 8.2L105.889 32zm40 0L126.111 32 128 20.422l-8-8.2 11.056-1.688L136 0l4.944 10.534L152 12.223l-8 8.2L145.889 32zm40 0L166.111 32 168 20.422l-8-8.2 11.056-1.688L176 0l4.944 10.534L192 12.223l-8 8.2L185.889 32z" fill="#F5A623" fill-rule="evenodd"/></svg></a>'
				);
			}

			return $footer_text;
		}
    }
}
