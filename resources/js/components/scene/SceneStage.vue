<template>
    <transition name="scene-fade">
        <div v-if="scene" :key="playing.id" class="scene-stage" role="status" title="點一下略過" v-on:click="finish">
            <svg viewBox="0 0 320 200" aria-hidden="true" :class="{'is-closing': scene.closing}">
                <backdrop :type="scene.backdrop"/>
                <component :is="scene.act" v-bind="scene.props"/>
                <g fill="#c2376b">
                    <path class="sc-curtain-left" d="M0-4H164V190q-14 12-28 0-13 12-27 0-14 12-28 0-13 12-27 0-14 12-27 0-14 12-27 0z"/>
                    <path class="sc-curtain-right" d="M320-4H156V190q14 12 28 0 13 12 27 0 14 12 28 0 13 12 27 0 14 12 27 0 14 12 27 0z"/>
                </g>
                <path d="M0 0H320V12q-20 14-40 0-20 14-40 0-20 14-40 0-20 14-40 0-20 14-40 0-20 14-40 0-20 14-40 0-20 14-40 0z"
                      fill="#e8548a"/>
            </svg>
            <div class="scene-caption">
                <strong>{{ scene.title }}</strong>
                <span>{{ scene.text }}</span>
                <ul v-if="playing.changes.length">
                    <li v-for="change in playing.changes" :key="change.name" :class="change.diff > 0 ? 'is-up' : 'is-down'">
                        {{ change.name }} {{ change.diff > 0 ? '+' : '−' }}{{ NumberFormat(Math.abs(change.diff)) }}
                    </li>
                </ul>
            </div>
        </div>
    </transition>
</template>

<script>
import {mapGetters, mapState} from "vuex";
import {scenes} from "~/scenes";
import Backdrop from "./Backdrop";

const duration = 3200;

export default {
    components: {
        Backdrop
    },
    computed: {
        ...mapState({
            playing: state => state.scene_queue[0]
        }),
        ...mapGetters([
            'NumberFormat'
        ]),
        scene: function () {
            return this.playing ? scenes[this.playing.name] : null;
        }
    },
    watch: {
        playing: function (playing) {
            clearTimeout(this._timer);
            if (playing) this._timer = setTimeout(this.finish, duration);
        }
    },
    methods: {
        finish: function () {
            this.$store.commit('finish_scene');
        }
    }
}
</script>

<style lang="scss">
.scene-stage {
    position: fixed;
    top: 50%;
    left: 50%;
    z-index: 1050;
    width: 400px;
    max-width: calc(100vw - 32px);
    transform: translate(-50%, -50%);
    border-radius: 14px;
    overflow: hidden;
    background: #231b45;
    color: #fff5df;
    box-shadow: 0 18px 50px rgba(20, 12, 45, .45);
    cursor: pointer;
    user-select: none;

    svg {
        display: block;
        width: 100%;
        overflow: hidden;
    }
}

.scene-caption {
    padding: 12px 16px 14px;
    text-align: center;
    font-size: 14px;
    line-height: 1.5;

    strong {
        display: block;
        font-size: 18px;
        color: #ffd75e;
    }

    ul {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        margin: 8px -3px -3px;
        padding: 0;
        list-style: none;
    }

    li {
        margin: 3px;
        padding: 1px 10px;
        border-radius: 20px;
        font-size: 13px;
        color: #231b45;
        font-variant-numeric: tabular-nums;

        &.is-up {
            background: #86e3c8;
        }

        &.is-down {
            background: #ffb0c8;
        }
    }
}

.scene-fade-enter-active, .scene-fade-leave-active {
    transition: opacity .2s ease, transform .2s ease;
}

.scene-fade-enter, .scene-fade-leave-to {
    opacity: 0;
    transform: translate(-50%, -46%);
}

/*
 * 場景共用動作
 *
 * 元素的原始狀態就是看得清楚的定格畫面，動畫只描述過程，
 * 因此使用者偏好減少動態時，直接關閉動畫仍是完整的插圖。
 */
.scene-stage [class*="sc-"] {
    transform-box: fill-box;
    transform-origin: center;
    animation-duration: 1s;
    animation-timing-function: ease-in-out;
    animation-fill-mode: both;
}

@mixin sc($name, $duration, $repeat: 1, $easing: ease-in-out) {
    .scene-stage .sc-#{$name} {
        animation-name: sc-#{$name};
        animation-duration: $duration;
        animation-timing-function: $easing;
        animation-iteration-count: $repeat;
        @content;
    }
}

$overshoot: cubic-bezier(.3, 1.6, .5, 1);

// 布幕
.scene-stage .sc-curtain-left { transform: translateX(-150px); }
.scene-stage .sc-curtain-right { transform: translateX(150px); }
@include sc(curtain-left, .8s);
@include sc(curtain-right, .8s);
@keyframes sc-curtain-left { from { transform: translateX(0); } }
@keyframes sc-curtain-right { from { transform: translateX(0); } }

.scene-stage .is-closing {
    .sc-curtain-left { animation: sc-curtain-left .8s ease-in-out both, sc-close .8s ease-in 2.3s forwards; }
    .sc-curtain-right { animation: sc-curtain-right .8s ease-in-out both, sc-close .8s ease-in 2.3s forwards; }
}
@keyframes sc-close { to { transform: translateX(0); } }

// 持續動作
@include sc(bob, .5s, infinite) { animation-direction: alternate; }
@keyframes sc-bob { from { transform: translateY(2px); } to { transform: translateY(-5px); } }

@include sc(hop, .7s, infinite);
@keyframes sc-hop { 0%, 60%, 100% { transform: translateY(0); } 30% { transform: translateY(-14px); } }

@include sc(float, 1.6s, infinite) { animation-direction: alternate; }
@keyframes sc-float { from { transform: translateY(3px); } to { transform: translateY(-9px); } }

@include sc(breathe, 1.3s, infinite) { animation-direction: alternate; }
@keyframes sc-breathe { to { transform: scale(1.03, 1.05); } }

@include sc(sway, .6s, infinite) { animation-direction: alternate; }
@keyframes sc-sway { from { transform: rotate(-9deg); } to { transform: rotate(9deg); } }

@include sc(drift, 4s, infinite) { animation-direction: alternate; }
@keyframes sc-drift { from { transform: translateX(-10px); } to { transform: translateX(10px); } }

@include sc(blink, .7s, infinite) { animation-direction: alternate; }
@keyframes sc-blink { to { opacity: .3; } }

@include sc(flicker, .35s, infinite) { animation-direction: alternate; transform-origin: 50% 100%; }
@keyframes sc-flicker { from { transform: scale(1, .85); } to { transform: scale(.92, 1.2); } }

@include sc(flash, 3.2s, 1, linear);
@keyframes sc-flash { 0%, 30%, 36%, 42% { opacity: 0; } 33%, 39%, 60% { opacity: 1; } 100% { opacity: .5; } }

@include sc(orbit, 9s, infinite, linear);
@keyframes sc-orbit { to { transform: rotate(360deg); } }

@include sc(ring, 2.1s, infinite, ease-out);
@keyframes sc-ring { from { transform: scale(.45); opacity: 1; } to { transform: scale(1.25); opacity: 0; } }

@include sc(rise, 1.6s, infinite, ease-out);
@keyframes sc-rise { from { transform: translateY(14px) scale(.5); opacity: 0; } 25% { opacity: 1; } to { transform: translateY(-46px); opacity: 0; } }

@include sc(rain, 1.5s, infinite, linear);
@keyframes sc-rain { from { transform: translateY(-110px); opacity: 1; } 80% { opacity: 1; } to { transform: translateY(70px); opacity: 0; } }

@include sc(drip, .6s, infinite, ease-in);
@keyframes sc-drip { from { transform: translateY(-16px); opacity: 1; } to { transform: translateY(24px); opacity: .2; } }

@include sc(send, 1.2s, infinite, ease-in);
@keyframes sc-send { from { transform: translateX(-34px) scale(.6); opacity: 0; } 30% { opacity: 1; } to { transform: translateX(60px); opacity: 0; } }

// 單次動作
@include sc(pop, .45s, 1, $overshoot);
@keyframes sc-pop { from { transform: scale(0); } }

@include sc(grow, .8s, 1, $overshoot) { transform-origin: 50% 100%; }
@keyframes sc-grow { from { transform: scale(0); } }

@include sc(pour, .5s) { transform: rotate(18deg); }
@keyframes sc-pour { from { transform: rotate(0); } }

@include sc(throw, .8s, 1, ease-in) { animation-delay: .4s; }
@keyframes sc-throw { from { transform: translate(-92px, 10px) rotate(-300deg) scale(.5); } 50% { transform: translate(-46px, -48px) rotate(-150deg) scale(.9); } }

@include sc(hit, .5s);
@keyframes sc-hit { 20%, 60% { transform: translateX(9px) rotate(6deg); } 40%, 80% { transform: translateX(-5px) rotate(-4deg); } }

@include sc(headline, .8s, 1, ease-out) { animation-delay: .35s; }
@keyframes sc-headline { from { transform: rotate(-720deg) scale(0); } }

@include sc(slide-right, .8s, 1, ease-out) { animation-delay: .4s; }
@keyframes sc-slide-right { from { transform: translateX(-54px); } }

@include sc(join-left, .55s, 1, $overshoot) { animation-delay: .5s; }
@include sc(join-right, .55s, 1, $overshoot) { animation-delay: .5s; }
@keyframes sc-join-left { from { transform: translateX(-46px) rotate(-18deg); } }
@keyframes sc-join-right { from { transform: translateX(46px) rotate(18deg); } }

@include sc(meet-left, .8s, 1, $overshoot) { animation-delay: .2s; }
@include sc(meet-right, .8s, 1, $overshoot) { animation-delay: .2s; }
@keyframes sc-meet-left { from { transform: translateX(-70px); } }
@keyframes sc-meet-right { from { transform: translateX(70px); } }

@include sc(bow, 1.4s) { animation-delay: .8s; transform-origin: 50% 100%; }
@keyframes sc-bow { 35%, 65% { transform: scaleY(.84) translateY(3px); } }

@include sc(beam, .6s, 1, ease-out) { animation-delay: .3s; }
@keyframes sc-beam { from { transform: scaleX(0); } }

@include sc(reborn, 1.1s, 1, ease-out) { animation-delay: .4s; }
@keyframes sc-reborn { from { transform: translateY(-150px) scale(.1) rotate(-540deg); } 75% { transform: translateY(6px) scale(1.1); } }

// 黑影退去，露出真面目（原始狀態就是已揭曉）
.scene-stage .sc-unmask { opacity: 0; }
@include sc(unmask, 1.3s, 1, ease-in);
@keyframes sc-unmask { from, 85% { opacity: 1; } }

// 閃光燈
@include sc(camera, 1.35s, infinite, ease-out);
@keyframes sc-camera { 0% { transform: scale(0); opacity: 1; } 15% { transform: scale(1.6); opacity: 1; } 40%, 100% { transform: scale(.4); opacity: 0; } }

@include sc(burst, .7s, 1, ease-out);
@keyframes sc-burst { from { transform: scale(0) rotate(-60deg); } }

@include sc(emerge, .7s, 1, $overshoot);
@keyframes sc-emerge { from { transform: translateY(76px) scale(.6); } }

@include sc(lid, .5s, 1, ease-out);
@keyframes sc-lid { from { transform: translate(-66px, -30px) rotate(-64deg); } }

@include sc(confetti, 1.6s, infinite, ease-in);
@keyframes sc-confetti { from { transform: translateY(-50px) rotate(0); opacity: 0; } 20% { opacity: 1; } to { transform: translateY(90px) rotate(540deg); opacity: 0; } }

.scene-stage .sc-draw { stroke-dasharray: 1; }
@include sc(draw, 1.1s) { animation-delay: .5s; }
@keyframes sc-draw { from { stroke-dashoffset: 1; } to { stroke-dashoffset: 0; } }

@include sc(pen, 1.5s) { animation-delay: .5s; }
@keyframes sc-pen { from { transform: translate(-88px, -12px); } 20% { transform: translate(-62px, -36px); } 35% { transform: translate(-70px, -20px); } 50% { transform: translate(-40px, -26px); } 70% { transform: translate(2px, -38px); } 76% { transform: translate(-84px, 6px); } }

@media (prefers-reduced-motion: reduce) {
    .scene-stage [class*="sc-"] {
        animation: none !important;
    }
}
</style>
