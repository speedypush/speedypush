<?php

if ($_POST) {
    $type = (isset($_POST['type'])) ? $_POST['type'] : null;
    SpeedyPages::updateSettings($type);
    SpeedyAdmin::updateStaticFiles();
    SpeedyPages::updateLoadStatus();

    if ($type == 'sp_general') {
        $posTypes = isset($_POST['sp_customPostTypes']) ? $_POST['sp_customPostTypes'] : SpeedyPages::getDefaultPostTypes(true);
        SpeedyHelpers::addSetting('sp_customPostTypes', json_encode($posTypes));
    }

    if ($type == 'sp_registration') {
        $setting = SpeedyHelpers::getSettingOptions();
        $setting['sp_template'] = isset($_POST['sp_template']) ? $_POST['sp_template'] : SpeedyHelpers::getDefaultOption('sp_template');
        $setting['sp_isScroll'] = isset($_POST['sp_isScroll']) ? $_POST['sp_isScroll'] : SpeedyHelpers::getDefaultOption('sp_isScroll');
        $setting['sp_scroll'] = isset($_POST['sp_scroll']) ? $_POST['sp_scroll'] : SpeedyHelpers::getDefaultOption('sp_scroll');
        SpeedyHelpers::addSetting('sp_general', json_encode($setting));
    }
}

$setting = SpeedyHelpers::getSettingOptionsWithDefault('sp_general', true);
$registrationType = $setting['sp_registrationType'];
$welcomePush = $setting['sp_welcomePush'];
$template = $setting['sp_template'];
$template = (isset($_GET['template'])) ? $_GET['template'] : $template;

$arrayPages = array('general' => 'General', 'registration' => 'Custom Registration', 'welcome' => 'Welcome Message', 'firebase' => 'Firebase');
$arrayIcons = array('general' => 'fa fa-cog', 'registration' => 'fa fa-magic', 'welcome' => 'fa fa-paper-plane', 'firebase' => 'fa fa-cloud');
if ($registrationType != 2) {
    unset($arrayPages['registration']);
    unset($arrayIcons['registration']);
}
if ($welcomePush != 1) {
    unset($arrayPages['welcome']);
    unset($arrayIcons['welcome']);
}

$colorScheme = 'danger';
$activeTab = (isset($_GET['tab']) && isset($arrayPages[$_GET['tab']]) ? $_GET['tab'] : "general");
$page_title = __('Settings');
$page_link = 'speedy-settings';
$page_dir = 'settings';
