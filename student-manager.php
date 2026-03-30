<?php
/**
 * Plugin Name: Student Manager
 * Plugin URI: https://example.com/student-manager
 * Description: Quản lý sinh viên bằng Custom Post Type, Meta Box và Shortcode hiển thị danh sách dạng bảng.
 * Version: 1.0.0
 * Author: Nam Lê
 * License: GPL-2.0+
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: student-manager
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'STM_PLUGIN_VERSION', '1.0.0' );
define( 'STM_PLUGIN_FILE', __FILE__ );
define( 'STM_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'STM_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once STM_PLUGIN_PATH . 'includes/class-stm-post-type.php';
require_once STM_PLUGIN_PATH . 'includes/class-stm-meta-boxes.php';
require_once STM_PLUGIN_PATH . 'includes/class-stm-shortcode.php';

class Student_Manager_Plugin {
    public function __construct() {
        add_action( 'init', array( $this, 'load_textdomain' ) );
        add_action( 'wp_enqueue_scripts', array( $this, 'register_assets' ) );

        new STM_Post_Type();
        new STM_Meta_Boxes();
        new STM_Shortcode();
    }

    public function load_textdomain() {
        load_plugin_textdomain( 'student-manager', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
    }

    public function register_assets() {
        wp_enqueue_style(
            'student-manager-style',
            STM_PLUGIN_URL . 'assets/css/student-manager.css',
            array(),
            time()
        );
    }
}

function stm_activate_plugin() {
    $post_type = new STM_Post_Type();
    $post_type->register_post_type();
    flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'stm_activate_plugin' );

function stm_deactivate_plugin() {
    flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'stm_deactivate_plugin' );

new Student_Manager_Plugin();