<?php
/**
 * Admin Applications List View.
 */
if ( ! defined( 'ABSPATH' ) ) exit;
global $wpdb;
$table_name = $wpdb->prefix . 'royalrecruitpress_applicants';

// জব টাইটেল ম্যাপ
$job_titles_map = [];
$jobs = get_posts([
    'post_type' => 'royal_job_post', 'post_status' => 'any', 'posts_per_page' => -1, 'fields' => 'ids',
]);
foreach ($jobs as $jid) $job_titles_map[$jid] = get_the_title($jid);

$applications = $wpdb->get_results( "SELECT * FROM {$table_name} ORDER BY created_at DESC", ARRAY_A );
?>

<div class="wrap">
    <h1><?php esc_html_e( 'Job Applications List', 'royal-recruitpress' ); ?></h1>
    
    <table id="rrp-applications-table" class="widefat striped display">
        <thead>
            <tr>
                <th><?php esc_html_e( 'ID', 'royal-recruitpress' ); ?></th>
                <th><?php esc_html_e( 'Position', 'royal-recruitpress' ); ?></th> 
                <th><?php esc_html_e( 'Name', 'royal-recruitpress' ); ?></th>
                <th><?php esc_html_e( 'Status', 'royal-recruitpress' ); ?></th>
                <th><?php esc_html_e( 'Actions', 'royal-recruitpress' ); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php if ( $applications ): ?>
                <?php foreach ( $applications as $app ): 
                    $full_name = sanitize_text_field( $app['first_name'] . ' ' . $app['last_name'] );
                    $job_id = intval( $app['job_id'] );
                    $job_title = isset($job_titles_map[$job_id]) ? $job_titles_map[$job_id] : 'General';
                ?>
                    <tr id="rrp-row-<?php echo esc_attr($app['id']); ?>">
                        <td><?php echo esc_html( $app['id'] ); ?></td>
                        <td><?php echo esc_html( $job_title ); ?></td> 
                        <td><?php echo esc_html( $full_name ); ?></td>
                        
                        <td class="rrp-status-cell">
                            <span class="rrp-status-badge rrp-status-<?php echo esc_attr( strtolower( $app['status'] ) ); ?>">
                                <?php echo esc_html( $app['status'] ); ?>
                            </span>
                        </td>
                        
                        <td>
                            <button class="button button-small rrp-generate-pdf" data-id="<?php echo esc_attr( $app['id'] ); ?>">
                                <?php esc_html_e( 'PDF', 'royal-recruitpress' ); ?>
                            </button>
                            
                            <button class="button button-small rrp-change-status" 
                                    data-id="<?php echo esc_attr( $app['id'] ); ?>"
                                    data-current="<?php echo esc_attr( $app['status'] ); ?>">
                                <?php esc_html_e( 'Status', 'royal-recruitpress' ); ?>
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>