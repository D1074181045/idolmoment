<template>
    <FormCard title="註冊" light_switch v-on:keyup.enter.native="register_click">
        <div class="field">
            <label for="username">使用者名稱</label>
            <input id="username" class="input" placeholder=" " type="text" autocomplete="username" autofocus maxlength="15" :class="disabled_class(username_disabled)"
                   v-model="username" v-on:input="ban_register"/>
            <small>5 到 15 個字元</small>
        </div>
        <div class="field">
            <label for="password">密碼</label>
            <div class="field-row">
                <input id="password" class="input" placeholder=" " autocomplete="new-password" maxlength="32" :class="disabled_class(password_disabled)" :type="pw_toggle(password_show).type"
                       v-model="password" v-on:input="ban_register"/>
                <PasswordToggleButton v-on:pw_toggle_event="password_toggle_button"/>
            </div>
            <small>8 到 32 個字元</small>
        </div>
        <div class="field">
            <label for="password_confirmation">再輸入一次密碼</label>
            <input id="password_confirmation" class="input" placeholder=" " autocomplete="new-password" maxlength="32" :class="disabled_class(password_disabled)" :type="pw_toggle(password_show).type"
                       v-model="password_confirmation" v-on:input="ban_register"/>
        </div>
        <div class="field">
            <label for="captcha">驗證碼</label>
            <div class="field-row">
                <input id="captcha" class="input" placeholder=" " type="text" autocomplete="off" :class="disabled_class(captcha_disabled)" v-model="captcha" v-on:input="ban_register"/>
                <Captcha ref="captcha"/>
            </div>
        </div>
        <button id="register" type="button" class="button is-block" :class="{'btn-loading': registering}" :disabled="register_disabled"
                v-on:click="register_click" ref="register">註冊
        </button>
        <div class="form-links">
            <button type="button" class="button is-link" v-on:click="back">已經有帳號，返回登入</button>
        </div>
    </FormCard>
</template>

<script>
import FormCard from "~/components/FormCard";
import PasswordToggleButton from "~/components/PasswordToggleButton";
import Captcha from "~/components/Captcha";

import {mapGetters, mapState} from "vuex";

export default {
    data: function () {
        return {
            username: "",
            password: "",
            password_confirmation: "",
            captcha: "",
            password_show: false,
            username_disabled: true,
            password_disabled: true,
            register_disabled: true,
            captcha_disabled: true,
            registering: false
        }
    },
    components: {
        FormCard,
        PasswordToggleButton,
        Captcha
    },
    computed: {
        ...mapState([
            'api_prefix'
        ]),
        ...mapGetters([
            'between',
            'pw_toggle',
            'disabled_class'
        ])
    },
    methods: {
        password_toggle_button: function (e) {
            this.password_show = e.checked;
        },
        ban_register: function () {
            this.username_disabled = !this.between(this.username.length, 5, 15);
            this.password_disabled = this.password !== this.password_confirmation || !this.between(this.password.length, 8, 32);
            this.captcha_disabled = this.captcha.length <= 0;
            this.register_disabled = this.username_disabled || this.password_disabled || this.captcha_disabled;
        },
        back: function () {
            this.$router.push({name: 'login'});
        },
        captcha_reset: function () {
            this.captcha = "";
            this.captcha_src = `/captcha?t=${Date.now()}`;
        },
        register_click: function () {
            if (this.register_disabled)
                return

            this.registering = this.register_disabled = true;
            const url = `${this.api_prefix}/register`;
            this.$refs.register.focus();

            axios.post(url, {
                username: this.username,
                password: this.password,
                password_confirmation: this.password_confirmation,
                captcha: this.captcha
            }).then((res) => {
                if (res.status) {
                    this.$router.push({name: 'login'});
                }
            }).catch(() => {
                this.username = this.password = this.password_confirmation = "";
                this.registering = false;
                this.captcha = "";
                this.$refs.captcha.captcha_reset();
                this.ban_register();
            });
        },
    }
}
</script>
