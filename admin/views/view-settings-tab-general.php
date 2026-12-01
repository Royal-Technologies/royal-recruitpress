<?php
/**
 * Admin Settings View - General Tab
 */
if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! isset($settings) ) {
    $settings = get_option( 'royalrecruitpress_settings', [] ); 
}
?>

<div class="rrp-settings-tab-content" id="tab-general">
    <h3><?php esc_html_e( 'General Settings', 'royal-recruitpress' ); ?></h3>

    <table class="form-table">
        <tbody>
            <tr>
                <th scope="row"><label for="royalrecruitpress-app-template"><?php esc_html_e( 'Application Templates', 'royal-recruitpress' ); ?></label></th>
                <td>
                    <select id="royalrecruitpress-app-template" name="rrp_general_options[application_template]" class="regular-text">
                        <option value="application_template1" <?php selected( $settings['application_template'] ?? '', 'application_template1' ); ?>>Application Template 1 - (Classic - Full)</option>
                        <option value="application_template2" <?php selected( $settings['application_template'] ?? '', 'application_template2' ); ?>>Application Template 2 - (Classic - Conditional)</option>
                        <option value="application_template3" <?php selected( $settings['application_template'] ?? '', 'application_template3' ); ?>>Application Template 3 - (Modern - Full)</option>
                        <option value="application_template4" <?php selected( $settings['application_template'] ?? '', 'application_template4' ); ?>>Application Template 4 - (Modern - Conditional)</option>
                    </select>
                    <p class="description"><?php esc_html_e( 'Select the design template for the application form.', 'royal-recruitpress' ); ?></p>
                </td>
            </tr>
        </tbody>
    </table>
    
    <hr>
    <h3><?php esc_html_e( 'Mail Templates', 'royal-recruitpress' ); ?></h3>
    <table class="form-table">
        <tbody>
            <tr>
                <th scope="row"><label for="royalrecruitpress-applicant-mail-template"><?php esc_html_e( 'Applicant mail template', 'royal-recruitpress' ); ?></label></th>
                <td>
                    <?php 
                        $applicant_default = "Hi {{FULLNAME}},\\n\\nThanks for applying. Your job application has been received successfully. Our team will review your details and get back to you if your profile matches what we are looking for.\\n\\nIf you have any updates to share in the meantime, just reply to this email.\\n\\n\\n{COMPANYNAME}\\nHuman Resources Team";
                    ?>
                    <textarea id="royalrecruitpress-applicant-mail-template" name="rrp_general_options[applicant_mail_template]" class="large-text" rows="8"><?php echo esc_textarea( $settings['applicant_mail_template'] ?? $applicant_default ); ?></textarea>
                    <p class="description">
                        <?php esc_html_e( 'Available Placeholders:', 'royal-recruitpress' ); ?> 
                        <code>{{FULLNAME}}</code>,
                        <code>{COMPANYNAME}</code>
                    </p>
                </td>
            </tr>
        </tbody>
    </table>
</div>