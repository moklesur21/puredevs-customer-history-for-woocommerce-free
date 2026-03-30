<?php

defined( 'ABSPATH' ) or exit;
/*
 *  PD WooCommerce Customer Customers
 */
if ( !class_exists( 'PD_Customer_History_Customers' ) ) {
    class PD_Customer_History_Customers extends WP_List_Table {
        /**
         * Store customer information
         *
         * @since 1.0.0
         * @access protected
         * @var array $items
         */
        public $items = array();

        /**
         * Store customer information
         *
         * @since 1.0.0
         * @access protected
         * @var array $customer_array
         */
        protected $customer_array = array();

        /*
         *  Constructor
         */
        public function __construct() {
            parent::__construct();
        }

        public function get_columns() {
            $columns = array(
                'user' => esc_html__( 'User', 'puredevs-customer-history-for-woocommerce' ),
                'role' => esc_html__( 'Role', 'puredevs-customer-history-for-woocommerce' ),
            );
            $columns = array_merge( $columns, array(
                'orders'         => esc_html__( 'Orders', 'puredevs-customer-history-for-woocommerce' ),
                'pending_orders' => esc_html__( 'Pending Orders', 'puredevs-customer-history-for-woocommerce' ),
                'refund_orders'  => esc_html__( 'Refunded Orders', 'puredevs-customer-history-for-woocommerce' ),
                'orders_average' => esc_html__( 'Orders average', 'puredevs-customer-history-for-woocommerce' ),
                'total_spent'    => esc_html__( 'Total Spending', 'puredevs-customer-history-for-woocommerce' ),
                'actions'        => esc_html__( 'Actions', 'puredevs-customer-history-for-woocommerce' ),
            ) );
            return $columns;
        }

        /**
         * Prepare the list of items for display.
         *
         * @since    1.0.0
         * @access   public
         */
        public function prepare_items() {
            $columns = $this->get_columns();
            $hidden = array();
            $sortable = $this->get_sortable_columns();
            $this->_column_headers = array($columns, $hidden, $sortable);
            $search = ( isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '' ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            $advanceSearchTerms = array();
            $customers = $this->pdwchs_woo_get_all_customers( $search, $advanceSearchTerms );
            $data_sync_enabled = get_option( 'woocommerce_custom_orders_table_data_sync_enabled' );
            if ( get_option( 'pd-woo-hide_users_with_no_orders' ) ) {
                foreach ( $customers as $key => $user ) {
                    if ( isset( $data_sync_enabled ) && $data_sync_enabled == 'yes' ) {
                        $order_count = count( get_posts( array(
                            'numberposts' => -1,
                            'meta_key'    => '_customer_user',
                            'meta_value'  => $user->ID,
                            'post_type'   => 'shop_order',
                            'post_status' => 'any',
                            'post_parent' => '0',
                        ) ) );
                    } else {
                        $order_count = wc_get_customer_order_count( $user->ID );
                    }
                    if ( !$order_count > 0 ) {
                        unset($customers[$key]);
                    }
                }
            }
            if ( !empty( $_GET['total_spent'] ) && (!empty( $_GET['total_spent_input'] ) && floatval( $_GET['total_spent_input'] ) > 0) ) {
                $total_spent_filter = sanitize_text_field( wp_unslash( $_GET['total_spent'] ) );
                $total_spent_input  = floatval( wp_unslash( $_GET['total_spent_input'] ) );
                foreach ( $customers as $key => $user ) {
                    $total_spent = $this->pdwchs_woo_get_customer_total_spent( $user->ID );
                    if ( $total_spent_filter === 'equal' ) {
                        if ( $total_spent != $total_spent_input ) {
                            unset($customers[$key]);
                        }
                    }
                    if ( $total_spent_filter === 'greater_then' ) {
                        if ( $total_spent <= $total_spent_input ) {
                            unset($customers[$key]);
                        }
                    }
                    if ( $total_spent_filter === 'less_then' ) {
                        if ( $total_spent >= $total_spent_input ) {
                            unset($customers[$key]);
                        }
                    }
                }
            }
            if ( !empty( $_GET['order_number'] ) && (!empty( $_GET['order_number_input'] ) && absint( $_GET['order_number_input'] ) > 0) ) {
                $order_number_filter = sanitize_text_field( wp_unslash( $_GET['order_number'] ) );
                $order_number_input  = absint( wp_unslash( $_GET['order_number_input'] ) );
                foreach ( $customers as $key => $user ) {
                    if ( isset( $data_sync_enabled ) && $data_sync_enabled == 'yes' ) {
                        $order_count = count( get_posts( array(
                            'numberposts' => -1,
                            'meta_key'    => '_customer_user',
                            'meta_value'  => $user->ID,
                            'post_type'   => 'shop_order',
                            'post_status' => 'any',
                            'post_parent' => '0',
                        ) ) );
                    } else {
                        $order_count = wc_get_customer_order_count( $user->ID );
                    }
                    if ( $order_number_filter === 'equal' ) {
                        if ( $order_count != $order_number_input ) {
                            unset($customers[$key]);
                        }
                    }
                    if ( $order_number_filter === 'greater_then' ) {
                        if ( $order_count <= $order_number_input ) {
                            unset($customers[$key]);
                        }
                    }
                    if ( $order_number_filter === 'less_then' ) {
                        if ( $order_count >= $order_number_input ) {
                            unset($customers[$key]);
                        }
                    }
                }
            }
            // Filter by product purchased
            if ( !empty( $_GET['product_filter'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
                $product_id = absint( wp_unslash( $_GET['product_filter'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
                $customers_with_product = $this->get_customers_who_bought_product( $product_id );
                foreach ( $customers as $key => $user ) {
                    if ( !in_array( $user->ID, $customers_with_product ) ) {
                        unset($customers[$key]);
                    }
                }
            }
            $csv_content = '';
            if ( isset( $_GET['download_cus_info'] ) ) {
                check_admin_referer( 'pdwchs_download_csv' );
                ob_clean();
                $delimiter = ",";
                $filename  = "customers_order_history_" . gmdate( 'Y-m-d' ) . ".csv";
                // Build CSV header row
                $fields      = array(
                    __( 'User name', 'puredevs-customer-history-for-woocommerce' ),
                    __( 'User role', 'puredevs-customer-history-for-woocommerce' ),
                    __( 'Orders', 'puredevs-customer-history-for-woocommerce' ),
                    __( 'Pending orders', 'puredevs-customer-history-for-woocommerce' ),
                    __( 'Refund orders', 'puredevs-customer-history-for-woocommerce' ),
                    __( 'Orders average', 'puredevs-customer-history-for-woocommerce' ),
                    __( 'Total spent', 'puredevs-customer-history-for-woocommerce' ),
                );
                $csv_content .= implode( $delimiter, array_map( function ( $cell ) {
                    return '"' . str_replace( '"', '""', $cell ) . '"';
                }, $fields ) ) . "\n";
            }
            //$data
            foreach ( $customers as $user ) {
                $total_spent = $this->pdwchs_woo_get_customer_total_spent( $user->ID );
                if ( isset( $data_sync_enabled ) && $data_sync_enabled == 'yes' ) {
                    $order_count = count( get_posts( array(
                        'numberposts' => -1,
                        'meta_key'    => '_customer_user',
                        'meta_value'  => $user->ID,
                        'post_type'   => 'shop_order',
                        'post_status' => 'any',
                        'post_parent' => '0',
                    ) ) );
                } else {
                    $order_count = wc_get_customer_order_count( $user->ID );
                }
                if ( isset( $data_sync_enabled ) && $data_sync_enabled == 'yes' ) {
                    $pending_orders_count = count( get_posts( array(
                        'numberposts' => -1,
                        'meta_key'    => '_customer_user',
                        'meta_value'  => $user->ID,
                        'post_type'   => 'shop_order',
                        'post_status' => array('pending', 'wc-pending'),
                        'post_parent' => '0',
                    ) ) );
                } else {
                    $args_pending_orders = array(
                        'customer_id' => $user->ID,
                        'status'      => array('pending', 'wc-pending'),
                        'limit'       => -1,
                    );
                    $pending_orders_count = count( wc_get_orders( $args_pending_orders ) );
                }
                if ( isset( $data_sync_enabled ) && $data_sync_enabled == 'yes' ) {
                    $refunded_orders_count = count( get_posts( array(
                        'numberposts' => -1,
                        'meta_key'    => '_customer_user',
                        'meta_value'  => $user->ID,
                        'post_type'   => 'shop_order',
                        'post_status' => array('refunded', 'wc-refunded'),
                        'post_parent' => '0',
                    ) ) );
                } else {
                    $args_refunded_orders = array(
                        'customer_id' => $user->ID,
                        'status'      => array('refunded', 'wc-refunded'),
                        'limit'       => -1,
                    );
                    $refunded_orders_count = count( wc_get_orders( $args_refunded_orders ) );
                }
                global $wp_roles;
                $roles_array = array();
                foreach ( $wp_roles->role_names as $role => $name ) {
                    if ( user_can( $user, $role ) ) {
                        $roles_array[] = $role;
                    }
                }
                $this->customer_array[] = array(
                    'user_id'        => $user->ID,
                    'user'           => '<span class="dashicons dashicons-admin-users" style="margin-right: 5px;"></span><a href="' . esc_url( admin_url( 'admin.php?page=pd-woo-customer&user_id=' . absint( $user->ID ) ) ) . '">' . esc_html( $user->display_name ) . '</a>',
                    'role'           => implode( '<br />', $roles_array ),
                    'orders'         => $order_count,
                    'pending_orders' => $pending_orders_count,
                    'refund_orders'  => $refunded_orders_count,
                    'orders_average' => ( $order_count > 0 ? wc_price( $total_spent / $order_count ) : wc_price( $total_spent ) ),
                    'total_spent'    => wc_price( $total_spent ),
                    'actions'        => '<a href="' . esc_url( admin_url( 'admin.php?page=pd-woo-customer&user_id=' . absint( $user->ID ) ) ) . '" class="button"><strong><span class="dashicons dashicons-visibility vertical-align-middle"></span> ' . esc_html__( 'View', 'puredevs-customer-history-for-woocommerce' ) . '</strong></a> <a href="' . esc_url( admin_url( 'admin.php?page=pd-woo-customer-email&user_id=' . absint( $user->ID ) ) ) . '" class="button"><strong><span class="dashicons dashicons-email vertical-align-middle"></span> ' . esc_html__( 'Email', 'puredevs-customer-history-for-woocommerce' ) . '</strong></a>',
                );
                if ( isset( $_GET['download_cus_info'] ) ) {
                    $lineData = array(
                        $user->display_name,
                        implode( '<br />', $roles_array ),
                        $order_count,
                        $pending_orders_count,
                        $refunded_orders_count,
                        ( $order_count > 0 ? number_format(
                            $total_spent / $order_count,
                            2,
                            '.',
                            ''
                        ) : number_format(
                            $total_spent,
                            2,
                            '.',
                            ''
                        ) ),
                        number_format(
                            $total_spent,
                            2,
                            '.',
                            ''
                        )
                    );
                    $csv_content .= implode( $delimiter, array_map( function ( $cell ) {
                        return '"' . str_replace( '"', '""', $cell ) . '"';
                    }, $lineData ) ) . "\n";
                }
            }
            if ( isset( $_GET['download_cus_info'] ) ) {
                header( 'Content-Type: text/csv' );
                header( 'Content-Disposition: attachment; filename="' . $filename . '";' );
                // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                echo $csv_content;
                exit;
            }
            usort( $this->customer_array, array(&$this, 'sort_data') );
            $results_per_page = get_option( 'pd-woo-results_per_page' );
            if ( !empty( $_GET['show-items'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
                $perPage = absint( wp_unslash( $_GET['show-items'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            } else {
                $perPage = ( !empty( $results_per_page ) ? $results_per_page : 10 );
            }
            $perPage = (int) $perPage;
            $currentPage = $this->get_pagenum();
            $totalItems = count( $this->customer_array );
            $this->set_pagination_args( array(
                'total_items' => $totalItems,
                'per_page'    => $perPage,
            ) );
            if ( !empty( $this->customer_array ) ) {
                $this->customer_array = array_slice( $this->customer_array, ($currentPage - 1) * $perPage, $perPage );
            }
            $this->items = $this->customer_array;
        }

        public function column_default( $item, $column_name ) {
            switch ( $column_name ) {
                case 'user':
                case 'role':
                case 'orders':
                case 'pending_orders':
                case 'refund_orders':
                case 'orders_average':
                case 'total_spent':
                case 'actions':
                    return $item[$column_name];
                default:
                    return '';
            }
        }

        public function get_sortable_columns() {
            $sortable_columns = array(
                'user'           => array('user', false),
                'role'           => array('role', false),
                'orders'         => array('orders', false),
                'pending_orders' => array('pending_orders', false),
                'refund_orders'  => array('refund_orders', false),
                'orders_average' => array('orders_average', false),
                'total_spent'    => array('total_spent', false),
            );
            return $sortable_columns;
        }

        private function sort_data( $a, $b ) {
            // Set defaults
            $orderby = 'user';
            $order = 'desc';
            // If orderby is set, use this as the sort column
            if ( !empty( $_GET['orderby'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
                $orderby = sanitize_text_field( wp_unslash( $_GET['orderby'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            }
            // If order is set use this as the order
            if ( !empty( $_GET['order'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
                $order = sanitize_text_field( wp_unslash( $_GET['order'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            }
            // Handle missing keys with default empty string
            $val_a = ( isset( $a[$orderby] ) ? $a[$orderby] : '' );
            $val_b = ( isset( $b[$orderby] ) ? $b[$orderby] : '' );
            $result = strcmp( $val_a, $val_b );
            if ( $order === 'asc' ) {
                return $result;
            }
            return -$result;
        }

        /**
         * Load all customer.
         *
         * @since    1.0.0
         * @access   public static
         */
        public static function pdwchs_woo_get_all_customers( $search, $advanceSearchTerms ) {
            $user_role = array('administrator', 'customer', 'subscriber');
            $args = array(
                'number'   => -1,
                'role__in' => $user_role,
            );
            $customer_query = new WP_User_Query($args);
            return $customer_query->get_results();
        }

        /**
         * Load customer total spent.
         *
         * @since    1.0.0
         * @access   public static
         */
        public static function pdwchs_woo_get_customer_total_spent( $customer_id ) {
            $total_spent = 0;
            $data_sync_enabled = get_option( 'woocommerce_custom_orders_table_data_sync_enabled' );
            if ( isset( $data_sync_enabled ) && $data_sync_enabled == 'yes' ) {
                $customer_orders = get_posts( array(
                    'numberposts' => -1,
                    'meta_key'    => '_customer_user',
                    'meta_value'  => $customer_id,
                    'post_type'   => 'shop_order',
                    'post_status' => array('any'),
                    'post_parent' => '0',
                ) );
                if ( !empty( $customer_orders ) ) {
                    foreach ( $customer_orders as $order ) {
                        $order = new WC_Order($order->ID);
                        $total_spent += $order->get_total();
                    }
                }
            } else {
                $args = array(
                    'customer_id' => $customer_id,
                    'limit'       => -1,
                );
                $orders = wc_get_orders( $args );
                if ( !empty( $orders ) ) {
                    foreach ( $orders as $order ) {
                        $total_spent += $order->get_total();
                    }
                }
            }
            return $total_spent;
        }

        /**
         * Load customer pending orders total.
         *
         * @since    1.0.0
         * @access   public static
         */
        public static function pdwchs_woo_get_customer_pending_orders_total( $customer_id ) {
            $pending_orders_total = 0;
            $data_sync_enabled = get_option( 'woocommerce_custom_orders_table_data_sync_enabled' );
            if ( isset( $data_sync_enabled ) && $data_sync_enabled == 'yes' ) {
                $pending_orders = get_posts( array(
                    'numberposts' => -1,
                    'meta_key'    => '_customer_user',
                    'meta_value'  => $customer_id,
                    'post_type'   => 'shop_order',
                    'post_status' => array('pending', 'wc-pending'),
                    'post_parent' => '0',
                ) );
                if ( !empty( $pending_orders ) ) {
                    foreach ( $pending_orders as $order ) {
                        $order = new WC_Order($order->ID);
                        $pending_orders_total += $order->get_total();
                    }
                }
            } else {
                $args_pending_orders = array(
                    'customer_id' => $customer_id,
                    'status'      => array('pending', 'wc-pending'),
                    'limit'       => -1,
                );
                $pending_orders = wc_get_orders( $args_pending_orders );
                if ( !empty( $pending_orders ) ) {
                    foreach ( $pending_orders as $order ) {
                        $pending_orders_total += $order->get_total();
                    }
                }
            }
            return $pending_orders_total;
        }

        /**
         * Load customer refunded orders total.
         *
         * @since    1.0.0
         * @access   public static
         */
        public static function pdwchs_woo_get_customer_refunded_orders_total( $customer_id ) {
            $refunded_orders_total = 0;
            $data_sync_enabled = get_option( 'woocommerce_custom_orders_table_data_sync_enabled' );
            if ( isset( $data_sync_enabled ) && $data_sync_enabled == 'yes' ) {
                $refunded_orders = get_posts( array(
                    'numberposts' => -1,
                    'meta_key'    => '_customer_user',
                    'meta_value'  => $customer_id,
                    'post_type'   => 'shop_order',
                    'post_status' => array('refunded', 'wc-refunded'),
                    'post_parent' => '0',
                ) );
                if ( !empty( $refunded_orders ) ) {
                    foreach ( $refunded_orders as $order ) {
                        $order = new WC_Order($order->ID);
                        $refunded_orders_total += $order->get_total();
                    }
                }
            } else {
                $args_refunded_orders = array(
                    'customer_id' => $customer_id,
                    'status'      => array('refunded', 'wc-refunded'),
                    'limit'       => -1,
                );
                $refunded_orders = wc_get_orders( $args_refunded_orders );
                if ( !empty( $refunded_orders ) ) {
                    foreach ( $refunded_orders as $order ) {
                        $refunded_orders_total += $order->get_total();
                    }
                }
            }
            return $refunded_orders_total;
        }

        /**
         * Get customers who bought a specific product.
         *
         * @since    1.0.0
         * @access   private
         * @param    int    $product_id    Product ID to search for
         * @return   array                 Array of customer IDs
         */
        private function get_customers_who_bought_product( $product_id ) {
            // Check cache first to improve performance
            $cache_key = 'pdwchs_customers_product_' . $product_id;
            $cached_result = get_transient( $cache_key );
            if ( $cached_result !== false ) {
                return $cached_result;
            }
            $customer_ids = array();
            $page = 1;
            $limit = 100;
            // Process orders in batches to avoid memory issues
            // Get all order statuses except trash and cancelled
            $order_statuses = array(
                'completed',
                'processing',
                'on-hold',
                'pending',
                'refunded',
                'failed'
            );
            while ( true ) {
                // Get orders in batches
                $orders = wc_get_orders( array(
                    'limit'  => $limit,
                    'page'   => $page,
                    'status' => $order_statuses,
                    'return' => 'ids',
                ) );
                if ( empty( $orders ) ) {
                    break;
                    // No more orders to process
                }
                foreach ( $orders as $order_id ) {
                    $order = wc_get_order( $order_id );
                    if ( !$order ) {
                        continue;
                    }
                    // Check if this order contains the product
                    foreach ( $order->get_items() as $item ) {
                        $product_id_in_order = $item->get_product_id();
                        $variation_id = $item->get_variation_id();
                        // Check both product ID and variation ID
                        if ( $product_id_in_order == $product_id || $variation_id == $product_id ) {
                            $customer_id = $order->get_customer_id();
                            if ( $customer_id > 0 ) {
                                // Only registered customers
                                $customer_ids[] = $customer_id;
                            }
                            break;
                            // Product found in this order, move to next order
                        }
                    }
                }
                $page++;
                // Safety limit to prevent infinite loops
                if ( $page > 1000 ) {
                    break;
                }
            }
            $customer_ids = array_unique( $customer_ids );
            // Cache for 1 hour
            set_transient( $cache_key, $customer_ids, HOUR_IN_SECONDS );
            return $customer_ids;
        }

    }

}