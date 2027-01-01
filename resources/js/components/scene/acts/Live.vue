<template>
    <g>
        <g transform="translate(160 122)">
            <g class="sc-bob"><mascot arms="mic" mood="sing"/></g>
        </g>
        <g transform="translate(70 128)">
            <path d="M0 0V38M0 20-14 40M0 20 14 40" stroke="#b9a5f0" stroke-width="3" stroke-linecap="round"/>
            <path d="M-12-30H12V6H-12z" fill="#fff5df" stroke="#fff5df" stroke-width="5" stroke-linejoin="round"/>
            <path d="M-10-28H10V2H-10z" fill="#ff86b3"/>
            <shape type="star" :y="-13" :s=".7"/>
        </g>
        <g transform="translate(250 34)" class="sc-blink">
            <path d="M-20-9H20V9H-20z" fill="#e5484d" stroke="#e5484d" stroke-width="6" stroke-linejoin="round"/>
            <text y="6" text-anchor="middle" font-size="16" font-weight="bold" fill="#fff">LIVE</text>
        </g>
        <shape type="heart" :x="222" :y="108" :s=".9" fill="#ff86b3" anim="sc-rise"/>
        <shape type="note" :x="246" :y="116" :s=".9" fill="#86e3c8" anim="sc-rise" :delay=".4"/>
        <shape type="heart" :x="268" :y="104" :s=".7" fill="#ffd75e" anim="sc-rise" :delay=".8"/>
        <g v-for="n in 8" :key="n" :transform="`translate(${n * 38 - 12} 202)`">
            <path class="sc-sway" :style="{'animation-delay': `${n % 3 * .12}s`, 'transform-origin': '50% 100%'}"
                  d="M0 0V-22" :stroke="n % 2 ? '#86e3c8' : '#ff86b3'" stroke-width="6" stroke-linecap="round"/>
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
    }
}
</script>
