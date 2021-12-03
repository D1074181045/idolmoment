<template>
    <td :colspan="colspan">
        <template v-if="!prev_ability">
            {{ NumberFormat(ability) }}
        </template>
        <template v-else>
            {{ NumberFormat(prev_ability) }}
            <div style="display: inline" v-if="prev_ability !== next_ability">
                → {{ NumberFormat(next_ability) }}
            </div>
        </template>
    </td>
</template>

<script>
import {mapGetters} from "vuex";

export default {
    props: ['prev_ability', 'next_ability', 'ability', 'colspan'],
    computed:mapGetters([
        'NumberFormat',
    ]),
}
</script>
