<?php if (isset($_GET['update'])) { SpeedyPages::updateVersion(); } ?>
<?php $version = SpeedyHelpers::getSetting('sp_version'); ?>

<div class="speedy-container page-welcome">
    <div class="bs-docs-section">
        <div class="bs-callout bs-callout-info" id="callout-navbar-role">
            <h4><?php _e('Welcome'); ?></h4>
        </div>
    </div>

    <div class="tab-container">
        <?php if (!$version || $version->value != SPEEDY_VERSION) { ?>
            <p>
                <div class="bs-callout bs-callout-info speedy-extra-info">
                    <form method="POST">
                        <span>Speedy Push Wordpress plugin <?php _e(SPEEDY_VERSION); ?> version alive. </span>
                        <a href="admin.php?page=speedy-plugin&update=<?php _e(SPEEDY_VERSION); ?>">Update</a>
                        Speedy Push now.
                    </form>
                </div>
            </p>
        <?php } ?>

        <p>
            Speedy Push is a browser notification plugin developed for Wordpress & Woocommerce. Wordpress site users
            who allow notifications can receive web push notifications on desktop and mobile devices even when
            they are not using their website or their computer is off.
        </p>
        <p>
            <h4>Key Features</h4>
            <ul>
                <li>Easy to use.</li>
                <li>Unlimited push notifications and unlimited subscribers.</li>
                <li>All subscriber IDs saved in your database.</li>
                <li>Send real time or scheduled push notification.</li>
                <li>Choose different type registration windows.</li>
                <li>Create push notification so speedy about your old posts & products.</li>
                <li>Resend push notification from notification history.</li>
                <li>Preview push notification before you send notification to all your subscribers.</li>
                <li>Analyze your success of push notifications on statistics screen with clear graphics.</li>
                <li>Speedy Push fully integrated with Woocommerce.</li>
                <li>Widget for statistics.</li>
                <li>Choose expire date for notification.</li>
                <li>Easy Google Analytics integration.</li>
                <li>Google Chrome desktop & mobile support.</li>
                <li>Push notification testing before sending to subscribers.</li>
                <li>Custom post types support.</li>
                <li>Control panel access level (administrator, editor or author).</li>
                <li>Send notification with lovely emojies.</li>
                <li>Slim registration template.</li>
                <li>Registration template shown after page scroll.</li>
                <li>Registration template customizations (color, border, size, etc).</li>
                <li>Cookie cleaner for testing registration template on site.</li>
                <li>Emoji list for registration templates.</li>
                <li>Welcome notification for new subscribers.</li>
                <li>Firefox browser push notification support.</li>
            </ul>

            <h4>Coming Soon</h4>
            <ul>
                <li>Segmented push notification.</li>
                <li>New registration templates.</li>
                <li>A/B testing for push notification and registration templates.</li>
                <li>Safari browser push notification support.</li>
            </ul>

            <h4>Requirements</h4>
            <ul>
                <li>SSL Certificate</li>
                <li><a href="https://console.firebase.google.com" target="_blank">Free Firebase account</a></li>
                <li>GMP PHP Extension (Optional: for Payload)</li>
            </ul>

            <h4>Documentation</h4>
            <ul>
                <li><a href="https://youtu.be/aUAnbmmVulk" target="_blank">Quick Start Video</a></li>
                <li><a href="https://speedypush.com/docs/" target="_blank">Documentation</a></li>
            </ul>

            <h4>Changelog</h4>
            <ul>
                <li>
                    <div>16/11/2018 - v2.0.2</div>
                    <div>- Firefox browser push notification api changes (payload required)</div>
                </li>
                
                <li>
                    <div>29/09/2017 - v2.0.1</div>
                    <div>- Style file name conflict fix for some themes</div>
                </li>
                
                <li>
                    <div>01/04/2017 - v2.0.0</div>
                    <div>+ Custom post types support</div>
                    <div>+ Control panel access level (administrator, editor or author)</div>
                    <div>+ Send notification with lovely emojies</div>
                    <div>+ Slim registration template</div>
                    <div>+ Registration template shown after page scroll</div>
                    <div>+ Registration template customizations (color, border, size etc.)</div>
                    <div>+ Cookie cleaner for testing registration template on site.</div>
                    <div>+ Emoji list for registration templates</div>
                    <div>+ Welcome notification for new subscribers</div>
                    <div>+ Firefox browser push notification support</div>
                </li>
                
                <li>
                    <div>03/03/2017 - v1.1.0</div>
                    <div>+ Push notification testing before sending</div>
                    <div>- SQL old version table create fix</div>
                </li>
    
                <li>
                    <div>22/02/2017 - v1.0.1</div>
                    <div>- Panel style overwrite fix</div>
                </li>
    
                <li>
                    <div>20/02/2017 - v1.0.0</div>
                    <div>- Initial release</div>
                </li>
            </ul>
        </p>
    </div>

</div>