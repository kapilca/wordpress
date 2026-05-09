<?php
/**
 * TechCo Theme Functions
 */

// Enqueue parent and child styles
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('twentytwentyfive-style', get_template_directory_uri() . '/style.css');
    wp_enqueue_style('techco-style', get_stylesheet_directory_uri() . '/style.css', ['twentytwentyfive-style']);
    wp_enqueue_style('techco-main', get_stylesheet_directory_uri() . '/assets/css/main.css', ['techco-style']);
    wp_enqueue_script('techco-js', get_stylesheet_directory_uri() . '/assets/js/main.js', [], '1.0.0', true);
});

// Remove unnecessary emoji scripts
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');

// Clean up head
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wp_shortlink_wp_head');

// Add custom body classes
add_filter('body_class', function ($classes) {
    $classes[] = 'techco';
    return $classes;
});

// Register nav menus
register_nav_menus([
    'primary' => __('Primary Menu', 'techco'),
    'footer'  => __('Footer Menu', 'techco'),
]);
