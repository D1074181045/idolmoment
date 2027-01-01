<template>
    <g>
        <path d="M160-10 96 172H224z" fill="#fff5df" opacity=".2"/>
        <ellipse cx="160" cy="170" rx="62" ry="9" fill="#fff5df" opacity=".3"/>
        <g transform="translate(160 122)">
            <g class="sc-bow"><mascot :kind="kind" arms="wave" mood="calm"/></g>
        </g>
        <shape v-for="(petal, index) in petals" :key="index" type="petal" :x="petal[0]" :y="petal[1]" :s="petal[2]"
               fill="#ffb3cf" anim="sc-rain" :delay="index * .2"/>
    </g>
</template>

<script>
import Mascot from "../Mascot";
import Shape from "../Shape";

export default {
    components: {
        Mascot,
        Shape
    },
    props: {
        kind: {type: String, default: 'moon'}
    },
    data: function () {
        return {
            petals: [[58, 60, 1], [110, 90, .8], [84, 130, 1.1], [214, 54, .9], [248, 96, 1.1], [272, 140, .8], [188, 32, .8], [134, 40, 1]]
        }
    }
}
</script>
