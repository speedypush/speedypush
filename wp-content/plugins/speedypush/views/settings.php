<?php

if ($_POST) {
    SpeedyAdmin::updateStaticFiles();
    $type = (isset($_POST['type'])) ? $_POST['type'] : null;
    SpeedyAdmin::updateSettings($type);
    SpeedyAdmin::updateLoadStatus();
}

$setting = SpeedyHelpers::getSettingOptions('sp_general');
$registrationType = SpeedyHelpers::getOption('sp_registrationType', $setting);

if ($setting && $registrationType > 1) {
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
