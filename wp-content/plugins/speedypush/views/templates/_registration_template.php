<?php

$registration = SpeedyHelpers::getSetting('sp_registration');
$registration = ($registration && $registration->value != null) ? json_decode($registration->value) : null;

?>

<div id="speedy-registration-notification"
     class="speedy-registration-notification  <?php echo SpeedyHelpers::getOption('sp_registration_position', $registration); ?>">
    <div class="speedy-registration-notification-inner-container">
        <div class="speedy-registration-notification-image-container">
            <img src="<?php echo SpeedyHelpers::getOption('sp_registration_image_url', $registration); ?>"
                 class="speedy-registration-notification-image"></div>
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