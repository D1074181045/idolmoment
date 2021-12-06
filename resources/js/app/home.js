import Vue from 'vue';

import {mapActions, mapState} from "vuex";

import store from '~/store';
import router from "~/router/home";

import LightSwitch from "~/components/LightSwitch";
import Loading from '~/components/Loading';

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

        Vue.prototype.sw_register = (to_activation = true) => {
            const serviceWorker = navigator.serviceWorker;

            if (serviceWorker) {
                const register = serviceWorker.register(`/js/sw.js?channel=${store.state.channel}&id=1638636845702`);

                if (to_activation) {
                    register.then(swr => {
                        if (swr.active) swr.active.postMessage('active');
                    })
                }
                return register;
            } else {
                return null;
            }
        }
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
            lightswitch: LightSwitch,
            loading: Loading
        },
        store,
        computed: mapState([
            "personal_profile_status"
        ]),
        data: function () {
            return {
                loaded: false,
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
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: '確定',
                    cancelButtonText: '取消',
                    focusCancel: true,
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.sw_register().then(swr => {
                            swr.unregister();
                        })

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
                const sw_register = this.sw_register();

                if(sw_register) {
                    navigator.serviceWorker.addEventListener('message', ({data}) => {
                        switch (data.channel) {
                            case "unlock-character" : {
                                unlock_character_message(data.character);
                                break;
                            }
                            case "danger" : {
                                danger_event(data);
                                break;
                            }
                        }
                    })
                } else {
                    Echo.private(`unlock-character-channel-${store.state.channel}`)
                        .listen('.unlock-character-event', ({character}) => {
                            unlock_character_message(character);
                        });
                    Echo.private(`danger-channel-${store.state.channel}`)
                        .listen('.danger-event', (data) => {
                            danger_event(data);
                        });
                }

                function unlock_character_message (new_character_name) {
                    console.log('[獲得新偶像]', new_character_name);
                    let character = '<div style="color: #DC3545;">' + new_character_name + '</div>';

                    return Swal.fire({
                        title: "已解鎖新偶像",
                        html: character,
                        icon: "success",
                        allowOutsideClick: false
                    });
                }

                function danger_event (data) {
                    console.log('[緊急事件]', {type: data.type, message: data.message});
                    if (data.message) {
                        if (this.clear_prompt_msg) clearTimeout(this.clear_prompt_msg);

                        this.prompt_type = data.type;
                        this.prompt_msg = data.message;

                        this.load_my_profile().then(() => {
                            store.state.prompt_count++;
                        });

                        this.clear_prompt_msg = setTimeout(() => {
                            this.prompt_msg = null;
                        }, 10000);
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
            Vue.prototype.sw_register();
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
