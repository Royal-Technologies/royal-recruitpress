<?php
/**
 * Template Name: Application Template 3 (Modern - Full/No Condition)
 */
if ( ! defined( 'ABSPATH' ) ) exit;

// ১. হেল্পার: ডেটা গেটার (নিরাপদ)
function rrp_get_val($data, $key) {
    return isset($data[$key]) ? esc_html($data[$key]) : '';
}

// ২. ডেটাবেস থেকে রিপিটার ডেটা আনা
global $wpdb;
$academics      = $wpdb->get_results( $wpdb->prepare("SELECT * FROM {$wpdb->prefix}royalrecruitpress_academics WHERE applicant_id = %d", $applicant_id), ARRAY_A );
$employment     = $wpdb->get_results( $wpdb->prepare("SELECT * FROM {$wpdb->prefix}royalrecruitpress_employment WHERE applicant_id = %d", $applicant_id), ARRAY_A );
$training       = $wpdb->get_results( $wpdb->prepare("SELECT * FROM {$wpdb->prefix}royalrecruitpress_training WHERE applicant_id = %d", $applicant_id), ARRAY_A );
$certifications = $wpdb->get_results( $wpdb->prepare("SELECT * FROM {$wpdb->prefix}royalrecruitpress_certifications WHERE applicant_id = %d", $applicant_id), ARRAY_A );
$references     = $wpdb->get_results( $wpdb->prepare("SELECT * FROM {$wpdb->prefix}royalrecruitpress_references WHERE applicant_id = %d", $applicant_id), ARRAY_A );

// ৩. জব টাইটেল
$job_title = 'General Application';
if ( !empty($applicant_data['job_id']) ) {
    $job_post = get_post( $applicant_data['job_id'] );
    if ( $job_post ) $job_title = $job_post->post_title;
}

// ৪. কোম্পানি নাম
$gen_settings = get_option( 'royalrecruitpress_settings', [] );
$company_name = !empty($gen_settings['company_name']) ? $gen_settings['company_name'] : get_bloginfo('name');
?>
<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 9pt; color: #333; line-height: 1.4; }
        
        /* Modern Layout: Sidebar 30% */
        .sidebar { width: 30%; background-color: #f4f6f7; float: left; padding: 15px; min-height: 900px; }
        .main-content { width: 60%; float: right; padding: 15px; }
        
        .profile-photo { text-align: center; margin-bottom: 20px; }
        .profile-photo img { width: 120px; height: 120px; border-radius: 50%; border: 4px solid #fff; object-fit: cover; }
        
        .sidebar-title { font-size: 14pt; font-weight: bold; color: #2c3e50; margin-bottom: 5px; text-transform: uppercase; text-align: center; }
        .sidebar-subtitle { font-size: 10pt; color: #7f8c8d; text-align: center; margin-bottom: 20px; border-bottom: 1px solid #ddd; padding-bottom: 10px; }
        
        .contact-info { margin-bottom: 20px; }
        .contact-item { margin-bottom: 8px; word-wrap: break-word; }
        .contact-label { font-weight: bold; display: block; color: #2980b9; font-size: 8pt; }
        
        .section { margin-bottom: 25px; }
        .section-title { font-size: 12pt; font-weight: bold; color: #2c3e50; border-bottom: 2px solid #2c3e50; padding-bottom: 5px; margin-bottom: 10px; text-transform: uppercase; }
        
        .info-table { width: 100%; border-collapse: collapse; }
        .info-table td { padding: 4px 0; vertical-align: top; border-bottom: 1px solid #eee; }
        .info-label { width: 35%; font-weight: bold; color: #555; }
        .info-value { width: 65%; }

        .item-block { margin-bottom: 12px; padding-bottom: 8px; border-bottom: 1px dashed #eee; }
        .item-block:last-child { border-bottom: none; }
        .item-header { font-weight: bold; font-size: 10pt; color: #34495e; }
        .item-sub { font-style: italic; color: #7f8c8d; font-size: 8pt; margin-bottom: 3px; }
        
        .clear { clear: both; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="profile-photo">
            <?php if ( ! empty( $photo_url ) ) : ?>
                <img src="<?php echo esc_url($photo_url); ?>">
            <?php else: ?>
                <div style="width:120px; height:120px; background:#ddd; border-radius:50%; margin:0 auto; line-height:120px; color:#777;">No Photo</div>
            <?php endif; ?>
        </div>

        <div class="sidebar-title">
            <?php echo esc_html( $applicant_data['first_name'] . ' ' . $applicant_data['last_name'] ); ?>
        </div>
        <div class="sidebar-subtitle">
            <?php echo esc_html($job_title); ?><br>
            <span style="font-size:8pt;">ID: #<?php echo rrp_get_val($applicant_data, 'id'); ?></span>
        </div>

        <div class="contact-info">
            <div class="contact-item">
                <span class="contact-label">Phone</span>
                <?php echo rrp_get_val($applicant_data, 'primary_mobile'); ?>
            </div>
            
            <div class="contact-item">
                <span class="contact-label">Email</span>
                <?php echo rrp_get_val($applicant_data, 'primary_email'); ?>
            </div>
            
            <div class="contact-item">
                <span class="contact-label">Present Address</span>
                <?php echo nl2br(rrp_get_val($applicant_data, 'present_address')); ?>
            </div>
            
            <div class="contact-item">
                <span class="contact-label">Permanent Address</span>
                <?php echo nl2br(rrp_get_val($applicant_data, 'permanent_address')); ?>
            </div>
            
            <div class="contact-item">
                <span class="contact-label">Emergency Contact</span>
                <?php echo rrp_get_val($applicant_data, 'emergency_contact'); ?>
            </div>
        </div>

        <div class="section">
            <div class="section-title" style="font-size: 10pt; border-color: #ddd;">Personal Details</div>
            <table class="info-table" style="font-size: 8pt;">
                <?php 
                // All fields will be shown even if empty
                $personal_fields = [
                    'father_name'   => "Father's Name",
                    'mother_name'   => "Mother's Name",
                    'dob'           => 'Date of Birth',
                    'gender'        => 'Gender',
                    'marital_status'=> 'Marital Status',
                    'nationality'   => 'Nationality',
                    'religion'      => 'Religion',
                    'national_id'   => 'National ID',
                    'passport_no'   => 'Passport No',
                    'birth_reg_no'  => 'Birth Reg. No'
                ];
                
                foreach($personal_fields as $key => $label): ?>
                    <tr>
                        <td style="color:#555;"><?php echo esc_html($label); ?>:</td>
                        <td style="text-align:right; font-weight:bold;"><?php echo rrp_get_val($applicant_data, $key); ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>

    <div class="main-content">

        <div class="section">
            <div class="section-title">Career Objective</div>
            <p><?php echo nl2br(rrp_get_val($applicant_data, 'career_objective')); ?></p>
        </div>
        
        <div class="section">
            <div class="section-title">Why Interested</div>
            <p><?php echo nl2br(rrp_get_val($applicant_data, 'why_interested')); ?></p>
        </div>

        <div class="section">
            <div class="section-title">Employment History</div>
            <?php if(!empty($employment)): ?>
                <?php foreach($employment as $row): ?>
                <div class="item-block">
                    <div class="item-header"><?php echo esc_html($row['designation']); ?></div>
                    <div class="item-sub"><?php echo esc_html($row['company_name']); ?> | <?php echo esc_html($row['from_date']); ?> to <?php echo !empty($row['to_date']) ? esc_html($row['to_date']) : 'Present'; ?></div>
                    <?php if(!empty($row['responsibilities'])): ?>
                        <div style="font-size: 9pt; margin-top: 3px;"><?php echo nl2br(esc_html($row['responsibilities'])); ?></div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="color:#888; font-style:italic;">No employment record</p>
            <?php endif; ?>
        </div>

        <div class="section">
            <div class="section-title">Education</div>
            <?php if(!empty($academics)): ?>
                <?php foreach($academics as $row): ?>
                <div class="item-block">
                    <div class="item-header"><?php echo esc_html($row['exam_title']); ?> <?php echo !empty($row['result']) ? '(GPA: '.esc_html($row['result']).')' : ''; ?></div>
                    <div class="item-sub"><?php echo esc_html($row['institute_name']); ?> | Year: <?php echo esc_html($row['passing_year']); ?></div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="color:#888; font-style:italic;">No academic record</p>
            <?php endif; ?>
        </div>

        <div class="section">
            <div class="section-title">Training</div>
            <?php if(!empty($training)): ?>
                <?php foreach($training as $row): ?>
                <div class="item-block">
                    <div class="item-header"><?php echo esc_html($row['training_title']); ?></div>
                    <div class="item-sub"><?php echo esc_html($row['institute']); ?> | Duration: <?php echo esc_html($row['duration']); ?> | Year: <?php echo esc_html($row['training_year']); ?></div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="color:#888; font-style:italic;">No training record</p>
            <?php endif; ?>
        </div>
        
        <div class="section">
            <div class="section-title">Certifications</div>
            <?php if(!empty($certifications)): ?>
                <?php foreach($certifications as $row): ?>
                <div class="item-block">
                    <div class="item-header"><?php echo esc_html($row['certification_title']); ?></div>
                    <div class="item-sub"><?php echo esc_html($row['institute']); ?> | Duration: <?php echo esc_html($row['duration']); ?></div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="color:#888; font-style:italic;">No certification record</p>
            <?php endif; ?>
        </div>

        <div class="section">
            <div class="section-title">Skills</div>
            <table class="info-table">
                <tr>
                    <td class="info-label">Computer:</td>
                    <td class="info-value"><?php echo nl2br(rrp_get_val($applicant_data, 'computer_skills')); ?></td>
                </tr>
                <tr>
                    <td class="info-label">Language:</td>
                    <td class="info-value"><?php echo nl2br(rrp_get_val($applicant_data, 'language_skills')); ?></td>
                </tr>
            </table>
        </div>

        <div class="section">
            <div class="section-title">Job Preferences</div>
            <table class="info-table">
                <tr><td class="info-label">Desired Position:</td><td><?php echo rrp_get_val($applicant_data, 'desired_position'); ?></td></tr>
                <tr><td class="info-label">Expected Salary:</td><td><?php echo rrp_get_val($applicant_data, 'expected_salary'); ?></td></tr>
                <tr><td class="info-label">Job Type:</td><td><?php echo rrp_get_val($applicant_data, 'job_type'); ?></td></tr>
                <tr><td class="info-label">Notice Period:</td><td><?php echo rrp_get_val($applicant_data, 'notice_period'); ?> Days</td></tr>
            </table>
        </div>

        <div class="section">
            <div class="section-title">References</div>
            <?php if(!empty($references)): ?>
                <?php foreach($references as $row): ?>
                <div class="item-block">
                    <div class="item-header"><?php echo esc_html($row['reference_name']); ?></div>
                    <div class="item-sub"><?php echo esc_html($row['organization']); ?> | <?php echo esc_html($row['phone']); ?> | <?php echo esc_html($row['email']); ?></div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="color:#888; font-style:italic;">No references</p>
            <?php endif; ?>
        </div>

    </div>
    <div class="clear"></div>

    <div style="margin-top: 40px; text-align: center; font-size: 8pt; color: #aaa; border-top: 1px solid #eee; padding-top: 10px;">
        Generated by <?php echo esc_html($company_name); ?>
    </div>

</body>
</html>