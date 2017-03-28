<?php

if (!class_exists("SpeedyPages")) {

    class SpeedyPages
    {
        /**
         * Emoji list
         * @return array
         */
        public static function getEmojiList()
        {
            $emojiList = array(
                '😃', '😄', '😆', '😅', '😊', '😉', '😋', '😏', '😌', '😁',
                '😀', '😂', '😳', '😍', '😎', '😛', '😜', '😝', '😐', '😑',
                '😮', '😯', '😩', '😫', '😪', '😴', '😵', '😦', '😒', '😠',
                '😡', '😇', '😈', '😤', '😣', '😧', '😓', '😰', '😱', '😲',
                '😞', '😥', '😟', '😨', '😔', '😖', '😕', '😬', '😢', '😭',
                '👏', '👍', '👎', '❤️', '💔', '💕', '💘', '💋', '💑', '👰',
                '🌷', '🚗', '🚌', '🚆', '🚢', '🚕', '🚲', '🍴', '🍳', '🍔',
                '🍕', '🍟', '🍨', '🍩', '🎂', '🍰', '🍫', '🍺', '🍹', '🍸',
                '☕', '🏆', '🎮', '⚽️', '🏀', '🏈', '🎳', '🎱', '🏠', '🏨',
                '🔥', '☀️', '☔️', '☃️', '❄️'
            );
            
            return $emojiList;
        }

        /**
         * Custom registration window default inputs
         * @return array
         */
        public static function getCustomRegistrationDefaultCss()
        {
            $names = array(
                'window' => array('frontend' => '.speedy-registration-notification'),
                'title' => array('frontend' => '.speedy-registration-notification .speedy-registration-notification-title'),
                'description' => array('frontend' => '.speedy-registration-notification .speedy-registration-notification-description'),
                'allow' => array('frontend' => '.speedy-registration-notification .speedy-registration-allow-button'),
                'disallow' => array('frontend' => '.speedy-registration-notification .speedy-registration-disallow-button'),
            );
            
            $customCss = array(
                array('name' => 'Font Color', 'numeric' => false, 'prefix' => '#', 'suffix' => '', 'type' => 'color',
                    'data' => array(
                        null,
                        'font-color-title' => array('name' => $names['title']['frontend'], 'default' => '000000', 'important' => false),
                        'font-color-description' => array('name' => $names['description']['frontend'], 'default' => '000000', 'important' => false),
                        'font-color-allow' => array('name' => $names['allow']['frontend'], 'default' => 'ffffff', 'important' => true),
                        'font-color-disallow' => array('name' => $names['disallow']['frontend'], 'default' => '000000', 'important' => true),
                    )
                ),
                array('name' => 'Border Color', 'numeric' => false, 'prefix' => '#', 'suffix' => '', 'type' => 'border-color',
                    'data' => array(
                        'border-color-window' => array('name' => $names['window']['frontend'], 'default' => 'bababa', 'important' => false),
                        null,
                        null,
                        'border-color-allow' => array('name' => $names['allow']['frontend'], 'default' => '059833', 'important' => false),
                        'border-color-disallow' => array('name' => $names['disallow']['frontend'], 'default' => 'bababa', 'important' => false),
                    )
                ),
                array('name' => 'Background', 'numeric' => false, 'prefix' => '#', 'suffix' => '', 'type' => 'background-color',
                    'data' => array(
                        'background-color-window' => array('name' => $names['window']['frontend'], 'default' => 'fbfbfb', 'important' => false),
                        null,
                        null,
                        'background-color-allow' => array('name' => $names['allow']['frontend'], 'default' => '00C33D', 'important' => true),
                        'background-color-disallow' => array('name' => $names['disallow']['frontend'], 'default' => 'f9f9f9', 'important' => true),
                    )
                ),
                array('name' => 'Font Size', 'numeric' => true, 'prefix' => '', 'suffix' => 'px', 'type' => 'font-size',
                    'data' => array(
                        null,
                        'font-size-title' => array('name' => $names['title']['frontend'], 'default' => 14, 'important' => false),
                        'font-size-description' => array('name' => $names['description']['frontend'], 'default' => 12, 'important' => false),
                        'font-size-allow' => array('name' => $names['allow']['frontend'], 'default' => 12, 'important' => false),
                        'font-size-disallow' => array('name' => $names['disallow']['frontend'], 'default' => 12, 'important' => false),
                    )
                ),
                array('name' => 'Border Width', 'numeric' => true, 'prefix' => '', 'suffix' => 'px', 'type' => 'border-width',
                    'data' => array(
                        'border-width-window' => array('name' => $names['window']['frontend'], 'default' => 1, 'important' => false),
                        null,
                        null,
                        'border-width-allow' => array('name' => $names['allow']['frontend'], 'default' => 1, 'important' => false),
                        'border-width-disallow' => array('name' => $names['disallow']['frontend'], 'default' => 1, 'important' => false),
                    )
                ),
            );

            return $customCss;
        }

        /**
         * Create custom registration window css
         */
        public static function createCustomRegistrationCss()
        {
            $frontend = array();
            $json = array();
            $default = self::getCustomRegistrationDefaultCss();

            foreach ($default as $custom) {
                foreach ($custom['data'] as $key => $data) {
                    if ($data != null) {

                        $value = (isset($_POST[$key])) ? $_POST[$key] : null;
                        $value = ($value != null) ? $value : $data['default'];

                        if ($custom['numeric']) {
                            $value = (is_numeric($value)) ? $value : $data['default'];
                        }

                        $json[$key] = $value;
                        $value = $css = $custom['prefix'] . $value . $custom['suffix'];
                        $value .= ($data['important']) ? ' !important' : '';
                        $frontend[] = $data['name'] . '{' . $custom['type'] . ':' . $value . ';}';
                    }
                }
            }
            
            if ($frontend) {
                $customCss = implode('', $frontend);
                SpeedyAdmin::createCustomCssFile($customCss);
                SpeedyHelpers::addSetting('sp_customRegistrationCss', json_encode($json));
            }
        }

        /**
         * Get custom registration css or default
         * @return array
         */
        public static function getCustomRegistrationCss()
        {
            $defaultCss = self::getCustomRegistrationDefaultCss();
            $css = SpeedyHelpers::getSettingOptions('sp_customRegistrationCss');

            if ($css) {

                foreach ($defaultCss as $index => $default) {
                    foreach ($default['data'] as $key => $data) {
                        if ($data != null) {
                            $defaultCss[$index]['data'][$key]['default'] = $css[$key];
                        }
                    }
                }
            }

            return $defaultCss;
        }

        /**
         * Update custom registration window css
         */
        public static function updateCustomRegistrationCss()
        {
            if (isset($_POST['type']) && $_POST['type'] == 'sp_registration') {
                self::createCustomRegistrationCss();
            }
        }

        /**
         * Show info icon and text (if info settings option active)
         * @param $title
         * @param $setting
         */
        public static function showInfo($title, $setting)
        {
            if (SpeedyHelpers::getOption('sp_helpMessages', $setting) == '1') {
                echo '<i class="fa fa-info-circle" title="' . $title . '"></i>';
            }
        }

        /**
         * Calculate conversion rate
         * @param int $numerator
         * @param int $denominator
         * @return int
         */
        public static function getConversionRate($numerator, $denominator)
        {
            return ($denominator > 0) ? round((($numerator / $denominator) * 100), 2) : 0;
        }

        /**
         * Control string length
         * @param string $string
         * @param int $limit
         * @param string $end
         * @return string
         */
        public static function stringLimiter($string = '', $limit = 10, $end = '')
        {
            $string = trim(strip_tags($string));

            if (mb_strlen($string) <= $limit) {
                return stripslashes($string);
            } else {
                return stripslashes(mb_substr($string, 0, $limit, 'UTF-8')) . $end;
            }
        }

        /**
         * Get default post types
         * @param bool $default
         * @return array
         */
        public static function getDefaultPostTypes($default = false)
        {
            $defaultTypes = array('post' => 'post', 'product' => 'product');
            $postTypes = ($default) ? $defaultTypes : SpeedyHelpers::getSettingOptions('sp_customPostTypes');

            return ($postTypes) ? $postTypes : $defaultTypes;
        }

        /**
         * Get post types with defaults
         * @return array
         */
        public static function getCustomPostTypes()
        {
            $postTypes = self::getDefaultPostTypes();

            foreach (get_post_types() as $type) {
                $postTypes[$type] = $type;
            }

            $postTypes = array_unique($postTypes);

            return $postTypes;
        }

        /**
         * Get post types with defaults for using query
         * @return string
         */
        public static function getStringPostTypes()
        {
            $postTypes = self::getDefaultPostTypes();
            $postTypes = "'" . implode("','", $postTypes) . "'";

            return $postTypes;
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

            if ($type && isset($speedy[$type])) {
                
                foreach ($speedy[$type] as $key => $value) {
                    $data[$key] = isset($_POST[$key]) ? $_POST[$key] : $value;
                }
    
                $result = SpeedyHelpers::addSetting($type, json_encode($data));
            }
            
            return $data;
        }

        /**
         * Update faulty pushes
         * @return mixed
         */
        public static function updateFaultyPushes()
        {
            global $wpdb;
            $updatedAt = SpeedyHelpers::getDateByTime('-15 minutes');
            $table = $wpdb->prefix . 'speedy_pushes';

            $query = "UPDATE $table SET status = %d WHERE scheduled_at < %s AND status != %d";
            $result = $wpdb->query($wpdb->prepare($query, '0', $updatedAt, '0'));

            return $result;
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
         * Show messages
         * @param $message
         * @param $class
         */
        public static function addMessage($message, $class)
        {
            printf('<div id="swal" class="%1$s">%2$s</div>', $class, $message);
        }

        /**
         * Calculate total statistic data
         * @param array $stats
         * @return array
         */
        public static function setStatisticData($stats)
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
                    $date = SpeedyHelpers::getDateByTime($log->log_date, 'd M');
                    if (!isset($dataHelper[$date])) {
                        $dataHelper[$date] = [];
                    }

                    if (!in_array($date, $datas['dates'])) {
                        array_push($datas['dates'], $date);
                    }
                }

                // logs array
                foreach ($stats as $log) {
                    $date = SpeedyHelpers::getDateByTime($log->log_date, 'd M');
                    $dataHelper[$date]['logs'] = $datas['statTypes'];
                }

                // fill log datas
                foreach ($stats as $log) {
                    $date = SpeedyHelpers::getDateByTime($log->log_date, 'd M');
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

                $datas['total']['CTR'] = self::getConversionRate($datas['total']['Click'], $datas['total']['Impression']);
                $datas['total']['SCR'] = self::getConversionRate($datas['total']['Sales'], $datas['total']['Impression']);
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
            global $speedy;
            $startDate = ($startDate) ? $startDate : date('Y-m-d', $speedy['limit']['startDate']);
            $endDate = ($endDate) ? $endDate : date('Y-m-d');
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

                $stats['DCR'] = self::getConversionRate($stats['registration'], $stats['native']);
                $stats['CCR'] = self::getConversionRate($stats['registration'], $stats['custom']);
            }

            return $stats;
        }

        /**
         * Update speedy version
         */
        public static function updateVersion()
        {
            global $wpdb;
            global $speedy;

            // Firstly create tables
            SpeedyAdmin::createTables();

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
