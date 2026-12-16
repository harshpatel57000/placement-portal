<?php

/**
 * Plugin Name: Placement Portal Core
 * Plugin URI: https://example.com
 * Description: Core functionality for the Placement Portal website.
 * Version: 1.0.0
 * Author: Harsh Patel
 * Text Domain: placement-portal-core
 */

//========= PREVENT DIRECT ACCESS =========//

if (!defined('ABSPATH')) {
    exit;
}


//========= DEFINE PLUGIN CONSTANTS =========//

define('PP_VERSION', '1.0.0');

define('PP_PLUGIN_DIR', plugin_dir_path(__FILE__));

define('PP_PLUGIN_URL', plugin_dir_url(__FILE__));


//========= LOAD PLUGIN FILES =========//

require_once PP_PLUGIN_DIR . 'includes/database.php';

require_once PP_PLUGIN_DIR . 'includes/roles.php';

require_once PP_PLUGIN_DIR . 'includes/student-registration.php';

require_once PP_PLUGIN_DIR . 'includes/student-login.php';

require_once PP_PLUGIN_DIR . 'includes/student-dashboard.php';

//========= PLUGIN ACTIVATION =========//

function pp_activate_plugin() {

    pp_create_database_tables();

    pp_create_user_roles();

}

register_activation_hook(
    __FILE__,
    'pp_activate_plugin'
);


//========= PLUGIN DEACTIVATION =========//

function pp_deactivate_plugin() {

    // Temporary cleanup can be performed here.

}

register_deactivation_hook(
    __FILE__,
    'pp_deactivate_plugin'
);