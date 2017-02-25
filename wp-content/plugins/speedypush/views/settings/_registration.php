<?php

$registration = SpeedyHelpers::getSetting('sp_registration');
$registration = ($registration && $registration->value != null) ? json_decode($registration->value) : null;

$positionArray = array(
    'topLeft' => 'Top Left',
    'topCenter' => 'Top (default)',
    'topRight' => 'Top Right',
    'bottomRight' => 'Bottom Right',
    'bottomCenter' => 'Bottom',
    'bottomLeft' => 'Bottom Left'
);

if ($_POST) {
    global $wpdb;
    $table = $wpdb->prefix . 'options';
    $name = 'sp_gaEvent';

    $query = "DELETE FROM $table WHERE option_name = %s";
    $result = $wpdb->query($wpdb->prepare($query, $name));
}

?>

<form method="POST">

    <div class="registration-tmp">
        <img id="image_preview"
             src="<?php echo SpeedyHelpers::getOption('sp_registration_image_url', $registration) ? SpeedyHelpers::getOption('sp_registration_image_url', $registration) : SPEEDY_PLUGIN_URL . 'assets/images/default-80.png'; ?>" width="80" height="80">
        <input type="hidden" name="sp_registration_image_url" id="image"
               value="<?php echo SpeedyHelpers::getOption('sp_registration_image_url', $registration); ?>">
        <button type="button" id="speedy-media-button" class="button add_media"
                data-editor="content"><span class="wp-media-buttons-icon"></span> <?php _e('Add Image'); ?>
        </button>
        <textarea name="sp_registration_title" class="sp_registration_title"
                  maxlength="80"><?php echo SpeedyHelpers::getOption('sp_registration_title', $registration); ?></textarea>
        <textarea name="sp_registration_description" class="sp_registration_description"
                  maxlength="100"><?php echo SpeedyHelpers::getOption('sp_registration_description', $registration); ?></textarea>
        <input name="sp_registration_disallow" type="text" class="sp_registration_disallow"
               value="<?php echo SpeedyHelpers::getOption('sp_registration_disallow', $registration); ?>" maxlength="20">
        <input name="sp_registration_allow" type="text" class="sp_registration_allow"
               value="<?php echo SpeedyHelpers::getOption('sp_registration_allow', $registration); ?>" maxlength="20">
    </div>

    <table class="form-table">
        <tbody>
            <tr>
                <th class="custom-position"><?php _e('Window Position'); ?></th>
                <td>
                    <fieldset>
                        <legend class="screen-reader-text"><span><?php _e('Default'); ?></span></legend>
                        <select id="sp_registration_position" name="sp_registration_position">
                            <?php
                            foreach ($positionArray as $position => $text) {
                                echo '<option value="' . $position . '" ' .
                                    (SpeedyHelpers::getOption('sp_registration_position', $registration) ?
                                        (SpeedyHelpers::getOption('sp_registration_position', $registration) == $position ? 'selected' : '') :
                                        ($position == 'topCenter') ? 'selected' : '') .
                                    '>' . $text . '</option>';
                            }
                            ?>
                        </select>
                        <a id="show-position" class="button"><?php _e('Show Preview'); ?></a>
                        <a id="advance-settings" class="button">
                            <?php _e('Advance Settings'); ?>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </fieldset>
                </td>
            </tr>
        </tbody>
    </table>

    <div class="custom-registration-settings">
        <table class="table table-striped custom-registration-settings-table">
            <thead>
                <tr>
                    <th></th>
                    <th><?php _e('Window'); ?></th>
                    <th><?php _e('Title'); ?></th>
                    <th><?php _e('Description'); ?></th>
                    <th><?php _e('Allow'); ?></th>
                    <th><?php _e('Disallow'); ?></th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?php _e('Font Color'); ?></td>
                    <td></td>
                    <td><input type="text" name="font-color-title" class="custom-color" value="ff0000" maxlength="6" /></td>
                    <td><input type="text" name="font-color-description" class="custom-color" value="ff0000" maxlength="6" /></td>
                    <td><input type="text" name="font-color-allow" class="custom-color" value="ff0000" maxlength="6" /></td>
                    <td><input type="text" name="font-color-disallow" class="custom-color" value="ff0000" maxlength="6" /></td>
                </tr>
                <tr>
                    <td><?php _e('Border Color'); ?></td>
                    <td><input type="text" name="border-color-window" class="custom-color" value="ff0000" maxlength="6" /></td>
                    <td></td>
                    <td></td>
                    <td><input type="text" name="border-color-allow" class="custom-color" value="ff0000" maxlength="6" /></td>
                    <td><input type="text" name="border-color-disallow" class="custom-color" value="ff0000" maxlength="6" /></td>
                </tr>
                <tr>
                    <td><?php _e('Background'); ?></td>
                    <td><input type="text" name="background-color-window" class="custom-color" value="ff0000" maxlength="6" /></td>
                    <td></td>
                    <td></td>
                    <td><input type="text" name="background-color-allow" class="custom-color" value="ff0000" maxlength="6" /></td>
                    <td><input type="text" name="background-color-disallow" class="custom-color" value="ff0000" maxlength="6" /></td>
                </tr>
                <tr>
                    <td><?php _e('Font Size'); ?></td>
                    <td></td>
                    <td><input type="number" name="font-size-title" class="custom-number" value="14" min="10" max="24" /></td>
                    <td><input type="number" name="font-size-description" class="custom-number" value="12" min="10" max="18" /></td>
                    <td><input type="number" name="font-size-allow" class="custom-number" value="12" min="8" max="16" /></td>
                    <td><input type="number" name="font-size-disallow" class="custom-number" value="12" min="8" max="16" /></td>
                </tr>
                <tr>
                    <td><?php _e('Border Size'); ?></td>
                    <td><input type="number" name="border-size-window" class="custom-number" value="1" min="1" max="10" /></td>
                    <td></td>
                    <td></td>
                    <td><input type="number" name="border-size-allow" class="custom-number" value="1" min="1" max="10" /></td>
                    <td><input type="number" name="border-size-disallow" class="custom-number" value="1" min="1" max="10" /></td>
                </tr>
            </tbody>
        </table>
    </div>

    <?php echo submit_button(); ?>
</form>

<div id="speedy-registration-notification" class="speedy-registration-notification"
     onclick="this.style.display = 'none';" style="display: none;" >
    <div class="speedy-registration-notification-inner-container">
        <div class="speedy-registration-notification-image-container">
            <img src="<?php echo SpeedyHelpers::getOption('sp_registration_image_url', $registration); ?>" class="speedy-registration-notification-image" width="80" height="80"></div>
        <div class="speedy-registration-notification-text-container">
            <div class="speedy-registration-notification-title"><?php echo SpeedyHelpers::getOption('sp_registration_title', $registration); ?></div>
            <div class="speedy-registration-notification-description"><?php echo SpeedyHelpers::getOption('sp_registration_description', $registration); ?>
            </div>
        </div>
        <div style="clear: both;">
            <div class="speedy-registration-notification-button-container">
                <button
                    class="speedy-registration-notification-button speedy-registration-disallow-button"><?php echo SpeedyHelpers::getOption('sp_registration_disallow', $registration); ?></button>
                <button
                    class="speedy-registration-notification-button speedy-registration-allow-button"><?php echo SpeedyHelpers::getOption('sp_registration_allow', $registration); ?></button>
            </div>
            <div style="clear: both;"></div>
        </div>
    </div>
</div>
