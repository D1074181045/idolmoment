<template>
    <div>
        <IdolHero :character="profile.game_character" :name="profile.nickname" :words="profile.signature || ''"
                  :sub="profile.game_character.tc_name">
            <BlackFan slot="tag" v-if="profile.black_fan"/>
            <template slot="left">
                <span class="label">人氣</span>
                <div class="big">
                    <AbilityPrevOrNext v-bind="ability('popularity')"/>
                </div>
                <Like :like_num="like_num" :dislike_num="dislike_num" :can_seed="false"/>
            </template>
            <template slot="right">
                <div class="gauge-text">
                    <span>生命值</span>
                    <span><AbilityPrevOrNext v-bind="ability('current_vitality')"/> / {{ NumberFormat(profile.max_vitality) }}</span>
                </div>
                <div class="gauge"><i :style="{width: `${vitality_rate}%`}"></i></div>
                <p class="more">
                    轉生 {{ NumberFormat(profile.rebirth_counter) }} 次
                    <template v-if="teetee_info.teetee_status"><br>和{{ profile.teetee }}貼貼中</template>
                </p>
            </template>
        </IdolHero>

        <div class="page-body">
            <dl class="stats">
                <div v-for="stat in stats" :key="stat.key">
                    <dt>{{ stat.name }}</dt>
                    <dd><AbilityPrevOrNext v-bind="ability(stat.key)"/></dd>
                </div>
            </dl>

            <section class="section">
                <div class="section-head">
                    <h2>今天做什麼？</h2>
                    <span class="wait" v-if="activity_ban.time">再等 {{ activity_ban.time }} 秒</span>
                </div>
                <p class="note" v-if="profile.graduate">
                    你已經畢業，不能再進行活動。到<router-link :to="{name: 'rebirth'}">偶像轉生</router-link>選一位偶像重新出發吧。
                </p>
                <div class="actions">
                    <button type="button" class="action" v-for="activity in activity_list" :key="activity.en"
                            :disabled="activity_ban.status || !!profile.graduate" v-on:click="do_activity(activity.en)">
                        <SceneIcon :name="activity.en"/>
                        <strong>{{ activity.tc }}</strong>
                        <small>{{ activity.effect }}</small>
                    </button>
                </div>
            </section>

            <section class="cooperation">
                <button type="button" class="button" v-for="cooperation in cooperation_list" :key="cooperation.en"
                        :disabled="cooperation_ban.status || !can_cooperate" v-on:click="do_cooperation(cooperation.en)">
                    <SceneIcon :name="cooperation.en"/>{{ cooperation.tc }}
                </button>
                <p class="note">{{ cooperation_note }}</p>
            </section>

            <section class="section">
                <div class="section-head">
                    <h2>簽名檔和貼貼</h2>
                    <button type="button" class="button is-link" :aria-expanded="String(show_setting)"
                            v-on:click="show_setting = !show_setting">{{ show_setting ? '收起' : '修改' }}
                    </button>
                </div>
                <div class="panel setting" v-if="show_setting">
                    <form class="field" v-on:submit.prevent="set_signature">
                        <label for="signature">簽名檔</label>
                        <div class="field-row">
                            <input id="signature" placeholder="最多 30 個字" type="text" class="input" maxlength="30" autocomplete="off"
                                   :class="disabled_class(class_signature_disabled)"
                                   v-model="signature" v-on:input="ban_signature"/>
                            <button type="submit" class="button" :disabled="signature_ban.status">
                                {{ signature_ban.time ? `${signature_ban.time} 秒` : '更新' }}
                            </button>
                        </div>
                    </form>
                    <form class="field" v-on:submit.prevent="set_teetee">
                        <label for="teetee">貼貼對象的暱稱</label>
                        <div class="field-row">
                            <input id="teetee" type="text" maxlength="12" class="input" autocomplete="off" placeholder="留空就是取消貼貼"
                                   :class="{'is-valid': teetee_info.teetee_status}" v-model="teetee"/>
                            <button type="submit" class="button" :class="{'btn-loading': teetee_updating}">設定</button>
                        </div>
                        <small>{{ teetee_note }}</small>
                    </form>
                </div>
            </section>
        </div>
    </div>
</template>

<script>
import {mapState, mapGetters, mapActions} from "vuex";
import IdolHero from "~/components/IdolHero";
import Like from "~/components/Like";
import BlackFan from "~/components/BlackFan";
import AbilityPrevOrNext from "~/components/AbilityPrevOrNext";
import SceneIcon from "~/components/scene/SceneIcon";
import {signature_re, teetee_re} from "~/regex";
import {ability_changes} from "~/scenes";

export default {
    data: function () {
        return {
            activity_list: [
                {en: 'roast-live', tc: '毒舌直播', effect: '人氣大漲、名聲降'},
                {en: 'live', tc: '直播', effect: '人氣、名聲、魅力升'},
                {en: 'do-good-things', tc: '做善事', effect: '名聲、魅力升'},
                {en: 'go-to-sleep', tc: '睡覺', effect: '恢復生命值'},
                {en: 'meditation', tc: '打坐', effect: '恢復精力'}
            ],
            cooperation_list: [
                {en: 'play-ordinary-game', tc: '玩普通遊戲'},
                {en: 'play-tacit-game', tc: '玩默契遊戲'},
            ],
            stats: [
                {key: 'reputation', name: '名聲'},
                {key: 'energy', name: '精力'},
                {key: 'resistance', name: '抗壓性'},
                {key: 'charm', name: '魅力'}
            ],
            show_setting: false,
            class_signature_disabled: false,
            teetee_updating: false,
            signature: this.$store.state.profile.signature,
            teetee: this.$store.state.profile.teetee,
            prev_ability: {},
            next_ability: {},
        }
    },
    components: {
        IdolHero,
        Like,
        AbilityPrevOrNext,
        BlackFan,
        SceneIcon
    },
    computed: {
        ...mapState([
            "like_num",
            'dislike_num',
            "profile",
            "teetee_info",
            "api_prefix",
            "prompt_count",
        ]),
        ...mapState({
            signature_ban: state => state.ban_type.signature,
            activity_ban: state => state.ban_type.activity,
            cooperation_ban: state => state.ban_type.cooperation
        }),
        ...mapGetters([
            'NumberFormat',
            'disabled_class'
        ]),
        vitality_rate: function () {
            return Math.max(0, Math.min(100, this.profile.current_vitality / this.profile.max_vitality * 100));
        },
        can_cooperate: function () {
            return !this.profile.graduate && !!this.teetee_info.teetee_status && !this.teetee_info.teetee_graduate;
        },
        cooperation_note: function () {
            if (this.profile.graduate) return '';
            if (this.teetee_info.teetee_graduate) return '貼貼已經畢業，暫時不能一起玩。';
            if (!this.teetee_info.teetee_status) return '和另一位偶像互相設定貼貼後，就能一起玩遊戲。';
            return this.cooperation_ban.time ? `再等 ${this.cooperation_ban.time} 秒才能一起玩` : `和${this.profile.teetee}一起玩`;
        },
        teetee_note: function () {
            if (this.teetee_info.teetee_status) return `你和${this.profile.teetee}互相貼貼中`;
            return this.profile.teetee ? `等${this.profile.teetee}也把你設為貼貼就會成立` : '雙方互相設定才會成立';
        }
    },
    watch: {
        prompt_count: function () {
            if (Object.keys(this.next_ability).length)
                this.prev_ability = {...this.next_ability};

            this.init_ability('next');
        }
    },
    mounted: async function () {
        if (!this.first_load) {
            await this.load_my_profile();
        }

        this.signature = this.profile.signature;
        this.teetee = this.profile.teetee;

        this.cool_down_rec({name: 'activity'});
        this.cool_down_rec({name: 'cooperation'});
        this.cool_down_rec({name: 'signature'}).then(this.ban_signature);

        this.init_ability('prev');
        this.init_ability('next');
    },
    methods: {
        ability: function (key) {
            return {ability: this.profile[key], prev_ability: this.prev_ability[key], next_ability: this.next_ability[key]};
        },
        ...mapActions([
            'load_my_profile',
            'cool_down_rec',
            'play_scene'
        ]),
        init_ability: function (type) {
            [
                'charm', 'current_vitality', 'energy', 'max_vitality',
                'popularity', 'reputation', 'resistance'
            ].forEach((key) => {
                this[`${type}_ability`][key] = this.profile[key];
            })
        },
        ban_signature: function () {
            this.class_signature_disabled = !signature_re.test(this.signature);

            if (!this.signature_ban.time) {
                this.signature_ban.status = this.class_signature_disabled;
            }
        },
        set_teetee: function () {
            if (!teetee_re.test(this.teetee)) return;

            const url = `${this.api_prefix}/update-teetee`;

            this.teetee_updating = true;

            axios.post(url, {
                teetee: this.teetee,
            }).then((res) => {
                if (res.status) {
                    this.profile.teetee = this.teetee;
                    this.teetee_info.teetee_status = res.teetee_status;
                    this.teetee_info.teetee_name = res.teetee_name;
                    this.teetee_info.teetee_graduate = res.teetee_graduate;

                    if (this.teetee)
                        this.play_scene({name: res.teetee_status ? 'teetee' : 'teetee-waiting'});
                }
            }).finally(() => {
                this.teetee_updating = false;
            })
        },
        set_signature: function () {
            if (this.signature_ban.status) return;

            const url = `${this.api_prefix}/update-signature`;
            this.signature_ban.status = true;

            axios.post(url, {
                signature: this.signature
            }).then((res) => {
                if (res.status) {
                    this.profile.signature = this.signature;
                    this.play_scene({name: 'signature'});
                    this.cool_down_rec({name: 'signature', time: res.signature_time}).then(this.ban_signature);
                }
            }).catch(() => {
                this.load_my_profile().then(() => {
                    this.cool_down_rec({name: 'signature'}).then(this.ban_signature);
                });
            });
        },
        do_activity: function (activity_type) {
            if (this.activity_ban.status) return;

            const url = `${this.api_prefix}/activity`;
            this.activity_ban.status = true;

            axios.post(url, {
                activity_type: activity_type,
            }).then((res) => {
                if (res.status) {
                    this.cool_down_rec({name: 'activity', time: res.activity_time});
                    this.play_scene({name: activity_type, changes: ability_changes(this.profile, res.ability)});

                    Object.keys(res.ability).forEach((key) => {
                        this.prev_ability[key] = this.profile[key];
                        this.profile[key] = res.ability[key];
                        this.next_ability[key] = this.profile[key];
                    });
                }
            }).catch(() => {
                this.load_my_profile().then(() => {
                    this.cool_down_rec({name: 'activity'});
                });
            });
        },
        do_cooperation: function (cooperation_type) {
            if (this.cooperation_ban.status || !this.teetee_info.teetee_status || this.teetee_info.teetee_graduate)
                return;

            const url = `${this.api_prefix}/cooperation`;
            this.cooperation_ban.status = true;

            axios.post(url, {
                cooperation_type: cooperation_type,
            }).then((res) => {
                if (res.status) {
                    this.cool_down_rec({name: 'cooperation', time: res.cooperation_time});
                    this.play_scene({name: cooperation_type, changes: ability_changes(this.profile, res.ability)});

                    Object.keys(res.ability).forEach((key) => {
                        this.prev_ability[key] = this.profile[key];
                        this.profile[key] = res.ability[key];
                        this.next_ability[key] = this.profile[key];
                    });
                }
            }).catch(() => {
                this.load_my_profile().then(() => {
                    this.cool_down_rec({name: 'cooperation'});
                });
            });
        }
    }
}
</script>

<style scoped lang="scss">
.cooperation {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 8px 12px;
    margin-top: 12px;

    .button {
        min-height: 54px;
        padding: 4px 8px;
        gap: 8px;
    }

    .scene-icon {
        margin: 0;
    }

    .note {
        grid-column: 1 / -1;
        min-height: 24px;
        margin: 0;
        text-align: center;
    }
}

.setting {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 16px 24px;

    .field {
        margin: 0;
    }

    .button {
        flex: none;
        min-width: 76px;
    }
}
</style>
