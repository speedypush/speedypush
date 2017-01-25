<form action="options.php" method="POST">
    <?php settings_fields('sp_setting_general'); ?>
    <?php do_settings_sections('sp_setting_general'); ?>
    <table class="form-table">
        <tbody>
        <tr>
            <th scope="row"><?php _e('Registration Screen'); ?></th>
            <td>
                <fieldset>
                    <label title="active"><input type="radio" name="sp_registrationType"
                                                 value="0" <?php echo get_option('sp_registrationType') == 0 ? 'checked="checked"' : ''; ?>>
                        <?php _e('Disabled (Off)'); ?></label><br>
                    <label title="active"><input type="radio" name="sp_registrationType"
                                                 value="1" <?php echo get_option('sp_registrationType') == 1 ? 'checked="checked"' : ''; ?>>
                        <?php _e('Native'); ?></label><br>
                    <label title="active"><input type="radio" name="sp_registrationType"
                                                 value="2" <?php echo get_option('sp_registrationType') == 2 ? 'checked="checked"' : ''; ?>>
                        <?php _e('Custom'); ?></label><br>
                </fieldset>
            </td>
        </tr>
        <tr>
            <th scope="row"><?php _e('Push Send Method'); ?></th>
            <td>
                <fieldset>
                    <label title="active"><input type="radio" name="sp_pushSendMethod"
                                                 value="0" <?php echo get_option('sp_pushSendMethod') == 0 ? 'checked="checked"' : ''; ?>>
                        <?php _e('Simple Method'); ?></label><br>
                    <label title="active"><input type="radio" name="sp_pushSendMethod"
                                                 value="1" <?php echo get_option('sp_pushSendMethod') == 1 ? 'checked="checked"' : ''; ?>>
                        <?php _e('Payload'); ?></label><br>
                </fieldset>
            </td>
        </tr>
        <tr>
            <th scope="row"><?php _e('Overlay'); ?></th>
            <td>
                <fieldset>
                    <label title="active"><input type="radio" name="sp_overlay"
                                                 value="0" <?php echo get_option('sp_overlay') == 0 ? 'checked="checked"' : ''; ?>>
                        <?php _e('Disabled (Off)'); ?></label><br>
                    <label title="active"><input type="radio" name="sp_overlay"
                                                 value="1" <?php echo get_option('sp_overlay') == 1 ? 'checked="checked"' : ''; ?>>
                        <?php _e('Show'); ?></label>
                </fieldset>
            </td>
        </tr>
        <tr>
            <th scope="row"><?php _e('Debug Mode'); ?></th>
            <td>
                <fieldset>
                    <label title="active"><input type="radio" name="sp_debugMode"
                                                 value="1" <?php echo get_option('sp_debugMode') == 1 ? 'checked="checked"' : ''; ?>>
                        <?php _e('Active'); ?></label><br>
                    <label title="passive"><input type="radio" name="sp_debugMode"
                                                  value="0" <?php echo get_option('sp_debugMode') == 0 ? 'checked="checked"' : ''; ?>>
                        <?php _e('Passive'); ?></label><br>
                </fieldset>
            </td>
        </tr>

        </tbody>
    </table>

    <?php echo submit_button(); ?>
</form>
