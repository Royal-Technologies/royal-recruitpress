<?php
/**
 * Admin Settings View - About Tab
 *
 * @package    RoyalRecruitPress
 * @subpackage RoyalRecruitPress/admin/views
 * @author     Royal Technologies
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$rrp_version = defined( 'RRP_PLUGIN_VERSION' ) ? RRP_PLUGIN_VERSION : '26.12.01.1';
$github_url  = 'https://github.com/Royal-Technologies/royal-recruitpress';
?>

<div class="rrp-about-container">

    <!-- Hero Header -->
    <div class="rrp-about-hero">
        <div class="rrp-about-hero-left">
            <div class="rrp-about-logo-wrap">
                <img src="<?php echo esc_url( RRP_PLUGIN_URL . 'assets/images/royal-recruitpress-icon-128x128.png' ); ?>"
                     alt="<?php esc_attr_e( 'Royal RecruitPress', 'royal-recruitpress' ); ?>"
                     class="rrp-about-logo"
                     width="76"
                     height="76">
            </div>
            <div class="rrp-about-hero-text">
                <div class="rrp-about-title-row">
                    <h2 class="rrp-about-title"><?php esc_html_e( 'Royal RecruitPress', 'royal-recruitpress' ); ?></h2>
                    <span class="rrp-badge rrp-badge-version">v<?php echo esc_html( $rrp_version ); ?></span>
                    <span class="rrp-badge rrp-badge-free"><?php esc_html_e( '100% Free & Open Source', 'royal-recruitpress' ); ?></span>
                    <span class="rrp-badge rrp-badge-gpl"><?php esc_html_e( 'GPLv2+', 'royal-recruitpress' ); ?></span>
                </div>
                <p class="rrp-about-tagline">
                    <?php esc_html_e( 'Complete WordPress recruitment and applicant tracking system with job listings, customizable forms, Dompdf resume generation, and GitHub auto-updates.', 'royal-recruitpress' ); ?>
                </p>
            </div>
        </div>

        <div class="rrp-about-hero-actions">
            <a href="<?php echo esc_url( $github_url ); ?>" target="_blank" rel="noopener noreferrer" class="button button-primary rrp-btn-hero-primary">
                <span class="dashicons dashicons-randomize"></span>
                <?php esc_html_e( 'GitHub Repo', 'royal-recruitpress' ); ?>
            </a>
            <a href="<?php echo esc_url( $github_url . '/releases' ); ?>" target="_blank" rel="noopener noreferrer" class="button rrp-btn-hero-secondary">
                <span class="dashicons dashicons-download"></span>
                <?php esc_html_e( 'Releases', 'royal-recruitpress' ); ?>
            </a>
        </div>
    </div>

    <!-- Overview & Highlights -->
    <div class="rrp-about-section">
        <h3><span class="dashicons dashicons-info-outline"></span> <?php esc_html_e( 'About This Plugin', 'royal-recruitpress' ); ?></h3>
        <p>
            <?php esc_html_e( 'Royal RecruitPress empowers businesses, schools, agencies, and organizations to manage end-to-end hiring directly inside WordPress without paid add-ons or license keys. Publish job openings with deadlines, collect multi-section candidate applications via shortcode, generate styled PDF resumes, and track applicant stages from one dashboard.', 'royal-recruitpress' ); ?>
        </p>

        <div class="rrp-about-stats">
            <div class="rrp-stat-chip">
                <strong>[rrp_application_form]</strong>
                <span><?php esc_html_e( 'Embeddable Application Form', 'royal-recruitpress' ); ?></span>
            </div>
            <div class="rrp-stat-chip">
                <strong><?php esc_html_e( '4 PDF Templates', 'royal-recruitpress' ); ?></strong>
                <span><?php esc_html_e( 'Classic & Modern Dompdf CVs', 'royal-recruitpress' ); ?></span>
            </div>
            <div class="rrp-stat-chip">
                <strong><?php esc_html_e( '5 Hiring Stages', 'royal-recruitpress' ); ?></strong>
                <span><?php esc_html_e( 'Applied to Hired Workflow', 'royal-recruitpress' ); ?></span>
            </div>
            <div class="rrp-stat-chip">
                <strong><?php esc_html_e( 'GitHub Auto-Sync', 'royal-recruitpress' ); ?></strong>
                <span><?php esc_html_e( '1-Click Native WP Updates', 'royal-recruitpress' ); ?></span>
            </div>
        </div>
    </div>

    <!-- Key Features Grid -->
    <div class="rrp-about-section">
        <h3><span class="dashicons dashicons-star-filled"></span> <?php esc_html_e( 'Key Features', 'royal-recruitpress' ); ?></h3>
        <div class="rrp-feature-grid">
            <div class="rrp-feature-item">
                <span class="rrp-feature-icon"><span class="dashicons dashicons-businessman"></span></span>
                <span><?php esc_html_e( 'Job Posts with Expiry Deadlines', 'royal-recruitpress' ); ?></span>
            </div>
            <div class="rrp-feature-item">
                <span class="rrp-feature-icon"><span class="dashicons dashicons-feedback"></span></span>
                <span><?php esc_html_e( 'Dynamic Field & Required Toggles', 'royal-recruitpress' ); ?></span>
            </div>
            <div class="rrp-feature-item">
                <span class="rrp-feature-icon"><span class="dashicons dashicons-list-view"></span></span>
                <span><?php esc_html_e( 'Multi-Entry Education & Work History', 'royal-recruitpress' ); ?></span>
            </div>
            <div class="rrp-feature-item">
                <span class="rrp-feature-icon"><span class="dashicons dashicons-format-image"></span></span>
                <span><?php esc_html_e( '200x200 Photo Crop & CV Uploads', 'royal-recruitpress' ); ?></span>
            </div>
            <div class="rrp-feature-item">
                <span class="rrp-feature-icon"><span class="dashicons dashicons-pdf"></span></span>
                <span><?php esc_html_e( 'Automated Dompdf Resume Export', 'royal-recruitpress' ); ?></span>
            </div>
            <div class="rrp-feature-item">
                <span class="rrp-feature-icon"><span class="dashicons dashicons-email-alt"></span></span>
                <span><?php esc_html_e( 'HR & Applicant Email Templates', 'royal-recruitpress' ); ?></span>
            </div>
            <div class="rrp-feature-item">
                <span class="rrp-feature-icon"><span class="dashicons dashicons-chart-bar"></span></span>
                <span><?php esc_html_e( 'Recruitment Analytics Dashboard', 'royal-recruitpress' ); ?></span>
            </div>
            <div class="rrp-feature-item">
                <span class="rrp-feature-icon"><span class="dashicons dashicons-update"></span></span>
                <span><?php esc_html_e( 'Automatic GitHub Updates', 'royal-recruitpress' ); ?></span>
            </div>
        </div>
    </div>

    <!-- Developer & Company Card -->
    <div class="rrp-developer-card">
        <div class="rrp-developer-banner">
            <span class="rrp-developer-badge">
                <span class="dashicons dashicons-building"></span>
                <?php esc_html_e( 'Developed & Maintained By', 'royal-recruitpress' ); ?>
            </span>
            <h3 class="rrp-company-name">Royal Technologies</h3>
            <p class="rrp-company-desc"><?php esc_html_e( 'Professional Web Development, WordPress Plugins & Software Solutions', 'royal-recruitpress' ); ?></p>
        </div>

        <div class="rrp-contact-grid">
            <div class="rrp-contact-card address">
                <span class="rrp-contact-icon dashicons dashicons-location"></span>
                <div class="rrp-contact-meta">
                    <h4><?php esc_html_e( 'Address', 'royal-recruitpress' ); ?></h4>
                    <p>D - 408, Housing Estate, Kushtia -7000</p>
                </div>
            </div>

            <div class="rrp-contact-card email">
                <span class="rrp-contact-icon dashicons dashicons-email"></span>
                <div class="rrp-contact-meta">
                    <h4><?php esc_html_e( 'Email', 'royal-recruitpress' ); ?></h4>
                    <a href="mailto:info@royaltechbd.com">info@royaltechbd.com</a>
                </div>
            </div>

            <div class="rrp-contact-card website">
                <span class="rrp-contact-icon dashicons dashicons-admin-site-alt3"></span>
                <div class="rrp-contact-meta">
                    <h4><?php esc_html_e( 'Website', 'royal-recruitpress' ); ?></h4>
                    <a href="https://www.royaltechbd.com" target="_blank" rel="noopener noreferrer">https://www.royaltechbd.com</a>
                </div>
            </div>

            <div class="rrp-contact-card phone">
                <span class="rrp-contact-icon dashicons dashicons-phone"></span>
                <div class="rrp-contact-meta">
                    <h4><?php esc_html_e( 'Phone', 'royal-recruitpress' ); ?></h4>
                    <a href="tel:01552333272">01552333272</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="rrp-about-footer">
        <?php
        echo esc_html(
            sprintf(
                /* translators: 1: plugin version, 2: current year */
                __( 'Royal RecruitPress v%1$s | 100%% Free & Open Source | © %2$s Royal Technologies', 'royal-recruitpress' ),
                $rrp_version,
                gmdate( 'Y' )
            )
        );
        ?>
    </div>

</div>
