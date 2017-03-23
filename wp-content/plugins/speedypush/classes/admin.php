<?php

if (!class_exists("SpeedyAdmin")) {

    class SpeedyAdmin
    {
        private static $initiated = false;

        public static function init()
        {
            if (!self::$initiated) {
                self::initHooks();
            }
        }

        /**
         * Initializes hooks
         */
        private static function initHooks()
        {
            self::$initiated = true;

            add_action('admin_menu', array('SpeedyAdmin', 'speedyPluginMenu'));
            add_action('admin_init', array('SpeedyAdmin', 'registerSettings'));
            add_action('wp_ajax_ajaxAdmin', array('SpeedyAdmin', 'ajaxAdmin'));
            add_action('wp_ajax_sendTestPush', array('SpeedyAdmin', 'sendTestPush'));
            
            if (SpeedyHelpers::isPluginPage()) {
                add_action('admin_head', array('SpeedyAdmin', 'addHeader'));
                add_action('admin_enqueue_scripts', array('SpeedyAdmin', 'getScriptsAndStyles'));
            }

            if (!SpeedyHelpers::checkManifestJsonFile()) {
                add_action('admin_notices', array('SpeedyAdmin', 'messageSettingsError'));
            }
        }

        /**
         * Ajax admin direction method
         */
        public static function ajaxAdmin()
        {
            global $speedy;
            $startDate = date('Y-m-d', $speedy['limit']['startDate']);
            $endDate = date('Y-m-d');

            $params = array(
                'status' => (isset($_POST['status']) ? $_POST['status'] : 0),
                'log_type' => (isset($_POST['log_type']) ? $_POST['log_type'] : false),
                'start_date' => (isset($_POST['start_date']) ? $_POST['start_date'] : $startDate),
                'end_date' => (isset($_POST['end_date']) ? $_POST['end_date'] : $endDate),
                'start' => (isset($_POST['start']) ? $_POST['start'] : 0),
                'limit' => (isset($_POST['length']) ? $_POST['length'] : $speedy['limit']['pagination']),
                'draw' => (isset($_POST['draw']) ? $_POST['draw'] : 1),
                'search' => (isset($_POST['search']['value']) ? $_POST['search']['value'] : false),
                'order' => (isset($_POST['order'][0]['dir']) ? $_POST['order'][0]['dir'] : 'ASC'),
                'method' => (isset($_POST['method']) ? $_POST['method'] : false)
            );

            $result = array(
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'draw' => $params['draw'],
                'data' => []
            );

            $methods = array('getPushes', 'getExistingPosts', 'getSubscriptions', 'getStats');

            if (in_array($params['method'], $methods)) {
                $method = $params['method'];
                $result = self::$method($params, $result);
            }

            echo json_encode($result);
            wp_die();
        }

        /**
         * Add manifest.json file to header
         */
        public static function addHeader()
        {
            SpeedyHelpers::setManifestJsonFile();
        }

        /*
         * Initialize js and css files
         */
        public static function getScriptsAndStyles()
        {
            $spGeneral = SpeedyHelpers::getSettingOptions();
            $template = SpeedyHelpers::getOption('sp_template', $spGeneral);
            $template = (isset($_GET['template'])) ? $_GET['template'] : $template;
            
            wp_enqueue_style('speedy-css', SPEEDY_PLUGIN_URL . 'assets/css/speedy.template-' . $template . '.css', array(), SPEEDY_VERSION);
            wp_enqueue_style('admin-css', SPEEDY_PLUGIN_URL . 'assets/css/speedy.admin.css', array(), SPEEDY_VERSION);
            wp_enqueue_style('colorpicker-css', SPEEDY_PLUGIN_URL . 'assets/library/colorpicker/css/colorpicker.css', array(), SPEEDY_VERSION);
            wp_enqueue_style('font-awesome-css', SPEEDY_PLUGIN_URL . 'assets/library/fontawesome/css/font-awesome.min.css', array(), SPEEDY_VERSION);
            wp_enqueue_style('bootstrap-css', SPEEDY_PLUGIN_URL . 'assets/library/bootstrap/css/bootstrap.min.css', array(), SPEEDY_VERSION);
            wp_enqueue_style('daterangepicker-css', SPEEDY_PLUGIN_URL . 'assets/library/daterangepicker/daterangepicker.css', array(), SPEEDY_VERSION);
            wp_enqueue_style('dataTables-bootstrap-css', SPEEDY_PLUGIN_URL . 'assets/library/datatables/css/dataTables.bootstrap.min.css', array(), SPEEDY_VERSION);
            wp_enqueue_style('sweetalert-css', SPEEDY_PLUGIN_URL . 'assets/library/sweetalert/sweetalert.css', array(), SPEEDY_VERSION);
            wp_enqueue_style('custom-registration-css', SPEEDY_PLUGIN_URL . 'assets/css/speedy.custom.registration.css', array(), (SPEEDY_VERSION . rand(999, 9999)));

            wp_enqueue_script('bootstrap-js', SPEEDY_PLUGIN_URL . 'assets/library/bootstrap/js/bootstrap.min.js', array('jquery'), SPEEDY_VERSION);
            wp_enqueue_script('colorpicker-js', SPEEDY_PLUGIN_URL . 'assets/library/colorpicker/js/colorpicker.js', array('jquery'), SPEEDY_VERSION);
            wp_enqueue_script('chart-js', SPEEDY_PLUGIN_URL . 'assets/library/chartjs/Chart.min.js', array('jquery'), SPEEDY_VERSION);
            wp_enqueue_script('moment-js', SPEEDY_PLUGIN_URL . 'assets/library/momentjs/moment.min.js', array('jquery'), SPEEDY_VERSION);
            wp_enqueue_script('daterangepicker-js', SPEEDY_PLUGIN_URL . 'assets/library/daterangepicker/daterangepicker.js', array('jquery'), SPEEDY_VERSION);
            wp_enqueue_script('dataTables-js', SPEEDY_PLUGIN_URL . 'assets/library/datatables/js/jquery.dataTables.min.js', array('jquery'), SPEEDY_VERSION);
            wp_enqueue_script('dataTables-bootstrap-js', SPEEDY_PLUGIN_URL . 'assets/library/datatables/js/dataTables.bootstrap.min.js', array('jquery'), SPEEDY_VERSION);
            wp_enqueue_script('validate-js', SPEEDY_PLUGIN_URL . 'assets/library/validate/jquery.validate.min.js', array('jquery'), SPEEDY_VERSION);
            wp_enqueue_script('maskedinput-js', SPEEDY_PLUGIN_URL . 'assets/library/maskedinput/jquery.maskedinput.js', array('jquery'), SPEEDY_VERSION);
            wp_enqueue_script('limit-js', SPEEDY_PLUGIN_URL . 'assets/library/limitjs/jQuery.limit.js', array('jquery'), SPEEDY_VERSION);
            wp_enqueue_script('sweetalert-js', SPEEDY_PLUGIN_URL . 'assets/library/sweetalert/sweetalert.min.js', array('jquery'), SPEEDY_VERSION);
            wp_enqueue_script('caret-js', SPEEDY_PLUGIN_URL . 'assets/library/caret/jquery.caret.min.js', array('jquery'), SPEEDY_VERSION);
            wp_enqueue_script('admin-js', SPEEDY_PLUGIN_URL . 'assets/js/speedy.admin.js', array('jquery'), SPEEDY_VERSION);
        }

        /**
         * Add menu list to panel
         */
        public static function speedyPluginMenu()
        {
            global $menu;
            $spGeneral = SpeedyHelpers::getSettingOptions();
            $access = SpeedyHelpers::getOption('sp_accessLevel', $spGeneral);

            $menu['45.1'] = array('', 'read', 'separator-speedy', '', 'wp-menu-separator');

            add_menu_page('Speedy', 'Speedy', $access, 'speedy-plugin', array('SpeedyAdmin', 'pageWelcome'), 'dashicons-image-rotate', '45.2');
            add_submenu_page('speedy-plugin', 'New Push', 'New Push', $access, 'speedy-new', array('SpeedyAdmin', 'pageNewPush'));
            add_submenu_page('speedy-plugin', 'Pushes', 'Pushes', $access, 'speedy-pushes', array('SpeedyAdmin', 'pagePushes'));
            add_submenu_page('speedy-plugin', 'Statistics', 'Statistics', $access, 'speedy-statistics', array('SpeedyAdmin', 'pageStatistics'));
            add_submenu_page('speedy-plugin', 'Subscribers', 'Subscribers', $access, 'speedy-subscribers', array('SpeedyAdmin', 'pageSubscribers'));
            add_submenu_page('speedy-plugin', 'Settings', 'Settings', $access, 'speedy-settings', array('SpeedyAdmin', 'pageSettings'));
        }

        /**
         * Welcome page
         */
        public static function pageWelcome()
        {
            $path = SPEEDY_PLUGIN_DIR . 'views/';

            require_once $path . 'index.php';
            require_once $path . 'components/_footer.php';
        }

        /**
         * New push page
         */
        public static function pageNewPush()
        {
            update_option('thumbnail_size_w', 160);
            update_option('thumbnail_size_h', 160);
            update_option('thumbnail_crop', 1);
            wp_enqueue_media();

            $path = SPEEDY_PLUGIN_DIR . 'views/';

            require_once $path . 'newpush.php';
            require_once $path . 'components/_body_tabs.php';
            require_once $path . 'components/_footer.php';

        }

        /**
         * Pushes page (Existing pushes)
         */
        public static function pagePushes()
        {
            $path = SPEEDY_PLUGIN_DIR . 'views/';

            require_once $path . 'pushes.php';
            require_once $path . 'components/_body_tabs.php';
            require_once $path . 'components/_footer.php';
        }

        /**
         * Statistics page
         */
        public static function pageStatistics()
        {
            $path = SPEEDY_PLUGIN_DIR . 'views/';

            require_once $path . 'statistics.php';
            require_once $path . 'components/_body_tabs.php';
            require_once $path . 'components/_footer.php';
        }

        /**
         * Subscribers page
         */
        public static function pageSubscribers()
        {
            $path = SPEEDY_PLUGIN_DIR . 'views/';

            require_once $path . 'subscribers.php';
            require_once $path . 'components/_body_tabs.php';
            require_once $path . 'components/_footer.php';
        }

        /**
         * Settings page
         */
        public static function pageSettings()
        {
            wp_enqueue_media();

            $path = SPEEDY_PLUGIN_DIR . 'views/';

            require_once $path . 'settings.php';
            require_once $path . 'components/_body_tabs.php';
            require_once $path . 'components/_footer.php';
        }

        /**
         * Initialize settings parameters
         */
        public static function registerSettings()
        {
            global $speedy;

            foreach ($speedy as $key => $values) {
                foreach ($values as $setting => $val) {
                    register_setting('sp_setting_' . $key, $setting);
                }
            }
        }

        /**
         * Get existing posts and woocommence products
         * @param array $params
         * @param array $result
         * @return array
         */
        public static function getExistingPosts($params, $result)
        {
            global $wpdb;
            global $speedy;
            $postTypes = SpeedyPages::getStringPostTypes();
            $search = $params['search'];
            $start = $params['start'];
            $limit = $params['limit'];
            $order = $params['order'];

            $query = "SELECT COUNT(*) FROM $wpdb->posts 
                WHERE post_status = 'publish' AND post_type IN ($postTypes)" .
                ($search ? " AND (post_title LIKE '%$search%' OR post_content LIKE '%$search%')" : '');
            $result['recordsFiltered'] = $wpdb->get_var($query);

            $result['recordsTotal'] = (!$search) ? $result['recordsFiltered'] :
                $wpdb->get_var("SELECT COUNT(*) FROM $wpdb->posts 
                WHERE post_status = 'publish' AND post_type IN ($postTypes)");

            $query = "SELECT * FROM $wpdb->posts 
                WHERE post_status = 'publish' AND post_type IN ($postTypes)" .
                ($search ? " AND (post_title LIKE '%$search%' OR post_content LIKE '%$search%')" : '') .
                " ORDER BY id $order LIMIT $start, $limit";
            $posts = $wpdb->get_results($query);

            if ($posts) {

                global $post;

                foreach ($posts as $post) {
                    $result['data'][] = array(
                        'id' => $post->ID,
                        'image' => (has_post_thumbnail() ? get_the_post_thumbnail(null, 'thumbnail', '') : ''),
                        'title' => SpeedyPages::stringLimiter($post->post_title, $speedy['limit']['title'], '...'),
                        'description' => SpeedyPages::stringLimiter($post->post_content, $speedy['limit']['content'], '...'),
                        'url' => get_permalink($post),
                        'date' => date('d M H:i', strtotime($post->post_date)),
                        'action' => '<button class="button create-push page-title-action">' . __('Create Push') . '</button>'
                    );
                }
            }

            return $result;
        }

        /**
         * Get existing pushes
         * @param array $params
         * @param array $result
         * @param null $id
         * @return array
         */
        public static function getPushes($params, $result, $id = null)
        {
            global $wpdb;
            $status = $params['status'];
            $search = $params['search'];
            $start = $params['start'];
            $limit = $params['limit'];
            $order = $params['order'];
            $table = $wpdb->prefix . 'speedy_pushes';

            $query = "SELECT COUNT(id) FROM $table WHERE status = '$status'" .
                ($id ? " AND id = $id" : '') .
                ($search ? " AND (title LIKE '%$search%' OR description LIKE '%$search%' OR url LIKE '%$search%')" : '');
            $result['recordsFiltered'] = $wpdb->get_var($query);

            $result['recordsTotal'] = (!$search) ? $result['recordsFiltered'] :
                $wpdb->get_var("SELECT COUNT(id) FROM $table WHERE status = '$status'");

            $query = "SELECT * FROM $table WHERE status = '$status'" .
                ($id ? " AND id = $id" : '') .
                ($search ? " AND (title LIKE '%$search%' OR description LIKE '%$search%' OR url LIKE '%$search%')" : '') .
                " ORDER BY id $order LIMIT $start, $limit";
            $pushes = $wpdb->get_results($query);

            if ($pushes) {

                $urlNew = 'admin.php?page=speedy-new&id=';
                $urlSchedule = 'admin.php?page=speedy-pushes&tab=scheduled&id=';

                foreach ($pushes as $push) {

                    $rawData = array(
                        'id' => $push->id,
                        'image' => ($push->image != '' ? '<img src="' . $push->image . '" />' : ''),
                        'title' => stripslashes($push->title),
                        'description' => stripslashes($push->description),
                        'url' => $push->url,
                        'date' => date('d M H:i', strtotime($push->scheduled_at)),
                        'action' => ''
                    );

                    if ($id != null) {
                        $rawData['src'] = $push->image;
                    }

                    if ($status == '0') {
                        $url = $urlNew . $push->id;
                        $rawData['action'] = '<a href="' . $url . '" class="button">' . __('Create Push') . '</a>';
                    } elseif ($status == '2') {
                        $url = "'" . $urlSchedule . $push->id . "'";
                        $rawData['action'] = '<button onclick="return speedyAdmin.redirect(' . $url . ');" class="button">' . __('Cancel Push') . '</button>';
                    }

                    $result['data'][] = $rawData;
                }
            }

            return $result;
        }

        /**
         * Get subscriptions
         * @param array $params
         * @param array $result
         * @return array
         */
        public static function getSubscriptions($params, $result)
        {
            global $wpdb;
            global $speedy;
            $status = $params['status'];
            $search = $params['search'];
            $start = $params['start'];
            $limit = $params['limit'];
            $order = $params['order'];
            $table = $wpdb->prefix . 'speedy_subscribers';

            $query = "SELECT COUNT(id) FROM $table WHERE status = '$status'" .
                ($search ? " AND (subscription_id LIKE '%$search%')" : '');
            $result['recordsFiltered'] = $wpdb->get_var($query);

            $result['recordsTotal'] = (!$search) ? $result['recordsFiltered'] :
                $wpdb->get_var("SELECT COUNT(id) FROM $table WHERE status = '$status'");

            $query = "SELECT * FROM $table WHERE status = '$status'" .
                ($search ? " AND (subscription_id LIKE '%$search%')" : '') .
                " ORDER BY id $order LIMIT $start, $limit";
            $subscriptions = $wpdb->get_results($query);

            if ($subscriptions) {

                $btn = ($status) ? __('Passive') : __('Activate');
                $url = 'admin.php?page=speedy-subscribers&tab=' . ($status ? 'active' : 'passive') . '-subscribers&id=';

                foreach ($subscriptions as $subscription) {
                    $result['data'][] = array(
                        'id' => $subscription->id,
                        'subscription_id' => SpeedyPages::stringLimiter($subscription->subscription_id, $speedy['limit']['subscription'], '...'),
                        'auth_id' => $subscription->auth_id,
                        'p256dh' => SpeedyPages::stringLimiter($subscription->p256dh, $speedy['limit']['p256dh'], '...'),
                        'date' => date('d M H:i', strtotime($subscription->created_at)),
                        'action' => '<a href="' . $url . $subscription->id . '" class="button">' . $btn . '</a>'
                    );
                }
            }

            return $result;
        }

        /**
         * Get total statistic logs
         * @param array $params
         * @param array $result
         * @return array
         */
        public static function getStats($params, $result)
        {
            global $wpdb;
            $search = $params['search'];
            $start = $params['start'];
            $limit = $params['limit'];
            $order = $params['order'];
            $tablePushes = $wpdb->prefix . 'speedy_pushes';
            $tableTotal = $wpdb->prefix . 'speedy_total_logs';

            $query = "SELECT COUNT(id) FROM $tablePushes" .
                ($search ? " WHERE (title LIKE '%$search%')" : '');
            $result['recordsFiltered'] = $wpdb->get_var($query);

            $result['recordsTotal'] = (!$search) ? $result['recordsFiltered'] :
                $wpdb->get_var("SELECT COUNT(id) FROM $tablePushes");

            $query = "SELECT id, title, scheduled_at FROM $tablePushes" .
                ($search ? " WHERE (title LIKE '%$search%')" : '') .
                " ORDER BY id $order LIMIT $start, $limit";
            $pushes = $wpdb->get_results($query);

            if ($pushes) {

                $pushIds = array();
                $logData = array();

                foreach ($pushes as $push) {
                    $pushIds[] = $push->id;
                }

                if ($pushIds) {
                    $pushIds = implode(',', $pushIds);
                    $query = "SELECT push_id, log_type, total_count, log_date FROM $tableTotal 
                        WHERE push_id IN ($pushIds) AND (log_type BETWEEN 1 AND 5)
                        ORDER BY push_id ASC, log_date ASC";
                    $logs = $wpdb->get_results($query);
                }

                if ($logs) {
                    foreach ($logs as $log) {
                        $logData[$log->push_id][] = $log;
                    }
                }

                unset($logs);

                $button = '<button class="button showChart">' . __('Show Chart') . '</button>' .
                        '<button class="button closeChart">' . __('Close Chart') . '</button>';

                foreach ($pushes as $push) {

                    $data = (isset($logData[$push->id])) ? $logData[$push->id] : array();
                    $stats = self::setStatisticData($data);
                    $data = '';

                    foreach ($stats['statTypes'] as $statType => $value) {
                        $opt = $stats['chartOptions'][$statType];
                        $opt['data'] = $stats['logs'][$statType];
                        $data .= json_encode($opt) . ',';
                    }

                    $result['data'][] = array(
                        'id' => $push->id,
                        'title' => stripslashes($push->title) .
                            sprintf('<div><span class="stat-time">(%s)</span></div>', date('d M H:i', strtotime($push->scheduled_at))),
                        'Impression' => ($stats['dates']) ? $stats['total']['Impression'] : 0,
                        'Click' => ($stats['dates']) ? $stats['total']['Click'] : 0,
                        'Engage' => ($stats['dates']) ? $stats['total']['Engage'] : 0,
                        'Sales' => ($stats['dates']) ? $stats['total']['Sales'] : 0,
                        'Revenue' => ($stats['dates']) ? $stats['total']['Revenue'] : 0,
                        'CTR' => (($stats['dates']) ? $stats['total']['CTR'] : 0) . '%',
                        'SCR' => (($stats['dates']) ? $stats['total']['SCR'] : 0) . '%',
                        'action' => ($stats['dates']) ? $button : '',
                        'dates' => ($stats['dates']) ? rawurlencode(json_encode($stats['dates'])) : '',
                        'stats' => ($stats['dates']) ? rawurlencode('[' . substr($data, 0, -1) . ']') : ''
                    );
                }
            }

            return $result;
        }

        /**
         * Send push notification by chrome
         * @param $subsId
         * @return array|bool|WP_Error
         */
        public static function sendChromePush($subsId)
        {
            $result = false;
            $gcm = SpeedyHelpers::getSettingOptions('sp_gcm');
            $apiKey = SpeedyHelpers::getOption('sp_gcm_api_key', $gcm);
            
            if ($apiKey != null) {
                
                $fields = array('registration_ids' => $subsId);
                $headers = array(
                    'Authorization' => ' key=' . $apiKey, // Settings GCM api key
                    'Content-Type' => 'application/json'
                );
    
                $result = wp_remote_post(GCM_URL,
                    array(
                        'method' => 'POST',
                        'headers' => $headers,
                        'httpversion' => '1.0',
                        'sslverify' => false,
                        'body' => json_encode($fields)
                    )
                );
            }
            
            return $result;
        }

        /**
         * Send push notification by firefox
         * @param $subsId
         * @return array|WP_Error
         */
        public static function sendFirefoxPush($subsId)
        {
            $endPoint = FIREFOX_URL . '/' . $subsId;

            $result = wp_remote_post($endPoint,
                array(
                    'method' => 'POST',
                    'httpversion' => '1.0',
                    'sslverify' => false,
                )
            );

            return $result;
        }

        /**
         * Send payload push by chrome or firefox
         * @param $subsIds
         * @param $pushData
         * @param int $ttl
         * @return array|bool|WP_Error
         */
        public static function setPayloadPush($subsIds, $pushData, $ttl = 1000)
        {
            $result = false;
            $gcm = SpeedyHelpers::getSettingOptions('sp_gcm');
            $apiKey = SpeedyHelpers::getOption('sp_gcm_api_key', $gcm);
            
            require_once(SPEEDY_PLUGIN_DIR . 'vendor/autoload.php');
            $auth = array('GCM' => $apiKey);
            $webPush = new Minishlink\WebPush\WebPush($auth, array('TTL' => $ttl));
    	    
            foreach ($subsIds as $subscriber) {
            	if ($subscriber['browser'] == 'fi') {
                    $result = self::sendFirefoxPush($subscriber['subscriptionId']);
                } else {
                    $url = GCM_URL . '/' . $subscriber['subscriptionId'];
                    $result = $webPush->sendNotification($url, $pushData, $subscriber['p256dh'], $subscriber['authId'], true);
                }
            }
            
            return $result;
        }

        /**
         * Send default push to subscribers
         * @param null $pushId
         * @param bool $isSchedule
         * @return array|mixed
         */
        public static function sendPush($pushId = null, $isSchedule = false)
        {
            $results = array();
            $isFinish = false;
            $lastId = 0;

            if ($pushId) {

                if ($isSchedule) {
                    self::updatePushStatus($pushId, 1);
                }

                while (!$isFinish) {

                    $subsIds = self::getSubscribers(null, 100, $lastId); // 100 tokens at once

                    if ($subsIds) {

                        $lastId = $subsIds['lastId'];

                        $chrome = isset($subsIds['ch']) ? $subsIds['ch'] : null;
                        $firefox = isset($subsIds['fi']) ? $subsIds['fi'] : null;

                        if ($chrome) {

                            $results = self::sendChromePush($chrome['subsIds']);

                            if ($results && isset($results['body'])) {

                                $result = json_decode($results['body']);
                                if ($result->success) {
                                    self::setImpressionLog($pushId, $result->success);
                                }

                                if (isset($result->results)) {
                                    foreach ($result->results as $key => $value) {
                                        $status = (isset($value->message_id)) ? 0 : 1;
                                        $count = (isset($value->message_id)) ? 1 : 0;
                                        $stat = array(
                                            'log' => 'impression',
                                            'subsId' => $chrome['ids'][$key],
                                            'count' => $count,
                                            'status' => $status,
                                            'date' => SpeedyHelpers::getDateNow()
                                        );
                                        Speedy::increaseSubscription($stat);
                                    }
                                }
                            }
                        }

                        if ($firefox) {

                            $total = 0;
                            foreach ($firefox['subsIds'] as $key => $subsId) {
                                $count = 0;
                                $status = 1;
                                $results = self::sendFirefoxPush($subsId);
                                $code = (isset($results['response']['code'])) ? $results['response']['code'] : 1;
                                if ($code == 201) {
                                    $count = 1;
                                    $status = 0;
                                    $total++;
                                }
                                $stat = array(
                                    'log' => 'impression',
                                    'subsId' => $firefox['ids'][$key],
                                    'count' => $count,
                                    'status' => $status,
                                    'date' => SpeedyHelpers::getDateNow()
                                );
                                Speedy::increaseSubscription($stat);
                            }
                            self::setImpressionLog($pushId, $total);
                        }
                    } else {
                        $isFinish = true;
                    }

                    self::updatePushStatus($pushId, 0);
                }
            }

            return $results;
        }

        /**
         * Send payload push to subscribers
         * @param null $pushId
         * @param int $ttl
         * @param bool $isSchedule
         * @return array
         */
        public static function sendPayloadPush($pushId = null, $ttl = 1296000, $isSchedule = false)
        {
            $results = array();
            $isFinish = false;
            $gcm = SpeedyHelpers::getSettingOptions('sp_gcm');
            $apiKey = SpeedyHelpers::getOption('sp_gcm_api_key', $gcm);
            $lastId = 0;
            $ttl = ($ttl <= 360) ? ($ttl * 3600) : $ttl; // seconds
            $total = 0;

            if ($pushId) {

                $data = Speedy::getPushData($pushId);
                $pushData = json_encode($data['notification']);

                if ($isSchedule) {
                    self::updatePushStatus($pushId, 1);
                }

                require_once(SPEEDY_PLUGIN_DIR . 'vendor/autoload.php');
                $auth = array('GCM' => $apiKey);
                $webPush = new Minishlink\WebPush\WebPush($auth, array('TTL' => $ttl));

                while (!$isFinish) {

                    $subsIds = self::getSubscribers('payload', 100, $lastId); // 100 tokens at once

                    if ($subsIds) {

                        foreach ($subsIds as $subscriber) {

                            $lastId = $subscriber['id'];
                            $status = 1;
                            $count = 0;

                            if ($subscriber['browser'] == 'fi') {

                                $result = self::sendFirefoxPush($subscriber['subscriptionId']);
                                $code = (isset($result['response']['code'])) ? $result['response']['code'] : 1;
                                if ($code == 201) {
                                    $count = 1;
                                    $status = 0;
                                    $total++;
                                }
                            } else {

                                $url = GCM_URL . '/' . $subscriber['subscriptionId'];
                                $result = $webPush->sendNotification($url, $pushData, $subscriber['p256dh'], $subscriber['authId'], true);

                                if (is_bool($result) && $result == 1) {
                                    $count = 1;
                                    $status = 0;
                                    $total++;
                                }
                            }

                            $stat = array(
                                'log' => 'impression',
                                'subsId' => $subscriber['id'],
                                'count' => $count,
                                'status' => $status,
                                'date' => SpeedyHelpers::getDateNow()
                            );
                            Speedy::increaseSubscription($stat);
                        }

                        self::setImpressionLog($pushId, $total);
                    } else {
                        $isFinish = true;
                    }
                }

                $results = self::updatePushStatus($pushId, 0);
            }

            return $results;
        }
        
        /**
         * Common send push notification method for welcome & test
         * @param $subsId
         * @param $pushData
         * @param $sendingType
         * @param $response
         * @return mixed
         */
        public static function sendPushBySubsId($subsId, $pushData, $sendingType, $response)
        {
            if ($sendingType == '1') { // Payload
                    
                $subsIds = self::getSubscribers('payload', 1, 0, $subsId);
            	
            	if ($subsIds) {

                    $result = self::setPayloadPush($subsIds, $pushData);
                    
                    $response['status'] = 1;
                    $response['message'] = 'successful';
            	}
            } else { // Simple
            
                $result = SpeedyHelpers::addSetting('sp_testPush', $pushData);
                if ($result) {
            
                    $subsIds = self::getSubscribers(null, 1, 0, $subsId);
                
                    if ($subsIds) {

                        $chrome = isset($subsIds['ch']) ? $subsIds['ch'] : null;
                        $firefox = isset($subsIds['fi']) ? $subsIds['fi'] : null;

                        if ($chrome) {
                            $result = self::sendChromePush($chrome['subsIds']);
                            $subsId = $chrome['subsIds'];
                        }

                        if ($firefox) {
                            foreach ($firefox['subsIds'] as $subsId) {
                                $result = self::sendFirefoxPush($subsId);
                            }
                        }
                    
                        $response['status'] = 1;
                        $response['message'] = 'successful';
                        $response['subsIds'] = $subsId;
                    }
                }
            }
            
            return $response;
        }

        /**
         * Send test push from admin panel
         */
        public static function sendTestPush()
        {
            $response['status'] = 0;
            $response['message'] = 'unsuccessful';
    
            $subsId = isset($_POST['subsId']) ? $_POST['subsId'] : null;
    
            if ($subsId && $subsId > 0) {

                global $speedy;
                $spGeneral = SpeedyHelpers::getSettingOptions();
                $notification = $speedy['notification'];
                $pushId = rand(9999, 99999);
                
                $url = isset($_POST['url']) ? $_POST['url'] : $notification['sp_notification_url'];
                $urlValidate = parse_url($url, PHP_URL_QUERY);
                $url = ($urlValidate) ? ($url . '&testPushId=' . $pushId) : ($url . '?testPushId=' . $pushId);
    
                $data['notification'] = array(
                    'title' => isset($_POST['title']) ? $_POST['title'] : $notification['sp_notification_title'],
                    'description' => isset($_POST['description']) ? $_POST['description'] : $notification['sp_notification_description'],
                    'icon' => isset($_POST['image']) ? $_POST['image'] : $notification['sp_notification_icon_url'],
                    'tag' => 'tag_test_' . $pushId,
                    'url' => $url
                );
                
                $pushData = json_encode($data['notification']);
                $sendingType = SpeedyHelpers::getOption('sp_pushSendingType', $spGeneral);
                $response = self::sendPushBySubsId($subsId, $pushData, $sendingType, $response);
            }
    
            echo json_encode($response);
            wp_die();
        }

        /**
         * Send welcome notification to new subsciriber
         * @param $subsId
         * @param $sendingType
         * @return int
         */
        public static function sendWelcomePush($subsId, $sendingType)
        {
            global $wpdb;
            $response = array();
            $updatedAt = SpeedyHelpers::getDateNow();
            $table = $wpdb->prefix . 'speedy_settings';
            $type = 'sp_welcome';
            $welcome = SpeedyHelpers::getSettingOptions('sp_welcome', true);
            $pushId = rand(9999, 99999);
        
            $url = SpeedyHelpers::getOption('url', $welcome, $type);
            $urlValidate = parse_url($url, PHP_URL_QUERY);
            $url = ($urlValidate) ? ($url . '&testPushId=' . $pushId) : ($url . '?testPushId=' . $pushId);

            $data['notification'] = array(
                'title' => SpeedyHelpers::getOption('title', $welcome, $type),
                'description' => SpeedyHelpers::getOption('description', $welcome, $type),
                'icon' => SpeedyHelpers::getOption('icon', $welcome, $type),
                'tag' => 'tag_welcome_' . $pushId,
                'url' => $url
            );
            
            $query = "UPDATE $table SET status = %s, updated_at = %s WHERE name = %s LIMIT 1";
            $result = $wpdb->query($wpdb->prepare($query, '1', $updatedAt, $type));
            
            $pushData = json_encode($data['notification']);
            $response = self::sendPushBySubsId($subsId, $pushData, $sendingType, $response);
            
            return ($response) ? 1 : 0;
        }

        /**
         * Send schedule push to subscribers
         * @param null $pushId
         * @param null $minutes
         */
        public static function sendSchedulePush($pushId = null, $minutes = null)
        {
            if ($pushId && $minutes) {
                wp_schedule_single_event((time() + ($minutes * 60)), 'sendLater', array($pushId));
            }
        }

        /**
         * Update push status
         * @param $pushId
         * @param $status
         * @return false|int
         */
        public static function updatePushStatus($pushId, $status)
        {
            global $wpdb;
            $updatedAt = SpeedyHelpers::getDateNow();
            $table = $wpdb->prefix . 'speedy_pushes';

            $query = "UPDATE $table SET status = %d, updated_at = %s WHERE id = %d LIMIT 1";
            $result = $wpdb->query($wpdb->prepare($query, $status, $updatedAt, $pushId));

            return $result;
        }

        /**
         * Update faulty pushes
         * @return mixed
         */
        public static function updateFaultyPushes()
        {
            global $wpdb;
            $updatedAt = date('Y-m-d H:i:s', strtotime('-15 minutes'));
            $table = $wpdb->prefix . 'speedy_pushes';

            $query = "UPDATE $table SET status = %d WHERE scheduled_at < %s AND status != %d";
            $result = $wpdb->query($wpdb->prepare($query, '0', $updatedAt, '0'));

            return $result;
        }

        /**
         * Get subscribers for sending push
         * @param null $type
         * @param int $limit
         * @param int $from
         * @param int $id
         * @return array
         */
        private static function getSubscribers($type = null, $limit = 100, $from = 0, $id = 0)
        {
            global $wpdb;
            $subsIds = array();
            $table = $wpdb->prefix . 'speedy_subscribers';

            if (!$id) {
                
                $query = "SELECT id, subscription_id, auth_id, p256dh, browser FROM $table 
                          WHERE id > $from AND token_status > 0 AND status = 1
                          ORDER BY id ASC LIMIT $limit";
                $subscribers = $wpdb->get_results($query);
            } else {
                
                $query = "SELECT id, subscription_id, auth_id, p256dh, browser FROM $table WHERE id = $id LIMIT 1";
                $subscribers = $wpdb->get_results($query);
            }

            if ($subscribers) {

                foreach ($subscribers as $subscriber) {
                    if ($type == 'payload') {
                        $subsIds[] = array(
                            'id' => $subscriber->id,
                            'subscriptionId' => $subscriber->subscription_id,
                            'authId' => $subscriber->auth_id,
                            'p256dh' => $subscriber->p256dh,
                            'browser' => $subscriber->browser
                        );
                    } else {
                        $subsIds['lastId'] = $subscriber->id;
                        $subsIds[$subscriber->browser]['ids'][] = $subscriber->id;
                        $subsIds[$subscriber->browser]['subsIds'][] = $subscriber->subscription_id;
                    }
                }
            }

            return $subsIds;
        }

        /**
         * Save impression logs
         * @param $pushId
         * @param $total
         * @return false|int
         */
        public static function setImpressionLog($pushId, $total)
        {
            global $statTypes;
            $log = 'impression';
            $logType = $statTypes[$log];
            $stat = array(
                'pushId' => $pushId,
                'subsId' => 0,
                'logType' => $logType,
                'log' => $log,
                'count' => $total,
                'date' => SpeedyHelpers::getDateNow(),
                'ip' => SpeedyHelpers::getIp()
            );

            return Speedy::statActions($stat);
        }

        /**
         * Attached to activate_{ plugin_basename(__FILES__ ) } by register_activation_hook()
         */
        public static function pluginActivation()
        {
            if (version_compare($GLOBALS['wp_version'], SPEEDY_MINIMUM_WP_VERSION, '<')) {
                $message = '<strong>' . sprintf(__('Speedy %s requires WordPress %s or higher.'), SPEEDY_VERSION, SPEEDY_MINIMUM_WP_VERSION) . '</strong>';
                echo $message;
                wp_die();
            } else {
                self::createTables();
                self::createSwFile();
                self::createManifestJsonFile();
                self::createCustomCssFile();
            }
        }

        /**
         * Create file and put content in it
         * @param $content
         * @param $fileDir
         * @param $fileName
         * @return mixed
         */
        public static function copyFile($content, $fileDir, $fileName)
        {
            global $wp_filesystem;

            if (empty($wp_filesystem)) {
                require_once(WP_ADMIN_DIR . 'includes/file.php');
                WP_Filesystem();
            }

            $targetDir = $wp_filesystem->find_folder($fileDir);
            $targetFile = trailingslashit($targetDir) . $fileName;
            $result = $wp_filesystem->put_contents($targetFile, $content, FS_CHMOD_FILE);

            return $result;
        }

        /**
         * Create tables
         */
        public static function createTables()
        {
            global $wpdb;
            $collation = ($wpdb->has_cap('collation')) ? $wpdb->get_charset_collate() : '';
            $tables = array(
                'speedy_settings',
                'speedy_pushes',
                'speedy_subscribers',
                'speedy_stat_logs',
                'speedy_visit_logs',
                'speedy_sales_logs',
                'speedy_total_logs'
            );

            require_once WP_ADMIN_DIR . 'includes/upgrade.php';

            foreach ($tables as $table) {
                $query = file_get_contents(SPEEDY_PLUGIN_DIR . 'sqls/' . $table . '.sql');
                $query = str_replace(array('{wp_prefix}', '{wp_charset}'), array($wpdb->prefix, $collation), $query);
                dbDelta($query);
            }
        }

        /**
         * Update static files
         */
        public static function updateStaticFiles()
        {
            self::createSwFile();
            self::createManifestJsonFile();
        }

        /**
         * Create speedy.custom.registration.css file
         * @param array $customCss
         */
        public static function createCustomCssFile($customCss = [])
        {
            $content = file_get_contents(SPEEDY_PLUGIN_DIR . 'assets/css/source/speedy.custom.registration.css');

            if ($customCss) {
                foreach ($customCss as $custom) {
                    $content = str_replace($custom['replace'], $custom['css'], $content);
                }
            }
            
            self::copyFile($content, SPEEDY_PLUGIN_DIR . 'assets/css/', 'speedy.custom.registration.css');
        }

        /**
         * Create service worker file
         */
        private static function createSwFile()
        {
            $content = file_get_contents(SPEEDY_PLUGIN_DIR . 'assets/js/source/sw.js');
            $content = str_replace('{WP_BASE_URL}', site_url('/'), $content);
            self::copyFile($content, WP_BASE_DIR, 'sw.js');
        }

        /**
         * Create manifest.json file
         */
        public static function createManifestJsonFile()
        {
            $gcm = SpeedyHelpers::getSettingOptions('sp_gcm', true);
            $content = file_get_contents(SPEEDY_PLUGIN_DIR . 'assets/js/source/manifest.json');
            $content = str_replace('{GCM_PROJECT_NAME}', SpeedyHelpers::getOption('sp_gcm_project_name', $gcm, 'sp_gcm'), $content);
            $content = str_replace('{GCM_SENDER_ID}', SpeedyHelpers::getOption('sp_gcm_sender_id', $gcm, 'sp_gcm'), $content);
            self::copyFile($content, SPEEDY_PLUGIN_DIR . 'assets/js/', 'manifest.json');
        }

        /**
         * Removes all connection options
         */
        public static function pluginDeactivation()
        {

        }

        /**
         * Calculate total statistic data
         * @param array $stats
         * @return array
         */
        private static function setStatisticData($stats)
        {
            global $chartOptions;
            $dataHelper = [];
            $datas = [
                'chartOptions' => $chartOptions,
                'dates' => [],
                'statTypes' => [],
                'logs' => [],
            ];

            if ($stats) {

                // log types arrays
                foreach ($chartOptions as $logType => $opt) {
                    $datas['statTypes'][$logType] = 0;
                }

                // dates array
                foreach ($stats as $log) {
                    $date = date('d M', strtotime($log->log_date));
                    if (!isset($dataHelper[$date])) {
                        $dataHelper[$date] = [];
                    }

                    if (!in_array($date, $datas['dates'])) {
                        array_push($datas['dates'], $date);
                    }
                }

                // logs array
                foreach ($stats as $log) {
                    $date = date('d M', strtotime($log->log_date));
                    $dataHelper[$date]['logs'] = $datas['statTypes'];
                }

                // fill log datas
                foreach ($stats as $log) {
                    $date = date('d M', strtotime($log->log_date));
                    $dataHelper[$date]['logs'][$log->log_type] = $log->total_count;
                }

                unset($stats);

                // parse log datas
                foreach ($dataHelper as $date => $logs) {
                    foreach ($logs as $log) {
                        foreach ($log as $logType => $totalCount) {
                            $datas['logs'][$logType][] = $totalCount;
                        }
                    }
                }

                foreach ($chartOptions as $logId => $log) {
                    $datas['total'][$log['label']] = (isset($datas['logs'][$logId])) ? array_sum($datas['logs'][$logId]) : 0;
                }

                $datas['total']['CTR'] = SpeedyPages::getConversionRate($datas['total']['Click'], $datas['total']['Impression']);
                $datas['total']['SCR'] = SpeedyPages::getConversionRate($datas['total']['Sales'], $datas['total']['Impression']);
            }

            return $datas;
        }

        /**
         * Get total statistic data
         * @param bool $startDate
         * @param bool $endDate
         * @return array
         */
        public static function getTotalStatistics($startDate = false, $endDate = false)
        {
            global $wpdb;
            global $speedy;
            $startDate = ($startDate) ? $startDate : date('Y-m-d', $speedy['limit']['startDate']);
            $endDate = ($endDate) ? $endDate : date('Y-m-d');
            $table = $wpdb->prefix . 'speedy_total_logs';

            $query = "SELECT SUM(total_count) as total_count, log_type, log_date FROM $table 
                WHERE (log_date BETWEEN %s AND %s) AND (log_type BETWEEN 1 AND 5)
                GROUP BY log_date, log_type ORDER BY log_date";
            $logs = $wpdb->get_results($wpdb->prepare($query, $startDate, $endDate));

            $total = self::setStatisticData($logs);

            return $total;
        }

        /**
         * Get registration screen statistic data
         * @param bool $startDate
         * @param bool $endDate
         * @return array
         */
        public static function getRegistrationStatistics($startDate = false, $endDate = false)
        {
            global $wpdb;
            global $statTypes;
            $stats = array();
            $table = $wpdb->prefix . 'speedy_total_logs';
            $logs = array('registration', 'native', 'custom');
            
            if ($logs) {
                
                foreach ($logs as $log) {
                    $logType = $statTypes[$log];
                    $query = "SELECT SUM(total_count) as total FROM $table WHERE log_type = $logType" .
                        (($startDate && $endDate) ? " AND (log_date BETWEEN '$startDate' AND '$endDate')" : '');
                    $stats[$log] = $wpdb->get_var($query);
                    $stats['totals'][] = "'" . $stats[$log] . "'";
                    $stats['labels'][] = "'" . ucfirst($log) . "'";
                }
                
                $stats['labels'] = implode(',', $stats['labels']);
                $stats['totals'] = implode(',', $stats['totals']);
                
                $stats['DCR'] = SpeedyPages::getConversionRate($stats['registration'], $stats['native']);
                $stats['CCR'] = SpeedyPages::getConversionRate($stats['registration'], $stats['custom']);
            }

            return $stats;
        }

        /**
         * Settings alert messages
         */
        public static function messageSettingsError()
        {
            $class = 'notice notice-error';
            $url = '<a href="' . admin_url() . 'admin.php?page=speedy-settings&tab=firebase">' . __('Firebase Settings!') . '</a>';
            $message = sprintf(__('Irks! An error has occurred. Please check speedy push %s'), $url);
            printf('<div id="swal" class="%1$s"><p>%2$s</p></div>', $class, $message);
        }

        /**
         * Show messages
         * @param $message
         * @param $class
         */
        public static function addMessage($message, $class)
        {
            printf('<div id="swal" class="%1$s">%2$s</div>', $class, $message);
        }

        /**
         * Update setting for settings pages
         * @param $type
         * @return array|bool
         */
        public static function updateSettings($type)
        {
            global $speedy;
            $data = array();

            foreach ($speedy[$type] as $key => $value) {
                $data[$key] = isset($_POST[$key]) ? $_POST[$key] : $value;
            }

            $result = SpeedyHelpers::addSetting($type, json_encode($data));

            return ($result) ? $data : false;
        }

        /**
         * Update speedy ready to use status
         * @return false|int
         */
        public static function updateLoadStatus()
        {
            $general = SpeedyHelpers::getSettingOptions('sp_general', true);
            $general['sp_isLoad'] = (SpeedyHelpers::checkManifestJsonFile()) ? 1 : 0;
            $result = SpeedyHelpers::addSetting('sp_general', json_encode($general));
            
            return $result;
        }

        /**
         * Update speedy version
         */
        public static function updateVersion()
        {
            global $wpdb;
            global $speedy;

            // Firstly create tables
            self::createTables();

            $settingsTable = $wpdb->prefix . 'speedy_settings';
            $optionsTable = $wpdb->prefix . 'options';

            $query = "SELECT * FROM $settingsTable WHERE name = %s LIMIT 1";
            $version = $wpdb->query($wpdb->prepare($query, 'sp_version'));

            if (!$version) { // Version control

                // Move settings (delete old settings and move speedy_settings table)
                $settings = array();
                $options = array('sp_general', 'sp_registration', 'sp_gcm');

                foreach ($options as $option) {
                    foreach ($speedy[$option] as $key => $value) {
                        $settings[$option][$key] = get_option($key, $value);
                    }
                }

                foreach ($settings as $name => $data) {
                    $json = json_encode($data);
                    $result = SpeedyHelpers::addSetting($name, $json);

                    if ($result) {

                        foreach ($data as $key => $value) {
                            $query = "DELETE FROM $optionsTable WHERE option_name = %s";
                            $wpdb->query($wpdb->prepare($query, $key));
                        }
                    }
                }
            }
            
            // Update speedy load status
            self::updateLoadStatus();

            // Add lastest version
            SpeedyHelpers::addSetting('sp_version', SPEEDY_VERSION);
        }

    }
}
