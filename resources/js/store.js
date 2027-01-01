import Vue from 'vue';
import Vuex from 'vuex'

Vue.use(Vuex)

const imagekit_url = 'https://ik.imagekit.io/7bjbvrubevy/characters/';
// const backblaze_url = 'https://f000.backblazeb2.com/file/idolmoment/characters/';

function String2DateTime(String) {
    const arr = String.split(/[- :]/);
    return new Date(
        parseInt(arr[0]),
        parseInt(arr[1]) - 1,
        parseInt(arr[2]),
        parseInt(arr[3]),
        parseInt(arr[4]),
        parseInt(arr[5])
    );
}

let scene_id = 0;

const store = new Vuex.Store({
    state: {
        error: {'status': 0, 'message': null},
        ban_type: {
            signature: {status: false, time: null},
            activity: {status: false, time: null},
            cooperation: {status: false, time: null},
            operating: {status: false, time: null},
            chat: {status: false, time: null},
        },
        like_num: null,
        dislike_num: null,
        email: null,
        email_verify: null,
        channel: null,
        profile: null,
        cool_down: null,
        teetee_info: null,
        open_cases: 0,
        frame_energy: 0,
        personal_profile_status: false,
        api_prefix: '/api',
        prompt_count: 0,
        scene_queue: [],
        loading: null
    },
    mutations: {
        add_scene: function (state, scene) {
            state.scene_queue.push(scene);
        },
        finish_scene: function (state) {
            const scene = state.scene_queue.shift();
            if (scene) scene.resolve();
        },
        error_clear: function (state) {
            state.error.status = 0;
            state.error.message = null;
        },
        show_error: function (state, message) {
            state.error.status = true;
            state.error.message = message;

            if (this.error_clear_timeout)
                clearTimeout(this.error_clear_timeout);

            this.error_clear_timeout = setTimeout(() => {
                store.commit('error_clear');
            }, 3000)
        },
        load_my_profile: function (state, res) {
            state.personal_profile_status = res.status;
            state.email = res.email;
            state.email_verify = res.email_verify;

            if (res.status) {
                state.channel = res.channel;
                state.like_num = res.like_num;
                state.dislike_num = res.dislike_num;
                state.cool_down = res.cool_down;
                state.profile = res.profile;
                state.teetee_info = res.teetee_info;
                state.open_cases = res.open_cases;
                state.frame_energy = res.frame_energy;
            }
        }
    },
    getters: {
        characters_img_path: () => (img_name, img_type = 'jpg') => new URL(`${img_name}.${img_type}`, imagekit_url),
        disabled_class: () => status => status ? 'is-invalid' : 'is-valid',
        pw_toggle: () => show => show ? {title: '顯示密碼', type: 'text'} : {title: '隱藏密碼', type: 'password'},
        NumberFormat: () => (number, type = 'en-IN') => {
            if (number === undefined || number === null)
                return null;

            switch (type) {
                case 'zh-TW' :
                    return new Intl.NumberFormat(type, {
                        notation: 'compact',
                        compactDisplay: "long"
                    }).format(number);
                default:
                    return new Intl.NumberFormat().format(number);
            }
        },
        between: () => (int, from, to) => int >= from && int <= to
    },
    actions: {
        /**
         * 播放小劇場，播完（或被略過）後 resolve
         *
         * 分頁在背景或已排太多場時直接略過，避免回來後連續播放
         */
        play_scene: function ({commit, state}, {name, changes = []}) {
            if (document.hidden || state.scene_queue.length >= 3)
                return Promise.resolve();

            return new Promise(function (resolve) {
                commit('add_scene', {id: ++scene_id, name, changes, resolve});
            });
        },
        load_my_profile: function ({commit, state}) {
            const url = `${state.api_prefix}/my-profile`;

            return new Promise(function (resolve, reject) {
                axios.get(url)
                    .then((res) => {
                        commit('load_my_profile', res);
                        resolve();
                    }).catch((err) => {
                        reject(err);
                    })
            })
        },
        cool_down_rec: function ({state}, type) {
            return new Promise(function (resolve) {
                let type_name = type.name;

                if (type.time)
                    state.cool_down[type_name] = type.time;

                if (state.cool_down[type_name]) {
                    let time = new Date(state.cool_down[type_name]).getTime();
                    if (!time)
                        time = new Date(String2DateTime(state.cool_down[type_name])).getTime();

                    if (time > Date.now()) {
                        let Remaining_time = Math.ceil((time - Date.now()) / 1000);

                        state.ban_type[type_name].status = true;
                        state.ban_type[type_name].time = Remaining_time;
                        console.log('[冷卻開始]', type_name, state.ban_type[type_name]);

                        const timeout = setInterval(() => {
                            Remaining_time = Math.ceil((time - Date.now()) / 1000);
                            state.ban_type[type_name].time = Remaining_time;

                            if (Remaining_time < 1) {
                                state.ban_type[type_name].status = false;
                                state.ban_type[type_name].time = null;
                                console.log('[冷卻結束]', type_name);
                                clearInterval(timeout);
                                resolve();
                            }
                        }, 1000)
                    } else {
                        state.ban_type[type_name].status = false;
                        state.ban_type[type_name].time = null;
                        resolve();
                    }
                } else {
                    state.ban_type[type_name].status = false;
                    state.ban_type[type_name].time = null;
                    resolve();
                }
            })
        }
    }
})

export default store;
