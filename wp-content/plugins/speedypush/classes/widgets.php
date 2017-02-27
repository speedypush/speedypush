<?php

if (!class_exists("SpeedyWidgets")) {

    class SpeedyWidgets extends WP_Widget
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
            add_action('wp_dashboard_setup', array('SpeedyWidgets', 'registerDashboardWidgets'));
        }

        /**
         * Register Dashboard Widgets
         */
        public static function registerDashboardWidgets()
        {
            wp_add_dashboard_widget('dashboard_widget', 'Speedy Push Statistics', array('SpeedyWidgets', 'widgetStatistic'));
        }

        /**
         * Widget Statistic
         */
        public static function widgetStatistic()
        {
            require_once SPEEDY_PLUGIN_DIR . 'views/widgets/_chart_widget.php';
        }

    }
}
