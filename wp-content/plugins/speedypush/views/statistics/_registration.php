<?php

$start = isset($_GET['start']) ? $_GET['start'] : SpeedyHelpers::getDateByTime('-3 months', 'Y-m-d');
$end = isset($_GET['end']) ? $_GET['end'] : date('Y-m-d');

$stats = SpeedyPages::getRegistrationStatistics($start, $end);

?>

<div style="text-align: right;">
    <?php _e('Date range'); ?>: <input id="daterange" type="text" name="daterange"
                                       value="<?php echo "$start - $end"; ?>"/>
</div>

<?php

if ($stats) {
    ?>

    <!-- line chart canvas element -->
    <canvas id="registrationChart" width="400" height="200"></canvas>

    <script>
        speedyAdmin.startDate = '<?php echo $start; ?>';
        speedyAdmin.endDate = '<?php echo $end; ?>';
        var ctx = document.getElementById("registrationChart");
        var registrationChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: [<?php echo $stats['labels']; ?>],
                datasets: [{
                    label: '',
                    data: [<?php echo $stats['totals']; ?>],
                    backgroundColor: [
                        'rgba(241, 196, 15, 0.9)',
                        'rgba(52, 152, 219, 0.9)',
                        'rgba(0, 128, 0, 0.9)',
                    ],
                    borderColor: [
                        'rgba(241, 196, 15, 1)',
                        'rgba(52, 152, 219, 1)',
                        'rgba(0, 128, 0, 1)',
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    yAxes: [{
                        stacked: true
                    }]
                },
                title: {
                    display: true,
                    text: 'Registration Stats Chart'
                }
            }
        });
    </script>

    <table id="table-conversion" class="table table-striped table-bordered" cellspacing="0" width="100%">
        <thead>
            <th><?php _e('Native Registration Conversion Rate'); ?></th>
            <th><?php _e('Custom Registration Conversion Rate'); ?></th>
        </thead>
        <tbody>
            <td><?php echo $stats['DCR']; ?>%</td>
            <td><?php echo $stats['CCR']; ?>%</td>
        </tbody>
    </table>

<?php } else {

    echo '<em>Statistic data not found!</em>';

} ?>