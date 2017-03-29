<?php

$spGeneral = SpeedyHelpers::getSettingOptions();
$registration = SpeedyHelpers::getSettingOptionsWithDefault('sp_registration');

?>

<?php if (SpeedyHelpers::getOption('sp_registrationType', $spGeneral) == '2') { ?>

    <?php $position = $registration['sp_registration_position']; ?>
    <?php if (SpeedyHelpers::getOption('sp_isScroll', $spGeneral) == '1') { $position .= 'Scroll'; } ?>
    <?php if (SpeedyHelpers::getOption('sp_template', $spGeneral) == '2') { ?>
    
        <div id="speedy-registration-notification"
             class="speedy-registration-notification <?php echo $position; ?>">
            <div class="speedy-registration-notification-inner-container">
                <div class="speedy-registration-notification-image-container">
                    <img src="<?php echo $registration['sp_registration_image_url']; ?>"
                         class="speedy-registration-notification-image">
                </div>
                <div class="speedy-registration-notification-text-container">
                    <div class="speedy-registration-notification-title">
                        <?php echo $registration['sp_registration_title']; ?>
                    </div>
                    <div class="speedy-registration-notification-description">
                        <?php echo $registration['sp_registration_description']; ?>
                    </div>
                </div>
                <div class="speedy-clear-both">
                    <div class="speedy-registration-notification-button-container">
                        <div class="speedy-registration-notification-button speedy-registration-allow-button"
                             onclick="speedy.allowButton();"><?php echo $registration['sp_registration_allow']; ?>
                        </div>
                        <div class="speedy-registration-notification-button speedy-registration-disallow-button"
                             onclick="speedy.disallowButton();"><?php echo $registration['sp_registration_disallow']; ?>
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
                    <img src="<?php echo $registration['sp_registration_image_url']; ?>"
                         class="speedy-registration-notification-image">
                </div>
                <div class="speedy-registration-notification-text-container">
                    <div class="speedy-registration-notification-title"><?php echo $registration['sp_registration_title']; ?></div>
                    <div class="speedy-registration-notification-description"><?php echo $registration['sp_registration_description']; ?></div>
                </div>
                <div style="clear: both;">
                    <div class="speedy-registration-notification-button-container">
                        <button class="speedy-registration-notification-button speedy-registration-disallow-button"
                                onclick="speedy.disallowButton();"><?php echo $registration['sp_registration_disallow']; ?></button>
                        <button class="speedy-registration-notification-button speedy-registration-allow-button"
                                onclick="speedy.allowButton();"><?php echo $registration['sp_registration_allow']; ?></button>
                    </div>
                    <div style="clear: both;"></div>
                </div>
            </div>
        </div>
        
    <?php } ?>
<?php } ?>
