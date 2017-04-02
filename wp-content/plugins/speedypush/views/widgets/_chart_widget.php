<?php

$stats = SpeedyPages::getTotalStatistics();

if ($stats && $stats['dates']) {

    ?>

    <!-- includes jQuery v2.2.4 & Chart.js v2.2.2 & nouislider v8.5.1 -->
    <link href="<?php echo SPEEDY_PLUGIN_URL; ?>assets/library/rangeslider/RangeSlider-all.min.css" rel="stylesheet">
    <script src="<?php echo SPEEDY_PLUGIN_URL; ?>assets/library/rangeslider/RangeSlider-all.min.js"></script>

    <!-- line chart canvas element -->
    <canvas id="ini" width="400" height="250"></canvas>

    <style>
        div.range-slider{
            width: 100% !important;
        }
    </style>

    <script>
        // this is just for debug
        randomTo = function (from, to) {
            return Math.floor(Math.random() * (to - from + 1) + from);
        };

        // line chart data
        var iniData = {
            labels: <?php echo json_encode($stats['dates']); ?>,
            datasets: [
                    <?php
                    foreach ($stats['statTypes'] as $statType => $vals) {
                        $opt = $stats['chartOptions'][$statType];
                        $opt['data'] = $stats['logs'][$statType];
                        echo json_encode($opt) . ",";
                    }
                    ?>
                ]
            },
            // create the options
            options = {
                scaleBeginAtZero: true,
                /*This is how to customize the way the labels look :) */
                tooltipTemplate: "<%if (label){%><%=label%>: <%}%>$<%= value %>",
                label: 'test'
            },
            // get line chart canvas
            ini = document.getElementById('ini').getContext('2d');

        rs = new RangeSliderChart({
            chartData: iniData,
            chartOpts: options,
            chartType: 'line',
            chartCTX: ini,
            initial: [0, 364]
        });
    </script>

<?php } else {

    echo '<em>' . __('Statistic data not found!') . '</em>';

} ?>