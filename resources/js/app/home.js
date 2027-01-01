import Vue from 'vue';

import {mapActions, mapState} from "vuex";

import store from '~/store';
import router from "~/router/home";

import AppNav from "~/components/AppNav";
import ChatRoom from "~/components/ChatRoom";
import Loading from '~/components/Loading';
import SceneStage from '~/components/scene/SceneStage';

import {ability_changes, scenes} from '~/scenes';

class vue_global {
    static variables() {
        Vue.prototype.first_load = true;
    };
    static methods() {
        let surplus_clear_cache = Date.now();

        Vue.prototype.reload = () => {
            if (Date.now() > surplus_clear_cache) {
                let now = new Date();
                now.setSeconds(now.getSeconds() + 5);
                surplus_clear_cache = now;
                return true;
            } else {
                return false;
            }
        };
    }
}

try {
    require('~/plugins');

    window.axios.interceptors.request.use(
        function (config) {
            router.app.$nextTick(() => {
                router.app.$refs.loading.start();
            })
            return config;
        }
    );

    window.axios.interceptors.response.use(
        function (response) {
            router.app.$nextTick(() => {
                router.app.$refs.loading.finish(true);
            })
            return response;
        },
        function (error) {
            router.app.$nextTick(() => {
                router.app.$refs.loading.finish(false);
            })
            return Promise.reject(error);
        }
    );

    vue_global.variables();
    vue_global.methods();

    router.beforeEach((to, from, next) => {
        document.title = to.meta.title;
        router.app.$nextTick(() => {
            router.app.$refs.loading.start();
        })
        next();
    });

    router.afterEach((to, from, next) => {
        router.app.$nextTick(() => {
            router.app.$refs.loading.finish(true);
        })
    })

    new Vue({
        el: '#app',
        components: {
            'app-nav': AppNav,
            'chat-room': ChatRoom,
            loading: Loading,
            'scene-stage': SceneStage
        },
        store,
        computed: {
            ...mapState([
                "personal_profile_status"
            ]),
            // 整個版面共用同一個聊天室，畫面夠寬時固定在右側
            show_chat: function () {
                return this.loaded && this.personal_profile_status && (this.wide || this.$route.name === 'chatroom');
            }
        },
        data: function () {
            return {
                loaded: false,
                wide: false,
                prompt_msg: null,
                prompt_type: null
            }
        },
        created: function () {
            this.load_my_profile().then(() => {
                if (this.personal_profile_status) {
                    this.keyup_unlock_character();
                    this.service_worker_event();
                }
            }).finally(() => {
                this.loaded = true;
            });
        },
        mounted: function () {
            store.state.loading = this.$refs.loading;

            const wide = window.matchMedia('(min-width: 1100px)');
            const update = () => {
                this.wide = wide.matches;
            };

            update();
            wide.addEventListener ? wide.addEventListener('change', update) : wide.addListener(update);
        },
        methods:{
            ...mapActions([
                'load_my_profile'
            ]),
            logout: function () {
                Swal.fire({
                    title: "登出",
                    text: "確定登出?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: '確定',
                    cancelButtonText: '取消',
                    focusCancel: true,
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.location.href = '/logout';
                        localStorage.removeItem('token');
                    }
                });
            },
            keyup_unlock_character: function () {
                let key = "";

                const surprises = [
                    {'keyCode': "726567726577656772657765", 'character-name': "Akai Haato"}, // hachamachama
                    {'keyCode': "82828282", 'character-name': "Uruha Rushia"}, // rrrr
                    {'keyCode': "85668566", 'character-name': "Inugami Korone"} // ubub
                ];

                document.addEventListener('keyup', function (e) {
                    if (e.keyCode) {
                        let t = 0;

                        key += e.keyCode.toString();

                        surprises.forEach((surprise) => {
                            if (key === surprise['keyCode']) {
                                unlock_character(surprise['character-name']);
                                return true;
                            } else if (surprise['keyCode'].includes(key)) {
                                return true;
                            } else {
                                t++;
                            }
                        });

                        if (surprises.length === t)
                            key = e.keyCode.toString();
                    }
                })

                function unlock_character (character_name) {
                    const url = `${store.state.api_prefix}/unlock-character`;
                    axios.post(url, {
                        character_name: character_name,
                    })
                }
            },
            service_worker_event: function () {
                if (!window.Echo) {
                    return;
                }

                Echo.private(`unlock-character-channel-${store.state.channel}`)
                    .listen('.unlock-character-event', ({character}) => {
                        // 推播可能比觸發解鎖的請求更早回來，稍等讓該操作的動畫先排入
                        setTimeout(() => {
                            store.dispatch('play_scene', {name: 'unlock'}).then(() => {
                                unlock_character_message(character);
                            });
                        }, 600);
                    });
                Echo.private(`danger-channel-${store.state.channel}`)
                    .listen('.danger-event', (data) => {
                        danger_event(data);
                    });

                function unlock_character_message (new_character_name) {
                    console.log('[獲得新偶像]', new_character_name);
                    let character = '<div>' + new_character_name + '</div>';

                    return Swal.fire({
                        title: "已解鎖新偶像",
                        html: character,
                        icon: "success",
                        allowOutsideClick: false
                    });
                }

                const show_prompt = ({type, message}) => {
                    if (this.clear_prompt_msg) clearTimeout(this.clear_prompt_msg);

                    this.prompt_type = type;
                    this.prompt_msg = message;

                    this.clear_prompt_msg = setTimeout(() => {
                        this.prompt_msg = null;
                    }, 10000);
                }

                Echo.private('news-channel')
                    .listen('.news-event', (data) => {
                        show_prompt(data);
                    });

                const danger_event = (data) => {
                    console.log('[緊急事件]', {type: data.type, message: data.message});
                    if (data.message) {
                        show_prompt(data);

                        const before = {...store.state.profile};
                        const scene_name = `received-${data.action}`;

                        this.load_my_profile().then(() => {
                            store.state.prompt_count++;

                            if (scenes[scene_name]) {
                                store.dispatch('play_scene', {
                                    name: scene_name,
                                    changes: ability_changes(before, store.state.profile)
                                });
                                if (store.state.profile.graduate && !before.graduate)
                                    store.dispatch('play_scene', {name: 'received-graduate'});
                            }
                        });
                    }
                }
            }
        },
        router
    });

    router.beforeEach((to, from, next) => {
        store.commit('error_clear');

        if (store.state.personal_profile_status) {
            Vue.prototype.first_load = false;
            next();
        } else {
            if (to.name !== "create-profile" &&
                to.name !== "update.password" &&
                to.name !== "verification.send") {

                next({name: "create-profile"});
            } else {
                next();
            }
            router.app.$nextTick(() => {
                router.app.$refs.loading.finish(true);
            })
        }
    });

} catch (e) {
    console.log(e);
}
