<template>
    <g>
        <g transform="translate(74 126)"><g class="sc-bob"><mascot arms="out" mood="joy"/></g></g>
        <g transform="translate(204 92) rotate(4)">
            <path d="M-66-56H66V56H-66z" fill="#f2ad35" stroke="#f2ad35" stroke-width="6" stroke-linejoin="round"/>
            <path d="M-62-52H62V52H-62z" fill="#fffaf0"/>
            <path class="sc-draw" pathLength="1" fill="none" stroke="#e8548a" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"
                  d="M-44 14C-30-30-18-34-20-10-22 14-34 20-26 4-18-12-6-8-6 2-6 12 4 6 8-6 12-16 16 10 24 2 32-8 34 0 46-12"/>
            <path class="sc-draw" pathLength="1" style="animation-delay: 1.3s;" fill="none" stroke="#43275a" stroke-width="3" stroke-linecap="round"
                  d="M-40 32Q0 22 44 28"/>
            <g class="sc-pen">
                <path d="M44 26 50 10 80-28 92-18 60 20z" fill="#8a63d2"/>
                <path d="M44 26 50 10 60 20z" fill="#43275a"/>
            </g>
        </g>
        <shape type="spark" :x="282" :y="38" :s="1.1" fill="#fff5df" anim="sc-pop" :delay="1.7"/>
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
