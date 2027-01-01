<template>
    <g stroke-linecap="round" stroke-linejoin="round">
        <!-- 腳 -->
        <g v-if="legs === 'stand'">
            <path d="M-10 26V39M10 26V39" :stroke="color.shade" stroke-width="8" fill="none"/>
            <path d="M-20 44a7 6 0 0 1 14 0zM6 44a7 6 0 0 1 14 0z" :fill="color.shoes"/>
        </g>
        <g v-else-if="legs === 'sit'">
            <path d="M-26 34Q-10 24 8 36M26 34Q10 24-8 36" :stroke="color.shade" stroke-width="9" fill="none"/>
        </g>

        <!-- 身體後方的手 -->
        <path v-if="back_arms" :d="back_arms" :stroke="color.shade" stroke-width="8" fill="none"/>

        <!-- 身體 -->
        <path v-if="kind !== 'moon'" d="M0-31 11-15 30-10 18 5 19 25 0 18-19 25-18 5-30-10-11-15z"
              :fill="color.body" :stroke="color.body" stroke-width="13"/>
        <template v-else>
            <circle r="35" :fill="color.shade"/>
            <circle cx="-4" cy="-2" r="31" :fill="color.body"/>
            <circle cx="-21" cy="-15" r="4" :fill="color.shade" opacity=".55"/>
            <circle cx="-14" cy="-23" r="2.5" :fill="color.shade" opacity=".55"/>
            <circle cx="14" cy="18" r="3.5" :fill="color.shade" opacity=".55"/>
        </template>

        <!-- 表情 -->
        <text v-if="kind === 'shadow'" y="14" text-anchor="middle" font-size="36" font-weight="bold"
              fill="#ff86b3">?</text>
        <g v-else fill="none" stroke="#43275a" stroke-width="2.6">
            <template v-if="mood === 'sleep'">
                <path d="M-15-3q5 5 10 0M5-3q5 5 10 0"/>
                <ellipse cy="8" rx="3" ry="2.5" fill="#43275a" stroke="none"/>
            </template>
            <template v-else-if="mood === 'joy'">
                <path d="M-15-1q5-7 10 0M5-1q5-7 10 0"/>
                <path d="M-6 5H6Q5 14 0 14T-6 5z" fill="#c23a66" stroke="none"/>
            </template>
            <template v-else-if="mood === 'calm'">
                <path d="M-15-2q5 4 10 0M5-2q5 4 10 0M-4 7q4 3 8 0"/>
            </template>
            <template v-else-if="mood === 'shock'">
                <circle cx="-10" cy="-3" r="5.5" fill="#fff" stroke-width="2"/>
                <circle cx="10" cy="-3" r="5.5" fill="#fff" stroke-width="2"/>
                <circle cx="-10" cy="-3" r="1.6" fill="#43275a" stroke="none"/>
                <circle cx="10" cy="-3" r="1.6" fill="#43275a" stroke="none"/>
                <ellipse cy="11" rx="4" ry="5" fill="#43275a" stroke="none"/>
            </template>
            <template v-else>
                <g fill="#43275a" stroke="none">
                    <ellipse cx="-10" cy="-2" rx="3.6" ry="5.2"/>
                    <ellipse cx="10" cy="-2" rx="3.6" ry="5.2"/>
                </g>
                <g fill="#fff" stroke="none">
                    <circle cx="-8.8" cy="-4" r="1.5"/>
                    <circle cx="11.2" cy="-4" r="1.5"/>
                </g>
                <path v-if="mood === 'sly'" d="M-16-10l9 3M16-10l-9 3M-5 8q7 4 10-3"/>
                <path v-else-if="mood === 'sing'" d="M-5 6H5Q4 14 0 14T-5 6z" fill="#c23a66" stroke="none"/>
                <path v-else d="M-5 7q5 5 10 0"/>
            </template>
            <g v-if="mood !== 'shock'" fill="#ff86b3" stroke="none" opacity=".75">
                <ellipse cx="-18" cy="5" rx="4" ry="2.6"/>
                <ellipse cx="18" cy="5" rx="4" ry="2.6"/>
            </g>
        </g>

        <!-- 頭飾 -->
        <g v-if="kind === 'star'" transform="translate(-14 -25) rotate(-22)">
            <path d="M0 0-12-7V7zM0 0 12-7V7z" fill="#ff86b3" stroke="#ff86b3" stroke-width="3"/>
            <circle r="4" fill="#e8548a"/>
        </g>
        <g v-else-if="kind === 'moon'" transform="translate(6 -32) rotate(12)">
            <ellipse rx="21" ry="7.5" fill="#3fae92"/>
            <ellipse cy="-4" rx="17" ry="8" fill="#86e3c8"/>
            <circle cy="-12" r="3" fill="#3fae92"/>
        </g>

        <!-- 身體前方的手 -->
        <template v-if="arms === 'mic'">
            <path d="M27 8Q28 18 16 17" :stroke="color.shade" stroke-width="8" fill="none"/>
            <path d="M17 20 10 12" stroke="#43275a" stroke-width="5"/>
            <circle cx="8" cy="10" r="5" fill="#8b7bb5"/>
        </template>
        <path v-else-if="arms === 'hold'" d="M-27 10Q-22 22-10 20M27 10Q22 22 10 20"
              :stroke="color.shade" stroke-width="8" fill="none"/>
    </g>
</template>

<script>
const colors = {
    star: {body: '#ffd75e', shade: '#f2ad35', shoes: '#e8548a'},
    moon: {body: '#d9cfff', shade: '#a793ea', shoes: '#3fae92'},
    shadow: {body: '#170f2c', shade: '#170f2c', shoes: '#170f2c'}
};

const arms_path = {
    down: 'M-25 10-35 22M25 10 35 22',
    up: 'M-27 2-41-16M27 2 41-16',
    out: 'M-27 6-44 6M27 6 44 6',
    wave: 'M-25 10-35 22M27 2 41-16',
    mic: 'M-25 8-40 2'
};

export default {
    props: {
        kind: {type: String, default: 'star'},
        mood: {type: String, default: 'smile'},
        arms: {type: String, default: 'down'},
        legs: {type: String, default: 'stand'}
    },
    computed: {
        color: function () {
            return colors[this.kind];
        },
        back_arms: function () {
            return arms_path[this.arms];
        }
    }
}
</script>
