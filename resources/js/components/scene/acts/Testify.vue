<template>
    <g>
        <!-- 被排除的嫌疑人 -->
        <g transform="translate(252 124)">
            <g class="sc-sway"><mascot kind="shadow" arms="down"/></g>
        </g>
        <g transform="translate(252 74)">
            <g class="sc-pop" style="animation-delay: 1.2s;">
                <circle r="22" fill="#3fae92"/>
                <circle r="17" fill="#86e3c8"/>
                <path d="M-8 0-2 7 9-6" fill="none" stroke="#231b45" stroke-width="5.5" stroke-linecap="round" stroke-linejoin="round"/>
            </g>
        </g>

        <!-- 證詞 -->
        <g transform="translate(176 56)">
            <g class="sc-pop" style="animation-delay: .5s;">
                <path d="M-40-26H40V16H-14L-32 32-28 16H-40z" fill="#fff5df" stroke="#fff5df" stroke-width="8" stroke-linejoin="round"/>
                <path d="M-28-14H28M-28-3H14" stroke="#a793ea" stroke-width="5" stroke-linecap="round"/>
                <path d="M-28 8H0" stroke="#ff86b3" stroke-width="5" stroke-linecap="round"/>
            </g>
        </g>

        <!-- 貼貼兩人 -->
        <g transform="translate(52 128)">
            <g class="sc-bob"><mascot :kind="received ? 'star' : 'moon'" arms="down" mood="joy"/></g>
        </g>
        <g transform="translate(128 126)">
            <g class="sc-hop"><mascot :kind="received ? 'moon' : 'star'" arms="wave" mood="sing"/></g>
        </g>
        <shape type="heart" :x="90" :y="72" :s="1" fill="#ff86b3" anim="sc-rise" :delay=".8"/>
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
        // 由貼貼替自己作證
        received: {type: Boolean, default: false}
    }
}
</script>
