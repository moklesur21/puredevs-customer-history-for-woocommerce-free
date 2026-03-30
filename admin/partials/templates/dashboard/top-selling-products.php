<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="pd-woo-main-container">
    <div class="pd-woo-panel">
        <div class="pd-woo-header pd-woo-clearfix">
            <h2 class="pd-woo-float-left"><span class="dashicons dashicons-products"></span>&nbsp;&nbsp;
                <?php 
echo esc_html__( 'Top Selling Products by This Month', 'puredevs-customer-history-for-woocommerce' );
?>
            </h2>
            <div class="chart-table-toggle pd-woo-float-right">
                <span class="pd-toggle-btn pd-active-btn" data-target="pd-table-content">
                    <span class="dashicons dashicons-editor-table" title="<?php 
echo esc_attr__( 'Table View', 'puredevs-customer-history-for-woocommerce' );
?>"></span>
				</span>
				<?php 
?>
                <span class="toggle-section toggle-btn pd-woo-toggle-btn" data-toggle-content="section-top-users">
					<span class="dashicons dashicons-arrow-down-alt2" title="<?php 
echo esc_attr__( 'Click to Expend', 'puredevs-customer-history-for-woocommerce' );
?>"></span>
                </span>
            </div>
        </div>
        <div id="section-top-users" class="pd-woo-clearfix">
            <table class="wp-list-table widefat fixed striped posts pd-table-content">
                <tr>
                    <th><?php 
echo esc_html__( 'Product Name', 'puredevs-customer-history-for-woocommerce' );
?></th>
                    <th><?php 
echo esc_html__( 'Purchase Count', 'puredevs-customer-history-for-woocommerce' );
?></th>
                </tr>
		        <?php 
$top_selling_products = PD_Customer_History::pdwchs_top_selling_products_by_month( 5 );
if ( !empty( $top_selling_products ) ) {
    foreach ( $top_selling_products as $key => $val ) {
        $product = get_post( $key );
        ?>
                        <tr>
                            <td>
                                <a href="<?php echo esc_url( get_permalink( $key ) ); ?>" target="_blank">
                                    <?php 
        echo esc_html( $product->post_title );
        ?>
                                </a>
                            </td>
                            <td><?php 
        echo esc_html( $val );
        ?></td>
                        </tr>
                    <?php 
    }
    ?>
                <?php 
}
?>
            </table>
        </div>
    </div>
</div>