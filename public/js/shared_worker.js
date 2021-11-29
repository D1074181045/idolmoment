importScripts('https://js.pusher.com/7.0/pusher.worker.min.js');

const url = new URL(location.href);
const channel = url.searchParams.get('channel');

const pusher = new Pusher('bfddb21a2101f2af2297', {
    cluster: 'ap3',
    authEndpoint: '/broadcasting/auth',
});

const clients = [];

pusher.subscribe('private-chat-channel')
    .bind('chat-event', function({name, nickname, message, chat_created_at}) {
        clients.forEach((client) => {
            client.postMessage({'channel': 'chat', name, nickname, message, chat_created_at});
        });
    });

pusher.subscribe('private-unlock-character-channel-' + channel)
    .bind('unlock-character-event', function({character}) {
        clients.forEach((client) => {
            client.postMessage({'channel': 'unlock-character', character});
        });
    });

pusher.subscribe('private-danger-channel-' + channel)
    .bind('danger-event', function({type, message}) {
        clients.forEach((client) => {
            client.postMessage({'channel': 'danger', type, message});
        });
    });

self.addEventListener("connect", function (evt) {
    const port = evt.ports[0];

    clients.push(port);

    port.onmessage = function(e) {
        if (e.data === 'CLOSE') {
            const index = clients.findIndex(p => p === port);
            clients.splice(index, 1);
        }
    }

    port.start();
});
