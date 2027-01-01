<template>
    <div class="form-card">
        <div class="form-card-head">
            <h1>{{ title }}</h1>
            <LightSwitch v-if="light_switch"/>
        </div>
        <slot/>
        <p v-if="error.status" class="form-card-message" :class="{'is-success': success}" role="alert">{{ error.message }}</p>
    </div>
</template>

<script>
import {mapState} from "vuex";
import LightSwitch from "./LightSwitch";

export default {
    props: {
        title: {type: String, required: true},
        success: {type: Boolean, default: false},
        light_switch: {type: Boolean, default: false}
    },
    components: {
        LightSwitch
    },
    computed: mapState([
        'error'
    ])
}
</script>

<style lang="scss">
.form-card {
    box-sizing: border-box;
    width: 100%;
    max-width: 420px;
    margin: 0 auto;
    padding: 22px 22px 24px;
    border-radius: 26px;
    background: var(--card);
    color: var(--text);
}

.form-card-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    min-height: 44px;
    margin-bottom: 12px;

    h1 {
        margin: 0;
        font-size: 24px;
    }
}

.form-links {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    gap: 0 16px;
    margin: 10px 0 -8px;
}

.check {
    display: flex;
    align-items: center;
    gap: 8px;
    min-height: 44px;
    margin: -6px 0 8px;
    cursor: pointer;

    input {
        width: 20px;
        height: 20px;
        accent-color: #e8548a;
    }
}

.form-card-message {
    margin: 16px 0 0;
    padding: 10px 16px;
    border-radius: 14px;
    background: #ffb0c8;
    color: var(--ink);
    text-align: center;
    white-space: pre-line;

    &.is-success {
        background: #86e3c8;
    }
}
</style>
