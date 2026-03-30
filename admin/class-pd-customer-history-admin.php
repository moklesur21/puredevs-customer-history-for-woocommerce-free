<?php

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://puredevs.com/
 * @since      1.0.0
 *
 * @package    PD_Customer_History
 * @subpackage PD_Customer_History/admin
 */
/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    PD_Customer_History
 * @subpackage PD_Customer_History/admin
 * @author     PureDevs <admin@puredevs.com>
 */
class PD_Customer_History_Admin {
    /**
     * The ID of this plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $plugin_name    The ID of this plugin.
     */
    private $plugin_name;

    /**
     * The version of this plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $version    The current version of this plugin.
     */
    private $version;

    /**
     * Initialize the class and set its properties.
     *
     * @since    1.0.0
     * @param      string    $plugin_name       The name of this plugin.
     * @param      string    $version    The version of this plugin.
     */
    public function __construct( $plugin_name, $version ) {
        $this->plugin_name = $plugin_name;
        $this->version = $version;
    }

    /**
     * Register the stylesheets for the admin area.
     *
     * @since    1.0.0
     */
    public function pdwchs_enqueue_styles() {
        /**
         * This function is provided for demonstration purposes only.
         *
         * An instance of this class should be passed to the run() function
         * defined in PD_Customer_History_Loader as all of the hooks are defined
         * in that particular class.
         *
         * The PD_Customer_History_Loader will then create the relationship
         * between the defined hooks and the functions defined in this
         * class.
         */
        wp_enqueue_style(
            'pdwchs-daterangepicker',
            plugin_dir_url( __FILE__ ) . 'css/daterangepicker.css',
            array(),
            $this->version,
            'all'
        );
        wp_enqueue_style(
            'pdwchs-admin-style',
            plugin_dir_url( __FILE__ ) . 'css/pd-customer-history-admin.css',
            array(),
            $this->version,
            'all'
        );
    }

    /**
     * Register the JavaScript for the admin area.
     *
     * @since    1.0.0
     */
    public function pdwchs_enqueue_scripts() {
        /**
         * This function is provided for demonstration purposes only.
         *
         * An instance of this class should be passed to the run() function
         * defined in PD_Customer_History_Loader as all of the hooks are defined
         * in that particular class.
         *
         * The PD_Customer_History_Loader will then create the relationship
         * between the defined hooks and the functions defined in this
         * class.
         */
        wp_enqueue_script( 'moment' );
        wp_enqueue_script(
            'pdwchs-daterangepicker',
            plugin_dir_url( __FILE__ ) . 'js/daterangepicker.js',
            array( 'jquery', 'moment' ),
            $this->version,
            false
        );
        add_thickbox();
        // Enqueue Select2 for product filter on customers page
        if ( isset( $_GET['page'] ) && sanitize_text_field( wp_unslash( $_GET['page'] ) ) === 'pd-woo-customers' ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            // Use WooCommerce's SelectWoo for better compatibility
            wp_enqueue_script( 'selectWoo' );
            wp_enqueue_style( 'select2' );
            // Also enqueue WooCommerce admin styles for consistent look
            wp_enqueue_style( 'woocommerce_admin_styles' );
        }
        wp_enqueue_script(
            'pdwchs-admin-script',
            plugin_dir_url( __FILE__ ) . 'js/pd-customer-history-admin.js',
            array('jquery'),
            $this->version,
            false
        );
    }

    /*
     *  Admin Menu and Separator
     */
    function pdwchs_admin_menu() {
        global $menu;
        $capability = 'manage_woocommerce';
        $dashboard_page = add_menu_page(
            __( 'PD Customer History', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Customer History', 'puredevs-customer-history-for-woocommerce' ),
            $capability,
            'pd-woo-dashboard',
            array($this, 'pdwchs_woo_dashboard'),
            'dashicons-analytics',
            '55.5'
        );
        add_submenu_page(
            'pd-woo-dashboard',
            __( 'Dashboard', 'puredevs-customer-history-for-woocommerce' ),
            '<span id="pd-dashboard-menu">' . esc_html__( 'Dashboard', 'puredevs-customer-history-for-woocommerce' ) . '</span>',
            $capability,
            'pd-woo-dashboard',
            array($this, 'pdwchs_woo_dashboard')
        );
        add_submenu_page(
            'pd-woo-dashboard',
            __( 'PD Customers', 'puredevs-customer-history-for-woocommerce' ),
            '<span id="pd-customers-menu">' . esc_html__( 'Customers & Users', 'puredevs-customer-history-for-woocommerce' ) . '</span>',
            $capability,
            'pd-woo-customers',
            array($this, 'pdwchs_all_customers')
        );
        add_submenu_page(
            '',
            __( 'PD Customer', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Customer', 'puredevs-customer-history-for-woocommerce' ),
            $capability,
            'pd-woo-customer',
            array($this, 'pdwchs_customer_details')
        );
        add_submenu_page(
            '',
            __( 'PD Customer Email', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Customer Email', 'puredevs-customer-history-for-woocommerce' ),
            $capability,
            'pd-woo-customer-email',
            array($this, 'pdwchs_customer_email')
        );
        add_submenu_page(
            'pd-woo-dashboard',
            __( 'Order History', 'puredevs-customer-history-for-woocommerce' ),
            '<span id="pd-order-history-menu">' . esc_html__( 'Order History', 'puredevs-customer-history-for-woocommerce' ) . '</span>',
            $capability,
            'pd-woo-order-history',
            array($this, 'pdwchs_order_history')
        );
        add_submenu_page(
            'pd-woo-dashboard',
            __( 'Settings', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Settings', 'puredevs-customer-history-for-woocommerce' ),
            $capability,
            'pd-woo-settings',
            array($this, 'pdwchs_admin_settings')
        );
        add_submenu_page(
            'pd-woo-dashboard',
            __( 'Pro Version', 'puredevs-customer-history-for-woocommerce' ),
            '<span id="pd-pro-version-menu">&#9733; ' . esc_html__( 'Pro Version', 'puredevs-customer-history-for-woocommerce' ) . '</span>',
            $capability,
            'pd-woo-pro-version',
            array($this, 'pdwchs_pro_version')
        );

    }

    /*
     *  Callback functions
     */
    function pdwchs_woo_dashboard() {
        require PDWCHS_CUSTOMER_HISTORY_ADMIN_TEMPLATE_DIR . '/dashboard.php';
    }

    /**
     * Display all customers page.
     */
    function pdwchs_all_customers() {
        require PDWCHS_CUSTOMER_HISTORY_ADMIN_TEMPLATE_DIR . '/customers.php';
    }

    /**
     * Display plugin settings page.
     */
    function pdwchs_admin_settings() {
        require PDWCHS_CUSTOMER_HISTORY_ADMIN_TEMPLATE_DIR . '/plugin-settings.php';
    }

    /**
     * Display customer details page.
     */
    function pdwchs_customer_details() {
        $screen = get_current_screen();
        require PDWCHS_CUSTOMER_HISTORY_ADMIN_TEMPLATE_DIR . '/customer-details.php';
    }

    /**
     * Display customer email page.
     */
    function pdwchs_customer_email() {
        require PDWCHS_CUSTOMER_HISTORY_ADMIN_TEMPLATE_DIR . '/customer-email.php';
    }

    /**
     * Display order history page.
     */
    function pdwchs_order_history() {
        require PDWCHS_CUSTOMER_HISTORY_ADMIN_TEMPLATE_DIR . '/order-history.php';
    }

    /**
     * Display pro version page.
     */
    function pdwchs_pro_version() {
        require PDWCHS_CUSTOMER_HISTORY_ADMIN_TEMPLATE_DIR . '/pro-version.php';
    }

    /**
     * AJAX handler for product search.
     * Fallback handler in case WooCommerce's handler doesn't work.
     *
     * @since    1.0.0
     */
    public function pdwchs_ajax_product_search() {
        check_ajax_referer( 'search-products', 'security' );
        $term = ( isset( $_GET['term'] ) ? sanitize_text_field( wp_unslash( $_GET['term'] ) ) : '' );
        $limit = ( isset( $_GET['limit'] ) ? absint( wp_unslash( $_GET['limit'] ) ) : 20 );
        if ( empty( $term ) ) {
            wp_die();
        }
        $data_store = WC_Data_Store::load( 'product' );
        $product_ids = $data_store->search_products(
            $term,
            '',
            true,
            false,
            $limit
        );
        $products = array();
        foreach ( $product_ids as $product_id ) {
            $product = wc_get_product( $product_id );
            if ( !$product ) {
                continue;
            }
            $products[$product_id] = rawurldecode( wp_strip_all_tags( $product->get_formatted_name() ) );
        }
        wp_send_json( $products );
    }

}
