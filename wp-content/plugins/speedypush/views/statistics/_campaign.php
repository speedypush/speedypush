<table id="stats" class="table table-striped table-bordered" cellspacing="0" width="100%">
    <thead>
        <th><?php _e('ID'); ?></th>
        <th><?php _e('Title'); ?></th>
        <th>
            <?php SpeedyPages::showInfo(__('Total number of sent push notifications.'), $setting); ?>
            <?php _e('Impression'); ?>
        </th>
        <th>
            <?php SpeedyPages::showInfo(__('Total number of click that push notification has.'), $setting); ?>
            <?php _e('Click'); ?>
        </th>
        <th>
            <?php SpeedyPages::showInfo(__('Total number of page visit that push notification has.'), $setting); ?>
            <?php _e('Engage'); ?>
        </th>
        <th>
            <?php SpeedyPages::showInfo(__('Total number of sales that push notification has.'), $setting); ?>
            <?php _e('Sales'); ?>
        </th>
        <th>
            <?php SpeedyPages::showInfo(__('Total amount of you earned by push notifications.'), $setting); ?>
            <?php _e('Revenue'); ?>
        </th>
        <th>
            <?php SpeedyPages::showInfo(__('Click through rate of push notifications.'), $setting); ?>
            <?php _e('CTR'); ?>
        </th>
        <th>
            <?php SpeedyPages::showInfo(__('Sales conversion rate of push notifications.'), $setting); ?>
            <?php _e('SCR'); ?>
        </th>
        <th><?php _e('Action'); ?></th>
        <th><?php _e('Stats'); ?></th>
        <th><?php _e('Dates'); ?></th>
    </thead>
    <tfoot>
        <th><?php _e('ID'); ?></th>
        <th><?php _e('Title'); ?></th>
        <th><?php _e('Impression'); ?></th>
        <th><?php _e('Click'); ?></th>
        <th><?php _e('Engage'); ?></th>
        <th><?php _e('Sales'); ?></th>
        <th><?php _e('Revenue'); ?></th>
        <th><?php _e('CTR'); ?></th>
        <th><?php _e('SCR'); ?></th>
        <th><?php _e('Action'); ?></th>
        <th><?php _e('Stats'); ?></th>
        <th><?php _e('Dates'); ?></th>
    </tfoot>
</table>