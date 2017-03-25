<?php

$arrayPages = ['new-push' => 'New Push', 'existing-post-push' => 'Existing Posts & Products'];
$arrayIcons = ['new-push' => 'fa-plus', 'existing-post-push' => 'fa-external-link'];
$colorScheme = 'success';
$activeTab = (isset($_GET['tab']) && isset($arrayPages[$_GET['tab']]) ? $_GET['tab'] : 'new-push');
$page_title = __('New Push');
$page_link = 'speedy-new';
$page_dir = 'newpush';
$status = array_search($activeTab, array_keys($arrayPages));
$setting = SpeedyHelpers::getSettingOptions();

if (!empty($_POST)) {

    $sendingType = SpeedyHelpers::getOption('sp_pushSendingType', $setting);

    if ($sendingType == '1' && !extension_loaded('gmp')) {

        SpeedyPages::addMessage(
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
        $scheduleTime = SpeedyHelpers::getDateByTime(($createdAt . " +$hours hours +$minutes minutes"), 'Y-m-d H:i:00');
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
                    ($sendingType == '1' ? 1 : 0), // 0- non-payload / 1- payload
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

                SpeedyPages::addMessage(__('Scheduled push campaign is successfully saved.'), 'noShow notice-success');
            } else {
        
                if ($sendingType == '1') {
                    SpeedyAdmin::sendPayloadPush($pushId, $ttl);
                } else {
                    SpeedyAdmin::sendPush($pushId);
                }

                SpeedyPages::addMessage(__('All notifications sent successfully.'), 'noShow notice-success');
            }
        }
    }
}

SpeedyPages::addMessage(
    __('<p>Push notifications could not be sent via Payload.</p>
                <p>Please install gmp package.</p>
                <p><code>sudo apt-get install php5-gmp</code><p>or</p><code>apt-get install php7.0-gmp</code></p>'
    ), 'noShow notice-payload-error'
);