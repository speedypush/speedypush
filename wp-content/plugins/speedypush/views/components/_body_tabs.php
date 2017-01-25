<div class="speedy-container">

    <div class="bs-docs-section">
        <div class="bs-callout bs-callout-<?php echo $colorScheme; ?>" id="callout-navbar-role">
            <h4><?php echo $page_title; ?></h4>
        </div>
    </div>

    <ul class="nav nav-tabs">
        <?php
        foreach ($arrayPages as $key => $page) {
            echo '<li class="' . ($activeTab == $key ? 'active' : '') . '">
                    <a href="?page=' . $page_link . '&tab=' . $key . '">' . (isset($arrayIcons[$key]) ? '<i class="fa ' . $arrayIcons[$key] . '"></i> ' : '') . $page . '</a>
				</li>';
        }
        ?>
    </ul>
    <div class="tab-container">
        <?php
        if (isset($arrayPages[$activeTab])) {
            require_once plugin_dir_path(__FILE__) . "../$page_dir/_$activeTab.php";
        }
        ?>
    </div>

</div>