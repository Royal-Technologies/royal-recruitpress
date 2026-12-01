<?php

$current_tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'general';

// Define the list of tabs and their
$tabs = array(
    'general'       => __( 'General', 'royal-recruitpress' ),
    'company'       => __( 'Company', 'royal-recruitpress' ),
    'application'   => __( 'Application Form', 'royal-recruitpress' ),
    'shortcodes'    => __( 'Shortcodes', 'royal-recruitpress' ),
    'about'         => __( 'About', 'royal-recruitpress' ),
);

// Get the base URL for the settings page
$base_url = admin_url( 'admin.php?page=royalrecruitpress_settings' );

?>
<div class="wrap">
    <h1><?php echo esc_html( __( 'Settings', 'royal-recruitpress' ) ); ?></h1>
    
    <h2 class="nav-tab-wrapper">
        <?php foreach ( $tabs as $tab_slug => $tab_name ) : ?>
            <?php 
                $tab_url = add_query_arg( 'tab', $tab_slug, $base_url );
                // nav-tab-active ক্লাসটি শুধু বর্তমানে নির্বাচিত ট্যাবে যোগ করা
                $active_class = $current_tab === $tab_slug ? ' nav-tab-active' : '';
            ?>
            <a href="<?php echo esc_url( $tab_url ); ?>" class="nav-tab<?php echo $active_class; ?>">
                <?php echo esc_html( $tab_name ); ?>
            </a>
        <?php endforeach; ?>
    </h2>

    <form method="post" action="" id="rrp-settings-form">
        
        <?php
            // ** মূল সমাধান: সমস্ত সেটিংস ভিউ ফাইল লোড করার জন্য লুপ ব্যবহার করা হলো **
            // এটি নিশ্চিত করে যে ফর্মের মধ্যে সমস্ত ইনপুট ফিল্ড উপস্থিত থাকবে।
            foreach ( $tabs as $tab_slug => $tab_name ) {
                $view_file = RRP_PLUGIN_DIR . 'admin/views/view-settings-tab-' . $tab_slug . '.php';

                if ( file_exists( $view_file ) ) {
                    // প্রতিটি ট্যাব কন্টেন্টকে একটি কন্টেইনার div-এর মধ্যে রাখা হলো
                    // rrp-tab-content-hidden ক্লাসটি (admin-style.css-এ সংজ্ঞায়িত) লুকানোর জন্য ব্যবহৃত হয়।
                    $is_active_class = $current_tab === $tab_slug ? ' rrp-tab-content-active' : ' rrp-tab-content-hidden';
                    
                    // rrp-tab-content-general বা rrp-tab-content-company আইডি ব্যবহার করা যেতে পারে
                    echo '<div id="rrp-tab-content-' . esc_attr($tab_slug) . '" class="rrp-tab-content' . $is_active_class . '">';
                    
                    // ভিউ ফাইল ইনক্লুড করা
                    include $view_file;
                    
                    echo '</div>';
                }
            }
        ?>
        
        <?php $is_info_tab = in_array( $current_tab, array( 'shortcodes', 'about' ), true ); ?>
        <p class="submit rrp-settings-submit-wrap"<?php echo $is_info_tab ? ' style="display:none;"' : ''; ?>>
            <input type="submit" name="submit" id="rrp-save-settings-btn-bottom" class="button button-primary" value="<?php esc_attr_e( 'Save Settings', 'royal-recruitpress' ); ?>">
        </p>

    </form>
    
</div>