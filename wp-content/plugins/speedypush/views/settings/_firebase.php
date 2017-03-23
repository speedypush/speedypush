<?php

SpeedyPages::updateVersion();
$gcm = SpeedyHelpers::getSettingOptions('sp_gcm', true);

?>
<?php if (SpeedyHelpers::checkManifestJsonFile()) { ?>

    <style>
        .notice-error {
            display: none;
        }
    </style>

<?php } ?>

<form method="POST">
    <table class="form-table">
        <tbody>
        <tr>
            <th scope="row"><label for="sp_gcm_project_name"><?php _e('Firebase Project Name'); ?></label></th>
            <td><input name="sp_gcm_project_name" type="text" id="sp_gcm_project_name"
                       value="<?php echo SpeedyHelpers::getOption('sp_gcm_project_name', $gcm, 'sp_gcm'); ?>"
                       class="regular-text"></td>
        </tr>
        <tr>
            <th scope="row"><label for="sp_gcm_sender_id"><?php _e('Firebase Sender ID'); ?></label></th>
            <td><input name="sp_gcm_sender_id" type="text" id="sp_gcm_sender_id"
                       value="<?php echo SpeedyHelpers::getOption('sp_gcm_sender_id', $gcm, 'sp_gcm'); ?>"
                       class="regular-text"></td>
        </tr>
        <tr>
            <th scope="row"><label for="sp_gcm_api_key"><?php _e('Firebase Api Key'); ?></label></th>
            <td><textarea name="sp_gcm_api_key" id="sp_gcm_api_key"
                          class="regular-text"><?php echo SpeedyHelpers::getOption('sp_gcm_api_key', $gcm, 'sp_gcm'); ?></textarea></td>
        </tr>
        </tbody>
    </table>

    <input type="hidden" name="type" value="sp_gcm" />
    <?php echo submit_button(); ?>
</form>
