<?php

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              https://puredevs.com/
 * @since             1.0.0
 * @package           PD_Customer_History
 *
 * @wordpress-plugin
 * Plugin Name:       PureDevs Customer History for WooCommerce
 * Plugin URI:		  https://wordpress.org/plugins/puredevs-customer-history-for-woocommerce
 * Description:       It helps you understand how your customers behave on site. It allows you to see how many pagesthey have visited, the orders they have completed, the search term they have used, and many more.
 * Version:           2.1.8
 * Author:            PureDevs
 * Author URI:        https://puredevs.com/
 * License:           GPL-2.0+
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       puredevs-customer-history-for-woocommerce
 * Domain Path:       /languages
 * Requires Plugins:  woocommerce
 */
// If this file is called directly, abort.
if ( !defined( 'WPINC' ) ) {
    die;
}

if ( !function_exists( 'pdwchs_woo_customer_history_admin_notice' ) ) {
    /**
     * Show an admin notice if WooCommerce is deactivated.
     *
     * @return void
     */
    function pdwchs_woo_customer_history_admin_notice() {
        ?>
        <div class="error">
            <p><?php 
        esc_html_e( 'PureDevs Customer History for WooCommerce is enabled but not effective. In order to work it requires WooCommerce.', 'puredevs-customer-history-for-woocommerce' );
        ?></p>
        </div>
        <?php 
    }

}
add_action( 'plugins_loaded', 'pdwchs_woo_customer_history_install', 12 );
/**
 * Currently plugin version.
 * Start at version 1.0.0 and use SemVer - https://semver.org
 * Rename this for your plugin and update it as you release new versions.
 */
define( 'PDWCHS_CUSTOMER_HISTORY_VERSION', '2.1.8' );
define( 'PDWCHS_CUSTOMER_HISTORY_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'PDWCHS_CUSTOMER_HISTORY_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );
define( 'PDWCHS_CUSTOMER_HISTORY_ADMIN_TEMPLATE_DIR', PDWCHS_CUSTOMER_HISTORY_PLUGIN_DIR . 'admin/partials/templates' );
/**
 * Runs code during plugin activation.
 *
 * @return void
 */
function pdwchs_activate_customer_history() {
    require_once plugin_dir_path( __FILE__ ) . 'includes/class-pd-customer-history-activator.php';
    PD_Customer_History_Activator::pdwchs_activate();
}

/**
 * Runs code during plugin deactivation.
 *
 * @return void
 */
function pdwchs_deactivate_customer_history() {
    require_once plugin_dir_path( __FILE__ ) . 'includes/class-pd-customer-history-deactivator.php';
    PD_Customer_History_Deactivator::pdwchs_deactivate();
}

register_activation_hook( __FILE__, 'pdwchs_activate_customer_history' );
register_deactivation_hook( __FILE__, 'pdwchs_deactivate_customer_history' );
/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-pd-customer-history.php';
/**
 * Begins execution of the plugin.
 *
 * @return void
 */
function pdwchs_run_customer_history() {
    global $pd_customer_history;
    $pd_customer_history = new PD_Customer_History();
    $pd_customer_history->pdwchs_run();
}

/**
 * Installs the plugin and checks for WooCommerce dependency.
 *
 * @return void
 */
function pdwchs_woo_customer_history_install() {
    if ( !function_exists( 'WC' ) ) {
        add_action( 'admin_notices', 'pdwchs_woo_customer_history_admin_notice' );
    } else {
        pdwchs_run_customer_history();
    }
}
