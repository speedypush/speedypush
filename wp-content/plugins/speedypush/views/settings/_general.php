<?php

$type = SpeedyHelpers::getOption('sp_registrationType', $setting);
$postTypes = SpeedyPages::getCustomPostTypes();
$defaultPostTypes = SpeedyPages::getDefaultPostTypes();

?>

<form method="POST">
    <table class="form-table">
        <tbody>
            <tr>
                <th scope="row">
                    <?php SpeedyPages::showInfo(__('You can choose custom or native Google registration screen with this setting. If you want to use custom screen, you can create custom screen in Custom Registration tab in the settings.'), $setting); ?>
                    <?php _e('Registration Screen'); ?>
                </th>
                <td>
                    <fieldset>
                        <label title="passive">
                            <input type="radio" name="sp_registrationType"
                                   value="0" <?php echo SpeedyHelpers::getOption('sp_registrationType', $setting) == 0 ? 'checked' : ''; ?> />
                            <?php _e('Disabled (Off)'); ?>
                        </label><br>
                        <label title="active">
                            <input type="radio" name="sp_registrationType"
                                   value="1" <?php echo SpeedyHelpers::getOption('sp_registrationType', $setting) == 1 ? 'checked' : ''; ?> />
                            <?php _e('Native Registration'); ?>
                        </label><br>
                        <label title="active">
                            <input type="radio" name="sp_registrationType"
                                   value="2" <?php echo SpeedyHelpers::getOption('sp_registrationType', $setting) == 2 ? 'checked' : ''; ?> />
                            <?php _e('Custom Registration'); ?>
                        </label><br>
                    </fieldset>
                </td>
            </tr>
                <th scope="row">
                    <?php SpeedyPages::showInfo(__('You can send welcome push notification for new subscribers.'), $setting); ?>
                    <?php _e('Welcome Notification'); ?>
                </th>
                <td>
                    <fieldset>
                        <label title="passive">
                            <input type="radio" name="sp_welcomeNotification"
                                   value="0" <?php echo SpeedyHelpers::getOption('sp_welcomeNotification', $setting) == 0 ? 'checked' : ''; ?> />
                            <?php _e('Disabled (Off)'); ?>
                        </label><br>
                        <label title="active">
                            <input type="radio" name="sp_welcomeNotification"
                                   value="1" <?php echo SpeedyHelpers::getOption('sp_welcomeNotification', $setting) == 1 ? 'checked' : ''; ?> />
                            <?php _e('Send Welcome Message'); ?>
                        </label><br>
                    </fieldset>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <?php SpeedyPages::showInfo(__('You can add overlay behind the Google native registration screen.'), $setting); ?>
                    <?php _e('Overlay'); ?>
                </th>
                <td>
                    <fieldset>
                        <label title="passive">
                            <input type="radio" name="sp_overlay"
                                   value="0" <?php echo SpeedyHelpers::getOption('sp_overlay', $setting) == 0 ? 'checked' : ''; ?> />
                            <?php _e('Disabled (Off)'); ?>
                        </label><br>
                        <label title="active">
                            <input type="radio" name="sp_overlay"
                                   value="1" <?php echo SpeedyHelpers::getOption('sp_overlay', $setting) == 1 ? 'checked' : ''; ?> />
                            <?php _e('Show Overlay'); ?>
                        </label><br>
                    </fieldset>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <?php SpeedyPages::showInfo(__('You can open and close help messages.'), $setting); ?>
                    <?php _e('Panel Help Messages'); ?>
                </th>
                <td>
                    <fieldset>
                        <label title="passive">
                            <input type="radio" name="sp_helpMessages"
                                   value="0" <?php echo SpeedyHelpers::getOption('sp_helpMessages', $setting) == 0 ? 'checked' : ''; ?> />
                            <?php _e('Disabled (Off)'); ?>
                        </label><br>
                        <label title="active">
                            <input type="radio" name="sp_helpMessages"
                                   value="1" <?php echo SpeedyHelpers::getOption('sp_helpMessages', $setting) == 1 ? 'checked' : ''; ?> />
                            <?php _e('Show Messages'); ?>
                        </label><br>
                    </fieldset>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <?php SpeedyPages::showInfo(__('Events are user interactions with push notifications via click, sales, revenue etc.'), $setting); ?>
                    <?php _e('Google Analytics Event'); ?>
                </th>
                <td>
                    <fieldset>
                        <label title="passive">
                            <input type="radio" name="sp_gaEvent"
                                   value="0" <?php echo SpeedyHelpers::getOption('sp_gaEvent', $setting) == 0 ? 'checked' : ''; ?> />
                            <?php _e('Disabled (Off)'); ?>
                        </label><br>
                        <label title="active">
                            <input type="radio" name="sp_gaEvent"
                                   value="1" <?php echo SpeedyHelpers::getOption('sp_gaEvent', $setting) == 1 ? 'checked' : ''; ?> />
                            <?php _e('Send Event'); ?>
                        </label><br>
                    </fieldset>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <?php SpeedyPages::showInfo(__('In debug mode, you can see all action of Speedy Push with console logs in browser console.'), $setting); ?>
                    <?php _e('Debug Mode'); ?>
                </th>
                <td>
                    <fieldset>
                        <label title="passive">
                            <input type="radio" name="sp_debugMode"
                                   value="0" <?php echo SpeedyHelpers::getOption('sp_debugMode', $setting) == 0 ? 'checked' : ''; ?> />
                            <?php _e('Disabled (Off)'); ?>
                        </label><br>
                        <label title="active">
                            <input type="radio" name="sp_debugMode"
                                   value="1" <?php echo SpeedyHelpers::getOption('sp_debugMode', $setting) == 1 ? 'checked' : ''; ?> />
                            <?php _e('Active'); ?>
                        </label><br>
                    </fieldset>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <?php SpeedyPages::showInfo(__('You can choose two types of push message sending. Payload has many extra feature but it is slow because of encryption.'), $setting); ?>
                    <?php _e('Push Sending Type'); ?>
                </th>
                <td>
                    <fieldset>
                        <label title="active">
                            <input type="radio" name="sp_pushSendingType"
                                   value="0" <?php echo SpeedyHelpers::getOption('sp_pushSendingType', $setting) == 0 ? 'checked' : ''; ?> />
                            <?php _e('Simple Method'); ?>
                        </label><br>
                        <label title="active">
                            <input type="radio" name="sp_pushSendingType"
                                   value="1" <?php echo SpeedyHelpers::getOption('sp_pushSendingType', $setting) == 1 ? 'checked' : ''; ?> />
                            <?php _e('Payload'); ?>
                        </label><br>
                    </fieldset>
                </td>
            </tr>
            <?php if (SpeedyHelpers::getOption('sp_registrationType', $setting) == 2) { ?>
                <tr>
                    <th scope="row">
                        <?php SpeedyPages::showInfo(__('Customer can show Custom Registration screen again after click Allow button.'), $setting); ?>
                        <?php _e('Allow Button'); ?>
                    </th>
                    <td>
                        <fieldset>
                            <label title="active">
                                <input type="number" name="sp_registrationAllowTime" min="15" max="730"
                                       value="<?php echo SpeedyHelpers::getOption('sp_registrationAllowTime', $setting); ?>"
                                       class="registration-screen-number" />
                                <span class="registration-screen-settings"><?php _e('days later show Custom Registration screen again'); ?></span>
                            </label><br>
                        </fieldset>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <?php SpeedyPages::showInfo(__('Customer can show Custom Registration screen again after click Disallow button.'), $setting); ?>
                        <?php _e('Disallow Button'); ?>
                    </th>
                    <td>
                        <fieldset>
                            <label title="active">
                                <input type="number" name="sp_registrationDisallowTime" min="1" max="15"
                                       value="<?php echo SpeedyHelpers::getOption('sp_registrationDisallowTime', $setting); ?>"
                                       class="registration-screen-number" />
                                <span class="registration-screen-settings"><?php _e('days later show Custom Registration screen again'); ?></span>
                            </label><br>
                        </fieldset>
                    </td>
                </tr>
            <?php } ?>
            <tr>
                <th scope="row">
                    <?php SpeedyPages::showInfo(__('Select control panel minimum access level.'), $setting); ?>
                    <?php _e('Access Level'); ?>
                </th>
                <td>
                    <fieldset>
                        <label title="active">
                            <select name="sp_accessLevel">
                                <option value="manage_options" <?php echo SpeedyHelpers::getOption('sp_accessLevel', $setting) == 'manage_options' ? 'selected' : ''; ?>>Administrator</option>
                                <option value="publish_pages" <?php echo SpeedyHelpers::getOption('sp_accessLevel', $setting) == 'publish_pages' ? 'selected' : ''; ?>>Editor</option>
                                <option value="publish_posts" <?php echo SpeedyHelpers::getOption('sp_accessLevel', $setting) == 'publish_posts' ? 'selected' : ''; ?>>Author</option>
                            </select>
                        </label>
                    </fieldset>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <?php SpeedyPages::showInfo(__('Select custom post types to show content on existing posts list.'), $setting); ?>
                    <?php _e('Custom Post Types'); ?>
                </th>
                <td>
                    <div>
                        <?php foreach ($defaultPostTypes as $option) { ?>
                            <span class="tag label label-primary"><?php echo $option; ?></span>
                        <?php } ?>
                        <span class="tag label label-default speedy-post-types">
                            expand
                            <i class="fa fa-angle-double-down" aria-hidden="true"></i>
                        </span>
                    </div>
                    <div class="post-types">
                        <fieldset>
                            <?php foreach ([0, 1] as $count) { ?>
                                <div class="expand-float-left">
                                    <?php foreach ($postTypes as $option) { ?>
                                        <?php if (($count % 2) == 0) { ?>
                                            <div>
                                                <label style="margin: 0 0 2px 0 !important;">
                                                    <input type="checkbox" name="sp_customPostTypes[]" value="<?php echo $option; ?>"
                                                        <?php echo (in_array($option, $defaultPostTypes)) ? 'checked' : ''; ?> />
                                                    <span><?php echo $option; ?></span>
                                                </label>
                                            </div>
                                        <?php } ?>
                                        <?php $count++; ?>
                                    <?php } ?>
                                </div>
                            <?php } ?>
                        </fieldset>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
    <input type="hidden" name="sp_template" value="<?php echo $template; ?>" />
    <input type="hidden" name="sp_isScroll" value="<?php echo SpeedyHelpers::getOption('sp_isScroll', $setting); ?>" />
    <input type="hidden" name="sp_scroll" value="<?php echo SpeedyHelpers::getOption('sp_scroll', $setting); ?>" />
    <input type="hidden" name="type" value="sp_general" />
    <?php echo submit_button(); ?>
</form>
