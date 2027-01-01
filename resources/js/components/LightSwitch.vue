<template>
    <button type="button" class="icon-button light-switch" :title="title" :aria-label="title" v-on:click="toggle">
        <LineIcon :name="dark_theme ? 'sun' : 'moon'"/>
    </button>
</template>

<script>
import LineIcon from "./LineIcon";

export default {
    data: function () {
        return {
            // 沒有選擇過時預設為深色
            dark_theme: localStorage.dark_theme !== "false"
        }
    },
    components: {
        LineIcon
    },
    computed: {
        title: function () {
            return this.dark_theme ? '切換為亮色' : '切換為深色';
        }
    },
    mounted: function () {
        this.apply();
    },
    methods: {
        toggle: function () {
            this.dark_theme = !this.dark_theme;
            localStorage.dark_theme = this.dark_theme;
            this.apply();
        },
        apply: function () {
            document.body.classList.toggle('dark', this.dark_theme);
        }
    }
}
</script>
