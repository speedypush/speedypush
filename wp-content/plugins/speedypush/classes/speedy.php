<?php

if (!class_exists('Speedy')) {

    class Speedy
    {
        private static $initiated = false;

        private function __construct()
        {
            $this->initHooks();
        }

        public static function init()
        {
            if (self::$initiated == null) {
                self::$initiated = new self();
            }

            return self::$initiated;
        }

        /**
         * Initializes hooks
         */
        private function initHooks()
        {
            add_action('init', array($this, 'getPushContent'));
            add_action('wp_ajax_saveSubscription', array($this, 'saveSubscription'));
            add_action('wp_ajax_nopriv_saveSubscription', array($this, 'saveSubscription'));
            add_action('wp_ajax_saveStats', array($this, 'saveStats'));
            add_action('wp_ajax_nopriv_saveStats', array($this, 'saveStats'));
            add_action('wp_head', array($this, 'addHeader'));
            add_action('wp_print_scripts', array($this, 'getScriptsAndStyles'));
            add_action('woocommerce_thankyou', array($this, 'woocommerceSalesComplete'));
            add_action('wp_footer', array($this, 'addFooter'));
        }

        /**
         * Schedule push sender method
         * @param null $pushId
         */
        public function pushSchedule($pushId = null)
        {
            if ($pushId > 0) {

                global $wpdb;
                $table = $wpdb->prefix . 'speedy_pushes';

                $query = "SELECT * FROM $table WHERE id = %d AND status = %s LIMIT 1";
                $push = $wpdb->get_row($wpdb->prepare($query, $pushId, '2'));

                if ($push && $push->scheduled_at <= SpeedyHelpers::getDateNow()) {

                    require_once(SPEEDY_PLUGIN_DIR . 'classes/admin.php');

                    if ($push->send_type == 1) {
                        SpeedyAdmin::sendPayloadPush($pushId, $push->ttl, true);
                    } else {
                        SpeedyAdmin::sendPush($pushId, true);
                    }
                }
            }
        }

        /**
         * Check welcome notification for subscriber
         * @param $subsId
         * @return int
         */
        public static function checkWelcomePush($subsId)
        {
            $result = 0;
            $spGeneral = SpeedyHelpers::getSettingOptions();
            $welcome = SpeedyHelpers::getOption('sp_welcomePush', $spGeneral);
            
            if ($welcome == '1') {
                
                require_once(SPEEDY_PLUGIN_DIR . 'classes/admin.php');
                
                $sendingType = SpeedyHelpers::getOption('sp_pushSendingType', $spGeneral);
                $result = SpeedyAdmin::sendWelcomePush($subsId, $sendingType);
            }
            
            return $result;
        }
        

        /**
         * Ajax save registration tokens
         */
        public function saveSubscription()
        {
            $response['status'] = 0;
            $response['message'] = 'unsuccessful';
            $subscriptionData = isset($_POST['subscriptionData']) ? $_POST['subscriptionData'] : null;
            $subscriptionStats = isset($_POST['subscriptionStats']) ? $_POST['subscriptionStats'] : null;

            if ($subscriptionData) {

                global $wpdb;
                $subs = json_decode(rawurldecode($subscriptionData));
                $subsId = $subs->subscriptionId;
                $authId = $subs->authId;
                $p256dh = $subs->p256dh;
                $browser = ($subs->browser == 'Firefox') ? 'fi' : 'ch';
                $ip = SpeedyHelpers::getIp();
                $createdAt = SpeedyHelpers::getDateNow();
                $table = $wpdb->prefix . 'speedy_subscribers';

                if ($subs->subsId > 0) {

                    $query = "SELECT id, subscription_id, auth_id, p256dh, token_status 
                              FROM $table WHERE id = %d LIMIT 1";
                    $token = $wpdb->get_row($wpdb->prepare($query, $subs->subsId));
                } else {

                    $query = "SELECT id, subscription_id, auth_id, p256dh, token_status 
                              FROM $table WHERE subscription_id = %s LIMIT 1";
                    $token = $wpdb->get_row($wpdb->prepare($query, $subsId));
                }

                if (!$token) {

                    $query = "INSERT INTO $table (subscription_id, auth_id, p256dh, browser, updated_at, created_at, ip)
                                VALUES
                              (%s, %s, %s, %s, %s, %s, %s)";
                    $result = $wpdb->query($wpdb->prepare($query, $subsId, $authId, $p256dh, $browser, $createdAt, $createdAt, $ip));

                    $subscriptionId = $wpdb->insert_id;

                    if ($result) {

                        if ($subscriptionStats) {
                            $response['subsStat'] = self::setSubscriptionStats($subscriptionStats, true);
                        }
                        
                        $response['welcome'] = self::checkWelcomePush($subscriptionId);
                        $response['status'] = 1;
                        $response['message'] = 'successful';
                        $response['subsId'] = $subscriptionId;
                    }
                } elseif ($token->subscription_id != $subsId || $token->auth_id != $authId || $token->p256dh != $p256dh || $token->token_status < 2) {

                    $query = "UPDATE $table SET
                                  subscription_id = %s,
                                  auth_id = %s,
                                  p256dh = %s,
                                  token_status = %s,
                                  browser = %s,
                                  ip = %s,
                                  updated_at = %s
                                WHERE id = %d LIMIT 1";
                    $result = $wpdb->query($wpdb->prepare($query, $subsId, $authId, $p256dh, '2', $browser, $ip, $createdAt, $token->id));

                    if ($result) {
                        $response['status'] = 1;
                        $response['message'] = 'successful';
                        $response['subsId'] = $token->id;
                    }
                } else {

                    $response['subsId'] = $token->id;
                }
            } elseif ($subscriptionStats) {

                $response['subsStat'] = self::setSubscriptionStats($subscriptionStats);
            }

            echo json_encode($response);
            wp_die();
        }

        /**
         * Ajax save registration statistics
         * @param $subscriptionStats
         * @param bool $isRegistration
         * @return bool|false|int|mixed
         */
        private static function setSubscriptionStats($subscriptionStats, $isRegistration = false)
        {
            global $statTypes;
            $result = 0;
            $stats = json_decode(rawurldecode($subscriptionStats));
            if ($isRegistration) {
                $stats[] = 'registration';
            }

            if ($stats) {

                foreach ($stats as $log) {
                    $logType = $statTypes[$log];

                    $stat = array(
                        'pushId' => 0,
                        'logType' => $logType,
                        'log' => $log,
                        'count' => 1,
                        'date' => SpeedyHelpers::getDateNow(),
                        'ip' => SpeedyHelpers::getIp()
                    );

                    $result = self::statActions($stat);
                }
            }

            return ($result) ? $log : $result;
        }

        /**
         * Ajax save push statistics
         */
        public function saveStats()
        {
            global $statTypes;
            $result = false;
            $response['status'] = 0;
            $response['message'] = 'unsuccessful';
            $stats = isset($_POST['stats']) ? $_POST['stats'] : null;

            if ($stats) {

                $stats = json_decode(rawurldecode($stats));
                $spend = (isset($stats->spend)) ? (($stats->spend > 360) ? 360 : $stats->spend) : 0;
                $orderId = (isset($stats->orderId) && $stats->orderId > 0) ? $stats->orderId : null;

                if ($stats->subsId > 0) {

                    foreach ($stats->logs as $pushId => $logs) {
                        foreach ($logs as $log) {
                            $logType = $statTypes[$log];

                            if ($pushId > 0) {

                                $stat = array(
                                    'pushId' => $pushId,
                                    'subsId' => $stats->subsId,
                                    'orderId' => $orderId,
                                    'referrer' => $stats->referrer,
                                    'logType' => $logType,
                                    'log' => $log,
                                    'logRevenue' => (in_array($log, array('sales', 'revenue'))) ? $statTypes['revenue'] : null,
                                    'count' => 1,
                                    'spend' => $spend,
                                    'date' => SpeedyHelpers::getDateNow(),
                                    'ip' => SpeedyHelpers::getIp()
                                );

                                $result = self::statActions($stat);
                            }
                        }
                    }
                }

                if ($result) {
                    $response['status'] = 1;
                    $response['message'] = 'successful';
                    $response['pushId'] = $pushId;
                    $response['type'] = $log;
                }
            }

            echo json_encode($response);
            wp_die();
        }

        /**
         * Push statistic data control
         * @param $stat
         * @return bool|false|int
         */
        public static function statActions($stat)
        {
            $result = false;

            if ($stat['log'] == 'impression') { // impression

                $result = self::saveStatLogs($stat);
                if ($result) {
                    self::increaseDailyLogs($stat);
                }
            } elseif (in_array($stat['log'], array('click', 'engage', 'landing'))) { // none sales

                $result = self::saveStatLogs($stat);
                if ($result) {
                    self::increaseDailyLogs($stat);
                    self::increaseSubscription($stat);
                }
            } elseif (in_array($stat['log'], array('sales', 'revenue'))) { // sales & revenue

                $products = self::setWoocommerceSales($stat);
                if ($products) {
                    if (self::saveSalesLogs($products)) {
                        if (self::increaseSubscription($products)) {
                            if (self::increaseDailyLogs($products)) {
                                $products['count'] = $products['totalPrice'];
                                $products['logType'] = $products['logRevenue'];
                                $result = self::increaseDailyLogs($products);
                            }
                        }
                    }
                }
            } elseif (in_array($stat['log'], array('registration', 'native', 'native-allow', 'native-disallow', 'custom', 'custom-allow', 'custom-disallow'))) { // registration

                $result = self::increaseDailyLogs($stat);
            }

            return $result;
        }

        /**
         * Database save stat logs
         * @param $stat
         * @return false|int
         */
        private static function saveStatLogs($stat)
        {
            global $wpdb;

            if (in_array($stat['log'], array('impression', 'click'))) {

                $table = $wpdb->prefix . 'speedy_stat_logs';
                $query = "INSERT INTO $table (push_Id, subs_id, log_type, log_count, created_at, ip)
                            VALUES
                          (%d, %s, %d, %d, %s, %s)";
                $result = $wpdb->query(
                    $wpdb->prepare(
                        $query,
                        $stat['pushId'],
                        $stat['subsId'],
                        $stat['logType'],
                        $stat['count'],
                        $stat['date'],
                        $stat['ip']
                    )
                );
            } else {

                $table = $wpdb->prefix . 'speedy_visit_logs';
                $query = "INSERT INTO $table (push_Id, subs_id, log_type, referrer, created_at, ip)
                            VALUES
                          (%d, %s, %d, %s, %s, %s)";
                $result = $wpdb->query(
                    $wpdb->prepare(
                        $query,
                        $stat['pushId'],
                        $stat['subsId'],
                        $stat['logType'],
                        $stat['referrer'],
                        $stat['date'],
                        $stat['ip']
                    )
                );
            }

            return $result;
        }

        /**
         * Database save sales logs
         * @param $products
         * @return false|int
         */
        private static function saveSalesLogs($products)
        {
            global $wpdb;
            $table = $wpdb->prefix . 'speedy_sales_logs';

            $query = "INSERT INTO $table (push_Id, subs_id, order_id, log_type, cart_amount, cart_item_count, cart_items, created_at, ip)
                        VALUES
                      (%d, %d, %d, %d, %d, %d, %s, %s, %s)";
            $result = $wpdb->query(
                $wpdb->prepare(
                    $query,
                    $products['pushId'],
                    $products['subsId'],
                    $products['orderId'],
                    $products['logType'],
                    $products['totalPrice'],
                    $products['totalQuantity'],
                    $products['items'],
                    $products['date'],
                    $products['ip']
                )
            );

            return $result;
        }

        /**
         * Database save total logs
         * @param $stat
         * @return false|int
         */
        private static function increaseDailyLogs($stat)
        {
            global $wpdb;
            $logDate = substr($stat['date'], 0, 10);
            $table = $wpdb->prefix . 'speedy_total_logs';

            $query = "SELECT * FROM $table WHERE push_id = %d AND log_type = %d AND log_date = %s LIMIT 1";
            $dateStat = $wpdb->get_row($wpdb->prepare($query, $stat['pushId'], $stat['logType'], $logDate));

            if ($dateStat) {

                $totalCount = $dateStat->total_count + $stat['count'];
                $query = "UPDATE $table SET total_count = %d, updated_at = %s WHERE push_id = %d AND log_type = %d AND log_date = %s LIMIT 1";
                $result = $wpdb->query($wpdb->prepare($query, $totalCount, $stat['date'], $stat['pushId'], $stat['logType'], $logDate));
            } else {

                $query = "INSERT INTO $table (push_Id, log_type, total_count, log_date, updated_at)
                            VALUES
                          (%d, %d, %d, %s, %s)";
                $result = $wpdb->query($wpdb->prepare($query, $stat['pushId'], $stat['logType'], $stat['count'], $logDate, $stat['date']));
            }

            return $result;
        }

        /**
         * Update segmentation for register user
         * @param $stat
         * @return bool|false|int
         */
        public static function increaseSubscription($stat)
        {
            global $wpdb;
            $result = false;
            $table = $wpdb->prefix . 'speedy_subscribers';

            switch ($stat['log']) {
                case 'impression':
                    $query = "UPDATE $table SET
                          total_push = total_push + %d,
                          token_status = token_status - %d,
                          updated_at = %s
                      WHERE id = %d LIMIT 1";
                    $result = $wpdb->query($wpdb->prepare($query, $stat['count'], $stat['status'], $stat['date'], $stat['subsId']));
                    break;
                case 'click':
                    $query = "UPDATE $table SET
                          total_click = total_click + %d,
                          last_interaction = %s,
                          updated_at = %s
                      WHERE id = %d LIMIT 1";
                    $result = $wpdb->query($wpdb->prepare($query, $stat['count'], $stat['date'], $stat['date'], $stat['subsId']));
                    break;
                case 'engage':
                    $query = "UPDATE $table SET
                          total_engage = total_engage + %d,
                          total_spend = total_spend + %d,
                          last_interaction = %s,
                          updated_at = %s
                      WHERE id = %d LIMIT 1";
                    $result = $wpdb->query($wpdb->prepare($query, $stat['count'], $stat['spend'], $stat['date'], $stat['date'], $stat['subsId']));
                    break;
                case 'sales':
                    $query = "UPDATE $table SET
                          total_sales = total_sales + %d,
                          total_revenue = total_revenue + %d,
                          last_interaction = %s,
                          updated_at = %s
                      WHERE id = %d LIMIT 1";
                    $result = $wpdb->query($wpdb->prepare($query, $stat['count'], $stat['totalPrice'], $stat['date'], $stat['date'], $stat['subsId']));
                    break;
            }

            return $result;
        }

        /*
         * Initialize js and css files
         */
        public function getScriptsAndStyles()
        {
            $spGeneral = SpeedyHelpers::getSettingOptions();
            $type = SpeedyHelpers::getOption('sp_registrationType', $spGeneral);

			wp_enqueue_script('partner-js', 'http://localhost/speedypush/wp-content/plugins/versus/partner.js', array('jquery'), SPEEDY_VERSION, true);
			wp_enqueue_script('versus-js', 'http://localhost/speedypush/wp-content/plugins/versus/versus.js', array('jquery'), SPEEDY_VERSION, true);
				
            if ($type > 0) {

                $template = SpeedyHelpers::getOption('sp_template', $spGeneral);
                $isPanel = (is_admin()) ? 1 : 0;

                wp_register_script('speedy-js', SPEEDY_PLUGIN_URL . 'assets/js/speedy.min.js', array('jquery'), SPEEDY_VERSION, true);

                if (!$isPanel) {
                    wp_enqueue_style('speedy-css', SPEEDY_PLUGIN_URL . 'assets/css/speedy.template-' . $template . '.min.css', array(), SPEEDY_VERSION);
                    wp_enqueue_style('custom-registration-css', SPEEDY_PLUGIN_URL . 'assets/css/speedy.custom.registration.css', array(), (SPEEDY_VERSION . rand(999, 9999)));
                }

                $options = array(
                    'version' => SPEEDY_VERSION,
                    'ajaxUrl' => admin_url('admin-ajax.php'),
                    'swUrl' => site_url('/') . 'sw.js',
                    'isTest' => 0,
                    'isPanel' => $isPanel,
                    'type' => $type,
                    'isLoad' => SpeedyHelpers::getOption('sp_isLoad', $spGeneral),
                    'isScroll' => SpeedyHelpers::getOption('sp_isScroll', $spGeneral),
                    'scroll' => SpeedyHelpers::getOption('sp_scroll', $spGeneral),
                    'debug' => SpeedyHelpers::getOption('sp_debugMode', $spGeneral),
                    'overlay' => SpeedyHelpers::getOption('sp_overlay', $spGeneral),
                    'overlayTime' => SpeedyHelpers::getOption('sp_overlayTime', $spGeneral),
                    'gaEvent' => SpeedyHelpers::getOption('sp_gaEvent', $spGeneral),
                    'allowTime' => SpeedyHelpers::getOption('sp_registrationAllowTime', $spGeneral),
                    'disallowTime' => SpeedyHelpers::getOption('sp_registrationDisallowTime', $spGeneral)
                );

                wp_localize_script('speedy-js', 'speedy_options', $options);
                wp_enqueue_script('speedy-js');
            }
        }

        /**
         * Add manifest.json file to header
         */
        public static function addHeader()
        {
            SpeedyHelpers::setManifestJsonFile();
        }

        /*
         * Add custom registration window
         */
        public function addFooter()
        {
            require_once(SPEEDY_PLUGIN_DIR . 'views/templates/_registration_template.php');
        }

        /**
         * Get push notification data by id
         * @param $pushId
         * @return mixed
         */
        public static function getPushData($pushId)
        {
            global $wpdb;
            global $speedy;
            $push = false;
            $notification = $speedy['sp_notification'];
            $table = $wpdb->prefix . 'speedy_pushes';

            if ($pushId > 0) {

                $query = "SELECT * FROM $table WHERE id = %d LIMIT 1";
                $push = $wpdb->get_row($wpdb->prepare($query, $pushId));
            }

            if (!$push) {

                $query = "SELECT * FROM $table ORDER BY id DESC LIMIT 1";
                $push = $wpdb->get_row($query);
            }

            $pushId = ($push) ? $push->id : $pushId;
            $url = ($push) ? $push->url : $notification['url'];
            $urlValidate = parse_url($url, PHP_URL_QUERY);
            $url = ($urlValidate) ? ($url . '&speedyPushId=' . $pushId) : ($url . '?speedyPushId=' . $pushId);

            $data['notification'] = array(
                'title' => ($push) ? stripslashes($push->title) : $notification['title'],
                'description' => ($push) ? stripslashes($push->description) : $notification['description'],
                'icon' => ($push) ? $push->image : $notification['icon'],
                'tag' => 'tag_' . $pushId,
                'url' => $url,
                'status' => ($push) ? $push->status : 0
            );

            return $data;
        }

        /**
         * Get test push notification content from service worker
         * @return bool
         */
        public static function getPushTestData()
        {
            global $wpdb;
            $json = false;
            $ttl = date('Y-m-d H:i:s', strtotime('-10 seconds')); // Test push time limit (10 seconds)
            $table = $wpdb->prefix . 'speedy_settings';
            
            $query = "SELECT id, name, value FROM $table 
                    WHERE status = %s AND updated_at > %s AND name IN ('sp_welcome', 'sp_testPush') 
                    ORDER BY name ASC LIMIT 1";
            $data = $wpdb->get_row($wpdb->prepare($query, '1', $ttl));
            
            if ($data && $data->value != null) {

                $query = "UPDATE $table SET status = %s WHERE id = %s LIMIT 1";
                $result = $wpdb->query($wpdb->prepare($query, '0', $data->id));

                $notification = json_decode($data->value);
                $notification->title = stripslashes($notification->title);
                $notification->description = stripslashes($notification->description);
                $json['notification'] = $notification;
            }
            
            return $json;
        }

        /**
         * Get push notification content from service worker
         */
        public function getPushContent()
        {
            if (isset($_GET['pushId']) && !empty($_GET['pushId'])) {

                $pushId = $_GET['pushId'];
                $pushData = false;
                
                if (!($pushId > 0)) {
                    $pushData = self::getPushTestData();
                }
                
                if (!$pushData) {
                    $pushData = self::getPushData($pushId);
                }

                header('Content-Type: application/json');
                echo json_encode($pushData);
                exit;
            }
        }

        /**
         * Add order id for sales statistic
         * @param $orderId
         */
        public function woocommerceSalesComplete($orderId)
        {
            echo "<script type='text/javascript'>var speedy_orderId = '$orderId';</script>";
        }

        /**
         * Push sales statistic data control
         * @param $products
         * @return array
         */
        private static function setWoocommerceSales($products)
        {
            if ($products['orderId'] != null) {

                $totalPrice = 0;
                $totalQuantity = 0;

                $order = new WC_Order($products['orderId']);
                $items = $order->get_items();

                if ($items) {

                    foreach ($items as $product) {
                        $productId = $product['product_id'];
                        $quantity = $product['qty'];
                        $productDetail = new WC_Product($productId);

                        if ($productDetail) {

                            $price = $productDetail->get_price();
                            $totalPrice += ($quantity * $price);
                            $totalQuantity += $quantity;

                            $products['totalPrice'] = $totalPrice;
                            $products['totalQuantity'] = $totalQuantity;
                            $items[] = array(
                                'productId' => $productId,
                                'name' => $product['name'],
                                'quantity' => $quantity,
                                'price' => $price
                            );
                            $products['items'] = json_encode($items);
                        }
                    }
                } else {

                    $products = array();
                }
            } else {

                $products = array();
            }

            return $products;
        }

    }

}
