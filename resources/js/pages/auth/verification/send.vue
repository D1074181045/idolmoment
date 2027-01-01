<template>
    <div class="page-body">
        <FormCard title="郵件驗證" v-on:keyup.enter.native="send">
            <div class="field">
                <label for="email">郵件地址</label>
                <input id="email" class="input" placeholder=" " v-if="!$store.state.email_verify" type="text" inputmode="email" autocomplete="email" autofocus
                       :class="disabled_class(illegal)" v-model="email" v-on:input="check_email"/>
                <input v-else id="email" class="input" type="text" :value="email" disabled/>
                <small>驗證後才能使用「忘記密碼」</small>
            </div>
            <button v-if="!$store.state.email_verify" type="button" class="button is-block" :class="{'btn-loading': sending}"
                    :disabled="send_disable" v-on:click="send">{{ send_btn_name }}
            </button>
            <button v-else type="button" class="button is-block" disabled>已驗證</button>
        </FormCard>
    </div>
</template>

<script>
import FormCard from "~/components/FormCard";
import {mapGetters, mapState} from "vuex";
import {email_re} from "~/regex";

export default {
    data() {
        return {
            email: this.$store.state.email,
            send_btn_name: '發送',
            illegal: true,
            send_disable: true,
            check: false,
            sending: false
        }
    },
    components: {
        FormCard
    },
    computed: {
        ...mapState([
            'api_prefix',
        ]),
        ...mapGetters([
            'disabled_class'
        ])
    },
    mounted: function () {
        this.check_email();
    },
    methods: {
        check_email: function () {
            this.illegal = !email_re.test(this.email) || this.email.length > 255;

            if (!this.check)
                this.send_disable = this.illegal;
        },
        cd: function (second) {
            let _second = second;
            this.sending = false;

            this.send_btn_name = '再次發送還需 ' + (_second--).toString() + ' 秒';
            let _cd = setInterval(() => {
                if (_second > 0) {
                    this.send_btn_name = '再次發送還需 ' + (_second--).toString() + ' 秒';
                } else {
                    this.send_btn_name = '再次發送';
                    this.send_disable = this.check = false;
                    this.check_email();
                    clearInterval(_cd);
                }
            }, 1000)
        },
        send: function () {
            if (this.send_disable)
                return

            let url = `${this.api_prefix}/email/send`;
            this.send_disable = this.sending = this.check = true;

            axios.post(url, {
                email: this.email
            }).then((res) => {
                this.$store.state.email = this.email = res.email;
                this.$store.state.email_verify = res.email_verify;
                this.cd(30);
            }).catch((err) => {
                if (err.data.email)
                    this.$store.state.email = this.email = err.data.email;
                if (err.data.email_verify)
                    this.$store.state.email_verify = err.data.email_verify;

                this.send_disable = this.sending = false;
            })
        }
    }
}
</script>
