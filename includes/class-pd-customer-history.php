<?php

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * The file that defines the core plugin class
 *
 * A class definition that includes attributes and functions used across both the
 * public-facing side of the site and the admin area.
 *
 * @link       https://puredevs.com/
 * @since      1.0.0
 *
 * @package    PD_Customer_History
 * @subpackage PD_Customer_History/includes
 */
/**
 * The core plugin class.
 *
 * This is used to define internationalization, admin-specific hooks, and
 * public-facing site hooks.
 *
 * Also maintains the unique identifier of this plugin as well as the current
 * version of the plugin.
 *
 * @since      1.0.0
 * @package    PD_Customer_History
 * @subpackage PD_Customer_History/includes
 * @author     PureDevs <admin@puredevs.com>
 */
class PD_Customer_History {
    /**
     * The loader that's responsible for maintaining and registering all hooks that power
     * the plugin.
     *
     * @since    1.0.0
     * @access   protected
     * @var      PD_Customer_History_Loader    $loader    Maintains and registers all hooks for the plugin.
     */
    protected $loader;

    /**
     * The unique identifier of this plugin.
     *
     * @since    1.0.0
     * @access   protected
     * @var      string    $plugin_name    The string used to uniquely identify this plugin.
     */
    protected $plugin_name;

    /**
     * The current version of the plugin.
     *
     * @since    1.0.0
     * @access   protected
     * @var      string    $version    The current version of the plugin.
     */
    protected $version;

    /**
     * The intelligence coordinator instance.
     *
     * @since    2.0.0
     * @access   protected
     * @var      PD_Customer_History_Intelligence    $intelligence    Customer intelligence coordinator.
     */
    protected $intelligence;

    /**
     * Define the core functionality of the plugin.
     *
     * Set the plugin name and the plugin version that can be used throughout the plugin.
     * Load the dependencies, define the locale, and set the hooks for the admin area and
     * the public-facing side of the site.
     *
     * @since    1.0.0
     */
    public function __construct() {
        if ( defined( 'PDWCHS_CUSTOMER_HISTORY_VERSION' ) ) {
            $this->version = PDWCHS_CUSTOMER_HISTORY_VERSION;
        } else {
            $this->version = '1.0.0';
        }
        $this->plugin_name = 'puredevs-customer-history-for-woocommerce';
        $this->pdwchs_load_dependencies();
        $this->pdwchs_set_locale();
        $this->pdwchs_define_admin_hooks();
        $this->pdwchs_define_public_hooks();
        if ( is_admin() ) {
            add_action(
                'in_plugin_update_message-' . PDWCHS_CUSTOMER_HISTORY_PLUGIN_BASENAME,
                array($this, 'pdwchs_plugin_update_message'),
                10,
                2
            );
        }
        add_filter( 'plugin_action_links_' . PDWCHS_CUSTOMER_HISTORY_PLUGIN_BASENAME, array($this, 'pdwchs_add_plugin_page_settings_link') );
        add_filter( 'cron_schedules', array($this, 'pdwchs_custom_add_cron_interval') );
        $_generate_weekly_report = get_option( 'pd-woo-generate_weekly_report' );
        if ( !empty( $_generate_weekly_report ) ) {
            add_action( 'init', array($this, 'pdwchs_generate_weekly_reports_schedule_events') );
            add_action( 'pdwchs_generate_weekly_reports', array($this, 'pdwchs_generate_weekly_reports_callback') );
        } else {
            wp_clear_scheduled_hook( 'pdwchs_generate_weekly_reports' );
        }
    }

    /**
     * Adds a custom cron schedule interval for WordPress.
     *
     * This function registers a new schedule called 'weekly' with an interval of 604800 seconds (once per week).
     *
     * @param array $schedules Existing cron schedules.
     * @return array Modified cron schedules including the 'weekly' interval.
     */
    function pdwchs_custom_add_cron_interval( $schedules ) {
        $schedules['weekly'] = array(
            'interval' => 604800,
            'display'  => __( 'Once Weekly', 'puredevs-customer-history-for-woocommerce' ),
        );
        return $schedules;
    }

    /**
     * Comparison function to sort objects by their 'qta' property in descending order.
     *
     * Used with sorting functions like usort to order objects based on the 'qta' value.
     *
     * @param object $a First object to compare, expected to have a 'qta' property.
     * @param object $b Second object to compare, expected to have a 'qta' property.
     * @return int Returns 1 if $a->qta < $b->qta, -1 if $a->qta > $b->qta, or 0 if equal.
     */
    function pdwchs_sortByqta( $a, $b ) {
        if ( $a->qta < $b->qta ) {
            return 1;
        } elseif ( $a->qta > $b->qta ) {
            return -1;
        }
        return 0;
    }

    public function pdwchs_generate_weekly_reports_schedule_events() {
        if ( !wp_next_scheduled( 'pdwchs_generate_weekly_reports' ) ) {
            wp_schedule_event( time(), 'weekly', 'pdwchs_generate_weekly_reports' );
        }
    }

    /**
     * Schedules a weekly event to generate customer history reports if not already scheduled.
     *
     * This function checks if the 'pdwchs_generate_weekly_reports' event is already scheduled.
     * If not, it schedules the event to run weekly using WordPress's cron system.
     *
     * @return void
     */
    public function pdwchs_generate_weekly_reports_callback() {
        global $wpdb;
        $initial_date    = gmdate( 'Y-m-d', strtotime( '-1 week' ) );
        $final_date      = gmdate( 'Y-m-d' );
        $initial_date_fn = gmdate( 'Y-m-d H:i:s', strtotime( '-1 week' ) );
        $final_date_fn   = gmdate( 'Y-m-d H:i:s' );
        $upload_dir = wp_upload_dir();
        $attachments = [];
        $reports = [];
        $order_report_html = '';
        $top_customer_report_html = '';
        $search_report_html = '';
        $most_viewed_products_report_html = '';
        $most_viewed_categories_report_html = '';
        $_generate_weekly_report = get_option( 'pd-woo-generate_weekly_report' );
        if ( !empty( $_generate_weekly_report ) && in_array( 'order', $_generate_weekly_report ) ) {
            $args = array(
                'limit'        => -1,
                'type'         => 'shop_order',
                'date_created' => $initial_date . '...' . $final_date,
            );
            $orders = wc_get_orders( $args );
            if ( !empty( $orders ) ) {
                $delimiter    = ",";
                $order_report = $upload_dir['path'] . "/customers_order_history_from_" . $initial_date . "_to_" . $final_date . ".csv";
                // Build CSV rows in memory
                $csv_rows = array(
                    array( 'Date', 'Order ID', 'Customer ID', 'Quantity', 'Amount', 'Status' ),
                );
                foreach ( $orders as $order ) {
                    if ( wp_get_post_parent_id( $order->ID ) == 0 ) {
                        $order    = new WC_Order( $order->ID );
                        $order_id = $order->get_id();
                        if ( isset( $data_sync_enabled ) && $data_sync_enabled == 'yes' ) {
                            $cus_id = get_post_meta( $order_id, '_customer_user', true );
                        } else {
                            $cus_id = $order->get_customer_id();
                        }
                        $items_qty = '';
                        foreach ( $order->get_items() as $line ) {
                            $items_qty .= $line['qty'] . ' x ' . $line['name'] . '\\n';
                        }
                        $order_date_obj = $order->get_date_created();
                        $order_date     = $order_date_obj ? $order_date_obj->date_i18n( 'Y-m-d H:i:s' ) : '';
                        $order_total  = $order->get_total();
                        $order_status = ucfirst( str_replace( 'wc-', '', $order->get_status() ) );
                        $csv_rows[]   = array( $order_date, $order_id, $cus_id, $items_qty, $order_total, $order_status );
                    }
                }
                // Write CSV using WP_Filesystem
                global $wp_filesystem;
                if ( empty( $wp_filesystem ) ) {
                    require_once ABSPATH . 'wp-admin/includes/file.php';
                    WP_Filesystem();
                }
                $csv_content = '';
                foreach ( $csv_rows as $row ) {
                    $csv_content .= implode( $delimiter, array_map( function ( $cell ) {
                        return '"' . str_replace( '"', '""', $cell ) . '"';
                    }, $row ) ) . "\n";
                }
                $wp_filesystem->put_contents( $order_report, $csv_content, FS_CHMOD_FILE );
                $attachments[] = $order_report;
                $reports[] = 'Order';
                if ( count( $orders ) > 3 ) {
                    $l_orders = array_slice( $orders, 0, 3 );
                } else {
                    $l_orders = $orders;
                }
                if ( $l_orders ) {
                    $order_report_html .= '<table style="border: 1px solid gray;border-collapse: collapse;padding:5px;">
					<tr>
						<th colspan="6" style="border: 1px solid gray;border-collapse: collapse;padding:5px;">Orders Report</th>
					</tr>
					<tr>
						<th style="border: 1px solid gray;border-collapse: collapse;padding:5px;">Date</th>
						<th style="border: 1px solid gray;border-collapse: collapse;padding:5px;">Order ID</th>
						<th style="border: 1px solid gray;border-collapse: collapse;padding:5px;">Customer ID</th>
						<th style="border: 1px solid gray;border-collapse: collapse;padding:5px;">Quantity</th>
						<th style="border: 1px solid gray;border-collapse: collapse;padding:5px;">Amount</th>
						<th style="border: 1px solid gray;border-collapse: collapse;padding:5px;">Status</th>
					</tr>';
                    foreach ( $l_orders as $l_order ) {
                        if ( wp_get_post_parent_id( $l_order->ID ) == 0 ) {
                            $l_order = new WC_Order($l_order->ID);
                            $order_id = $l_order->get_id();
                            if ( isset( $data_sync_enabled ) && $data_sync_enabled == 'yes' ) {
                                $cus_id = get_post_meta( $order_id, '_customer_user', true );
                            } else {
                                $cus_id = $l_order->get_customer_id();
                            }
                            $items_qty = '';
                            foreach ( $l_order->get_items() as $line ) {
                                $items_qty .= $line['qty'] . ' x ' . $line['name'] . '\\n';
                            }
                            $l_order_date_obj = $l_order->get_date_created();
                            $order_date       = $l_order_date_obj ? $l_order_date_obj->date_i18n( 'Y-m-d H:i:s' ) : '';
                            $order_total = $l_order->get_total();
                            $order_status = ucfirst( str_replace( 'wc-', '', $l_order->get_status() ) );
                            $lineData = array(
                                $order_date,
                                $order_id,
                                $cus_id,
                                $items_qty,
                                $order_total,
                                $order_status
                            );
                            $order_report_html .= '<tr>
								<td style="border: 1px solid gray;border-collapse: collapse;padding:5px;">' . esc_html( $order_date ) . '</td>
								<td style="border: 1px solid gray;border-collapse: collapse;padding:5px;">' . intval( $order_id ) . '</td>
								<td style="border: 1px solid gray;border-collapse: collapse;padding:5px;">' . intval( $cus_id ) . '</td>
								<td style="border: 1px solid gray;border-collapse: collapse;padding:5px;">' . esc_html( $items_qty ) . '</td>
								<td style="border: 1px solid gray;border-collapse: collapse;padding:5px;">' . esc_html( get_woocommerce_currency_symbol() ) . esc_html( $order_total ) . '</td>
								<td style="border: 1px solid gray;border-collapse: collapse;padding:5px;">' . esc_html( $order_status ) . '</td>
							</tr>';
                        }
                    }
                    $order_report_html .= '</table>';
                }
            }
        }
        if ( !empty( $_generate_weekly_report ) && in_array( 'top_customer', $_generate_weekly_report ) ) {
            // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared,WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
            $_top_customers = $wpdb->get_results(
                $wpdb->prepare(
                    // phpcs:ignore WordPress.DB.PreparedSQLPlaceholders.UnsupportedPlaceholder
                    "SELECT COUNT(id) as qta, SUM(total_amount) as order_total, customer_id FROM {$wpdb->prefix}wc_orders WHERE 1=1 AND date_created_gmt BETWEEN %s AND %s GROUP BY customer_id ORDER BY order_total DESC",
                    $initial_date_fn,
                    $final_date_fn
                )
            );
            if ( ! empty( $_top_customers ) ) {
                $delimiter            = ",";
                $top_customers_report = $upload_dir['path'] . "/top_customers_history_from_" . $initial_date . "_to_" . $final_date . ".csv";
                // Build CSV rows in memory
                $tc_csv_rows = array(
                    array( 'Customer', 'Total Amount', 'Total Orders' ),
                );
                foreach ( $_top_customers as $_top_customer ) {
                    $customer      = get_user_by( 'id', $_top_customer->customer_id );
                    $customer_name = ( $customer->first_name != '' || $customer->last_name != '' ? esc_html( $customer->first_name . ' ' . $customer->last_name ) : esc_html( $customer->display_name ) );
                    $order_total   = number_format(
                        $_top_customer->order_total,
                        2,
                        '.',
                        ''
                    );
                    $tc_csv_rows[] = array( $customer_name, $order_total, $_top_customer->qta );
                }
                // Write CSV using WP_Filesystem
                if ( empty( $wp_filesystem ) ) {
                    global $wp_filesystem;
                    require_once ABSPATH . 'wp-admin/includes/file.php';
                    WP_Filesystem();
                }
                $tc_csv_content = '';
                foreach ( $tc_csv_rows as $row ) {
                    $tc_csv_content .= implode( $delimiter, array_map( function ( $cell ) {
                        return '"' . str_replace( '"', '""', $cell ) . '"';
                    }, $row ) ) . "\n";
                }
                $wp_filesystem->put_contents( $top_customers_report, $tc_csv_content, FS_CHMOD_FILE );
                $attachments[] = $top_customers_report;
                $reports[] = 'Top Customers';
                if ( count( $_top_customers ) > 3 ) {
                    $l_top_customers = array_slice( $_top_customers, 0, 3 );
                } else {
                    $l_top_customers = $_top_customers;
                }
                if ( $l_top_customers ) {
                    $top_customer_report_html .= '<table style="border: 1px solid gray;border-collapse: collapse;padding:5px;">
					<tr>
						<th colspan="3" style="border: 1px solid gray;border-collapse: collapse;padding:5px;">Top Customers Report</th>
					</tr>
					<tr>
						<th style="border: 1px solid gray;border-collapse: collapse;padding:5px;">Customer</th>
						<th style="border: 1px solid gray;border-collapse: collapse;padding:5px;">Total Amount</th>
						<th style="border: 1px solid gray;border-collapse: collapse;padding:5px;">Total Orders</th>
					</tr>';
                    foreach ( $l_top_customers as $l_top_customer ) {
                        $customer = get_user_by( 'id', $l_top_customer->customer_id );
                        $customer_name = ( $customer->first_name != '' || $customer->last_name != '' ? esc_html( $customer->first_name . ' ' . $customer->last_name ) : esc_html( $customer->display_name ) );
                        $order_total = number_format(
                            $l_top_customer->order_total,
                            2,
                            '.',
                            ''
                        );
                        $top_customer_report_html .= '<tr>
							<td style="border: 1px solid gray;border-collapse: collapse;padding:5px;">' . esc_html( $customer_name ) . '</td>
							<td style="border: 1px solid gray;border-collapse: collapse;padding:5px;">' . esc_html( get_woocommerce_currency_symbol() ) . esc_html( $order_total ) . '</td>
							<td style="border: 1px solid gray;border-collapse: collapse;padding:5px;">' . intval( $l_top_customer->qta ) . '</td>
						</tr>';
                    }
                    $top_customer_report_html .= '</table>';
                }
            }
        }
        if ( !empty( $reports ) ) {
            $email = sanitize_email( get_option( 'pd-woo-send_weekly_report_to' ) ? get_option( 'pd-woo-send_weekly_report_to' ) : get_option( 'admin_email' ) );
            $headers = 'From: ' . sanitize_text_field( get_option( 'blogname' ) ) . ' <' . sanitize_email( get_option( 'admin_email' ) ) . '>' . "\r\n";
            $headers .= "MIME-Version: 1.0\r\n";
            $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
            /* translators: Email subject for weekly reports */
            $subject = __( 'Weekly reports', 'puredevs-customer-history-for-woocommerce' );
            /* translators: 1: comma-separated report types, 2: start date, 3: end date */
            $msg = sprintf( __( 'Hi! Please check attached weekly reports for %1$s from %2$s to %3$s', 'puredevs-customer-history-for-woocommerce' ), esc_html( implode( ', ', $reports ) ), esc_html( $initial_date ), esc_html( $final_date ) );
            $msg .= '<br/>';
            if ( !empty( $order_report_html ) ) {
                $msg .= '<br/>';
                $msg .= $order_report_html;
            }
            if ( !empty( $top_customer_report_html ) ) {
                $msg .= '<br/>';
                $msg .= $top_customer_report_html;
            }
            if ( !empty( $search_report_html ) ) {
                $msg .= '<br/>';
                $msg .= $search_report_html;
            }
            if ( !empty( $most_viewed_products_report_html ) ) {
                $msg .= '<br/>';
                $msg .= $most_viewed_products_report_html;
            }
            if ( !empty( $most_viewed_categories_report_html ) ) {
                $msg .= '<br/>';
                $msg .= $most_viewed_categories_report_html;
            }
            $msg .= '<br/>';
            $msg .= '<b>' . esc_html__( 'Please download attached files to see full reports', 'puredevs-customer-history-for-woocommerce' ) . '</b>';
            wp_mail(
                $email,
                $subject,
                $msg,
                $headers,
                $attachments
            );
        }
    }

    /**
     * Load the required dependencies for this plugin.
     *
     * Include the following files that make up the plugin:
     *
     * - PD_Customer_History_Loader. Orchestrates the hooks of the plugin.
     * - PD_Customer_History_i18n. Defines internationalization functionality.
     * - PD_Customer_History_Admin. Defines all hooks for the admin area.
     * - PD_Customer_History_Public. Defines all hooks for the public side of the site.
     *
     * Create an instance of the loader which will be used to register the hooks
     * with WordPress.
     *
     * @since    1.0.0
     * @access   private
     */
    private function pdwchs_load_dependencies() {
        /**
         * The class responsible for orchestrating the actions and filters of the
         * core plugin.
         */
        require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-pd-customer-history-loader.php';
        /**
         * The class responsible for defining internationalization functionality
         * of the plugin.
         */
        require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-pd-customer-history-i18n.php';
        /**
         * The class responsible for defining all actions that occur in the admin area.
         */
        require_once plugin_dir_path( dirname( __FILE__ ) ) . 'admin/class-pd-customer-history-admin.php';
        /**
         * The class responsible for defining all actions that occur in the public-facing
         * side of the site.
         */
        require_once plugin_dir_path( dirname( __FILE__ ) ) . 'public/class-pd-customer-history-public.php';
        if ( !class_exists( 'WP_List_Table' ) ) {
            require_once ABSPATH . 'wp-admin/includes/class-wp-list-table.php';
        }
        /**
         * The class responsible for managing customer/user information's
         */
        require_once PDWCHS_CUSTOMER_HISTORY_PLUGIN_DIR . 'includes/class-pd-customer-history-customers.php';
        /**
         * The class responsible for managing customer/user order information's
         */
        require_once PDWCHS_CUSTOMER_HISTORY_PLUGIN_DIR . 'includes/class-pd-customer-order-history.php';
        /**
         * The class responsible for email functionality
         */
        require_once PDWCHS_CUSTOMER_HISTORY_PLUGIN_DIR . 'includes/class-pd-customer-history-email.php';
        $this->loader = new PD_Customer_History_Loader();
    }

    /**
     * Define the locale for this plugin for internationalization.
     *
     * Uses the PD_Customer_History_i18n class in order to set the domain and to register the hook
     * with WordPress.
     *
     * @since    1.0.0
     * @access   private
     */
    private function pdwchs_set_locale() {
        $plugin_i18n = new PD_Customer_History_i18n();
        $this->loader->add_action( 'init', $plugin_i18n, 'pdwchs_load_plugin_textdomain' );
    }

    /**
     * Register all of the hooks related to the admin area functionality
     * of the plugin.
     *
     * @since    1.0.0
     * @access   private
     */
    private function pdwchs_define_admin_hooks() {
        $plugin_admin = new PD_Customer_History_Admin($this->pdwchs_get_plugin_name(), $this->pdwchs_get_version());
        $this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'pdwchs_enqueue_styles' );
        $this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'pdwchs_enqueue_scripts' );
        $this->loader->add_action( 'admin_menu', $plugin_admin, 'pdwchs_admin_menu' );
    }

    /**
     * Register all of the hooks related to the public-facing functionality
     * of the plugin.
     *
     * @since    1.0.0
     * @access   private
     */
    private function pdwchs_define_public_hooks() {
        $plugin_public = new PD_Customer_History_Public($this->pdwchs_get_plugin_name(), $this->pdwchs_get_version());
    }

    /**
     * Run the loader to execute all of the hooks with WordPress.
     *
     * @since    1.0.0
     */
    public function pdwchs_run() {
        $this->loader->pdwchs_run_loader();
    }

    /**
     * The name of the plugin used to uniquely identify it within the context of
     * WordPress and to define internationalization functionality.
     *
     * @since     1.0.0
     * @return    string    The name of the plugin.
     */
    public function pdwchs_get_plugin_name() {
        return $this->plugin_name;
    }

    /**
     * The reference to the class that orchestrates the hooks with the plugin.
     *
     * @since     1.0.0
     * @return    PD_Customer_History_Loader    Orchestrates the hooks of the plugin.
     */
    public function get_loader() {
        return $this->loader;
    }

    /**
     * Retrieve the version number of the plugin.
     *
     * @since     1.0.0
     * @return    string    The version number of the plugin.
     */
    public function pdwchs_get_version() {
        return $this->version;
    }

    /**
     * Show action links on the plugin screen.
     *
     * @param mixed $links Plugin Action links.
     *
     * @return array
     */
    public function pdwchs_add_plugin_page_settings_link( $links ) {
        $links[] = '<a href="' . admin_url( 'admin.php?page=pd-woo-settings' ) . '">' . esc_html__( 'Settings', 'puredevs-customer-history-for-woocommerce' ) . '</a>';
        return $links;
    }

    /**
     * Plugin inline update notice.
     *
     * @since    1.0.0
     * @access   public
     */
    public function pdwchs_plugin_update_message( $data, $response ) {
        if ( isset( $data['upgrade_notice'] ) ) {
            printf( '<div class="update-message">%s</div>', wp_kses_post( wpautop( $data['upgrade_notice'] ) ) );
        }
    }

    /**
     * Top selling products.
     *
     * @since    2.1.1
     * @access   public
     */
    public static function pdwchs_top_selling_products_by_month( $limit = 5 ) {
        $first_day_this_month = gmdate( 'Y-m-01' );
        $last_day_this_month  = gmdate( 'Y-m-t' );
        $top_selling_products = array();
        $orders = wc_get_orders( array(
            'limit'        => -1,
            'type'         => 'shop_order',
            'status'       => array('wc-on-hold', 'wc-processing', 'wc-completed'),
            'date_created' => $first_day_this_month . '...' . $last_day_this_month,
        ) );
        if ( !empty( $orders ) ) {
            $product_identifiers = array();
            foreach ( $orders as $order ) {
                $items = wc_get_order( $order )->get_items();
                foreach ( $items as $item ) {
                    array_push( $product_identifiers, $item['product_id'] );
                }
            }
            $top_selling_products = array_count_values( $product_identifiers );
            arsort( $top_selling_products );
            $size = count( $top_selling_products );
            if ( $size > $limit ) {
                $top_selling_products = array_slice(
                    $top_selling_products,
                    0,
                    $limit,
                    true
                );
            }
        }
        return $top_selling_products;
    }
}
