<template>
    <FormCard title="忘記密碼" light_switch :success="alert_status" v-on:keyup.enter.native="send_reset_password">
        <div class="field">
            <label for="email">註冊時驗證過的電子郵件</label>
            <input id="email" class="input" placeholder=" " type="text" inputmode="email" autocomplete="email" autofocus :class="disabled_class(illegal)"
                   v-model="email" v-on:input="check_email"/>
        </div>
        <button type="button" class="button is-block" :class="{'btn-loading': sending}" :disabled="send_disable"
                v-on:click="send_reset_password">{{ send_btn_name }}
        </button>
        <div class="form-links">
            <button type="button" class="button is-link" v-on:click="back">返回登入</button>
        </div>
    </FormCard>
</template>

<script>
import FormCard from "~/components/FormCard";
import {email_re} from "~/regex";

import {mapGetters, mapMutations, mapState} from "vuex";

export default {
    data: function () {
        return {
            email: "",
            send_btn_name: '發送密碼重設',
            illegal: true,
            send_disable: true,
            check: false,
            sending: false,
            alert_status: false
        }
    },
    components: {
        FormCard
    },
    computed: {
        ...mapState([
            'api_prefix'
        ]),
        ...mapGetters([
            'disabled_class'
        ])
    },
    methods: {
        ...mapMutations([
            'show_error'
        ]),
        check_email:function() {
            this.illegal = !email_re.test(this.email) || this.email.length > 255;

            if (!this.check)
                this.send_disable = this.illegal;
        },
        back: function () {
            this.$router.push({name: 'login'});
        },
        cd: function (second) {
            let _second = second;
            this.sending = false;

            this.send_btn_name = '再次發送密碼重設還需 ' + (_second--).toString() + ' 秒';
            let _cd = setInterval(() => {
                if (_second > 0) {
                    this.send_btn_name = '再次發送密碼重設還需 ' + (_second--).toString() + ' 秒';
                } else {
                    this.send_btn_name = '再次發送密碼重設';
                    this.send_disable = this.check = false;
                    this.check_email();
                    clearInterval(_cd);
                }
            }, 1000)
        },
        send_reset_password: function () {
            if (this.send_disable)
                return

            let url = `${this.api_prefix}/password/email`;
            this.send_disable = this.sending = this.check = true;

            axios.post(url, {
                email: this.email
            }).then((res) => {
                this.alert_status = true;
                this.show_error(res.message);
                this.cd(30);
            }).catch(() => {
                this.alert_status = this.send_disable = this.sending = false;
            })
        }
    }
}
</script>
