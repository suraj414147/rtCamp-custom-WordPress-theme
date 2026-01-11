<?php
function rtcamp_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'rtcamp_theme_setup');

function rtcamp_enqueue_assets() {
    wp_enqueue_style('rtcamp-style', get_stylesheet_uri());
    wp_enqueue_style('rtcamp-custom', get_template_directory_uri().'/assets/css/custom.css');
}
add_action('wp_enqueue_scripts', 'rtcamp_enqueue_assets');

function rtcamp_register_projects_cpt() {
    register_post_type('projects', array(
        'labels' => array(
            'name' => 'Projects',
            'singular_name' => 'Project'
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title','editor')
    ));
}
add_action('init', 'rtcamp_register_projects_cpt');
