<?php
namespace RoyalRecruitPress;

/**
 * Helper class for common utility functions.
 *
 * @since 1.0.0
 */
class RRP_Helper {
    // Contains static methods for file uploads, data validation, sending emails, etc.
    
    /**
     * Retrieves the saved option for form fields and settings.
     *
     * @since 1.0.0
     * @param string $key The option key to retrieve.
     * @param mixed $default The default value if the option is not set.
     * @return mixed The option value.
     */
    public static function get_settings( $key = null, $default = false ) {
        // Will fetch plugin settings from wp_options table.
        $settings = get_option( 'rrp_settings', array() );

        if ( $key ) {
            return isset( $settings[ $key ] ) ? $settings[ $key ] : $default;
        }
        return $settings;
    }
}