import Echo from "laravel-echo";
import Pusher from "pusher-js";

window.Pusher = Pusher;

try {
    const config = window.__REVERB_CONFIG__ || {};
    if (config.key && config.host) {
        const forceTLS = (config.scheme || 'https') === 'https';
        const port = Number(config.port || (forceTLS ? 443 : 80));

        window.Echo = new Echo({
            broadcaster: 'pusher',
            key: config.key,
            cluster: 'mt1',
            wsHost: config.host,
            wsPort: port,
            wssPort: port,
            forceTLS: forceTLS,
            enabledTransports: ['ws', 'wss'],
            disableStats: true
        });
    }
} catch (e) {
}
