<?php

if ($_POST) {
    SpeedyAdmin::updateStaticFiles();
    $type = (isset($_POST['type'])) ? $_POST['type'] : null;
    SpeedyAdmin::updateSettings($type);
    SpeedyAdmin::updateLoadStatus();

    if ($type == 'sp_general') {
        $posTypes = isset($_POST['sp_customPostTypes']) ? $_POST['sp_customPostTypes'] : SpeedyPages::getDefaultPostTypes(true);
        SpeedyHelpers::addSetting('sp_customPostTypes', json_encode($posTypes));
    }

    if ($type != 'sp_general' && isset($_POST['sp_registrationType'])) {
        $setting = SpeedyHelpers::getSettingOptions();
        $registrationType = ($_POST['sp_registrationType'] > 2) ? $_POST['sp_registrationType'] : 2;
        $setting['sp_registrationType'] = $registrationType;
        SpeedyHelpers::addSetting('sp_general', json_encode($setting));
    }
}

$setting = SpeedyHelpers::getSettingOptions();
$registrationType = SpeedyHelpers::getOption('sp_registrationType', $setting);
$registrationType = ($registrationType > 1 && isset($_GET['template'])) ? $_GET['template'] : $registrationType;

if ($setting && $registrationType >= 2) {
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
