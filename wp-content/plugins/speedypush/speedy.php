<?php
/**
 * @package speedypush
 *
 * /*
 * Plugin Name: Speedy Push
 * Plugin URI: http://speedypush.com/
 * Description: It is a conversion tool in order to increase conversion rate. (up-to-date)
 * Version: 1.0
 * Author: speedypush
 * Author URI: http://speedypush.com
 * License: GPLv2 or later
 * Text Domain: speedypush
 */

// Make sure we don't expose any info if called directly
if (!function_exists('add_action')) {
    echo __('Hi there! It is a plugin, not much I can do when called directly.');
    exit;
}

define('WP_BASE_DIR', ABSPATH);
define('WP_ADMIN_DIR', WP_BASE_DIR . 'wp-admin/');

define('SPEEDY_VERSION', '1.0');
define('SPEEDY_MINIMUM_WP_VERSION', '3.2');
define('SPEEDY_PLUGIN_URL', plugin_dir_url(__FILE__));
define('SPEEDY_PLUGIN_DIR', plugin_dir_path(__FILE__));

require_once(SPEEDY_PLUGIN_DIR . 'class.helpers.php');
add_action('plugins_loaded', array('Helpers', 'loadTextDomain'));

require_once(SPEEDY_PLUGIN_DIR . 'config.php');
require_once(SPEEDY_PLUGIN_DIR . 'class.speedy.php');

if (class_exists("Speedy")) {
    Speedy::init();
    add_action('sendLater', array('Speedy', 'pushSchedule'));
}

if (is_admin()) { //If admin is loged in administration panel
    require_once(SPEEDY_PLUGIN_DIR . 'class.admin.php');
    if (class_exists("Admin")) {
        register_activation_hook(__FILE__, array('Admin', 'pluginActivation'));
        register_deactivation_hook(__FILE__, array('Admin', 'pluginDeactivation'));
        add_action('init', array('Admin', 'init'));
    }

    require_once(SPEEDY_PLUGIN_DIR . 'class.widgets.php');
    if (class_exists("Widgets")) {
        add_action('init', array('Widgets', 'init'));
    }
}
