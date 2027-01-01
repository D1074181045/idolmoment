<template>
    <g>
        <g transform="translate(160 122)">
            <g class="sc-hop"><mascot arms="up" mood="joy"/></g>
        </g>
        <path d="M62 18Q160 50 258 18" stroke="#fff5df" stroke-width="2" fill="none"/>
        <path v-for="n in 7" :key="n" d="M-9 0H9L0 18z" :fill="['#ff86b3', '#86e3c8', '#ffd75e'][n % 3]"
              :transform="`translate(${50 + n * 27.5} ${34 - Math.abs(n - 4) * Math.abs(n - 4) * 1.3})`"/>
        <shape v-for="n in 12" :key="`bit-${n}`" type="bit" :x="30 + n * 22" :y="56 + n * 47 % 90" :s="1.2"
               :fill="['#ff86b3', '#86e3c8', '#fff5df', '#ffd75e'][n % 4]" anim="sc-confetti" :delay=".5 + n * .07"/>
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
