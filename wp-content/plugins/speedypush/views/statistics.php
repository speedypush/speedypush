<?php

$arrayPages = ['campaign' => 'Campaign Stats', 'registration' => 'Registration Stats', 'total' => 'Total Stats'];
$arrayIcons = ['campaign' => 'fa-bars', 'registration' => 'fa-bar-chart', 'total' => 'fa-line-chart'];
$colorScheme = 'warning speedy-warning';
$activeTab = (isset($_GET['tab']) && isset($arrayPages[$_GET['tab']]) ? $_GET['tab'] : "campaign");
$page_title = __('Campaign Statistics');
$page_link = 'speedy-statistics';
$page_dir = 'statistics';
$setting = SpeedyHelpers::getSettingOptions('sp_general');
