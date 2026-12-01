<?php
/**
 * Admin Settings View - Company Info Tab
 */
if ( ! defined( 'ABSPATH' ) ) exit;

// Ensure $settings array is available
if ( ! isset($settings) ) {
    $settings = get_option( 'royalrecruitpress_settings', [] );
}

// ১. সাইটের ডিফল্ট ইনফরমেশন নেওয়া
$default_name = get_bloginfo( 'name' );
$default_email = get_bloginfo( 'admin_email' );
$default_desc = get_bloginfo( 'description' ); // Address এর ডিফল্ট হিসেবে ব্যবহার করা যেতে পারে
?>

<div class="rrp-settings-tab-content" id="tab-company">
    <h3><?php esc_html_e( 'Company Details', 'royal-recruitpress' ); ?></h3>

    <?php
    settings_fields( 'royalrecruitpress_settings' );
    ?>
    <table class="form-table">
        <tbody>
            <tr>
                <th scope="row"><label for="royalrecruitpress-softname"><?php esc_html_e( 'Software Name', 'royal-recruitpress' ); ?></label></th>
                <td>
                    <input type="text" id="royalrecruitpress-softname" name="royalrecruitpress_settings[softname]" 
                           value="<?php echo esc_attr( $settings['softname'] ?? 'Royal RecruitPress' ); ?>" class="regular-text">
                    <p class="description"><?php esc_html_e( 'This name is used in the WP Admin menu and headers.', 'royal-recruitpress' ); ?></p>
                </td>
            </tr>

            <tr>
                <th scope="row"><label for="royalrecruitpress-name"><?php esc_html_e( 'Company Name', 'royal-recruitpress' ); ?></label></th>
                <td>
                    <input type="text" id="royalrecruitpress-name" name="royalrecruitpress_settings[company_name]" 
                           value="<?php echo esc_attr( $settings['company_name'] ?? $default_name ); ?>" class="regular-text">
                </td>
            </tr>

            <tr>
                <th scope="row"><label for="royalrecruitpress-logo"><?php esc_html_e( 'Company Logo', 'royal-recruitpress' ); ?></label></th>
                <td>
                    <input type="text" id="royalrecruitpress-logo" name="royalrecruitpress_settings[company_logo]" value="<?php echo esc_attr( $settings['company_logo'] ?? '' ); ?>" class="regular-text">
                    <button type="button" class="button" id="royalrecruitpress-upload-logo-btn"><?php esc_html_e( 'Upload Logo', 'royal-recruitpress' ); ?></button>
                    <br>
                    <img id="royalrecruitpress-logo-preview" src="<?php echo esc_attr( $settings['company_logo'] ?? '' ); ?>" style="max-width: 100px; margin-top: 10px; display: <?php echo empty($settings['company_logo']) ? 'none' : 'block'; ?>;">
                </td>
            </tr>

            <tr>
                <th scope="row"><label for="royalrecruitpress-email"><?php esc_html_e( 'Company Email', 'royal-recruitpress' ); ?></label></th>
                <td>
                    <input type="email" id="royalrecruitpress-email" name="royalrecruitpress_settings[company_email]" 
                           value="<?php echo esc_attr( $settings['company_email'] ?? $default_email ); ?>" class="regular-text">
                </td>
            </tr>

            <tr>
                <th scope="row"><label for="royalrecruitpress-phone"><?php esc_html_e( 'Contact Number', 'royal-recruitpress' ); ?></label></th>
                <td>
                    <input type="text" id="royalrecruitpress-phone" name="royalrecruitpress_settings[company_phone]" 
                           value="<?php echo esc_attr( $settings['company_phone'] ?? '' ); ?>" class="regular-text">
                </td>
            </tr>

            <tr>
                <th scope="row"><label for="royalrecruitpress-address"><?php esc_html_e( 'Address', 'royal-recruitpress' ); ?></label></th>
                <td>
                    <textarea id="royalrecruitpress-address" name="royalrecruitpress_settings[company_address]" class="large-text" rows="4"><?php echo esc_textarea( $settings['company_address'] ?? '' ); ?></textarea>
                </td>
            </tr>
        </tbody>
    </table>
</div>