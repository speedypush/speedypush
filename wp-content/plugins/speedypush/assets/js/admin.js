/* Panel js */
var Admin = {
    pageName: 'speedy-plugin',
    tab: null,
    date: null,
    afterLoadingPage: function () {

        var pg = Admin.pageName;
        var tb = Admin.tab;

        if (pg == "speedy-new") { /* page: speedy-new */

            if ($("#swal.notice-error").length) {
                swal({
                    type: "error",
                    title: "Error!",
                    text: $("#swal.notice-error").html(),
                    html: true,
                    timer: 5000
                });
            }
            
            if ($("#swal.notice-success").length) {
                swal({
                    type: "success",
                    title: "Success",
                    text: $("#swal.notice-success").html(),
                    html: true,
                    timer: 5000
                });
            }

            $("#submit").removeAttr('disabled');

            $('#speedy-media-button').click(function (e) {
                e.preventDefault();
                var image = wp.media({
                    title: 'Upload Image',
                    multiple: false
                }).open()
                    .on('select', function (e) {
                        var uploaded_image = image.state().get('selection').first();
                        var image_url = uploaded_image.toJSON().url;
                        $('#image').val(image_url);
                        $('#image_preview').attr('src', image_url);
                        $(".bulk-push-wr .right .pp img").attr('src', image_url);
                    });
            });
            
            $(document).ready(function() {
                if ($("#bulkTitle").val().length > 1) {
                    $("#bulkTitle").trigger('keyup');
                    $("#bulkDescription").trigger('keyup');
                    $("#bulkUrl").trigger('keyup');
                }
            });
            
            $(document).on('click', 'button.create-push', function () {
                var tr = $(this).parents('tr');
                var image = $('.data-image img', tr).attr('src');
                var title = $('.data-title', tr).html();
                var desc = $('.data-description', tr).html();
                var url = $('.data-url', tr).html();

                $("#bulkPushForm").slideDown();
                var length = $("#bulkTitle").attr("maxlength");
                $("#bulkTitle").val(title.substring(0, length)).trigger('keyup');
                var length = $("#bulkDescription").attr("maxlength");
                $("#bulkDescription").val(desc.substring(0, length)).trigger('keyup');
                $("#bulkUrl").val(url).trigger('keyup');
                $("#bulkPushForm #image_preview").attr('src', image);
                $("#bulkPushForm #image").val(image);
                $(".bulk-push-wr .right .pp img").attr('src', image);
            });

            $('.bulkPush .rightSide .option .sub-option').each(function () {
                var p = $(this);
                $('input', p).click(function () {
                    if ($('input:checked', p).val() == 'schedule') {
                        $('.wr', p).slideDown();
                    } else {
                        $('.wr', p).slideUp();
                        $(".scheduleTime").hide();
                    }
                });
            });

            $('body').on('change click keyup keydown', ".hours, .minutes", function () {
                var hours = $(".hours").val();
                var minutes = $(".minutes").val();

                var total = (parseInt(hours) * 60) + parseInt(minutes);
                var result = "Send approximately: " + setFormat(addMinutes(new Date(Admin.date), total));
                $(".scheduleTime").html(result);
                $(".scheduleTime").show();
            });

            $("#bulkPushForm").validate();

            $("#bulkTitle").limit({limit: 50, result: $("#bulkTitleLimit")}).keyup(function () {
                $(".pp .title").html($(this).val());
            });
            
            $("#bulkDescription").limit({limit: 100, result: $("#bulkDescriptionLimit")}).keyup(function () {
                $(".pp .desc").html($(this).val());
            });
            
            $("#bulkUrl").limit({limit: 120, result: $("#bulkUrlLimit")}).keyup(function () {
                $(".pp .url").html($(this).val());
            });

            $('#existing-pushes').DataTable({
                "processing": true,
                "serverSide": true,
                "ajax": {
                    "url": ajaxurl,
                    "type": "POST",
                    "data": {
                        "action": "ajaxAdmin",
                        "method": "getExistingPosts",
                        "pushes_length": $("#existing-pushes_length select option:selected").val()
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

            $('input[name="daterange"]').daterangepicker({
                    locale: {
                        format: 'YYYY-MM-DD'
                    }
                },
                function (start, end, label) {
                    window.location.href = "?page=speedy-new&tab=" + tb + "&start_date=" + start.format('YYYY-MM-DD') + "&end_date=" + end.format('YYYY-MM-DD');
                }
            );

        } else if (pg == "speedy-pushes") { /* page: speedy-pushes */

            $('#pushes').DataTable({
                "processing": true,
                "serverSide": true,
                "ajax": {
                    "url": ajaxurl,
                    "type": "POST",
                    "data": {
                        "action": "ajaxAdmin",
                        "method": "getPushes",
                        "status": (tb == "processing" ? 1 : (tb == "scheduled" ? 2 : 0)),
                        "pushes_length": $("#pushes_length select option:selected").val()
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

        } else if (pg == "speedy-subscribers") { /* page: speedy-subscribers */
            
            $('#subscriptions').DataTable({
                "processing": true,
                "serverSide": true,
                "ajax": {
                    "url": ajaxurl,
                    "type": "POST",
                    "data": {
                        "action": "ajaxAdmin",
                        "method": "getSubscriptions",
                        "status": (tb == "active-subscribers") ? 1 : 0,
                        "subscriptions_length": $("#subscriptions_length select option:selected").val()
                    }
                },
                "order": [[0, "desc"]],
                "columnDefs": [
                    {"targets": 1, "orderable": false},
                    {"targets": 2, "orderable": false},
                    {"targets": 3, "orderable": false},
                    {"targets": 4, "orderable": false},
                    {"targets": 5, "orderable": false}
                ],
                "columns": [
                    {"width": "5%", "data": "id", "className": "xs"},
                    {"width": "35%", "data": "subscription_id"},
                    {"width": "20%", "data": "auth_id"},
                    {"width": "20%", "data": "p256dh"},
                    {"width": "15%", "data": "date"},
                    {"width": "5%", "data": "action"}
                ]
            });
            
        } else if (pg == "speedy-statistics") { /* page: speedy-statistics */

            if (tb == "campaign") { /* tab: custom */

                $(document).on('click', 'button.showChart', function () {
                    resetChart();
                    var index = $(this).closest('tr').index();
                    var dates = JSON.parse(decodeURIComponent($('#stats > tbody > tr:eq('+index+') .dates').html()));
                    var stats = JSON.parse(decodeURIComponent($('#stats > tbody > tr:eq('+index+') .stats').html()));
                    var html = '<tr class="speedy-graph"><td colspan="10"><canvas id="campaignChart" width="400" height="200"></canvas></td></tr>';
                    $('#stats > tbody > tr').eq(index).after(html);
                    $(this).hide();
                    $('#stats > tbody > tr:eq(' + index + ') button.closeChart').show();
                    setCampaignChart(dates, stats);
                });
                
                $(document).on('click', 'button.closeChart', function () {
                    resetChart();
                });
                
                $statDatatable = $('#stats').DataTable({
                    "processing": true,
                    "serverSide": true,
                    "orderable": false,
                    "ajax": {
                        "url": ajaxurl,
                        "type": "POST",
                        "data": {
                            "action": "ajaxAdmin",
                            "method": "getStats",
                            "stats_length": $("#stats_length select option:selected").val()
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
                        {"width": "10%", "data": "Impression"},
                        {"width": "8%", "data": "Click"},
                        {"width": "8%", "data": "Engage"},
                        {"width": "8%", "data": "Sales"},
                        {"width": "10%", "data": "Revenue"},
                        {"width": "7%", "data": "CTR"},
                        {"width": "7%", "data": "SCR"},
                        {"width": "11%", "data": "action"},
                        {"width": "0", "data": "dates", "className": "dates noShow"},
                        {"width": "0", "data": "stats", "className": "stats noShow"}
                    ]
                });
                
            } else if (tb == "total" || tb == "registration") { /* tab: total || registration  */

                $('input[name="daterange"]').daterangepicker({
                        locale: {
                            format: 'YYYY-MM-DD'
                        }
                    },
                    function (start, end, label) {
                        window.location.href = "?page=speedy-statistics&tab=" + tb + "&start=" + start.format('YYYY-MM-DD') + "&end=" + end.format('YYYY-MM-DD');
                    }
                );

            }

        } else if (pg == "speedy-settings") { /* page: speedy-settings */

            $(document).ready(function ($) {
                $('#speedy-media-button').click(function (e) {
                    e.preventDefault();
                    var image = wp.media({
                        title: 'Upload Image',
                        multiple: false
                    }).open()
                        .on('select', function (e) {
                            var uploaded_image = image.state().get('selection').first();
                            var image_url = uploaded_image.toJSON().url;
                            $('#image_preview').attr('src', image_url);
                            $('#image').val(image_url);
                            setRegistrationPreview();
                        });
                });
        
                $("#show-position").click(function () {
                    setRegistrationPreview();
                    $("#speedy-registration-notification").removeAttr('class')
                        .addClass('speedy-registration-notification')
                        .addClass($("#sp_registration_position option:selected").val())
                        .show();
                });
                
                $("#sp_registration_position").change(function () {
                    setRegistrationPreview();
                    $("#speedy-registration-notification").removeAttr('class')
                        .addClass('speedy-registration-notification')
                        .addClass($("#sp_registration_position option:selected").val())
                        .show();
                });
                
                $('body').on('change click keyup keydown', ".registration-tmp", function () {
                    setRegistrationPreview();
                });
            });

        }
    },
    init: function () {

        Admin.afterLoadingPage();
    }
};

function addMinutes(date, minutes) {
    return new Date(date.getTime() + (minutes * 60000));
}

function setFormat(time) {
    return time.toLocaleString("en-US",
        {
            year: "numeric", month: "short", hour12: false,
            day: "numeric", hour: "2-digit", minute: "2-digit",
            timeZone: Admin.timezone
        }
    );
}

function setCampaignChart(labels, datasets) {
    var ctx = document.getElementById("campaignChart");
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
}

function redirect(location) {
    swal({
        title: $("#swal.notice-title").html(),
        text: $("#swal.notice-text").html(),
        type: "warning",
        showCancelButton: true,
        confirmButtonColor: "#DD6B55",
        confirmButtonText: $("#swal.notice-confirm").html(),
        cancelButtonText: $("#swal.notice-cancel").html(),
        closeOnConfirm: false
    },
    function(isConfirm){
        if (isConfirm) {
            window.location.href = location;   
        }
    });
}

function resetChart() {
    $('.speedy-graph').remove();
    $('button.closeChart').hide();
    $('button.showChart').show();
}

function setRegistrationPreview() {
    var title = $(".registration-tmp .sp_registration_title").val();
    var description = $(".registration-tmp .sp_registration_description").val();
    var allow = $(".registration-tmp .sp_registration_allow").val();
    var disallow = $(".registration-tmp .sp_registration_disallow").val();
    var image = $(".registration-tmp #image_preview").attr("src");
    
    $(".speedy-registration-notification .speedy-registration-notification-title").html(title);
    $(".speedy-registration-notification .speedy-registration-notification-description").html(description);
    $(".speedy-registration-notification .speedy-registration-allow-button").html(allow);
    $(".speedy-registration-notification .speedy-registration-disallow-button").html(disallow);
    $(".speedy-registration-notification .speedy-registration-notification-image-container img").attr("src", image);
}