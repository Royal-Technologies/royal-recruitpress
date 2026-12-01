<?php
namespace RoyalRecruitPress;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * The core plugin class.
 */
class RRP_RecruitPress {

    protected $loader;
    protected $plugin_name;
    protected $version;
    protected $admin;

    public function __construct() {
        if ( defined( 'RRP_PLUGIN_VERSION' ) ) {
            $this->version = RRP_PLUGIN_VERSION;
        } else {
            $this->version = '26.12.01.1';
        }
        $this->plugin_name = 'royal-recruitpress';

        $this->load_dependencies();
        $this->define_admin_hooks();
        $this->define_public_hooks();
    }

    private function load_dependencies() {
        // Core files that are NOT PSR-4 autoloaded or are helper/function files
        require_once RRP_PLUGIN_DIR . 'includes/RRP_Loader.php'; // Hook Orchestrator
        require_once RRP_PLUGIN_DIR . 'includes/RRP_Helper.php';
        require_once RRP_PLUGIN_DIR . 'includes/RRP_PDF_Generator.php'; // PDF Generator Class
        require_once RRP_PLUGIN_DIR . 'includes/RRP_Post_Types.php'; // Custom Post Types

        $this->loader = new RRP_Loader();
    }

    private function define_admin_hooks() {
        $plugin_admin = new \RoyalRecruitPress\Admin\RRP_Admin( $this->plugin_name, $this->version );
        $post_types = new \RoyalRecruitPress\RRP_Post_Types();

        $this->loader->add_action( 'admin_init', $plugin_admin, 'register_rrp_settings' );
        $this->loader->add_action( 'init', $post_types, 'register_rrp_post_types_and_taxonomies' );
        $this->loader->add_action( 'add_meta_boxes', $post_types, 'add_job_post_meta_box' );
        $this->loader->add_action( 'save_post', $post_types, 'save_job_post_meta' );
        $this->loader->add_action( 'admin_menu', $plugin_admin, 'add_plugin_admin_menu' );
        $this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_styles' );

        $this->admin = new \RoyalRecruitPress\Admin\RRP_Admin( $this->get_plugin_name(), $this->get_version(), $this->loader );
    }

    private function define_public_hooks() {
        $plugin_public = new \RoyalRecruitPress\Public\RRP_Public( $this->plugin_name, $this->version );
        
        // Shortcodes, Public Assets, Application Form Submission AJAX, etc.
        $this->loader->add_action( 'init', $plugin_public, 'register_shortcodes' );
        $this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_scripts' );
        $this->loader->add_action( 'wp_ajax_nopriv_rrp_submit_application', $plugin_public, 'submit_application' );
        $this->loader->add_action( 'wp_ajax_rrp_submit_application', $plugin_public, 'submit_application' );
    }

    public function run() {
        $this->loader->run();
    }
    
    // Helper methods for plugin name and version
    public function get_plugin_name() {
        return $this->plugin_name;
    }
    
    public function get_version() {
        return $this->version;
    }
}