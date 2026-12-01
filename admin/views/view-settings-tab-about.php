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

<h3><?php esc_html_e( 'About Royal RecruitPress', 'royal-recruitpress' ); ?></h3>
<p><?php esc_html_e( 'Royal RecruitPress is a 100% free and open-source recruitment management plugin developed and maintained by Royal Technologies.', 'royal-recruitpress' ); ?></p>
<table class="form-table">
    <tbody>
        <tr>
            <th scope="row"><?php esc_html_e( 'Plugin Version', 'royal-recruitpress' ); ?></th>
            <td><code>v<?php echo esc_html( defined( 'RRP_PLUGIN_VERSION' ) ? RRP_PLUGIN_VERSION : '26.12.01' ); ?></code></td>
        </tr>
        <tr>
            <th scope="row"><?php esc_html_e( 'License', 'royal-recruitpress' ); ?></th>
            <td><?php esc_html_e( 'GPLv2 or later (100% Free & Open Source)', 'royal-recruitpress' ); ?></td>
        </tr>
        <tr>
            <th scope="row"><?php esc_html_e( 'GitHub Repository', 'royal-recruitpress' ); ?></th>
            <td><a href="https://github.com/Royal-Technologies/royal-recruitpress" target="_blank" rel="noopener noreferrer">https://github.com/Royal-Technologies/royal-recruitpress</a></td>
        </tr>
        <tr>
            <th scope="row"><?php esc_html_e( 'Website', 'royal-recruitpress' ); ?></th>
            <td><a href="https://www.royaltechbd.com/" target="_blank" rel="noopener noreferrer">https://www.royaltechbd.com</a></td>
        </tr>
        <tr>
            <th scope="row"><?php esc_html_e( 'Author URI', 'royal-recruitpress' ); ?></th>
            <td><a href="https://www.shamokaldarpon.com/" target="_blank" rel="noopener noreferrer">https://www.shamokaldarpon.com</a></td>
        </tr>
        <tr>
            <th scope="row"><?php esc_html_e( 'Email', 'royal-recruitpress' ); ?></th>
            <td><a href="mailto:mehdi.akram@gmail.com">mehdi.akram@gmail.com</a></td>
        </tr>
        <tr>
            <th scope="row"><?php esc_html_e( 'Contact', 'royal-recruitpress' ); ?></th>
            <td>+8801552333272</td>
        </tr>
        <tr>
            <th scope="row"><?php esc_html_e( 'Address', 'royal-recruitpress' ); ?></th>
            <td>House - 408, Block - D, Housing Estate, Kushtia 7000, Bangladesh.</td>
        </tr>
    </tbody>
</table>