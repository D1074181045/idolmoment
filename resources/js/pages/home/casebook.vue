<template>
    <div>
        <div class="tb">
            <h3>案件簿</h3>
            <div class="tabs" role="group" aria-label="案件分類">
                <button v-for="item in tabs" :key="item.type" type="button" class="btn"
                        :class="tab === item.type ? 'btn-info' : 'btn-outline-info'" :aria-pressed="String(tab === item.type)"
                        v-on:click="tab = item.type">{{ item.name }}
                    <span class="badge badge-danger" v-if="item.count">{{ item.count }}</span>
                </button>
            </div>
            <template v-if="tab === 'mine'">
                <p class="rule">
                    被寄刀片或抹黑時會自動立案。從線索推理出真兇，在期限內開記者會指認，每案只有一次機會。<br>
                    指對了可以拿回一半損失，對方名聲大跌並掛上「黑粉」稱號；指錯了自己名聲下降，被冤枉的人反而人氣上升。<br>
                    小心嫁禍：每案最多有一條線索是假的。
                </p>
                <p v-if="loaded && !cases.length" class="empty">最近沒有人攻擊你，平安無事。</p>
            </template>
            <template v-else-if="tab === 'teetee'">
                <p class="rule">互相貼貼的夥伴被攻擊時，你可以作證排除一名無辜的嫌疑人，每案一次。對方破案後，你也會獲得名聲。</p>
                <p v-if="loaded && !teetee_cases.length" class="empty">
                    {{ teetee_info.teetee_status ? '你的貼貼目前沒有調查中的案件。' : '你還沒有互相貼貼的夥伴。' }}
                </p>
            </template>
            <template v-else>
                <p class="rule">只有你看得到這裡。被害人會從線索推理，期限內沒被揪出來就逃過一劫。</p>
                <p v-if="loaded && !crimes.length" class="empty">你最近很安分。</p>
            </template>
        </div>

        <template v-if="tab === 'crimes'">
            <div class="tb" v-for="item in crimes" :key="item.id">
                <h3>
                    案件 #{{ item.id }}
                    <span class="badge" :class="crime_status(item).class">{{ crime_status(item).text }}</span>
                </h3>
                <p class="summary">對 {{ item.victim }} {{ attack_text(item, crime_names) }}</p>
                <ul class="clues">
                    <li v-for="(clue, index) in item.clues" :key="index">
                        <strong>{{ clue.text }}</strong>
                        <span>{{ clue.hint }}</span>
                        <em v-if="clue.fake">假線索，嫁禍給 {{ item.framed }}</em>
                    </li>
                    <li v-if="!item.clues.length"><strong>你沒有留下任何線索</strong></li>
                </ul>
                <p class="rule">其他嫌疑人：{{ item.suspects.join('、') }}</p>
                <p v-if="item.status === 'wrong'" class="result">對方指認了 {{ item.accused }}，你逃過一劫</p>
            </div>
        </template>

        <div class="tb" v-else v-for="item in shown_cases" :key="item.id">
            <h3>
                案件 #{{ item.id }}
                <template v-if="tab === 'teetee'">（{{ item.victim }}）</template>
                <span class="badge" :class="status(item).class">{{ status(item).text }}</span>
            </h3>
            <p class="summary">
                {{ attack_text(item, attack_names) }}<template v-if="loss_text(item)">，{{ loss_text(item) }}</template>
            </p>

            <ul class="clues">
                <li v-for="(clue, index) in item.clues" :key="index">
                    <strong>{{ clue.text }}</strong>
                    <span>{{ clue.hint }}</span>
                    <em v-if="clue.fake">這條是假線索</em>
                </li>
                <li v-if="!item.clues.length"><strong>沒有留下任何線索</strong></li>
            </ul>

            <template v-if="item.status === 'open'">
                <p class="rule">
                    線索描述的是案發當下，嫌疑人的能力之後可能會變。<template v-if="tab === 'mine'">點「排除」可以先劃掉不像的人。</template>
                </p>
                <p v-if="item.assistant" class="result">{{ item.assistant }} 已作證，排除了一名嫌疑人</p>
                <button v-if="item.can_assist" type="button" class="btn btn-info assist" :disabled="accusing"
                        v-on:click="assist(item)">作證排除一名嫌疑人
                </button>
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
                                <div v-if="suspect.name === item.cleared" class="suspect-cleared">已作證排除</div>
                                <div v-else-if="tab === 'mine'" class="suspect-action">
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

const loss_names = {popularity: '人氣', reputation: '名聲', current_vitality: '生命值', energy: '精力', resistance: '抗壓性'};

export default {
    data: function () {
        return {
            tab: 'mine',
            cases: [],
            teetee_cases: [],
            crimes: [],
            attack_names: {'send-blade': '收到刀片', 'defame': '被抹黑'},
            crime_names: {'send-blade': '寄刀片', 'defame': '抹黑'},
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
            'prompt_count',
            'teetee_info'
        ]),
        ...mapGetters([
            'NumberFormat'
        ]),
        shown_cases: function () {
            return this.tab === 'teetee' ? this.teetee_cases : this.cases;
        },
        tabs: function () {
            return [
                {type: 'mine', name: '我的案件', count: this.cases.filter((item) => item.status === 'open').length},
                {type: 'teetee', name: '貼貼的案件', count: this.teetee_cases.filter((item) => item.can_assist).length},
                {type: 'crimes', name: '犯案紀錄'}
            ];
        }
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
                        this.teetee_cases = res.teetee_cases;
                        this.crimes = res.crimes;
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
        crime_status: function (item) {
            switch (item.status) {
                case 'open':
                    return {class: 'badge-warning', text: `對方調查中，${this.remain_text(item)}`};
                case 'solved':
                    return {class: 'badge-danger', text: '被揪出來'};
                case 'wrong':
                    return {class: 'badge-success', text: '對方抓錯人'};
                default:
                    return {class: 'badge-success', text: '逍遙法外'};
            }
        },
        remain_text: function (item) {
            const minutes = Math.max(1, Math.ceil((new Date(item.expires_at) - Date.now()) / 60000));
            return minutes >= 60 ? `剩 ${Math.floor(minutes / 60)} 小時` : `剩 ${minutes} 分鐘`;
        },
        attack_text: function (item, names) {
            return Object.keys(item.attacks).map((type) => `${names[type]} ${item.attacks[type]} 次`).join('、');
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
            return suspect.name === item.cleared || !!this.excluded[this.exclude_key(item, suspect)];
        },
        toggle_exclude: function (item, suspect) {
            this.$set(this.excluded, this.exclude_key(item, suspect), !this.is_excluded(item, suspect));
        },
        show_failure: function (res) {
            if (res && res.data)
                Swal.fire({title: '沒有成功', text: res.data.message, icon: 'error'});
        },
        assist: function (item) {
            this.accusing = true;

            axios.post(`${this.api_prefix}/cases/${item.id}/assist`)
                .then(() => {
                    this.play_scene({name: 'testify'});
                    this.load_my_profile();
                }).catch(this.show_failure).finally(() => {
                    this.accusing = false;
                    this.get_cases();
                });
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
                }).catch(this.show_failure).finally(() => {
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

.tabs {
    display: flex;
    flex-wrap: wrap;
    margin: 12px -3px 0;

    button {
        flex: 1 1 auto;
        margin: 0 3px 6px;
        padding: 6px 10px;
        font-size: 15px;
    }
}

.assist {
    width: auto;
    margin: 10px 0 0;
    padding: 8px 16px;
}

.suspect-cleared {
    margin-top: 4px;
    font-size: 13px;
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

    em {
        display: block;
        margin-top: 2px;
        color: #dc3545;
        font-size: 13px;
        font-style: normal;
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
