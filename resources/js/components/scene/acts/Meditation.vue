<template>
    <g>
        <g transform="translate(160 104)" fill="none" stroke="#86e3c8" stroke-width="3">
            <circle class="sc-ring" r="62"/>
            <circle class="sc-ring" style="animation-delay: .7s;" r="62"/>
            <circle class="sc-ring" style="animation-delay: 1.4s;" r="62"/>
        </g>
        <ellipse cx="160" cy="172" rx="46" ry="7" fill="#151a44" opacity=".6"/>
        <g class="sc-float">
            <g transform="translate(160 104)"><mascot mood="calm" arms="hold" legs="sit"/></g>
            <path d="M112 152a14 14 0 0 1 14-14 22 18 0 0 1 36-3 20 16 0 0 1 34 5 12 12 0 0 1 10 12z" fill="#fff5df"/>
        </g>
        <g transform="translate(160 104)">
            <g class="sc-orbit">
                <circle r="76" fill="none"/>
                <shape type="petal" :x="76" :s="1.1" fill="#86e3c8"/>
                <shape type="petal" :x="-38" :y="66" :s="1.1" fill="#ff86b3"/>
                <shape type="petal" :x="-38" :y="-66" :s="1.1" fill="#ffd75e"/>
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
    }
}
</script>
