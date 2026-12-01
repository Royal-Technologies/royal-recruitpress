<?php
/**
 * Admin Dashboard View.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

global $wpdb;
$applicants_table = $wpdb->prefix . 'royalrecruitpress_applicants';
$post_type = 'royal_job_post';

// 1. Total Job Posts (Published only)
$count_posts = wp_count_posts( $post_type );
$total_jobs = isset( $count_posts->publish ) ? $count_posts->publish : 0;

// 2. Active Job Posts (Published AND not expired)
$args_active = [
    'post_type'   => $post_type,
    'post_status' => 'publish',
    'posts_per_page' => -1,
    'meta_query'  => [
        'relation' => 'OR',
        [
            'key'     => '_rrp_job_expiry_date',
            'value'   => date( 'Y-m-d' ),
            'compare' => '>=',
            'type'    => 'DATE'
        ],
        [
            'key'     => '_rrp_job_expiry_date',
            'compare' => 'NOT EXISTS'
        ],
        [
            'key'     => '_rrp_job_expiry_date',
            'value'   => '',
            'compare' => '='
        ]
    ]
];
$active_jobs_query = new WP_Query( $args_active );
$active_jobs = $active_jobs_query->found_posts;

// 3. Total Applications
$total_applications = $wpdb->get_var( "SELECT COUNT(*) FROM {$applicants_table}" );

// 4. Total Interviewed (Assumes status is 'Interviewed')
$total_interviewed = $wpdb->get_var( "SELECT COUNT(*) FROM {$applicants_table} WHERE status = 'Interviewed'" );

// 5. Applications per Job Statistics
$applications_by_job = $wpdb->get_results( "
    SELECT job_id, COUNT(*) as count 
    FROM {$applicants_table} 
    GROUP BY job_id 
    ORDER BY count DESC
" );

$settings_data = get_option('royalrecruitpress_settings', []);
$menu_label = isset($settings_data['softname']) && !empty($settings_data['softname']) 
    ? sanitize_text_field($settings_data['softname']) 
    : __( 'Royal RecruitPress', 'royal-recruitpress' );
?>

<div class="wrap">
    <h1><?php echo esc_html( $menu_label ) . ' ' . esc_html__( 'Dashboard', 'royal-recruitpress' ); ?></h1>

    <div class="rrp-dashboard-widgets">
        <div class="rrp-card">
            <h3><?php esc_html_e( 'Total Job Posts', 'royal-recruitpress' ); ?></h3>
            <div class="rrp-stat"><?php echo esc_html( $total_jobs ); ?></div>
        </div>
        
        <div class="rrp-card" style="border-left-color: #00a32a;">
            <h3><?php esc_html_e( 'Active Job Posts', 'royal-recruitpress' ); ?></h3>
            <div class="rrp-stat"><?php echo esc_html( $active_jobs ); ?></div>
        </div>

        <div class="rrp-card" style="border-left-color: #dba617;">
            <h3><?php esc_html_e( 'Total Applications', 'royal-recruitpress' ); ?></h3>
            <div class="rrp-stat"><?php echo esc_html( $total_applications ); ?></div>
        </div>

        <div class="rrp-card" style="border-left-color: #72aee6;">
            <h3><?php esc_html_e( 'Interviewed', 'royal-recruitpress' ); ?></h3>
            <div class="rrp-stat"><?php echo esc_html( $total_interviewed ); ?></div>
        </div>
    </div>

    <div class="rrp-table-container">
        <h2><?php esc_html_e( 'Applications per Job Statistics', 'royal-recruitpress' ); ?></h2>
        <table id="rrp-dashboard-stats-table" class="widefat striped display">
            <thead>
                <tr>
                    <th><?php esc_html_e( 'Job ID', 'royal-recruitpress' ); ?></th>
                    <th><?php esc_html_e( 'Position / Job Title', 'royal-recruitpress' ); ?></th>
                    <th><?php esc_html_e( 'Applications', 'royal-recruitpress' ); ?></th>
                    <th><?php esc_html_e( 'Actions', 'royal-recruitpress' ); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if ( ! empty( $applications_by_job ) ) : ?>
                    <?php foreach ( $applications_by_job as $row ) : 
                        $job_title = get_the_title( $row->job_id );
                        
                        // Handle cases for deleted jobs or general applications
                        if ( ! $row->job_id ) {
                            $job_title = __( 'General Application', 'royal-recruitpress' );
                        } elseif ( ! $job_title ) {
                            $job_title = __( '(Deleted Job Post)', 'royal-recruitpress' );
                        }
                    ?>
                        <tr>
                            <td><?php echo $row->job_id ? esc_html( $row->job_id ) : '-'; ?></td>
                            <td><strong><?php echo esc_html( $job_title ); ?></strong></td>
                            <td><?php echo esc_html( $row->count ); ?></td>
                            <td>
                                <?php if ( $row->job_id && get_post_status( $row->job_id ) ) : ?>
                                    <a href="<?php echo esc_url( get_edit_post_link( $row->job_id ) ); ?>" target="_blank" class="button button-small" style="margin-right: 5px;">
                                        <span class="dashicons dashicons-edit" style="font-size: 14px; line-height: 1.3;"></span> 
                                        <?php esc_html_e( 'Edit Job', 'royal-recruitpress' ); ?>
                                    </a>

                                    <a href="<?php echo esc_url( get_permalink( $row->job_id ) ); ?>" target="_blank" class="button button-small">
                                        <span class="dashicons dashicons-visibility" style="font-size: 14px; line-height: 1.3;"></span>
                                        <?php esc_html_e( 'View Job', 'royal-recruitpress' ); ?>
                                    </a>
                                <?php else: ?>
                                    <span class="description"><?php esc_html_e( 'N/A', 'royal-recruitpress' ); ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="4"><?php esc_html_e( 'No applications received yet.', 'royal-recruitpress' ); ?></td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>