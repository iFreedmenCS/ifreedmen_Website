<?php
/**
 * iFreedmen Theme Functions
 * 
 * @package iFreedmen_Theme
 * @version 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme setup
 */
function ifreedmen_theme_setup() {
    // Add theme support
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    add_theme_support('customize-selective-refresh-widgets');
    add_theme_support('responsive-embeds');
    add_theme_support('editor-styles');
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'ifreedmen-theme'),
        'footer'  => __('Footer Menu', 'ifreedmen-theme'),
    ));
}
add_action('after_setup_theme', 'ifreedmen_theme_setup');

/**
 * Enqueue scripts and styles
 */
function ifreedmen_theme_scripts() {
    wp_enqueue_style('ifreedmen-theme-style', get_stylesheet_uri(), array(), '1.0.0');
    wp_enqueue_script('ifreedmen-theme-script', get_template_directory_uri() . '/js/main.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'ifreedmen_theme_scripts');

/**
 * Register widget area
 */
function ifreedmen_theme_widgets_init() {
    register_sidebar(array(
        'name'          => __('Sidebar', 'ifreedmen-theme'),
        'id'            => 'sidebar-1',
        'description'   => __('Add widgets here to appear in your sidebar.', 'ifreedmen-theme'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ));
}
add_action('widgets_init', 'ifreedmen_theme_widgets_init');

/**
 * Nexter Integration
 */
function ifreedmen_nexter_integration() {
    // Check if Nexter is active
    if (class_exists('Nexter')) {
        // Enable Nexter features
        add_theme_support('nexter-builder');
    }
}
add_action('after_setup_theme', 'ifreedmen_nexter_integration');

/**
 * Custom Post Types for iFreedmen Creative Suites
 */
function ifreedmen_register_post_types() {
    // Portfolio post type
    register_post_type('portfolio', array(
        'labels' => array(
            'name'          => __('Portfolio', 'ifreedmen-theme'),
            'singular_name' => __('Portfolio Item', 'ifreedmen-theme'),
        ),
        'public'       => true,
        'has_archive'  => true,
        'show_in_rest' => true,
        'supports'     => array('title', 'editor', 'thumbnail', 'excerpt'),
        'menu_icon'    => 'dashicons-portfolio',
    ));
}
add_action('init', 'ifreedmen_register_post_types');

/**
 * Git sync helper - Log theme changes
 */
function ifreedmen_log_theme_change($action, $details = '') {
    $log_file = WP_CONTENT_DIR . '/theme-changes.log';
    $timestamp = current_time('mysql');
    $log_entry = sprintf("[%s] %s: %s\n", $timestamp, $action, $details);
    error_log($log_entry, 3, $log_file);
}

/**
 * Hook into customizer save to log changes
 */
function ifreedmen_customizer_save($wp_customize) {
    ifreedmen_log_theme_change('Customizer Save', 'Theme customizer settings updated');
}
add_action('customize_save_after', 'ifreedmen_customizer_save');
