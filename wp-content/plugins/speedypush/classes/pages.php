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
            );
            
            return $emojiList;
        }

        /**
         * Custom registration screen default inputs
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
         * Create custom registration screen css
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
                
                $frontendCss = implode('', $frontend);

                $customCss = array(
                    array('replace' => '/* {{SPEEDY_CUSTOM_CSS}} */', 'css' => $frontendCss),
                );
                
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

    }
}
