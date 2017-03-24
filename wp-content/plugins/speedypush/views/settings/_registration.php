<?php

if ($_POST) {
    SpeedyPages::createCustomRegistrationCss();
}

SpeedyPages::addMessage(__("Are you sure?"), 'noShow notice-title');
SpeedyPages::addMessage(__("You will not be able to recover!"), 'noShow notice-text');
SpeedyPages::addMessage(__("Yes, clear cookies!"), 'noShow notice-confirm');
SpeedyPages::addMessage(__("No, do nothing."), 'noShow notice-cancel');

$type = 'sp_registration';
$registration = SpeedyHelpers::getSettingOptions($type, true);
$customCss = SpeedyPages::getCustomRegistrationCss();

$positionArray = array(
    'topLeft' => 'Top Left',
    'topCenter' => 'Top (default)',
    'topRight' => 'Top Right',
    'bottomRight' => 'Bottom Right',
    'bottomCenter' => 'Bottom',
    'bottomLeft' => 'Bottom Left'
);

?>

<div class="registration-templates">
    <ul class="nav nav-tabs">
        <li class="<?php echo ($template == 1) ? 'active' : ''; ?>">
            <a href="admin.php?page=speedy-settings&tab=registration&template=1">Classic</a>
        </li>
        <li class="<?php echo ($template == 2) ? 'active' : ''; ?>">
            <a href="admin.php?page=speedy-settings&tab=registration&template=2">Slim</a>
        </li>
    </ul>
</div>

<form id="customRegistrationForm" method="POST" class="registration-screen">
    <div class="bulk-push-wr registration-form">

        <div class="left">
            <div class="bulkPush registration-form">
                <div class="emoji">
                    <a id="emoji-list" class="button">
                        <?php _e('Emoji List'); ?>
                        <i class="fa fa-angle-double-down" aria-hidden="true"></i>
                    </a>
                    <ul>
                        <?php foreach (SpeedyPages::getEmojiList() as $emoji) { ?>
                            <li><?php _e($emoji); ?></li>
                        <?php } ?>
                    </ul>
                </div>
                <div style="clear: both"></div>
                
                <div class="leftSide">
                    <div class="thumbnail">
                        <img id="image_preview"
                             src="<?php echo SpeedyHelpers::getOption('sp_registration_image_url', $registration, $type); ?>">
                        <input type="hidden" name="sp_registration_image_url" id="image"
                               value="<?php echo SpeedyHelpers::getOption('sp_registration_image_url', $registration, $type); ?>">
                    </div>
                    <button type="button" id="speedy-media-button" class="button add_media" data-editor="content">
                        <span class="wp-media-buttons-icon"></span> <?php _e('Add Logo'); ?>
                    </button>
                    <div class="custom-registration-scroll">
                        <label title="<?php _e('Page scrolling feature can be tested on site (not control panel).'); ?>" class="label registration-scroll-label">
                            <input type="checkbox" name="sp_isScroll" value="1" class="registration-scroll-checkbox"
                                <?php echo SpeedyHelpers::getOption('sp_isScroll', $setting) == '1' ? 'checked' : ''; ?> />
                            <span><?php _e('Page Scroll'); ?></span>
                        </label>
                    </div>
                </div>
                
                <div class="rightSide">
                    <div class="input-box">
                        <div class="label"><?php _e('Title'); ?></div>
                        <input id="sp_registration_title" type="text" name="sp_registration_title" placeholder="Title" minlength="5" maxlength="60" class="large title"
                               value="<?php echo SpeedyHelpers::getOption('sp_registration_title', $registration, $type); ?>" required/>
                        <span id="sp_registration_title_limit" class="limit"></span>
                    </div>
                    <div class="input-box">
                        <div class="label"><?php _e('Description'); ?></div>
                        <textarea id="sp_registration_description" type="text" name="sp_registration_description" placeholder="Description" minlength="5" maxlength="100"
                                  class="large title" required><?php echo SpeedyHelpers::getOption('sp_registration_description', $registration, $type); ?></textarea>
                        <span id="sp_registration_description_limit" class="limit"></span>
                    </div>
                    <div class="input-box">
                        <div class="label"><?php _e('Allow'); ?></div>
                        <input id="sp_registration_allow" type="text" name="sp_registration_allow" placeholder="Allow" minlength="2" maxlength="20" class="large title"
                               value="<?php echo SpeedyHelpers::getOption('sp_registration_allow', $registration, $type); ?>" required/>
                        <span id="sp_registration_allow_limit" class="limit"></span>
                    </div>
                    <div class="input-box">
                        <div class="label"><?php _e('Disallow'); ?></div>
                        <input id="sp_registration_disallow" type="text" name="sp_registration_disallow" placeholder="Disallow" minlength="2" maxlength="20" class="large title"
                               value="<?php echo SpeedyHelpers::getOption('sp_registration_disallow', $registration, $type); ?>" required/>
                        <span id="sp_registration_disallow_limit" class="limit"></span>
                    </div>
                    <div class="input-box input-scroll <?php echo SpeedyHelpers::getOption('sp_isScroll', $setting) != '1' ? 'noShow' : ''; ?>">
                        <div class="label"><?php _e('Page Scroll Rate'); ?></div>
                        <input id="sp_scroll" type="number" name="sp_scroll" placeholder="75" min="25" max="99" class="large title"
                               value="<?php echo SpeedyHelpers::getOption('sp_scroll', $setting); ?>" required/>
                    </div>
                    <div class="input-box">
                        <fieldset>
                            <div class="label"><?php _e('Window Position'); ?></div>
                            <select id="sp_registration_position" name="sp_registration_position">
                                <?php
                                foreach ($positionArray as $position => $text) {
                                    echo '<option value="' . $position . '" ' .
                                        (SpeedyHelpers::getOption('sp_registration_position', $registration, $type) ?
                                            (SpeedyHelpers::getOption('sp_registration_position', $registration, $type) == $position ? 'selected' : '') :
                                            ($position == 'topCenter') ? 'selected' : '') .
                                        '>' . $text . '</option>';
                                }
                                ?>
                            </select>
                            <a id="show-position" class="button">
                                <i class="fa fa-eye" aria-hidden="true"></i>
                                <?php _e('Show Preview'); ?>
                            </a>
                            <a id="window-settings" class="button">
                                <?php _e('Window Settings'); ?>
                                <i class="fa fa-angle-double-down" aria-hidden="true"></i>
                            </a>
                        </fieldset>
                    </div>
                </div>
            </div>
        </div>

        <div class="registration-right"></div>
        
    </div>

    <div class="custom-registration-settings">
        <table class="table table-striped custom-registration-settings-table">
            <thead>
                <tr>
                    <th></th>
                    <th><?php _e('Window'); ?></th>
                    <th><?php _e('Title'); ?></th>
                    <th><?php _e('Description'); ?></th>
                    <th><?php _e('Allow'); ?></th>
                    <th><?php _e('Disallow'); ?></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($customCss as $default) { ?>
                <tr>
                    <td><?php echo $default['name']; ?></td>
                    <?php foreach ($default['data'] as $key => $data) { ?>
                        <td>
                            <?php if ($data != null) { ?>
                                <?php if ($default['numeric']) { ?>
                                    <input type="number" name="<?php echo $key; ?>" value="<?php echo $data['default']; ?>" class="custom-number" min="1" max="50"
                                           data-numeric="<?php echo ($default['numeric']) ? 1 : 0; ?>" data-important="<?php echo ($data['important']) ? 1 : 0; ?>"
                                           data-css="<?php echo $default['type']; ?>" data-template="<?php echo $data['name']; ?>" />
                                <?php } else { ?>
                                    <input type="text" name="<?php echo $key; ?>" value="<?php echo $data['default']; ?>" class="custom-color" maxlength="6"
                                           data-numeric="<?php echo ($default['numeric']) ? 1 : 0; ?>" data-important="<?php echo ($data['important']) ? 1 : 0; ?>"
                                           data-css="<?php echo $default['type']; ?>" data-template="<?php echo $data['name']; ?>" />
                                <?php } ?>
                            <?php } ?>
                        </td>
                    <?php } ?>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>

    <input type="hidden" name="sp_template" value="<?php echo $template; ?>" />
    <input type="hidden" name="type" value="sp_registration" />
    <?php echo submit_button(); ?>
    <?php if (isset($_COOKIE['speedy_subsId'])) { ?>
        <input type="button" id="clearCookies" class="button button-warning" value="<?php _e('Clear Cookies'); ?>"
            title="<?php _e('Custom Registration window shown again for testing on site.'); ?>" />
    <?php } ?>
</form>

<?php if ($template == 2) { ?>

    <div id="speedy-registration-notification" class="speedy-registration-notification registration-default-template-2"
         onclick="speedyAdmin.setDefaultPreviewPosition();">
        <div class="speedy-registration-notification-inner-container">
            <div class="speedy-registration-notification-image-container">
                <img src="<?php echo SpeedyHelpers::getOption('sp_registration_image_url', $registration, $type); ?>"
                     class="speedy-registration-notification-image">
            </div>
            <div class="speedy-registration-notification-text-container">
                <div class="speedy-registration-notification-title">
                    <?php echo SpeedyHelpers::getOption('sp_registration_title', $registration, $type); ?>
                </div>
                <div class="speedy-registration-notification-description">
                    <?php echo SpeedyHelpers::getOption('sp_registration_description', $registration, $type); ?>
                </div>
            </div>
            <div class="speedy-registration-notification-button-container">
                <div class="speedy-registration-notification-button speedy-registration-allow-button">
                    <?php echo SpeedyHelpers::getOption('sp_registration_allow', $registration, $type); ?>
                </div>
                <div class="speedy-registration-notification-button speedy-registration-disallow-button">
                    <?php echo SpeedyHelpers::getOption('sp_registration_disallow', $registration, $type); ?>
                </div>
            </div>
            <div style="clear:both"></div>
        </div>
    </div>

<?php } else { ?>

    <div id="speedy-registration-notification" class="speedy-registration-notification registration-default-template-1"
         onclick="speedyAdmin.setDefaultPreviewPosition();">
        <div class="speedy-registration-notification-inner-container">
            <div class="speedy-registration-notification-image-container">
                <img src="<?php echo SpeedyHelpers::getOption('sp_registration_image_url', $registration, $type); ?>"
                     class="speedy-registration-notification-image">
            </div>
            <div class="speedy-registration-notification-text-container">
                <div class="speedy-registration-notification-title">
                    <?php echo SpeedyHelpers::getOption('sp_registration_title', $registration, $type); ?>
                </div>
                <div class="speedy-registration-notification-description">
                    <?php echo SpeedyHelpers::getOption('sp_registration_description', $registration, $type); ?>
                </div>
            </div>
            <div style="clear: both;">
                <div class="speedy-registration-notification-button-container">
                    <button class="speedy-registration-notification-button speedy-registration-disallow-button">
                        <?php echo SpeedyHelpers::getOption('sp_registration_disallow', $registration, $type); ?>
                    </button>
                    <button class="speedy-registration-notification-button speedy-registration-allow-button">
                        <?php echo SpeedyHelpers::getOption('sp_registration_allow', $registration, $type); ?>
                    </button>
                </div>
                <div style="clear: both;"></div>
            </div>
        </div>
    </div>

<?php } ?>