<?php

defined( 'ABSPATH' ) or exit;
/*
 *  Pro Version Features
 *
 *  To add/update a feature, edit $pdwchs_pro_features below.
 *  To add screenshots, set 'url' to the full image URL for each item.
 *  Multiple screenshots are displayed as a 2-column thumbnail gallery with thickbox lightbox.
 */

// Base URL for pro-version widget screenshots.
$pdwchs_img_url = plugin_dir_url( PDWCHS_CUSTOMER_HISTORY_PLUGIN_DIR . 'puredevs-customer-history-for-woocommerce.php' ) . 'admin/images/pro-version/';

$pdwchs_pro_features = array(

    // ── 1. Dashboard Analytics & Insights ────────────────────────────
    array(
        'id'          => 'dashboard-analytics',
        'icon'        => 'dashicons-chart-area',
        'title'       => __( 'Dashboard Analytics & Insights', 'puredevs-customer-history-for-woocommerce' ),
        'description' => __( 'Pro transforms your dashboard into a full customer intelligence centre. Seven powerful widget groups surface RFM segments, health scores, lifecycle funnels, churn risk, behavioural segments, browsing analytics, and search trends — all in real time, all in one place.', 'puredevs-customer-history-for-woocommerce' ),
        'items'       => array(
            // RFM Analytics
            __( 'Automatic RFM score calculation for every customer', 'puredevs-customer-history-for-woocommerce' ),
            __( '11 customer segments: Champions, Loyal, Potential Loyalist, New Customer, Promising, Needs Attention, At Risk, Cannot Lose, Hibernating, Lost & Undefined', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Interactive donut chart showing real-time segment distribution on the dashboard', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Click any segment to instantly filter and view all matching customers', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Last-updated timestamp so you always know how fresh your data is', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Filter & export customers by RFM segment', 'puredevs-customer-history-for-woocommerce' ),
            // Health Score & Lifecycle
            __( 'Composite health score (0–100) for every customer', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Visual distribution across 5 health ranges: Excellent, Good, Fair, Poor, Critical', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Store-wide average health score displayed at a glance', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Inline alert when customers fall into the Critical (0–20) health range', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Lifecycle funnel: Prospect → New Customer → Active Customer → Loyal Customer', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Engagement Issues panel tracks At Risk and Churned customer counts', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Total customers tracked counter shown at the bottom of the funnel', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Health trend indicator: Improving / Stable / Declining per customer', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Days-in-stage counter for precise lifecycle tracking', 'puredevs-customer-history-for-woocommerce' ),
            // At-Risk Alerts
            __( 'Declining Health Alert: automatically flags customers with a 10+ point health score drop', 'puredevs-customer-history-for-woocommerce' ),
            __( 'At Risk Customers widget highlights buyers who have not ordered in 30+ days', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Shows days at risk, total order count, and lifetime value (LTV) per customer', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Last order date so you know exactly when each customer\'s engagement dropped off', 'puredevs-customer-history-for-woocommerce' ),
            __( 'One-click "View Profile" to open the full customer record instantly', 'puredevs-customer-history-for-woocommerce' ),
            __( '"View All At Risk Customers" link for bulk review and follow-up', 'puredevs-customer-history-for-woocommerce' ),
            // Churn Risk Widget
            __( 'Four risk tiers at a glance: Critical, High Risk, Medium, and Active Alerts', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Top At-Risk Customers table with percentage churn risk score per customer', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Customer lifetime value (LTV) displayed alongside each risk score', 'puredevs-customer-history-for-woocommerce' ),
            __( 'One-click profile access for each at-risk customer', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Active Alerts log showing customer name and alert age', 'puredevs-customer-history-for-woocommerce' ),
            __( '"View All At-Risk Customers" quick link for bulk action and follow-up', 'puredevs-customer-history-for-woocommerce' ),
            // Behavioral Segments
            __( 'Six automatic behaviour types: Desktop Shopper, Researcher, Category Specialist, Gift Shopper, Seasonal Shopper, Impulse Buyer', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Horizontal bar chart with customer counts and percentage of total for each segment', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Patterns detected automatically from real browsing and session data — no manual tagging', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Instantly see which behaviour type dominates your customer base', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Data refreshes automatically — always up to date', 'puredevs-customer-history-for-woocommerce' ),
            // Session & Browsing Analytics
            __( 'Most Viewed Products widget: product name and view count ranked by popularity', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Most Viewed Product Categories: spot which categories drive the most customer interest', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Most Viewed Brands: see which brands customers explore the most', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Toggle between table view and interactive pie chart view for each widget', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Date-range filter to scope data to any custom time period', 'puredevs-customer-history-for-woocommerce' ),
            __( 'One-click product links from the table view directly to product pages', 'puredevs-customer-history-for-woocommerce' ),
            // Search Analytics
            __( 'Top Searches widget: ranked keyword list with total search count per term', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Visual donut chart for top search terms — see share-of-search at a glance', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Latest Searches widget: chronological log of recent search queries with exact timestamp', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Toggle between table view and chart view for Top Searches', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Date-range filter to analyse search trends for any period', 'puredevs-customer-history-for-woocommerce' ),
        ),
        'screenshots' => array(
            array(
                'url'     => $pdwchs_img_url . 'Customer-segments(rfm-analysis)-widget.png',
                'caption' => __( 'Customer Segments (RFM Analysis) Dashboard Widget', 'puredevs-customer-history-for-woocommerce' ),
            ),
            array(
                'url'     => $pdwchs_img_url . 'customer-health-distribution-widget.png',
                'caption' => __( 'Customer Health Distribution Widget', 'puredevs-customer-history-for-woocommerce' ),
            ),
            array(
                'url'     => $pdwchs_img_url . 'customer-lifecycle-funnel-widget.png',
                'caption' => __( 'Customer Lifecycle Funnel Widget', 'puredevs-customer-history-for-woocommerce' ),
            ),
            array(
                'url'     => $pdwchs_img_url . 'at-risk-customers-widget.png',
                'caption' => __( 'At Risk Customers (30+ Days) Widget', 'puredevs-customer-history-for-woocommerce' ),
            ),
            array(
                'url'     => $pdwchs_img_url . 'declining-health-alert-widget.png',
                'caption' => __( 'Declining Health Alert Widget', 'puredevs-customer-history-for-woocommerce' ),
            ),
            array(
                'url'     => $pdwchs_img_url . 'churn-risk-overview-widget.png',
                'caption' => __( 'Churn Risk Overview Widget', 'puredevs-customer-history-for-woocommerce' ),
            ),
            array(
                'url'     => $pdwchs_img_url . 'behavioral-segments-widget.png',
                'caption' => __( 'Behavioral Segments Dashboard Widget', 'puredevs-customer-history-for-woocommerce' ),
            ),
            array(
                'url'     => $pdwchs_img_url . 'most-viewed-products-widget-table-view.png',
                'caption' => __( 'Most Viewed Products — Table View', 'puredevs-customer-history-for-woocommerce' ),
            ),
            array(
                'url'     => $pdwchs_img_url . 'most-viewed-products-widget-chart-view.png',
                'caption' => __( 'Most Viewed Products — Chart View', 'puredevs-customer-history-for-woocommerce' ),
            ),
            array(
                'url'     => $pdwchs_img_url . 'most-viewed-product-categories-widget-table-view.png',
                'caption' => __( 'Most Viewed Product Categories — Table View', 'puredevs-customer-history-for-woocommerce' ),
            ),
            array(
                'url'     => $pdwchs_img_url . 'most-viewed-product-categories-widget-chart-view.png',
                'caption' => __( 'Most Viewed Product Categories — Chart View', 'puredevs-customer-history-for-woocommerce' ),
            ),
            array(
                'url'     => $pdwchs_img_url . 'most-viewed-brands-widget-table-view.png',
                'caption' => __( 'Most Viewed Brands — Table View', 'puredevs-customer-history-for-woocommerce' ),
            ),
            array(
                'url'     => $pdwchs_img_url . 'most-viewed-brands-widget-chart-view.png',
                'caption' => __( 'Most Viewed Brands — Chart View', 'puredevs-customer-history-for-woocommerce' ),
            ),
            array(
                'url'     => $pdwchs_img_url . 'top-searchs-widget-table-view.png',
                'caption' => __( 'Top Searches — Table View', 'puredevs-customer-history-for-woocommerce' ),
            ),
            array(
                'url'     => $pdwchs_img_url . 'top-searchs-widget-chart-view.png',
                'caption' => __( 'Top Searches — Chart View', 'puredevs-customer-history-for-woocommerce' ),
            ),
            array(
                'url'     => $pdwchs_img_url . 'latest-searchs-widget-table-view.png',
                'caption' => __( 'Latest Searches Widget', 'puredevs-customer-history-for-woocommerce' ),
            ),
        ),
    ),

    // ── 2. Customer List — Intelligence Columns & Filters ────────────
    array(
        'id'          => 'customer-list-pro',
        'icon'        => 'dashicons-filter',
        'title'       => __( 'Customer List — Intelligence Columns & Filters', 'puredevs-customer-history-for-woocommerce' ),
        'description' => __( 'Pro turns the standard customer table into a full CRM-style view. Six extra data columns show RFM segment, health score, lifecycle stage, behaviours, average order value, and lifetime spend at a glance — paired with advanced search filters and lifecycle quick-filter controls so you can find and act on any customer segment instantly.', 'puredevs-customer-history-for-woocommerce' ),
        'items'       => array(
            // Intelligence Columns
            __( 'RFM Segment column — colour-coded badge per customer (e.g. Loyal, At Risk, Hibernating)', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Health Score column — numeric score with trend arrow (→ improving / stable / declining)', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Lifecycle Stage column — stage badge with days-in-stage counter (e.g. Loyal Customer 64d)', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Behaviors column — detected behaviour tags per customer (Desktop, Research, Gift, Category…)', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Orders Average column — average order value per customer', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Total Spending column — cumulative lifetime spend per customer', 'puredevs-customer-history-for-woocommerce' ),
            __( 'All columns are sortable for quick ranking and comparison', 'puredevs-customer-history-for-woocommerce' ),
            // Advanced Search
            __( 'Filter customers by Country using a searchable dropdown', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Filter by RFM Segment (Champions, Loyal, At Risk, Hibernating, and more)', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Filter by Health Score range (Excellent, Good, Fair, Poor, Critical)', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Filter by Health Trend (Improving, Stable, Declining)', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Filter by Behavior type (Desktop Shopper, Researcher, Gift Shopper, and more)', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Filter by Product Purchased — searchable product selector', 'puredevs-customer-history-for-woocommerce' ),
            __( 'All filters combine with the free Role, No. of Orders, and Total Spent filters', 'puredevs-customer-history-for-woocommerce' ),
            // Lifecycle Quick Filters & Per-Row Actions
            __( 'Lifecycle Stage quick-filter dropdown — instantly show only one stage', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Days in Stage quick-filter — find customers who have been in a stage for a set number of days', 'puredevs-customer-history-for-woocommerce' ),
            __( '"View" button per row — open the full customer profile in one click', 'puredevs-customer-history-for-woocommerce' ),
            __( '"Email" button per row — send a targeted email directly from the customer list', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Filters and actions work together with all Advanced Search fields', 'puredevs-customer-history-for-woocommerce' ),
        ),
        'screenshots' => array(
            array(
                'url'     => $pdwchs_img_url . 'customers-users-premium-options-on-list.png',
                'caption' => __( 'RFM Segment, Health Score, Lifecycle Stage & Behaviors Columns', 'puredevs-customer-history-for-woocommerce' ),
            ),
            array(
                'url'     => $pdwchs_img_url . 'customers-users-page.png',
                'caption' => __( 'Full Customer List with All Premium Columns', 'puredevs-customer-history-for-woocommerce' ),
            ),
            array(
                'url'     => $pdwchs_img_url . 'customers-users-advance-search-option.png',
                'caption' => __( 'Advanced Search — Premium Filter Fields', 'puredevs-customer-history-for-woocommerce' ),
            ),
            array(
                'url'     => $pdwchs_img_url . 'customers-users-premium-filter-option.png',
                'caption' => __( 'Lifecycle Stage & Days in Stage Quick Filters', 'puredevs-customer-history-for-woocommerce' ),
            ),
        ),
    ),

    // ── 3. Customer Profile — Deep Analytics ─────────────────────────
    array(
        'id'          => 'customer-profile-analytics',
        'icon'        => 'dashicons-id-alt',
        'title'       => __( 'Customer Profile — Deep Analytics', 'puredevs-customer-history-for-woocommerce' ),
        'description' => __( 'Pro unlocks six rich analytics panels on every individual customer profile — giving you a complete picture of who each customer is, how they shop, where they are in their journey, and how likely they are to churn. Everything you need to personalise outreach is on one profile page.', 'puredevs-customer-history-for-woocommerce' ),
        'items'       => array(
            // RFM Analysis
            __( 'Individual R, F, and M scores displayed as visual progress bars (0–5 scale)', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Human-readable context per score (e.g. "Last order 69 days ago – Fairly recent")', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Colour-coded RFM segment badge (e.g. Loyal, Champion, At Risk, Hibernating)', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Recommended Actions panel with actionable next steps tailored to the segment', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Last-calculated timestamp so you always know how fresh the data is', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Recalculate Now button to instantly refresh scores on demand', 'puredevs-customer-history-for-woocommerce' ),
            // Health Score
            __( 'Circular gauge displaying the overall health score (0–100) with status label (Excellent / Good / Fair / Poor / Critical)', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Score Breakdown: Recent Activity, Order Frequency, Spending Trend, and Engagement — each with points scored and plain-English explanation', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Health Interpretation box summarising the customer\'s situation and what to do next', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Recalculate Now button to refresh the score on demand', 'puredevs-customer-history-for-woocommerce' ),
            // Lifecycle
            __( 'Current lifecycle stage badge (Prospect → New Customer → Active Customer → Loyal Customer)', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Time in Current Stage counter in days for precise tracking', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Customer Journey timeline showing each stage with start date and duration', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Recommended Actions panel with next steps tailored to the current lifecycle stage', 'puredevs-customer-history-for-woocommerce' ),
            // Behavioral Profile
            __( 'Detected behaviour tags per customer: Researcher, Desktop Shopper, Category Specialist, Gift Shopper, Seasonal Shopper, Impulse Buyer — each with a confidence percentage', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Next Best Action recommendation based on the customer\'s dominant behaviour type', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Shopping Preferences: top categories, average order price, price range, peak shopping day and hour', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Average items per order and coupon usage rate', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Last-analysed timestamp and Refresh Analysis button', 'puredevs-customer-history-for-woocommerce' ),
            // Churn Risk
            __( 'Individual risk score gauge with risk-level badge (Low Risk / Medium / High Risk / Critical)', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Confidence percentage and trend indicator (Stable / Improving / Declining)', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Risk Components breakdown: Recency, Frequency, Monetary, and Engagement scores shown as bars', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Key Indicators section: days since last order and primary concern (e.g. Extended absence)', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Last-calculated timestamp so you know how current the risk assessment is', 'puredevs-customer-history-for-woocommerce' ),
            // Search & Session History
            __( 'Search History table: every keyword the customer searched, with exact date and time', 'puredevs-customer-history-for-woocommerce' ),
            __( '"Complete History" link to view the full all-time search log', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Sessions History table: every page URL visited, with date and time', 'puredevs-customer-history-for-woocommerce' ),
            __( '"All Sessions History" link to browse the customer\'s full browsing timeline', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Most Viewed Products widget: product names ranked by individual view count for that customer', 'puredevs-customer-history-for-woocommerce' ),
            __( 'All history panels are collapsible and load instantly from the customer profile page', 'puredevs-customer-history-for-woocommerce' ),
        ),
        'screenshots' => array(
            array(
                'url'     => $pdwchs_img_url . 'customer-details-rfm-analysis.png',
                'caption' => __( 'Per-Customer RFM Analysis Panel', 'puredevs-customer-history-for-woocommerce' ),
            ),
            array(
                'url'     => $pdwchs_img_url . 'customer-details-customer-health-score.png',
                'caption' => __( 'Per-Customer Health Score Panel', 'puredevs-customer-history-for-woocommerce' ),
            ),
            array(
                'url'     => $pdwchs_img_url . 'customer-details-customer-lifecycle.png',
                'caption' => __( 'Per-Customer Lifecycle Stage & Journey Panel', 'puredevs-customer-history-for-woocommerce' ),
            ),
            array(
                'url'     => $pdwchs_img_url . 'customer-details-behavioral-profile.png',
                'caption' => __( 'Per-Customer Behavioral Profile & Shopping Preferences', 'puredevs-customer-history-for-woocommerce' ),
            ),
            array(
                'url'     => $pdwchs_img_url . 'customer-details-churn-risk-analysis.png',
                'caption' => __( 'Per-Customer Churn Risk Analysis Panel', 'puredevs-customer-history-for-woocommerce' ),
            ),
            array(
                'url'     => $pdwchs_img_url . 'customer-details-search-history.png',
                'caption' => __( 'Per-Customer Search History', 'puredevs-customer-history-for-woocommerce' ),
            ),
            array(
                'url'     => $pdwchs_img_url . 'customer-details-sessions-history.png',
                'caption' => __( 'Per-Customer Sessions History', 'puredevs-customer-history-for-woocommerce' ),
            ),
            array(
                'url'     => $pdwchs_img_url . 'customer-details-most-viewed-products.png',
                'caption' => __( 'Per-Customer Most Viewed Products', 'puredevs-customer-history-for-woocommerce' ),
            ),
        ),
    ),

    // ── 4. Order History Advanced Search & Filters ───────────────────
    array(
        'id'          => 'order-history-advanced-search',
        'icon'        => 'dashicons-list-view',
        'title'       => __( 'Order History Advanced Search & Filters', 'puredevs-customer-history-for-woocommerce' ),
        'description' => __( 'Find any order instantly with Pro\'s advanced search controls on the Order History page. Four powerful filters let you narrow the full order list by date range, amount, payment method, or status — and a configurable entries-per-page control keeps large stores manageable.', 'puredevs-customer-history-for-woocommerce' ),
        'items'       => array(
            __( 'Date Range filter — pick any custom start and end date to scope the order list', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Total Amount filter — filter orders by amount bracket from a dropdown', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Payment Method filter — narrow orders to a specific payment gateway', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Order Status filter — show only orders in a chosen status (Processing, Completed, On Hold, etc.)', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Show Entries selector — choose how many orders to display per page', 'puredevs-customer-history-for-woocommerce' ),
            __( 'All filters work together so you can combine any combination for precise results', 'puredevs-customer-history-for-woocommerce' ),
        ),
        'screenshots' => array(
            array(
                'url'     => $pdwchs_img_url . 'order-history-advance-search-features.png',
                'caption' => __( 'Order History Advanced Search & Filter Controls', 'puredevs-customer-history-for-woocommerce' ),
            ),
        ),
    ),

    // ── 5. Sessions — Live Sessions, Searches & Trash ────────────────
    array(
        'id'          => 'sessions-tracker',
        'icon'        => 'dashicons-database-view',
        'title'       => __( 'Sessions — Live Sessions, Searches & Trash', 'puredevs-customer-history-for-woocommerce' ),
        'description' => __( 'The Sessions tab gives you a complete real-time record of every page visit and search query across your store. Live Sessions captures all browsing activity with automatic bot detection, Live Searches logs every keyword with user and referrer context, and Trash lets you safely restore any deleted record — all with the same powerful filtering and pagination tools.', 'puredevs-customer-history-for-woocommerce' ),
        'items'       => array(
            // Live Sessions
            __( 'Live session log with User, URL, Referrer, Date, and Actions columns', 'puredevs-customer-history-for-woocommerce' ),
            __( '"Check for New Sessions" button to instantly refresh and pull the latest activity', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Date Range filter and Keyword Search to find any session fast', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Sortable columns — order by User, URL, Referrer, or Date in one click', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Automatic bot detection — crawler sessions flagged in red with user-agent info', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Paginated table with configurable entries-per-page for large session volumes', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Per-row delete action to remove any individual session record', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Shows 1,500+ sessions in real store usage with full pagination navigation', 'puredevs-customer-history-for-woocommerce' ),
            // Live Searches
            __( 'Live search log with User, Search Term (URL), Referrer, Date, and Actions columns', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Search terms displayed with a magnifier icon for instant visual identification', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Works for both guest and registered users — captures all search intent', 'puredevs-customer-history-for-woocommerce' ),
            // Trash
            __( 'Unified Trash view for both deleted sessions and deleted search records', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Per-row Restore button to recover any deleted session or search instantly', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Trashed bot sessions preserved with full crawler user-agent info for audit purposes', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Trash count shown in the sub-navigation so you always know how many records are pending', 'puredevs-customer-history-for-woocommerce' ),
        ),
        'screenshots' => array(
            array(
                'url'     => $pdwchs_img_url . 'sessions-live-sessions.png',
                'caption' => __( 'Live Sessions — Full Session Log with Bot Detection', 'puredevs-customer-history-for-woocommerce' ),
            ),
            array(
                'url'     => $pdwchs_img_url . 'sessions-live-searches.png',
                'caption' => __( 'Live Searches — Real-Time Search Query Log', 'puredevs-customer-history-for-woocommerce' ),
            ),
            array(
                'url'     => $pdwchs_img_url . 'sessions-trash.png',
                'caption' => __( 'Trash — Deleted Sessions & Searches with Restore Actions', 'puredevs-customer-history-for-woocommerce' ),
            ),
        ),
    ),

    // ── 6. Statistics ────────────────────────────────────────────────
    array(
        'id'          => 'statistics',
        'icon'        => 'dashicons-chart-bar',
        'title'       => __( 'Statistics', 'puredevs-customer-history-for-woocommerce' ),
        'description' => __( 'The Statistics tab provides eight dedicated reports that turn raw session, search, and order data into actionable store intelligence — covering page traffic, keyword trends, product conversion, top sellers, purchase funnels, brand and category browsing, and customer spending.', 'puredevs-customer-history-for-woocommerce' ),
        'items'       => array(
            // Site Pages
            __( 'Site Pages: full URL list ranked by session count — every page on your store tracked automatically', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Sessions column shows the total number of times each page was visited', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Covers all page types: shop, product, category, tag, account, and custom pages', 'puredevs-customer-history-for-woocommerce' ),
            // Keywords
            __( 'Keywords: all-time keyword list ranked by search frequency (Searches column)', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Keywords column with magnifier icon for instant visual identification of search terms', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Covers searches by both guests and registered users', 'puredevs-customer-history-for-woocommerce' ),
            // View vs Purchase Ratio
            __( 'Product View vs Purchase Ratio: Product Name, View Count, Purchase Count, and View vs Purchase Ratio columns', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Ratio displayed as a percentage — instantly see which products convert best', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Helps identify high-traffic / low-conversion products needing pricing or content improvement', 'puredevs-customer-history-for-woocommerce' ),
            // Top Selling
            __( 'Top Selling Products by This Month: Product Name and Purchase Count ranked by current month\'s sales', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Auto-scoped to the current calendar month — resets automatically each month', 'puredevs-customer-history-for-woocommerce' ),
            // Conversion Funnel
            __( 'Conversion Funnel: Funnel Roadmap shows the full journey — Product View → Add to Cart → Checkout Start → Purchase', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Conversion column uses a green tick (converted) or red cross (dropped off) for instant clarity', 'puredevs-customer-history-for-woocommerce' ),
            __( '"Num of Days" dropdown to scope the funnel report to 7, 14, 30, or custom day ranges', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Identifies exactly where customers are dropping out of the purchase journey', 'puredevs-customer-history-for-woocommerce' ),
            // Brand & Category View
            __( 'Brand View & Category View: Count and Brand/Category columns ranked by customer browse frequency', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Bar-chart icon with count value for instant visual comparison between rows', 'puredevs-customer-history-for-woocommerce' ),
            // Total Spent
            __( 'Total Spent: Total Spent, Users, Total Orders, and Orders Average columns per customer', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Clickable user name links to navigate directly to each customer\'s profile', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Shows customers with zero spend so you can identify registered users who have never ordered', 'puredevs-customer-history-for-woocommerce' ),
            // Shared controls
            __( 'All reports include sortable columns, Keyword/Product Search filters, and configurable entries-per-page with full pagination', 'puredevs-customer-history-for-woocommerce' ),
        ),
        'screenshots' => array(
            array(
                'url'     => $pdwchs_img_url . 'statistics-site-pages.png',
                'caption' => __( 'Statistics — Site Pages Session Counts', 'puredevs-customer-history-for-woocommerce' ),
            ),
            array(
                'url'     => $pdwchs_img_url . 'statistics-keywords.png',
                'caption' => __( 'Statistics — Keywords Search Frequency Table', 'puredevs-customer-history-for-woocommerce' ),
            ),
            array(
                'url'     => $pdwchs_img_url . 'statistics-viewed-vs-purchased.png',
                'caption' => __( 'Statistics — Product View Count & View vs Purchase Ratio', 'puredevs-customer-history-for-woocommerce' ),
            ),
            array(
                'url'     => $pdwchs_img_url . 'statistics-top-selling-products.png',
                'caption' => __( 'Statistics — Top Selling Products by This Month', 'puredevs-customer-history-for-woocommerce' ),
            ),
            array(
                'url'     => $pdwchs_img_url . 'statistics-conversion-funnel.png',
                'caption' => __( 'Statistics — Conversion Funnel Visualization (Last 7 Days)', 'puredevs-customer-history-for-woocommerce' ),
            ),
            array(
                'url'     => $pdwchs_img_url . 'statistics-brand-view.png',
                'caption' => __( 'Statistics — Brand View Browse Frequency', 'puredevs-customer-history-for-woocommerce' ),
            ),
            array(
                'url'     => $pdwchs_img_url . 'statistics-category-view.png',
                'caption' => __( 'Statistics — Category View Browse Frequency', 'puredevs-customer-history-for-woocommerce' ),
            ),
            array(
                'url'     => $pdwchs_img_url . 'statistics-total-spent.png',
                'caption' => __( 'Statistics — Total Spent per Customer', 'puredevs-customer-history-for-woocommerce' ),
            ),
        ),
    ),

    // ── 7. Churn Prediction ──────────────────────────────────────────
    array(
        'id'          => 'churn-prediction',
        'icon'        => 'dashicons-shield-alt',
        'title'       => __( 'Churn Prediction', 'puredevs-customer-history-for-woocommerce' ),
        'description' => __( 'A full dedicated Churn Prediction page gives you everything you need to identify, triage, and act on at-risk customers. Four tabs cover live at-risk customer data, an actionable alert workflow, visual analytics, and a fully configurable prediction engine.', 'puredevs-customer-history-for-woocommerce' ),
        'items'       => array(
            // At-Risk Customers
            __( 'Summary header cards: Critical Risk, High Risk, Medium Risk, and Active Alerts counts at a glance', 'puredevs-customer-history-for-woocommerce' ),
            __( 'At-Risk Customers table: Customer, Email, Risk Score (%), Risk Level badge, Primary Indicator, Customer Value, Last Order, and Actions', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Risk Score shown as a colour-coded percentage badge (e.g. 88% Critical, 83% Critical)', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Primary Indicator column explains why the customer is at risk (e.g. "Extended absence", "Declining purchase frequency")', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Customer Value shows lifetime spend and total order count per row', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Last Order column shows days since last purchase for instant context', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Per-row actions: View profile, Send email, and Dismiss alert buttons', 'puredevs-customer-history-for-woocommerce' ),
            __( '"All Risk Levels" dropdown filter and "Highest Risk First" sort order control', 'puredevs-customer-history-for-woocommerce' ),
            // Alerts
            __( 'Churn Alerts table: Priority, Customer, Alert type, Risk %, Value, Status, Assigned To, and Created date', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Priority badge (e.g. P10) displayed per alert for quick visual triage', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Inline Status dropdown per row: New → In Progress → Resolved', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Inline Assigned To dropdown to assign any alert to a team member', 'puredevs-customer-history-for-woocommerce' ),
            __( 'New / In Progress / Resolved summary counts displayed above the table', 'puredevs-customer-history-for-woocommerce' ),
            // Analytics
            __( 'Risk Distribution donut chart — Low (green), Medium (orange), High (red), Critical (dark red) segments with customer counts', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Alert Statistics (30 Days): Total Alerts, Resolved, Avg Resolution time (hrs), and Resolution Rate (%)', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Customer Risk Summary horizontal stacked bar showing percentage split across all four risk levels', 'puredevs-customer-history-for-woocommerce' ),
            // Settings
            __( 'Risk Level Thresholds — set custom Low, Medium, and High maximum scores on a 0–100 scale', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Scoring Weights — adjust Recency, Frequency, Monetary, and Engagement percentage weights (must total 100)', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Alert Settings — enable/disable churn alerts, choose trigger levels (High Risk, Critical Risk), and set alert email recipient', 'puredevs-customer-history-for-woocommerce' ),
            __( 'General Settings — set Minimum Orders threshold before churn prediction is calculated for a customer', 'puredevs-customer-history-for-woocommerce' ),
        ),
        'screenshots' => array(
            array(
                'url'     => $pdwchs_img_url . 'churn-prediction-at-risk-customers.png',
                'caption' => __( 'Churn Prediction — At-Risk Customers with Risk Scores & Indicators', 'puredevs-customer-history-for-woocommerce' ),
            ),
            array(
                'url'     => $pdwchs_img_url . 'churn-prediction-alerts.png',
                'caption' => __( 'Churn Prediction — Churn Alerts with Priority, Status & Assignment', 'puredevs-customer-history-for-woocommerce' ),
            ),
            array(
                'url'     => $pdwchs_img_url . 'churn-prediction-analytics.png',
                'caption' => __( 'Churn Prediction — Analytics: Risk Distribution & Alert Statistics', 'puredevs-customer-history-for-woocommerce' ),
            ),
            array(
                'url'     => $pdwchs_img_url . 'churn-prediction-settings.png',
                'caption' => __( 'Churn Prediction — Configurable Risk Thresholds, Scoring Weights & Alert Settings', 'puredevs-customer-history-for-woocommerce' ),
            ),
        ),
    ),

    // ── 8. Settings — Premium Controls & Data Management ────────────
    array(
        'id'          => 'settings-pro',
        'icon'        => 'dashicons-admin-settings',
        'title'       => __( 'Settings — Premium Controls & Data Management', 'puredevs-customer-history-for-woocommerce' ),
        'description' => __( 'Pro unlocks additional session-recording controls in General Settings, expands Weekly Reports with extra report types, and adds a full data management sidebar with Export, Import, and Empty Tables tools.', 'puredevs-customer-history-for-woocommerce' ),
        'items'       => array(
            // General Settings
            __( 'Show BOT Sessions — toggle whether crawler and bot sessions are recorded and shown in your session log', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Save "admin" Sessions — choose whether admin user browsing is tracked alongside customer sessions', 'puredevs-customer-history-for-woocommerce' ),
            // Weekly Reports
            __( 'Weekly Reports: Search — include top search keywords in the automated weekly email digest', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Weekly Reports: Most Viewed Products — include your most-viewed products report in the weekly digest', 'puredevs-customer-history-for-woocommerce' ),
            __( 'All premium controls work alongside the free Results per Page, Hide Users with No Orders, Orders, Top Customers, and Most Viewed Categories settings', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Send Weekly Reports To — configure the recipient email address for the weekly digest', 'puredevs-customer-history-for-woocommerce' ),
            // Data Management
            __( 'Export — download a complete file of all customer activity data with a single click', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Import — upload a previously exported file to restore or migrate customer activity data', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Imported data is added directly to your database without overwriting existing records', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Empty Tables — Custom Delete: selectively remove specific session and search records', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Empty Tables — Delete All: wipe all saved sessions and searches in one action', 'puredevs-customer-history-for-woocommerce' ),
            __( 'Clear warning displayed before Delete All to prevent accidental data loss', 'puredevs-customer-history-for-woocommerce' ),
        ),
        'screenshots' => array(
            array(
                'url'     => $pdwchs_img_url . 'settings-premium-general.png',
                'caption' => __( 'Settings — Premium General Settings: Show BOT & Admin Sessions', 'puredevs-customer-history-for-woocommerce' ),
            ),
            array(
                'url'     => $pdwchs_img_url . 'settings-premium-weekly-reports.png',
                'caption' => __( 'Settings — Premium Weekly Reports: Search & Most Viewed Products', 'puredevs-customer-history-for-woocommerce' ),
            ),
            array(
                'url'     => $pdwchs_img_url . 'settings-premium-export-import.png',
                'caption' => __( 'Settings — Export, Import & Empty Tables Data Management', 'puredevs-customer-history-for-woocommerce' ),
            ),
        ),
    ),

);
?>

<?php include 'top-nav.php'; ?>

<div id="pd-customer-history">
    <div id="pd-pro-version" class="wrap">

        <!-- ── Hero Banner ─────────────────────────────────────────── -->
        <div class="pdwchs-pro-hero">
            <div class="pdwchs-pro-hero-inner">
                <span class="pdwchs-pro-hero-label"><?php esc_html_e( 'PRO VERSION', 'puredevs-customer-history-for-woocommerce' ); ?></span>
                <h1><?php esc_html_e( 'Unlock the Full Power of Customer History', 'puredevs-customer-history-for-woocommerce' ); ?></h1>
                <p><?php esc_html_e( 'Get advanced analytics, RFM segmentation, customer health scoring, churn prevention, behavioural insights, and browsing analytics — everything you need to understand and retain your WooCommerce customers.', 'puredevs-customer-history-for-woocommerce' ); ?></p>
                <a href="<?php echo esc_url( 'https://checkout.freemius.com/plugin/7511/plan/12279/?trial=paid' ); ?>" target="_blank" rel="noopener noreferrer" class="button pdwchs-pro-cta-btn">
                    <span class="dashicons dashicons-star-filled"></span>
                    <?php esc_html_e( 'Get Pro Version', 'puredevs-customer-history-for-woocommerce' ); ?>
                </a>
            </div>
            <!-- Pills are generated from the features array so they stay in sync automatically -->
            <div class="pdwchs-pro-hero-pills">
                <?php foreach ( $pdwchs_pro_features as $pdwchs_pill ) : ?>
                <a href="#pdwchs-feature-<?php echo esc_attr( $pdwchs_pill['id'] ); ?>" class="pdwchs-pro-pill">
                    <span class="dashicons <?php echo esc_attr( $pdwchs_pill['icon'] ); ?>"></span>
                    <?php echo esc_html( $pdwchs_pill['title'] ); ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- ── Section intro ───────────────────────────────────────── -->
        <div class="pdwchs-pro-section-intro">
            <h2><?php esc_html_e( 'What You Get with Pro', 'puredevs-customer-history-for-woocommerce' ); ?></h2>
            <p><?php esc_html_e( 'Every feature below is unlocked instantly after upgrading. No configuration required.', 'puredevs-customer-history-for-woocommerce' ); ?></p>
        </div>

        <!-- ── Feature Cards ───────────────────────────────────────── -->
        <div class="pdwchs-pro-features">
            <?php foreach ( $pdwchs_pro_features as $feature_index => $feature ) : ?>
            <div class="pdwchs-pro-feature-card" id="pdwchs-feature-<?php echo esc_attr( $feature['id'] ); ?>">

                <!-- Left: content -->
                <div class="pdwchs-pro-feature-info">
                    <div class="pdwchs-pro-feature-header">
                        <div class="pdwchs-pro-feature-icon-box">
                            <span class="dashicons <?php echo esc_attr( $feature['icon'] ); ?>"></span>
                            <span class="pdwchs-pro-feature-num"><?php echo absint( $feature_index + 1 ); ?></span>
                        </div>
                        <div class="pdwchs-pro-feature-title-group">
                            <h2 class="pdwchs-pro-feature-title"><?php echo esc_html( $feature['title'] ); ?></h2>
                        </div>
                        <span class="pdwchs-pro-badge"><?php esc_html_e( 'PRO', 'puredevs-customer-history-for-woocommerce' ); ?></span>
                    </div>
                    <p class="pdwchs-pro-feature-desc"><?php echo esc_html( $feature['description'] ); ?></p>
                    <ul class="pdwchs-pro-feature-list">
                        <?php foreach ( $feature['items'] as $item ) : ?>
                        <li><?php echo esc_html( $item ); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Right: gallery -->
                <?php if ( ! empty( $feature['screenshots'] ) ) :
                    $shot_count = count( $feature['screenshots'] );
                ?>
                <div class="pdwchs-pro-feature-media">
                    <div class="pdwchs-gallery <?php echo esc_attr( $shot_count > 1 ? 'pdwchs-gallery--multi' : 'pdwchs-gallery--single' ); ?>">
                        <?php foreach ( $feature['screenshots'] as $shot ) : ?>
                            <?php if ( ! empty( $shot['url'] ) ) : ?>
                            <a href="<?php echo esc_url( $shot['url'] ); ?>" class="thickbox pdwchs-gallery-thumb" title="<?php echo esc_attr( $shot['caption'] ); ?>">
                                <img src="<?php echo esc_url( $shot['url'] ); ?>" alt="<?php echo esc_attr( $shot['caption'] ); ?>" loading="lazy" />
                                <span class="pdwchs-gallery-zoom"><span class="dashicons dashicons-search"></span></span>
                                <span class="pdwchs-gallery-thumb-label"><?php echo esc_html( $shot['caption'] ); ?></span>
                            </a>
                            <?php else : ?>
                            <div class="pdwchs-gallery-placeholder">
                                <span class="dashicons dashicons-format-image"></span>
                                <span class="pdwchs-gallery-thumb-label"><?php echo esc_html( $shot['caption'] ); ?></span>
                            </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

            </div>
            <?php endforeach; ?>
        </div>

        <!-- ── Bottom CTA ──────────────────────────────────────────── -->
        <div class="pdwchs-pro-bottom-cta">
            <span class="dashicons dashicons-star-filled pdwchs-pro-bottom-star"></span>
            <h2><?php esc_html_e( 'Ready to Grow Your Store?', 'puredevs-customer-history-for-woocommerce' ); ?></h2>
            <p><?php esc_html_e( 'Join thousands of WooCommerce store owners who use Customer History Pro to understand and retain their customers.', 'puredevs-customer-history-for-woocommerce' ); ?></p>
            <a href="<?php echo esc_url( 'https://checkout.freemius.com/plugin/7511/plan/12279/?trial=paid' ); ?>" target="_blank" rel="noopener noreferrer" class="button pdwchs-pro-cta-btn">
                <span class="dashicons dashicons-cart"></span>
                <?php esc_html_e( 'Upgrade to Pro Today', 'puredevs-customer-history-for-woocommerce' ); ?>
            </a>
        </div>

    </div><!-- /#pd-pro-version -->
</div><!-- /#pd-customer-history -->
