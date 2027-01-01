<template>
    <g>
        <g transform="translate(70 122)">
            <g class="sc-bob"><mascot :kind="received ? 'moon' : 'star'" arms="wave" mood="smile"/></g>
        </g>
        <g transform="translate(236 122)">
            <g class="sc-hop"><mascot :kind="received ? 'star' : 'moon'" arms="up" mood="joy"/></g>
        </g>
        <g transform="translate(160 146)">
            <g class="sc-slide-right">
                <path d="M-20-14H20V20H-20z" fill="#ff86b3"/>
                <path d="M-24-20H24V-8H-24zM-5-20H5V20H-5z" fill="#e8548a"/>
                <path d="M0-21Q-18-38-20-26-20-20 0-21 18-38 20-26 20-20 0-21z" fill="#ffd75e"/>
            </g>
        </g>
        <g v-for="(coin, index) in coins" :key="index" :transform="`translate(${coin[0]} ${coin[1]})`">
            <g class="sc-rain" :style="{'animation-delay': `${index * .17}s`}">
                <circle r="9" fill="#f2ad35"/>
                <circle r="6.5" fill="#ffd75e"/>
                <path d="M0-4V4" stroke="#f2ad35" stroke-width="2.5" stroke-linecap="round"/>
            </g>
        </g>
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
    },
    data: function () {
        return {
            coins: [[196, 58], [276, 76], [222, 36], [254, 52], [290, 40], [184, 96], [240, 20]]
        }
    }
}
</script>
