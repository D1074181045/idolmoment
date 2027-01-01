<template>
    <section class="stage-hero">
        <svg class="beams" viewBox="0 0 780 440" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
            <path d="M300-10 190 440H590L480-10z" fill="#fff5df" opacity=".13"/>
            <path d="M90-10 300 440H560L190-10z" fill="#ff86b3" opacity=".13"/>
            <path d="M690-10 220 440H480L590-10z" fill="#86e3c8" opacity=".11"/>
        </svg>
        <svg class="floor" viewBox="0 0 780 120" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 24Q390-20 780 24V120H0z" fill="#5a3f95"/>
            <path d="M0 64Q390 28 780 64V120H0z" fill="#412c75"/>
        </svg>
        <svg v-for="side in ['is-left', 'is-right']" :key="side" class="curtain" :class="side"
             viewBox="0 0 78 400" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 0H70Q78 190 34 350 20 388 0 400z" fill="#c2376b"/>
            <path d="M0 0H42Q50 190 18 350 10 384 0 394z" fill="#e8548a"/>
            <path d="M0 0H18Q24 190 6 350L0 372z" fill="#c2376b"/>
        </svg>
        <div class="stage-body">
            <slot/>
        </div>
    </section>
</template>

<style scoped lang="scss">
// 舞台在亮色模式下也維持開燈的樣子
.stage-hero {
    position: relative;
    overflow: hidden;
    background: #3a2670;
    color: #fff5df;
}

.beams, .floor, .curtain {
    position: absolute;
    left: 0;
    width: 100%;
}

.beams {
    top: 0;
    height: 100%;
}

.floor {
    bottom: 0;
    height: 120px;
}

.curtain {
    top: 0;
    width: 30px;
    height: 100%;

    &.is-right {
        right: 0;
        left: auto;
        transform: scaleX(-1);
    }

    @media (min-width: 768px) {
        width: 62px;
    }
}

.stage-body {
    position: relative;
    box-sizing: border-box;
    max-width: 1040px;
    margin: 0 auto;
    padding: 18px 30px;

    @media (min-width: 768px) {
        padding: 24px 76px;
    }
}
</style>
