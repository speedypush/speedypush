<?php

$type = 'notification';
$notification = SpeedyHelpers::getSettingOptions($type, true);
$push = array(
    'title' => '',
    'description' => '',
    'url' => SpeedyHelpers::getOption('sp_notification_url', $notification, $type),
    'src' => SpeedyHelpers::getOption('sp_notification_src_url', $notification, $type),
    'image' => SpeedyHelpers::getOption('sp_notification_icon_url', $notification, $type),
    'previewTitle' => __('Title'),
    'previewDesc' => __('Description'),
    'previewUrl' => site_url()
);

if (!empty($_GET['id'])) {
    $params = array('status' => 0, 'search' => null, 'start' => 0, 'limit' => 1, 'order' => 'ASC');
    $result = SpeedyAdmin::getPushes($params, array(), $_GET['id']);

    if (isset($result['data'])) {
        $push = $result['data']['0'];
        $push['previewTitle'] = $push['title'];
        $push['previewDesc'] = $push['description'];
        $push['previewUrl'] = $push['url'];
        $push['image'] = $push['src'];
    }
}

?>

<form id="bulkPushForm" method="POST">
    <div class="bulk-push-wr">

        <div class="left">
            <div class="bulkPush">
                <div class="emoji">
                    <a id="emoji-list" class="button">
                        <?php _e('Emoji List'); ?>
                        <i class="fa fa-angle-double-down" aria-hidden="true"></i>
                    </a>
                    <ul>
                        <?php foreach (SpeedyPages::getEmojiList() as $emoji) { ?>
                            <li><?php _e($emoji); ?></li>
                        <?php } ?>
                    </ul>
                </div>
                <div style="clear: both"></div>

                <div class="leftSide">
                    <div class="thumbnail">
                        <img id="image_preview" src="<?php echo $push['src']; ?>"/>
                    </div>
                    <input type="hidden" name="image" id="image" value="<?php echo $push['image']; ?>"/>
                    <button type="button" id="speedy-media-button" class="button add_media"
                            data-editor="content"><span class="wp-media-buttons-icon"></span> <?php _e('Add Image'); ?>
                    </button>
                </div>
                
                <div class="rightSide">
                    <div class="input-box">
                        <div class="label"><?php _e('Title'); ?></div>
                        <input id="bulkTitle" type="text" name="title" placeholder="Title" minlength="5" maxlength="50"
                               autocomplete="off" class="large title" value="<?php echo $push['title']; ?>" required/>
                        <span id="bulkTitleLimit" class="limit"></span>
                    </div>
                    <div class="input-box">
                        <div class="label"><?php _e('Description'); ?></div>
                        <textarea id="bulkDescription" name="description" placeholder="Description" minlength="5"
                                  maxlength="100" class="large desc" required><?php echo $push['description']; ?></textarea>
                        <span id="bulkDescriptionLimit" class="limit"></span>
                    </div>
                    <div class="input-box">
                        <div class="label"><?php _e('Url'); ?></div>
                        <input id="bulkUrl" type="text" name="url" placeholder="Url" maxlength="220" class="large url"
                               value="<?php echo $push['url']; ?>" required/>
                        <span id="bulkUrlLimit" class="limit"></span>
                    </div>
                    <div class="h15"></div>
                    <div class="option">
                        <div>
                            <?php SpeedyPages::showInfo(__('Your local time and server time can be different.'), $setting); ?>
                            <?php _e('Server time is'); ?> <?php echo date('M j, Y'); ?>,
                            <u><?php echo date('H:i'); ?></u>.
                        </div>
                        <div class="scheduleTime"></div>
                    </div>
                    <div class="option">
                        <div class="sub-option">
                            <div class="opts">
                                <label>
                                    <input type="radio" name="sendTime" value="now" checked> <?php _e('Send Now'); ?>
                                </label>
                                <label>
                                    <?php SpeedyPages::showInfo(__('You can send your push notification  schedule it for a future time.'), $setting); ?>
                                    <input type="radio" name="sendTime" value="schedule"> <?php _e('Send On'); ?>
                                </label>
                            </div>
                            <div class="wr input-box">
                                <?php _e('Send push after'); ?>
                                <input type="number" name="hours" min="0"
                                       max="<?php echo(SpeedyHelpers::getOption('sp_pushSendingType', $setting) == "1" ? '119' : '23'); ?>"
                                       class="xSmall hours" value="0" minlength="1" maxlength="3" required/> <?php _e('hour(s)'); ?>
                                <input type="number" name="minutes" min="0" max="59" class="xSmall minutes" value="0"
                                       minlength="1" maxlength="2" required/>
                                <?php _e('minute(s)'); ?>.
                            </div>
                        </div>
                    </div>
                    <div class="option">
                        <?php SpeedyPages::showInfo(__('Time to live stands for the maximum time between the push is sent and a user received it. It is useful when the content is a time limited offer.'), $setting); ?>
                        <?php _e('Push time to live'); ?>
                        <label class="input-box">
                            <input type="number" name="ttl" min="1" max="360" class="xSmall" value="360" minlength="1" maxlength="3"
                                <?php echo(SpeedyHelpers::getOption('sp_pushSendingType', $setting) != "1" ? 'disabled' : ''); ?> required/></label>
                        <?php _e('hour(s)'); ?>.
                    </div>
                </div>
            </div>
        </div>

        <div class="right">
            <div class="pp">
                <i class="fa fa-close"></i>
                <div class="img">
                    <img src="<?php echo $push['src']; ?>"/>
                </div>
                <div class="texts">
                    <div class="title"><?php echo $push['previewTitle']; ?></div>
                    <div class="desc"><?php echo $push['previewDesc']; ?></div>
                    <div class="url"><?php echo $push['previewUrl']; ?></div>
                </div>
            </div>
        </div>
        
    </div>
    <input type="button" id="testPush" class="button button-warning alignright" value="<?php _e('Send as Test'); ?>"/>
    <input type="submit" name="submit" id="submit" class="button button-primary alignright"
           value="<?php _e('Send Push'); ?>" disabled/>
</form>