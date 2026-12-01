<?php
namespace RoyalRecruitPress\Public;

use RoyalRecruitPress\RRP_PDF_Generator;

/**
 * The public-facing functionality of the plugin.
 */
class RRP_Public {
    
    private $plugin_name;
    private $version;

    public function __construct( $plugin_name, $version ) {
        $this->plugin_name = $plugin_name;
        $this->version = $version;
    }

    public function register_shortcodes() {
        add_shortcode( 'rrp_application_form', array( $this, 'rrp_application_form' ) );
    }

    public function enqueue_scripts() {
        wp_enqueue_style( 'rrp-sweetalert2', RRP_PLUGIN_URL . 'lib/sweetalert2/sweetalert2.min.css', array(), $this->version, 'all' );
        wp_enqueue_style( $this->plugin_name . '-public-form-style', RRP_PLUGIN_URL . 'public/assets/css/public-form.css', array(), $this->version, 'all' ); 

        wp_enqueue_script( 'rrp-sweetalert2', RRP_PLUGIN_URL . 'lib/sweetalert2/sweetalert2.all.min.js', array( 'jquery' ), $this->version, true );
        
        wp_enqueue_script( $this->plugin_name . '-public-form', RRP_PLUGIN_URL . 'public/assets/js/public-form.js', array( 'jquery', 'rrp-sweetalert2' ), $this->version, true );

        wp_localize_script( $this->plugin_name . '-public-form', 'rrp_public_ajax', array(
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'rrp_application_nonce' ),
            'action'   => 'rrp_submit_application',
            'strings'  => array(
                'error_generic' => esc_html__( 'An unexpected error occurred. Please try again.', 'royal-recruitpress' ),
                'error_file_size' => esc_html__( 'One or more files exceed the maximum allowed size.', 'royal-recruitpress' ),
            )
        ));
    }

    public function rrp_application_form( $atts ) {
        $this->enqueue_scripts();
        ob_start();
        require RRP_PLUGIN_DIR . 'public/views/rrp-application-form.php'; 
        return ob_get_clean();
    }

    public function submit_application() {
        global $wpdb;
        
        // 1. Security Check
        if ( ! current_user_can('edit_posts') && (! isset( $_POST['_wpnonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['_wpnonce'] ), 'rrp_application_nonce' ) )) {
            wp_send_json_error( array( 'message' => esc_html__( 'Security check failed.', 'royal-recruitpress' ) ) );
        }
        
        // 2. Check Settings & File Limits
        $settings = get_option( 'royalrecruitpress_application_settings', [] );
        $limit_mb = isset($settings['attachment_limit']) ? (int)$settings['attachment_limit'] : 5;
        $max_bytes = $limit_mb * 1024 * 1024;

        if ( ! empty( $_FILES ) ) {
            foreach ( $_FILES as $key => $file ) {
                if ( $file['error'] === UPLOAD_ERR_OK && $file['size'] > $max_bytes ) {
                    wp_send_json_error( array( 
                        'message' => sprintf( __( 'The file "%s" exceeds the %dMB limit.', 'royal-recruitpress' ), $file['name'], $limit_mb ) 
                    ) );
                }
            }
        }

        // 3. Data Collection
        $form_data = $_POST;
        $primary_email = sanitize_email( $form_data['email'] ?? '' );
        $first_name = sanitize_text_field( $form_data['first_name'] ?? '' );
        $last_name = sanitize_text_field( $form_data['last_name'] ?? '' );
        $primary_mobile = sanitize_text_field( $form_data['phone'] ?? '' );
        $job_id = intval( $form_data['job_id'] ?? 0 );
        $current_datetime = current_time( 'mysql' );
        
        if ( ! is_email( $primary_email ) || empty($first_name) || empty($primary_mobile) ) {
            wp_send_json_error( array( 'message' => esc_html__( 'Mandatory fields (Name, Email, Phone) are missing or invalid.', 'royal-recruitpress' ) ) );
        }

        // 4. Photo Upload
        $uploaded_photo_url = '';
        if ( ! empty( $_FILES['photo_upload']['name'] ) ) {
            $uploaded_photo_url = $this->handle_photo_upload( $_FILES['photo_upload'], $primary_mobile, $first_name, $last_name );
        }
        
        // 5. Other Attachments
        $other_attachments = [];
        $attachment_keys = ['cv_upload', 'other_attachments'];
        
        require_once( ABSPATH . 'wp-admin/includes/image.php' );
        require_once( ABSPATH . 'wp-admin/includes/file.php' );
        require_once( ABSPATH . 'wp-admin/includes/media.php' );

        foreach ($attachment_keys as $att_key) {
            if (!empty($_FILES[$att_key]['name'])) {
                $att_id = media_handle_upload($att_key, 0, [], ['test_form' => false]);
                if (!is_wp_error($att_id)) {
                    $other_attachments[$att_key] = wp_get_attachment_url($att_id);
                }
            }
        }

        // 6. Save Applicant Data (সরাসরি টেবিলে)
        $applicants_table = $wpdb->prefix . 'royalrecruitpress_applicants';
        $applicant_data = [
            'job_id' => $job_id,
            'first_name' => $first_name,
            'last_name' => $last_name,
            'primary_mobile' => $primary_mobile,
            'primary_email' => $primary_email,
            'date_of_birth' => sanitize_text_field($form_data['dob'] ?? ''),
            'marital_status' => sanitize_text_field($form_data['marital_status'] ?? ''),
            'gender' => sanitize_text_field($form_data['gender'] ?? ''),
            'nationality' => sanitize_text_field($form_data['nationality'] ?? ''),
            // --- FIX: এখানে ফটো এবং ফাইলগুলো যুক্ত করা হয়েছে ---
            'photo' => $uploaded_photo_url, 
            'cv' => $other_attachments['cv_upload'] ?? '',
            'other_attachments' => $other_attachments['other_attachments'] ?? '',
            // ----------------------------------------------------
            'status' => 'Applied',
            'created_at' => $current_datetime,
            'updated_at' => $current_datetime,
        ];
        
        // Insert (Optional: You can pass format array as 2nd arg if needed, but WP handles simple key-values well)
        $wpdb->insert( $applicants_table, $applicant_data ); 
        $applicant_id = $wpdb->insert_id;

        if ( ! $applicant_id ) {
             wp_send_json_error( array( 'message' => esc_html__( 'Database error. Application not saved.', 'royal-recruitpress' ) ) );
        }
        
        // 7. Save Child Data
        $this->save_repeatable_data($applicant_id, $form_data, 'academics');
        $this->save_repeatable_data($applicant_id, $form_data, 'employment');
        $this->save_repeatable_data($applicant_id, $form_data, 'training');
        $this->save_repeatable_data($applicant_id, $form_data, 'certifications');
        $this->save_repeatable_data($applicant_id, $form_data, 'references');

        // 8. PDF Generation
        $pdf_content = '';
        $pdf_filename = '';
        
        if ( class_exists('Dompdf\Dompdf') ) {
            try {
                $pdf_generator = new RRP_PDF_Generator();
                // PDF জেনারেটরকে ফটো ইউআরএল পাঠানো হচ্ছে
                $pdf_content = $pdf_generator->generate_application_pdf( $applicant_id, $applicant_data, $uploaded_photo_url );
                $pdf_filename = sanitize_title("Application-{$first_name}-{$last_name}-{$applicant_id}") . '.pdf';
            } catch (\Exception $e) {
                error_log('RRP PDF Error: ' . $e->getMessage());
            }
        }

        // 9. Email Sending
        $recipient_email = sanitize_email($settings['email_recipient'] ?? get_option('admin_email'));
        $this->send_notification_emails(
            $recipient_email, 
            $primary_email, 
            $first_name, 
            $last_name, 
            $pdf_content, 
            $pdf_filename
        );

        // 10. Success Response
        $redirect_url = esc_url($settings['redirect_url'] ?? home_url('/'));
        wp_send_json_success( array(
            'message' => esc_html__( 'Application submitted successfully!', 'royal-recruitpress' ),
            'redirect_url' => $redirect_url,
        ) );
    }

    private function handle_photo_upload( $file_data, $mobile, $first_name, $last_name ) {
        require_once( ABSPATH . 'wp-admin/includes/image.php' );
        require_once( ABSPATH . 'wp-admin/includes/file.php' );
        require_once( ABSPATH . 'wp-admin/includes/media.php' );
        
        $timestamp = current_time( 'YmdHis' );
        $extension = pathinfo($file_data['name'], PATHINFO_EXTENSION);
        $new_filename = sanitize_title_with_dashes("{$mobile}-{$first_name}-{$last_name}-{$timestamp}") . '.' . $extension;
        
        $upload_file_key = 'rrp_photo_upload_temp'; 
        $_FILES[$upload_file_key] = $file_data;
        $_FILES[$upload_file_key]['name'] = $new_filename;

        $attachment_id = media_handle_upload( $upload_file_key, 0, [], [ 'test_form' => false ] );
        unset($_FILES[$upload_file_key]);
        
        if ( is_wp_error( $attachment_id ) ) return null;

        $file_path = get_attached_file( $attachment_id );
        if ( $file_path && file_exists($file_path) ) {
            $editor = wp_get_image_editor( $file_path );
            if ( ! is_wp_error( $editor ) ) {
                $editor->resize( 200, 200, true ); 
                $editor->save( $file_path );
                $attachment_meta = wp_generate_attachment_metadata( $attachment_id, $file_path );
                wp_update_attachment_metadata( $attachment_id, $attachment_meta );
            }
        }
        
        return wp_get_attachment_url( $attachment_id );
    }

    private function send_notification_emails( $recipient, $applicant_email, $first_name, $last_name, $pdf_content, $pdf_filename ) {
        // --- 1. Admin Email (with PDF) ---
        $attachments = array();
        $temp_pdf_path = '';

        if ( ! empty($pdf_content) && function_exists('file_put_contents') ) {
            $temp_dir = trailingslashit( get_temp_dir() );
            $temp_pdf_path = $temp_dir . $pdf_filename;
            file_put_contents( $temp_pdf_path, $pdf_content );
            $attachments[] = $temp_pdf_path;
        }

        $headers_admin = array('Content-Type: text/html; charset=UTF-8');
        $subject_admin = sprintf( __( 'New Job Application from %s %s', 'royal-recruitpress' ), $first_name, $last_name );
        $body_admin = '<p>' . sprintf( __( 'A new job application has been submitted by %s %s. The PDF is attached.', 'royal-recruitpress' ), $first_name, $last_name ) . '</p>';
        
        wp_mail( $recipient, $subject_admin, $body_admin, $headers_admin, $attachments );
        
        if ( ! empty($temp_pdf_path) && file_exists( $temp_pdf_path ) ) {
            unlink( $temp_pdf_path );
        }

        // --- 2. Applicant Email (Template Fix + Website Link) ---
        $general_settings = get_option( 'royalrecruitpress_settings', [] );
        $default_template = "Hi {{FULLNAME}},\n\nThanks for applying. Your job application has been received successfully.\n\n{COMPANYNAME}\nAdministration";
        $mail_body_template = isset($general_settings['applicant_mail_template']) && !empty($general_settings['applicant_mail_template']) 
            ? $general_settings['applicant_mail_template'] 
            : $default_template;

        $fullname = trim($first_name . ' ' . $last_name);
        $company_name = !empty($general_settings['company_name']) ? $general_settings['company_name'] : get_bloginfo('name');
        
        // লিঙ্ক তৈরি
        $company_link = sprintf(
            '<a href="%s" target="_blank" style="text-decoration:none; font-weight:bold;">%s</a>',
            esc_url( home_url('/') ),
            esc_html( $company_name )
        );

        $mail_body = str_replace( '{{FULLNAME}}', $fullname, $mail_body_template );
        $mail_body = str_replace( '{COMPANYNAME}', $company_link, $mail_body );
        $mail_body = str_replace( "\\n", "\n", $mail_body );
        $mail_body = wp_kses_post( $mail_body ); 
        $mail_body = nl2br( $mail_body );

        $headers_applicant = array('Content-Type: text/html; charset=UTF-8');
        $subject_applicant = __( 'Application Received', 'royal-recruitpress' );
        
        wp_mail( $applicant_email, $subject_applicant, $mail_body, $headers_applicant, [] );
    }
    
    private function save_repeatable_data($applicant_id, $form_data, $section_key) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'royalrecruitpress_' . $section_key; 
        $current_datetime = current_time( 'mysql' );

        if (!isset($form_data[$section_key]) || !is_array($form_data[$section_key])) return;

        foreach ($form_data[$section_key] as $item) {
            if (empty($item['institute']) && empty($item['company_name']) && empty($item['name']) && empty($item['title'])) continue; 

            $data = ['applicant_id' => $applicant_id, 'created_at' => $current_datetime, 'updated_at' => $current_datetime];
            
            // Insert logic for each section remains the same...
            if ($section_key === 'academics') {
                $data['institute_name'] = sanitize_text_field($item['institute'] ?? '');
                $data['exam_title'] = sanitize_text_field($item['degree'] ?? '');
                $data['result'] = sanitize_text_field($item['result'] ?? '');
                $data['passing_year'] = sanitize_text_field($item['year'] ?? '');
            } elseif ($section_key === 'employment') {
                $data['company_name'] = sanitize_text_field($item['company_name'] ?? '');
                $data['designation'] = sanitize_text_field($item['designation'] ?? '');
                $data['from_date'] = sanitize_text_field($item['from_date'] ?? '');
                $data['to_date'] = sanitize_text_field($item['to_date'] ?? '');
                $data['responsibilities'] = wp_kses_post($item['responsibilities'] ?? '');
            } elseif ($section_key === 'training') {
                $data['training_title'] = sanitize_text_field($item['title'] ?? '');
                $data['institute'] = sanitize_text_field($item['institute'] ?? '');
                $data['duration'] = sanitize_text_field($item['duration'] ?? '');
                $data['training_year'] = sanitize_text_field($item['year'] ?? '');
            } elseif ($section_key === 'certifications') {
                $data['certification_title'] = sanitize_text_field($item['title'] ?? '');
                $data['institute'] = sanitize_text_field($item['institute'] ?? '');
                $data['duration'] = sanitize_text_field($item['duration'] ?? '');
            } elseif ($section_key === 'references') {
                $data['reference_name'] = sanitize_text_field($item['name'] ?? '');
                $data['organization'] = sanitize_text_field($item['organization'] ?? '');
                $data['phone'] = sanitize_text_field($item['phone'] ?? '');
                $data['email'] = sanitize_email($item['email'] ?? '');
            }
            $wpdb->insert( $table_name, $data );
        }
    }
}