<?php

if (!empty($_GET['id'])) {
    Admin::updatePushStatus($_GET['id'], 0);
}

Admin::addMessage(__("Are you sure?"), 'noShow notice-title');
Admin::addMessage(__("You will not be able to recover!"), 'noShow notice-text');
Admin::addMessage(__("Yes, cancel push!"), 'noShow notice-confirm');
Admin::addMessage(__("No, do nothing."), 'noShow notice-cancel');

?>

<div class="bs-callout bs-callout-info speedy-extra-info">
    <?php _e('Push notifications will be sent.'); ?>
</div>

<table id="pushes" class="table table-striped table-bordered" cellspacing="0" width="100%">
    <thead>
        <th><?php _e('ID'); ?></th>
        <th><?php _e('Image'); ?></th>
        <th><?php _e('Title'); ?></th>
        <th><?php _e('Description'); ?></th>
        <th><?php _e('Url'); ?></th>
        <th><?php _e('Scheduled Date'); ?></th>
        <th><?php _e('Action'); ?></th>
    </thead>
    <tfoot>
        <th><?php _e('ID'); ?></th>
        <th><?php _e('Image'); ?></th>
        <th><?php _e('Title'); ?></th>
        <th><?php _e('Description'); ?></th>
        <th><?php _e('Url'); ?></th>
        <th><?php _e('Scheduled Date'); ?></th>
        <th><?php _e('Action'); ?></th>
    </tfoot>
</table>