<template>
    <div style="user-select: none;">
        <div v-if="!captcha_loaded" class="btn-loading captcha-loading"></div>
        <img style="border-radius: 0.25rem;height: 100%;" :src="captcha_src" v-on:click="captcha_reset"
             v-on:load="captcha_loaded = true" :style="captcha_style()"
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
    mounted: function(){
        this.$on('reset', this.captcha_reset);
    },
    methods: {
        captcha_style: function () {
            return {
                'display' : this.captcha_loaded ? 'block' : 'none'
            };
        },
        captcha_reset: function () {
            this.captcha_loaded = false;
            this.captcha_src = `/captcha?t=${Date.now()}`;
        },
    }
}
</script>

<style scoped>
    .captcha-loading {
        height: 100%;
        width: 130px;
        border: 1px #000000 solid;
        border-radius: 0.25rem;
    }
</style>
