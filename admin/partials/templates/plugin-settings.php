<?php

defined( 'ABSPATH' ) or exit;
/*
 *	Plugin Settings
 */
?>

<?php 
include 'top-nav.php';
?>
<div id="pd-customer-history">
	<div id="settings" class="wrap">
		<h1><?php 
echo esc_html__( 'Settings', 'puredevs-customer-history-for-woocommerce' );
?></h1>
		<hr />
        <?php 
if ( isset( $_POST['act'] ) && sanitize_key( wp_unslash( $_POST['act'] ) ) === 'save' ) {
    if ( !isset( $_POST['save_customer_history_settings'] ) || !wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['save_customer_history_settings'] ) ), 'save_customer_history_settings_action' ) ) {
        ?>
                <div class="error">
                    <p><?php 
        esc_html_e( 'Security check failed!', 'puredevs-customer-history-for-woocommerce' );
        ?></p>
                </div>
                <?php 
    } else {
        $results_per_page_input          = isset( $_POST['results_per_page'] ) ? absint( wp_unslash( $_POST['results_per_page'] ) ) : 10;
        $hide_users_with_no_orders_input = isset( $_POST['hide_users_with_no_orders'] ) ? sanitize_text_field( wp_unslash( $_POST['hide_users_with_no_orders'] ) ) : '';
        $result_per_page      = update_option( 'pd-woo-results_per_page', $results_per_page_input );
        $hide_users_with_no_order = update_option( 'pd-woo-hide_users_with_no_orders', $hide_users_with_no_orders_input );
        if ( isset( $_POST['generate_weekly_report'] ) && !empty( $_POST['generate_weekly_report'] ) ) {
            $generate_weekly_report      = array_map( 'sanitize_text_field', wp_unslash( (array) $_POST['generate_weekly_report'] ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.MissingUnslash,WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
            $save_generate_weekly_report = update_option( 'pd-woo-generate_weekly_report', $generate_weekly_report );
        } else {
            $save_generate_weekly_report = delete_option( 'pd-woo-generate_weekly_report' );
        }
        $send_weekly_report_to = isset( $_POST['send_weekly_report_to'] ) ? sanitize_email( wp_unslash( $_POST['send_weekly_report_to'] ) ) : '';
        $save_send_weekly_report_to = update_option( 'pd-woo-send_weekly_report_to', $send_weekly_report_to );
        if ( $result_per_page || $hide_users_with_no_order || $save_generate_weekly_report || $save_send_weekly_report_to ) {
            ?>
                    <div class="updated">
                        <p><?php 
            esc_html_e( 'Settings Saved', 'puredevs-customer-history-for-woocommerce' );
            ?></p>
                    </div>
                    <?php 
        }
    }
}
?>
		<form id="group-form" class="settings-form" action="<?php echo esc_url( admin_url( 'admin.php?page=pd-woo-settings' ) ); ?>" method="post">
            <?php 
wp_nonce_field( 'save_customer_history_settings_action', 'save_customer_history_settings' );
?>
			<input type="hidden" name="act" value="save">
			<table class="form-table">
				<tbody>
					<tr class="general_tags">
						<table class="general_tags_container">
							<tr class="general_tags_heading">
								<th colspan="2"><h2><?php 
echo esc_html__( 'General Settings', 'puredevs-customer-history-for-woocommerce' );
?></h2></th>
							</tr>
							<tr><td><br></td></tr>
							<tr>
								<th scope="row"><label for="results_per_page"><?php 
echo esc_html__( 'Results per page :', 'puredevs-customer-history-for-woocommerce' );
?></label></th>
								<td><input name="results_per_page" type="number" class="small-text" placeholder="10" value="<?php 
echo esc_attr( get_option( 'pd-woo-results_per_page' ) );
?>"></td>
							</tr>
							<?php 
?>

							<tr>
								<th scope="row"><label for="hide_users_with_no_orders"><?php 
echo esc_html__( 'Hide users with no orders :', 'puredevs-customer-history-for-woocommerce' );
?></label></th>
								<td>
									<select name="hide_users_with_no_orders">
										<option value="0"><?php 
echo esc_html__( 'No', 'puredevs-customer-history-for-woocommerce' );
?></option>
										<option value="1"<?php 
echo ( get_option( 'pd-woo-hide_users_with_no_orders' ) ? ' selected="selected"' : '' );
?>><?php 
echo esc_html__( 'Yes', 'puredevs-customer-history-for-woocommerce' );
?></option>
									</select>
								</td>
							</tr>
						</table>
					</tr>
					<tr class="weekly_reports">
						<table class="weekly_reports_container">
							<tr class="weekly_reports_heading">
								<th colspan="2"><h2><?php 
echo esc_html__( 'Weekly reports', 'puredevs-customer-history-for-woocommerce' );
?></h2></th>
							</tr>
							<tr><td><br></td></tr>
							<tr>
								<th scope="row"><label for="generate_weekly_report"><?php 
echo esc_html__( 'Generate weekly reports :', 'puredevs-customer-history-for-woocommerce' );
?></label></th>
								<?php 
$pd_woo_generate_weekly_report = get_option( 'pd-woo-generate_weekly_report' );
?>
								<td>
									<input type="checkbox" id="order" name="generate_weekly_report[]" value="order" <?php 
if ( !empty( $pd_woo_generate_weekly_report ) && in_array( 'order', $pd_woo_generate_weekly_report ) ) {
    ?> checked <?php 
}
?>/>
									<label for="order"> <?php 
echo esc_html__( 'Order', 'puredevs-customer-history-for-woocommerce' );
?></label><br>
									<input type="checkbox" id="top_customer" name="generate_weekly_report[]" value="top_customer" <?php 
if ( !empty( $pd_woo_generate_weekly_report ) && in_array( 'top_customer', $pd_woo_generate_weekly_report ) ) {
    ?> checked <?php 
}
?>/>
									<label for="top_customer"> <?php 
echo esc_html__( 'Top customers', 'puredevs-customer-history-for-woocommerce' );
?></label><br>
									<?php 
?>
								</td>
							</tr>
							<tr><td><br></td></tr>
							<tr class="send_weekly_report_to">
								<th scope="row"><label for="send_weekly_report_to"><?php 
echo esc_html__( 'Send weekly reports to :', 'puredevs-customer-history-for-woocommerce' );
?></label></th>
								<td>
									<input type="email" id="send_weekly_report_to" name="send_weekly_report_to" value="<?php 
echo esc_attr( get_option( 'pd-woo-send_weekly_report_to' ) );
?>" placeholder="admin@example.com"/>
								</td>
							</tr>
						</table>
					</tr>
					<tr>
						<th scope="row"><input type="submit" value="<?php 
echo esc_attr__( 'Save', 'puredevs-customer-history-for-woocommerce' );
?>" class="button button-primary button-large"></th>
						<td></td>
					</tr>
				</tbody>
			</table>

		</form>
        <?php 
?>
	</div>
</div>
