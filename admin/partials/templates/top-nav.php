<?php

defined( 'ABSPATH' ) or exit;
/*
 *	Plugin Top Navigation
 */
?>
<?php // phpcs:disable WordPress.Security.NonceVerification.Recommended -- Read-only $_GET['page'] checks for active nav tab highlighting. ?>
<h2 class="nav-tab-wrapper top-nav">
    <a href="<?php echo esc_url( admin_url( 'admin.php?page=pd-woo-dashboard' ) ); ?>" class="nav-tab <?php
if ( isset( $_GET['page'] ) && $_GET['page'] == 'pd-woo-dashboard' ) {
    ?>nav-tab-active<?php
}
?>" id="pd-dashboard-tab"><span class="dashicons dashicons-dashboard"></span><?php
echo esc_html__( 'Dashboard', 'puredevs-customer-history-for-woocommerce' );
?></a>
    <a href="<?php echo esc_url( admin_url( 'admin.php?page=pd-woo-customers' ) ); ?>" class="nav-tab <?php
if ( isset( $_GET['page'] ) && $_GET['page'] == 'pd-woo-customers' ) {
    ?>nav-tab-active<?php
}
?>" id="pd-customers-tab"><span class="dashicons dashicons-admin-users"></span><?php
echo esc_html__( 'Customers & Users', 'puredevs-customer-history-for-woocommerce' );
?></a>
    <a href="<?php echo esc_url( admin_url( 'admin.php?page=pd-woo-order-history' ) ); ?>" class="nav-tab <?php
if ( isset( $_GET['page'] ) && $_GET['page'] == 'pd-woo-order-history' ) {
    ?>nav-tab-active<?php
}
?>" id="pd-order-history-tab"><span class="dashicons dashicons-clock"></span><?php
echo esc_html__( 'Order History', 'puredevs-customer-history-for-woocommerce' );
?></a>
    <?php
do_action( 'pchfw_top_nav' );
?>
    <a href="<?php echo esc_url( admin_url( 'admin.php?page=pd-woo-settings' ) ); ?>" class="nav-tab <?php
if ( isset( $_GET['page'] ) && $_GET['page'] == 'pd-woo-settings' ) {
    ?>nav-tab-active<?php
}
?>" id="pd-settings-tab"><span class="dashicons dashicons-admin-settings"></span><?php
echo esc_html__( 'Settings', 'puredevs-customer-history-for-woocommerce' );
?></a>
    <a href="<?php echo esc_url( admin_url( 'admin.php?page=pd-woo-pro-version' ) ); ?>" class="nav-tab <?php
if ( isset( $_GET['page'] ) && $_GET['page'] == 'pd-woo-pro-version' ) {
    ?>nav-tab-active<?php
}
?>" id="pd-pro-version-tab"><span class="dashicons dashicons-star-filled"></span><?php
echo esc_html__( 'Pro Version', 'puredevs-customer-history-for-woocommerce' );
?></a>
</h2>
<?php // phpcs:enable WordPress.Security.NonceVerification.Recommended ?>
