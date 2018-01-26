<?php
/**
 * @package speedypush
 *
 * Plugin Name: Speedy Push
 * Plugin URI: http://speedypush.com
 * Description: Speedy Push is a browser notification plugin developed for Wordpress & Woocommerce.
 * Version: 2.0.0
 * Author: speedypush
 * Author URI: http://speedypush.com
 * License: GPLv2 or later
 * Text Domain: speedypush
 */

// Make sure we don't expose any info if called directly
if (!function_exists('add_action')) {
    _e('Hi there! It is a plugin, not much I can do when called directly.');
    exit;
}

define('SPEEDY_VERSION', '2.0.0');
define('WP_BASE_DIR', ABSPATH); // If you changed base path, you should change ABSPATH to your own!
define('WP_BASE_URL', site_url('/'));
define('SPEEDY_PLUGIN_DIR', plugin_dir_path(__FILE__));

require_once(SPEEDY_PLUGIN_DIR . 'classes/helpers.php');  // Firstly initialize
require_once(SPEEDY_PLUGIN_DIR . 'config.php');
require_once(SPEEDY_PLUGIN_DIR . 'classes/speedy.php');

add_action('plugins_loaded', array('SpeedyHelpers', 'loadTextDomain'));

if (class_exists("Speedy")) {
    Speedy::init();
    add_action('sendLater', array('Speedy', 'pushSchedule'));
}

if (is_admin()) { // If admin is logged in administration panel

    require_once(SPEEDY_PLUGIN_DIR . 'config.admin.php');
    require_once(SPEEDY_PLUGIN_DIR . 'classes/pages.php');
    require_once(SPEEDY_PLUGIN_DIR . 'classes/admin.php');
    require_once(SPEEDY_PLUGIN_DIR . 'classes/widgets.php');
    
    if (class_exists("SpeedyAdmin")) {
        register_activation_hook(__FILE__, array('SpeedyAdmin', 'pluginActivation'));
        register_deactivation_hook(__FILE__, array('SpeedyAdmin', 'pluginDeactivation'));
        add_action('init', array('SpeedyAdmin', 'init'));
    }
    
    if (class_exists("SpeedyWidgets")) {
        add_action('init', array('SpeedyWidgets', 'init'));
    }
}