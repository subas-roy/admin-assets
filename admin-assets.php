<?php
/**
* Plugin Name: Admin Assets
* Description: On demand load assets only when needed for specific admin pages.
* Author: Subas Roy
* version: 1.0.0
*/

define('ADMIN_ASSETS_URL', plugin_dir_url(__FILE__). "assets/admin/");

class Admin_Assets {
    function __construct() {
        add_action('admin_enqueue_scripts', [$this, 'load_admin_assets']);
    }

    function load_admin_assets($hook) {
        $allowed_pages = [
            'index.php',
            'plugins.php'
        ];

        if (in_array($hook, $allowed_pages) !== false) {
            wp_enqueue_style('admin-assets-style', ADMIN_ASSETS_URL."css/admin.css",[]);
            wp_enqueue_script('admin-assets-main-js', ADMIN_ASSETS_URL . "js/admin.js", [], "1.0.0", true);
        }
    }
}

new Admin_Assets();