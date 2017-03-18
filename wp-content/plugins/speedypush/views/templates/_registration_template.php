<?php

$spGeneral = SpeedyHelpers::getSettingOptions();
$registration = SpeedyHelpers::getSettingOptions('sp_registration');

?>

<?php if (SpeedyHelpers::getOption('sp_registrationType', $spGeneral) == '2') { ?>

    <?php $position = SpeedyHelpers::getOption('sp_registration_position', $registration); ?>
    <?php if (SpeedyHelpers::getOption('sp_isScroll', $spGeneral) == '1') { $position .= 'Scroll'; } ?>
    <?php if (SpeedyHelpers::getOption('sp_template', $spGeneral) == '2') { ?>
    
        <div id="speedy-registration-notification"
             class="speedy-registration-notification <?php echo $position; ?>">
            <div class="speedy-registration-notification-inner-container">
                <div class="speedy-registration-notification-image-container">
                    <img src="<?php echo SpeedyHelpers::getOption('sp_registration_image_url', $registration); ?>"
                         class="speedy-registration-notification-image">
                </div>
                <div class="speedy-registration-notification-text-container">
                    <div class="speedy-registration-notification-title">
                        <?php echo SpeedyHelpers::getOption('sp_registration_title', $registration); ?>
                    </div>
                    <div class="speedy-registration-notification-description">
                        <?php echo SpeedyHelpers::getOption('sp_registration_description', $registration); ?>
                    </div>
                </div>
                <div class="speedy-clear-both">
                    <div class="speedy-registration-notification-button-container">
                        <div class="speedy-registration-notification-button speedy-registration-allow-button"
                             onclick="speedy.allowButton();"><?php echo SpeedyHelpers::getOption('sp_registration_allow', $registration); ?>
                        </div>
                        <div class="speedy-registration-notification-button speedy-registration-disallow-button"
                             onclick="speedy.disallowButton();"><?php echo SpeedyHelpers::getOption('sp_registration_disallow', $registration); ?>
                        </div>
                    </div>
                    <div style="clear:both"></div>
                </div>
            </div>
        </div>
    
    <?php } else { ?>
        
        <div id="speedy-registration-notification"
             class="speedy-registration-notification <?php echo $position; ?>">
            <div class="speedy-registration-notification-inner-container">
                <div class="speedy-registration-notification-image-container">
                    <img src="<?php echo SpeedyHelpers::getOption('sp_registration_image_url', $registration); ?>"
                         class="speedy-registration-notification-image">
                </div>
                <div class="speedy-registration-notification-text-container">
                    <div class="speedy-registration-notification-title"><?php echo SpeedyHelpers::getOption('sp_registration_title', $registration); ?></div>
                    <div class="speedy-registration-notification-description"><?php echo SpeedyHelpers::getOption('sp_registration_description', $registration); ?></div>
                </div>
                <div style="clear: both;">
                    <div class="speedy-registration-notification-button-container">
                        <button class="speedy-registration-notification-button speedy-registration-disallow-button"
                                onclick="speedy.disallowButton();"><?php echo SpeedyHelpers::getOption('sp_registration_disallow', $registration); ?></button>
                        <button class="speedy-registration-notification-button speedy-registration-allow-button"
                                onclick="speedy.allowButton();"><?php echo SpeedyHelpers::getOption('sp_registration_allow', $registration); ?></button>
                    </div>
                    <div style="clear: both;"></div>
                </div>
            </div>
        </div>
        
    <?php } ?>
<?php } ?>
