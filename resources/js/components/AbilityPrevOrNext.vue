<template>
    <span class="ability">
        {{ NumberFormat(ability) }}
        <em v-if="diff" :class="diff > 0 ? 'is-up' : 'is-down'">{{ diff > 0 ? '+' : '−' }}{{ NumberFormat(Math.abs(diff)) }}</em>
    </span>
</template>

<script>
import {mapGetters} from "vuex";

export default {
    props: ['prev_ability', 'next_ability', 'ability'],
    computed: {
        ...mapGetters([
            'NumberFormat',
        ]),
        // 最近一次變化
        diff: function () {
            return Number.isFinite(this.prev_ability) && Number.isFinite(this.next_ability)
                ? this.next_ability - this.prev_ability : 0;
        }
    }
}
</script>

<style scoped>
.ability {
    font-variant-numeric: tabular-nums;
}

em {
    display: inline-block;
    font-size: 14px;
    font-style: normal;
}

.is-up {
    color: var(--up);
}

.is-down {
    color: var(--down);
}
</style>
