<template>
    <g>
        <!-- 被嫁禍的人 -->
        <g transform="translate(262 124)">
            <g :class="done ? 'sc-hit' : 'sc-sway'" :style="done ? 'animation-delay: 1.1s;' : null">
                <mascot kind="moon" :arms="done ? 'up' : 'down'" :mood="done ? 'shock' : 'calm'"/>
            </g>
        </g>
        <!-- 眾人的手指 -->
        <template v-if="done">
            <g v-for="(hand, index) in hands" :key="index" :transform="`translate(${hand[0]} ${hand[1]}) rotate(${hand[2]})`">
                <g class="sc-pop" :style="`animation-delay: ${.9 + index * .15}s;`">
                    <path d="M-34-8H-16V8H-34z" fill="#e8548a" stroke="#e8548a" stroke-width="4" stroke-linejoin="round"/>
                    <path d="M-10-7H0V7H-10z" fill="#fff5df" stroke="#fff5df" stroke-width="8" stroke-linejoin="round"/>
                    <path d="M2-5H18" stroke="#fff5df" stroke-width="8" stroke-linecap="round"/>
                </g>
            </g>
        </template>

        <!-- 桌上的信 -->
        <g v-if="!done" transform="translate(166 120)">
            <path d="M-46 30H46V40H-46zM-36 40H-26V58H-36zM26 40H36V58H26z" fill="#8a63d2"/>
            <path d="M-34-18H34V28H-34z" fill="#fff5df" stroke="#fff5df" stroke-width="5" stroke-linejoin="round"/>
            <path d="M-34-18 0 8 34-18" stroke="#d9b98c" stroke-width="3" fill="none" stroke-linejoin="round"/>
            <!-- 蓋上別人的印章 -->
            <g transform="translate(0 10)">
                <g class="sc-pop" style="animation-delay: 1.2s;">
                    <circle r="13" fill="#a793ea"/>
                    <circle cx="-1.5" cy="-1" r="10.5" fill="#d9cfff"/>
                    <path d="M-6-8a8 4 12 0 1 14 2z" fill="#3fae92"/>
                    <path d="M-5 0v2M4 0v2M-3 5q2.5 2 5 0" stroke="#43275a" stroke-width="2" stroke-linecap="round" fill="none"/>
                </g>
            </g>
        </g>

        <!-- 真兇 -->
        <g transform="translate(70 122)">
            <g class="sc-bob"><mascot :arms="done ? 'wave' : 'out'" mood="sly"/></g>
        </g>
        <shape type="spark" :x="112" :y="70" :s="1.1" fill="#fff5df" anim="sc-blink" :delay=".4"/>
        <shape v-if="!done" type="spark" :x="196" :y="86" :s=".9" fill="#ffd75e" anim="sc-pop" :delay="1.4"/>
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
        // 被害人是否已經上當
        done: {type: Boolean, default: false}
    },
    data: function () {
        return {
            hands: [[190, 80, 24], [180, 122, 0], [190, 162, -22]]
        }
    }
}
</script>
