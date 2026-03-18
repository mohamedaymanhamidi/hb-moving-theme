<?php

function hb_moving_theme_setup() {

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');

    register_nav_menus(array(
        'primary' => __('Primary Menu', 'hb-moving')
    ));
}

add_action('after_setup_theme', 'hb_moving_theme_setup');


function hb_moving_enqueue_assets() {

    wp_enqueue_style(
        'hb-main-style',
        get_template_directory_uri() . '/assets/css/main.css',
        array(),
        time()
    );

    wp_enqueue_script(
        'hb-main-js',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        time(),
        true
    );
}

add_action('wp_enqueue_scripts', 'hb_moving_enqueue_assets');