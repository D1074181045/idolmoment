importScripts('pusher.worker.min.js');

function connect_pusher (channel) {
    if (this.pusher) {
        this.pusher.disconnect();
        self.Pusher.instances.shift();
    }

    this.pusher = new Pusher(process.env.MIX_PUSHER_APP_KEY, {
        cluster: process.env.MIX_PUSHER_APP_CLUSTER,
        authEndpoint: '/broadcasting/auth',
        forceTLS: true,
    });

    [
        ['private-chat-channel', 'chat-event', 'chat'],
        [`private-unlock-character-channel-${channel}`, 'unlock-character-event', 'unlock-character'],
        [`private-danger-channel-${channel}`, 'danger-event', 'danger']
    ].forEach((v) => {
        this.pusher.subscribe(v[0])
            .bind(v[1], function (data) {
                broadcast({'channel': v[2], ...data});
            });
    })
}

const broadcast = (message) => {
    self.clients.matchAll({includeUncontrolled: true, type: 'window'})
        .then((clients) => {
            clients.forEach((client) => {
                client.postMessage(message)
            })
        })
}

self.addEventListener('message', ({data}) => {
    switch (data.check) {
        case 'chat': {
            broadcast({'channel': 'chat-status', 'status': true});
            break;
        }
        case 'connect_pusher': {
            if (this.channel !== data.channel) {
                this.channel = data.channel;
                connect_pusher(this.channel);
            }
            break;
        }
    }
});
