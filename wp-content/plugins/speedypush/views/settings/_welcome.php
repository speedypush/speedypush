<?php

SpeedyPages::addMessage(
    __('<p>Push notifications could not be sent via Payload.</p>
                <p>Please install gmp package.</p>
                <p><code>sudo apt-get install php5-gmp</code><p>or</p><code>apt-get install php7.0-gmp</code></p>'
    ), 'noShow notice-payload-error'
);

$type = 'sp_welcome';
$welcome = SpeedyHelpers::getSettingOptions($type, true);
$push = array(
    'title' => SpeedyHelpers::getOption('title', $welcome, $type),
    'description' => SpeedyHelpers::getOption('description', $welcome, $type),
    'url' => SpeedyHelpers::getOption('url', $welcome, $type),
    'src' => SpeedyHelpers::getOption('src', $welcome, $type),
    'image' => SpeedyHelpers::getOption('icon', $welcome, $type),
    'previewTitle' => __('Title'),
    'previewDesc' => __('Description'),
    'previewUrl' => site_url()
);

?>

<form id="customWelcomeForm" method="POST" class="welcome-screen">
    <div class="bulk-push-wr welcome-form">

        <div class="left">
            <div class="bulkPush welcome-form">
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
                    <input type="hidden" name="src" id="image" value="<?php echo $push['image']; ?>"/>
                    <input type="hidden" name="icon" id="icon" value="<?php echo $push['image']; ?>"/>
                    <button type="button" id="speedy-media-button" class="button add_media"
                            data-editor="content"><span class="wp-media-buttons-icon"></span> <?php _e('Add Image'); ?>
                    </button>
                </div>
                
                <div class="rightSide">
                    <div class="input-box">
                        <div class="label"><?php _e('Title'); ?></div>
                        <input id="sp_welcome_title" type="text" name="title" placeholder="Title" minlength="5" maxlength="50"
                               autocomplete="off" class="large title" value="<?php echo $push['title']; ?>" required/>
                        <span id="sp_welcome_title_limit" class="limit"></span>
                    </div>
                    <div class="input-box">
                        <div class="label"><?php _e('Description'); ?></div>
                        <textarea id="sp_welcome_description" name="description" placeholder="Description" minlength="5"
                                  maxlength="100" class="large desc" required><?php echo $push['description']; ?></textarea>
                        <span id="sp_welcome_description_limit" class="limit"></span>
                    </div>
                    <div class="input-box">
                        <div class="label"><?php _e('Url'); ?></div>
                        <input id="sp_welcome_url" type="text" name="url" placeholder="Url" maxlength="220" class="large url"
                               value="<?php echo $push['url']; ?>" required/>
                        <span id="sp_welcome_url_limit" class="limit"></span>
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
    
    <input type="hidden" name="type" value="sp_welcome" />
    <input type="hidden" name="tag" value="tag_welcome_<?php echo rand(9999, 99999); ?>" />
    <?php echo submit_button(); ?>
    <input type="button" id="welcomePush" class="button button-warning" value="<?php _e('Send as Test'); ?>"
        title="<?php _e('Custom Registration window shown again for testing on site.'); ?>" />
</form>
