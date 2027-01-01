<template>
    <g>
        <g transform="translate(110 120)">
            <g class="sc-bob"><mascot arms="hold" mood="joy"/></g>
            <g transform="translate(36 14)">
                <g class="sc-pour">
                    <path d="M-14-10H12V12H-14z" fill="#4aa8d8" stroke="#4aa8d8" stroke-width="4" stroke-linejoin="round"/>
                    <path d="M12 6 30-8M26-14 36-4M-8-10Q-2-26 8-10" stroke="#4aa8d8" stroke-width="5" fill="none" stroke-linecap="round"/>
                </g>
            </g>
        </g>
        <shape v-for="n in 5" :key="n" type="drop" :x="180 + n * 7" :y="134 + n % 2 * 8" :s=".55" fill="#4aa8d8"
               anim="sc-drip" :delay=".3 + n * .13"/>
        <path d="M184 170Q212 154 240 170z" fill="#8a5a44"/>
        <g transform="translate(212 164)">
            <g class="sc-grow" style="animation-delay: .8s;">
                <path d="M0 0V-44" stroke="#2f9e6e" stroke-width="5" stroke-linecap="round"/>
                <path d="M0-12Q-20-12-20-28 0-28 0-12M0-20Q18-20 18-34 0-34 0-20" fill="#2f9e6e"/>
                <g transform="translate(0 -56)">
                    <circle v-for="n in 6" :key="n" cy="-11" r="8.5" fill="#ff86b3" :transform="`rotate(${n * 60})`"/>
                    <circle r="7" fill="#ffd75e"/>
                </g>
            </g>
        </g>
        <shape type="heart" :x="252" :y="110" :s=".9" fill="#e8548a" anim="sc-rise" :delay="1.3"/>
        <shape type="heart" :x="172" :y="96" :s=".7" fill="#e8548a" anim="sc-rise" :delay="1.6"/>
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
