<?php

$arrayPages = ['active-subscribers' => 'Active Subscribers', 'passive-subscribers' => 'Passive Subscribers'];
$arrayIcons = ['active-subscribers' => 'fa-user', 'passive-subscribers' => 'fa-user-times'];
$activeTab = (isset($_GET['tab']) && isset($arrayPages[$_GET['tab']]) ? $_GET['tab'] : 'active-subscribers');
$colorScheme = 'default speedy-default';
$page_title = __('Subscribers');
$page_link = 'speedy-subscribers';
$page_dir = 'subscribers';

if (!empty($_GET['id'])) {

    global $wpdb;
    $id = $_GET['id'];
    $status = ($activeTab == 'active-subscribers') ? 0 : 1;
    $updatedAt = SpeedyHelpers::getDateNow();
    $table = $wpdb->prefix . 'speedy_subscribers';

    $query = "UPDATE $table SET status = %s, updated_at = %s WHERE id = %d";
    $update = $wpdb->query($wpdb->prepare($query, $status, $updatedAt, $id));
}
