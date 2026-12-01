<?php
/**
 * Admin Settings View - About Us Tab
 *
 * @package    royalrecruitpress
 * @subpackage royalrecruitpress/admin/views
 * @author     S M Mehdi Akram (Royal)
 */

if ( ! defined( 'ABSPATH' ) ) exit;
?>

<h3><?php esc_html_e( 'Short Code', 'royal-recruitpress' ); ?></h3>
<p><?php esc_html_e( 'Use Short Code for verius purpose', 'royal-recruitpress' ); ?></p>
<table class="form-table">
    <thead>
        <tr>
            <th scope="row">Short Code</th>
            <td>Description</td>
        </tr>
    </thead>
    <tbody>
        <tr>
            <th scope="row"><code>[rrp_application_form]</code></th>
            <td>Job Application Form</td>
        </tr>
    </tbody>
</table>