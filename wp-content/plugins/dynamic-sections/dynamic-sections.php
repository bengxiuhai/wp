<?php
/**
 * Plugin Name: Dynamic Sections
 * Description: 动态板块管理系统 - 在后台添加板块，前端自动展示
 * Version: 1.0.0
 * Author: Your Name
 * Text Domain: dynamic-sections
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// 定义常量
define( 'DYNAMIC_SECTIONS_DIR', plugin_dir_path( __FILE__ ) );
define( 'DYNAMIC_SECTIONS_URL', plugin_dir_url( __FILE__ ) );

// 包含文件
require_once DYNAMIC_SECTIONS_DIR . 'includes/cpt.php';
require_once DYNAMIC_SECTIONS_DIR . 'includes/metabox.php';
require_once DYNAMIC_SECTIONS_DIR . 'includes/api.php';
require_once DYNAMIC_SECTIONS_DIR . 'includes/template-functions.php';

// 激活钩子
register_activation_hook( __FILE__, 'dynamic_sections_activate' );

function dynamic_sections_activate() {
    // 创建自定义文章类型
    dynamic_sections_register_cpt();
    flush_rewrite_rules();
}

// 停用钩子
register_deactivation_hook( __FILE__, 'dynamic_sections_deactivate' );

function dynamic_sections_deactivate() {
    flush_rewrite_rules();
}

// 加载样式和脚本
add_action( 'wp_enqueue_scripts', 'dynamic_sections_enqueue_frontend' );
function dynamic_sections_enqueue_frontend() {
    wp_enqueue_style( 'dynamic-sections', DYNAMIC_SECTIONS_URL . 'assets/css/sections.css' );
}

add_action( 'admin_enqueue_scripts', 'dynamic_sections_enqueue_admin' );
function dynamic_sections_enqueue_admin() {
    wp_enqueue_script( 'dynamic-sections-admin', DYNAMIC_SECTIONS_URL . 'assets/js/admin.js', array( 'jquery' ), '1.0.0', true );
}
?>
