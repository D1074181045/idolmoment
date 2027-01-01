<template>
    <FormCard title="重設密碼" light_switch v-on:keyup.enter.native="reset_password">
        <div class="field">
            <label for="email">電子郵件</label>
            <input id="email" class="input" placeholder=" " type="text" disabled :value="email"/>
        </div>
        <div class="field">
            <label for="password">新密碼</label>
            <div class="field-row">
                <input id="password" class="input" placeholder=" " autocomplete="new-password" maxlength="32" :class="disabled_class(password_disabled)" :type="pw_toggle(password_show).type"
                       v-model="password" v-on:input="ban"/>
                <PasswordToggleButton v-on:pw_toggle_event="password_toggle_button"/>
            </div>
            <small>8 到 32 個字元</small>
        </div>
        <div class="field">
            <label for="password_confirmation">再輸入一次新密碼</label>
            <input id="password_confirmation" class="input" placeholder=" " autocomplete="new-password" maxlength="32" :class="disabled_class(password_disabled)" :type="pw_toggle(password_show).type"
                       v-model="password_confirmation" v-on:input="ban"/>
        </div>
        <button type="button" class="button is-block" :class="{'btn-loading': sending}" :disabled="send_reset_pwd_disabled"
                v-on:click="reset_password">重設密碼
        </button>
        <div class="form-links">
            <button type="button" class="button is-link" v-on:click="back">返回登入</button>
        </div>
    </FormCard>
</template>

<script>
import FormCard from "~/components/FormCard";
import PasswordToggleButton from "~/components/PasswordToggleButton";

import {mapGetters, mapState} from "vuex";

export default {
    data: function () {
        return {
            token: null,
            email: "",
            password: "",
            password_confirmation: "",
            password_show: false,
            password_disabled: true,
            send_reset_pwd_disabled: true,
            sending: false
        }
    },
    components: {
        FormCard,
        PasswordToggleButton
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
    mounted() {
        let route = this.$route;
        console.log('route：', route);
        this.email = route.query.email;
        this.token = route.params.token;
    },
    methods: {
        back: function () {
            this.$router.push({name: 'login'});
        },
        password_toggle_button: function (e) {
            this.password_show = e.checked;
        },
        ban: function () {
            this.password_disabled = this.password !== this.password_confirmation || !this.between(this.password.length, 8, 32);
            this.send_reset_pwd_disabled = this.password_disabled;
        },
        reset_password: function () {
            if (this.send_reset_pwd_disabled)
                return

            let url = `${this.api_prefix}/password/reset`;
            this.send_reset_pwd_disabled = this.sending = true;

            axios.post(url, {
                token : this.token,
                email: this.email,
                password: this.password,
                password_confirmation: this.password_confirmation
            }).then(() => {
                this.$router.push({name: 'login'});
            }).catch(() => {
                this.send_reset_pwd_disabled = false;
            }).finally(() => {
                this.sending = false;
            })
        }
    }
}
</script>
