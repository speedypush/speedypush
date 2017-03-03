<?php

if ($_POST) {
    SpeedyAdmin::createCustomRegistrationCss();
}

$type = 'sp_registration';
$registration = SpeedyHelpers::getSettingOptions($type);
$customCss = SpeedyAdmin::getCustomRegistrationCss();

$positionArray = array(
    'topLeft' => 'Top Left',
    'topCenter' => 'Top (default)',
    'topRight' => 'Top Right',
    'bottomRight' => 'Bottom Right',
    'bottomCenter' => 'Bottom',
    'bottomLeft' => 'Bottom Left'
);

?>

<form id="bulkPushForm" method="POST">
    <div class="bulk-push-wr">
        
        <div class="left">
            <div class="bulkPush">
                <div class="leftSide">
                    <div class="thumbnail">
                        <img id="image_preview"
                            src="<?php echo SpeedyHelpers::getOption('sp_registration_image_url', $registration, $type) ? SpeedyHelpers::getOption('sp_registration_image_url', $registration, $type) : SPEEDY_PLUGIN_URL . 'assets/images/default-64.png'; ?>">
                        <input type="hidden" name="sp_registration_image_url" id="image"
                            value="<?php echo SpeedyHelpers::getOption('sp_registration_image_url', $registration, $type); ?>">
                    </div>
                    <button type="button" id="speedy-media-button" class="button add_media" data-editor="content">
                        <span class="wp-media-buttons-icon"></span> <?php _e('Add Logo'); ?>
                    </button>
                </div>
                <div class="rightSide">
                    <div class="input-box">
                        <div class="label"><?php _e('Title'); ?></div>
                        <input id="bulkTitle" type="text" name="sp_registration_title" placeholder="Title" minlength="5" maxlength="50"
                            value="<?php echo SpeedyHelpers::getOption('sp_registration_title', $registration, $type); ?>"
                            autocomplete="off" class="large title" required/>
                        <span id="bulkTitleLimit" class="limit"></span>
                    </div>
                    <div class="input-box">
                        <div class="label"><?php _e('Description'); ?></div>
                        <textarea id="bulkDescription" name="sp_registration_description" placeholder="Description" minlength="5"
                            value="<?php echo SpeedyHelpers::getOption('sp_registration_description', $registration, $type); ?>"
                            maxlength="80" class="large desc" required></textarea>
                        <span id="bulkDescriptionLimit" class="limit"></span>
                    </div>
                    <div class="input-box">
                        <div class="label"><?php _e('Allow'); ?></div>
                        <textarea id="bulkDescription" name="sp_registration_allow" placeholder="Allow" minlength="2"
                            value="<?php echo SpeedyHelpers::getOption('sp_registration_allow', $registration, $type); ?>"
                            maxlength="20" class="large desc" required></textarea>
                        <span id="bulkDescriptionLimit" class="limit"></span>
                    </div>
                    <div class="input-box">
                        <div class="label"><?php _e('Disallow'); ?></div>
                        <textarea id="bulkDescription" name="sp_registration_disallow" placeholder="Disallow" minlength="2"
                            value="<?php echo SpeedyHelpers::getOption('sp_registration_disallow', $registration, $type); ?>"
                            maxlength="20" class="large desc" required></textarea>
                        <span id="bulkDescriptionLimit" class="limit"></span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="previewRegistration">
            
        </div>
        
    </div>
    
    <input type="hidden" name="sp_registrationType" value="<?php echo $registrationType; ?>" />
    <input type="hidden" name="type" value="sp_registration" />
    <?php echo submit_button(); ?>
</form>

<?php if ($registrationType == 3) { ?>

    <div id="speedy-registration-notification" class="speedy-registration-notification"
         onclick="this.style.display = 'none';" style="display: none;">
        <div class="speedy-registration-notification-inner-container">
            <div class="speedy-registration-notification-image-container">
                <img src="<?php echo SpeedyHelpers::getOption('sp_registration_image_url', $registration, $type); ?>"
                     class="speedy-registration-notification-image">
            </div>
            <div class="speedy-registration-notification-text-container">
                <div class="speedy-registration-notification-title">
                    <?php echo SpeedyHelpers::getOption('sp_registration_title', $registration, $type); ?>
                </div>
                <div class="speedy-registration-notification-description">
                    <?php echo SpeedyHelpers::getOption('sp_registration_description', $registration, $type); ?>
                </div>
            </div>
            <div class="speedy-registration-notification-button-container">
                <div class="speedy-registration-notification-button speedy-registration-allow-button">
                    <?php echo SpeedyHelpers::getOption('sp_registration_allow', $registration, $type); ?>
                </div>
                <div class="speedy-registration-notification-button speedy-registration-disallow-button">
                    <?php echo SpeedyHelpers::getOption('sp_registration_disallow', $registration, $type); ?>
                </div>
            </div>
            <div style="clear:both"></div>
        </div>
    </div>

<?php } else { ?>

    <div id="speedy-registration-notification" class="speedy-registration-notification"
         onclick="this.style.display = 'none';" style="display: none;">
        <div class="speedy-registration-notification-inner-container">
            <div class="speedy-registration-notification-image-container">
                <img src="<?php echo SpeedyHelpers::getOption('sp_registration_image_url', $registration, $type); ?>"
                     class="speedy-registration-notification-image">
            </div>
            <div class="speedy-registration-notification-text-container">
                <div class="speedy-registration-notification-title">
                    <?php echo SpeedyHelpers::getOption('sp_registration_title', $registration, $type); ?>
                </div>
                <div class="speedy-registration-notification-description">
                    <?php echo SpeedyHelpers::getOption('sp_registration_description', $registration, $type); ?>
                </div>
            </div>
            <div style="clear: both;">
                <div class="speedy-registration-notification-button-container">
                    <button class="speedy-registration-notification-button speedy-registration-disallow-button">
                        <?php echo SpeedyHelpers::getOption('sp_registration_disallow', $registration, $type); ?>
                    </button>
                    <button class="speedy-registration-notification-button speedy-registration-allow-button">
                        <?php echo SpeedyHelpers::getOption('sp_registration_allow', $registration, $type); ?>
                    </button>
                </div>
                <div style="clear: both;"></div>
            </div>
        </div>
    </div>
    
<?php } ?>