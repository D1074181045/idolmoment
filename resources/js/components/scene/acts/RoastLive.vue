<template>
    <g>
        <g transform="translate(104 122)">
            <g class="sc-bob"><mascot arms="mic" mood="sly"/></g>
        </g>
        <g transform="translate(40 130)">
            <g class="sc-sway">
                <path d="M-8-18C16-22 22 10-4 34 4 8-4-2-8-18z" fill="#e5484d"/>
                <path d="M-9-17Q0-26 9-16M0-22Q-2-32 6-36" stroke="#3fae92" stroke-width="5" fill="none" stroke-linecap="round"/>
            </g>
        </g>
        <g v-for="(bubble, index) in bubbles" :key="index" :transform="`translate(${bubble.x} ${bubble.y})`">
            <g class="sc-pop" :style="{'animation-delay': `${.5 + index * .35}s`}">
                <path :d="`M${-bubble.w}-15H${bubble.w}V13H${-bubble.w + 14}L${-bubble.w - 4} 22V13z`"
                      :fill="bubble.fill" :stroke="bubble.fill" stroke-width="7" stroke-linejoin="round"/>
                <text y="6" text-anchor="middle" font-size="17" font-weight="bold" fill="#fff5df">{{ bubble.text }}</text>
            </g>
        </g>
        <shape type="flame" :x="176" :y="158" :s="1.3" fill="#ff8a4c" anim="sc-flicker"/>
        <shape type="flame" :x="216" :y="162" :s="1.7" fill="#e5484d" anim="sc-flicker" :delay=".15"/>
        <shape type="flame" :x="216" :y="168" :s=".9" fill="#ffd75e" anim="sc-flicker" :delay=".3"/>
        <shape type="flame" :x="262" :y="160" :s="1.4" fill="#ff8a4c" anim="sc-flicker" :delay=".25"/>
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
    data: function () {
        return {
            bubbles: [
                {x: 196, y: 42, w: 34, text: '這也行？', fill: '#e8548a'},
                {x: 254, y: 84, w: 26, text: '太扯！', fill: '#e5484d'},
                {x: 190, y: 120, w: 20, text: 'www', fill: '#8a63d2'}
            ]
        }
    }
}
</script>
