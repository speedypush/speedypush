<script>
    jQuery(document).ready(function () {
        speedyAdmin.pageName = '<?php echo @$_GET['page']; ?>';
        speedyAdmin.tab = '<?php echo(isset($activeTab) ? $activeTab : ''); ?>';
        speedyAdmin.startDate = '<?php echo(isset($_GET['start_date']) ? $_GET['start_date'] : ''); ?>';
        speedyAdmin.endDate = '<?php echo(isset($_GET['end_date']) ? $_GET['end_date'] : ''); ?>';
        speedyAdmin.timezone = '<?php echo date_default_timezone_get(); ?>';
        speedyAdmin.date = '<?php echo date('D M d Y H:i:s O'); ?>';
        speedyAdmin.init();
    });
</script>