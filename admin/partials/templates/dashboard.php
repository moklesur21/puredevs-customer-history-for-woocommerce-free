<?php

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Template for customer history dashboard.
 */
include 'top-nav.php';
?>

<div id="pd-customer-history">
	<div id="dashboard" class="wrap">
		<h1><?php 
echo esc_html__( 'Dashboard', 'puredevs-customer-history-for-woocommerce' );
?></h1>
		<div class="pd-woo-dashboard">
			<?php 
include 'dashboard/top-customers.php';
include 'dashboard/last-orders.php';
include 'dashboard/top-selling-products.php';
?>
		</div>
	</div>
</div>
