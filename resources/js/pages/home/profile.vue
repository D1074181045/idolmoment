<template>
    <div v-if="opposite_loaded">
        <IdolHero :character="opposite_profile.game_character" :name="opposite_profile.nickname" :words="opposite_profile.signature || ''"
                  :sub="hero_sub">
            <BlackFan slot="tag" v-if="opposite_profile.black_fan"/>
            <template slot="left">
                <span class="label">人氣</span>
                <div class="big">{{ NumberFormat(opposite_profile.popularity) }}</div>
                <p class="more">轉生 {{ NumberFormat(opposite_profile.rebirth_counter) }} 次</p>
            </template>
            <Like slot="right" class="hero-like"
                  :like_num="opposite_like_num"
                  :dislike_num="opposite_dislike_num"
                  :like_select="like_select"
                  :like_name="opposite_profile.name"
                  :can_seed="true"
                  v-on:like_event="like_event"
            />
        </IdolHero>

        <div class="page-body">
            <div class="tabs" role="group" aria-label="能力顯示方式" v-if="!is_self">
                <button type="button" :aria-pressed="String(profile_type === 'details')" v-on:click="show_profile_type('details')">能力</button>
                <button type="button" :aria-pressed="String(profile_type === 'comparison')" v-on:click="show_profile_type('comparison')">和我比較</button>
            </div>

            <dl class="stats" v-if="is_self || profile_type === 'details'">
                <div v-for="stat in stats.slice(1)" :key="stat.key">
                    <dt>{{ stat.name }}</dt>
                    <dd>{{ NumberFormat(opposite_profile[stat.key]) }}</dd>
                </div>
            </dl>
            <div class="panel compare" v-else>
                <div class="compare-head"><span>{{ self_profile.nickname }}</span><span>{{ opposite_profile.nickname }}</span></div>
                <div class="compare-row" v-for="row in comparison" :key="row.key">
                    <span>{{ NumberFormat(row.mine) }}</span>
                    <span class="name">{{ row.name }}</span>
                    <span>{{ NumberFormat(row.theirs) }}</span>
                    <div class="bars" aria-hidden="true">
                        <i :style="{width: `${row.mine_rate}%`}"></i>
                        <i class="is-theirs" :style="{width: `${row.theirs_rate}%`}"></i>
                    </div>
                </div>
            </div>

            <section class="section" v-if="!is_self">
                <div class="section-head">
                    <h2>對{{ opposite_profile.nickname }}做什麼？</h2>
                    <span class="wait" v-if="operating_ban.time">再等 {{ operating_ban.time }} 秒</span>
                </div>
                <p class="note" v-if="opposite_profile.graduate">對方已經畢業，不能再互動。</p>
                <p class="note" v-else-if="self_profile.graduate">
                    你已經畢業，不能再互動。到<router-link :to="{name: 'rebirth'}">偶像轉生</router-link>選一位偶像重新出發吧。
                </p>
                <div class="actions is-four">
                    <button v-for="item in operations" :key="item.type" type="button" class="action" :class="{'is-danger': item.attack}"
                            :disabled="operating_disabled || !!opposite_profile.graduate || !!self_profile.graduate || (item.attack && is_teetee)"
                            v-on:click="operating(item.type)">
                        <SceneIcon :name="item.type"/>
                        <strong>{{ item.name }}</strong>
                        <small>{{ item.effect }}</small>
                    </button>
                </div>
                <template v-if="!opposite_profile.graduate && !self_profile.graduate">
                    <p class="note after" v-if="is_teetee">你們互相貼貼，不能攻擊對方。</p>
                    <div class="panel frame-up" v-else>
                        <p class="note">寄刀片和抹黑會留下線索，被對方揪出來會名聲大跌。</p>
                        <label class="check">
                            <input type="checkbox" v-model="frame" :disabled="!can_frame"/>
                            攻擊時嫁禍給別人（花費 {{ NumberFormat(frame_energy) }} 精力{{ can_frame ? '' : '，目前精力不足' }}）
                        </label>
                        <template v-if="frame && can_frame">
                            <input type="text" class="input" maxlength="12" v-model="frame_nickname" autocomplete="off"
                                   aria-label="嫁禍對象的暱稱" placeholder="對象的暱稱，留空則隨機"/>
                            <p class="note">這次會留下一條指向對方的假線索。每案只能嫁禍一次，被揪出來會失去更多名聲。</p>
                        </template>
                    </div>
                </template>
            </section>

            <section class="section" v-if="information_list.length">
                <div class="section-head"><h2>剛才發生的事</h2></div>
                <ol class="panel information">
                    <li v-for="(information, index) in information_list" :key="index" v-html="information"></li>
                </ol>
            </section>
        </div>
    </div>
</template>

<script>
import {mapActions, mapGetters, mapState} from "vuex";
import BlackFan from "~/components/BlackFan";
import IdolHero from "~/components/IdolHero";
import Like from "~/components/Like";
import SceneIcon from "~/components/scene/SceneIcon";
import {ability_changes} from "~/scenes";

export default {
    data: function () {
        return {
            information_list: [],
            opposite_like_num: 0,
            opposite_dislike_num: 0,
            like_select: null,
            opposite_profile: {game_character: {}},
            profile_type: localStorage.profile_type ? localStorage.profile_type : 'details',
            opposite_loaded: false,
            title: null,
            frame: false,
            frame_nickname: '',
            stats: [
                {key: 'popularity', name: '人氣'},
                {key: 'reputation', name: '名聲'},
                {key: 'max_vitality', name: '最大生命值'},
                {key: 'energy', name: '精力'},
                {key: 'resistance', name: '抗壓性'},
                {key: 'charm', name: '魅力'}
            ],
            operations: [
                {type: 'send-blade', name: '寄刀片', effect: '對方生命值、精力降', attack: true},
                {type: 'defame', name: '抹黑', effect: '對方人氣、名聲大跌', attack: true},
                {type: 'endorse', name: '聲援', effect: '雙方人氣、名聲、魅力升'},
                {type: 'donate', name: '斗內', effect: '對方精力升，你的名聲升'}
            ]
        }
    },
    components: {
        BlackFan,
        IdolHero,
        Like,
        SceneIcon
    },
    computed: {
        ...mapState([
            'api_prefix',
            'teetee_info',
            'frame_energy'
        ]),
        ...mapState({
            self_profile: 'profile',
            operating_ban: state => state.ban_type.operating,
            operating_disabled: state => state.ban_type.operating.status
        }),
        ...mapGetters([
            'NumberFormat',
        ]),
        is_self: function () {
            return this.opposite_profile.name === this.self_profile.name;
        },
        is_teetee: function () {
            return this.teetee_info.teetee_name === this.opposite_profile.name;
        },
        hero_sub: function () {
            return this.opposite_profile.game_character.tc_name
                + (this.opposite_profile.graduate ? '，已畢業' : this.is_teetee ? '，你的貼貼' : '');
        },
        comparison: function () {
            return this.stats.map(({key, name}) => {
                const mine = this.self_profile[key], theirs = this.opposite_profile[key];
                const max = Math.max(mine, theirs, 1);

                return {
                    key, name, mine, theirs,
                    mine_rate: Math.max(mine, 0) / max * 100,
                    theirs_rate: Math.max(theirs, 0) / max * 100
                };
            });
        },
        can_frame: function () {
            return this.self_profile.energy > this.frame_energy;
        }
    },
    mounted: function () {
        this.cool_down_rec({name: 'operating'});
    },
    activated: function () {
        if (this.title)
            document.title = this.title;

        this.get_opposite_profile();
    },
    methods: {
        ...mapActions([
            'load_my_profile',
            'cool_down_rec',
            'play_scene'
        ]),
        show_profile_type: function (profile_type) {
            this.profile_type = localStorage.profile_type = profile_type;
        },
        get_opposite_profile: function () {
            const url = `${this.api_prefix}/profile/${this.$route.params.name}`;

            return axios.get(url)
                .then((res) => {
                    if (res.status) {
                        if (!this.title) document.title = this.title = `偶像資訊(${res.opposite_profile.nickname}) - 偶像時刻`;
                        this.opposite_like_num = res.opposite_like_num;
                        this.opposite_dislike_num = res.opposite_dislike_num;
                        this.like_select = res.like_select;
                        this.opposite_profile = res.opposite_profile;
                        this.opposite_loaded = true;
                    }
                })
        },
        operating: function (type) {
            if ((type === 'send-blade' || type === 'defame') && this.teetee_info.teetee_name === this.$route.params.name)
                return;
            if (this.operating_ban.time)
                return;

            const url = `${this.api_prefix}/operating`;
            this.operating_ban.status = true;

            const frame = this.frame && this.can_frame && (type === 'send-blade' || type === 'defame');

            axios.post(url, {
                opposite_name: this.$route.params.name,
                operating_type: type,
                ...(frame ? {frame, frame_nickname: this.frame_nickname} : {})
            }).then((res) => {
                if (res.status) {
                    this.cool_down_rec({name: 'operating', time: res.operating_time});

                    // 對方的目前生命值不公開，不列入變化
                    const {current_vitality, ...opposite_ability} = res.ability.opposite;

                    this.play_scene({
                        name: type,
                        changes: [
                            ...ability_changes(this.self_profile, res.ability.self),
                            ...ability_changes(this.opposite_profile, opposite_ability, '對方')
                        ]
                    });
                    if (frame) {
                        this.play_scene({name: 'frame'});
                        this.frame = false;
                        this.frame_nickname = '';
                    }
                    if (res.ability.opposite.graduate)
                        this.play_scene({name: 'graduate'});

                    Object.keys(res.ability.opposite).forEach((key) => {
                        this.opposite_profile[key] = res.ability.opposite[key];
                    });
                    Object.keys(res.ability.self).forEach((key) => {
                        this.self_profile[key] = res.ability.self[key];
                    });

                    this.information_list.push(res.information);
                }
            }).catch((res) => {
                if (frame && res && res.data)
                    Swal.fire({title: '沒有成功', text: res.data.message, icon: 'error'});

                this.load_my_profile().then(() => {
                    this.cool_down_rec({name: 'operating'});
                });
            });
        },
        like_event: function (val) {
            this.opposite_like_num = val.opposite_like_num;
            this.opposite_dislike_num = val.opposite_dislike_num;
            this.like_select = val.like_select;
        }
    }
}
</script>

<style scoped lang="scss">
// 手機：操作按鈕排在能力前面，不用捲動就能按到
@media (max-width: 767px) {
    .page-body {
        display: flex;
        flex-direction: column;
    }

    .section:first-of-type {
        order: -1;
        margin: 0 0 20px;
    }
}

.hero-like {
    flex-wrap: wrap;
    justify-content: flex-end;
    margin: 0;
}

.tabs {
    max-width: 300px;
    margin-bottom: 12px;
}

.stats {
    grid-template-columns: repeat(6, minmax(0, 1fr));

    > div {
        grid-column: span 2;

        &:nth-child(-n + 2) {
            grid-column: span 3;
        }
    }

    @media (min-width: 768px) {
        > div, > div:nth-child(-n + 2) {
            grid-column: auto;
        }

        grid-template-columns: repeat(5, minmax(0, 1fr));
    }
}

.compare-head, .compare-row {
    display: grid;
    grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr);
    gap: 6px 12px;
    align-items: baseline;
    font-variant-numeric: tabular-nums;

    > span:last-of-type {
        grid-column: 3;
        text-align: right;
    }
}

.compare-head {
    color: var(--number);
    font-size: 18px;
}

.compare-row {
    margin-top: 12px;
    font-size: 18px;

    .name {
        color: var(--muted);
        font-size: 15px;
    }
}

.bars {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    grid-column: 1 / -1;
    gap: 4px;

    i {
        justify-self: end;
        min-width: 4px;
        height: 10px;
        border-radius: 5px;
        background: var(--pink);
    }

    .is-theirs {
        justify-self: start;
        background: #9d84e0;
    }
}

.after {
    margin: 10px 0 0;
}

.frame-up {
    margin-top: 12px;

    .note {
        margin: 0;
    }

    .input + .note {
        margin-top: 10px;
    }
}

.check {
    display: flex;
    align-items: center;
    gap: 10px;
    min-height: 44px;
    margin: 0;
    font-size: 16px;
    line-height: 1.4;
    cursor: pointer;

    input {
        flex: none;
        width: 20px;
        height: 20px;
        accent-color: #e8548a;
    }
}

.information {
    margin: 0;
    padding-left: 40px;

    li {
        padding: 4px 0;
    }

    // 伺服器傳來的暱稱是帶有固定顏色的 div
    ::v-deep div {
        display: inline;
        padding: 0 4px !important;
        color: var(--number) !important;
    }
}
</style>
