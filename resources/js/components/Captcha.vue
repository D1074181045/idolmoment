<template>
    <div style="user-select: none;">
        <div v-if="!captcha_loaded" class="btn-loading captcha-loading captcha-size"></div>
        <img class="captcha-size" style="border-radius: 0.25rem;cursor: pointer;" :src="captcha_src" v-on:click="captcha_reset"
             v-on:load="captcha_loaded_event" v-show="captcha_loaded"
        />
    </div>
</template>

<script>
export default {
    name: "Captcha",
    data: function () {
        return {
            captcha_src: `/captcha?t=${Date.now()}`,
            captcha_loaded: false
        }
    },
    methods: {
        captcha_loaded_event: function () {
            this.captcha_loaded = true;
        },
        captcha_reset: function () {
            this.captcha_loaded = false;
            this.captcha_src = `/captcha?t=${Date.now()}`;
        },
    }
}
</script>

<style>
    .captcha-size {
        width: 130px;
        height: 39px;
    }

    .captcha-loading {
        border: 1px #000000 solid;
        border-radius: 0.25rem;
    }
</style>
