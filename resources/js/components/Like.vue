<template>
    <div class="likes">
        <component :is="can_seed ? 'button' : 'span'" v-for="item in items" :key="item.type" :type="can_seed ? 'button' : null"
                   class="like" :class="[`is-${item.type}`, {'is-selected': like_select === item.type}]"
                   :aria-pressed="can_seed ? String(like_select === item.type) : null" :aria-label="`${item.name} ${item.num}`"
                   v-on="can_seed ? {click: () => click_like(item.type)} : {}">
            <svg viewBox="0 0 24 24" aria-hidden="true" :class="{[`${item.type}-burst`]: burst === item.type}"
                 v-on:animationend="burst = null">
                <path :d="item.icon"/>
            </svg>
            {{ NumberFormat(item.num, 'zh-TW') }}
        </component>
    </div>
</template>

<script>
import {mapGetters, mapState} from 'vuex';

const icons = {
    like: 'M1 21h4V9H1v12zm22-11c0-1.1-.9-2-2-2h-6.31l.95-4.57.03-.32c0-.41-.17-.79-.44-1.06L14.17 1 7.59 7.59C7.22 7.95 7 8.45 7 9v10c0 1.1.9 2 2 2h9c.83 0 1.54-.5 1.84-1.22l3.02-7.05c.09-.23.14-.47.14-.73v-1.91l-.01-.01L23 10z',
    dislike: 'M15 3H6c-.83 0-1.54.5-1.84 1.22l-3.02 7.05c-.09.23-.14.47-.14.73v1.91l.01.01L1 14c0 1.1.9 2 2 2h6.31l-.95 4.57-.03.32c0 .41.17.79.44 1.06L9.83 23l6.59-6.59c.36-.36.58-.86.58-1.41V5c0-1.1-.9-2-2-2zm4 0v12h4V3h-4z'
};

export default {
    props: ['like_num', 'dislike_num', 'like_select', 'like_name', 'can_seed'],
    data: function () {
        return {
            burst: null
        }
    },
    computed: {
        ...mapState([
            "api_prefix",
        ]),
        ...mapGetters([
            'NumberFormat',
        ]),
        items: function () {
            return [
                {type: 'like', name: '讚', num: this.like_num, icon: icons.like},
                {type: 'dislike', name: '倒讚', num: this.dislike_num, icon: icons.dislike}
            ];
        }
    },
    methods: {
        click_like: function (type) {
            if (!this.can_seed) return;

            let url = `${this.api_prefix}/like`;

            if (this.like_select === type) type = 'removelike';

            axios.post(url, {
                type: type,
                opposite_name: this.like_name
            }).then((res) => {
                this.burst = res.like_select;
                this.$emit('like_event', {
                    'like_select': res.like_select,
                    'opposite_like_num': res.opposite_like_num,
                    'opposite_dislike_num': res.opposite_dislike_num
                });
            });
        },
    }
}
</script>

<style scoped>
    .likes {
        display: flex;
        gap: 8px;
        margin-top: 8px;
    }

    .like {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 0;
        border: 0;
        background: none;
        color: #e3daff;
        font-size: 15px;
    }

    span.like {
        margin-right: 8px;
    }

    button.like {
        min-height: 44px;
        padding: 0 14px;
        border-radius: 14px;
        background: #231b45;
        cursor: pointer;
    }

    button.is-like.is-selected {
        background: #86e3c8;
        color: #2a1740;
    }

    button.is-dislike.is-selected {
        background: #ffb0c8;
        color: #2a1740;
    }

    svg {
        flex: none;
        width: 19px;
        height: 19px;
        fill: currentColor;
    }

    .like-burst {
        animation: like-burst .6s cubic-bezier(.3, 1.6, .5, 1);
    }

    .dislike-burst {
        animation: dislike-burst .5s ease-in-out;
    }

    @keyframes like-burst {
        0% { transform: scale(.4) rotate(-30deg); }
        50% { transform: scale(1.5) rotate(-12deg); }
    }

    @keyframes dislike-burst {
        30% { transform: translateY(4px) rotate(14deg) scale(1.25); }
        60% { transform: translateY(-1px) rotate(-8deg); }
    }

    @media (prefers-reduced-motion: reduce) {
        .like-burst, .dislike-burst {
            animation: none;
        }
    }
</style>

