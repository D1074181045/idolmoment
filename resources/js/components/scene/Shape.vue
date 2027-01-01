<template>
    <g :transform="`translate(${x} ${y}) scale(${s})`">
        <path :class="anim" :style="{'animation-delay': `${delay}s`}" :d="path" :fill="fill"/>
    </g>
</template>

<script>
// 場景共用的小圖形，皆以 (0, 0) 為中心
const paths = {
    heart: 'M0 9C-14-1-10-11-5-11c3 0 5 2 5 4 0-2 2-4 5-4 5 0 9 10-5 20z',
    star: 'M0-10 2.9-3.9 9.5-3.1 4.7 1.5 5.9 8.1 0 4.9-5.9 8.1-4.7 1.5-9.5-3.1-2.9-3.9z',
    spark: 'M0-10C1-3 3-1 10 0 3 1 1 3 0 10-1 3-3 1-10 0-3-1-1-3 0-10z',
    note: 'M-2-10 8-12V4a4 3.4 0 1 1-2.6-3.2V-7L.6-6V7A4 3.4 0 1 1-2 3.8z',
    flame: 'M0-12C2-6 8-3 8 4A8 8 0 0 1-8 4C-8 0-5-1-4-5-2-4-1-7 0-12z',
    petal: 'M0-7C5-4 5 3 0 7-5 3-5-4 0-7z',
    drop: 'M0-8C4-2 5 0 5 3A5 5 0 0 1-5 3C-5 0-4-2 0-8z',
    bit: 'M-4-2H4V2H-4z'
};

export default {
    props: {
        type: {type: String, required: true},
        x: {type: Number, default: 0},
        y: {type: Number, default: 0},
        s: {type: Number, default: 1},
        fill: {type: String, default: '#ffd75e'},
        anim: {type: String, default: ''},
        delay: {type: Number, default: 0}
    },
    computed: {
        path: function () {
            return paths[this.type];
        }
    }
}
</script>
