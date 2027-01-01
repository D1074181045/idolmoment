<template>
    <g>
        <g transform="translate(160 172)">
            <path class="sc-beam" d="M-34 0-46-190H46L34 0z" fill="#fff1b8" opacity=".35"/>
            <ellipse rx="52" ry="8" fill="#fff1b8" opacity=".5"/>
        </g>
        <g transform="translate(160 122)">
            <g class="sc-reborn"><mascot arms="up" mood="joy"/></g>
        </g>
        <g transform="translate(160 118)">
            <g class="sc-burst" style="animation-delay: .7s;">
                <circle r="70" fill="none"/>
                <shape v-for="n in 8" :key="n" type="star" :x="Math.round(Math.cos(n * Math.PI / 4) * 76)"
                       :y="Math.round(Math.sin(n * Math.PI / 4) * 58)" :s="n % 2 ? .9 : .6"
                       :fill="n % 2 ? '#ff86b3' : '#86e3c8'"/>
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
    }
}
</script>
