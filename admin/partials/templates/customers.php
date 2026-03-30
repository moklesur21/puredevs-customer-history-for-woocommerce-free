<?php

defined( 'ABSPATH' ) or exit;
include 'top-nav.php';
?>
<div id="pd-woocommerce-customer-history">
	<div id="customers" class="wrap">
		<h1><?php 
echo esc_html__( 'Customer List', 'puredevs-customer-history-for-woocommerce' );
?></h1>
		<?php // phpcs:disable WordPress.Security.NonceVerification.Recommended -- Read-only GET search form; standard WP_List_Table pattern. ?>
		<form action="" method="get">
			<fieldset>
				<legend><?php echo esc_html__( 'Advance Search:', 'puredevs-customer-history-for-woocommerce' ); ?></legend>
				<input type="hidden" name="page" value="<?php 
echo esc_attr( sanitize_text_field( wp_unslash( isset( $_REQUEST['page'] ) ? $_REQUEST['page'] : '' ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
?>" />
				<?php 
?>
				<div class="pd-wcch-form-group">
					<label class="pd-wcch-title pd-wcch-inline-block pd-wcch-mr-30"><?php 
echo esc_html__( 'No. of orders :', 'puredevs-customer-history-for-woocommerce' );
?> </label>
					<select name="order_number" class="pd-wcch-select pd-wcch-inline-block">
						<option value=""><?php echo esc_html__( '-- Select One --', 'puredevs-customer-history-for-woocommerce' ); ?></option>
						<option value="<?php 
echo esc_attr( 'equal' );
?>" <?php 
if ( !empty( $_GET['order_number'] ) && $_GET['order_number'] == 'equal' ) {
    ?>selected<?php 
}
?>><?php 
echo esc_html__( 'Equal', 'puredevs-customer-history-for-woocommerce' );
?></option>
						<option value="<?php 
echo esc_attr( 'greater_then' );
?>" <?php 
if ( !empty( $_GET['order_number'] ) && $_GET['order_number'] == 'greater_then' ) {
    ?>selected<?php 
}
?>><?php 
echo esc_html__( 'Greater then', 'puredevs-customer-history-for-woocommerce' );
?></option>
						<option value="<?php 
echo esc_attr( 'less_then' );
?>" <?php 
if ( !empty( $_GET['order_number'] ) && $_GET['order_number'] == 'less_then' ) {
    ?>selected<?php 
}
?>><?php 
echo esc_html__( 'Less then', 'puredevs-customer-history-for-woocommerce' );
?></option>
					</select>

					<div class="pd-wcch-inpu-wrapper <?php 
if ( empty( $_GET['order_number_input'] ) ) {
    echo esc_attr( 'd-none' );
}
?>">
						<input type="text" class="pd-wcch-form-control pd-wcch-inline-block" name="order_number_input" value="<?php
if ( !empty( $_GET['order_number_input'] ) ) {
    echo esc_attr( sanitize_text_field( wp_unslash( $_GET['order_number_input'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
}
?>">
						<button type="button" class="pd-wcch-btn pd-wcch-inline-block  pd-wcch-close button btn">&#10005;</button>
					</div>
				</div>

				<div class="pd-wcch-form-group">
					<label class="pd-wcch-title pd-wcch-inline-block pd-wcch-mr-30"><?php 
echo esc_html__( 'Total Spent :', 'puredevs-customer-history-for-woocommerce' );
?> </label>
					<select name="total_spent" class="pd-wcch-select pd-wcch-inline-block">
						<option value=""><?php echo esc_html__( '-- Select One --', 'puredevs-customer-history-for-woocommerce' ); ?></option>
						<option value="<?php 
echo esc_attr( 'equal' );
?>" <?php 
if ( !empty( $_GET['total_spent'] ) && $_GET['total_spent'] == 'equal' ) {
    ?>selected<?php 
}
?>><?php 
echo esc_html__( 'Equal', 'puredevs-customer-history-for-woocommerce' );
?></option>
						<option value="<?php 
echo esc_attr( 'greater_then' );
?>" <?php 
if ( !empty( $_GET['total_spent'] ) && $_GET['total_spent'] == 'greater_then' ) {
    ?>selected<?php 
}
?>><?php 
echo esc_html__( 'Greater then', 'puredevs-customer-history-for-woocommerce' );
?></option>
						<option value="<?php 
echo esc_attr( 'less_then' );
?>" <?php 
if ( !empty( $_GET['total_spent'] ) && $_GET['total_spent'] == 'less_then' ) {
    ?>selected<?php 
}
?>><?php 
echo esc_html__( 'Less then', 'puredevs-customer-history-for-woocommerce' );
?></option>
					</select>

					<div class="pd-wcch-inpu-wrapper <?php 
if ( empty( $_GET['total_spent_input'] ) ) {
    echo esc_attr( 'd-none' );
}
?>">
						<input type="text" class="pd-wcch-form-control pd-wcch-inline-block" name="total_spent_input" value="<?php
if ( !empty( $_GET['total_spent_input'] ) ) {
    echo esc_attr( sanitize_text_field( wp_unslash( $_GET['total_spent_input'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
}
?>">
						<button type="button" class="pd-wcch-btn pd-wcch-inline-block  pd-wcch-close button btn">&#10005;</button>
					</div>
				</div>
				<?php 
?>
				<div class="pd-wcch-form-group">
					<label class="pd-wcch-title pd-wcch-inline-block pd-wcch-mr-30"><?php 
echo esc_html__( 'Product Purchased :', 'puredevs-customer-history-for-woocommerce' );
?> </label>
					<select name="product_filter" id="product_filter" class="pd-wcch-select pd-wcch-product-filter pd-wcch-inline-block" style="min-width: 300px;">
						<option value="">-- <?php 
echo esc_html__( 'Search and select a product', 'puredevs-customer-history-for-woocommerce' );
?> --</option>
						<?php 
// Get all products
$args = array(
    'limit'   => -1,
    'status'  => 'publish',
    'orderby' => 'name',
    'order'   => 'ASC',
);
$products = wc_get_products( $args );
if ( !empty( $products ) ) {
    foreach ( $products as $product ) {
        $selected = ( !empty( $_GET['product_filter'] ) && $_GET['product_filter'] == $product->get_id() ? 'selected' : '' );
        echo '<option value="' . esc_attr( $product->get_id() ) . '" ' . esc_attr( $selected ) . '>' . esc_html( $product->get_name() ) . ' (ID: ' . esc_html( $product->get_id() ) . ')</option>';
    }
}
?>
					</select>

					<div class="pd-wcch-inpu-wrapper <?php 
if ( empty( $_GET['product_filter'] ) ) {
    echo esc_attr( 'd-none' );
}
?>">
						<button type="button" class="pd-wcch-btn pd-wcch-inline-block pd-wcch-close button btn">&#10005;</button>
					</div>
				</div>
				<button type="submit" class="pd-wcch-btn button btn boldText"><?php
echo esc_html__( 'Search', 'puredevs-customer-history-for-woocommerce' );
?></button>
			</fieldset>
		</form>
		<?php // phpcs:enable WordPress.Security.NonceVerification.Recommended ?>
		<?php 
?>	
		<?php
$download_url = add_query_arg( array(
	'download_cus_info' => 'true',
	'_wpnonce'          => wp_create_nonce( 'pdwchs_download_csv' ),
) );
?>
		<div class="pd-wcch-download"><a class="button btn" href="<?php
echo esc_url( $download_url );
?>"><?php
echo esc_html__( 'Download', 'puredevs-customer-history-for-woocommerce' );
?></a></div>
        <?php 
$customer = new PD_Customer_History_Customers();
$customer->prepare_items();
$customer->display();
?>
	</div>
</div>
