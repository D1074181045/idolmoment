<template>
    <g>
        <path d="M104 46H216V112H104z" fill="#43275a" stroke="#43275a" stroke-width="10" stroke-linejoin="round"/>
        <path d="M104 46H216V112H104z" fill="#22365c"/>
        <path d="M128 118H192L200 158H120z" fill="#a8643f"/>
        <path d="M104 102H216V112H104z" fill="#6fcfa4"/>
        <g transform="translate(132 102)"><path class="sc-hop" d="M-8-16H8V0H-8z" fill="#ffd75e"/></g>
        <g transform="translate(186 102)"><path class="sc-hop" style="animation-delay: .3s;" d="M-8-16H8V0H-8z" fill="#d9cfff"/></g>
        <circle v-for="n in 4" :key="n" class="sc-blink" :style="{'animation-delay': `${n * .2}s`}"
                :cx="112 + n * 19" cy="62" r="4" fill="#ff86b3"/>
        <g v-for="player in ['star', 'moon']" :key="player" :transform="`translate(${player === 'star' ? 62 : 258} 130)`">
            <g class="sc-bob" :style="{'animation-delay': player === 'star' ? '0s' : '.25s'}">
                <mascot :kind="player" :mood="player === 'star' ? 'joy' : 'smile'" arms="hold" legs="sit"/>
                <path d="M-13 15H13V25H-13z" fill="#fff5df" stroke="#fff5df" stroke-width="6" stroke-linejoin="round"/>
                <path d="M-10 20H-4M-7 17V23" stroke="#43275a" stroke-width="2"/>
                <circle cx="7" cy="20" r="2.5" fill="#e5484d"/>
            </g>
        </g>
        <shape type="star" :x="92" :y="34" :s=".9" fill="#f2ad35" anim="sc-pop" :delay="1"/>
        <shape type="star" :x="230" :y="30" :s="1.1" fill="#f2ad35" anim="sc-pop" :delay="1.3"/>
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
