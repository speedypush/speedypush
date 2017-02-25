<?php

//update settings after saved
if (@$_GET['settings-updated']) {
    SpeedyAdmin::updateManifestJsonFile();
}

$setting = SpeedyHelpers::getSetting('sp_general');
$setting = ($setting && $setting->value != null) ? json_decode($setting->value) : null;

if ($setting && SpeedyHelpers::getOption('sp_registrationType', $setting) == '2') {
    $arrayPages = ['general' => 'General', 'registration' => 'Custom Registration', 'firebase' => 'Firebase'];
    $arrayIcons = ['general' => 'fa fa-cog', 'registration' => 'fa fa-magic', 'firebase' => 'fa-cloud'];
} else {
    $arrayPages = ['general' => 'General', 'firebase' => 'Firebase'];
    $arrayIcons = ['general' => 'fa fa-cog', 'firebase' => 'fa-cloud'];
}

$colorScheme = 'danger';
$activeTab = (isset($_GET['tab']) && isset($arrayPages[$_GET['tab']]) ? $_GET['tab'] : "general");
$page_title = __('Settings');
$page_link = 'speedy-settings';
$page_dir = 'settings';
