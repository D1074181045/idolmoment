<template>
    <g>
        <template v-if="paired">
            <g transform="translate(126 120)"><g class="sc-meet-left"><mascot arms="out" mood="joy"/></g></g>
            <g transform="translate(200 120)"><g class="sc-meet-right"><mascot kind="moon" arms="out" mood="joy"/></g></g>
            <shape type="heart" :x="163" :y="52" :s="2.2" fill="#e8548a" anim="sc-pop" :delay=".8"/>
            <shape type="heart" :x="112" :y="52" :s=".9" fill="#ff86b3" anim="sc-rise" :delay="1"/>
            <shape type="heart" :x="214" :y="46" :s=".9" fill="#ff86b3" anim="sc-rise" :delay="1.3"/>
        </template>
        <template v-else>
            <g transform="translate(108 120)"><g class="sc-bob"><mascot arms="wave"/></g></g>
            <g transform="translate(222 120)" opacity=".35"><mascot kind="moon" mood="calm"/></g>
            <g transform="translate(166 58)">
                <path class="sc-draw" pathLength="1" fill="none" stroke="#e8548a" stroke-width="5" stroke-linejoin="round"
                      d="M0 20C-31-2-22-24-11-24-4-24 0-20 0-15 0-20 4-24 11-24 22-24 31-2 0 20z"/>
            </g>
        </template>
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
        // 對方是否也將自己設為貼貼
        paired: {type: Boolean, default: true}
    }
}
</script>
