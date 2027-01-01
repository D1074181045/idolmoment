<template>
    <aside class="app-chat chat-room" aria-label="聊天室">
        <h2>聊天室 <span class="live" :class="{'is-live': live}">{{ live ? '已連線' : '未連線' }}</span></h2>
        <ul ref="list" v-on:scroll="remember_position">
            <li v-for="(chat, index) in chat_messages" :key="`${chat.created_at}|${chat.name}|${index}`" :class="{'is-mine': chat.name === self_name}">
                <router-link class="face" tabindex="-1" aria-hidden="true" :to="{name: 'profile', params: {name: chat.name}}">
                    <Avatar :img_file_name="chat.img_file_name" :img_name="''" :lazy="false"/>
                </router-link>
                <div>
                    <p class="from">
                        <router-link :to="{name: 'profile', params: {name: chat.name}}">{{ chat.nickname }}</router-link>
                        <time :title="date_time(chat.created_at)">{{ short_time(chat.created_at) }}</time>
                    </p>
                    <p class="words">{{ chat.message }}</p>
                </div>
            </li>
            <li v-if="loaded && !chat_messages.length" class="empty">還沒有人說話，來開個頭吧。</li>
        </ul>
        <form v-on:submit.prevent="create_message">
            <label class="visually-hidden" for="chat-message">訊息</label>
            <input type="text" class="input" id="chat-message" maxlength="255" autocomplete="off" placeholder="說點什麼" v-model="message"/>
            <div class="send-box">
                <button type="submit" class="button" :disabled="chat_ban.status">{{ chat_ban.time ? `${chat_ban.time} 秒` : '送出' }}</button>
                <svg v-if="sending" class="paper-plane" viewBox="0 0 24 24" aria-hidden="true"
                     v-on:animationend="sending = false">
                    <path d="M1 11 23 1 15 22 10 14z" fill="#ffd75e"/>
                    <path d="M10 14 23 1 12 17.5z" fill="#f2ad35"/>
                </svg>
            </div>
        </form>
    </aside>
</template>

<script>
import {mapActions, mapState} from "vuex";
import Avatar from "./Avatar";

const pad = (number) => String(number).padStart(2, '0');

export default {
    data: function () {
        return {
            message: "",
            live: false,
            sending: false,
            loaded: false,
            chat_messages: [],
        }
    },
    components: {
        Avatar
    },
    computed: {
        ...mapState([
            'api_prefix'
        ]),
        ...mapState({
            chat_ban: state => state.ban_type.chat,
            self_name: state => state.profile.name
        })
    },
    watch: {
        // 新訊息進來時，只有原本就停在最下面才跟著捲動
        chat_messages: function () {
            if (this._at_bottom !== false) this.$nextTick(this.scroll_bottom);
        },
        // 切換到聊天室頁面後，版面大小會改變
        $route: function () {
            this.$nextTick(this.scroll_bottom);
        }
    },
    mounted: function () {
        this.socket_event();

        this.cool_down_rec({name: 'chat'});
        this.get_chats();
    },
    beforeDestroy: function () {
        if (!window.Echo) return;

        Echo.leave('chat-channel');
        if (this._onPusherStateChange)
            Echo.connector.pusher.connection.unbind('state_change', this._onPusherStateChange);
    },
    methods: {
        ...mapActions([
            'load_my_profile',
            'cool_down_rec'
        ]),
        scroll_bottom: function () {
            this.$refs.list.scrollTop = this.$refs.list.scrollHeight;
        },
        remember_position: function () {
            const {scrollHeight, scrollTop, clientHeight} = this.$refs.list;
            this._at_bottom = scrollHeight - scrollTop - clientHeight < 24;
        },
        get_chats: function () {
            const url = `${this.api_prefix}/get-chats`;

            axios.get(url)
                .then((res) => {
                    if (res.status) {
                        this.chat_messages = res.chat_messages;
                        this.loaded = true;
                    }
                })
        },
        socket_event: function () {
            if (!window.Echo) return;

            Echo.private('chat-channel').listen('.chat-event', (data) => {
                this.chat_messages = [...this.chat_messages, {
                    name: data.name,
                    nickname: data.nickname,
                    img_file_name: data.img_file_name,
                    message: data.message,
                    created_at: data.chat_created_at
                }].slice(-100);
            });

            const connection = Echo.connector && Echo.connector.pusher ? Echo.connector.pusher.connection : null;
            if (connection) {
                this.live = connection.state === 'connected';
                this._onPusherStateChange = ({ current }) => {
                    this.live = current === 'connected';
                };
                connection.bind('state_change', this._onPusherStateChange);
            }
        },
        create_message: function () {
            if (this.chat_ban.status || !this.message.trim()) return;

            let url = `${this.api_prefix}/create-message`;
            this.chat_ban.status = true;
            this._at_bottom = true;

            axios.post(url, {
                message: this.message,
            }).then((res) => {
                if (res.status) {
                    this.cool_down_rec({name: 'chat', time: res.chat_time});
                    this.sending = true;
                }
            }).catch(() => {
                this.load_my_profile().then(() => {
                    this.cool_down_rec({name: 'chat'});
                });
            });
            this.message = "";
        },
        short_time: function (time) {
            const date = new Date(time);
            const clock = `${pad(date.getHours())}:${pad(date.getMinutes())}`;

            return date.toDateString() === new Date().toDateString() ? clock : `${date.getMonth() + 1}/${date.getDate()} ${clock}`;
        },
        date_time: function (time) {
            const date = new Date(time);

            return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())} `
                + `${pad(date.getHours())}:${pad(date.getMinutes())}:${pad(date.getSeconds())}`;
        }
    }
}
</script>

<style scoped lang="scss">
.chat-room {
    flex-direction: column;
    gap: 12px;
}

h2 {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin: 0;
    font-size: 19px;
}

.live {
    display: flex;
    align-items: center;
    gap: 6px;
    color: var(--muted);
    font-size: 13px;

    &::before {
        content: "";
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #8d7db5;
    }

    &.is-live::before {
        background: #3fae92;
    }
}

ul {
    display: flex;
    flex-direction: column;
    flex: 1;
    min-height: 0;
    margin: 0 -8px 0 0;
    padding: 0 8px 0 0;
    overflow-y: auto;
    overscroll-behavior: contain;
    list-style: none;
    scrollbar-width: thin;
    scrollbar-color: var(--raised) transparent;
}

li {
    display: flex;
    align-items: flex-end;
    gap: 8px;
    margin-bottom: 14px;

    > div {
        min-width: 0;
        max-width: 80%;
    }

    &.is-mine {
        flex-direction: row-reverse;

        .from {
            justify-content: flex-end;
        }

        .words {
            margin-left: auto;
            background: var(--pink);
            color: var(--ink);
        }
    }

    // 訊息少時靠近輸入框
    &:first-child {
        margin-top: auto;
    }
}

.face {
    flex: none;
    width: 38px;
    min-height: 38px;
    border-radius: 12px;
    overflow: hidden;
}

.from {
    display: flex;
    gap: 8px;
    margin: 0 4px 3px;
    color: var(--muted);
    font-size: 13px;
    line-height: 1.4;

    a {
        color: inherit;
    }

    time {
        opacity: .85;
    }
}

.words {
    width: fit-content;
    min-height: 40px;
    box-sizing: border-box;
    margin: 0;
    padding: 9px 13px;
    border-radius: 16px;
    background: var(--card);
    font-size: 15px;
    line-height: 1.45;
    overflow-wrap: anywhere;
}

.empty {
    justify-content: center;
    color: var(--muted);
}

form {
    display: flex;
    gap: 8px;
}

.send-box {
    position: relative;
    flex: none;

    .button {
        min-width: 68px;
        padding: 6px 12px;
        font-variant-numeric: tabular-nums;
    }
}

.paper-plane {
    position: absolute;
    top: 8px;
    left: 50%;
    width: 28px;
    height: 28px;
    pointer-events: none;
    animation: paper-plane .9s ease-in both;
}

@keyframes paper-plane {
    from { transform: translate(-50%, 0) scale(.4); opacity: 0; }
    25% { transform: translate(-50%, -6px) scale(1.1); opacity: 1; }
    to { transform: translate(-220px, -170px) rotate(-60deg) scale(.7); opacity: 0; }
}

@media (prefers-reduced-motion: reduce) {
    .paper-plane {
        animation-name: paper-plane-fade;
    }
}

@keyframes paper-plane-fade {
    from { transform: translate(-50%, -34px); opacity: 1; }
    to { transform: translate(-50%, -34px); opacity: 0; }
}
</style>
