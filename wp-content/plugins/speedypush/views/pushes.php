<?php

$arrayPages = ['processing' => 'Processing', 'scheduled' => 'Scheduled', 'completed' => 'Completed'];
$arrayIcons = ['processing' => 'fa-tasks', 'scheduled' => 'fa-calendar', 'completed' => 'fa-check-square-o'];
$activeTab = (isset($_GET['tab']) && isset($arrayPages[$_GET['tab']]) ? $_GET['tab'] : 'processing');
$colorScheme = 'info';
$page_title = __('Pushes');
$page_link = 'speedy-pushes';
$page_dir = 'campaigns';
SpeedyAdmin::updateFaultyPushes();
