<?php

global $speedy_default_settings;

//update settings after saved
if (@$_GET['settings-updated']) {
    Admin::checkManifestJson();
}

if(get_option('sp_registrationType')=="2"){
    $arrayPages = ['general' => 'General', 'registration' => 'Custom Registration', 'gcm' => 'GCM'];
}else{
    $arrayPages = ['general' => 'General', 'gcm' => 'GCM'];
}

$colorScheme = 'danger';
$activeTab = (isset($_GET['tab']) && isset($arrayPages[$_GET['tab']]) ? $_GET['tab'] : "general");
$page_title = __('Settings');
$page_link = 'speedy-settings';
$page_dir = 'settings';

