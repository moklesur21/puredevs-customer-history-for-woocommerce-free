<?php

defined( 'ABSPATH' ) or exit;
// phpcs:disable WordPress.Security.NonceVerification.Recommended
$date_range = ( ! empty( $_GET['start_date'] ) && ! empty( $_GET['end_date'] ) ? gmdate( 'm-d-Y', strtotime( sanitize_text_field( wp_unslash( $_GET['start_date'] ) ) ) ) . ' - ' . gmdate( 'm-d-Y', strtotime( sanitize_text_field( wp_unslash( $_GET['end_date'] ) ) ) ) : '' );
// phpcs:enable WordPress.Security.NonceVerification.Recommended
include 'top-nav.php';
?>
<div id="pd-woocommerce-order-history">
	<div id="orders" class="wrap">
		<h1><?php 
echo esc_html__( 'Order History', 'puredevs-customer-history-for-woocommerce' );
?></h1>
        <?php 
$search_start_date = '';
$search_end_date   = '';
// phpcs:disable WordPress.Security.NonceVerification.Recommended
if ( isset( $_GET['start_date'] ) && ! empty( $_GET['start_date'] ) ) {
    $search_start_date = sanitize_text_field( wp_unslash( $_GET['start_date'] ) );
}
if ( isset( $_GET['end_date'] ) && ! empty( $_GET['end_date'] ) ) {
    $search_end_date = sanitize_text_field( wp_unslash( $_GET['end_date'] ) );
}
// phpcs:enable WordPress.Security.NonceVerification.Recommended
?>
		<form action="" method="get">
			<fieldset>
				<legend><?php 
echo esc_html__( 'Advance Search:', 'puredevs-customer-history-for-woocommerce' );
?></legend>
				<input type="hidden" name="page" value="<?php
echo esc_attr( sanitize_text_field( wp_unslash( isset( $_REQUEST['page'] ) ? $_REQUEST['page'] : '' ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
?>" />
				<div class="pd-wcch-form-group">
					<label class="pd-wcch-title pd-wcch-inline-block pd-wcch-mr-30"><?php 
echo esc_html__( 'Date :', 'puredevs-customer-history-for-woocommerce' );
?> </label>
					<input type="text" id="daterange" class="pd-wcch-select2" value="<?php 
echo esc_attr( $date_range );
?>" placeholder="<?php 
echo esc_attr__( 'Select Date Range', 'puredevs-customer-history-for-woocommerce' );
?>" autocomplete="off"/>
					<input type="hidden" name="start_date" value="<?php 
echo esc_attr( $search_start_date );
?>" id="start-date" />
					<input type="hidden" name="end_date" value="<?php 
echo esc_attr( $search_end_date );
?>" id="end-date" />
					<div class="pd-wcch-inpu-wrapper pd-wcch-close-cus-wrap  d-none">
						<button type="button" class="pd-wcch-btn pd-wcch-inline-block  pd-wcch-close-cus button btn">&#10005;</button>
					</div>
				</div>
				<?php 
?>
				<button type="submit" class="pd-wcch-btn button btn boldText"><?php 
echo esc_html__( 'Search', 'puredevs-customer-history-for-woocommerce' );
?></button>
			</fieldset>
		</form>
		<?php 
?>
		<h2><?php 
echo esc_html__( 'Last Orders', 'puredevs-customer-history-for-woocommerce' );
?></h2>
        <?php 
$orders = new PD_Customer_Order_History();
$orders->prepare_items();
$orders->display();
?>
	</div>
</div>
