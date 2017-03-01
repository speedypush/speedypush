<?php

$arrayPages = ['new-push' => 'New Push', 'existing-post-push' => 'Existing Posts & Products'];
$arrayIcons = ['new-push' => 'fa-plus', 'existing-post-push' => 'fa-external-link'];
$colorScheme = 'success';
$activeTab = (isset($_GET['tab']) && isset($arrayPages[$_GET['tab']]) ? $_GET['tab'] : 'new-push');
$page_title = __('New Push');
$page_link = 'speedy-new';
$page_dir = 'newpush';
$status = array_search($activeTab, array_keys($arrayPages));

$url = '<a href="' . site_url() . '">' . __('registration screen') . '</a>';
$message = sprintf(__('Firstly, you should subscribe via %s to get notifications!'), $url);

if (!empty($_POST)) {
    
    if (get_option('sp_pushSendingType') == '1' && !extension_loaded('gmp')) {
        
        SpeedyAdmin::addMessage(
            __('<p>Push notifications could not be sent via Payload.</p>
                <p>Please install gmp package.</p>
                <p><code>sudo apt-get install php5-gmp</code><p>or</p><code>apt-get install php7.0-gmp</code></p>'
            ), 'noShow notice-error'
        );
    } else {
        
        global $wpdb;
        $hours = $_POST['hours'];
        $minutes = $_POST['minutes'];
        $ttl = (isset($_POST['ttl']) && $_POST['ttl'] > 0 && $_POST['ttl'] <= 360) ? $_POST['ttl'] : 360;
        $createdAt = SpeedyHelpers::getDateNow();
        $scheduleTime = date('Y-m-d H:i:00', strtotime($createdAt . " +$hours hours +$minutes minutes"));
        $status = ($scheduleTime > $createdAt) ? 2 : 1;
        $table = $wpdb->prefix . 'speedy_pushes';
    
        $result = SpeedyHelpers::addSetting('sp_testPush', '');
        
        if ($result) {
    
            $query = "INSERT INTO $table (title, description, url, image, send_type, ttl, scheduled_at, updated_at, created_at, ip, status)
                        VALUES 
                      (%s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s)";
        
            $insert = $wpdb->query(
                $wpdb->prepare(
                    $query,
                    $_POST['title'],
                    $_POST['description'],
                    $_POST['url'],
                    $_POST['image'],
                    (get_option('sp_pushSendingType') == '1' ? 1 : 0), // 0- non-payload / 1- payload
                    $ttl,
                    $scheduleTime,
                    $createdAt,
                    $createdAt,
                    SpeedyHelpers::getIp(),
                    $status // 0- completed / 1- send in progress / 2- scheduled
                )
            );
        
            $pushId = $wpdb->insert_id;
        
            if ($_POST['sendTime'] == 'schedule' && $status == 2) {
        
                $minutes = ($hours * 60) + $minutes;
                SpeedyAdmin::sendSchedulePush($pushId, $minutes);
        
                SpeedyAdmin::addMessage(__('Scheduled push campaign is successfully saved.'), 'noShow notice-success');
            } else {
        
                if (get_option('sp_pushSendingType') == '1') {
                    SpeedyAdmin::sendPayloadPush($pushId, $ttl);
                } else {
                    SpeedyAdmin::sendPush($pushId);
                }
        
                SpeedyAdmin::addMessage(__('All notifications sent successfully.'), 'noShow notice-success');
            }
        }
    }
}
