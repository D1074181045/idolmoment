<template>
    <div class="page-body">
        <FormCard title="修改密碼" v-on:keyup.enter.native="update_password">
            <div class="field">
                <label for="old_password">舊密碼</label>
                <div class="field-row">
                    <input id="old_password" class="input" placeholder=" " autocomplete="current-password" maxlength="32" :class="disabled_class(old_password_disabled)" :type="pw_toggle(old_password_show).type"
                           v-model="old_password" v-on:input="ban_update_password"/>
                    <PasswordToggleButton v-on:pw_toggle_event="old_password_toggle_button"/>
                </div>
            </div>
            <div class="field">
                <label for="new_password">新密碼</label>
                <div class="field-row">
                    <input id="new_password" class="input" placeholder=" " autocomplete="new-password" maxlength="32" :class="disabled_class(new_password_disabled)" :type="pw_toggle(new_password_show).type"
                           v-model="new_password" v-on:input="ban_update_password"/>
                    <PasswordToggleButton v-on:pw_toggle_event="new_password_toggle_button"/>
                </div>
                <small>8 到 32 個字元，不能和舊密碼相同</small>
            </div>
            <div class="field">
                <label for="new_password_confirmation">再輸入一次新密碼</label>
                <input id="new_password_confirmation" class="input" placeholder=" " autocomplete="new-password" maxlength="32" :class="disabled_class(new_password_disabled)" :type="pw_toggle(new_password_show).type"
                           v-model="new_password_confirmation" v-on:input="ban_update_password"/>
            </div>
            <button type="button" class="button is-block" :class="{'btn-loading': updating}" :disabled="update_password_disabled"
                    v-on:click="update_password">修改
            </button>
        </FormCard>
    </div>
</template>

<script>
import FormCard from "~/components/FormCard";
import PasswordToggleButton from "~/components/PasswordToggleButton";

import {mapGetters, mapState} from "vuex";

export default {
    data: function () {
        return {
            old_password: "",
            new_password: "",
            new_password_confirmation: "",
            new_password_disabled: true,
            old_password_disabled: true,
            update_password_disabled: true,
            old_password_show: false,
            new_password_show: false,
            updating: false
        }
    },
    components: {
        FormCard,
        PasswordToggleButton
    },
    computed: {
        ...mapState([
            'api_prefix',
            'loading'
        ]),
        ...mapGetters([
            'between',
            'pw_toggle',
            'disabled_class'
        ])
    },
    methods: {
        old_password_toggle_button: function (e) {
            this.old_password_show = e.checked;
        },
        new_password_toggle_button: function (e) {
            this.new_password_show = e.checked;
        },
        ban_update_password: function () {
            this.old_password_disabled = !this.between(this.old_password.length, 8, 32);
            this.new_password_disabled = this.new_password !== this.new_password_confirmation || !this.between(this.new_password.length, 8, 32) || this.old_password === this.new_password;
            this.update_password_disabled = this.old_password_disabled || this.new_password_disabled;
        },
        update_password: function () {
            if (this.update_password_disabled || this.old_password === this.new_password)
                return;

            const url = `${this.api_prefix}/update-password`;
            this.updating = true;

            axios.post(url, {
                old_password: this.old_password,
                new_password: this.new_password,
                new_password_confirmation: this.new_password_confirmation,
            }).then((res) => {
                if (res.status) {
                    this.$router.push({name: 'index'}).catch(() => {});
                }
            }).catch(() => {
                this.new_password = this.new_password_confirmation = "";
                this.updating = this.update_password_disabled = false;
                this.ban_update_password();
            });
        }
    }
}
</script>
