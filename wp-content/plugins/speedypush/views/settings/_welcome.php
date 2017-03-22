<?php

$push = array(
    'title' => '',
    'description' => '',
    'url' => site_url(),
    'src' => SPEEDY_PLUGIN_URL . 'assets/images/default-80-white.png',
    'image' => SPEEDY_PLUGIN_URL . 'assets/images/empty-80.png',
    'previewTitle' => __('Title'),
    'previewDesc' => __('Description'),
    'previewUrl' => site_url()
);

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
                    <input type="hidden" name="icon" id="image" value="<?php echo $push['image']; ?>"/>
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
    <?php echo submit_button(); ?>
    <input type="button" id="testPush" class="button button-warning" value="<?php _e('Send as Test'); ?>"
        title="<?php _e('Custom Registration window shown again for testing on site.'); ?>" />
</form>
