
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
