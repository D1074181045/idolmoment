<template>
    <g>
        <circle cx="268" cy="44" r="22" fill="#fff1b8"/>
        <circle cx="277" cy="38" r="19" fill="#1d2150"/>
        <path d="M58 92Q58 82 68 82 78 82 78 92V166H58zM248 118Q248 110 256 110 264 110 264 118V166H248z" fill="#a8643f"/>
        <path d="M70 132H256V156H70z" fill="#c98772"/>
        <path d="M78 112Q78 106 86 106H136Q144 106 144 114V134H78z" fill="#fff5df"/>
        <g transform="translate(122 108) rotate(-12)">
            <g class="sc-breathe"><mascot mood="sleep" legs="none"/></g>
        </g>
        <g class="sc-breathe" style="transform-origin: 50% 100%;">
            <path d="M104 126Q130 108 170 116T252 126V152H100z" fill="#8a63d2"/>
            <path d="M104 126Q130 108 170 116T252 126V134Q210 122 170 124T102 136z" fill="#b9a5f0"/>
        </g>
        <g fill="#fff5df" font-weight="bold">
            <g transform="translate(168 82)"><text class="sc-rise" font-size="18">z</text></g>
            <g transform="translate(186 66)"><text class="sc-rise" style="animation-delay: .5s;" font-size="24">z</text></g>
            <g transform="translate(206 46)"><text class="sc-rise" style="animation-delay: 1s;" font-size="31">Z</text></g>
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
