<template>
    <StageHero>
        <div class="idol-hero">
            <div class="center">
                <template v-if="words">
                    <p class="bubble">{{ words }}</p>
                    <svg class="tail" viewBox="0 0 22 14" aria-hidden="true"><path d="M0 0H22L9 14z" fill="#fff5df"/></svg>
                </template>
                <div class="frame">
                    <Avatar :img_file_name="character.img_file_name" :img_name="character.tc_name" :lazy="false"/>
                </div>
                <h1>{{ name }} <slot name="tag"/></h1>
                <p class="sub">{{ sub }}</p>
            </div>
            <div class="left"><slot name="left"/></div>
            <div class="right"><slot name="right"/></div>
        </div>
    </StageHero>
</template>

<script>
import Avatar from "./Avatar";
import StageHero from "./StageHero";

export default {
    props: {
        character: {type: Object, required: true},
        name: {type: String, default: ''},
        sub: {type: String, default: ''},
        words: {type: String, default: ''}
    },
    components: {
        Avatar,
        StageHero
    }
}
</script>

<style lang="scss">
.idol-hero {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
    grid-template-areas: "center center" "left right";
    gap: 12px 20px;
    align-items: center;

    .center {
        grid-area: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .left {
        grid-area: left;
    }

    .right {
        grid-area: right;
    }

    .bubble {
        max-width: 280px;
        margin: 0;
        padding: 8px 18px;
        border-radius: 18px;
        background: #fff5df;
        color: #43275a;
        font-size: 16px;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    .tail {
        width: 22px;
        height: 14px;
    }

    .frame {
        box-sizing: border-box;
        width: 156px;
        min-height: 156px;
        margin-top: 4px;
        border: 5px solid #ffd75e;
        border-radius: 30px;
        overflow: hidden;
        background: #e9e0fb;
    }

    h1 {
        margin: 8px 0 0;
        font-size: 26px;
        line-height: 1.2;
    }

    .sub {
        margin: 2px 0 0;
        color: #e3daff;
        font-size: 15px;
        line-height: 1.4;
    }

    // 兩側的數值
    .label {
        color: #e3daff;
        font-size: 15px;
    }

    .big {
        color: #ffd75e;
        font-size: 30px;
        line-height: 1.15;

        em {
            display: block;
            min-height: 20px;
        }
    }

    // 舞台上固定是深色，不跟著亮色模式改變
    .is-up {
        color: #86e3c8;
    }

    .is-down {
        color: #ffb0c8;
    }

    .more {
        margin: 8px 0 0;
        color: #e3daff;
        font-size: 15px;
        line-height: 1.5;
    }

    .gauge-text {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 0 8px;
        font-size: 15px;
    }

    .gauge {
        height: 14px;
        margin-top: 6px;
        border-radius: 7px;
        background: #231b45;
        overflow: hidden;

        i {
            display: block;
            height: 100%;
            border-radius: 7px;
            background: #ff86b3;
            transition: width .5s ease;
        }
    }

    @media (min-width: 768px) {
        grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr);
        grid-template-areas: "left center right";
        min-height: 340px;

        .frame {
            width: 206px;
            min-height: 206px;
            border-width: 6px;
        }

        h1 {
            font-size: 30px;
        }

        .big {
            font-size: 44px;
        }

        .right {
            justify-self: end;
            width: 170px;
            max-width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .gauge i {
            transition: none;
        }
    }
}
</style>
