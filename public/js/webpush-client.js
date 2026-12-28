
class WebPushClient {
    constructor() {
        this.registration = null;
        this.subscription = null;
        this.enabled = false;
    }

    async init() {
        if (!('serviceWorker' in navigator) || !('PushManager' in window)) {
            console.warn('[WebPush] Browser does not support Service Workers or Push API');
            return;
        }

        try {
            const response = await fetch('/api/webpush/public-key');
            if (!response.ok) {
                console.warn('[WebPush] Public key not available');
                return;
            }

            const data = await response.json();
            this.publicKey = data.publicKey;
            this.enabled = true;
            this.registration = await navigator.serviceWorker.register('/service-worker.js', {
                scope: '/'
            });

            console.log('[WebPush] Service Worker registered');
            this.subscription = await this.registration.pushManager.getSubscription();
            if (this.subscription) {
                console.log('[WebPush] Already subscribed');
                this.updateUI(true);
            } else {
                console.log('[WebPush] Not subscribed yet');
                this.updateUI(false);
            }
        } catch (error) {
            console.error('[WebPush] Initialization failed:', error);
            this.enabled = false;
        }
    }

    async subscribe() {
        if (!this.enabled || !this.registration) {
            console.error('[WebPush] Not initialized');
            return false;
        }

        try {
            const permission = await Notification.requestPermission();
            if (permission !== 'granted') {
                console.warn('[WebPush] Notification permission denied');
                return false;
            }
            const subscription = await this.registration.pushManager.subscribe({
                userVisibleOnly: true,
                applicationServerKey: this.urlBase64ToUint8Array(this.publicKey),
            });
            const response = await fetch('/api/webpush/subscribe', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({
                    subscription: JSON.stringify(subscription),
                }),
            });

            if (response.ok) {
                this.subscription = subscription;
                console.log('[WebPush] Subscribed successfully');
                this.updateUI(true);
                return true;
            } else {
                console.error('[WebPush] Failed to save subscription');
                return false;
            }
        } catch (error) {
            console.error('[WebPush] Subscription failed:', error);
            return false;
        }
    }

    async unsubscribe() {
        if (!this.subscription) {
            console.warn('[WebPush] No subscription to unsubscribe');
            return false;
        }

        try {
            await this.subscription.unsubscribe();
            const response = await fetch('/api/webpush/unsubscribe', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
            });

            if (response.ok) {
                this.subscription = null;
                console.log('[WebPush] Unsubscribed successfully');
                this.updateUI(false);
                return true;
            } else {
                console.error('[WebPush] Failed to unsubscribe');
                return false;
            }
        } catch (error) {
            console.error('[WebPush] Unsubscription failed:', error);
            return false;
        }
    }

    updateUI(isSubscribed) {
        const toggle = document.getElementById('webpush-toggle');
        if (toggle) {
            toggle.checked = isSubscribed;
            toggle.disabled = false;
        }
    }

    urlBase64ToUint8Array(base64String) {
        const padding = '='.repeat((4 - base64String.length % 4) % 4);
        const base64 = (base64String + padding)
            .replace(/\-/g, '+')
            .replace(/_/g, '/');

        const rawData = window.atob(base64);
        const outputArray = new Uint8Array(rawData.length);

        for (let i = 0; i < rawData.length; ++i) {
            outputArray[i] = rawData.charCodeAt(i);
        }

        return outputArray;
    }
}
document.addEventListener('DOMContentLoaded', async function() {
    if (document.querySelector('[data-webpush-enabled="true"]')) {
        window.webPushClient = new WebPushClient();
        await window.webPushClient.init();
        const toggle = document.getElementById('webpush-toggle');
        if (toggle) {
            toggle.addEventListener('change', async function() {
                if (this.checked) {
                    const subscribed = await window.webPushClient.subscribe();
                    if (!subscribed) {
                        this.checked = false;
                    }
                } else {
                    const unsubscribed = await window.webPushClient.unsubscribe();
                    if (!unsubscribed) {
                        this.checked = true;
                    }
                }
            });
        }
    }
});