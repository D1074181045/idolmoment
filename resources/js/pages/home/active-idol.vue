<template>
    <div>
        <StageHero>
            <h1>活躍偶像</h1>
            <ol class="podium">
                <li v-for="(idol, index) in top_list" :key="idol.name" :class="`is-rank-${index + 1}`">
                    <router-link :to="{name: 'profile', params: {name: idol.name}}">
                        <span class="face"><Avatar :img_file_name="idol.img_file_name" :img_name="idol.tc_name" :lazy="false"/></span>
                        <strong>{{ idol.nickname }}</strong>
                        <span class="popularity">{{ NumberFormat(idol.popularity) }}</span>
                        <span class="block"><b>{{ index + 1 }}</b><span>{{ idol.signature || idol.tc_name }}</span></span>
                    </router-link>
                </li>
            </ol>
        </StageHero>

        <div class="page-body">
            <form class="filter" v-on:submit.prevent="get_search_name">
                <label class="visually-hidden" for="search-name">暱稱</label>
                <input id="search-name" class="input" type="text" autocomplete="off" placeholder="輸入完整暱稱" v-model="search_name">
                <button type="submit" class="button">搜尋</button>
            </form>
            <div class="tabs" role="group" aria-label="從哪裡開始列">
                <button type="button" :aria-pressed="String(mode === 'top')" v-on:click="from_top">從第一名開始</button>
                <button type="button" :aria-pressed="String(mode === 'near')" v-on:click="near_me">人氣和我相近</button>
            </div>

            <p class="note" v-if="mode === 'search' && !idol_list.length">找不到這位偶像，暱稱要完全相同才找得到。</p>
            <ul class="idols">
                <li v-for="(idol, index) in idol_list" :key="idol.name">
                    <router-link :class="idol_class(idol)" :to="{name: 'profile', params: {name: idol.name}}">
                        <Avatar :img_file_name="idol.img_file_name" :img_name="idol.tc_name" :lazy="false"/>
                        <span class="who">
                            <strong>{{ idol.nickname }}{{ idol_mark(idol) }} <BlackFan v-if="idol.black_fan"/></strong>
                            <span v-if="idol.signature">{{ idol.signature }}</span>
                            <small>{{ idol.tc_name }}，名聲 {{ NumberFormat(idol.reputation, 'zh-TW') }}</small>
                        </span>
                        <span class="score">
                            <small v-if="mode !== 'search'">第 {{ first_rank + index }} 名</small>
                            <span>{{ NumberFormat(idol.popularity) }}</span>
                        </span>
                    </router-link>
                </li>
            </ul>

            <nav class="pages" aria-label="換頁" v-if="mode !== 'search' && total_pages > 1">
                <button type="button" class="button is-quiet" v-on:click="switch_page(1)" :disabled="page_num <= 1">第一頁</button>
                <button type="button" class="button is-quiet" v-on:click="switch_page(page_num - 1)" :disabled="page_num <= 1">上一頁</button>
                <label><input class="input" type="number" min="1" :max="total_pages" aria-label="頁數"
                              :value="page_num" v-on:change="switch_page($event.target.value)"> / {{ total_pages }}</label>
                <button type="button" class="button is-quiet" v-on:click="switch_page(page_num + 1)" :disabled="page_num >= total_pages">下一頁</button>
                <button type="button" class="button is-quiet" v-on:click="switch_page(total_pages)" :disabled="page_num >= total_pages">最後一頁</button>
            </nav>

            <form class="scale" v-on:submit.prevent v-if="mode !== 'search'">
                <label for="popularity">只列人氣在這以下的偶像</label>
                <input id="popularity" class="input" type="number" min="1" :value="current_popularity" v-on:change="set_popularity($event.target.value)">
            </form>
        </div>
    </div>
</template>

<script>
import {mapState, mapGetters} from "vuex";

import Avatar from "~/components/Avatar";
import BlackFan from "~/components/BlackFan";
import StageHero from "~/components/StageHero";

export default {
    data: function () {
        return {
            search_name: null,
            mode: 'top',
            page_num: 1,
            total_pages: 1,
            first_rank: 1,
            max_popularity: null,
            current_popularity: null,
            top_list: [],
            idol_list: []
        }
    },
    computed: {
        ...mapState([
            'teetee_info',
            'api_prefix',
            'profile',
            'loading'
        ]),
        ...mapState({
            name: state => state.profile.name,
        }),
        ...mapGetters([
            'NumberFormat'
        ]),
    },
    components: {
        Avatar,
        BlackFan,
        StageHero
    },
    activated: function () {
        if (this.reload() || !this.idol_list.length) {
            this.load_top().then(this.from_top);
        } else {
            this.loading.finish(true);
        }
    },
    methods: {
        request_page: function (page, popularity) {
            return axios.get(`${this.api_prefix}/change-page`, {
                params: {page, popularity}
            });
        },
        // 先由任一頁取得最高人氣，再從最高人氣往下列
        load_top: function () {
            return this.request_page(1, 1)
                .then(({max_popularity}) => this.request_page(1, max_popularity))
                .then((res) => {
                    this.max_popularity = res.max_popularity;
                    this.top_list = res.idol_list.slice(0, 3);
                });
        },
        get_idol_list: function (page, popularity) {
            this.current_popularity = popularity;

            return this.request_page(page, popularity).then((res) => {
                if (res.status) {
                    this.page_num = page;
                    this.total_pages = res.total_pages;
                    this.max_popularity = res.max_popularity;
                    // 前三名已經站在頒獎台上，不重複列出
                    const skip = res.first_rank === 1 ? 3 : 0;
                    this.first_rank = res.first_rank + skip;
                    this.idol_list = res.idol_list.slice(skip);
                }
            });
        },
        from_top: function () {
            this.mode = 'top';
            this.search_name = null;
            return this.get_idol_list(1, this.max_popularity);
        },
        near_me: function () {
            this.mode = 'near';
            this.search_name = null;
            return this.get_idol_list(1, this.profile.popularity);
        },
        set_popularity: function (popularity) {
            this.mode = 'near';
            this.get_idol_list(1, Math.max(1, parseInt(popularity) || 1));
        },
        get_search_name: function () {
            if (!this.search_name) return this.from_top();

            axios.get(`${this.api_prefix}/change-page`, {
                params: {
                    search_name: this.search_name,
                }
            }).then((res) => {
                if (res.status) {
                    this.mode = 'search';
                    this.idol_list = res.idol_list;
                }
            })
        },
        switch_page: function (page) {
            page = Math.min(this.total_pages, Math.max(1, parseInt(page) || 1));
            this.get_idol_list(page, this.current_popularity).then(() => {
                this.$el.querySelector('.tabs').scrollIntoView();
            });
        },
        idol_mark: function (idol) {
            if (this.name === idol.name) return '（你）';
            if (this.idol_class(idol).teetee) return '（貼貼）';
            return idol.graduate ? '（已畢業）' : '';
        },
        idol_class: function (idol) {
            return {
                self: this.name === idol.name,
                teetee: this.teetee_info.teetee_name === idol.name && this.teetee_info.teetee_status,
                graduate: idol.graduate
            };
        }
    }
}
</script>

<style scoped lang="scss">
h1 {
    margin: 0 0 12px;
    font-size: 24px;
    text-align: center;
}

.podium {
    display: flex;
    align-items: flex-end;
    justify-content: center;
    gap: 8px;
    min-height: 250px;
    margin: 0 0 -18px;
    padding: 0;
    list-style: none;

    li {
        flex: 0 1 176px;
        min-width: 0;
    }

    a {
        display: flex;
        flex-direction: column;
        align-items: center;
        color: #fff5df;
        line-height: 1.3;
        text-align: center;
        text-decoration: none;
    }

    .face {
        display: block;
        box-sizing: border-box;
        width: 70px;
        border: 4px solid #a98be6;
        border-radius: 20px;
        overflow: hidden;
    }

    strong {
        max-width: 100%;
        margin-top: 6px;
        font-size: 16px;
        overflow-wrap: anywhere;
    }

    .popularity {
        margin-bottom: 8px;
        color: #ffd75e;
        font-size: 15px;
        font-variant-numeric: tabular-nums;
    }

    .block {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 2px;
        box-sizing: border-box;
        width: 100%;
        padding: 8px 6px;
        border-radius: 16px 16px 0 0;
        background: #6a4bb0;
        font-size: 14px;

        b {
            font-size: 32px;
            line-height: 1;
        }

        span {
            display: -webkit-box;
            overflow: hidden;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
        }
    }

    // 第二名在左、第一名在中間、第三名在右
    .is-rank-1 {
        order: 2;

        .face {
            width: 88px;
            border-color: #ffd75e;
        }

        .block {
            height: 110px;
            background: #8a63d2;
        }
    }

    .is-rank-2 {
        order: 1;

        .block {
            height: 84px;
        }
    }

    .is-rank-3 {
        order: 3;

        .block {
            height: 64px;

            span {
                -webkit-line-clamp: 1;
            }
        }
    }

    @media (min-width: 768px) {
        min-height: 320px;
        margin-bottom: -24px;

        .face {
            width: 108px;
        }

        strong {
            font-size: 19px;
        }

        .popularity {
            font-size: 17px;
        }

        .is-rank-1 .face {
            width: 138px;
        }

        .is-rank-1 .block {
            height: 140px;
        }

        .is-rank-2 .block {
            height: 106px;
        }

        .is-rank-3 .block {
            height: 82px;
        }
    }
}

.filter {
    display: flex;
    gap: 10px;
    margin-bottom: 10px;

    .button {
        flex: none;
    }
}

.tabs {
    margin-bottom: 12px;
}

.idols {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 10px;
    margin: 0;
    padding: 0;
    list-style: none;

    li {
        min-width: 0;
    }

    a {
        display: flex;
        align-items: center;
        gap: 12px;
        box-sizing: border-box;
        height: 100%;
        padding: 9px 16px 9px 9px;
        border-radius: 20px;
        background: var(--card);
        color: var(--text);
        line-height: 1.35;
        text-decoration: none;
        transition: transform .15s ease;

        &:hover {
            transform: translateY(-2px);
        }

        &.self {
            background: var(--butter);
        }

        &.teetee {
            background: var(--pink);
        }

        &.self, &.teetee {
            color: var(--ink);

            .who span, small {
                color: inherit;
            }
        }

        &.graduate .avatar {
            filter: grayscale(1);
            opacity: .6;
        }
    }

    .avatar {
        flex: none;
        width: 58px;
        border-radius: 14px;
    }

    .who {
        flex: 1;
        min-width: 0;

        > * {
            display: block;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        > span {
            font-size: 14px;
        }
    }

    strong {
        font-size: 18px;
    }

    small {
        color: var(--muted);
        font-size: 13px;
    }

    .score {
        flex: none;
        font-size: 18px;
        font-variant-numeric: tabular-nums;
        text-align: right;

        small {
            display: block;
            font-size: 14px;
        }
    }
}

.pages {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: center;
    gap: 8px;
    margin-top: 18px;

    .button {
        padding: 6px 14px;
    }

    label {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0;
        white-space: nowrap;
    }

    .input {
        width: 76px;
        padding: 0 8px;
        text-align: center;
    }

    // 手機：頁數獨立一行，按鈕排成一列
    @media (max-width: 767px) {
        label {
            order: -1;
            flex-basis: 100%;
            justify-content: center;
        }

        .button {
            flex: 1;
            padding: 6px 4px;
            font-size: 15px;
        }
    }
}

.scale {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: center;
    gap: 8px 12px;
    margin-top: 18px;
    color: var(--muted);
    font-size: 15px;

    label {
        margin: 0;
    }

    .input {
        width: 150px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .idols a {
        transition: none;
    }
}
</style>
