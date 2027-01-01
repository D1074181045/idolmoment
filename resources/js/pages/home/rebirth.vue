<template>
    <div>
        <IdolHero v-if="selected" :character="selected" :name="selected.tc_name" :sub="selected.en_name">
            <dl v-for="(side, index) in ['left', 'right']" :key="side" :slot="side" class="ability-list">
                <div v-for="stat in stats.slice(index * 2, index * 2 + 2)" :key="stat.key">
                    <dt>{{ stat.name }}</dt>
                    <dd>{{ NumberFormat(selected[stat.key]) }}</dd>
                </div>
            </dl>
        </IdolHero>
        <div class="confirm" v-if="selected">
            <button type="button" class="button is-block" :disabled="rebirth_disabled" v-on:click="to_rebirth">轉生成{{ selected.tc_name }}</button>
        </div>
        <div class="page-body">
            <p class="introduction" v-if="selected">{{ selected.introduction }}</p>
            <div class="section-head">
                <h2>選擇轉生偶像</h2>
                <span class="wait" v-if="own_character_list">已解鎖 {{ own_character_list.length }} 位</span>
            </div>
            <div class="characters">
                <button type="button" class="character" v-for="own_character in own_character_list" :key="own_character.en_name"
                        :aria-pressed="String(selected_character === own_character.en_name)" v-on:click="select_character(own_character.en_name)">
                    <Avatar :img_file_name="own_character.img_file_name" :img_name="''" :lazy="true"/>
                    <span>{{ own_character.tc_name }}</span>
                </button>
            </div>
        </div>
    </div>
</template>

<script>
import {mapActions, mapGetters, mapState} from "vuex";
import Avatar from "~/components/Avatar";
import IdolHero from "~/components/IdolHero";

export default {
    data: function () {
        return {
            rebirth_disabled: true,
            selected_character: "",
            own_character_list: null,
            observer: null,
            stats: [
                {key: 'vitality', name: '生命值'},
                {key: 'energy', name: '精力'},
                {key: 'resistance', name: '抗壓性'},
                {key: 'charm', name: '魅力'}
            ]
        }
    },
    computed: {
        ...mapState([
            'api_prefix'
        ]),
        ...mapGetters([
            'NumberFormat'
        ]),
        selected: function () {
            return (this.own_character_list || []).find(({en_name}) => en_name === this.selected_character);
        }
    },
    components: {
        Avatar,
        IdolHero
    },
    created: function () {
        this.observer = new IntersectionObserver(this.onElementObserved);
    },
    activated: function () {
        if (this.own_character_list) this.default_select();

        this.get_own_character().then(() => {
            const lazyImages = document.querySelectorAll('img.lazyload');
            lazyImages.forEach((image) => {
                this.observer.observe(image)
            });
        });
    },
    methods: {
        ...mapActions([
            'play_scene'
        ]),
        onElementObserved: function (entries, observer) {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }

                const sources = entry.target.parentNode.querySelectorAll('source');

                sources.forEach((source) => {
                    if (source.dataset.srcset) {
                        source.setAttribute('srcset', source.dataset.srcset);
                        source.removeAttribute('data-srcset');
                    }
                })

                const img = entry.target;

                if (img.dataset.src) {
                    img.setAttribute('src', img.dataset.src);
                    img.removeAttribute('data-src');
                    img.addEventListener('load', () => {
                        img.classList.remove('lazy-hidden');
                        img.classList.add('lazy-show');
                    })
                }

                observer.unobserve(img);
            });
        },
        default_select: function (item = 0) {
            this.select_character(this.own_character_list[item].en_name);
        },
        get_own_character: function () {
            const url = `${this.api_prefix}/own-character`;

            return axios.get(url)
                .then((res) => {
                    if (res.status) {
                        this.own_character_list = res.own_character_list;
                        this.default_select();
                    }
                })
        },
        select_character: function (character_name) {
            console.log("[選取偶像]", character_name);
            this.selected_character = character_name;
            this.rebirth_disabled = false;
        },
        to_rebirth: function () {
            this.rebirth_disabled = true;

            const url = `${this.api_prefix}/rebirth`;

            axios.post(url, {
                character_name: this.selected_character,
            }).then((res) => {
                if (res.status) {
                    this.play_scene({name: 'rebirth'});
                    this.$router.push({name: 'index'})
                }
            }).catch(() => {
                this.rebirth_disabled = false;
            });
        }
    }
}
</script>

<style scoped lang="scss">
.introduction {
    max-width: 720px;
    margin: 0 0 12px;
    line-height: 1.7;
}

.ability-list {
    margin: 0;

    div {
        display: flex;
        justify-content: space-between;
        padding: 4px 0;
    }

    dt {
        color: #e3daff;
    }

    dd {
        margin: 0;
        font-variant-numeric: tabular-nums;
    }
}

// 往下挑選時，轉生按鈕留在畫面上
.confirm {
    position: sticky;
    top: 54px;
    z-index: 2;
    box-sizing: border-box;
    max-width: 1040px;
    margin: 0 auto;
    padding: 12px 16px;
    background: var(--page);

    @media (min-width: 768px) {
        top: 0;
        padding: 14px 28px;
    }
}

.characters {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(96px, 1fr));
    gap: 10px;

    @media (min-width: 768px) {
        grid-template-columns: repeat(auto-fill, minmax(128px, 1fr));
        gap: 12px;
    }
}

.character {
    min-width: 0;
    padding: 5px 5px 10px;
    border: 3px solid transparent;
    border-radius: 20px;
    background: var(--card);
    color: var(--text);
    font-size: 15px;
    line-height: 1.3;
    cursor: pointer;

    &[aria-pressed="true"] {
        border-color: var(--butter);
        background: var(--raised);
    }

    .avatar {
        margin-bottom: 8px;
        border-radius: 14px;
    }
}
</style>
