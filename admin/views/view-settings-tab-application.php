<?php
/**
 * Admin Settings View - Application Tab
 * Allows customization of application form fields and redirect URL.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// Load application settings
$app_settings = get_option( 'royalrecruitpress_application_settings', [] );

// --- 1. Define Single Fields ---
$single_fields = [
    'job_info' => [
        'label' => __( 'Job Information', 'royal-recruitpress' ),
        'fields' => [
            'job_id' => __( 'Job Position Selection', 'royal-recruitpress' ),
        ]
    ],
    'personal' => [
        'label' => __( 'Personal Information', 'royal-recruitpress' ),
        'fields' => [
            'first_name'    => __( 'First Name', 'royal-recruitpress' ),
            'last_name'     => __( 'Last Name', 'royal-recruitpress' ),
            'dob'           => __( 'Date of Birth', 'royal-recruitpress' ),
            'birth_reg_no'  => __( 'Birth Registration No', 'royal-recruitpress' ),
            'marital_status'=> __( 'Marital Status', 'royal-recruitpress' ),
            'religion'      => __( 'Religion', 'royal-recruitpress' ),
            'gender'        => __( 'Gender', 'royal-recruitpress' ),
            'nationality'   => __( 'Nationality', 'royal-recruitpress' ),
        ]
    ],
    'family' => [
        'label' => __( 'Family & Guardian', 'royal-recruitpress' ),
        'fields' => [
            'father_name'   => __( 'Father\'s Name', 'royal-recruitpress' ),
            'mother_name'   => __( 'Mother\'s Name', 'royal-recruitpress' ),
            'emergency_contact' => __( 'Emergency Contact Info', 'royal-recruitpress' ),
        ]
    ],
    'contact' => [
        'label' => __( 'Contact & Identification', 'royal-recruitpress' ),
        'fields' => [
            'phone'         => __( 'Contact Phone', 'royal-recruitpress' ),
            'email'         => __( 'E-Mail ID', 'royal-recruitpress' ),
            'national_id'   => __( 'National ID', 'royal-recruitpress' ),
            'passport_no'   => __( 'Passport No', 'royal-recruitpress' ),
        ]
    ],
    'address' => [
        'label' => __( 'Address', 'royal-recruitpress' ),
        'fields' => [
            'present_address' => __( 'Present Address', 'royal-recruitpress' ),
            'permanent_address' => __( 'Permanent Address', 'royal-recruitpress' ),
        ]
    ],
    'job_preferences' => [
        'label' => __( 'Job Preferences & Salary', 'royal-recruitpress' ),
        'fields' => [
            'desired_position'      => __( 'Desired Position', 'royal-recruitpress' ),
            'expected_salary'       => __( 'Expected Salary', 'royal-recruitpress' ),
            'job_type'              => __( 'Job Type (Full-time, Part-time, etc.)', 'royal-recruitpress' ),
            'notice_period'         => __( 'Notice Period (Days)', 'royal-recruitpress' ),
        ]
    ],
    'skills' => [
        'label' => __( 'Skills (Single Textarea)', 'royal-recruitpress' ),
        'fields' => [
            'computer_skills'   => __( 'Computer Skills', 'royal-recruitpress' ),
            'language_skills'   => __( 'Language Skills', 'royal-recruitpress' ),
        ]
    ],
    'screening_questions' => [
        'label' => __( 'Screening Questions', 'royal-recruitpress' ),
        'fields' => [
            'why_interested'    => __( 'Why Interested in This Role?', 'royal-recruitpress' ),
            'career_objective'  => __( 'Career Objective', 'royal-recruitpress' ),
        ]
    ],
];


// --- 2. Define Repeatable Sections ---
$repeatable_sections = [
    'academics' => [
        'label' => __( 'Educational Qualification', 'royal-recruitpress' ),
        'default_required' => true,
    ],
    'employment' => [
        'label' => __( 'Employment History', 'royal-recruitpress' ),
        'default_required' => false,
    ],
    'training' => [
        'label' => __( 'Training History', 'royal-recruitpress' ),
        'default_required' => false,
    ],
    'certifications' => [
        'label' => __( 'Certifications & Licenses', 'royal-recruitpress' ),
        'default_required' => false,
    ],
    'references' => [
        'label' => __( 'Professional References', 'royal-recruitpress' ),
        'default_required' => true,
    ],
];


// --- 3. Define Attachments ---
$attachment_fields = [
    'photo_upload' => [
        'label' => __( 'Applicant Photo Upload', 'royal-recruitpress' ),
        'default_required' => true,
    ],
    'cv_upload' => [
        'label' => __( 'CV/Resume Upload', 'royal-recruitpress' ),
        'default_required' => true,
    ],
    'other_attachments' => [
        'label' => __( 'Other Supporting Documents (Generic)', 'royal-recruitpress' ),
        'default_required' => false,
    ],
];

// FIX: Group name updated to match register_setting in RRP_Admin.php
settings_fields( 'royalrecruitpress_application_options' );
?>

<h3><?php esc_html_e( 'Applicant Details', 'royal-recruitpress' ); ?></h3>
<p class="description"><?php esc_html_e( 'Toggles here control individual fields within the main applicant form. These fields are non-repeatable.', 'royal-recruitpress' ); ?></p>
<table class="form-table rrp-application-config-table">
    <thead>
        <tr>
            <th style="width: 30%;"><?php esc_html_e( 'Field', 'royal-recruitpress' ); ?></th>
            <th style="width: 15%;"><?php esc_html_e( 'Show (Visible)', 'royal-recruitpress' ); ?></th>
            <th style="width: 15%;"><?php esc_html_e( 'Mandatory (Required)', 'royal-recruitpress' ); ?></th>
            <th><?php esc_html_e( 'Group', 'royal-recruitpress' ); ?></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($single_fields as $group_key => $group): ?>
            <tr class="rrp-field-group-header">
                <td colspan="4"><strong><?php echo esc_html($group['label']); ?></strong></td>
            </tr>
            <?php foreach ($group['fields'] as $field_key => $field_label): ?>
                <?php
                    $field_setting = $app_settings['fields'][$field_key] ?? [];

                    $default_required = in_array($field_key, ['job_id', 'first_name', 'email', 'phone'], true);
                    
                    // Check explicitly for '0' or '1' strings since we are fixing the save issue
                    $is_visible = isset($field_setting['show']) ? (bool)$field_setting['show'] : true;
                    $is_required = isset($field_setting['required']) ? (bool)$field_setting['required'] : $default_required;
                    
                    $input_name_base = 'rrp_application_options[fields][' . esc_attr($field_key) . ']';
                ?>
                <tr>
                    <td><?php echo esc_html($field_label); ?></td>
                    <td>
                        <label class="rrp-switch">
                            <input type="hidden" name="<?php echo $input_name_base; ?>[show]" value="0">
                            <input type="checkbox" name="<?php echo $input_name_base; ?>[show]" value="1" <?php checked( $is_visible ); ?>>
                            <span class="rrp-slider round"></span>
                        </label>
                    </td>
                    <td>
                         <label class="rrp-switch">
                            <input type="hidden" name="<?php echo $input_name_base; ?>[required]" value="0">
                            <input type="checkbox" name="<?php echo $input_name_base; ?>[required]" value="1" <?php checked( $is_required ); ?>>
                            <span class="rrp-slider round"></span>
                        </label>
                    </td>
                    <td><?php echo esc_html($group['label']); ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endforeach; ?>
    </tbody>
</table>


<h3><?php esc_html_e( 'Multi-Entry Forms', 'royal-recruitpress' ); ?></h3>
<p class="description"><?php esc_html_e( 'Toggles here control the visibility and mandatory status of the entire section. If shown, applicants can add multiple entries for that section.', 'royal-recruitpress' ); ?></p>
<table class="form-table rrp-application-config-table">
    <thead>
        <tr>
            <th style="width: 30%;"><?php esc_html_e( 'Section', 'royal-recruitpress' ); ?></th>
            <th style="width: 15%;"><?php esc_html_e( 'Show (Visible)', 'royal-recruitpress' ); ?></th>
            <th style="width: 15%;"><?php esc_html_e( 'Mandatory (Required)', 'royal-recruitpress' ); ?></th>
            <th><?php esc_html_e( 'Mapped Table', 'royal-recruitpress' ); ?></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($repeatable_sections as $section_key => $section_data): ?>
            <?php
                $section_setting = $app_settings['sections'][$section_key] ?? [];
                
                $is_visible = isset($section_setting['show']) ? (bool)$section_setting['show'] : true;
                $is_required = isset($section_setting['required']) ? (bool)$section_setting['required'] : $section_data['default_required'];
                
                $input_name_base = 'rrp_application_options[sections][' . esc_attr($section_key) . ']';
            ?>
            <tr class="rrp-repeatable-section-row">
                <td><?php echo esc_html($section_data['label']); ?></td>
                <td>
                    <label class="rrp-switch">
                        <input type="hidden" name="<?php echo $input_name_base; ?>[show]" value="0">
                        <input type="checkbox" name="<?php echo $input_name_base; ?>[show]" value="1" <?php checked( $is_visible ); ?>>
                        <span class="rrp-slider round"></span>
                    </label>
                </td>
                <td>
                     <label class="rrp-switch">
                        <input type="hidden" name="<?php echo $input_name_base; ?>[required]" value="0">
                        <input type="checkbox" name="<?php echo $input_name_base; ?>[required]" value="1" <?php checked( $is_required ); ?>>
                        <span class="rrp-slider round"></span>
                    </label>
                </td>
                <td><?php echo '`wp_royalrecruitpress_' . esc_html($section_key) . '`'; ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h3><?php esc_html_e( 'Attachment Fields', 'royal-recruitpress' ); ?></h3>
<table class="form-table rrp-application-config-table">
    <thead>
        <tr>
            <th style="width: 30%;"><?php esc_html_e( 'Attachment Field', 'royal-recruitpress' ); ?></th>
            <th style="width: 15%;"><?php esc_html_e( 'Show (Visible)', 'royal-recruitpress' ); ?></th>
            <th style="width: 15%;"><?php esc_html_e( 'Mandatory (Required)', 'royal-recruitpress' ); ?></th>
            <th><?php esc_html_e( 'Type', 'royal-recruitpress' ); ?></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($attachment_fields as $field_key => $field_data): ?>
            <?php
                $field_setting = $app_settings['fields'][$field_key] ?? [];
                
                $is_visible = isset($field_setting['show']) ? (bool)$field_setting['show'] : true;
                $is_required = isset($field_setting['required']) ? (bool)$field_setting['required'] : $field_data['default_required'];
                
                $input_name_base = 'rrp_application_options[fields][' . esc_attr($field_key) . ']';
            ?>
            <tr>
                <td><?php echo esc_html($field_data['label']); ?></td>
                <td>
                    <label class="rrp-switch">
                        <input type="hidden" name="<?php echo $input_name_base; ?>[show]" value="0">
                        <input type="checkbox" name="<?php echo $input_name_base; ?>[show]" value="1" <?php checked( $is_visible ); ?>>
                        <span class="rrp-slider round"></span>
                    </label>
                </td>
                <td>
                     <label class="rrp-switch">
                        <input type="hidden" name="<?php echo $input_name_base; ?>[required]" value="0">
                        <input type="checkbox" name="<?php echo $input_name_base; ?>[required]" value="1" <?php checked( $is_required ); ?>>
                        <span class="rrp-slider round"></span>
                    </label>
                </td>
                <td><?php echo esc_html('File Upload'); ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<hr>
<h3><?php esc_html_e( 'Email & Redirect Settings', 'royal-recruitpress' ); ?></h3>
<table class="form-table">
    <tbody>
        <tr>
            <th scope="row">
                <label for="rrp-application-email"><?php esc_html_e( 'Submission Email Recipient', 'royal-recruitpress' ); ?></label>
            </th>
            <td>
                <input type="email" id="rrp-application-email" name="rrp_application_options[email_recipient]" 
                       value="<?php echo esc_attr( $app_settings['email_recipient'] ?? get_option( 'admin_email' ) ); ?>" 
                       class="regular-text large-text" placeholder="<?php echo esc_attr( get_option( 'admin_email' ) ); ?>">
                <p class="description"><?php esc_html_e( 'Email address where new application notifications should be sent.', 'royal-recruitpress' ); ?></p>
            </td>
        </tr>
        
        <tr>
            <th scope="row">
                <label for="rrp-attachment-limit"><?php esc_html_e( 'Attachment Size Limit (MB)', 'royal-recruitpress' ); ?></label>
            </th>
            <td>
                <input type="number" id="rrp-attachment-limit" name="rrp_application_options[attachment_limit]" 
                       value="<?php echo esc_attr( $app_settings['attachment_limit'] ?? '5' ); ?>" 
                       class="regular-text small-text" min="1" max="100">
                <span class="description"><?php esc_html_e( 'MB (Max file size for uploads)', 'royal-recruitpress' ); ?></span>
            </td>
        </tr>

        <tr>
            <th scope="row">
                <label for="rrp-redirect-url"><?php esc_html_e( 'Success Redirect URL', 'royal-recruitpress' ); ?></label>
            </th>
            <td>
                <input type="url" id="rrp-redirect-url" name="rrp_application_options[redirect_url]" 
                       value="<?php echo esc_attr( $app_settings['redirect_url'] ?? home_url('/') ); ?>" 
                       class="regular-text large-text" placeholder="<?php echo esc_attr( home_url('/success-page/') ); ?>">
                <p class="description"><?php esc_html_e( 'URL to redirect to after a successful application submission.', 'royal-recruitpress' ); ?></p>
            </td>
        </tr>
    </tbody>
</table>