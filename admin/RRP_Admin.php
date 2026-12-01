<?php
namespace RoyalRecruitPress\Admin;

if ( ! defined( 'ABSPATH' ) || ! defined( 'RRP_PLUGIN_DIR' ) ) {
    exit;
}

/**
 * The admin-specific functionality of the plugin.
 */
class RRP_Admin {

    private $plugin_name;
    private $version;
    private $loader;

    public function __construct( $plugin_name, $version, $loader_object = null ) {
        $this->plugin_name = $plugin_name;
        $this->version = $version;
        $this->loader = $loader_object; 
        
        // CHECK: If $loader is null, do not call add_action.
        if ( is_null( $this->loader ) ) {
            return;
        }

        // 1. Settings Save Action
        $this->loader->add_action( 'wp_ajax_rrp_save_all_settings', $this, 'rrp_save_all_settings' );
        
        // 2. PDF Generation Action (FIXED: callback method name corrected)
        $this->loader->add_action( 'wp_ajax_rrp_generate_application_pdf', $this, 'rrp_generate_application_pdf' );
        
        // 3. Status Update Action
        $this->loader->add_action( 'wp_ajax_rrp_update_application_status', $this, 'rrp_update_application_status' );
    }
    
    /**
     * Sanitize settings array recursively.
     */
    public function rrp_sanitize_settings_array( $input ) {
        if ( ! is_array( $input ) || empty( $input ) ) {
            return array();
        }

        $new_input = array();

        foreach ( $input as $key => $value ) {
            $sanitized_key = sanitize_key( $key );

            if ( is_array( $value ) ) {
                $new_input[ $sanitized_key ] = $this->rrp_sanitize_settings_array( $value );
            } else {
                if ( in_array( $key, ['email_recipient', 'email', 'primary_email', 'alternate_email'], true ) ) {
                    $new_input[ $sanitized_key ] = sanitize_email( $value );
                } elseif ( strpos($key, '_url') !== false || in_array( $key, ['redirect_url', 'linkedin', 'github', 'personal_website', 'portfolio_link', 'facebook'], true ) ) {
                    $new_input[ $sanitized_key ] = esc_url_raw( $value );
                } elseif ( in_array( $key, ['description', 'objective', 'responsibilities', 'achievement', 'reason_for_leaving', 'notes', 'company_address', 'applicant_mail_template'], true ) ) {
                    $new_input[ $sanitized_key ] = wp_kses_post( $value );
                } else {
                    $new_input[ $sanitized_key ] = sanitize_text_field( $value );
                }
            }
        }

        return $new_input;
    }


    /**
     * Handles the AJAX request to save all settings options.
     */
    public function rrp_save_all_settings() {
        if ( ! current_user_can( 'manage_options' ) || ! isset( $_POST['_wpnonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['_wpnonce'] ), 'rrp_save_settings_nonce' ) ) {
            wp_send_json_error( array( 'message' => esc_html__( 'Security check failed. Please refresh the page.', 'royal-recruitpress' ) ) );
        }

        $settings_data = isset( $_POST['settings_data'] ) ? wp_unslash( $_POST['settings_data'] ) : ''; 
        $output = array();
        parse_str( $settings_data, $output );

        $option_data_found = false; 

        if ( ! empty( $output ) ) {
            
            // --- 1. General & Company Settings ---
            $general_option_name = 'royalrecruitpress_settings';
            $general_post_keys = ['rrp_general_options', 'rrp_company_options', 'royalrecruitpress_settings'];

            $general_data = get_option($general_option_name, []);
            if(!is_array($general_data)) $general_data = [];

            foreach ($general_post_keys as $post_key) {
                if ( isset( $output[$post_key] ) && is_array( $output[$post_key] ) ) {
                    $option_data_found = true;
                    $general_data = array_merge( $general_data, $output[$post_key] );
                }
            }

            if ( $option_data_found ) {
                $sanitized_data = $this->rrp_sanitize_settings_array( $general_data );
                update_option( $general_option_name, $sanitized_data );
            }

            // --- 2. Application and Labels Settings ---
            $single_options_map = [
                'royalrecruitpress_application_settings' => ['royalrecruitpress_application_settings', 'rrp_application_options'],
                'royalrecruitpress_labels_settings'      => ['royalrecruitpress_labels_settings', 'rrp_labels_options'],
            ];
            
            foreach ($single_options_map as $db_option_name => $possible_keys) {
                foreach ($possible_keys as $input_key) {
                    if ( isset( $output[$input_key] ) && is_array( $output[$input_key] ) ) {
                        $option_data_found = true;
                        $sanitized_data = $this->rrp_sanitize_settings_array( $output[$input_key] );
                        update_option( $db_option_name, $sanitized_data );
                        break; 
                    }
                }
            }

            if ( $option_data_found ) {
                wp_send_json_success( array(
                    'message' => esc_html__( 'Settings saved successfully!', 'royal-recruitpress' ),
                ) );
            }
        }

        wp_send_json_error( array(
            'message' => esc_html__( 'No data received or processed.', 'royal-recruitpress' )
        ) );
    }


    /**
     * AJAX Handler: Generate PDF on demand from Admin List.
     */
    public function rrp_generate_application_pdf() {
        check_ajax_referer( 'rrp_pdf_nonce', 'security' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( ['message' => 'Unauthorized'] );
        }

        $applicant_id = intval( $_POST['applicant_id'] );
        if ( ! $applicant_id ) {
            wp_send_json_error( ['message' => 'Invalid ID'] );
        }

        global $wpdb;
        $applicant = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}royalrecruitpress_applicants WHERE id = %d", $applicant_id ), ARRAY_A );

        if ( ! $applicant ) {
            wp_send_json_error( ['message' => 'Applicant not found'] );
        }

        // Fetch photo URL directly from the applicants table.
        $photo_url = isset($applicant['photo']) ? $applicant['photo'] : '';

        if ( class_exists( 'RoyalRecruitPress\RRP_PDF_Generator' ) ) {
            try {
                $pdf_gen = new \RoyalRecruitPress\RRP_PDF_Generator();
                $pdf_content = $pdf_gen->generate_application_pdf( $applicant_id, $applicant, $photo_url );
                
                $upload_dir = wp_upload_dir();
                $file_name = 'application-' . $applicant_id . '.pdf';
                $file_path = $upload_dir['basedir'] . '/rrp-temp/' . $file_name;
                $file_url = $upload_dir['baseurl'] . '/rrp-temp/' . $file_name;

                if ( ! file_exists( dirname( $file_path ) ) ) {
                    mkdir( dirname( $file_path ), 0755, true );
                }

                file_put_contents( $file_path, $pdf_content );

                wp_send_json_success( ['pdf_url' => $file_url] );

            } catch ( \Exception $e ) {
                wp_send_json_error( ['message' => $e->getMessage()] );
            }
        } else {
            wp_send_json_error( ['message' => 'PDF Generator class missing'] );
        }
    }

    /**
     * AJAX Handler: Update Application Status.
     */
    public function rrp_update_application_status() {
        check_ajax_referer( 'rrp_pdf_nonce', 'security' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( ['message' => 'Unauthorized'] );
        }

        $applicant_id = intval( $_POST['applicant_id'] );
        $new_status = sanitize_text_field( $_POST['status'] );

        global $wpdb;
        $updated = $wpdb->update(
            $wpdb->prefix . 'royalrecruitpress_applicants',
            [ 'status' => $new_status ],
            [ 'id' => $applicant_id ],
            [ '%s' ],
            [ '%d' ]
        );

        if ( $updated !== false ) {
            wp_send_json_success( ['status' => $new_status] );
        } else {
            wp_send_json_error( ['message' => 'Failed to update database'] );
        }
    }


    /**
     * Enqueue Admin Styles and Scripts.
     */
    public function enqueue_styles( $hook ) { 
        $hook = (string) $hook; 
        
        $settings_page_slug = 'royalrecruitpress_settings';
        $applications_slug = 'royalrecruitpress_applications';
        $dashboard_slug = 'royalrecruitpress_dashboard';
        $main_menu_slug = RRP_PLUGIN_NAME; 

        $current_page = isset($_GET['page']) ? sanitize_key($_GET['page']) : ''; 
        
        $is_dashboard_page = strpos( $hook, $dashboard_slug ) !== false || $current_page === $dashboard_slug;
        $is_settings_page = strpos( $hook, $settings_page_slug ) !== false || $current_page === $settings_page_slug;
        $is_applications_page = strpos( $hook, $applications_slug ) !== false || $current_page === $applications_slug;
        $is_general_plugin_page = strpos( $hook, $main_menu_slug ) !== false; 

        if ( ! $is_general_plugin_page && ! $is_settings_page && ! $is_applications_page && ! $is_dashboard_page ) {
            return;
        }
        
        wp_enqueue_media();
        
        wp_enqueue_style( 'admin-style', RRP_PLUGIN_URL . 'admin/assets/css/admin-style.css', array(), $this->version, 'all' );
        wp_enqueue_style( 'rrp-sweetalert2', RRP_PLUGIN_URL . 'lib/sweetalert2/sweetalert2.min.css', array(), $this->version, 'all' );
        wp_enqueue_script( 'rrp-sweetalert2', RRP_PLUGIN_URL . 'lib/sweetalert2/sweetalert2.all.min.js', array( 'jquery' ), $this->version, true );

        if ( $is_applications_page || $is_dashboard_page ) {
            wp_enqueue_style( 'rrp-datatables', RRP_PLUGIN_URL . 'lib/datatables/datatables.min.css', array(), $this->version, 'all' );
            wp_enqueue_script( 'rrp-datatables', RRP_PLUGIN_URL . 'lib/datatables/datatables.min.js', array( 'jquery' ), $this->version, true );
        }

        if ( $is_dashboard_page ) {
            wp_enqueue_script( 'rrp-admin-dashboard-js', RRP_PLUGIN_URL . 'admin/assets/js/admin-dashboard.js', array( 'jquery', 'rrp-datatables' ), $this->version, true );
        }

        if ( $is_applications_page ) {
            wp_enqueue_script( 'rrp-admin-applications', RRP_PLUGIN_URL . 'admin/assets/js/admin-applications.js', array( 'jquery', 'rrp-datatables' ), $this->version, true );
            
            // Localize script for AJAX
            wp_localize_script( 'rrp-admin-applications', 'rrp_admin_ajax', array(
                'ajax_url' => admin_url( 'admin-ajax.php' ),
                'nonce'    => wp_create_nonce( 'rrp_pdf_nonce' ), 
                'action_pdf' => 'rrp_generate_application_pdf', // This action name must match the one in add_action
            ));
        }
        
        if ( $is_settings_page ) {
            $settings_save_handle = $this->plugin_name . '-admin-settings-save';
            wp_enqueue_script( $settings_save_handle, RRP_PLUGIN_URL . 'admin/assets/js/admin-settings-save.js', array( 'jquery', 'rrp-sweetalert2' ), $this->version, true );
            wp_localize_script( $settings_save_handle, 'rrp_ajax_object', array(
                'ajax_url' => admin_url( 'admin-ajax.php' ),
                'nonce'    => wp_create_nonce( 'rrp_save_settings_nonce' ),
                'action'   => 'rrp_save_all_settings',
            ) );
        }
    }
    
    /**
     * Add the main menu item and sub-menus.
     */
    public function add_plugin_admin_menu() {
        
        $settings_data = get_option('royalrecruitpress_settings', []);
        $menu_label = isset($settings_data['softname']) && !empty($settings_data['softname']) 
            ? sanitize_text_field($settings_data['softname']) 
            : __( 'Royal RecruitPress', 'royal-recruitpress' );

        $main_menu_slug = RRP_PLUGIN_NAME; 

        add_menu_page(
            $menu_label,
            $menu_label,
            'manage_options',
            $main_menu_slug,
            array( $this, 'display_dashboard_page' ), 
            'dashicons-id-alt',
            25
        );
        
        add_submenu_page(
            $main_menu_slug,
            __( 'Dashboard', 'royal-recruitpress' ),
            __( 'Dashboard', 'royal-recruitpress' ),
            'manage_options',
            'royalrecruitpress_dashboard',
            array( $this, 'display_dashboard_page' )
        );

        add_submenu_page(
            $main_menu_slug,
            __( 'Job Applications', 'royal-recruitpress' ),
            __( 'Applications', 'royal-recruitpress' ),
            'manage_options',
            'royalrecruitpress_applications',
            array( $this, 'display_applications_page' )
        );

        add_submenu_page(
            $main_menu_slug,
            __( 'Settings', 'royal-recruitpress' ),
            __( 'Settings', 'royal-recruitpress' ),
            'manage_options',
            'royalrecruitpress_settings',
            array( $this, 'display_settings_page' )
        );
        
        global $submenu;
        if ( isset( $submenu[ $main_menu_slug ] ) ) {
            $dashboard_item = null;
            foreach( $submenu[ $main_menu_slug ] as $key => $menu_item ) {
                if ( $menu_item[2] === 'royalrecruitpress_dashboard' ) {
                    $dashboard_item = $menu_item;
                    unset( $submenu[ $main_menu_slug ][ $key ] );
                    break;
                }
            }
            if ( $dashboard_item !== null ) {
                array_unshift( $submenu[ $main_menu_slug ], $dashboard_item );
                $submenu[ $main_menu_slug ] = array_values( $submenu[ $main_menu_slug ] );
            }
        }
        
        remove_submenu_page( $main_menu_slug, $main_menu_slug );
    }
    
    public function display_dashboard_page() {
        require_once RRP_PLUGIN_DIR . 'admin/views/view-dashboard.php';
    }

    public function display_applications_page() {
        require_once RRP_PLUGIN_DIR . 'admin/views/view-applications-list.php';
    }
    
    public function display_settings_page() {
        require_once RRP_PLUGIN_DIR . 'admin/views/view-settings.php';
    }

    public function register_rrp_settings() {
        register_setting(
            'royalrecruitpress_settings',
            'royalrecruitpress_settings',
            [ 'sanitize_callback' => [ $this, 'rrp_sanitize_settings_array' ] ]
        );
        
        register_setting(
            'royalrecruitpress_application_options',
            'royalrecruitpress_application_settings',
            [ 'sanitize_callback' => [ $this, 'rrp_sanitize_application_settings' ] ] 
        );
        
        register_setting(
            'royalrecruitpress_labels_settings',
            'royalrecruitpress_labels_settings',
            [ 'sanitize_callback' => [ $this, 'rrp_sanitize_settings_array' ] ]
        );
    }
    
    public function rrp_sanitize_application_settings( $input ) {
        return $this->rrp_sanitize_settings_array( $input );
    }
}