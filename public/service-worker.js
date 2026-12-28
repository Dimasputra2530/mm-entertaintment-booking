
self.addEventListener('push', function(event) {
    const data = event.data.json();
    
    const options = {
        body: data.body,
        icon: data.icon || '/assets/logo.png',
        badge: data.badge || '/assets/logo.png',
        tag: data.data?.booking_code || 'notification',
        requireInteraction: true,
        actions: [
            {
                action: 'open',
                title: 'Buka',
            },
            {
                action: 'close',
                title: 'Tutup',
            }
        ],
        data: data.data || {},
    };

    event.waitUntil(
        self.registration.showNotification(data.title || 'MM Entertainment', options)
    );
});

self.addEventListener('notificationclick', function(event) {
    event.notification.close();

    if (event.action === 'close') {
        return;
    }

    const urlToOpen = event.notification.data.url || '/admin/dashboard';

    event.waitUntil(
        clients.matchAll({
            type: 'window',
            includeUncontrolled: true
        }).then(function(clientList) {
            for (let i = 0; i < clientList.length; i++) {
                const client = clientList[i];
                if (client.url === urlToOpen && 'focus' in client) {
                    return client.focus();
                }
            }
            if (clients.openWindow) {
                return clients.openWindow(urlToOpen);
            }
        })
    );
});