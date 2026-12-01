<?php
/**
 * Public Application Form View.
 * Renders the application form based on admin settings.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$app_settings = get_option( 'royalrecruitpress_application_settings', [] );
$field_settings = $app_settings['fields'] ?? [];
$section_settings = $app_settings['sections'] ?? [];
$attachment_limit_mb = $app_settings['attachment_limit'] ?? '5';
$attachment_limit_bytes = (int)$attachment_limit_mb * 1024 * 1024;

$is_visible = function($key, $type = 'fields') use ($field_settings, $section_settings) {
    $settings = ($type === 'fields') ? $field_settings : $section_settings;
    $show = $settings[$key]['show'] ?? true; 
    return filter_var($show, FILTER_VALIDATE_BOOLEAN);
};

$is_required = function($key, $type = 'fields') use ($field_settings, $section_settings) {
    $settings = ($type === 'fields') ? $field_settings : $section_settings;
    $required = $settings[$key]['required'] ?? false;
    return filter_var($required, FILTER_VALIDATE_BOOLEAN);
};

$single_fields = [
    'personal' => [
        'label' => __( 'Personal Information', 'royal-recruitpress' ),
        'fields' => [
            'first_name'    => [ 'label' => __( 'First Name', 'royal-recruitpress' ), 'type' => 'text' ],
            'last_name'     => [ 'label' => __( 'Last Name', 'royal-recruitpress' ), 'type' => 'text' ],
            'dob'           => [ 'label' => __( 'Date of Birth', 'royal-recruitpress' ), 'type' => 'date' ],
            'marital_status'=> [ 'label' => __( 'Marital Status', 'royal-recruitpress' ), 'type' => 'select' ],
            'gender'        => [ 'label' => __( 'Gender', 'royal-recruitpress' ), 'type' => 'select' ],
            'nationality'   => [ 'label' => __( 'Nationality', 'royal-recruitpress' ), 'type' => 'text' ],
        ]
    ],
    'contact' => [
        'label' => __( 'Contact & Identification', 'royal-recruitpress' ),
        'fields' => [
            'phone'         => [ 'label' => __( 'Contact Phone', 'royal-recruitpress' ), 'type' => 'tel' ],
            'email'         => [ 'label' => __( 'E-Mail ID', 'royal-recruitpress' ), 'type' => 'email' ],
            'national_id'   => [ 'label' => __( 'National ID', 'royal-recruitpress' ), 'type' => 'text' ],
            'passport_no'   => [ 'label' => __( 'Passport No', 'royal-recruitpress' ), 'type' => 'text' ],
        ]
    ],
];

$repeatable_sections = [
    'academics' => [ 'label' => __( 'Educational Qualification', 'royal-recruitpress' ) ],
    'employment' => [ 'label' => __( 'Employment History', 'royal-recruitpress' ) ],
    'training' => [ 'label' => __( 'Training History', 'royal-recruitpress' ) ],
    'certifications' => [ 'label' => __( 'Certifications & Licenses', 'royal-recruitpress' ) ],
    'references' => [ 'label' => __( 'Professional References', 'royal-recruitpress' ) ],
];

$attachment_fields = [
    'photo_upload' => [ 'label' => __( 'Applicant Photo (200x200)', 'royal-recruitpress' ), 'accept' => 'image/*' ],
    'cv_upload' => [ 'label' => __( 'CV/Resume Upload', 'royal-recruitpress' ), 'accept' => '.pdf,.doc,.docx' ],
    'other_attachments' => [ 'label' => __( 'Other Documents', 'royal-recruitpress' ), 'accept' => '*' ],
];
?>

<script type="text/template" id="rrp-template-academics">
    <div class="rrp-repeatable-row" data-index="__INDEX__">
        <h4><?php esc_html_e('Qualification', 'royal-recruitpress'); ?> <span class="rrp-row-number">__ROW_NUMBER__</span></h4>
        <button type="button" class="rrp-remove-row button-link-delete" style="float:right; color:red; text-decoration:none; border:none; background:none; cursor:pointer;">[x] Remove</button>
        <div class="rrp-form-group-container">
            <div class="rrp-form-row">
                <label><?php esc_html_e('Institute Name', 'royal-recruitpress'); ?> <span class="rrp-required">*</span></label>
                <input type="text" name="academics[__INDEX__][institute]" required />
            </div>
            <div class="rrp-form-row">
                <label><?php esc_html_e('Exam/Degree Title', 'royal-recruitpress'); ?> <span class="rrp-required">*</span></label>
                <input type="text" name="academics[__INDEX__][degree]" required />
            </div>
            <div class="rrp-form-row">
                <label><?php esc_html_e('Result/GPA', 'royal-recruitpress'); ?></label>
                <input type="text" name="academics[__INDEX__][result]" />
            </div>
            <div class="rrp-form-row">
                <label><?php esc_html_e('Passing Year', 'royal-recruitpress'); ?></label>
                <input type="number" name="academics[__INDEX__][year]" />
            </div>
        </div>
    </div>
</script>

<script type="text/template" id="rrp-template-employment">
    <div class="rrp-repeatable-row" data-index="__INDEX__">
        <h4><?php esc_html_e('Employment', 'royal-recruitpress'); ?> <span class="rrp-row-number">__ROW_NUMBER__</span></h4>
        <button type="button" class="rrp-remove-row button-link-delete" style="float:right; color:red; text-decoration:none; border:none; background:none; cursor:pointer;">[x] Remove</button>
        <div class="rrp-form-group-container">
            <div class="rrp-form-row">
                <label><?php esc_html_e('Company Name', 'royal-recruitpress'); ?> <span class="rrp-required">*</span></label>
                <input type="text" name="employment[__INDEX__][company_name]" required />
            </div>
            <div class="rrp-form-row">
                <label><?php esc_html_e('Designation', 'royal-recruitpress'); ?> <span class="rrp-required">*</span></label>
                <input type="text" name="employment[__INDEX__][designation]" required />
            </div>
            <div class="rrp-form-row">
                <label><?php esc_html_e('Start Date', 'royal-recruitpress'); ?></label>
                <input type="date" name="employment[__INDEX__][from_date]" />
            </div>
            <div class="rrp-form-row">
                <label><?php esc_html_e('End Date', 'royal-recruitpress'); ?></label>
                <input type="date" name="employment[__INDEX__][to_date]" />
            </div>
            <div class="rrp-form-row full-width">
                <label><?php esc_html_e('Responsibilities', 'royal-recruitpress'); ?></label>
                <textarea name="employment[__INDEX__][responsibilities]"></textarea>
            </div>
        </div>
    </div>
</script>

<script type="text/template" id="rrp-template-training">
    <div class="rrp-repeatable-row" data-index="__INDEX__">
        <h4><?php esc_html_e('Training', 'royal-recruitpress'); ?> <span class="rrp-row-number">__ROW_NUMBER__</span></h4>
        <button type="button" class="rrp-remove-row button-link-delete" style="float:right; color:red; text-decoration:none; border:none; background:none; cursor:pointer;">[x] Remove</button>
        <div class="rrp-form-group-container">
            <div class="rrp-form-row">
                <label><?php esc_html_e('Training Title', 'royal-recruitpress'); ?> <span class="rrp-required">*</span></label>
                <input type="text" name="training[__INDEX__][title]" required />
            </div>
            <div class="rrp-form-row">
                <label><?php esc_html_e('Institute', 'royal-recruitpress'); ?></label>
                <input type="text" name="training[__INDEX__][institute]" />
            </div>
            <div class="rrp-form-row">
                <label><?php esc_html_e('Duration', 'royal-recruitpress'); ?></label>
                <input type="text" name="training[__INDEX__][duration]" />
            </div>
            <div class="rrp-form-row">
                <label><?php esc_html_e('Year', 'royal-recruitpress'); ?></label>
                <input type="number" name="training[__INDEX__][year]" />
            </div>
        </div>
    </div>
</script>

<script type="text/template" id="rrp-template-certifications">
    <div class="rrp-repeatable-row" data-index="__INDEX__">
        <h4><?php esc_html_e('Certification', 'royal-recruitpress'); ?> <span class="rrp-row-number">__ROW_NUMBER__</span></h4>
        <button type="button" class="rrp-remove-row button-link-delete" style="float:right; color:red; text-decoration:none; border:none; background:none; cursor:pointer;">[x] Remove</button>
        <div class="rrp-form-group-container">
            <div class="rrp-form-row">
                <label><?php esc_html_e('Certification Title', 'royal-recruitpress'); ?> <span class="rrp-required">*</span></label>
                <input type="text" name="certifications[__INDEX__][title]" required />
            </div>
            <div class="rrp-form-row">
                <label><?php esc_html_e('Issuing Institute', 'royal-recruitpress'); ?></label>
                <input type="text" name="certifications[__INDEX__][institute]" />
            </div>
            <div class="rrp-form-row">
                <label><?php esc_html_e('Duration/Expiry', 'royal-recruitpress'); ?></label>
                <input type="text" name="certifications[__INDEX__][duration]" />
            </div>
        </div>
    </div>
</script>

<script type="text/template" id="rrp-template-references">
    <div class="rrp-repeatable-row" data-index="__INDEX__">
        <h4><?php esc_html_e('Reference', 'royal-recruitpress'); ?> <span class="rrp-row-number">__ROW_NUMBER__</span></h4>
        <button type="button" class="rrp-remove-row button-link-delete" style="float:right; color:red; text-decoration:none; border:none; background:none; cursor:pointer;">[x] Remove</button>
        <div class="rrp-form-group-container">
            <div class="rrp-form-row">
                <label><?php esc_html_e('Reference Name', 'royal-recruitpress'); ?> <span class="rrp-required">*</span></label>
                <input type="text" name="references[__INDEX__][name]" required />
            </div>
            <div class="rrp-form-row">
                <label><?php esc_html_e('Organization', 'royal-recruitpress'); ?></label>
                <input type="text" name="references[__INDEX__][organization]" />
            </div>
            <div class="rrp-form-row">
                <label><?php esc_html_e('Phone', 'royal-recruitpress'); ?></label>
                <input type="tel" name="references[__INDEX__][phone]" />
            </div>
            <div class="rrp-form-row">
                <label><?php esc_html_e('Email', 'royal-recruitpress'); ?> <span class="rrp-required">*</span></label>
                <input type="email" name="references[__INDEX__][email]" required />
            </div>
        </div>
    </div>
</script>

<?php
$current_date = current_time('Y-m-d');
$available_jobs = get_posts([
    'post_type'      => 'royal_job_post',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'meta_query'     => [
        'relation' => 'OR',
        [ 'key' => '_rrp_job_expiry_date', 'compare' => 'NOT EXISTS' ],
        [ 'key' => '_rrp_job_expiry_date', 'value'   => $current_date, 'compare' => '>=', 'type' => 'DATE' ],
    ],
    'orderby' => 'date',
    'order'   => 'DESC',
]);
?>

<div class="rrp-application-form-wrapper">
    <h2><?php esc_html_e( 'Job Application Form', 'royal-recruitpress' ); ?></h2>
    
    <form id="rrp-application-form" action="<?php echo esc_url( admin_url('admin-ajax.php') ); ?>" 
          method="post" enctype="multipart/form-data"
          data-max-size="<?php echo esc_attr($attachment_limit_bytes); ?>">

        <input type="hidden" name="_wpnonce" value="<?php echo esc_attr( wp_create_nonce( 'rrp_application_nonce' ) ); ?>" />
        <input type="hidden" name="action" value="rrp_submit_application" />

        <?php if ( $is_visible('job_id', 'fields') ): ?>
            <fieldset class="rrp-fieldset rrp-group-job-selection">
                <legend>
                    <?php esc_html_e( 'Job Position', 'royal-recruitpress' ); ?> 
                    <?php if ( $is_required('job_id', 'fields') ): ?>
                        <span class="rrp-required">*</span>
                    <?php endif; ?>
                </legend>
                <div class="rrp-form-group-container">
                    <div class="rrp-form-row full-width">
                        <label for="rrp-field-job-id">
                            <?php esc_html_e( 'Select the position you are applying for:', 'royal-recruitpress' ); ?>
                        </label>
                        
                        <select id="rrp-field-job-id" name="job_id" <?php echo $is_required('job_id', 'fields') ? 'required' : ''; ?>>                    
                            <?php foreach ($available_jobs as $job): ?>
                                <option 
                                    value="<?php echo esc_attr($job->ID); ?>"
                                    data-url="<?php echo esc_url(get_permalink($job->ID)); ?>"
                                >
                                    <?php echo esc_html($job->post_title); ?>
                                </option>
                            <?php endforeach; ?>
                            <option value="0"><?php esc_html_e( 'Any Suitable Post (General Application)', 'royal-recruitpress' ); ?></option>
                        </select>
                        
                        <?php if (empty($available_jobs)): ?>
                            <p class="description" style="color: #c00; margin-top: 5px;">
                                <?php esc_html_e( 'Note: Currently, there are no specific vacancies open. Your application will be processed as general interest.', 'royal-recruitpress' ); ?>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </fieldset>
        <?php else: ?>
            <input type="hidden" name="job_id" value="0">
        <?php endif; ?>
        
        <?php foreach ($single_fields as $group_key => $group): ?>
            <fieldset class="rrp-fieldset rrp-group-<?php echo esc_attr($group_key); ?>">
                <legend><?php echo esc_html($group['label']); ?></legend>
                <div class="rrp-form-group-container">
                    <?php foreach ($group['fields'] as $field_key => $field_data): 
                        if ( ! $is_visible($field_key, 'fields') ) continue;

                        $required_attr = $is_required($field_key, 'fields') ? 'required' : '';
                        $required_star = $is_required($field_key, 'fields') ? '<span class="rrp-required">*</span>' : '';
                        $input_type = esc_attr($field_data['type']);
                        $input_id = 'rrp-field-' . esc_attr($field_key);
                        $input_name = esc_attr($field_key);
                    ?>
                        <div class="rrp-form-row">
                            <label for="<?php echo $input_id; ?>"><?php echo esc_html($field_data['label']) . $required_star; ?></label>
                            <?php if ($input_type === 'select'): ?>
                                <select id="<?php echo $input_id; ?>" name="<?php echo $input_name; ?>" <?php echo $required_attr; ?>>
                                    <option value=""><?php esc_html_e( 'Select', 'royal-recruitpress' ); ?></option>
                                    <?php if ($field_key === 'gender'): ?>
                                        <option value="male"><?php esc_html_e( 'Male', 'royal-recruitpress' ); ?></option>
                                        <option value="female"><?php esc_html_e( 'Female', 'royal-recruitpress' ); ?></option>
                                        <option value="other"><?php esc_html_e( 'Other', 'royal-recruitpress' ); ?></option>
                                    <?php endif; ?>
                                    <?php if ($field_key === 'marital_status'): ?>
                                        <option value="single"><?php esc_html_e( 'Single', 'royal-recruitpress' ); ?></option>
                                        <option value="married"><?php esc_html_e( 'Married', 'royal-recruitpress' ); ?></option>
                                        <option value="divorced"><?php esc_html_e( 'Divorced', 'royal-recruitpress' ); ?></option>
                                    <?php endif; ?>
                                </select>
                            <?php elseif ($input_type === 'textarea'): ?>
                                <textarea id="<?php echo $input_id; ?>" name="<?php echo $input_name; ?>" <?php echo $required_attr; ?>></textarea>
                            <?php else: ?>
                                <input type="<?php echo $input_type; ?>" id="<?php echo $input_id; ?>" name="<?php echo $input_name; ?>" <?php echo $required_attr; ?> />
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </fieldset>
        <?php endforeach; ?>

        <?php foreach ($repeatable_sections as $section_key => $section_data): 
            if ( ! $is_visible($section_key, 'sections') ) continue;
            $required_class = $is_required($section_key, 'sections') ? 'rrp-section-required' : '';
            $required_text = $is_required($section_key, 'sections') ? ' (Required)' : '';
        ?>
            <fieldset class="rrp-fieldset rrp-repeatable-section <?php echo esc_attr($required_class); ?>" id="rrp-fieldset-<?php echo esc_attr($section_key); ?>">
                <legend><?php echo esc_html($section_data['label']) . $required_text; ?></legend>
                
                <div class="rrp-repeatable-container" id="rrp-<?php echo esc_attr($section_key); ?>-container">
                    <p id="rrp-<?php echo esc_attr($section_key); ?>-placeholder" class="rrp-placeholder-text">
                        <?php esc_html_e('No entries added yet. Click "Add New" below.', 'royal-recruitpress'); ?>
                    </p>
                </div>
                
                <button type="button" class="button button-secondary rrp-add-row" data-section="<?php echo esc_attr($section_key); ?>">
                    <?php printf(esc_html__( '+ Add New %s', 'royal-recruitpress' ), esc_html($section_data['label'])); ?>
                </button>

            </fieldset>
        <?php endforeach; ?>

        <fieldset class="rrp-fieldset rrp-group-attachments">
            <legend><?php esc_html_e( 'Attachments', 'royal-recruitpress' ); ?></legend>
            <div class="rrp-form-group-container">
                <?php foreach ($attachment_fields as $field_key => $field_data): 
                    if ( ! $is_visible($field_key, 'fields') ) continue;

                    $required_attr = $is_required($field_key, 'fields') ? 'required' : '';
                    $required_star = $is_required($field_key, 'fields') ? '<span class="rrp-required">*</span>' : '';
                    $accept_attr = isset($field_data['accept']) ? 'accept="' . esc_attr($field_data['accept']) . '"' : '';
                    $input_id = 'rrp-field-' . esc_attr($field_key);
                ?>
                    <div class="rrp-form-row">
                        <label for="<?php echo $input_id; ?>"><?php echo esc_html($field_data['label']) . $required_star; ?></label>
                        <input type="file" id="<?php echo $input_id; ?>" name="<?php echo esc_attr($field_key); ?>" <?php echo $required_attr; ?> <?php echo $accept_attr; ?> class="rrp-file-input" />
                        
                        <?php if ($field_key === 'photo_upload'): ?>
                            <div id="rrp-photo-preview-container" style="display:none; margin-top: 10px;">
                                <img id="rrp-photo-preview-img" src="" alt="Preview" style="width: 200px; height: 200px; object-fit: cover; border: 2px solid #ddd; padding: 2px; border-radius: 4px;">
                                <p class="description" style="font-size: 12px; color: #666; margin-top: 5px;">
                                    <?php esc_html_e('Preview (Image will be cropped to 200x200px upon submission)', 'royal-recruitpress'); ?>
                                </p>
                            </div>
                        <?php endif; ?>

                        <p class="description" style="font-size: 11px;">Max size: <?php echo esc_html($attachment_limit_mb); ?>MB</p>
                    </div>
                <?php endforeach; ?>
            </div>
        </fieldset>

        <p class="rrp-submit-area">
            <button type="submit" class="button button-primary rrp-submit-button">
                <?php esc_html_e( 'Submit Application', 'royal-recruitpress' ); ?>
            </button>
        </p>
    </form>
</div>