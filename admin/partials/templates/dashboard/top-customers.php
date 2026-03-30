<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="pd-woo-main-container">
    <div class="pd-woo-panel">
        <div class="pd-woo-header pd-woo-clearfix">
            <h2 class="pd-woo-float-left"><span class="dashicons dashicons-groups"></span>&nbsp;&nbsp;
                <?php echo esc_html__( 'Top Customers', 'puredevs-customer-history-for-woocommerce' ); ?>
            </h2>
            <div class="chart-table-toggle pd-woo-float-right">
                <span class="pd-toggle-btn pd-active-btn" data-target="pd-table-content">
                    <span class="dashicons dashicons-editor-table" title="<?php echo esc_attr__( 'Table View', 'puredevs-customer-history-for-woocommerce' ); ?>"></span>
				</span>
                <span>
                    <a href="<?php echo esc_url( admin_url( 'admin.php?page=pd-woo-customers' ) ); ?>" class="view-all-link">
                        <span class="dashicons dashicons-admin-site-alt2" title="<?php echo esc_attr__( 'View All', 'puredevs-customer-history-for-woocommerce' ); ?>"></span>
                    </a>
				</span>
                <span class="toggle-section toggle-btn pd-woo-toggle-btn" data-toggle-content="section-top-users">
					<span class="dashicons dashicons-arrow-down-alt2" title="<?php echo esc_attr__( 'Click to Expend', 'puredevs-customer-history-for-woocommerce' ); ?>"></span>
                </span>
            </div>
        </div>
        <div id="section-top-users" class="pd-woo-clearfix">
            <table class="wp-list-table widefat fixed striped posts pd-table-content">
                <tr>
                    <th><?php echo esc_html__( 'Customer', 'puredevs-customer-history-for-woocommerce' ); ?></th>
                    <th><?php echo esc_html__( 'Total Amount', 'puredevs-customer-history-for-woocommerce' ); ?></th>
                    <th><?php echo esc_html__( 'Total Orders', 'puredevs-customer-history-for-woocommerce' ); ?></th>
                </tr>
		        <?php
		        $top_customers = array();
		        $customers     = PD_Customer_History_Customers::pdwchs_woo_get_all_customers( '', '' );
				$data_sync_enabled = get_option( 'woocommerce_custom_orders_table_data_sync_enabled' );
		        if ( get_option( 'pd-woo-hide_users_with_no_orders' ) ) {

		            if( !empty( $customers ) ):
                        foreach ( $customers as $key => $user ) {
							if( isset( $data_sync_enabled ) && $data_sync_enabled == 'yes' ){
								$order_count = count( get_posts( array(
									'numberposts' => - 1,
									'meta_key'    => '_customer_user', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
									'meta_value'  => $user->ID, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
									'post_type'   => 'shop_order',
									'post_status' => 'any',
									'post_parent' => '0',
								) ) );
							}else{
								$order_count = wc_get_customer_order_count( $user->ID );
							}
                            if ( ! $order_count > 0 ) {
                                unset( $customers[ $key ] );
                            }
                        }
			        endif;
		        }

		        if ( !empty( $customers ) ) :
                    foreach ( $customers as $customer ) {
                        $total_spent = PD_Customer_History_Customers::pdwchs_woo_get_customer_total_spent( $customer->ID );
						if( isset( $data_sync_enabled ) && $data_sync_enabled == 'yes' ){
							$order_count                 = count( get_posts( array(
								'numberposts' => - 1,
								'meta_key'    => '_customer_user', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
								'meta_value'  => $customer->ID, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
								'post_type'   => 'shop_order',
								'post_status' => 'any',
								'post_parent' => '0',
							) ) );
						}else{
							$order_count = wc_get_customer_order_count( $customer->ID );
						}
                        $top_customer['user_id']     = $customer->ID;
                        $top_customer['user_name']   = ( $customer->first_name != '' || $customer->last_name != '' ) ? esc_html( $customer->first_name . ' ' . $customer->last_name ) : esc_html( $customer->display_name );
                        $top_customer['total_spent'] = $total_spent;
                        $top_customer['order_count'] = $order_count;
                        array_push( $top_customers, $top_customer );
                    }
		        endif;
		        $spent = array();
		        if ( !empty( $top_customers ) ) :
                    foreach ( $top_customers as $key => $row ) {
                        $spent[ $key ] = $row['total_spent'];
                    }
                    array_multisort( $spent, SORT_DESC, $top_customers );
                    $top_customers = array_slice( $top_customers, 0, 5 );
					
                    foreach ( $top_customers as $customer ) {
                        ?>
                        <tr>
                            <td>
                                <span class="dashicons dashicons-admin-users"></span>
                                <a href="<?php echo esc_url( admin_url( 'admin.php?page=pd-woo-customer&user_id=' . absint( $customer['user_id'] ) ) ); ?>"
                                   target="_blank">
                                    <?php echo esc_html( $customer['user_name'] ); ?>
                                </a>
                            </td>
                            <td><?php echo esc_html( get_woocommerce_currency_symbol() . $customer['total_spent'] ); ?></td>
                            <td><?php echo esc_html( $customer['order_count'] ); ?></td>
                        </tr>
                    <?php } ?>
                <?php endif;?>
            </table>
        </div>
    </div>
</div>
