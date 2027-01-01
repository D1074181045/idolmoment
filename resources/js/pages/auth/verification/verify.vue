<template>
    <FormCard title="郵件驗證結果" light_switch>
        <p v-if="message" class="form-card-message result" :class="{'is-success': success}">{{ message }}</p>
        <a class="button is-block" :href="status_href(status)">{{ status_str(status) }}</a>
    </FormCard>
</template>

<script>
import FormCard from "~/components/FormCard";
import store from "../../../store";

export default {
    data: function () {
        return {
            success: false,
            status: false,
            message: null,
        }
    },
    components: {
        FormCard
    },
    beforeRouteEnter: function (to, from, next) {
        console.log('to_list：', to);

        let url = `${store.state.api_prefix}${to.fullPath}`;

        axios.post(url).then((res) => {
            next(vm => {
                vm.success = true;
                vm.status = res.status;
                vm.message = res.message
            })
        }).catch((err) => {
            next(vm => {
                vm.success = false;
                vm.status = err.data.status;
                vm.message = err.data.message
            })
        })
    },
    methods: {
        status_href: function (status) {
            switch (status) {
                case 0:
                    return '/email/send';
                case 2:
                    return '/login';
                default:
                    return '/';
            }
        },
        status_str: function (status) {
            switch (status) {
                case 0:
                    return '返回郵件驗證';
                case 2:
                    return '前往登入';
                default:
                    return '返回首頁';
            }
        }
    }
}
</script>

<style scoped>
.result {
    margin: 0 0 16px;
}
</style>
