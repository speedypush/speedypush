var speedy = {
    options: {},
    stats: {isSend: false, subsId: 0, spend: 0, orderId: null, logs: {}},
    debugger: function (method, data) {

        if (this.options.debug == '1') {
            console.log('--' + method + ' - ' + new Date().getTime());
            if (data) console.log(data);
        }
    },
    showOverlay: function () {

        if (this.options.overlay == '1' && !this.getCookie('speedy_subsId') && !this.getCookie('speedy_overlay')) {
            this.debugger('showOverlay');
            jQuery('body').append('<div id="speedy-overlay"></div>');
            this.setCookie('speedy_overlay', 1);
            setTimeout(function(){ speedy.removeOverlay(); }, this.options.overlayTime);
        }
    },
    removeOverlay: function () {

        jQuery('#speedy-overlay').remove();
        this.debugger('removeOverlay');
    },
    scroll: function () {

        this.debugger('scroll');
        var isScroll = false;
        var elem = jQuery('#speedy-registration-notification');
        jQuery(document).scroll(function() {
            if (!isScroll) {
                if (speedy.options.scroll >= 25) {
                    var scrollAmount = jQuery(window).height() + jQuery(window).scrollTop();
                    var documentHeight = jQuery(document).height();
                    var scrollPercent = (scrollAmount / documentHeight) * 100;
                    if (scrollPercent >= speedy.options.scroll) {
                        var properties = {'right': '5px', 'left': '5px', 'top': '0', 'bottom': '10px'};
                        jQuery.each(properties, function (key, css) {
                            var distance = elem.css(key);
                            distance = parseInt(distance.replace(/[^\d-]/g, ''));
                            if (distance < 0) {
                                var option = {};
                                option[key] = css;
                                elem.stop().animate(option).show();
                                isScroll = true;
                                speedy.setSubscriptionStat(['custom']);
                                speedy.debugger('Speedy custom registration popup show.');
                            }
                        });
                    }
                }
            }
        });
    },
    getParameter: function (url, parameter) {

        var name = parameter.replace(/[\[]/, "\\\[").replace(/[\]]/, "\\\]");
        var regexS = "[\\?&]" + name + "=([^&#]*)";
        var regex = new RegExp(regexS);
        var results = regex.exec(url);
        return (results == null) ? null : decodeURIComponent(results[1]);
    },
    getStringTime: function (date) {

        return (date.toJSON().slice(0, 10)).replace(/-/g, '');
    },
    setTime: function (days) {

        var date = new Date();
        date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
        return date;
    },
    setTimeMinute: function (minute) {

        var date = new Date();
        date.setTime(date.getTime() + (minute * 60 * 1000));
        return date;
    },
    setCookie: function (name, value, days, minutes) {

        if (days) {
            var date = this.setTime(days);
            var expires = 'expires=' + date.toUTCString();
            document.cookie = name + '=' + value + '; ' + expires + '; domain=' + window.location.host.replace('www.', '') + '; path=/';
        }
        else if (minutes) {
            var date = this.setTimeMinute(minutes);
            var expires = 'expires=' + date.toUTCString();
            document.cookie = name + '=' + value + '; ' + expires + '; domain=' + window.location.host.replace('www.', '') + '; path=/';
        }
        else {
            document.cookie = name + '=' + value + '; domain=' + window.location.host.replace('www.', '') + '; path=/';
        }
    },
    getCookie: function (name) {

        var cName = name + '=';
        var ca = document.cookie.split(';');
        for (var i = 0; i < ca.length; i++) {
            var c = ca[i];
            while (c.charAt(0) == ' ') c = c.substring(1);
            if (c.indexOf(cName) == 0) return c.substring(cName.length, c.length);
        }

        return false;
    },
    sender: function (data) {

        this.debugger('sender', data);
        this.removeOverlay();
        jQuery.post(this.options.ajaxUrl, data, function (result) {
            speedy.debugger(data.action, result);
            switch (data.action) {
                case 'saveSubscription':
                    if (typeof result.subsId != 'undefined') {
                        var subsData = result.subsId + '|' + speedy.getStringTime(speedy.setTime(15));
                        speedy.setCookie('speedy_subsId', subsData, 730);
                        speedy.initStats();
                        if (speedy.options.isTest == '1' && typeof speedyAdmin != 'undefined') {
                            speedyAdmin.sendTestPush(result.subsId);
                        }
                    }
                    if (typeof result.subsStat != 'undefined' && result.subsStat) {
                        speedy.setCookie('speedy_subsStat', result.subsStat, 730);
                    }
                    break;
                case 'saveStats':
                    if (result.status) {
                        speedy.setCookie('speedy_pushId', result.pushId);
                        speedy.setCookie(('speedy_pushId_' + result.pushId), result.type, 3);
                    }
                    break;
            }
        }, 'json');
    },
    setSubscriptionStat: function (logTypes, isSend) {

        var log = 'subsStat';
        jQuery.each(logTypes, function (i, logType) {
            if (typeof speedy.stats.logs[log] != 'undefined') {
                speedy.stats.logs[log].push(logType);
            }
            else {
                speedy.stats.logs[log] = [logType];
            }
        });

        this.debugger('setSubscriptionStat', this.stats.logs);

        if (typeof isSend != 'undefined' && isSend && !this.stats.subsId && !this.getCookie('speedy_subsStat')) {
            this.sender({
                action: 'saveSubscription',
                subscriptionStats: encodeURIComponent(JSON.stringify(this.stats.logs[log]))
            });
        }

        return true;
    },
    sendEvent: function (pushId, logType) {

        if (this.options.gaEvent == '1' && typeof ga == 'function') {
            ga('send', 'event', {
                eventCategory: 'Speedy',
                eventAction: logType,
                eventLabel: 'PushId: ' + pushId
            });
        }
    },
    setStat: function (pushId, logType) {

        this.stats.referrer = window.location.href;
        this.stats.orderId = (typeof speedy_orderId != 'undefined') ? speedy_orderId : null;
        if (typeof this.stats.logs[pushId] != 'undefined') {
            this.stats.logs[pushId].push(logType);
        }
        else {
            this.stats.logs[pushId] = [logType];
        }

        return true;
    },
    initStats: function () {

        if (!this.stats.isSend && this.stats.subsId && this.options.isTest == '0') {

            var isSend = false;

            var pushId = this.getParameter(window.location.href, 'speedyPushId');
            pushId = (pushId) ? pushId : this.getCookie('speedy_pushId');

            if (pushId && pushId > 0) {

                var spend = this.getCookie('speedy_spend');
                this.stats.spend = (spend) ? parseInt(spend) : Math.floor(new Date().getTime() / 1000);

                var log = this.getCookie('speedy_pushId_' + pushId);

                if (log && log == 'sales') {
                    return;
                }

                if (!log) {
                    isSend = this.setStat(pushId, 'click');
                    this.sendEvent(pushId, 'click');
                }

                isSend = this.setStat(pushId, 'engage');
                this.sendEvent(pushId, 'engage');

                if (typeof speedy_orderId != 'undefined' && log) {
                    isSend = this.setStat(pushId, 'sales');
                    this.sendEvent(pushId, 'sales');
                }
            }

            if (isSend && this.stats.subsId) {
                this.stats.isSend = true;
                var spend = Math.floor(new Date().getTime() / 1000);
                this.setCookie('speedy_spend', spend);
                this.stats.spend = spend - this.stats.spend;
                this.sender({action: 'saveStats', stats: encodeURIComponent(JSON.stringify(this.stats))});
            }
        }
    },
    sendSubscription: function (subscription) {

        if ('subscriptionId' in subscription) {
            var subscriptionId = subscription.subscriptionId;
        }
        else {
            var subscriptionId = subscription.endpoint.split('/').slice(-1)[0];
        }

        try {
            var keys = JSON.parse(JSON.stringify(subscription)).keys;
            var authId = keys.auth;
            var p256dh = keys.p256dh;
        } catch (err) {
            var authId = '';
            var p256dh = '';
        }

        var subscriptionData = JSON.stringify({
            subscriptionId: subscriptionId,
            authId: authId,
            p256dh: p256dh,
            subsId: this.stats.subsId,
            browser: this.getBrowser()
        });

        this.sender({
            action: 'saveSubscription',
            subscriptionData: encodeURIComponent(subscriptionData),
            subscriptionStats: encodeURIComponent(JSON.stringify(this.stats.logs.subsStat))
        });
    },
    initializeState: function () {

        if (!('showNotification' in ServiceWorkerRegistration.prototype)) {
            this.debugger("Notifications aren't supported.");
            return false;
        }

        if (Notification.permission === 'denied') {
            this.debugger("The user has blocked notifications.");
            return false;
        }

        if (!('PushManager' in window)) {
            this.debugger("Push messaging isn't supported.");
            return false;
        }

        return true;
    },
    subscribe: function () {
        if (speedy.options.certificate == null || speedy.options.certificate == "") {
            this.debugger("VAPID KEY configuration needed. Please visit product page.");
            return false;
        }

        navigator.serviceWorker.ready.then(function (swRegister) {
            speedy.debugger('Subscribe service worker is ready.');
            swRegister.pushManager.subscribe({
                userVisibleOnly: true,
                applicationServerKey: speedy.urlB64ToUint8Array(speedy.options.certificate)
            }).then(function (subscription) {
                speedy.removeOverlay();
                speedy.setSubscriptionStat(['native', 'native-allow']);
                speedy.sendSubscription(subscription);
                speedy.debugger('Subscription:', subscription);
            }).catch(function (err) {
                speedy.setSubscriptionStat(['native', 'native-disallow'], true);
                speedy.removeOverlay();
                speedy.debugger('Subscribe service worker error:', err);
            });
        });
    },
    unregisterServiceWorker: function () {

        this.setCookie('speedy_registration', 0, -1);

        if ('serviceWorker' in navigator) {

            navigator.serviceWorker.ready.then(function (sw) {
                speedy.debugger('Unregister service worker is ready.');
                sw.unregister().then(function (boolean) {
                    if (boolean) {
                        speedy.debugger('Unregister is successful.');
                    }
                });
            }).catch(function (err) {
                speedy.debugger('Unregister service worker error:', err);
            });
        }
    },
    allowButton: function () {

        this.debugger('speedy-registration-allow-button');
        this.setSubscriptionStat(['custom-allow']);
        this.setCookie('speedy_registration', 1, this.options.allowTime);
        this.showOverlay();
        this.subscribe();
        document.getElementById('speedy-registration-notification').remove();
    },
    disallowButton: function () {

        this.setSubscriptionStat(['custom-disallow'], true);
        this.setCookie('speedy_registration', 0, this.options.disallowTime);
        document.getElementById('speedy-registration-notification').remove();
        this.debugger('speedy-registration-disallow-button');
    },
    urlB64ToUint8Array: function (base64String) {
        const padding = '='.repeat((4 - base64String.length % 4) % 4);
        const base64 = (base64String + padding).replace(/\-/g, '+').replace(/_/g, '/');

        const rawData = window.atob(base64);
        const outputArray = new Uint8Array(rawData.length);

        for (let i = 0; i < rawData.length; ++i) {
            outputArray[i] = rawData.charCodeAt(i);
        }
        return outputArray;
    },
    getBrowser: function () {

        var sp;
        var result = false;
        var agent = navigator.userAgent;
        var B = agent.match(/(yabrowser|opera|chrome|safari|firefox|msie|edge|maxthon|trident|ubrowser|ucbrowser(?=\/))\/?\s*(\d+)/i) || [];

        if (/trident/i.test(B[1])) {
            sp = /\brv[ :]+(\d+)/g.exec(agent) || [];
            B[0] = 'IE';
            B[1] = (sp[1] || -1);
            result = true;
        }
        else if (B[1] === 'Chrome') {
            if (agent.match(/\b(Edge)\/(\d+)/) != null) {
                sp = agent.match(/\b(Edge)\/(\d+)/);
                result = true;
                B[0] = 'Edge';
                B[1] = (sp[2] || -1);
            }
            else if (agent.match(/\b(YaBrowser)\/(\d+)/) != null) {
                sp = agent.match(/\b(YaBrowser)\/(\d+)/);
                result = true;
                B[0] = 'Yandex';
                B[1] = (sp[2] || -1);
            }
            else if (agent.match(/\b(OPR)\/(\d+)/) != null) {
                sp = agent.match(/\b(OPR)\/(\d+)/);
                result = true;
                B[0] = 'Opera';
                B[1] = (sp[2] || -1);
            }
            else if (agent.match(/\b(UBrowser)\/(\d+)/) != null) {
                sp = agent.match(/\b(UBrowser)\/(\d+)/);
                result = true;
                B[0] = 'UCBrowser';
                B[1] = (sp[2] || -1);
            }
        }

        if (!result) {
            B = B[2] ? [B[1], B[2]] : [navigator.appName, navigator.appVersion, -1];
            if ((sp = agent.match(/version\/(\d+)/i)) != null)
                B.splice(1, 1, sp[1]);
        }

        if (B[0] == 'MSIE') {
            B[0] = 'IE';
        }

        return B[0];
    },
    checkBrowser: function (name) {

        return (this.getBrowser().toLocaleLowerCase() == name.toLowerCase()) ? true : false;
    },
    initRegistration: function () {

        this.debugger('initRegistration');

        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register(speedy.options.swUrl).then(function () {

                if (speedy.initializeState()) {
                    speedy.showOverlay();
                    speedy.subscribe();
                }
            }).catch(function (err) {
                speedy.debugger('Register service worker error:', err);
            });
        } else {
            this.debugger('Service worker not supported.');
        }
    },
    initCustomRegistration: function () {

        this.debugger('initCustomRegistration');

        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register(speedy.options.swUrl).then(function () {

                if (speedy.initializeState()) {

                    var isRegister = speedy.getCookie('speedy_registration');
                    if (!isRegister) {
                        var opt = document.getElementById('speedy-registration-notification');
                        if (opt) {
                            if (speedy.options.isScroll == '1') {
                                speedy.scroll();
                            } else {
                                opt.classList ? opt.classList.add('speedy-opened') : opt.className += ' speedy-opened';
                                speedy.setSubscriptionStat(['custom']);
                                speedy.debugger('Speedy custom registration popup append to body.');
                            }
                        }
                    }
                    else if (isRegister == '1') {
                        speedy.initRegistration();
                    }
                }
            }).catch(function (err) {
                speedy.debugger('Register service worker error:', err);
            });
        } else {
            this.debugger('Service worker not supported.');
        }
    },
    initialize: function () { /* Firstly initialize */

        if (typeof speedy_options != 'undefined') {

            var opt = this.options = speedy_options;
            this.debugger('Speedy Version: ' + opt.version);

            if ((opt.isPanel != '1' || opt.isTest == '1') && opt.isLoad == '1' && (this.checkBrowser('Chrome') || this.checkBrowser('Firefox'))) {

                // TODO: load jQuery if not exists
                if (typeof jQuery == 'undefined') {
                    this.debugger('jQuery is undefined error.');
                    return;
                }

                var isExpire = true;

                var subsId = this.getCookie('speedy_subsId');
                if (subsId) {
                    subsId = subsId.split('|');
                    if (subsId.length == 2) {
                        this.stats.subsId = subsId[0];
                        if (parseInt(this.getStringTime(this.setTime(0))) < parseInt(subsId[1])) {
                            isExpire = false;
                        }
                    }
                }

                if (opt.isTest == '1') {
                    this.initRegistration();
                }
                else if (isExpire) {
                    if (opt.type == '2') {
                        this.initCustomRegistration();
                    }
                    else if (opt.type == '1') {
                        this.initRegistration();
                    }
                }

                this.initStats();
            }
        } else {
            this.debugger('Speedy Push options could not be loaded error.');
            return;
        }
    }
};

speedy.initialize();
