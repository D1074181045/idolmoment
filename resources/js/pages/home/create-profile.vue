<template>
    <div class="page-body">
        <AuthMascots/>
        <FormCard title="為你的偶像取個名字" v-on:keyup.enter.native="build">
            <div class="field">
                <label for="nickname">暱稱</label>
                <input id="nickname" class="input" placeholder=" " type="text" autocomplete="off" autofocus maxlength="12" :class="disabled_class(build_disabled)"
                       v-model="nickname" v-on:input="ban_build"/>
                <small>最多 12 個字，可以用中文、注音、英文和數字</small>
            </div>
            <button type="button" class="button is-block" :class="{'btn-loading': creating}" :disabled="build_disabled"
                    v-on:click="build">出道
            </button>
        </FormCard>
    </div>
</template>

<script>
import AuthMascots from "~/components/AuthMascots";
import FormCard from "~/components/FormCard";
import {mapGetters, mapState} from "vuex";
import {nickname_re} from "~/regex";

export default {
    data: function () {
        return {
            nickname: "",
            build_disabled: true,
            creating: false
        }
    },
    components: {
        AuthMascots,
        FormCard
    },
    computed: {
        ...mapState([
            'api_prefix',
            'loading'
        ]),
        ...mapGetters([
            'disabled_class'
        ])
    },
    methods: {
        ban_build: function () {
            this.build_disabled = !nickname_re.test(this.nickname);
        },
        build: function () {
            if (this.build_disabled) return;

            const url = `${this.api_prefix}/store-profile`;
            this.creating = true;

            axios.post(url, {
                nickname: this.nickname,
            }).then((res) => {
                if (res.status) {
                    this.$store.dispatch('play_scene', {name: 'debut'}).then(() => {
                        document.location.href = '/';
                    });
                }
            }).catch(() => {
                this.build_disabled = this.creating = false;
            });
        },
    }
}
</script>
