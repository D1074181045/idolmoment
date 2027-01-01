<template>
    <div style="flex: none;user-select: none;">
        <div v-if="!captcha_loaded" class="btn-loading captcha-loading captcha-size"></div>
        <img class="captcha-size" :src="captcha_src" v-on:click="captcha_reset" alt="驗證碼，點一下換一張" title="點一下換一張"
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
        height: 46px;
        border-radius: 12px;
        cursor: pointer;
    }

    .captcha-loading {
        box-sizing: border-box;
        border: 2px solid var(--line);
    }
</style>
