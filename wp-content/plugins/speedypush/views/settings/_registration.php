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

<?php if ($registrationType == 3) { ?>

    <form method="POST">
        <div class="registration-template">
            <img id="image_preview"
                 src="<?php echo SpeedyHelpers::getOption('sp_registration_image_url', $registration, $type) ? SpeedyHelpers::getOption('sp_registration_image_url', $registration, $type) : SPEEDY_PLUGIN_URL . 'assets/images/default-64.png'; ?>">
            <input type="hidden" name="sp_registration_image_url" id="image"
                   value="<?php echo SpeedyHelpers::getOption('sp_registration_image_url', $registration, $type); ?>">
            <button type="button" id="speedy-media-button" class="button add_media"
                    data-editor="content"><span class="wp-media-buttons-icon"></span> <?php _e('Add Image'); ?>
            </button>
            <textarea name="sp_registration_title" class="sp_registration_title"
                      maxlength="80"><?php echo SpeedyHelpers::getOption('sp_registration_title', $registration, $type); ?></textarea>
            <textarea name="sp_registration_description" class="sp_registration_description"
                      maxlength="100"><?php echo SpeedyHelpers::getOption('sp_registration_description', $registration, $type); ?></textarea>
            <input name="sp_registration_disallow" type="text" class="sp_registration_disallow"
                   value="<?php echo SpeedyHelpers::getOption('sp_registration_disallow', $registration, $type); ?>" maxlength="20">
            <input name="sp_registration_allow" type="text" class="sp_registration_allow"
                   value="<?php echo SpeedyHelpers::getOption('sp_registration_allow', $registration, $type); ?>" maxlength="20">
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
                                        (SpeedyHelpers::getOption('sp_registration_position', $registration, $type) ?
                                            (SpeedyHelpers::getOption('sp_registration_position', $registration, $type) == $position ? 'selected' : '') :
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
                <?php foreach ($customCss as $default) { ?>
                    <tr>
                        <td><?php echo $default['name']; ?></td>
                        <?php foreach ($default['data'] as $key => $data) { ?>
                            <td>
                                <?php if ($data != null) { ?>
                                    <?php if ($default['numeric']) { ?>
                                        <input type="number" name="<?php echo $key; ?>" value="<?php echo $data['default']; ?>" class="custom-number" min="1" max="50"
                                               data-numeric="<?php echo ($default['numeric']) ? 1 : 0; ?>" data-important="<?php echo ($data['important']) ? 1 : 0; ?>"
                                               data-css="<?php echo $default['type']; ?>" data-panel="<?php echo $data['panel']; ?>" data-template="<?php echo $data['name']; ?>" />
                                    <?php } else { ?>
                                        <input type="text" name="<?php echo $key; ?>" value="<?php echo $data['default']; ?>" class="custom-color" maxlength="6"
                                               data-numeric="<?php echo ($default['numeric']) ? 1 : 0; ?>" data-important="<?php echo ($data['important']) ? 1 : 0; ?>"
                                               data-css="<?php echo $default['type']; ?>" data-panel="<?php echo $data['panel']; ?>" data-template="<?php echo $data['name']; ?>" />
                                    <?php } ?>
                                <?php } ?>
                            </td>
                        <?php } ?>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>

        <input type="hidden" name="sp_registrationType" value="3" />
        <input type="hidden" name="type" value="sp_registration" />
        <?php echo submit_button(); ?>
    </form>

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

    <form method="POST">
        <div class="registration-template">
            <img id="image_preview"
                 src="<?php echo SpeedyHelpers::getOption('sp_registration_image_url', $registration, $type) ? SpeedyHelpers::getOption('sp_registration_image_url', $registration, $type) : SPEEDY_PLUGIN_URL . 'assets/images/default-64.png'; ?>">
            <input type="hidden" name="sp_registration_image_url" id="image"
                   value="<?php echo SpeedyHelpers::getOption('sp_registration_image_url', $registration, $type); ?>">
            <button type="button" id="speedy-media-button" class="button add_media"
                    data-editor="content"><span class="wp-media-buttons-icon"></span> <?php _e('Add Image'); ?>
            </button>
            <textarea name="sp_registration_title" class="sp_registration_title"
                      maxlength="80"><?php echo SpeedyHelpers::getOption('sp_registration_title', $registration, $type); ?></textarea>
            <textarea name="sp_registration_description" class="sp_registration_description"
                      maxlength="100"><?php echo SpeedyHelpers::getOption('sp_registration_description', $registration, $type); ?></textarea>
            <input name="sp_registration_disallow" type="text" class="sp_registration_disallow"
                   value="<?php echo SpeedyHelpers::getOption('sp_registration_disallow', $registration, $type); ?>" maxlength="20">
            <input name="sp_registration_allow" type="text" class="sp_registration_allow"
                   value="<?php echo SpeedyHelpers::getOption('sp_registration_allow', $registration, $type); ?>" maxlength="20">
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
                                        (SpeedyHelpers::getOption('sp_registration_position', $registration, $type) ?
                                            (SpeedyHelpers::getOption('sp_registration_position', $registration, $type) == $position ? 'selected' : '') :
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
                    <?php foreach ($customCss as $default) { ?>
                        <tr>
                            <td><?php echo $default['name']; ?></td>
                            <?php foreach ($default['data'] as $key => $data) { ?>
                                <td>
                                    <?php if ($data != null) { ?>
                                        <?php if ($default['numeric']) { ?>
                                            <input type="number" name="<?php echo $key; ?>" value="<?php echo $data['default']; ?>" class="custom-number" min="1" max="50"
                                                   data-numeric="<?php echo ($default['numeric']) ? 1 : 0; ?>" data-important="<?php echo ($data['important']) ? 1 : 0; ?>"
                                                   data-css="<?php echo $default['type']; ?>" data-panel="<?php echo $data['panel']; ?>" data-template="<?php echo $data['name']; ?>" />
                                        <?php } else { ?>
                                            <input type="text" name="<?php echo $key; ?>" value="<?php echo $data['default']; ?>" class="custom-color" maxlength="6"
                                                   data-numeric="<?php echo ($default['numeric']) ? 1 : 0; ?>" data-important="<?php echo ($data['important']) ? 1 : 0; ?>"
                                                   data-css="<?php echo $default['type']; ?>" data-panel="<?php echo $data['panel']; ?>" data-template="<?php echo $data['name']; ?>" />
                                        <?php } ?>
                                    <?php } ?>
                                </td>
                            <?php } ?>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <input type="hidden" name="sp_registrationType" value="2" />
        <input type="hidden" name="type" value="sp_registration" />
        <?php echo submit_button(); ?>
    </form>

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