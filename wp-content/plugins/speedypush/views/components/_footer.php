<script>
    jQuery(document).ready(function () {
        Admin.pageName = '<?php echo @$_GET['page']; ?>';
        Admin.tab = '<?php echo(isset($activeTab) ? $activeTab : ''); ?>';
        Admin.startDate = '<?php echo(isset($_GET['start_date']) ? $_GET['start_date'] : ''); ?>';
        Admin.endDate = '<?php echo(isset($_GET['end_date']) ? $_GET['end_date'] : ''); ?>';
        Admin.timezone = '<?php echo date_default_timezone_get(); ?>';
        Admin.date = '<?php echo date('D M d Y H:i:s O'); ?>';
        Admin.init();
    });
</script>