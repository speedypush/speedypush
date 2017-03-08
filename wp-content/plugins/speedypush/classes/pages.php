<?php

if (!class_exists("SpeedyPages")) {

    class SpeedyPages
    {
        /**
         * Initialize language file
         */
        public static function getEmojies()
        {
            $emojies = array(
                '☺', '♨', '➑', '☆', '★', '♡', '❤', '✈', '✂', '✄',
                '♕', '◑', '♪', '♫', '✣', '✪', '✰', '✧', '✦', '☑',
                '✔', '✘', '✎', '✍', '♀', '♂', '☎', '☏', '✉', '✆',
                '☀', '☼', '☁', '❆', '❄'
            );
            
            return $emojies;
        }

    }
}
