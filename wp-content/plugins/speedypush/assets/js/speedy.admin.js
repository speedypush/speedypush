/* Panel js */
var speedyAdmin = {
    pageName: 'speedy-plugin',
    tab: null,
    date: null,
    resetChart: function () {

        jQuery('.speedy-graph').remove();
        jQuery('button.closeChart').hide();
        jQuery('button.showChart').show();
    },
    setCampaignChart: function (labels, datasets) {

        var ctx = document.getElementById('campaignChart');
        var campaignChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: datasets
            },
            options: {
                scaleBeginAtZero: true,
                tooltipTemplate: "<%if (label){%><%=label%>: <%}%>$<%= value %>",
                label: 'Campaign Stat Chart'
            }
        });
    },
    setFormat: function (time) {

        return time.toLocaleString('en-US',
            {
                year: 'numeric', month: 'short', hour12: false,
                day: 'numeric', hour: '2-digit', minute: '2-digit',
                timeZone: speedyAdmin.timezone
            }
        );
    },
    addMinutes: function (date, minutes) {

        return new Date(date.getTime() + (minutes * 60000));
    },
    clearCookies: function () {

        var cookies = document.cookie.split(';');
        jQuery.each(cookies, function(i, obj) {
            var pairs = obj.split('=');
            if (pairs.length == 2) {
                var key = pairs[0].trim();
                if (key.indexOf('speedy_') === 0) {
                    speedy.setCookie(key, 0, -1);
                }
            }
        });
    },
    setClearCookies: function () {

        swal({
            title: jQuery('#swal.notice-title').html(),
            text: jQuery('#swal.notice-text').html(),
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#EF9B25',
            confirmButtonText: jQuery('#swal.notice-confirm').html(),
            cancelButtonText: jQuery('#swal.notice-cancel').html(),
            closeOnConfirm: true
        },
        function(isConfirm){
            if (isConfirm) {
                speedyAdmin.clearCookies();
                jQuery('#clearCookies').hide();
            }
        });
    },
    setCustomRegistration: function () {

        var inputs = jQuery('.custom-registration-settings input');
        jQuery.each(inputs, function (i, elem) {
            var el = jQuery(elem);
            var value = el.val();
            var numeric = el.attr('data-numeric');
            var important = el.attr('data-important');
            var css = el.attr('data-css');
            var panel = el.attr('data-panel');
            var template = el.attr('data-template');
            var data = (numeric == '1') ? (value + 'px') : ('#' + value);
            
            if (important == '1') {
                jQuery(panel).each(function () {
                    this.style.setProperty(css, data, 'important');
                });
                jQuery(template).each(function () {
                    this.style.setProperty(css, data, 'important');
                });
            } else {
                jQuery(panel).css(css, data);
                jQuery(template).css(css, data);
            }
        });
    },
    setDefaultPreviewPosition: function () {

        var templateId = jQuery('input[name=sp_template]').val();
        var tempClass = 'registration-default-template-' + templateId;
        jQuery('#speedy-registration-notification').removeAttr('class')
            .addClass('speedy-registration-notification')
            .addClass(tempClass)
            .show();
    },
    setRegistrationPreview: function () {

        var title = jQuery('.registration-screen #sp_registration_title').val();
        var description = jQuery('.registration-screen #sp_registration_description').val();
        var allow = jQuery('.registration-screen #sp_registration_allow').val();
        var disallow = jQuery('.registration-screen #sp_registration_disallow').val();
        var image = jQuery('.registration-screen #image_preview').attr('src');

        jQuery('.speedy-registration-notification .speedy-registration-notification-title').html(title);
        jQuery('.speedy-registration-notification .speedy-registration-notification-description').html(description);
        jQuery('.speedy-registration-notification .speedy-registration-allow-button').html(allow);
        jQuery('.speedy-registration-notification .speedy-registration-disallow-button').html(disallow);
        jQuery('.speedy-registration-notification .speedy-registration-notification-image-container img').attr('src', image);
    },
    setEmoji: function () {

        speedyAdmin.pushElement = (jQuery('#bulkTitle').length > 0) ? jQuery('#bulkTitle') : jQuery('#sp_registration_title');
        speedyAdmin.pushElement = (speedyAdmin.pushElement.length > 0) ? speedyAdmin.pushElement : jQuery('#sp_welcome_title');
        speedyAdmin.pushLength = (typeof speedyAdmin.pushElement.val() != 'undefined') ? speedyAdmin.pushElement.val().length : 0;
        
        jQuery('#bulkTitle, #bulkDescription, #sp_registration_title, #sp_registration_description, #sp_registration_disallow, #sp_registration_allow, #sp_welcome_title, #sp_welcome_description').click(function() {
            speedyAdmin.pushElement = jQuery(this);
            speedyAdmin.pushLength = speedyAdmin.pushElement.caret().start;
        }).keyup(function() {
            speedyAdmin.pushElement = jQuery(this);
            speedyAdmin.pushLength = speedyAdmin.pushElement.caret().start;
        }).keypress(function() {
            speedyAdmin.pushElement = jQuery(this);
            speedyAdmin.pushLength = speedyAdmin.pushElement.caret().start;
        });
        
        jQuery('.emoji ul li').click(function() {
            var pushLength = speedyAdmin.pushLength;
            var emoji = jQuery(this).children('img').attr('alt');
            emoji = (typeof emoji == 'undefined') ? jQuery(this).html() : emoji;
            var data = speedyAdmin.pushElement.val();
            var output = [data.slice(0, pushLength), emoji, data.slice(pushLength)].join('');
            speedyAdmin.pushElement.val(output);
            speedyAdmin.pushElement.trigger('keyup');
            speedyAdmin.pushLength = pushLength + 2;
            speedyAdmin.pushElement.caret({start: speedyAdmin.pushLength, end: speedyAdmin.pushLength});
        });
        
        jQuery('.emoji a#emoji-list').click(function() {
            jQuery('.emoji ul').slideToggle();
        });
    },
    showSuccessMessage: function (elem) {

        if (elem.length) {
            swal({
                type: 'success',
                title: 'Success',
                text: elem.html(),
                html: true,
                timer: 5000
            });
        }
    },
    showErrorMessage: function (elem) {

        if (elem.length) {
            swal({
                type: 'error',
                title: 'Error!',
                text: elem.html(),
                html: true,
                timer: 5000
            });
        }
    },
    afterLoadingPage: function () {

        var pg = speedyAdmin.pageName;
        var tb = speedyAdmin.tab;

        if (pg == 'speedy-new') { /* page: speedy-new */

            speedyAdmin.showErrorMessage(jQuery('#swal.notice-error'));
            speedyAdmin.showSuccessMessage(jQuery('#swal.notice-success'));

            jQuery('#submit').removeAttr('disabled');

            jQuery('#speedy-media-button').click(function (e) {
                e.preventDefault();
                var image = wp.media({
                    title: 'Upload Image',
                    multiple: false
                }).open()
                    .on('select', function (e) {
                        var uploaded_image = image.state().get('selection').first();
                        var image_url = uploaded_image.toJSON().url;
                        jQuery('#image').val(image_url);
                        jQuery('#image_preview').attr('src', image_url);
                        jQuery('.bulk-push-wr .right .pp img').attr('src', image_url);
                    });
            });

            jQuery(document).ready(function() {

                if (jQuery('#bulkTitle').val().length > 1) {
                    jQuery('#bulkUrl').trigger('keyup');
                    jQuery('#bulkDescription').trigger('keyup');
                    jQuery('#bulkTitle').trigger('keyup');
                }

                jQuery('#testPush').click(function () {
                    var validator = jQuery('#bulkPushForm').validate();
                    var isValid = validator.form();
                    if (isValid) {
                        speedy.options.isTest = '1';
                        speedy.options.type = '1';
                        speedy.initialize();
                        setTimeout(function () {
                            jQuery('#testPush').attr('disabled', true);
                            setTimeout(function () {
                                jQuery('#testPush').attr('disabled', false);
                            }, 3000);
                        }, 200);
                    }
                });
                
                speedyAdmin.setEmoji();

            });

            jQuery(document).on('click', 'button.create-push', function () {
                var tr = jQuery(this).parents('tr');
                var image = jQuery('.data-image img', tr).attr('src');
                var title = jQuery('.post-title', tr).html();
                var desc = jQuery('.data-description', tr).html();
                var url = jQuery('.data-url', tr).html();

                jQuery('#bulkPushForm').slideDown();
                jQuery('#bulkUrl').val(url).trigger('keyup');
                var length = jQuery('#bulkDescription').attr('maxlength');
                jQuery('#bulkDescription').val(desc.substring(0, length)).trigger('keyup');
                length = jQuery('#bulkTitle').attr('maxlength');
                jQuery('#bulkTitle').val(title.substring(0, length)).trigger('keyup');
                jQuery('#bulkPushForm #image_preview').attr('src', image);
                if (typeof image != 'undefined') {
                    jQuery('#bulkPushForm #image').val(image);
                }
                jQuery('.bulk-push-wr .right .pp img').attr('src', image);
            });

            jQuery('.bulkPush .rightSide .option .sub-option').each(function () {
                var p = jQuery(this);
                jQuery('input', p).click(function () {
                    if (jQuery('input:checked', p).val() == 'schedule') {
                        jQuery('.wr', p).slideDown();
                    } else {
                        jQuery('.wr', p).slideUp();
                        jQuery('.scheduleTime').hide();
                    }
                });
            });

            jQuery('body').on('change click keyup keydown', '.hours, .minutes', function () {
                var hours = jQuery('.hours').val();
                var minutes = jQuery('.minutes').val();

                var total = (parseInt(hours) * 60) + parseInt(minutes);
                var result = 'Send approximately: ' + speedyAdmin.setFormat(speedyAdmin.addMinutes(new Date(speedyAdmin.date), total));
                jQuery('.scheduleTime').html(result);
                jQuery('.scheduleTime').show();
            });

            jQuery('#bulkPushForm').validate();

            jQuery('#bulkTitle').limit({limit: 50, result: jQuery('#bulkTitleLimit')}).keyup(function () {
                jQuery('.pp .title').html(jQuery(this).val());
            });

            jQuery('#bulkDescription').limit({limit: 100, result: jQuery('#bulkDescriptionLimit')}).keyup(function () {
                jQuery('.pp .desc').html(jQuery(this).val());
            });

            jQuery('#bulkUrl').limit({limit: 120, result: jQuery('#bulkUrlLimit')}).keyup(function () {
                jQuery('.pp .url').html(jQuery(this).val());
            });

            jQuery('#existing-pushes').DataTable({
                "processing": true,
                "serverSide": true,
                "ajax": {
                    "url": ajaxurl,
                    "type": "POST",
                    "data": {
                        "action": "ajaxAdmin",
                        "method": "getExistingPosts",
                        "pushes_length": jQuery('#existing-pushes_length select option:selected').val()
                    }
                },
                "order": [[0, "desc"]],
                "columnDefs": [
                    {"targets": 1, "orderable": false},
                    {"targets": 2, "orderable": false},
                    {"targets": 3, "orderable": false},
                    {"targets": 4, "orderable": false},
                    {"targets": 5, "orderable": false},
                    {"targets": 6, "orderable": false}
                ],
                "columns": [
                    {"width": "5%", "data": "id", "className": "xs"},
                    {"width": "5%", "data": "image", "className": "data-image"},
                    {"width": "30%", "data": "title", "className": "data-title"},
                    {"width": "40%", "data": "description", "className": "data-description"},
                    {"width": "0", "data": "url", "className": "data-url noShow"},
                    {"width": "15%", "data": "date"},
                    {"width": "5%", "data": "action"}
                ]
            });

            jQuery('input[name="daterange"]').daterangepicker({
                    locale: {
                        format: 'YYYY-MM-DD'
                    }
                },
                function (start, end, label) {
                    window.location.href = '?page=speedy-new&tab=' + tb + '&start_date=' + start.format('YYYY-MM-DD') + '&end_date=' + end.format('YYYY-MM-DD');
                }
            );

        } else if (pg == 'speedy-pushes') { /* page: speedy-pushes */

            jQuery('#pushes').DataTable({
                "processing": true,
                "serverSide": true,
                "ajax": {
                    "url": ajaxurl,
                    "type": "POST",
                    "data": {
                        "action": "ajaxAdmin",
                        "method": "getPushes",
                        "status": (tb == "processing" ? 1 : (tb == "scheduled" ? 2 : 0)),
                        "pushes_length": jQuery('#pushes_length select option:selected').val()
                    }
                },
                "order": [[0, "desc"]],
                "columnDefs": [
                    {"targets": 1, "orderable": false},
                    {"targets": 2, "orderable": false},
                    {"targets": 3, "orderable": false},
                    {"targets": 4, "orderable": false},
                    {"targets": 5, "orderable": false},
                    {"targets": 6, "orderable": false}
                ],
                "columns": [
                    {"width": "5%", "data": "id", "className": "xs"},
                    {"width": "5%", "data": "image", "className": "data-image"},
                    {"width": "30%", "data": "title"},
                    {"width": "40%", "data": "description"},
                    {"width": "0", "data": "url", "className": "noShow"},
                    {"width": "15%", "data": "date"},
                    {"width": "5%", "data": "action"}
                ]
            });

        } else if (pg == 'speedy-subscribers') { /* page: speedy-subscribers */

            jQuery('#subscriptions').DataTable({
                "processing": true,
                "serverSide": true,
                "ajax": {
                    "url": ajaxurl,
                    "type": "POST",
                    "data": {
                        "action": "ajaxAdmin",
                        "method": "getSubscriptions",
                        "status": (tb == "active-subscribers") ? 1 : 0,
                        "subscriptions_length": jQuery('#subscriptions_length select option:selected').val()
                    }
                },
                "order": [[0, "desc"]],
                "columnDefs": [
                    {"targets": 1, "orderable": false},
                    {"targets": 2, "orderable": false},
                    {"targets": 3, "orderable": false},
                    {"targets": 4, "orderable": false},
                    {"targets": 5, "orderable": false},
                    {"targets": 6, "orderable": false}
                ],
                "columns": [
                    {"width": "5%", "data": "id", "className": "xs"},
                    {"width": "26%", "data": "subscription_id"},
                    {"width": "22%", "data": "auth_id"},
                    {"width": "22%", "data": "p256dh"},
                    {"width": "5%", "data": "browser", "className": "align-center"},
                    {"width": "15%", "data": "date"},
                    {"width": "5%", "data": "action"}
                ]
            });

        } else if (pg == 'speedy-statistics') { /* page: speedy-statistics */

            if (tb == 'campaign') { /* tab: custom */

                jQuery(document).on('click', 'button.showChart', function () {
                    speedyAdmin.resetChart();
                    var index = jQuery(this).closest('tr').index();
                    var dates = JSON.parse(decodeURIComponent(jQuery('#stats > tbody > tr:eq('+index+') .dates').html()));
                    var stats = JSON.parse(decodeURIComponent(jQuery('#stats > tbody > tr:eq('+index+') .stats').html()));
                    var html = '<tr class="speedy-graph"><td colspan="10"><canvas id="campaignChart" width="400" height="200"></canvas></td></tr>';
                    jQuery('#stats > tbody > tr').eq(index).after(html);
                    jQuery(this).hide();
                    jQuery('#stats > tbody > tr:eq(' + index + ') button.closeChart').show();
                    speedyAdmin.setCampaignChart(dates, stats);
                });

                jQuery(document).on('click', 'button.closeChart', function () {
                    speedyAdmin.resetChart();
                });

                $statDatatable = jQuery('#stats').DataTable({
                    "processing": true,
                    "serverSide": true,
                    "orderable": false,
                    "ajax": {
                        "url": ajaxurl,
                        "type": "POST",
                        "data": {
                            "action": "ajaxAdmin",
                            "method": "getStats",
                            "stats_length": jQuery('#stats_length select option:selected').val()
                        }
                    },
                    "order": [[0, "desc"]],
                    "columnDefs": [
                        {"targets": 1, "orderable": false},
                        {"targets": 2, "orderable": false},
                        {"targets": 3, "orderable": false},
                        {"targets": 4, "orderable": false},
                        {"targets": 5, "orderable": false},
                        {"targets": 6, "orderable": false},
                        {"targets": 7, "orderable": false},
                        {"targets": 8, "orderable": false},
                        {"targets": 9, "orderable": false},
                        {"targets": 10, "orderable": false},
                        {"targets": 11, "orderable": false}
                    ],
                    "columns": [
                        {"width": "5%", "data": "id"},
                        {"width": "26%", "data": "title"},
                        {"width": "10%", "data": "Impression", "className": "align-center"},
                        {"width": "8%", "data": "Click", "className": "align-center"},
                        {"width": "8%", "data": "Engage", "className": "align-center"},
                        {"width": "8%", "data": "Sales", "className": "align-center"},
                        {"width": "10%", "data": "Revenue", "className": "align-center"},
                        {"width": "7%", "data": "CTR", "className": "align-center"},
                        {"width": "7%", "data": "SCR", "className": "align-center"},
                        {"width": "11%", "data": "action"},
                        {"width": "0", "data": "dates", "className": "dates noShow"},
                        {"width": "0", "data": "stats", "className": "stats noShow"}
                    ]
                });

            } else if (tb == 'total' || tb == 'registration') { /* tab: total || registration */

                jQuery('input[name="daterange"]').daterangepicker({
                        locale: {
                            format: 'YYYY-MM-DD'
                        }
                    },
                    function (start, end, label) {
                        window.location.href = '?page=speedy-statistics&tab=' + tb + '&start=' + start.format('YYYY-MM-DD') + '&end=' + end.format('YYYY-MM-DD');
                    }
                );

            }

        } else if (pg == 'speedy-settings') { /* page: speedy-settings */

            jQuery('#customRegistrationForm').validate();
            jQuery('#customWelcomeForm').validate();

            jQuery('#sp_registration_title').limit({limit: 60, result: jQuery('#sp_registration_title_limit')});
            jQuery('#sp_registration_description').limit({limit: 80, result: jQuery('#sp_registration_description_limit')});
            jQuery('#sp_registration_allow').limit({limit: 20, result: jQuery('#sp_registration_allow_limit')});
            jQuery('#sp_registration_disallow').limit({limit: 20, result: jQuery('#sp_registration_disallow_limit')});

            jQuery('#sp_welcome_title').limit({limit: 50, result: jQuery('#sp_welcome_title_limit')}).keyup(function () {
                jQuery('.pp .title').html(jQuery(this).val());
            });

            jQuery('#sp_welcome_description').limit({limit: 100, result: jQuery('#sp_welcome_description_limit')}).keyup(function () {
                jQuery('.pp .desc').html(jQuery(this).val());
            });

            jQuery('#sp_welcome_url').limit({limit: 120, result: jQuery('#sp_welcome_url_limit')}).keyup(function () {
                jQuery('.pp .url').html(jQuery(this).val());
            });

            jQuery(document).ready(function () {

                if (jQuery('#sp_registration_title').length > 0 && jQuery('#sp_registration_title').val().length > 1) {
                    jQuery('#sp_registration_allow').trigger('keyup');
                    jQuery('#sp_registration_disallow').trigger('keyup');
                    jQuery('#sp_registration_description').trigger('keyup');
                    jQuery('#sp_registration_title').trigger('keyup');
                }

                if (jQuery('#sp_welcome_title').length > 0 && jQuery('#sp_welcome_title').val().length > 1) {
                    jQuery('#sp_welcome_url').trigger('keyup');
                    jQuery('#sp_welcome_description').trigger('keyup');
                    jQuery('#sp_welcome_title').trigger('keyup');
                }

                jQuery('#speedy-media-button').click(function (e) {
                    e.preventDefault();
                    var image = wp.media({
                        title: 'Upload Image',
                        multiple: false
                    }).open()
                        .on('select', function (e) {
                            var uploaded_image = image.state().get('selection').first();
                            var image_url = uploaded_image.toJSON().url;
                            jQuery('#image_preview').attr('src', image_url);
                            jQuery('#image').val(image_url);
                            jQuery('#icon').val(image_url);
                            jQuery('.bulk-push-wr .right .pp img').attr('src', image_url);
                            speedyAdmin.setRegistrationPreview();
                        });
                });

                jQuery('#show-position').click(function () {
                    speedyAdmin.setRegistrationPreview();
                    jQuery('#speedy-registration-notification').removeAttr('class')
                        .addClass('speedy-registration-notification')
                        .addClass(jQuery('#sp_registration_position option:selected').val())
                        .show();
                });

                jQuery('#sp_registration_position').change(function () {
                    speedyAdmin.setRegistrationPreview();
                    jQuery('#speedy-registration-notification').removeAttr('class')
                        .addClass('speedy-registration-notification')
                        .addClass(jQuery('#sp_registration_position option:selected').val())
                        .show();
                });

                jQuery('body').on('change click keyup keydown', '.registration-screen', function () {
                    speedyAdmin.setRegistrationPreview();
                });

                jQuery('#window-settings').click(function () {
                    jQuery('.custom-registration-settings').toggle();
                });

                jQuery('.custom-color').ColorPicker({
                    onSubmit: function(hsb, hex, rgb, el) {
                        jQuery(el).val(hex);
                        jQuery(el).ColorPickerHide();
                    },
                    onBeforeShow: function () {
                        jQuery(this).ColorPickerSetColor(this.value);
                    },
                    onChange: function (hsb, hex, rgb, el) {
                        jQuery(el).val(hex);
                        speedyAdmin.setCustomRegistration();
                    }
                }).bind('keyup', function(){
                    jQuery(this).ColorPickerSetColor(this.value);
                });

                jQuery(document).on('change click keyup keydown', '.custom-registration-settings input', function () {
                    speedyAdmin.setCustomRegistration();
                });

                jQuery(document).on('change click keyup keydown', '.colorpicker_submit', function () {
                    speedyAdmin.setCustomRegistration();
                });

                jQuery(document).on('click', '.speedy-post-types', function () {
                    jQuery('.post-types').slideToggle();
                });

                jQuery('input[name=sp_isScroll]').click(function () {
                    if (jQuery(this).attr('checked')) {
                        jQuery('.input-scroll').slideDown();
                    } else {
                        jQuery('.input-scroll').slideUp();
                    }
                });

                jQuery('#clearCookies').click(function () {
                    speedyAdmin.setClearCookies();
                });

                jQuery('#welcomePush').click(function () {
                    var validator = jQuery('#customWelcomeForm').validate();
                    var isValid = validator.form();
                    if (isValid) {
                        speedy.options.isTest = '1';
                        speedy.options.type = '1';
                        speedy.initialize();
                        setTimeout(function () {
                            jQuery('#welcomePush').attr('disabled', true);
                            setTimeout(function () {
                                jQuery('#welcomePush').attr('disabled', false);
                            }, 3000);
                        }, 200);
                    }
                });

                speedyAdmin.setEmoji();

            });

        }
    },
    redirect: function (location) {

        swal({
            title: jQuery('#swal.notice-title').html(),
            text: jQuery('#swal.notice-text').html(),
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#DD6B55',
            confirmButtonText: jQuery('#swal.notice-confirm').html(),
            cancelButtonText: jQuery('#swal.notice-cancel').html(),
            closeOnConfirm: false
        },
        function(isConfirm){
            if (isConfirm) {
                window.location.href = location;
            }
        });
    },
    sendTestPush: function (subsId) {

        var data = {action: 'sendTestPush', subsId: subsId};

        if (jQuery('#bulkTitle').length > 0) {
            data.title = jQuery('#bulkTitle').val();
            data.description = jQuery('#bulkDescription').val();
            data.url = jQuery('#bulkUrl').val();
            data.image = jQuery('#image').val();
        }

        if (jQuery('#sp_welcome_title').length > 0) {
            data.title = jQuery('#sp_welcome_title').val();
            data.description = jQuery('#sp_welcome_description').val();
            data.url = jQuery('#sp_welcome_url').val();
            data.image = jQuery('#image').val();
        }

        jQuery.post(ajaxurl, data, function (result) {
            if (result.payload == 0) {
                speedyAdmin.showErrorMessage(jQuery('#swal.notice-payload-error'));
            }
        }, 'json');
    },
    init: function () {

        speedyAdmin.afterLoadingPage();
    }
};