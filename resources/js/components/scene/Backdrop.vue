<template>
    <g>
        <template v-if="type === 'stage'">
            <path d="M0 0H320V200H0z" fill="#231b45"/>
            <g class="sc-sway" style="transform-origin: 50% 0;">
                <path d="M90-10 40 175H150zM230-10 170 175H280z" fill="#fff5df" opacity=".13"/>
            </g>
            <path d="M0 160Q160 144 320 160V200H0z" fill="#5a3f95"/>
            <path d="M0 176Q160 160 320 176V200H0z" fill="#412c75"/>
        </template>

        <template v-else-if="type === 'day'">
            <path d="M0 0H320V200H0z" fill="#bfe7f8"/>
            <circle cx="262" cy="42" r="20" fill="#fff1b8"/>
            <g fill="#fff" class="sc-drift">
                <path d="M44 54a12 12 0 0 1 22-7 11 11 0 0 1 18 7zM176 36a9 9 0 0 1 17-5 8 8 0 0 1 13 5z"/>
            </g>
            <path d="M0 150Q70 112 150 144T320 130V200H0z" fill="#a5e6c6"/>
            <path d="M0 166Q160 146 320 166V200H0z" fill="#6fcfa4"/>
        </template>

        <template v-else-if="type === 'night'">
            <path d="M0 0H320V200H0z" fill="#1d2150"/>
            <shape v-for="(star, index) in stars" :key="index" type="spark" :x="star[0]" :y="star[1]" :s="star[2]"
                   fill="#fff1b8" anim="sc-blink" :delay="index * .22"/>
            <path d="M0 158Q90 128 180 154T320 142V200H0z" fill="#2e3577"/>
            <path d="M0 174Q160 158 320 174V200H0z" fill="#3c4693"/>
        </template>

        <template v-else-if="type === 'room'">
            <path d="M0 0H320V200H0z" fill="#ffe0cf"/>
            <path d="M0 158H320V200H0z" fill="#c98772"/>
            <path d="M0 158H320V163H0z" fill="#fff5df"/>
            <path d="M22 26H74V82H22z" fill="#fff5df"/>
            <path d="M27 31H69V77H27z" fill="#39407f"/>
            <shape type="spark" :x="40" :y="46" :s=".45" fill="#fff1b8" anim="sc-blink"/>
            <shape type="spark" :x="57" :y="60" :s=".35" fill="#fff1b8" anim="sc-blink" :delay=".5"/>
        </template>

        <template v-else>
            <path d="M0 0H320V200H0z" fill="#3c1f46"/>
            <g class="sc-drift" fill="#57305f">
                <path d="M-20 0H350V34a26 26 0 0 1-48 8 34 34 0 0 1-62 2 30 30 0 0 1-56 0 38 38 0 0 1-70-2 30 30 0 0 1-56 2 26 26 0 0 1-48-8z"/>
            </g>
            <path class="sc-flash" d="M172 30 152 74H168L156 112 194 62H176L190 30z" fill="#ffd75e"/>
            <path d="M0 164Q160 148 320 164V200H0z" fill="#25102d"/>
        </template>
    </g>
</template>

<script>
import Shape from "./Shape";

export default {
    props: {
        type: {type: String, required: true}
    },
    components: {
        Shape
    },
    data: function () {
        return {
            stars: [[40, 34, .5], [92, 62, .35], [134, 26, .45], [206, 48, .35], [248, 24, .6], [288, 70, .4]]
        }
    }
}
</script>
