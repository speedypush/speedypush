<?php if (SpeedyHelpers::checkManifestJsonFile()) { ?>

    <style>
        .notice-error {
            display: none;
        }
    </style>

<?php } ?>

<form method="POST">
    <?php settings_fields('sp_setting_gcm'); ?>
    <?php do_settings_sections('sp_setting_gcm'); ?>
    <table class="form-table">
        <tbody>
        <tr>
            <th scope="row"><label for="sp_gcm_project_name"><?php _e('Firebase Project Name'); ?></label></th>
            <td><input name="sp_gcm_project_name" type="text" id="sp_gcm_project_name"
                       value="<?php echo get_option('sp_gcm_project_name'); ?>"
                       class="regular-text" disabled></td>
        </tr>
        <tr>
            <th scope="row"><label for="sp_gcm_sender_id"><?php _e('Firebase Sender ID'); ?></label></th>
            <td><input name="sp_gcm_sender_id" type="text" id="sp_gcm_sender_id"
                       value="<?php echo get_option('sp_gcm_sender_id'); ?>"
                       class="regular-text" disabled></td>
        </tr>
        <tr>
            <th scope="row"><label for="sp_gcm_api_key"><?php _e('Firebase Api Key'); ?></label></th>
            <td><textarea name="sp_gcm_api_key" id="sp_gcm_api_key"
                          class="regular-text" disabled><?php echo get_option('sp_gcm_api_key'); ?></textarea></td>
        </tr>
        </tbody>
    </table>

    <?php echo submit_button(); ?>
</form>
