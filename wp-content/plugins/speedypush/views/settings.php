<?php

global $speedy_default_settings;

//update settings after saved
if (@$_GET['settings-updated']) {
    Admin::checkManifestJson();
}

if (get_option('sp_registrationType') == '2') {
    $arrayPages = ['general' => 'General', 'registration' => 'Custom Registration', 'firebase' => 'Firebase'];
} else {
    $arrayPages = ['general' => 'General', 'firebase' => 'Firebase'];
}

$colorScheme = 'danger';
$activeTab = (isset($_GET['tab']) && isset($arrayPages[$_GET['tab']]) ? $_GET['tab'] : "general");
$page_title = __('Settings');
$page_link = 'speedy-settings';
$page_dir = 'settings';

