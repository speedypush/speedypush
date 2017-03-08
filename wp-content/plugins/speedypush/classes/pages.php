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

    }
}
