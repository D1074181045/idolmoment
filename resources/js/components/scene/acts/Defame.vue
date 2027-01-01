<template>
    <g>
        <g transform="translate(58 126)">
            <g class="sc-bob"><mascot :kind="received ? 'shadow' : 'star'" arms="out" mood="sly"/></g>
            <g transform="translate(46 2)">
                <path d="M-6-6 20-20V24L-6 10z" fill="#e8548a" stroke="#e8548a" stroke-width="4" stroke-linejoin="round"/>
                <path d="M-14-5H-6V9H-14z" fill="#fff5df"/>
            </g>
        </g>
        <g transform="translate(214 94)">
            <g class="sc-headline">
                <g transform="rotate(7)">
                    <path d="M-54-66H54V66H-54z" fill="#fff5df"/>
                    <path d="M-46-58H46V-30H-46z" fill="#43275a"/>
                    <text y="-37" text-anchor="middle" font-size="20" font-weight="bold" fill="#fff5df">號外！</text>
                    <path d="M-46-22H16V36H-46z" fill="#d8c7b4"/>
                    <g transform="translate(-15 6) scale(.58)">
                        <mascot :kind="received ? 'star' : 'moon'" mood="shock"/>
                    </g>
                    <path d="M24-18H46M24-8H46M24 2H46M24 12H40M-46 46H46M-46 56H20" stroke="#bda995" stroke-width="4"/>
                </g>
            </g>
        </g>
        <g fill="#170f2c">
            <g transform="translate(252 56)">
                <path class="sc-pop" style="animation-delay: 1s;" d="M0-15C9-17 10-7 17-6 24 2 13 6 12 12 6 20 0 12-7 14-16 14-12 4-17 0-18-9-8-8 0-15z"/>
            </g>
            <g transform="translate(176 136) rotate(70) scale(1.2)">
                <path class="sc-pop" style="animation-delay: 1.25s;" d="M0-15C9-17 10-7 17-6 24 2 13 6 12 12 6 20 0 12-7 14-16 14-12 4-17 0-18-9-8-8 0-15z"/>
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
    },
    props: {
        // 被攻擊的是自己時，攻擊者只會以黑影出現
        received: {type: Boolean, default: false}
    }
}
</script>
