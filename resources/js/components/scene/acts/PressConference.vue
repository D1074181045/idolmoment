<template>
    <g>
        <!-- 被指認的人 -->
        <path d="M244-10 196 172H292z" fill="#fff5df" opacity=".2"/>
        <ellipse cx="244" cy="170" rx="46" ry="8" fill="#fff5df" opacity=".3"/>
        <g transform="translate(244 122)">
            <g v-if="solved" class="sc-hit" style="animation-delay: 1.3s;">
                <mascot :kind="accused" arms="up" mood="shock"/>
            </g>
            <g v-else class="sc-bob">
                <mascot :kind="accused" arms="down" mood="calm"/>
                <shape type="drop" :x="-19" :y="12" :s=".7" fill="#4aa8d8" anim="sc-drip" :delay="1.2"/>
                <shape type="drop" :x="19" :y="12" :s=".7" fill="#4aa8d8" anim="sc-drip" :delay="1.5"/>
            </g>
            <g class="sc-unmask"><mascot kind="shadow" :arms="solved ? 'up' : 'down'"/></g>
        </g>

        <!-- 記者會講台 -->
        <g transform="translate(82 90)">
            <g class="sc-bob"><mascot :kind="speaker" arms="out" :mood="solved ? 'sly' : 'shock'"/></g>
        </g>
        <path d="M44 138H120L112 190H52z" fill="#8a63d2"/>
        <path d="M38 130H126V142H38z" fill="#a98be6"/>
        <shape type="star" :x="82" :y="164" :s="1.1"/>
        <g v-for="n in 3" :key="n" :transform="`translate(${46 + n * 18} 132) rotate(${(n - 2) * 14})`">
            <path d="M0 0V-7" stroke="#170f2c" stroke-width="4"/>
            <circle cy="-9" r="5.5" :fill="['#e5484d', '#86e3c8', '#ffd75e'][n - 1]"/>
        </g>

        <!-- 結果 -->
        <g transform="translate(164 70)">
            <g class="sc-pop" style="animation-delay: 1.3s;">
                <template v-if="solved">
                    <path d="M0-26 7-10 24-15 14 0 27 10 9 11 5 27-5 12-21 19-13 4-27-5-10-9z" fill="#ffd75e"/>
                    <path d="M0-12V3M0 10V10.1" stroke="#c2376b" stroke-width="7" stroke-linecap="round"/>
                </template>
                <path v-else d="M-16-16 16 16M16-16-16 16" stroke="#ff86b3" stroke-width="10" stroke-linecap="round"/>
            </g>
        </g>
        <template v-if="!solved">
            <shape type="heart" :x="206" :y="74" :s=".9" fill="#ff86b3" anim="sc-rise" :delay="1.6"/>
            <shape type="heart" :x="284" :y="82" :s=".8" fill="#ffd75e" anim="sc-rise" :delay="1.9"/>
        </template>

        <!-- 閃光燈 -->
        <shape v-for="(flash, index) in flashes" :key="index" type="spark" :x="flash[0]" :y="flash[1]" :s="flash[2]"
               fill="#fff" anim="sc-camera" :delay="index * .27"/>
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
        // 指認是否正確
        solved: {type: Boolean, default: true},
        // 自己是被指認的人
        received: {type: Boolean, default: false}
    },
    computed: {
        speaker: function () {
            return this.received ? 'moon' : 'star';
        },
        accused: function () {
            return this.received ? 'star' : 'moon';
        }
    },
    data: function () {
        return {
            flashes: [[34, 60, 1.2], [136, 110, 1], [174, 150, 1.4], [150, 34, .9], [290, 44, 1.1]]
        }
    }
}
</script>
