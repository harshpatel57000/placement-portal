
<?php

//========= LOAD THEME CSS =========//

function placement_portal_enqueue_styles() {

    wp_enqueue_style(
        'placement-portal-style',
        get_stylesheet_uri(),
        array(),
        '1.0'
    );

}

add_action('wp_enqueue_scripts', 'placement_portal_enqueue_styles');

//========= REGISTER NAVIGATION MENU =========//

function placement_portal_register_menus() {

    register_nav_menus(array(

        'primary-menu' => 'Primary Navigation Menu'

    ));

}

add_action('after_setup_theme', 'placement_portal_register_menus');


//========= THEME SUPPORT =========//

function placement_portal_theme_setup() {

    // Enable featured images for posts and pages
    add_theme_support('post-thumbnails');

}

add_action('after_setup_theme', 'placement_portal_theme_setup');