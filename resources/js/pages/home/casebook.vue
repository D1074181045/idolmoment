<template>
    <div class="casebook">
        <div class="page-body head">
            <h1 class="visually-hidden">案件簿</h1>
            <div class="tabs" role="group" aria-label="案件分類">
                <button v-for="item in tabs" :key="item.type" type="button" :aria-pressed="String(tab === item.type)"
                        v-on:click="tab = item.type">{{ item.name }}
                    <span class="count" v-if="item.count">{{ item.count }}</span>
                </button>
            </div>
            <template v-if="tab === 'mine'">
                <p v-if="loaded && !cases.length" class="empty">最近沒有人攻擊你，平安無事。</p>
                <details class="rule" :open="loaded && !cases.length">
                    <summary>怎麼破案</summary>
                    <p>被寄刀片或抹黑時會自動立案。從線索推理出真兇，在期限內開記者會指認，每案只有一次機會。</p>
                    <p>指對了可以拿回一半損失，對方名聲大跌並掛上「黑粉」稱號。指錯了自己名聲下降，被冤枉的人反而人氣上升。</p>
                    <p>線索描述的是案發當下，嫌疑人的能力之後可能會變。小心嫁禍：每案最多有一條線索是假的。</p>
                </details>
            </template>
            <template v-else-if="tab === 'teetee'">
                <p class="note">互相貼貼的夥伴被攻擊時，你可以作證排除一名無辜的嫌疑人，每案一次。對方破案後，你也會獲得名聲。</p>
                <p v-if="loaded && !teetee_cases.length" class="empty">
                    {{ teetee_info.teetee_status ? '你的貼貼目前沒有調查中的案件。' : '你還沒有互相貼貼的夥伴。' }}
                </p>
            </template>
            <template v-else>
                <p class="note">只有你看得到這裡。被害人會從線索推理，期限內沒被揪出來就逃過一劫。</p>
                <p v-if="loaded && !crimes.length" class="empty">你最近很安分。</p>
            </template>
        </div>

        <template v-if="tab === 'crimes'">
            <article class="page-body closed" v-for="item in crimes" :key="item.id">
                <div class="panel">
                    <h2>案件 {{ item.id }} <span class="state" :class="crime_status(item).class">{{ crime_status(item).text }}</span></h2>
                    <p class="summary">對{{ item.victim }}{{ attack_text(item, crime_names) }}</p>
                    <ul class="clues">
                        <li v-for="(clue, index) in item.clues" :key="index">
                            <strong>{{ clue.text }}</strong>
                            <span>{{ clue.hint }}</span>
                            <em v-if="clue.fake">假線索，嫁禍給{{ item.framed }}</em>
                        </li>
                        <li v-if="!item.clues.length"><strong>你沒有留下任何線索</strong></li>
                    </ul>
                    <p class="summary">其他嫌疑人：{{ item.suspects.join('、') }}</p>
                    <p v-if="item.status === 'wrong'" class="result">對方指認了{{ item.accused }}，你逃過一劫</p>
                </div>
            </article>
        </template>

        <template v-else v-for="item in shown_cases">
            <article v-if="item.status === 'open'" class="open-case" :key="item.id">
                <StageHero>
                    <div class="briefing">
                        <div>
                            <h2>案件 {{ item.id }}，{{ remain_text(item) }}</h2>
                            <ul class="clues">
                                <li v-for="(clue, index) in item.clues" :key="index">
                                    <strong>{{ clue.text }}</strong>
                                    <span>{{ clue.hint }}</span>
                                </li>
                                <li v-if="!item.clues.length"><strong>沒有留下任何線索</strong></li>
                            </ul>
                            <p class="summary">
                                <template v-if="tab === 'teetee'">{{ item.victim }}</template>{{ attack_text(item, attack_names) }}<template v-if="loss_text(item)">，{{ loss_text(item) }}</template>
                            </p>
                        </div>
                        <svg class="culprit" viewBox="-48 -50 96 104" aria-hidden="true">
                            <ellipse cy="48" rx="40" ry="5" fill="#fff5df" opacity=".35"/>
                            <Mascot kind="shadow" arms="wave"/>
                        </svg>
                    </div>
                </StageHero>

                <div class="page-body">
                    <div class="section-head">
                        <h2>誰是真兇？</h2>
                        <span class="wait" v-if="has_matches(item)">亮起來的數值符合線索</span>
                    </div>
                    <p v-if="item.assistant" class="result">{{ item.assistant }}已作證，排除了一名嫌疑人</p>
                    <button v-if="item.can_assist" type="button" class="button assist" :disabled="accusing"
                            v-on:click="assist(item)">作證排除一名嫌疑人
                    </button>
                    <div class="suspects">
                        <table>
                            <thead>
                            <tr>
                                <th scope="col">嫌疑人</th>
                                <th scope="col" v-for="stat in stats" :key="stat.key" :class="{'is-clue': is_clue(item, stat.type)}">{{ stat.name }}</th>
                                <th scope="col" v-if="tab === 'mine'"><span class="visually-hidden">操作</span></th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="suspect in item.suspects" :key="suspect.name"
                                :class="{'is-excluded': is_excluded(item, suspect), 'is-match': is_match(item, suspect)}">
                                <th scope="row" class="suspect-name">
                                    <div>
                                        <Avatar :img_file_name="suspect.game_character.img_file_name" :img_name="suspect.game_character.tc_name" :lazy="false"/>
                                        <div>
                                            <router-link :to="{name: 'profile', params: {name: suspect.name}}">{{ suspect.nickname }}</router-link>
                                            <BlackFan v-if="suspect.black_fan"/>
                                            <span class="suspect-signature" :class="{'is-hit': is_hit(item, suspect, 'signature')}">{{ suspect.signature || '沒有簽名檔' }}</span>
                                            <span v-if="suspect.name === item.cleared" class="suspect-cleared">已作證排除</span>
                                        </div>
                                    </div>
                                </th>
                                <td v-for="stat in stats" :key="stat.key"
                                    :class="{'is-clue': is_clue(item, stat.type), 'is-hit': is_hit(item, suspect, stat.type)}">
                                    <small>{{ stat.name }}</small>{{ NumberFormat(suspect[stat.key]) }}
                                </td>
                                <td v-if="tab === 'mine'" class="suspect-action">
                                    <div v-if="suspect.name !== item.cleared">
                                        <button type="button" class="button exclude" :aria-label="`${is_excluded(item, suspect) ? '恢復' : '排除'}${suspect.nickname}`"
                                                v-on:click="toggle_exclude(item, suspect)">{{ is_excluded(item, suspect) ? '恢復' : '排除' }}
                                        </button>
                                        <button type="button" class="button accuse" :disabled="accusing" v-on:click="accuse(item, suspect)">指認
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </article>

            <article v-else class="page-body closed" :key="item.id">
                <div class="panel">
                    <h2>案件 {{ item.id }} <span class="state" :class="status(item).class">{{ status(item).text }}</span></h2>
                    <p class="result" v-if="item.status === 'solved'">你成功揪出了真兇：{{ accused_name(item) }}</p>
                    <p class="result" v-else-if="item.status === 'wrong'">你指認了{{ accused_name(item) }}，但真兇另有其人</p>
                    <p class="result" v-else>超過期限沒有指認，真兇逍遙法外</p>
                    <p class="summary">
                        {{ attack_text(item, attack_names) }}<template v-if="loss_text(item)">，{{ loss_text(item) }}</template>
                    </p>
                    <ul class="clues">
                        <li v-for="(clue, index) in item.clues" :key="index">
                            <strong>{{ clue.text }}</strong>
                            <span>{{ clue.hint }}</span>
                            <em v-if="clue.fake">這條是假線索</em>
                        </li>
                    </ul>
                </div>
            </article>
        </template>
    </div>
</template>

<script>
import {mapActions, mapGetters, mapState} from "vuex";
import Avatar from "~/components/Avatar";
import BlackFan from "~/components/BlackFan";
import StageHero from "~/components/StageHero";
import Mascot from "~/components/scene/Mascot";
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
            // type 對應線索的種類
            stats: [
                {key: 'popularity', type: 'popularity', name: '人氣'},
                {key: 'reputation', type: 'reputation', name: '名聲'},
                {key: 'energy', type: 'energy', name: '精力'},
                {key: 'resistance', type: 'resistance', name: '抗壓性'},
                {key: 'charm', type: 'charm', name: '魅力'},
                {key: 'rebirth_counter', type: 'rebirth', name: '轉生'}
            ],
            loaded: false,
            accusing: false,
            excluded: {}
        }
    },
    components: {
        Avatar,
        BlackFan,
        Mascot,
        StageHero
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
        // 調查中的案件另外顯示，這裡只有已結束的案件
        status: function (item) {
            switch (item.status) {
                case 'solved':
                    return {class: 'is-good', text: '破案'};
                case 'wrong':
                    return {class: 'is-bad', text: '指認錯誤'};
                default:
                    return {text: '已逾期'};
            }
        },
        crime_status: function (item) {
            switch (item.status) {
                case 'open':
                    return {text: `對方調查中，${this.remain_text(item)}`};
                case 'solved':
                    return {class: 'is-bad', text: '被揪出來'};
                case 'wrong':
                    return {class: 'is-good', text: '對方抓錯人'};
                default:
                    return {class: 'is-good', text: '逍遙法外'};
            }
        },
        is_clue: function (item, type) {
            return item.clues.some((clue) => clue.type === type);
        },
        is_hit: function (item, suspect, type) {
            return item.clues.some((clue) => clue.type === type && (clue.matches || []).includes(suspect.name));
        },
        has_matches: function (item) {
            return item.clues.some((clue) => clue.matches);
        },
        // 符合所有線索；有假線索時可能沒有人全部符合
        is_match: function (item, suspect) {
            return this.has_matches(item) && !this.is_excluded(item, suspect)
                && item.clues.every((clue) => clue.matches.includes(suspect.name));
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
.head {
    padding-bottom: 12px;
}

h2 {
    margin: 0;
    font-size: 20px;
    line-height: 1.4;
}

.empty {
    margin: 20px 0 8px;
    font-size: 18px;
}

.rule {
    margin-top: 6px;

    summary {
        display: inline-block;
        padding: 10px 0;
        color: var(--number);
        cursor: pointer;
    }

    p {
        margin: 0 0 8px;
        max-width: 640px;
        color: var(--muted);
        font-size: 15px;
        line-height: 1.6;
    }
}

.head .note {
    margin: 12px 0 0;
}

.result {
    margin: 0 0 10px;
    font-size: 17px;
}

.summary {
    margin: 10px 0 0;
    color: var(--muted);
    font-size: 15px;
    line-height: 1.5;
}

.clues {
    margin: 0;
    padding: 0;
    list-style: none;

    strong, span, em {
        display: block;
    }

    em {
        color: var(--down);
        font-style: normal;
    }
}

.closed {
    padding-top: 0;
    padding-bottom: 14px;

    .state {
        display: inline-block;
        margin-left: 6px;
        padding: 0 10px;
        border-radius: 10px;
        background: var(--raised);
        font-size: 15px;
        line-height: 26px;

        &.is-good {
            background: #86e3c8;
            color: var(--ink);
        }

        &.is-bad {
            background: #ffb0c8;
            color: var(--ink);
        }
    }

    .result {
        margin: 8px 0 0;
    }

    .clues li {
        margin-top: 10px;
    }

    .clues span {
        color: var(--muted);
        font-size: 14px;
    }
}

.briefing {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;

    h2 {
        margin-bottom: 8px;
        color: #ffd75e;
        font-size: 17px;
    }

    .clues li {
        margin-bottom: 10px;
    }

    .clues strong {
        font-size: 21px;
        line-height: 1.35;
    }

    .clues span, .summary {
        color: #e3daff;
        font-size: 15px;
    }

    @media (min-width: 768px) {
        .clues strong {
            font-size: 26px;
        }
    }
}

.culprit {
    flex: none;
    width: 76px;

    @media (min-width: 768px) {
        width: 140px;
    }
}

.assist {
    margin-bottom: 12px;
}

table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    font-variant-numeric: tabular-nums;
}

th, td {
    padding: 8px 10px;
    text-align: right;
}

thead th {
    color: var(--muted);
    font-size: 15px;

    &:first-child {
        text-align: left;
    }

    &.is-clue {
        border-radius: 14px 14px 0 0;
        background: var(--raised);
        color: var(--text);
    }
}

tbody {
    th, td {
        border-top: 1px solid var(--line);
    }

    td {
        &.is-clue {
            background: var(--raised);
            font-size: 18px;
        }
    }

    small {
        display: none;
    }
}

.is-hit {
    color: var(--number);
}

.suspect-name {
    padding-left: 0;
    text-align: left;

    > div {
        display: flex;
        align-items: center;
        gap: 12px;

        > div:last-child {
            min-width: 0;
        }
    }

    .avatar {
        flex: none;
        width: 46px;
        border-radius: 13px;
    }

    a {
        color: var(--text);
        font-size: 17px;
    }
}

.suspect-signature, .suspect-cleared {
    display: block;
    overflow-wrap: anywhere;
    font-size: 14px;
    line-height: 1.35;
}

.suspect-signature:not(.is-hit) {
    color: var(--muted);
}

.suspect-cleared {
    color: var(--up);
}

.suspect-action {
    padding-right: 0;

    > div {
        display: flex;
        justify-content: flex-end;
        gap: 6px;
    }

    .button {
        min-height: 44px;
        padding: 4px 14px;
        background: var(--raised);
        color: var(--text);
        white-space: nowrap;
    }

    .exclude {
        padding: 4px 8px;
        background: none;
        font-size: 15px;
    }
}

.is-match .accuse {
    background: var(--pink);
    color: var(--ink);
}

.is-excluded {
    td:not(.suspect-action), .suspect-name a, .suspect-signature, .avatar {
        opacity: .4;
        text-decoration: line-through;
    }
}

// 主畫面較窄時（手機，或聊天室佔去右側的小螢幕）改成卡片，只列出和線索有關的能力
@mixin cards {
    thead {
        position: absolute;
        width: 1px;
        height: 1px;
        overflow: hidden;
        clip-path: inset(50%);
    }

    table, tbody {
        display: block;
    }

    tr {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto auto;
        align-content: center;
        align-items: center;
        min-height: 62px;
        box-sizing: border-box;
        margin-bottom: 7px;
        padding: 7px 8px;
        border-radius: 18px;
        background: var(--card);

        &.is-match {
            box-shadow: inset 0 0 0 2px var(--pink);
        }
    }

    tbody th, tbody td {
        padding: 0;
        border: 0;
    }

    .suspect-name {
        grid-row: 1 / span 7;
    }

    .suspect-action {
        grid-column: 3;
        grid-row: 1 / span 7;
        padding-left: 6px;
    }

    .suspect-action .button {
        padding: 4px 12px;
    }

    .suspect-action .exclude {
        padding: 4px 6px;
    }

    td:not(.suspect-action) {
        display: none;
        grid-column: 2;
        font-size: 17px;
        line-height: 1.3;

        &.is-clue {
            display: block;
            background: none;
        }
    }

    small {
        display: inline;
        margin-right: 6px;
        color: var(--muted);
        font-size: 13px;
    }
}

@media (max-width: 899px) {
    .suspects {
        @include cards;
    }
}

@media (min-width: 1100px) and (max-width: 1199px) {
    .suspects {
        @include cards;
    }
}
</style>
