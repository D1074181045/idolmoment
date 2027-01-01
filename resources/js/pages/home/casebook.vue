<template>
    <div>
        <div class="tb">
            <h3>案件簿</h3>
            <p class="rule">
                被寄刀片或抹黑時會自動立案。從線索推理出真兇，在期限內開記者會指認，每案只有一次機會。<br>
                指對了可以拿回一半損失，對方名聲大跌並掛上「黑粉」稱號；指錯了自己名聲下降，被冤枉的人反而人氣上升。
            </p>
            <p v-if="loaded && !cases.length" class="empty">最近沒有人攻擊你，平安無事。</p>
        </div>

        <div class="tb" v-for="item in cases" :key="item.id">
            <h3>
                案件 #{{ item.id }}
                <span class="badge" :class="status(item).class">{{ status(item).text }}</span>
            </h3>
            <p class="summary">
                {{ attack_text(item) }}<template v-if="loss_text(item)">，{{ loss_text(item) }}</template>
            </p>

            <ul class="clues">
                <li v-for="(clue, index) in item.clues" :key="index">
                    <strong>{{ clue.text }}</strong>
                    <span>{{ clue.hint }}</span>
                </li>
                <li v-if="!item.clues.length"><strong>沒有留下任何線索</strong></li>
            </ul>

            <template v-if="item.status === 'open'">
                <p class="rule">線索描述的是案發當下，嫌疑人的能力之後可能會變。點「排除」可以先劃掉不像的人。</p>
                <div class="suspects">
                    <table class="table">
                        <thead class="thead-light">
                        <tr>
                            <th colspan="2">嫌疑人</th>
                            <th>人氣</th>
                            <th>名聲</th>
                            <th>精力</th>
                            <th>抗壓性</th>
                            <th>魅力</th>
                            <th>轉生</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="suspect in item.suspects" :key="suspect.name"
                            :class="{'is-excluded': is_excluded(item, suspect)}">
                            <td style="padding: 0;">
                                <Avatar
                                    :class_name="'img-small'"
                                    :img_file_name="suspect.game_character.img_file_name"
                                    :img_name="suspect.game_character.tc_name"
                                    :lazy="false"
                                />
                            </td>
                            <td class="suspect-name">
                                <router-link :to="{name: 'profile', params: {name: suspect.name}}">{{ suspect.nickname }}</router-link>
                                <BlackFan v-if="suspect.black_fan"/>
                                <div class="suspect-signature">{{ suspect.signature || '（沒有簽名檔）' }}</div>
                                <div class="suspect-action">
                                    <button type="button" class="btn btn-secondary" v-on:click="toggle_exclude(item, suspect)">
                                        {{ is_excluded(item, suspect) ? '恢復' : '排除' }}
                                    </button>
                                    <button type="button" class="btn btn-danger" :disabled="accusing" v-on:click="accuse(item, suspect)">指認
                                    </button>
                                </div>
                            </td>
                            <td>{{ NumberFormat(suspect.popularity) }}</td>
                            <td>{{ NumberFormat(suspect.reputation) }}</td>
                            <td>{{ NumberFormat(suspect.energy) }}</td>
                            <td>{{ NumberFormat(suspect.resistance) }}</td>
                            <td>{{ NumberFormat(suspect.charm) }}</td>
                            <td>{{ suspect.rebirth_counter }}</td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </template>
            <p v-else-if="item.status === 'solved'" class="result">你成功揪出了真兇：{{ accused_name(item) }}</p>
            <p v-else-if="item.status === 'wrong'" class="result">你指認了 {{ accused_name(item) }}，但真兇另有其人</p>
            <p v-else class="result">超過期限沒有指認，真兇逍遙法外</p>
        </div>
    </div>
</template>

<script>
import {mapActions, mapGetters, mapState} from "vuex";
import Avatar from "~/components/Avatar";
import BlackFan from "~/components/BlackFan";
import {ability_changes} from "~/scenes";

const attack_names = {'send-blade': '收到刀片', 'defame': '被抹黑'};
const loss_names = {popularity: '人氣', reputation: '名聲', current_vitality: '生命值', energy: '精力', resistance: '抗壓性'};

export default {
    data: function () {
        return {
            cases: [],
            loaded: false,
            accusing: false,
            excluded: {}
        }
    },
    components: {
        Avatar,
        BlackFan
    },
    computed: {
        ...mapState([
            'api_prefix',
            'prompt_count'
        ]),
        ...mapGetters([
            'NumberFormat'
        ])
    },
    watch: {
        // 停留在此頁時又被攻擊，更新案件
        prompt_count: function () {
            this.get_cases();
        }
    },
    activated: function () {
        this.get_cases();
    },
    methods: {
        ...mapActions([
            'load_my_profile',
            'play_scene'
        ]),
        get_cases: function () {
            return axios.get(`${this.api_prefix}/cases`)
                .then((res) => {
                    if (res.status) {
                        this.cases = res.cases;
                        this.loaded = true;
                    }
                })
        },
        status: function (item) {
            switch (item.status) {
                case 'open':
                    return {class: 'badge-danger', text: `調查中，${this.remain_text(item)}`};
                case 'solved':
                    return {class: 'badge-success', text: '破案'};
                case 'wrong':
                    return {class: 'badge-warning', text: '指認錯誤'};
                default:
                    return {class: 'badge-secondary', text: '已逾期'};
            }
        },
        remain_text: function (item) {
            const minutes = Math.max(1, Math.ceil((new Date(item.expires_at) - Date.now()) / 60000));
            return minutes >= 60 ? `剩 ${Math.floor(minutes / 60)} 小時` : `剩 ${minutes} 分鐘`;
        },
        attack_text: function (item) {
            return Object.keys(item.attacks).map((type) => `${attack_names[type]} ${item.attacks[type]} 次`).join('、');
        },
        loss_text: function (item) {
            const losses = Object.keys(loss_names).filter((key) => item.losses[key] > 0)
                .map((key) => `${loss_names[key]} ${this.NumberFormat(item.losses[key])}`);

            return losses.length ? `損失${losses.join('、')}` : '';
        },
        accused_name: function (item) {
            const accused = item.suspects.find((suspect) => suspect.name === item.accused);
            return accused ? accused.nickname : '已離開的玩家';
        },
        exclude_key: function (item, suspect) {
            return `${item.id}|${suspect.name}`;
        },
        is_excluded: function (item, suspect) {
            return !!this.excluded[this.exclude_key(item, suspect)];
        },
        toggle_exclude: function (item, suspect) {
            this.$set(this.excluded, this.exclude_key(item, suspect), !this.is_excluded(item, suspect));
        },
        accuse: function (item, suspect) {
            Swal.fire({
                title: '召開記者會',
                text: `確定要指認「${suspect.nickname}」嗎？每案只有一次機會，結果會公告給所有人。`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '指認',
                cancelButtonText: '再想想',
                focusCancel: true,
            }).then((result) => {
                if (!result.isConfirmed) return;

                this.accusing = true;

                axios.post(`${this.api_prefix}/cases/${item.id}/accuse`, {
                    suspect_name: suspect.name
                }).then((res) => {
                    this.play_scene({
                        name: `case-${res.result}`,
                        changes: ability_changes(res.before, res.ability)
                    });
                    this.load_my_profile();
                }).catch(() => {}).finally(() => {
                    this.accusing = false;
                    this.get_cases();
                });
            });
        }
    }
}
</script>

<style scoped lang="scss">
.rule, .summary, .result, .empty {
    margin: 10px 0 0;
    font-size: 14px;
    line-height: 1.7;
}

.result {
    font-weight: bold;
}

.badge {
    font-size: 13px;
    font-weight: normal;
    vertical-align: middle;
}

.clues {
    margin: 12px 0 0;
    padding: 0;
    list-style: none;

    li {
        padding: 8px 12px;
        margin-bottom: 6px;
        border: 1px dashed var(--border-color);
    }

    strong, span {
        display: block;
    }

    span {
        font-size: 13px;
        opacity: .75;
    }
}

.suspects {
    margin-top: 10px;
    overflow-x: auto;

    table {
        min-width: 600px;
        margin-bottom: 0;
    }

    td, th {
        vertical-align: middle;
        white-space: nowrap;
    }
}

.suspect-signature {
    max-width: 150px;
    overflow: hidden;
    text-overflow: ellipsis;
    font-size: 12px;
    opacity: .75;
}

.suspect-action {
    margin-top: 4px;

    button {
        width: auto;
        margin: 0 6px 0 0;
        padding: 4px 12px;
        font-size: 14px;
    }
}

.is-excluded {
    td:not(.suspect-name), a, .suspect-signature {
        opacity: .35;
        text-decoration: line-through;
    }
}
</style>
