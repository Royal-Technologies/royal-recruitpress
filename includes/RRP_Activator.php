<?php
namespace RoyalRecruitPress;

/**
 * Fired during plugin activation.
 *
 * Handles custom table creation and initial setup.
 */
class RRP_Activator {

    /**
     * Runs on plugin activation.
     */
    public static function activate() {
        self::create_custom_tables();
        // CPTs are registered in RRP_Admin on 'init', so we flush rules here.
        flush_rewrite_rules(); 
    }

    /**
     * Creates all custom database tables for the plugin.
     */
    private static function create_custom_tables() {
        global $wpdb;
        
        // Custom table prefix: wp_royalrecruitpress_
        $table_prefix = $wpdb->prefix . 'royalrecruitpress_';
        $charset_collate = $wpdb->get_charset_collate();
        
        // WordPress upgrade utility for database creation/update
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';


        // --- 1. royalrecruitpress_applicants (Main Table) ---
        $applicants_table = $table_prefix . 'applicants';
        $sql_applicants = "CREATE TABLE $applicants_table (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            job_id BIGINT(20) UNSIGNED DEFAULT NULL,
            first_name VARCHAR(100) NOT NULL,
            last_name VARCHAR(100) NOT NULL,
            father_name VARCHAR(200) DEFAULT NULL,
            mother_name VARCHAR(200) DEFAULT NULL,
            date_of_birth DATE DEFAULT NULL,
            gender VARCHAR(20) DEFAULT NULL,
            religion VARCHAR(50) DEFAULT NULL,
            marital_status VARCHAR(20) DEFAULT NULL,
            nationality VARCHAR(50) DEFAULT NULL,
            blood_group VARCHAR(5) DEFAULT NULL,
            height DECIMAL(4,2) DEFAULT NULL,
            weight SMALLINT(5) UNSIGNED DEFAULT NULL,
            national_id VARCHAR(50) DEFAULT NULL,
            passport_number VARCHAR(50) DEFAULT NULL,
            passport_issue_date DATE DEFAULT NULL,
            primary_mobile VARCHAR(20) DEFAULT NULL,
            secondary_mobile VARCHAR(20) DEFAULT NULL,
            emergency_contact VARCHAR(100) DEFAULT NULL,
            primary_email VARCHAR(100) NOT NULL,
            alternate_email VARCHAR(100) DEFAULT NULL,
            present_address TEXT DEFAULT NULL,
            permanent_address TEXT DEFAULT NULL,
            objective TEXT DEFAULT NULL,
            present_salary DECIMAL(10,2) DEFAULT NULL,
            expected_salary DECIMAL(10,2) DEFAULT NULL,
            job_level VARCHAR(50) DEFAULT NULL,
            job_nature VARCHAR(50) DEFAULT NULL,
            availability_date DATE DEFAULT NULL,
            photo VARCHAR(255) DEFAULT NULL,
            cv VARCHAR(255) DEFAULT NULL,
            other_attachments TEXT DEFAULT NULL,
            status VARCHAR(30) NOT NULL DEFAULT 'Applied',
            created_at DATETIME NOT NULL,
            updated_at DATETIME DEFAULT NULL,
            PRIMARY KEY (id),
            KEY email_idx (primary_email),
            KEY status_idx (status),
            KEY name_idx (last_name, first_name)
        ) $charset_collate;";
        dbDelta( $sql_applicants );


        // --- 2. royalrecruitpress_academics (Educational History) ---
        $academics_table = $table_prefix . 'academics';
        $sql_academics = "CREATE TABLE $academics_table (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            applicant_id BIGINT(20) UNSIGNED NOT NULL,
            level_of_education VARCHAR(100) NOT NULL,
            exam_title VARCHAR(100) NOT NULL,
            concentration VARCHAR(100) DEFAULT NULL,
            institute_name VARCHAR(255) NOT NULL,
            result VARCHAR(20) DEFAULT NULL,
            marks DECIMAL(5,2) DEFAULT NULL,
            cgpa FLOAT(3,2) DEFAULT NULL,
            scale FLOAT(3,2) DEFAULT NULL,
            passing_year SMALLINT(4) UNSIGNED DEFAULT NULL,
            duration_years SMALLINT(2) DEFAULT NULL,
            achievement TEXT DEFAULT NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME DEFAULT NULL,
            PRIMARY KEY (id),
            KEY applicant_id (applicant_id)
        ) $charset_collate;";
        dbDelta( $sql_academics );


        // --- 3. royalrecruitpress_training (Training History) ---
        $training_table = $table_prefix . 'training';
        $sql_training = "CREATE TABLE $training_table (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            applicant_id BIGINT(20) UNSIGNED NOT NULL,
            training_title VARCHAR(255) NOT NULL,
            country VARCHAR(100) DEFAULT NULL,
            topics_covered TEXT DEFAULT NULL,
            training_year SMALLINT(4) UNSIGNED DEFAULT NULL,
            institute VARCHAR(255) NOT NULL,
            duration VARCHAR(50) DEFAULT NULL,
            location VARCHAR(200) DEFAULT NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME DEFAULT NULL,
            PRIMARY KEY (id),
            KEY applicant_id (applicant_id)
        ) $charset_collate;";
        dbDelta( $sql_training );


        // --- 4. royalrecruitpress_certifications (Certifications) ---
        $certifications_table = $table_prefix . 'certifications';
        $sql_certifications = "CREATE TABLE $certifications_table (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            applicant_id BIGINT(20) UNSIGNED NOT NULL,
            certification_title VARCHAR(255) NOT NULL,
            institute VARCHAR(255) NOT NULL,
            location VARCHAR(200) DEFAULT NULL,
            duration VARCHAR(50) DEFAULT NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME DEFAULT NULL,
            PRIMARY KEY (id),
            KEY applicant_id (applicant_id)
        ) $charset_collate;";
        dbDelta( $sql_certifications );


        // --- 5. royalrecruitpress_employment (Employment History) ---
        $employment_table = $table_prefix . 'employment';
        $sql_employment = "CREATE TABLE $employment_table (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            applicant_id BIGINT(20) UNSIGNED NOT NULL,
            company_name VARCHAR(255) NOT NULL,
            company_business VARCHAR(100) DEFAULT NULL,
            designation VARCHAR(100) NOT NULL,
            department VARCHAR(100) DEFAULT NULL,
            from_date DATE DEFAULT NULL,
            to_date DATE DEFAULT NULL,
            currently_working TINYINT(1) UNSIGNED NOT NULL DEFAULT 0,
            responsibilities TEXT DEFAULT NULL,
            expertise_area VARCHAR(255) DEFAULT NULL,
            company_location VARCHAR(255) DEFAULT NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME DEFAULT NULL,
            PRIMARY KEY (id),
            KEY applicant_id (applicant_id)
        ) $charset_collate;";
        dbDelta( $sql_employment );


        // --- 6. royalrecruitpress_attachments (File Uploads) ---
        $attachments_table = $table_prefix . 'attachments';
        $sql_attachments = "CREATE TABLE $attachments_table (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            applicant_id BIGINT(20) UNSIGNED NOT NULL,
            file_type VARCHAR(50) NOT NULL,
            file_url VARCHAR(255) NOT NULL,
            uploaded_at DATETIME NOT NULL,
            PRIMARY KEY (id),
            KEY applicant_id (applicant_id)
        ) $charset_collate;";
        dbDelta( $sql_attachments );


        // --- 7. royalrecruitpress_references (References) ---
        $references_table = $table_prefix . 'references';
        $sql_references = "CREATE TABLE $references_table (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            applicant_id BIGINT(20) UNSIGNED NOT NULL,
            reference_name VARCHAR(200) NOT NULL,
            relation VARCHAR(100) DEFAULT NULL,
            phone VARCHAR(20) DEFAULT NULL,
            email VARCHAR(100) DEFAULT NULL,
            organization VARCHAR(255) DEFAULT NULL,
            designation VARCHAR(100) DEFAULT NULL,
            address TEXT DEFAULT NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME DEFAULT NULL,
            PRIMARY KEY (id),
            KEY applicant_id (applicant_id)
        ) $charset_collate;";
        dbDelta( $sql_references );


        // --- 8. royalrecruitpress_designations (Designations/Positions - Kept from original) ---
        $designations_table = $table_prefix . 'designations';
        $sql_designations = "CREATE TABLE $designations_table (
            designation_id BIGINT(20) NOT NULL AUTO_INCREMENT,
            designation_name VARCHAR(255) NOT NULL,
            is_job_designation TINYINT(1) DEFAULT 0 NOT NULL,
            description TEXT NULL,
            PRIMARY KEY  (designation_id),
            UNIQUE KEY designation_name (designation_name(191))
        ) $charset_collate;";
        dbDelta( $sql_designations );


        // Save database version
        update_option( 'rrp_db_version', RRP_PLUGIN_VERSION );
    }

}