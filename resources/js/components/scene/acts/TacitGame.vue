<template>
    <g>
        <g transform="translate(64 122)"><g class="sc-bob"><mascot arms="out" mood="joy"/></g></g>
        <g transform="translate(256 122)"><g class="sc-bob"><mascot kind="moon" arms="out" mood="joy"/></g></g>
        <g transform="translate(160 84)">
            <g class="sc-pop" style="animation-delay: 1s;">
                <path v-for="n in 12" :key="n" d="M0-50V-62" stroke="#ffd75e" stroke-width="5" stroke-linecap="round"
                      :transform="`rotate(${n * 30})`"/>
            </g>
            <g class="sc-join-left">
                <path d="M0 36C-54-2-40-40-20-40-8-40 0-32 0-24V-10a9 9 0 0 1 0 18z" fill="#ff86b3"/>
            </g>
            <g class="sc-join-right">
                <path d="M0 36C54-2 40-40 20-40 8-40 0-32 0-24V-10a9 9 0 0 1 0 18z" fill="#b9a5f0"/>
            </g>
        </g>
        <shape type="spark" :x="112" :y="38" fill="#fff5df" anim="sc-pop" :delay="1.2"/>
        <shape type="spark" :x="214" :y="44" :s="1.3" fill="#fff5df" anim="sc-pop" :delay="1.35"/>
        <shape type="spark" :x="160" :y="146" :s=".9" fill="#fff5df" anim="sc-pop" :delay="1.5"/>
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
