<?php

$start = (isset($_GET['start']) ? $_GET['start'] : date('Y-m-d', strtotime('-3 months')));
$end = (isset($_GET['end']) ? $_GET['end'] : date('Y-m-d'));

$stats = SpeedyAdmin::getTotalStatistics($start, $end);

?>

<div style="text-align: right;">
    <?php _e('Date range'); ?>: <input id="daterange" type="text" name="daterange"
                                       value="<?php echo "$start - $end"; ?>"/>
</div>

<?php

if ($stats && $stats['logs'] && count($stats['logs'][1]) > 0) {
    ?>

    <!-- line chart canvas element -->
    <canvas id="totalChart" width="400" height="200"></canvas>

    <script>
        speedyAdmin.startDate = '<?php echo $start; ?>';
        speedyAdmin.endDate = '<?php echo $end; ?>';
        var ctx = document.getElementById("totalChart");
        var totalChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($stats['dates']); ?>,
                datasets: [
                    <?php
                    foreach ($stats['statTypes'] as $statType => $vals) {
                        $opt = $stats['chartOptions'][$statType];
                        $opt['data'] = $stats['logs'][$statType];
                        echo json_encode($opt) . ',';
                    }
                    ?>
                ]
            },
            options: {
                scaleBeginAtZero: true,
                tooltipTemplate: "<%if (label){%><%=label%>: <%}%>$<%= value %>",
                label: 'Total Stats Chart'
            }
        });
    </script>

    <table id="table-conversion" class="table table-striped table-bordered" cellspacing="0" width="100%">
        <thead>
            <th>
                <?php SpeedyHelpers::showInfo(__('Total number of sent push notifications.'), $setting); ?>
                <?php _e('Impression'); ?>
            </th>
            <th>
                <?php SpeedyHelpers::showInfo(__('Total number of click that push notification has.'), $setting); ?>
                <?php _e('Click'); ?>
            </th>
            <th>
                <?php SpeedyHelpers::showInfo(__('Total number of page visit that push notification has.'), $setting); ?>
                <?php _e('Engage'); ?>
            </th>
            <th>
                <?php SpeedyHelpers::showInfo(__('Total number of sales that push notification has.'), $setting); ?>
                <?php _e('Sales'); ?>
            </th>
            <th>
                <?php SpeedyHelpers::showInfo(__('Total amount of you earned by push notifications.'), $setting); ?>
                <?php _e('Revenue'); ?>
            </th>
            <th>
                <?php SpeedyHelpers::showInfo(__('Click through rate of push notifications.'), $setting); ?>
                <?php _e('Click Conversion Rate'); ?>
            </th>
            <th>
                <?php SpeedyHelpers::showInfo(__('Sales conversion rate of push notifications.'), $setting); ?>
                <?php _e('Sales Conversion Rate'); ?>
            </th>
        </thead>
        <tbody>
            <td><?php echo $stats['total']['Impression']; ?></td>
            <td><?php echo $stats['total']['Click']; ?></td>
            <td><?php echo $stats['total']['Engage']; ?></td>
            <td><?php echo $stats['total']['Sales']; ?></td>
            <td><?php echo $stats['total']['Revenue']; ?></td>
            <td><?php echo $stats['total']['CTR']; ?>%</td>
            <td><?php echo $stats['total']['SCR']; ?>%</td>
        </tbody>
    </table>

<?php } else {

    echo '<em>' . __('Statistic data not found!') . '</em>';

} ?>