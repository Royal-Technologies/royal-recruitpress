<?php
/**
 * Plugin Name:         Royal RecruitPress
 * Plugin URI:          https://github.com/Royal-Technologies/royal-recruitpress
 * Update URI:          https://github.com/Royal-Technologies/royal-recruitpress
 * Description:         A complete, 100% free recruitment management system for WordPress with job postings, customizable application forms, PDF CV generation, and analytics.
 * Version:             26.12.24
 * Requires at least:   5.8
 * Tested up to:        6.7
 * Requires PHP:        7.4
 * Author:              Royal Technologies
 * Author URI:          https://www.royaltechbd.com/
 * License:             GPL v2 or later
 * License URI:         https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:         royal-recruitpress
 * Domain Path:         /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( version_compare( PHP_VERSION, '8.1', '>=' ) ) {
    // Suppress E_DEPRECATED and E_NOTICE warnings from third-party PDF libraries on PHP 8.1+.
    error_reporting( E_ALL & ~E_NOTICE & ~E_DEPRECATED );
}

// ===============================================
// Define Plugin Constants
// ===============================================

if ( ! defined( 'RRP_PLUGIN_VERSION' ) ) {
    $plugin_data = get_file_data(
        __FILE__,
        array(
            'version' => 'Version',
        )
    );
    if ( ! empty( $plugin_data['version'] ) ) {
        define( 'RRP_PLUGIN_VERSION', $plugin_data['version'] );
    } else {
        define( 'RRP_PLUGIN_VERSION', '26.12.24' );
    }
}

define( 'RRP_PLUGIN_NAME', 'royal-recruitpress' );
define( 'RRP_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'RRP_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'RRP_PLUGIN_FILE', __FILE__ );
define( 'RRP_BASENAME', plugin_basename( __FILE__ ) );

if ( ! defined( 'ROYAL_RECRUIT_PRESS_LICENSE_ACTIVE' ) ) {
    define( 'ROYAL_RECRUIT_PRESS_LICENSE_ACTIVE', true );
}

/**
 * Composer Autoloader Load
 */
if ( file_exists( RRP_PLUGIN_DIR . 'vendor/autoload.php' ) ) {
    require_once RRP_PLUGIN_DIR . 'vendor/autoload.php';
}

// ===============================================
// Core Dependencies and Hooks
// ===============================================

// Plugin Activation and Deactivation Hooks
require_once RRP_PLUGIN_DIR . 'includes/RRP_Activator.php';
require_once RRP_PLUGIN_DIR . 'includes/RRP_Deactivator.php';

// GitHub Auto-Updater
require_once RRP_PLUGIN_DIR . 'includes/updater.php';

// The core plugin class
require_once RRP_PLUGIN_DIR . 'includes/RRP_RecruitPress.php';

/**
 * Load plugin text domain for translations.
 */
function rrp_load_textdomain() {
    load_plugin_textdomain( 'royal-recruitpress', false, dirname( RRP_BASENAME ) . '/languages' );
}
add_action( 'init', 'rrp_load_textdomain', 1 );

/**
 * Initialize GitHub auto-updater on init so WP-Cron, WP-CLI, and WP Admin all receive updates.
 */
function rrp_init_updater() {
    if ( class_exists( 'Royal_RecruitPress_Updater' ) ) {
        $update_url = 'https://raw.githubusercontent.com/Royal-Technologies/royal-recruitpress/main/royal-recruitpress.json';
        new Royal_RecruitPress_Updater( RRP_PLUGIN_FILE, $update_url, 'Royal-Technologies/royal-recruitpress' );
    }
}
add_action( 'init', 'rrp_init_updater', 5 );

/**
 * Register activation and deactivation hooks.
 */
register_activation_hook( RRP_PLUGIN_FILE, [ 'RoyalRecruitPress\RRP_Activator', 'activate' ] );
register_deactivation_hook( RRP_PLUGIN_FILE, [ 'RoyalRecruitPress\RRP_Deactivator', 'deactivate' ] );

/**
 * Begins execution of the plugin.
 *
 * @since 1.0.0
 */
function run_rrp_recruitpress() {
    $plugin = new RoyalRecruitPress\RRP_RecruitPress();
    $plugin->run();
}
run_rrp_recruitpress();

// Royal Hub About Page
if (is_admin() && file_exists(__DIR__ . '/includes/royal-hub/register-about.php')) {
    require_once __DIR__ . '/includes/royal-hub/register-about.php';
}
