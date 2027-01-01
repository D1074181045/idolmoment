<template>
    <g>
        <g transform="translate(66 122)">
            <g class="sc-bob"><mascot :kind="received ? 'shadow' : 'star'" arms="wave" mood="sly"/></g>
        </g>
        <g transform="translate(252 122)">
            <g class="sc-hit" style="animation-delay: 1.1s;">
                <mascot :kind="received ? 'star' : 'moon'" arms="up" mood="shock"/>
            </g>
        </g>
        <g transform="translate(188 92)">
            <g class="sc-throw">
                <path d="M12-26 30-10 14 4-2-14z" fill="#cfd8e6"/>
                <path d="M21-18 30-10 14 4 5-6z" fill="#96a5bd"/>
                <path d="M-24-14H20V16H-24z" fill="#fff5df" stroke="#fff5df" stroke-width="5" stroke-linejoin="round"/>
                <path d="M-24-14-2 5 20-14" stroke="#d9b98c" stroke-width="3" fill="none" stroke-linejoin="round"/>
                <circle cx="-2" cy="5" r="6" fill="#e5484d"/>
            </g>
        </g>
        <g transform="translate(212 78)">
            <path class="sc-pop" style="animation-delay: 1.1s;" fill="#ffd75e"
                  d="M0-24 6-9 21-14 12 0 24 9 8 10 4 24-4 11-19 17-11 4-24-5-9-8z"/>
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
