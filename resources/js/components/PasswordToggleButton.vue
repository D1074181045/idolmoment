<template>
    <button type="button" class="icon-button" :title="title" :aria-label="title" :aria-pressed="String(show)"
            v-on:click="password_toggle">
        <LineIcon :name="show ? 'eye' : 'eye-off'"/>
    </button>
</template>

<script>
import LineIcon from "./LineIcon";

export default {
    data: function () {
        return {
            'show': false
        }
    },
    components: {
        LineIcon
    },
    computed: {
        title: function () {
            return this.show ? '隱藏密碼' : '顯示密碼';
        }
    },
    methods: {
        password_toggle: function () {
            this.show = !this.show;

            this.$emit('pw_toggle_event', {
                'checked': this.show
            });
        },
    }
}
</script>
