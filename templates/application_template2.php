<?php
/**
 * Template Name: Application Template 2 (Classic - Conditional)
 */
if ( ! defined( 'ABSPATH' ) ) exit;

// ১. সেটিংস লোড করা
$app_settings = get_option( 'royalrecruitpress_application_settings', [] );
$field_settings = $app_settings['fields'] ?? [];
$section_settings = $app_settings['sections'] ?? [];

// ২. ভিজিবিলিটি চেকার ফাংশন
$is_visible = function($key, $type = 'fields') use ($field_settings, $section_settings) {
    $settings = ($type === 'fields') ? $field_settings : $section_settings;
    return isset($settings[$key]['show']) ? filter_var($settings[$key]['show'], FILTER_VALIDATE_BOOLEAN) : true;
};

// ৩. হেল্পার ফাংশন
function rrp_get_val($data, $key) {
    return isset($data[$key]) ? esc_html($data[$key]) : '';
}

// ৪. ডেটাবেস থেকে রিপিটার ডেটা আনা
global $wpdb;
$academics      = $wpdb->get_results( $wpdb->prepare("SELECT * FROM {$wpdb->prefix}royalrecruitpress_academics WHERE applicant_id = %d", $applicant_id), ARRAY_A );
$employment     = $wpdb->get_results( $wpdb->prepare("SELECT * FROM {$wpdb->prefix}royalrecruitpress_employment WHERE applicant_id = %d", $applicant_id), ARRAY_A );
$training       = $wpdb->get_results( $wpdb->prepare("SELECT * FROM {$wpdb->prefix}royalrecruitpress_training WHERE applicant_id = %d", $applicant_id), ARRAY_A );
$certifications = $wpdb->get_results( $wpdb->prepare("SELECT * FROM {$wpdb->prefix}royalrecruitpress_certifications WHERE applicant_id = %d", $applicant_id), ARRAY_A );
$references     = $wpdb->get_results( $wpdb->prepare("SELECT * FROM {$wpdb->prefix}royalrecruitpress_references WHERE applicant_id = %d", $applicant_id), ARRAY_A );

// ৫. জব টাইটেল
$job_title = 'General Application';
if ( !empty($applicant_data['job_id']) ) {
    $job_post = get_post( $applicant_data['job_id'] );
    if ( $job_post ) $job_title = $job_post->post_title;
}

// কোম্পানি নাম
$gen_settings = get_option( 'royalrecruitpress_settings', [] );
$company_name = !empty($gen_settings['company_name']) ? $gen_settings['company_name'] : get_bloginfo('name');
?>
<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10pt; color: #333; line-height: 1.4; }
        
        /* Header & Photo Style from Template 1 */
        .header-container { width: 100%; margin-bottom: 30px; border-bottom: 2px solid #0073aa; padding-bottom: 15px; }
        .header-text { float: left; width: 70%; }
        .header-photo { float: right; width: 25%; text-align: right; }
        .header-photo img { width: 120px; height: 120px; border: 1px solid #ccc; object-fit: cover; padding: 3px; }
        
        h1 { color: #0073aa; margin: 0; font-size: 20pt; text-transform: uppercase; }
        h3 { margin: 5px 0 0 0; font-size: 12pt; color: #555; }
        .meta-info { font-size: 9pt; color: #777; margin-top: 5px; }

        /* Section Headers */
        h2 { background-color: #f2f2f2; padding: 8px; font-size: 12pt; border-left: 5px solid #0073aa; margin-top: 25px; margin-bottom: 10px; }

        /* Table Styles from Template 1 */
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; font-size: 10pt; }
        td, th { padding: 6px; border: 1px solid #e1e1e1; vertical-align: top; text-align: left; }
        .label-col { width: 35%; background-color: #fcfcfc; font-weight: bold; color: #444; }
        .value-col { width: 65%; }
        
        /* Repeater Tables */
        .repeater-table th { background-color: #e9e9e9; font-weight: bold; text-align: center; }
        .repeater-table td { text-align: center; }
        .text-left { text-align: left !important; }
        
        .clear { clear: both; }
    </style>
</head>
<body>

    <div class="header-container">
        <div class="header-text">
            <h1>Job Application</h1>
            <h3>Position: <?php echo esc_html($job_title); ?></h3>
            <p class="meta-info">
                Application ID: #<?php echo rrp_get_val($applicant_data, 'id'); ?><br>
                Date: <?php echo date_i18n(get_option('date_format'), strtotime($applicant_data['created_at'])); ?>
            </p>
        </div>
        <div class="header-photo">
            <?php if ( ! empty( $photo_url ) ) : ?>
                <img src="<?php echo esc_url($photo_url); ?>" alt="Applicant Photo">
            <?php else: ?>
                <div style="width: 120px; height: 120px; border: 1px dashed #999; line-height: 120px; text-align: center; color: #999;">No Photo</div>
            <?php endif; ?>
        </div>
        <div class="clear"></div>
    </div>

    <?php 
    // ফিল্ড তালিকা
    $personal_fields = [
        'first_name'    => 'First Name', // Name usually shown in header but kept here if needed in list
        'last_name'     => 'Last Name',
        'father_name'   => "Father's Name",
        'mother_name'   => "Mother's Name",
        'dob'           => 'Date of Birth',
        'birth_reg_no'  => 'Birth Reg. No',
        'gender'        => 'Gender',
        'marital_status'=> 'Marital Status',
        'religion'      => 'Religion',
        'nationality'   => 'Nationality',
        'national_id'   => 'National ID',
        'passport_no'   => 'Passport No',
    ];
    
    // চেক করা হচ্ছে কোন ফিল্ড ভিজিবল আছে কিনা, না থাকলে সেকশন দেখাবে না (অপশনাল)
    // এখানে আমরা সরাসরি টেবিল শুরু করছি
    ?>
    <h2>Personal Information</h2>
    <table>
        <tr>
            <td class="label-col">Full Name:</td>
            <td class="value-col"><?php echo esc_html( $applicant_data['first_name'] . ' ' . $applicant_data['last_name'] ); ?></td>
        </tr>

        <?php foreach($personal_fields as $key => $label): ?>
            <?php if ( in_array($key, ['first_name', 'last_name']) ) continue; // Skip name as shown above ?>
            
            <?php if ( $is_visible($key) && !empty($applicant_data[$key]) ): ?>
            <tr>
                <td class="label-col"><?php echo esc_html($label); ?>:</td>
                <td class="value-col"><?php echo rrp_get_val($applicant_data, $key); ?></td>
            </tr>
            <?php endif; ?>
        <?php endforeach; ?>
    </table>


    <h2>Contact Details</h2>
    <table>
        <?php if ( $is_visible('phone') && !empty($applicant_data['primary_mobile']) ): ?>
        <tr>
            <td class="label-col">Mobile Number:</td>
            <td class="value-col"><?php echo rrp_get_val($applicant_data, 'primary_mobile'); ?></td>
        </tr>
        <?php endif; ?>

        <?php if ( $is_visible('email') && !empty($applicant_data['primary_email']) ): ?>
        <tr>
            <td class="label-col">Email Address:</td>
            <td class="value-col"><?php echo rrp_get_val($applicant_data, 'primary_email'); ?></td>
        </tr>
        <?php endif; ?>

        <?php if ( $is_visible('emergency_contact') && !empty($applicant_data['emergency_contact']) ): ?>
        <tr>
            <td class="label-col">Emergency Contact:</td>
            <td class="value-col"><?php echo rrp_get_val($applicant_data, 'emergency_contact'); ?></td>
        </tr>
        <?php endif; ?>

        <?php if ( $is_visible('present_address') && !empty($applicant_data['present_address']) ): ?>
        <tr>
            <td class="label-col">Present Address:</td>
            <td class="value-col"><?php echo nl2br(rrp_get_val($applicant_data, 'present_address')); ?></td>
        </tr>
        <?php endif; ?>

        <?php if ( $is_visible('permanent_address') && !empty($applicant_data['permanent_address']) ): ?>
        <tr>
            <td class="label-col">Permanent Address:</td>
            <td class="value-col"><?php echo nl2br(rrp_get_val($applicant_data, 'permanent_address')); ?></td>
        </tr>
        <?php endif; ?>
    </table>


    <?php if ( $is_visible('desired_position') || $is_visible('expected_salary') || $is_visible('job_type') || $is_visible('notice_period') ): ?>
    <h2>Job Preferences</h2>
    <table>
        <?php if ( $is_visible('desired_position') && !empty($applicant_data['desired_position']) ): ?>
        <tr>
            <td class="label-col">Desired Position:</td>
            <td class="value-col"><?php echo rrp_get_val($applicant_data, 'desired_position'); ?></td>
        </tr>
        <?php endif; ?>

        <?php if ( $is_visible('expected_salary') && !empty($applicant_data['expected_salary']) ): ?>
        <tr>
            <td class="label-col">Expected Salary:</td>
            <td class="value-col"><?php echo rrp_get_val($applicant_data, 'expected_salary'); ?></td>
        </tr>
        <?php endif; ?>

        <?php if ( $is_visible('job_type') && !empty($applicant_data['job_type']) ): ?>
        <tr>
            <td class="label-col">Job Type:</td>
            <td class="value-col"><?php echo rrp_get_val($applicant_data, 'job_type'); ?></td>
        </tr>
        <?php endif; ?>

        <?php if ( $is_visible('notice_period') && !empty($applicant_data['notice_period']) ): ?>
        <tr>
            <td class="label-col">Notice Period:</td>
            <td class="value-col"><?php echo rrp_get_val($applicant_data, 'notice_period'); ?> Days</td>
        </tr>
        <?php endif; ?>
    </table>
    <?php endif; ?>


    <?php if ( $is_visible('academics', 'sections') && !empty($academics) ): ?>
    <h2>Educational Qualification</h2>
    <table class="repeater-table">
        <thead>
            <tr>
                <th width="25%">Degree/Exam</th>
                <th width="35%">Institute</th>
                <th width="20%">Result/GPA</th>
                <th width="20%">Passing Year</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($academics as $row): ?>
            <tr>
                <td class="text-left"><?php echo esc_html($row['exam_title']); ?></td>
                <td class="text-left"><?php echo esc_html($row['institute_name']); ?></td>
                <td><?php echo esc_html($row['result']); ?></td>
                <td><?php echo esc_html($row['passing_year']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>


    <?php if ( $is_visible('employment', 'sections') && !empty($employment) ): ?>
    <h2>Employment History</h2>
    <table class="repeater-table">
        <thead>
            <tr>
                <th width="30%">Company</th>
                <th width="25%">Designation</th>
                <th width="25%">Duration</th>
                <th width="20%">Responsibilities</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($employment as $row): ?>
            <tr>
                <td class="text-left"><?php echo esc_html($row['company_name']); ?></td>
                <td class="text-left"><?php echo esc_html($row['designation']); ?></td>
                <td>
                    <?php echo esc_html($row['from_date']); ?> to 
                    <?php echo !empty($row['to_date']) ? esc_html($row['to_date']) : 'Present'; ?>
                </td>
                <td class="text-left"><?php echo wp_strip_all_tags($row['responsibilities']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>


    <?php if ( $is_visible('training', 'sections') && !empty($training) ): ?>
    <h2>Training</h2>
    <table class="repeater-table">
        <thead>
            <tr>
                <th width="35%">Training Title</th>
                <th width="35%">Institute</th>
                <th width="15%">Duration</th>
                <th width="15%">Year</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($training as $row): ?>
            <tr>
                <td class="text-left"><?php echo esc_html($row['training_title']); ?></td>
                <td class="text-left"><?php echo esc_html($row['institute']); ?></td>
                <td><?php echo esc_html($row['duration']); ?></td>
                <td><?php echo esc_html($row['training_year']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>


    <?php if ( 
        ($is_visible('computer_skills') && !empty($applicant_data['computer_skills'])) || 
        ($is_visible('language_skills') && !empty($applicant_data['language_skills'])) ||
        ($is_visible('career_objective') && !empty($applicant_data['career_objective'])) ||
        ($is_visible('why_interested') && !empty($applicant_data['why_interested']))
    ): ?>
    <h2>Skills & Additional Info</h2>
    <table>
        <?php if ( $is_visible('computer_skills') && !empty($applicant_data['computer_skills']) ): ?>
        <tr>
            <td class="label-col">Computer Skills:</td>
            <td class="value-col"><?php echo nl2br(rrp_get_val($applicant_data, 'computer_skills')); ?></td>
        </tr>
        <?php endif; ?>

        <?php if ( $is_visible('language_skills') && !empty($applicant_data['language_skills']) ): ?>
        <tr>
            <td class="label-col">Language Skills:</td>
            <td class="value-col"><?php echo nl2br(rrp_get_val($applicant_data, 'language_skills')); ?></td>
        </tr>
        <?php endif; ?>

        <?php if ( $is_visible('career_objective') && !empty($applicant_data['career_objective']) ): ?>
        <tr>
            <td class="label-col">Career Objective:</td>
            <td class="value-col"><?php echo nl2br(rrp_get_val($applicant_data, 'career_objective')); ?></td>
        </tr>
        <?php endif; ?>

        <?php if ( $is_visible('why_interested') && !empty($applicant_data['why_interested']) ): ?>
        <tr>
            <td class="label-col">Why Interested:</td>
            <td class="value-col"><?php echo nl2br(rrp_get_val($applicant_data, 'why_interested')); ?></td>
        </tr>
        <?php endif; ?>
    </table>
    <?php endif; ?>


    <?php if ( $is_visible('certifications', 'sections') && !empty($certifications) ): ?>
    <h2>Certifications & Licenses</h2>
    <table class="repeater-table">
        <thead>
            <tr>
                <th width="40%">Title</th>
                <th width="40%">Institute</th>
                <th width="20%">Duration/Expiry</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($certifications as $row): ?>
            <tr>
                <td class="text-left"><?php echo esc_html($row['certification_title']); ?></td>
                <td class="text-left"><?php echo esc_html($row['institute']); ?></td>
                <td><?php echo esc_html($row['duration']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>


    <?php if ( $is_visible('references', 'sections') && !empty($references) ): ?>
    <h2>References</h2>
    <table class="repeater-table">
        <thead>
            <tr>
                <th width="25%">Name</th>
                <th width="30%">Organization</th>
                <th width="20%">Phone</th>
                <th width="25%">Email</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($references as $row): ?>
            <tr>
                <td class="text-left"><?php echo esc_html($row['reference_name']); ?></td>
                <td class="text-left"><?php echo esc_html($row['organization']); ?></td>
                <td><?php echo esc_html($row['phone']); ?></td>
                <td><?php echo esc_html($row['email']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>


    <div style="margin-top: 50px; text-align: center; border-top: 1px solid #ccc; padding-top: 10px; font-size: 8pt; color: #888;">
        <p>Generated by <?php echo esc_html($company_name); ?></p>
    </div>

</body>
</html>