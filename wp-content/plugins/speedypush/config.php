<?php

// Make sure we don't expose any info if called directly
if (!function_exists('add_action')) {
    echo __('Hi there! It is a plugin, not much I can do when called directly.');
    exit;
}

define('GCM_URL', 'https://fcm.googleapis.com/fcm/send');
define('SPEEDY_PAGINATION_LIMIT', 10);
define('SPEEDY_STAT_TYPE', json_encode(
    array(
        'impression' => 1,
        'click' => 2,
        'engage' => 3,
        'sales' => 4,
        'revenue' => 5,
        'registration' => 11,
        'default' => 12,
        'default-allow' => 13,
        'default-disallow' => 14,
        'custom' => 15,
        'custom-allow' => 16,
        'custom-disallow' => 17
    )
));

//default user settings
define('SPEEDY_DEFAULT_TITLE', 'Default title');
define('SPEEDY_DEFAULT_DESCRIPTION', 'Default message');
define('SPEEDY_DEFAULT_ICON', '//speedypush.com/sospeedy/dog.jpg');
define('SPEEDY_DEFAULT_URL', 'https://speedypush.com/sospeedy/');

//default settings group
$sp = [];

// general settings
$sp['general'] = [
    'sp_registrationType' => 1,
    'sp_pushSendMethod' => 0,
    'sp_overlay' => 1,
    'sp_cookieExpireTime' => 2,
    'sp_statistic' => 1,
    'sp_debugMode' => 1,
];

//registration settings
$sp['registration'] = [
    'sp_registration_image_url' => SPEEDY_PLUGIN_URL . 'assets/images/default-64.png',
    'sp_registration_title' => __('Subscribe to Push Messaging'),
    'sp_registration_description' => __('Do we already have a push message subscription?'),
    'sp_registration_disallow' => __('Later'),
    'sp_registration_allow' => __('Allow'),
    'sp_registration_position' => 'topCenter',
];

//gcm settings
$sp['gcm'] = array(
    'sp_gcm_project_name' => '',
    'sp_gcm_sender_id' => '',
    'sp_gcm_api_key' => '',
);

// statistics chart options
$chart_options = [
    1 => [
        'label' => "Impression",
        'fill' => false,
        'backgroundColor' => "#f1c40f",
        'borderColor' => "#f1c40f",
        'data' => []
    ],
    2 => [
        'label' => "Click",
        'fill' => false,
        'backgroundColor' => "#3498db",
        'borderColor' => "#3498db",
        'data' => []
    ],
    3 => [
        'label' => "Engage",
        'fill' => false,
        'backgroundColor' => "#a52a2a",
        'borderColor' => "#a52a2a",
        'data' => []
    ],
    4 => [
        'label' => "Sales",
        'fill' => false,
        'backgroundColor' => "#008000",
        'borderColor' => "#008000",
        'data' => []
    ],
    5 => [
        'label' => "Revenue",
        'fill' => false,
        'backgroundColor' => "#4b0082",
        'borderColor' => "#4b0082",
        'data' => []
    ]
];
