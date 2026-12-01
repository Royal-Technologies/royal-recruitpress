<?php
namespace RoyalRecruitPress;

use Dompdf\Dompdf;

/**
 * Handles PDF generation for applications.
 */
class RRP_PDF_Generator {

    public function generate_application_pdf( $applicant_id, $applicant_data, $photo_url ) {
        
        // ১. সেটিংস থেকে সিলেক্ট করা টেমপ্লেট বের করা
        $settings = get_option( 'royalrecruitpress_settings', [] );
        $template_name = isset($settings['application_template']) && !empty($settings['application_template']) 
            ? $settings['application_template'] 
            : 'application_template1';

        // ২. টেমপ্লেট ফাইলের পাথ তৈরি করা
        $template_path = RRP_PLUGIN_DIR . 'templates/' . $template_name . '.php';

        // ৩. টেমপ্লেট লোড করে HTML আউটপুট বাফারে নেওয়া
        if ( file_exists( $template_path ) ) {
            ob_start();
            // টেমপ্লেট ফাইলে এই ভ্যারিয়েবলগুলো সরাসরি পাওয়া যাবে
            include $template_path;
            $html_content = ob_get_clean();
        } else {
            // ফলব্যাক যদি ফাইল না থাকে
            $html_content = '<h1>Template file not found: ' . esc_html($template_name) . '</h1>';
        }

        // ৪. Dompdf দিয়ে PDF জেনারেট করা
        $dompdf = new Dompdf();
        
        $options = $dompdf->getOptions();
        $options->setIsRemoteEnabled(true); // ইমেজের জন্য জরুরি
        $dompdf->setOptions($options);
        
        $dompdf->loadHtml($html_content);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        
        return $dompdf->output(); 
    }
}