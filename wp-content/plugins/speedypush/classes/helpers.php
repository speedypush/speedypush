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
            return str_replace(site_url('/'), ABSPATH, admin_url());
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
            $gcm = SpeedyHelpers::getSettingOptions('sp_gcm');

            if ($gcm && SpeedyHelpers::getOption('sp_gcm_sender_id', $gcm)) {
                $path = SPEEDY_PLUGIN_URL . 'assets/js/';
                echo '<link rel="manifest" href="' . $path . 'manifest.json">';
            }
        }
        
        /**
         * Get setting items
         * @param string $type
         * @return array|mixed|null|object
         */
        public static function getSettingOptions($type = 'sp_general')
        {
            if (isset(self::$spSettings[$type])) {
                $options = self::$spSettings[$type];
            } else {
                $options = self::getSetting($type);
                $options = ($options && $options->value != null) ? json_decode($options->value, true) : null;
                self::$spSettings[$type] = $options;
            }

            return $options;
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

                global $speedy;
                $value = $speedy[$type][$name];
            }

            return $value;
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
         * Show info icon and text (if info settings option active)
         * @param $title
         * @param $setting
         */
        public static function showInfo($title, $setting)
        {
            if (self::getOption('sp_helpMessages', $setting) == '1') {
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
                                ip = %s
                              WHERE name = %s LIMIT 1";
                    $result = $wpdb->query($wpdb->prepare($query, $value, $createdAt, $ip, $name));
                }
            }

            return $result;
        }
        
        /**
         * Get default post types
         * @return array
         */
        public static function getDefaultPostTypes()
        {
            return array('post' => 'post', 'product' => 'product');
        }
        
        /**
         * Get post types with defaults
         * @return array
         */
        public static function getCustomPostTypes()
        {
            $postTypes = self::getDefaultPostTypes();
            
            foreach (get_post_types() as $key => $type) {
                $postTypes[$key] = $type;
            }
            
            return $postTypes;
        }

        /**
         * Get post types with defaults for using query
         * @return string
         */
        public static function getPostTypes()
        {
            $defaultTypes = self::getDefaultPostTypes();
            $postTypes = self::getSettingOptions('sp_customPostTypes');
            $postTypes = ($postTypes) ? array_merge($defaultTypes, $postTypes) : $defaultTypes;
            $postTypes = "'" . implode("','", $postTypes) . "'";
            
            return $postTypes;
        }

    }
}
