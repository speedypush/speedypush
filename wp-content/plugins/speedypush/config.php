<?php

// Make sure we don't expose any info if called directly
if (!function_exists('add_action')) {
    _e('Hi there! It is a plugin, not much I can do when called directly.');
    exit;
}

define('WP_ADMIN_DIR', SpeedyHelpers::getAdminDir());
define('GCM_URL', 'https://fcm.googleapis.com/fcm/send');
define('FIREFOX_URL', 'https://updates.push.services.mozilla.com/wpush/v1');
define('SPEEDY_MINIMUM_WP_VERSION', '3.2');
define('SPEEDY_PLUGIN_URL', plugin_dir_url(__FILE__));

// default settings group
$speedy = array();

// notification settings
$speedy['notification'] = array(
    'sp_notification_icon_url' => SPEEDY_PLUGIN_URL . 'assets/images/empty-80.png',
    'sp_notification_src_url' => SPEEDY_PLUGIN_URL . 'assets/images/default-80-white.png',
    'sp_notification_title' => __('Default notification title'),
    'sp_notification_description' => __('Default notification message'),
    'sp_notification_url' => site_url()
);

// general settings
$speedy['sp_general'] = array(
    'sp_registrationType' => 0,
    'sp_welcomePush' => 0,
    'sp_template' => 1,
    'sp_overlay' => 1,
    'sp_overlayTime' => 5000,
    'sp_helpMessages' => 1,
    'sp_gaEvent' => 0,
    'sp_debugMode' => 0,
    'sp_isLoad' => 0,
    'sp_pushSendingType' => 0,
    'sp_registrationAllowTime' => 365,
    'sp_registrationDisallowTime' => 2,
    'sp_accessLevel' => 'manage_options',
    'sp_isScroll' => 0,
    'sp_scroll' => 75
);

// welcome notification settings
$speedy['sp_welcome'] = array(
    'icon' => SPEEDY_PLUGIN_URL . 'assets/images/empty-80.png',
    'src' => SPEEDY_PLUGIN_URL . 'assets/images/default-80-white.png',
    'title' => __('Welcome notification title'),
    'description' => __('Welcome notification message'),
    'tag' => '',
    'url' => site_url()
);

// gcm settings
$speedy['sp_gcm'] = array(
    'sp_gcm_project_name' => '',
    'sp_gcm_sender_id' => '',
    'sp_gcm_api_key' => ''
);

// statistics log types (Not recommended to change!)
$statTypes = array(
    'impression' => 1,
    'click' => 2,
    'engage' => 3,
    'sales' => 4,
    'revenue' => 5,
    'registration' => 11,
    'native' => 12,
    'native-allow' => 13,
    'native-disallow' => 14,
    'custom' => 15,
    'custom-allow' => 16,
    'custom-disallow' => 17
);
