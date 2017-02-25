<?php

$positionArray = array(
    'topLeft' => 'Top Left',
    'topCenter' => 'Top (default)',
    'topRight' => 'Top Right',
    'bottomRight' => 'Bottom Right',
    'bottomCenter' => 'Bottom',
    'bottomLeft' => 'Bottom Left'
);

?>

<form action="options.php" method="POST">
    <?php settings_fields('sp_setting_registration'); ?>
    <?php do_settings_sections('sp_setting_registration'); ?>

    <div class="registration-tmp" style="float: left;">
        <img id="image_preview"
             src="<?php echo get_option('sp_registration_image_url') ? get_option('sp_registration_image_url') : SPEEDY_PLUGIN_URL . 'assets/images/default-80.png'; ?>" width="80" height="80">
        <input type="hidden" name="sp_registration_image_url" id="image"
               value="<?php echo get_option('sp_registration_image_url'); ?>">
        <button type="button" id="speedy-media-button" class="button add_media"
                data-editor="content"><span class="wp-media-buttons-icon"></span> <?php _e('Add Image'); ?>
        </button>
        <textarea name="sp_registration_title" class="sp_registration_title"
                  maxlength="80"><?php echo get_option('sp_registration_title'); ?></textarea>
        <textarea name="sp_registration_description" class="sp_registration_description"
                  maxlength="100"><?php echo get_option('sp_registration_description'); ?></textarea>
        <input name="sp_registration_disallow" type="text" class="sp_registration_disallow"
               value="<?php echo get_option('sp_registration_disallow'); ?>" maxlength="20">
        <input name="sp_registration_allow" type="text" class="sp_registration_allow"
               value="<?php echo get_option('sp_registration_allow'); ?>" maxlength="20">
    </div>

    <div style="float: left; margin-left: 30px; padding-top: 5px;">
        <p><span style="width: 80px; display: inline-block">Background:</span> <input type="text" maxlength="6" size="6" id="custom-bcakground" value="00ff00" /></p>
        <p><span style="width: 80px; display: inline-block">Border:</span> <input type="text" maxlength="6" size="6" id="custom-border" value="0000ff" /></p>
        <p><span style="width: 80px; display: inline-block">Allow:</span> <input type="text" maxlength="6" size="6" id="custom-allow" value="ff0000" /></p>
        <p><span style="width: 80px; display: inline-block">Disallow:</span> <input type="text" maxlength="6" size="6" id="custom-disallow" value="ff0000" /></p>
    </div>

    <script>
        $('#colorpickerField1, #colorpickerField2, #colorpickerField3, #colorpickerField4').ColorPicker({
            onSubmit: function(hsb, hex, rgb, el) {
                $(el).val(hex);
                $(el).ColorPickerHide();
            },
            onBeforeShow: function () {
                $(this).ColorPickerSetColor(this.value);
            }
        }).bind('keyup', function(){
            $(this).ColorPickerSetColor(this.value);
        });
    </script>

    <table class="form-table">
        <tbody>
        <tr>
            <th scope="row"><?php _e('Subscribe Window Position'); ?></th>
            <td>
                <fieldset>
                    <legend class="screen-reader-text"><span><?php _e('Default'); ?></span></legend>
                    <select id="sp_registration_position" name="sp_registration_position">
                        <?php
                        foreach ($positionArray as $position => $text) {
                            echo '<option value="' . $position . '" ' .
                                (get_option('sp_registration_position') ?
                                    (get_option('sp_registration_position') == $position ? 'selected' : '') :
                                    ($position == 'topCenter') ? 'selected' : '') .
                                '>' . $text . '</option>';
                        }
                        ?>
                    </select>
                    <a id="show-position" class="button"><?php _e('Show Preview'); ?></a>
                </fieldset>
            </td>
        </tr>
        </tbody>
    </table>

    <?php echo submit_button(); ?>
</form>

<div id="speedy-registration-notification" class="speedy-registration-notification"
     onclick="this.style.display = 'none';" style="display: none;" >
    <div class="speedy-registration-notification-inner-container">
        <div class="speedy-registration-notification-image-container">
            <img src="<?php echo get_option('sp_registration_image_url'); ?>" class="speedy-registration-notification-image" width="80" height="80"></div>
        <div class="speedy-registration-notification-text-container">
            <div class="speedy-registration-notification-title"><?php echo get_option('sp_registration_title'); ?></div>
            <div class="speedy-registration-notification-description"><?php echo get_option('sp_registration_description'); ?>
            </div>
        </div>
        <div style="clear: both;">
            <div class="speedy-registration-notification-button-container">
                <button
                    class="speedy-registration-notification-button speedy-registration-disallow-button"><?php echo get_option('sp_registration_disallow'); ?></button>
                <button
                    class="speedy-registration-notification-button speedy-registration-allow-button"><?php echo get_option('sp_registration_allow'); ?></button>
            </div>
            <div style="clear: both;"></div>
        </div>
    </div>
</div>
