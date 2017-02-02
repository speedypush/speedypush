'use strict';

var speedySw = {
    url: '{WP_BASE_URL}',
    setPush: function (event) {

        var url = this.url + '?pushId=null';

        const registrationPromise = self.registration.pushManager.getSubscription().then(function (subscription) {
            fetch(url).then(function (response) {
                if (response.status !== 200) {
                    if (typeof speedy != 'undefined') {
                        speedy.debugger('Looks like there was a problem. Status Code: ' + response.status);
                    }
                    throw new Error();
                }

                return response.json().then(function (data) {
                    if (data.error || !data.notification) {
                        if (typeof speedy != 'undefined') {
                            speedy.debugger('The API returned an error.', data.error);
                        }
                        throw new Error();
                    }

                    speedySw.showNotification(data.notification);
                });
            }).catch(function (err) {

                if (typeof speedy != 'undefined') {
                    speedy.debugger('Unable to retrieve data.', err);
                }
            })
        });

        const promiseChain = Promise.all([registrationPromise]);
        event.waitUntil(promiseChain);
    },
    setPayloadPush: function (event, pushData) {

        const registrationPayloadPromise = self.registration.pushManager.getSubscription().then(function (subscription) {
                speedySw.showNotification(pushData);
            });

        const promisePayloadChain = Promise.all([registrationPayloadPromise]);
        event.waitUntil(promisePayloadChain);
    },
    showNotification: function (data) {

        self.registration.showNotification(data.title, {
            body: data.description,
            icon: data.icon,
            requireInteraction: true,
            tag: data.tag,
            data: {
                url: data.url
            }
        });
    }
};

self.addEventListener('install', function (event) {
	event.waitUntil(self.skipWaiting());
});

self.addEventListener('push', function (event) {

    if (typeof speedy != 'undefined' && typeof speedy.options != 'undefined') {
        speedy.debugger('Service Worker Version:' + speedy.options.version);
    }

    if (typeof event.data != "undefined" && event.data != null) {
        var pushData = JSON.parse(event.data.text());
        speedySw.setPayloadPush(event, pushData);
    } else {
        speedySw.setPush(event);
    }
});

self.addEventListener('notificationclick', function (event) {

    event.notification.close();

    event.waitUntil(
        clients.matchAll({
            type: "window"
        }).then(function (clientList) {
            for (var i = 0; i < clientList.length; i++) {
                var client = clientList[i];
                if (client.url == '/' && 'focus' in client)
                    return client.focus();
            }
            if (clients.openWindow) {
                return clients.openWindow(event.notification.data.url);
            }
        })
    );
});