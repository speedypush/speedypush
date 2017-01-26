<div id="speedy-registration-notification"
     class="speedy-registration-notification  <?php echo get_option('sp_registration_position'); ?>">
    <div class="speedy-registration-notification-inner-container">
        <div class="speedy-registration-notification-image-container">
            <img src="<?php echo get_option('sp_registration_image_url'); ?>"
                 class="speedy-registration-notification-image"></div>
        <div class="speedy-registration-notification-text-container">
            <div class="speedy-registration-notification-title"><?php echo get_option('sp_registration_title'); ?></div>
            <div class="speedy-registration-notification-description"><?php echo get_option('sp_registration_description'); ?></div>
        </div>
        <div style="clear: both;">
            <div class="speedy-registration-notification-button-container">
                <button class="speedy-registration-notification-button speedy-registration-disallow-button"
                        onclick="speedy.disallowButton();"><?php echo get_option('sp_registration_disallow'); ?></button>
                <button class="speedy-registration-notification-button speedy-registration-allow-button"
                        onclick="speedy.allowButton();"><?php echo get_option('sp_registration_allow'); ?></button>
            </div>
            <div style="clear: both;"></div>
        </div>
    </div>
</div>