<?php

if (!class_exists("SpeedyHelpers")) {

    class SpeedyHelpers
    {
        public static $spSettings = array();
        
        /**
         * Initialize language file
         */
        public static function loadTextDomain()
        {
            load_plugin_textdomain('speedypush', false, SPEEDY_PLUGIN_DIR . 'lang/');
        }

        /**
         * Obtain the path to the admin directory.
         * @return string
         */
        public static function getAdminDir()
        {
            return str_replace(WP_BASE_URL, WP_BASE_DIR, admin_url());
        }


        /**
         * Check is plugin page or not
         * @return boolean
         */
        public static function isPluginPage()
        {
            $status = false;
            $pages = array(
                'speedy-plugin',
                'speedy-new',
                'speedy-pushes',
                'speedy-statistics',
                'speedy-subscribers',
                'speedy-settings'
            );
            $page = (isset($_GET['page'])) ? $_GET['page'] : null;

            if (in_array($page, $pages)) {
                $status = true;
            }

            return $status;
        }

        /**
         * Get manifest.json content
         * @return array|bool|mixed|object
         */
        public static function getManifestJsonFile()
        {
            $file = SPEEDY_PLUGIN_DIR . 'assets/js/manifest.json';
            if (file_exists($file)) {
                $content = file_get_contents($file);
                $array = json_decode($content, true);
                if (is_array($array)) {
                    return $array;
                }
            }

            return false;
        }

        /**
         * Check manifest.json file data
         * @return bool
         */
        public static function checkManifestJsonFile()
        {
            $status = true;
            $manifest = self::getManifestJsonFile();
            if (!$manifest || !isset($manifest['name']) || !isset($manifest['gcm_sender_id']) ||
                ($manifest && ($manifest['name'] == '' || $manifest['gcm_sender_id'] == ''))
            ) {
                $status = false;
            }

            return $status;
        }

        /**
         * Add manifest.json file to header
         */
        public static function setManifestJsonFile()
        {
            $gcm = self::getSettingOptions('sp_gcm');

            if ($gcm && self::getOption('sp_gcm_sender_id', $gcm, 'sp_gcm')) {
                $path = SPEEDY_PLUGIN_URL . 'assets/js/';
                echo '<link rel="manifest" href="' . $path . 'manifest.json">';
            }
        }

        /**
         * Get setting items
         * @param string $type
         * @param bool $refresh
         * @return array|mixed|null|object
         */
        public static function getSettingOptions($type = 'sp_general', $refresh = false)
        {
            if (!$refresh && isset(self::$spSettings[$type])) {
                $options = self::$spSettings[$type];
            } else {
                $options = self::getSetting($type);
                $options = ($options && $options->value != null) ? json_decode($options->value, true) : null;
                self::$spSettings[$type] = $options;
            }

            return $options;
        }

        /**
         * @param $name
         * @param string $type
         * @return mixed
         */
        public static function getDefaultOption($name, $type = 'sp_general')
        {
            global $speedy;

            return isset($speedy[$type][$name]) ? $speedy[$type][$name] : null;
        }
        
        /**
         * Get settings value (if null get default value)
         * @param string $name
         * @param $data
         * @param string $type
         * @return bool
         */
        public static function getOption($name, $data, $type = 'sp_general')
        {
            $value = ($data && isset($data[$name])) ? $data[$name] : null;
            if ($value == null || $value === false) {
                $value = self::getDefaultOption($name, $type);
            }

            return $value;
        }

        /**
         * Get setting items with default value
         * @param string $type
         * @param bool $refresh
         * @return array|mixed|null|object
         */
        public static function getSettingOptionsWithDefault($type = 'sp_general', $refresh = false)
        {
            if (!$refresh && isset(self::$spSettings[$type])) {
                
                $options = self::$spSettings[$type];
            } else {
                
                $options = self::getSetting($type);
                
                if ($options && $options->value != null) {
                
                    $options = json_decode($options->value, true);
                    
                    foreach ($options as $key => $option) {
                        $options[$key] = self::getOption($key, $options, $type);
                    }
                } else {
                    
                    global $speedy;
                    $options = $speedy[$type];
                }
                
                self::$spSettings[$type] = $options;
            }
            
            return $options;
        }

        /**
         * Get current datetime
         * @return false|string
         */
        public static function getDateNow()
        {
            return date('Y-m-d H:i:s');
        }

        /**
         * Get specific datetime
         * @param $time
         * @param string $format
         * @return false|string
         */
        public static function getDateByTime($time, $format = 'Y-m-d H:i:s')
        {
            return date($format, strtotime($time));
        }

        /**
         * Get user ip address
         * @return string
         */
        public static function getIp()
        {
            if (isset($_SERVER['HTTP_CLIENT_IP']))
                $ip = $_SERVER['HTTP_CLIENT_IP'];
            else if (isset($_SERVER['HTTP_X_FORWARDED_FOR']))
                $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
            else if (isset($_SERVER['HTTP_X_FORWARDED']))
                $ip = $_SERVER['HTTP_X_FORWARDED'];
            else if (isset($_SERVER['HTTP_FORWARDED_FOR']))
                $ip = $_SERVER['HTTP_FORWARDED_FOR'];
            else if (isset($_SERVER['HTTP_FORWARDED']))
                $ip = $_SERVER['HTTP_FORWARDED'];
            else if (isset($_SERVER['REMOTE_ADDR']))
                $ip = $_SERVER['REMOTE_ADDR'];
            else
                $ip = 'UNKNOWN';

            return $ip;
        }

        /**
         * Debug pre method
         * @param string $value
         * @param bool $die
         */
        public static function pre($value = '', $die = false)
        {
            echo '<pre>';
            print_r($value);
            echo '</pre>';
            if ($die) {
                die();
            }
        }

        /**
         * Get setting value by name
         * @param $name
         * @return mixed
         */
        public static function getSetting($name)
        {
            global $wpdb;
            $table = $wpdb->prefix . 'speedy_settings';

            $query = "SELECT id, name, value FROM $table WHERE name = %s LIMIT 1";
            $settings = $wpdb->get_row($wpdb->prepare($query, $name));

            return $settings;
        }

        /**
         * Add or update setting value by name
         * @param $name
         * @param $value
         * @return false|int
         */
        public static function addSetting($name, $value)
        {
            global $wpdb;
            $result = false;
            $createdAt = self::getDateNow();
            $ip = self::getIp();
            $table = $wpdb->prefix . 'speedy_settings';

            if ($name != null) {

                $setting = self::getSetting($name);

                if (!$setting) {

                    $query = "INSERT INTO $table (name, value, updated_at, created_at, ip, status)
                                VALUES
                              (%s, %s, %s, %s, %s, %s)";
                    $result = $wpdb->query(
                        $wpdb->prepare($query, $name, $value, $createdAt, $createdAt, $ip, '1')
                    );
                } else {

                    $query = "UPDATE $table SET
                                value = %s,
                                updated_at = %s,
                                status = %s,
                                ip = %s
                              WHERE name = %s LIMIT 1";
                    $result = $wpdb->query($wpdb->prepare($query, $value, $createdAt, '1', $ip, $name));
                }
            }

            return $result;
        }

    }
}
