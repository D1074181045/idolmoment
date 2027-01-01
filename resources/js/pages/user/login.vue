<template>
    <FormCard title="登入" light_switch v-on:keyup.enter.native="login_click">
        <div class="field">
            <label for="username">使用者名稱</label>
            <input id="username" class="input" placeholder=" " type="text" autocomplete="username" autofocus maxlength="15" :class="disabled_class(username_disabled)"
                   v-model="username" v-on:input="ban_login"/>
        </div>
        <div class="field">
            <label for="password">密碼</label>
            <div class="field-row">
                <input id="password" class="input" placeholder=" " autocomplete="current-password" maxlength="32" :class="disabled_class(password_disabled)" :type="pw_toggle(password_show).type"
                       v-model="password" v-on:input="ban_login"/>
                <PasswordToggleButton v-on:pw_toggle_event="password_toggle_button"/>
            </div>
        </div>
        <div class="field">
            <label for="captcha">驗證碼</label>
            <div class="field-row">
                <input id="captcha" class="input" placeholder=" " type="text" autocomplete="off" :class="disabled_class(captcha_disabled)" v-model="captcha" v-on:input="ban_login"/>
                <Captcha ref="captcha"/>
            </div>
        </div>
        <label class="check"><input type="checkbox" v-model="autologin"/> 自動登入</label>
        <button type="button" class="button is-block" :class="{'btn-loading': logging}" :disabled="login_disabled"
                v-on:click="login_click" ref="login">登入
        </button>
        <div class="form-links">
            <button type="button" class="button is-link" v-on:click="to_register">還沒有帳號，前往註冊</button>
            <button type="button" class="button is-link" v-on:click="to_forgot_pwd">忘記密碼</button>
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
            captcha: "",
            autologin: false,
            password_show: false,
            username_disabled: true,
            password_disabled: true,
            captcha_disabled: true,
            login_disabled: true,
            captcha_loaded: false,
            logging: false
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
            'pw_toggle',
            'disabled_class'
        ])
    },
    methods: {
        password_toggle_button: function (e) {
            this.password_show = e.checked;
        },
        ban_login: function () {
            this.username_disabled = this.username.length <= 0;
            this.password_disabled = this.password.length <= 0;
            this.captcha_disabled = this.captcha.length <= 0;
            this.login_disabled = this.username_disabled || this.password_disabled || this.captcha_disabled;
        },
        to_register: function () {
            this.$router.push({name: 'register'});
        },
        to_forgot_pwd: function () {
            this.$router.push({name: 'forgot.password'});
        },
        login_click: function () {
            if (this.login_disabled)
                return

            this.logging = this.login_disabled = true;
            const url = `${this.api_prefix}/login`;
            this.$refs.login.focus();

            axios.post(url, {
                username: this.username,
                password: this.password,
                autologin: this.autologin,
                captcha: this.captcha
            }).then((res) => {
                if (res.status) {
                    localStorage.token = res.token;
                    document.location.href = "/";
                }
            }).catch(() => {
                this.password = "";
                this.autologin = this.logging = false;
                this.captcha = "";
                this.$refs.captcha.captcha_reset();
                this.ban_login();
            });
        }
    }
}
</script>
