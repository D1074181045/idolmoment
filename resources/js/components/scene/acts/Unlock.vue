<template>
    <g>
        <g transform="translate(160 96)">
            <g class="sc-orbit">
                <circle r="170" fill="none"/>
                <path v-for="n in 10" :key="n" d="M0 0-20-170H20z" fill="#ffd75e" opacity=".22" :transform="`rotate(${n * 36})`"/>
            </g>
        </g>
        <g transform="translate(160 84)">
            <g class="sc-emerge" style="animation-delay: .8s;"><mascot arms="up" mood="joy" legs="none"/></g>
        </g>
        <g transform="translate(160 142)">
            <path d="M-44-20H44V34H-44z" fill="#8a63d2"/>
            <path d="M-8-20H8V34H-8z" fill="#ffd75e"/>
        </g>
        <g transform="translate(160 118)">
            <g class="sc-lid" style="animation-delay: .6s;">
                <path d="M-52-10H52V8H-52z" fill="#a98be6" transform="translate(66 30) rotate(64)"/>
            </g>
        </g>
        <shape v-for="n in 9" :key="n" type="bit" :x="n * 32" :y="36 + n * 53 % 70" :s="1.2"
               :fill="['#ff86b3', '#86e3c8', '#fff5df'][n % 3]" anim="sc-confetti" :delay=".8 + n * .06"/>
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
