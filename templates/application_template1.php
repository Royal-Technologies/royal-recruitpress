<?php
/**
 * Template Name: Application Template 1 (Classic - Full)
 */
if ( ! defined( 'ABSPATH' ) ) exit;

// ডেটাবেস থেকে রিপিটার ডেটাগুলো আনা
global $wpdb;
$academics      = $wpdb->get_results( $wpdb->prepare("SELECT * FROM {$wpdb->prefix}royalrecruitpress_academics WHERE applicant_id = %d", $applicant_id), ARRAY_A );
$employment     = $wpdb->get_results( $wpdb->prepare("SELECT * FROM {$wpdb->prefix}royalrecruitpress_employment WHERE applicant_id = %d", $applicant_id), ARRAY_A );
$training       = $wpdb->get_results( $wpdb->prepare("SELECT * FROM {$wpdb->prefix}royalrecruitpress_training WHERE applicant_id = %d", $applicant_id), ARRAY_A );
$certifications = $wpdb->get_results( $wpdb->prepare("SELECT * FROM {$wpdb->prefix}royalrecruitpress_certifications WHERE applicant_id = %d", $applicant_id), ARRAY_A );
$references     = $wpdb->get_results( $wpdb->prepare("SELECT * FROM {$wpdb->prefix}royalrecruitpress_references WHERE applicant_id = %d", $applicant_id), ARRAY_A );

// জব টাইটেল বের করা
$job_title = 'General Application';
if ( !empty($applicant_data['job_id']) ) {
    $job_post = get_post( $applicant_data['job_id'] );
    if ( $job_post ) {
        $job_title = $job_post->post_title;
    }
}

// কোম্পানি নাম বের করা (সেটিংস থেকে)
$settings = get_option( 'royalrecruitpress_settings', [] );
$company_name = !empty($settings['company_name']) ? $settings['company_name'] : get_bloginfo('name');

// হেল্পার ফাংশন
function rrp_get_val($data, $key) {
    return isset($data[$key]) ? esc_html($data[$key]) : '';
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10pt; color: #333; line-height: 1.4; }
        
        /* Header & Photo */
        .header-container { width: 100%; margin-bottom: 30px; border-bottom: 2px solid #0073aa; padding-bottom: 15px; }
        .header-text { float: left; width: 70%; }
        .header-photo { float: right; width: 25%; text-align: right; }
        .header-photo img { width: 120px; height: 120px; border: 1px solid #ccc; object-fit: cover; padding: 3px; }
        
        h1 { color: #0073aa; margin: 0; font-size: 20pt; text-transform: uppercase; }
        h3 { margin: 5px 0 0 0; font-size: 12pt; color: #555; }
        .meta-info { font-size: 9pt; color: #777; margin-top: 5px; }

        /* Section Headers */
        h2 { background-color: #f2f2f2; padding: 8px; font-size: 12pt; border-left: 5px solid #0073aa; margin-top: 25px; margin-bottom: 10px; }

        /* Tables */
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

    <h2>Personal Information</h2>
    <table>
        <tr>
            <td class="label-col">Full Name:</td>
            <td class="value-col"><?php echo esc_html( $applicant_data['first_name'] . ' ' . $applicant_data['last_name'] ); ?></td>
        </tr>
        <tr>
            <td class="label-col">Father's Name:</td>
            <td class="value-col"><?php echo rrp_get_val($applicant_data, 'father_name'); ?></td>
        </tr>
        <tr>
            <td class="label-col">Mother's Name:</td>
            <td class="value-col"><?php echo rrp_get_val($applicant_data, 'mother_name'); ?></td>
        </tr>
        <tr>
            <td class="label-col">Date of Birth:</td>
            <td class="value-col"><?php echo rrp_get_val($applicant_data, 'date_of_birth'); ?></td>
        </tr>
        <tr>
            <td class="label-col">Birth Registration No:</td>
            <td class="value-col"><?php echo rrp_get_val($applicant_data, 'birth_reg_no'); ?></td>
        </tr>
        <tr>
            <td class="label-col">Gender:</td>
            <td class="value-col"><?php echo rrp_get_val($applicant_data, 'gender'); ?></td>
        </tr>
        <tr>
            <td class="label-col">Marital Status:</td>
            <td class="value-col"><?php echo rrp_get_val($applicant_data, 'marital_status'); ?></td>
        </tr>
        <tr>
            <td class="label-col">Religion:</td>
            <td class="value-col"><?php echo rrp_get_val($applicant_data, 'religion'); ?></td>
        </tr>
        <tr>
            <td class="label-col">Nationality:</td>
            <td class="value-col"><?php echo rrp_get_val($applicant_data, 'nationality'); ?></td>
        </tr>
        <tr>
            <td class="label-col">National ID (NID):</td>
            <td class="value-col"><?php echo rrp_get_val($applicant_data, 'national_id'); ?></td>
        </tr>
        <tr>
            <td class="label-col">Passport No:</td>
            <td class="value-col"><?php echo rrp_get_val($applicant_data, 'passport_no'); ?></td>
        </tr>
    </table>

    <h2>Contact Details</h2>
    <table>
        <tr>
            <td class="label-col">Mobile Number:</td>
            <td class="value-col"><?php echo rrp_get_val($applicant_data, 'primary_mobile'); ?></td>
        </tr>
        <tr>
            <td class="label-col">Email Address:</td>
            <td class="value-col"><?php echo rrp_get_val($applicant_data, 'primary_email'); ?></td>
        </tr>
        <tr>
            <td class="label-col">Emergency Contact:</td>
            <td class="value-col"><?php echo rrp_get_val($applicant_data, 'emergency_contact'); ?></td>
        </tr>
        <tr>
            <td class="label-col">Present Address:</td>
            <td class="value-col"><?php echo nl2br(rrp_get_val($applicant_data, 'present_address')); ?></td>
        </tr>
        <tr>
            <td class="label-col">Permanent Address:</td>
            <td class="value-col"><?php echo nl2br(rrp_get_val($applicant_data, 'permanent_address')); ?></td>
        </tr>
    </table>

    <h2>Job Preferences</h2>
    <table>
        <tr>
            <td class="label-col">Desired Position:</td>
            <td class="value-col"><?php echo rrp_get_val($applicant_data, 'desired_position'); ?></td>
        </tr>
        <tr>
            <td class="label-col">Expected Salary:</td>
            <td class="value-col"><?php echo rrp_get_val($applicant_data, 'expected_salary'); ?></td>
        </tr>
        <tr>
            <td class="label-col">Job Type:</td>
            <td class="value-col"><?php echo rrp_get_val($applicant_data, 'job_type'); ?></td>
        </tr>
        <tr>
            <td class="label-col">Notice Period:</td>
            <td class="value-col"><?php echo rrp_get_val($applicant_data, 'notice_period'); ?> Days</td>
        </tr>
    </table>

    <h2>Educational Qualification</h2>
    <?php if( $academics ): ?>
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
    <?php else: ?>
        <p>No educational records found.</p>
    <?php endif; ?>

    <h2>Employment History</h2>
    <?php if( $employment ): ?>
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
    <?php else: ?>
        <p>No employment history found.</p>
    <?php endif; ?>

    <h2>Training</h2>
    <?php if( $training ): ?>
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
    <?php else: ?>
        <p>No training records found.</p>
    <?php endif; ?>

    <h2>Skills & Additional Info</h2>
    <table>
        <tr>
            <td class="label-col">Computer Skills:</td>
            <td class="value-col"><?php echo nl2br(rrp_get_val($applicant_data, 'computer_skills')); ?></td>
        </tr>
        <tr>
            <td class="label-col">Language Skills:</td>
            <td class="value-col"><?php echo nl2br(rrp_get_val($applicant_data, 'language_skills')); ?></td>
        </tr>
        <tr>
            <td class="label-col">Career Objective:</td>
            <td class="value-col"><?php echo nl2br(rrp_get_val($applicant_data, 'career_objective')); ?></td>
        </tr>
        <tr>
            <td class="label-col">Why Interested:</td>
            <td class="value-col"><?php echo nl2br(rrp_get_val($applicant_data, 'why_interested')); ?></td>
        </tr>
    </table>

    <?php if( $certifications ): ?>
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

    <h2>References</h2>
    <?php if( $references ): ?>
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
    <?php else: ?>
        <p>No references provided.</p>
    <?php endif; ?>

    <div style="margin-top: 50px; text-align: center; border-top: 1px solid #ccc; padding-top: 10px; font-size: 8pt; color: #888;">
        <p>Generated by <?php echo esc_html($company_name); ?></p>
    </div>

</body>
</html>