<template>
    <g>
        <g transform="translate(78 122)">
            <g class="sc-hop"><mascot :kind="received ? 'moon' : 'star'" arms="up" mood="joy"/></g>
            <g v-for="side in [-1, 1]" :key="side" :transform="`translate(${side * 42} -18)`">
                <path class="sc-sway" style="transform-origin: 50% 100%;" d="M0 0V-30" stroke-width="8" stroke-linecap="round"
                      :stroke="side > 0 ? '#ff86b3' : '#86e3c8'"/>
            </g>
        </g>
        <g transform="translate(240 116)">
            <g class="sc-orbit">
                <circle r="66" fill="none"/>
                <path v-for="n in 10" :key="n" d="M0-54V-64" stroke="#ffd75e" stroke-width="6" stroke-linecap="round"
                      :transform="`rotate(${n * 36})`"/>
            </g>
            <g class="sc-bob"><mascot :kind="received ? 'star' : 'moon'" mood="joy"/></g>
        </g>
        <shape type="heart" :x="140" :y="92" fill="#ff86b3" anim="sc-send"/>
        <shape type="heart" :x="150" :y="118" :s=".8" fill="#ffd75e" anim="sc-send" :delay=".4"/>
        <shape type="note" :x="146" :y="70" :s=".9" fill="#86e3c8" anim="sc-send" :delay=".8"/>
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
        received: {type: Boolean, default: false}
    }
}
</script>
