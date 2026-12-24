<?php
if (!defined('ABSPATH')) { exit; }

add_action('admin_menu', function () {
    if (!(isset($GLOBALS['submenu']['royal-recruitpress']) || isset($GLOBALS['admin_page_hooks']['royal-recruitpress']))) { return; }
    // Skip duplicate menu if already registered (e.g. Post2Social + Pro).
    if (isset($GLOBALS['submenu']['royal-recruitpress'])) {
        foreach ($GLOBALS['submenu']['royal-recruitpress'] as $item) {
            if (isset($item[2]) && $item[2] === 'royal-recruitpress-about') { return; }
        }
    }
    add_submenu_page(
        'royal-recruitpress',
        'Royal RecruitPress — About Royal Technologies',
        'About',
        'manage_options',
        'royal-recruitpress-about',
        function () {
            require_once __DIR__ . '/class-royal-hub-client.php';
            require_once __DIR__ . '/class-royal-hub-about.php';
            $plugin_main = dirname(dirname(__DIR__)) . '/royal-recruitpress.php';
            $ver = '26.12.24';
            echo '<div class="wrap">';
            Royal_Hub_About::render([
                'slug'       => 'royal-recruitpress',
                'name'       => 'Royal RecruitPress',
                'version'    => $ver,
                'logo_url'   => plugins_url('includes/royal-hub/royal-logo.png', $plugin_main),
                'plugin_url' => 'https://www.royaltechbd.com/plugins/',
                'license'    => 'free',
            ]);
            echo '</div>';
        }
    );
}, 99);
