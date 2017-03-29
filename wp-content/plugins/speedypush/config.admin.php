<?php

// Make sure we don't expose any info if called directly
if (!function_exists('add_action')) {
    _e('Hi there! It is a plugin, not much I can do when called directly.');
    exit;
}

// listing settings for pages
$speedy['limit'] = array(
    'pagination' => 10,
    'title' => 100,
    'content' => 300,
    'subscription' => 30,
    'p256dh' => 25,
    'startDate' => strtotime('-3 months')
);

// registration settings
$speedy['sp_registration'] = array(
    'sp_registration_image_url' => SPEEDY_PLUGIN_URL . 'assets/images/default-100.png',
    'sp_registration_title' => __('Default subscription title'),
    'sp_registration_description' => __('Default subscription message'),
    'sp_registration_disallow' => __('Later'),
    'sp_registration_allow' => __('Allow'),
    'sp_registration_position' => 'topCenter'
);

// statistics chart options
$chartOptions = array(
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
);
